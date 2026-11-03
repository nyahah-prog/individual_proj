<?php

namespace App\Http\Filters\V1;

class RequesterFilter extends QueryFilter
{
    /**
     * Allowed filters.
     */
    protected array $allowedFilters = [
        'name',
    ];

    /**
     * Allowed sorting columns.
     */
    protected array $sortable = [
        'id' => 'id',
        'name' => 'name',
        'createdAt' => 'created_at',
    ];

    /**
     * Search requesters by name.
     *
     * Example: ?name=Juan
     */
    protected function name(string $value): void
    {
        $this->builder->where(
            'name',
            'LIKE',
            '%' . $value . '%'
        );
    }
}
