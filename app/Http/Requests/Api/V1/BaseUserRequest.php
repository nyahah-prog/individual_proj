<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Foundation\Http\FormRequest;

abstract class BaseUserRequest extends FormRequest
{
    /**
     * Token ability required for this request.
     */
    protected string $ability;

    /**
     * Only tokens with the ability may proceed.
     *
     * Runs before validation, so regular users get 403, not 422.
     */
    public function authorize(): bool
    {
        return (bool) $this->user()?->tokenCan($this->ability);
    }

    /**
     * 403 response with a clear message.
     */
    protected function failedAuthorization(): void
    {
        throw new AuthorizationException('You are not authorized to manage users.');
    }

    /**
     * Convert validated JSON API attributes into user columns.
     *
     * @return array{name?: string, email?: string, role?: string, password?: string}
     */
    public function mappedAttributes(): array
    {
        $attributes = $this->validated()['data']['attributes'] ?? [];

        return array_intersect_key(
            $attributes,
            array_flip(['name', 'email', 'role', 'password'])
        );
    }

    /**
     * Shared validation messages.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'data.type.in' => 'The type must be users.',
            'data.attributes.email.unique' => 'This email is already taken.',
            'data.attributes.role.in' => 'The role must be user, staff, or admin.',
        ];
    }

    /**
     * Body parameter descriptions and examples for Scribe.
     *
     * @return array<string, array{description: string, example?: mixed}>
     */
    public function bodyParameters(): array
    {
        return [
            'data.type' => [
                'description' => 'Optional. Must be "users".',
                'example' => 'users',
            ],
            'data.attributes.name' => [
                'description' => 'Full name.',
                'example' => 'New Staff',
            ],
            'data.attributes.email' => [
                'description' => 'Unique email address.',
                'example' => 'staff@example.com',
            ],
            'data.attributes.role' => [
                'description' => 'One of user, staff or admin. Defaults to user on create.',
                'example' => 'staff',
            ],
            'data.attributes.password' => [
                'description' => 'At least 8 characters.',
                'example' => 'password123',
            ],
        ];
    }

    /**
     * Rules for the user's email, ignoring the current user on updates.
     *
     * @return list<mixed>
     */
    protected function emailRules(): array
    {
        $routeUser = $this->route('user');
        $ignoreId = is_object($routeUser) ? $routeUser->id : $routeUser;

        return [
            'email',
            'max:255',
            'unique:users,email'.($ignoreId ? ','.$ignoreId : ''),
        ];
    }
}
