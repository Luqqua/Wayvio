<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Verified;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\URL;

class VerifyEmailController extends Controller
{
    /**
     * Mark the linked user's email address as verified.
     *
     * The signature/expiry check is done here instead of via the `signed`
     * middleware so an expired (but otherwise genuine) link can send the user
     * to log in and request a new one, instead of showing a generic 403. The
     * user is resolved directly from the link rather than requiring a
     * pre-existing session, so the link keeps working regardless of which
     * browser/device/session it is opened in: an already-authenticated
     * session (any account) picks up the new verified state on its next
     * request via the `verified` middleware, and a guest session is sent on
     * to log in.
     */
    public function __invoke(Request $request): RedirectResponse
    {
        if (! URL::hasCorrectSignature($request)) {
            abort(403);
        }

        if (! URL::signatureHasNotExpired($request)) {
            return redirect()->route('login')
                ->with('status', __('messages.Link expired, please log in to get a new link.'));
        }

        $user = User::findOrFail($request->route('id'));

        if (! hash_equals(sha1($user->getEmailForVerification()), (string) $request->route('hash'))) {
            abort(403);
        }

        if (! $user->hasVerifiedEmail() && $user->markEmailAsVerified()) {
            event(new Verified($user));
        }

        if (Auth::check()) {
            return redirect()->intended(route('panelIndex').'?verified=1');
        }

        return redirect()->route('login')
            ->with('status', __('messages.Your email has been verified. Please log in to continue.'));
    }
}
