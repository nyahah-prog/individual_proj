<?php

namespace App\Http\Filters\V1;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

abstract class QueryFilter
{
    protected Builder $builder;

    protected Request $request;

    // Allowed filtering parameters.
    protected array $allowedFilters = [];

    // Whitelisted sortable fields.
    protected array $sortable = [];

    // Default sorting.
    protected string $defaultSortColumn = 'created_at';

    protected string $defaultSortDirection = 'desc';

    public function __construct(Request $request)
    {
        $this->request = $request;
    }

    /**
     * Apply filters and sorting to the query.
     */
    public function apply(Builder $builder): Builder
    {
        $this->builder = $builder;

        // Apply allowed filters from query parameters.
        foreach ($this->allowedFilters as $filter) {

            $value = $this->request->query($filter);

            if (
                !is_string($value) ||
                trim($value) === ''
            ) {
                continue;
            }

            $this->{$filter}(trim($value));
        }

        // Apply sorting after filtering.
        $this->applySorting();

        return $this->builder;
    }

    /**
     * Apply sorting using ?sort=field,-field
     */
    protected function applySorting(): void
    {
        $sort = $this->request->query('sort');

        $usedColumns = [];

        if (is_string($sort) && trim($sort) !== '') {

            $sortFields = explode(',', $sort);

            foreach ($sortFields as $sortField) {

                $sortField = trim($sortField);

                if ($sortField === '') {
                    continue;
                }

                // Minus sign means descending.
                $descending = str_starts_with(
                    $sortField,
                    '-'
                );

                $field = $descending
                    ? substr($sortField, 1)
                    : $sortField;

                // Ignore fields not on the whitelist.
                if (!array_key_exists($field, $this->sortable)) {
                    continue;
                }

                $column = $this->sortable[$field];

                // Do not sort the same column twice.
                if (in_array($column, $usedColumns, true)) {
                    continue;
                }

                $direction = $descending
                    ? 'desc'
                    : 'asc';

                $this->builder->orderBy(
                    $column,
                    $direction
                );

                $usedColumns[] = $column;
            }
        }

        // Default sorting if no valid sort was given.
        if (empty($usedColumns)) {
            $this->builder->orderBy(
                $this->defaultSortColumn,
                $this->defaultSortDirection
            );
        }

        // Consistent ordering for pagination.
        if (!in_array('id', $usedColumns, true)) {
            $this->builder->orderByDesc('id');
        }
    }
}
