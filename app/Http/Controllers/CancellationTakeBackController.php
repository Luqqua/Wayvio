<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\Contract\CancellationTakeBack;
use App\Services\Contract\ContractDeclarations;
use App\Services\Contract\CustomerContract;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\URL;

/**
 * The page behind the link in the mails about a cancellation. Opening it changes nothing, a mail scanner may do that.
 */
class CancellationTakeBackController extends Controller
{
    public function show(Request $request, int $account, string $key): Response
    {
        $user = User::query()->find($account);
        $contract = $user === null ? null : CustomerContract::of($user);
        $notice = $this->notice($request, $user, $contract, $key);

        return $notice === null ? $this->form($user, $contract) : $this->page([
            'title' => __("contract.take_back.{$notice}.title"),
            'text' => "contract.take_back.{$notice}.text",
            'nextCharge' => $notice === 'done' ? CancellationTakeBack::nextCharge($contract) : null,
            'replacedEnd' => $notice === 'done' ? ContractDeclarations::replacedEnd($user, $contract) : null,
            'needsPayment' => $notice === 'payment_open',
        ]);
    }

    /**
     * The signature of the link is the permission, so it also works long after the page was opened.
     */
    public function takeBack(Request $request, CancellationTakeBack $takeBack, int $account, string $key): RedirectResponse|Response
    {
        $user = User::query()->find($account);
        $contract = $user === null ? null : CustomerContract::of($user);
        if ($this->notice($request, $user, $contract, $key) === null && ! $takeBack->takeBack($user, $contract)) {
            return $this->form($user, $contract, hasFailed: true);
        }

        return redirect($request->getRequestUri());
    }

    /**
     * @return string|null the text that says why there is nothing to do, or null if the cancellation can be taken back
     */
    private function notice(Request $request, ?User $user, ?CustomerContract $contract, string $key): ?string
    {
        return match (true) {
            ! URL::hasCorrectSignature($request, absolute: false) => 'broken',
            $user === null => 'no_account',
            $user->block === 'yes' => 'blocked',
            ! CancellationTakeBack::fits($key, $user, $contract) => 'replaced',
            $contract->isRunning() && ! $contract->isCancelled() => 'done',
            $contract->waitsForPayment() => 'payment_open',
            ! $contract->canBeTakenBack() => 'ended',
            ! URL::signatureHasNotExpired($request) => 'replaced',
            default => null,
        };
    }

    private function form(User $user, CustomerContract $contract, bool $hasFailed = false): Response
    {
        return $this->page([
            'title' => __('contract.termination.take_back'),
            'contract' => $contract,
            'consequences' => CancellationTakeBack::consequences($user, $contract),
            'hasFailed' => $hasFailed,
        ], $hasFailed ? 503 : 200);
    }

    /**
     * @param array<string, mixed> $data
     */
    private function page(array $data, int $status = 200): Response
    {
        return response()->view('contract.take-back', $data, $status);
    }
}
