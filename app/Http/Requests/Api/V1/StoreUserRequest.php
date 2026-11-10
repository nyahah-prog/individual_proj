<?php

namespace App\Http\Requests\Api\V1;

use App\Permissions\V1\Abilities;
use Illuminate\Validation\Rules\Password;

class StoreUserRequest extends BaseUserRequest
{
    protected string $ability = Abilities::CreateUser;

    /**
     * POST - name, email and password are required.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'data' => ['required', 'array'],
            'data.type' => ['sometimes', 'in:users'],
            'data.attributes' => ['required', 'array'],
            'data.attributes.name' => ['required', 'string', 'max:255'],
            'data.attributes.email' => ['required', ...$this->emailRules()],
            'data.attributes.role' => ['sometimes', 'in:user,staff,admin'],
            'data.attributes.password' => ['required', 'string', Password::min(8)],
        ];
    }
}
