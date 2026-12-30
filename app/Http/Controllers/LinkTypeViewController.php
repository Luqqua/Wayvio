<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LinkType;
use App\Models\Link;
use App\Models\Button;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Symfony\Component\HttpFoundation\Response;

class LinkTypeViewController extends Controller
{
    public function getParamForm($typename, $linkId = 0)
    {
        // This partial is fetched via a separate AJAX call after the main edit-link
        // page has already loaded, which falls outside Laravel's normal withInput()
        // window. Re-flash any input preserved by UserController::backWithPreservedInput()
        // so old() calls in the block's form.blade.php resolve correctly. The flash is
        // cleared again right after rendering (see renderBlockFormResponse) so it can't
        // bleed into a later, unrelated block-type switch within the same visit.
        $pendingInput = session()->pull('link_form_pending_input');
        $hadPendingInput = is_array($pendingInput) && !empty($pendingInput);
        if ($hadPendingInput) {
            request()->session()->flashInput($pendingInput);
        }

        $data = [
            'title' => '',
            'link' => '',
            'button_id' => 0,
            'custom_icon' => '',
            'is_adult' => false,
            'buttons' => [],
        ];
    
        if ($linkId) {
            $link = Link::query()->where('id', (int) $linkId)->firstOrFail();
            if (Auth::check()) {
                Gate::forUser(Auth::user())->authorize('view', $link);
            }

            $data['title'] = $link->title;
            $data['link'] = $link->link;
            $data['custom_icon'] = $link->custom_icon ?? '';
            $data['is_adult'] = (bool) ($link->is_adult ?? false);
            if (Route::currentRouteName() != 'showButtons') {
                $data['button_id'] = $link->button_id;
            }

            // Keep legacy links with the old default icon behaving like "website icon".
            if ((int) $data['button_id'] === 2 && $data['custom_icon'] === 'fa-external-link') {
                $data['custom_icon'] = '';
            }
    
            if (!empty($link->type_params) && is_string($link->type_params)) {
                $typeParams = json_decode($link->type_params, true);
                if (is_array($typeParams)) {
                    $data = array_merge($data, $typeParams);
                }
            }
        }
        if ($typename === 'predefined') {
            $oldButtonName = old('button');
            $buttons = Button::select()->orderBy('name', 'asc')->get();
            foreach ($buttons as $btn) {
                $data['buttons'][] = [
                    'name' => $btn->name,
                    'title' => $btn->alt,
                    'exclude' => $btn->exclude,
                    'selected' => $oldButtonName !== null
                        ? $oldButtonName === $btn->name
                        : ($linkId && isset($link) && $link->button_id == $btn->id),
                ];
            }
            return $this->renderBlockFormResponse('components.pageitems.predefined-form', $data, $hadPendingInput);
        }

        // Set the block asset context before returning the view
        setBlockAssetContext($typename);

        return $this->renderBlockFormResponse($typename . '.form', $data, $hadPendingInput);
    }

    private function renderBlockFormResponse(string $view, array $data, bool $shouldClearOldInput)
    {
        $html = (string) view($view, $data);

        if ($shouldClearOldInput) {
            session()->forget('_old_input');
        }

        return response($html)->header('Cache-Control', 'no-store, private');
    }

    public function blockAsset(Request $request, $type)
    {
        $asset = $request->query('asset');
    
        // Prevent directory traversal in $type
        if (preg_match('/\.\.|\/|\\\\/', $type)) {
            abort(403, 'Unauthorized action.');
        }
    
        // Define allowed file extensions
        $allowedExtensions = ['js', 'css', 'img', 'svg', 'gif', 'jpg', 'jpeg', 'png', 'mp4', 'mp3'];
    
        $extension = strtolower(pathinfo($asset, PATHINFO_EXTENSION));
        if (!in_array($extension, $allowedExtensions)) {
            return response('File type not allowed', Response::HTTP_FORBIDDEN);
        }
    
        $basePath = realpath(base_path("blocks/$type"));
    
        $fullPath = realpath(base_path("blocks/$type/$asset"));
    
        if (!$fullPath || !file_exists($fullPath) || strpos($fullPath, $basePath) !== 0) {
            return response('File not found', Response::HTTP_NOT_FOUND);
        }
    
        // Map file extensions to MIME types
        $mimeTypes = [
            'js' => 'application/javascript',
            'css' => 'text/css',
            'img' => 'image/png',
            'svg' => 'image/svg+xml',
            'gif' => 'image/gif',
            'jpg' => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            'mp4' => 'video/mp4',
            'mp3' => 'audio/mpeg',
        ];
    
        // Determine the MIME type using the mapping
        $mimeType = $mimeTypes[$extension] ?? 'application/octet-stream';
    
        return response()->file($fullPath, [
            'Content-Type' => $mimeType
        ]);
    }
}
