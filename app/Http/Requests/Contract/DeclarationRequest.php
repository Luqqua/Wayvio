<?php

namespace App\Http\Requests\Contract;

use App\Models\User;
use App\Services\Contract\CustomerIdentity;
use App\Services\Security\CaptchaVerifier;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

/**
 * What both declarations ask for. Whether the address of a guest belongs to an account is not checked here: the answer
 * would tell it to everyone.
 */
abstract class DeclarationRequest extends FormRequest
{
    /**
     * @return array<string, list<string>>
     */
    public function rules(): array
    {
        return [
            'token' => ['required', 'uuid'],
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'string', 'email', 'max:255'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'name' => __('contract.labels.name'),
            'email' => __('contract.labels.email'),
        ];
    }

    /**
     * @return list<callable>
     */
    public function after(): array
    {
        return [function (Validator $validator): void {
            if ($this->customer() === null && $validator->errors()->isEmpty()) {
                app(CaptchaVerifier::class)->validateIfConfigured($this, CaptchaVerifier::CONTEXT_CONTRACT);
            }
        }];
    }

    /**
     * @return User|null null for a guest
     */
    public function customer(): ?User
    {
        return CustomerIdentity::signedInFor($this, $this->all());
    }

    /**
     * @return array<string, string|null>
     */
    public function declaration(): array
    {
        return $this->safe()->except(['token']);
    }
}
