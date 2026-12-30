<?php

namespace App\Exceptions;

use App\Services\Monitoring\ErrorAlertService;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Http\Exceptions\PostTooLargeException;
use Illuminate\Session\TokenMismatchException;
use Symfony\Component\HttpFoundation\Exception\SuspiciousOperationException;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;
use Throwable;

class Handler extends ExceptionHandler
{
    /**
     * A list of the exception types that are not reported.
     *
     * @var array
     */
    protected $dontReport = [
        //
    ];

    /**
     * A list of the inputs that are never flashed for validation exceptions.
     *
     * @var array
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    /**
     * Register the exception handling callbacks for the application.
     *
     * @return void
     */
    public function register()
    {
        $this->reportable(function (Throwable $e) {
            app(ErrorAlertService::class)->notify($e);
        });

        $this->renderable(function (PostTooLargeException $e, $request) {
            $uploadLimits = (array) config('media.upload_limits', []);
            $maxKb = 0;
            foreach ($uploadLimits as $limit) {
                if (!is_array($limit)) {
                    continue;
                }

                $maxKb = max($maxKb, (int) ($limit['max_kb'] ?? 0));
            }
            $maxMb = $maxKb > 0 ? (int) ceil($maxKb / 1024) : 5;
            $message = __('messages.upload.request.too_large', ['size' => $maxMb]);

            if ($request->expectsJson()) {
                return response()->json(['message' => $message], 413);
            }

            return back()->withErrors(['upload' => $message]);
        });

        $this->renderable(function (BadRequestHttpException $e, $request) {
            if ($e->getPrevious() instanceof SuspiciousOperationException && !$request->expectsJson()) {
                return response()->view('errors.unknown-domain', [], 400);
            }
        });

        $this->renderable(function (\Exception $e, $request) {
            if (! $e->getPrevious() instanceof TokenMismatchException) {
                return;
            }

            // A declaration needs no login. What was typed is not filled in again: another website could have sent it.
            if ($request->routeIs('contract.*')) {
                $form = in_array(route('contract.withdraw'), [$request->url(), url()->previous()], true) ? 'contract.withdraw' : 'contract.cancel';

                return redirect()->route($form)->withErrors(['expired' => __('contract.expired')]);
            }

            return redirect()->route('login');
        });
    }
}
