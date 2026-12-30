<?php

namespace App\Http\Controllers;

use App\Http\Requests\Contract\CancellationRequest;
use App\Http\Requests\Contract\DeclarationRequest;
use App\Http\Requests\Contract\WithdrawalRequest;
use App\Models\User;
use App\Services\Contract\ContractDeclaration;
use App\Services\Contract\ContractDeclarations;
use App\Services\Contract\ContractPdf;
use App\Services\Contract\CustomerContract;
use App\Services\Contract\CustomerIdentity;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

/**
 * The withdrawal from a contract (§ 356a BGB) and its cancellation (§ 312k BGB), with and without a login.
 */
class ContractController extends Controller
{
    public function __construct(private readonly ContractDeclarations $declarations) {}

    public function withdrawalForm(Request $request): View
    {
        $contract = $this->ownContract($request, ContractDeclaration::WITHDRAWAL);

        return view('contract.withdraw', [
            'title' => __('contract.withdrawal.title'),
            'user' => $contract === null ? null : $request->user(),
            'contractName' => $contract?->describedFor(ContractDeclaration::WITHDRAWAL) ?? __('contract.unnamed'),
        ]);
    }

    public function withdraw(WithdrawalRequest $request): RedirectResponse
    {
        $user = $request->customer();
        if ($user === null || ! CustomerContract::of($user)->allows(ContractDeclaration::WITHDRAWAL)) {
            return $this->receiveByAddress($request, $user, ContractDeclaration::WITHDRAWAL, 'contract.withdraw.received');
        }

        $token = $request->validated('token');
        $this->declarations->withdraw($user, $token, $request->declaration());

        return redirect()->route('contract.withdraw.received', $token);
    }

    public function withdrawalReceived(Request $request, string $token): View
    {
        return $this->received($request, ContractDeclaration::WITHDRAWAL, $token, 'contract.withdraw.download');
    }

    public function withdrawalDownload(Request $request, string $token): Response
    {
        return $this->download($request, ContractDeclaration::WITHDRAWAL, $token);
    }

    public function cancellationForm(Request $request): View
    {
        $contract = $this->ownContract($request, ContractDeclaration::TERMINATION);

        return view('contract.cancel', [
            'title' => __('contract.termination.title'),
            'user' => $contract === null ? null : $request->user(),
            'contractName' => $contract?->describedFor(ContractDeclaration::TERMINATION) ?? __('contract.unnamed'),
            'contract' => $contract,
            'days' => CancellationRequest::possibleDays(),
        ]);
    }

    public function cancel(CancellationRequest $request): RedirectResponse
    {
        $user = $request->customer();
        if ($user === null || ! CustomerContract::of($user)->allows(ContractDeclaration::TERMINATION)) {
            return $this->receiveByAddress($request, $user, ContractDeclaration::TERMINATION, 'contract.cancel.received');
        }

        $token = $request->validated('token');
        $this->declarations->cancel($user, $token, $request->declaration());

        return redirect()->route('contract.cancel.received', $token);
    }

    public function cancellationReceived(Request $request, string $token): View
    {
        return $this->received($request, ContractDeclaration::TERMINATION, $token, 'contract.cancel.download');
    }

    public function cancellationDownload(Request $request, string $token): Response
    {
        return $this->download($request, ContractDeclaration::TERMINATION, $token);
    }

    /**
     * The public links open the same form for everyone, signed in or not: it asks for the address of the account, so every
     * contract can be cancelled from every account. Only the subscription page asks for the form of the own contract.
     *
     * @return CustomerContract|null null for the form that asks for the account
     */
    private function ownContract(Request $request, string $kind): ?CustomerContract
    {
        $user = $request->boolean('own') ? CustomerIdentity::signedInFor($request, $request->old()) : null;
        $contract = $user === null ? null : CustomerContract::of($user);

        return $contract?->allows($kind) ? $contract : null;
    }

    /**
     * The page is the same for every address, and only the browser that sent the declaration can open it. A double click
     * finds it there and sends nothing more.
     *
     * @param User|null $user the signed-in account if it is about this one, but there is no contract to end here
     */
    private function receiveByAddress(DeclarationRequest $request, ?User $user, string $kind, string $route): RedirectResponse
    {
        $token = $request->validated('token');
        $receipt = "contract_receipts.{$kind}.{$token}";
        if (! $request->session()->has($receipt)) {
            $declaration = [...$request->declaration(), ...($user === null ? [] : ['email' => $user->email])];
            $request->session()->put($receipt, $this->declarations->receiveFromGuest($kind, $declaration));
        }

        return redirect()->route($route, $token);
    }

    private function received(Request $request, string $kind, string $token, string $downloadRoute): View
    {
        return view('contract.received', [
            'declaration' => $this->declaration($request, $kind, $token),
            'downloadUrl' => route($downloadRoute, $token),
        ]);
    }

    private function download(Request $request, string $kind, string $token): Response
    {
        $declaration = $this->declaration($request, $kind, $token);

        return response(ContractPdf::of($declaration), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="' . $declaration->fileName() . '"',
        ]);
    }

    private function declaration(Request $request, string $kind, string $token): ContractDeclaration
    {
        $payload = $request->session()->get("contract_receipts.{$kind}.{$token}")
            ?? $this->declarations->find((int) CustomerIdentity::signedIn($request)?->id, $kind, $token)?->payload
            ?? abort(404);

        return new ContractDeclaration($kind, $payload);
    }
}
