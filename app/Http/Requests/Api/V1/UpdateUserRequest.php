<?php

namespace App\Http\Requests\Api\V1;

use App\Permissions\V1\Abilities;
use Illuminate\Validation\Rules\Password;

class UpdateUserRequest extends BaseUserRequest
{
    protected string $ability = Abilities::UpdateUser;

    /**
     * PATCH - only submitted fields are validated.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'data' => ['required', 'array'],
            'data.type' => ['sometimes', 'in:users'],
            'data.attributes' => ['required', 'array', 'min:1'],
            'data.attributes.name' => ['sometimes', 'required', 'string', 'max:255'],
            'data.attributes.email' => ['sometimes', 'required', ...$this->emailRules()],
            'data.attributes.role' => ['sometimes', 'required', 'in:user,staff,admin'],
            'data.attributes.password' => ['sometimes', 'required', 'string', Password::min(8)],
        ];
    }
}
