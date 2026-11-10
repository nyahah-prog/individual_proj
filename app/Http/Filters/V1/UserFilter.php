<?php

namespace App\Http\Filters\V1;

class UserFilter extends QueryFilter
{
    /**
     * Allowed filtering parameters.
     */
    protected array $allowedFilters = [
        'name',
        'email',
        'role',
    ];

    /**
     * Allowed sorting fields.
     * Public API names => Database columns.
     */
    protected array $sortable = [
        'id' => 'id',
        'name' => 'name',
        'email' => 'email',
        'role' => 'role',
        'createdAt' => 'created_at',
        'updatedAt' => 'updated_at',
    ];

    /**
     * Search users by name.
     *
     * Use * as a wildcard: ?name=*John*
     */
    protected function name(string $value): void
    {
        $this->like('name', $value);
    }

    /**
     * Search users by email.
     *
     * Use * as a wildcard: ?email=*@example.com
     */
    protected function email(string $value): void
    {
        $this->like('email', $value);
    }

    /**
     * Filter users by role: ?role=staff,admin
     */
    protected function role(string $value): void
    {
        $this->builder->whereIn(
            'role',
            array_map('trim', explode(',', $value))
        );
    }

    /**
     * LIKE search with * wildcards, substring match otherwise.
     */
    private function like(string $column, string $value): void
    {
        $pattern = str_contains($value, '*')
            ? str_replace('*', '%', $value)
            : '%'.$value.'%';

        $this->builder->where($column, 'LIKE', $pattern);
    }
}
