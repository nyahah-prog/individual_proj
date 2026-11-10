<?php

namespace App\Http\Filters\V1;

use DateTimeImmutable;

class ReservationFilter extends QueryFilter
{
    /**
     * Allowed filtering parameters.
     */
    protected array $allowedFilters = [
        'status',
        'resourceId',
        'userId',
        'purpose',
        'createdAt',
    ];

    /**
     * Allowed sorting fields.
     * Public API names => Database columns.
     */
    protected array $sortable = [
        'id' => 'id',
        'status' => 'status',
        'resourceId' => 'resource_id',
        'userId' => 'user_id',
        'purpose' => 'purpose',
        'createdAt' => 'created_at',
        'updatedAt' => 'updated_at',
    ];

    /**
     * Filter reservations by status.
     */
    protected function status(string $value): void
    {
        $statuses = array_values(array_filter(
            array_map('trim', explode(',', $value)),
            fn ($status) => $status !== ''
        ));

        if (! empty($statuses)) {
            $this->builder->whereIn(
                'status',
                $statuses
            );
        }
    }

    /**
     * Filter reservations by resource ID.
     */
    protected function resourceId(string $value): void
    {
        if (ctype_digit($value)) {
            $this->builder->where(
                'resource_id',
                $value
            );
        }
    }

    /**
     * Filter reservations by user ID.
     */
    protected function userId(string $value): void
    {
        if (ctype_digit($value)) {
            $this->builder->where(
                'user_id',
                $value
            );
        }
    }

    /**
     * Search reservations by purpose.
     *
     * Use * as a wildcard: ?purpose=*meeting*
     * Without a wildcard it matches substrings.
     */
    protected function purpose(string $value): void
    {
        $pattern = str_contains($value, '*')
            ? str_replace('*', '%', $value)
            : '%'.$value.'%';

        $this->builder->where(
            'purpose',
            'LIKE',
            $pattern
        );
    }

    /**
     * Filter by creation date or date range.
     */
    protected function createdAt(string $value): void
    {
        $dates = array_map(
            'trim',
            explode(',', $value)
        );

        if (
            count($dates) === 1 &&
            $this->validDate($dates[0])
        ) {
            $this->builder->whereDate(
                'created_at',
                $dates[0]
            );

            return;
        }

        if (
            count($dates) === 2 &&
            $this->validDate($dates[0]) &&
            $this->validDate($dates[1]) &&
            $dates[0] <= $dates[1]
        ) {
            $this->builder
                ->whereDate(
                    'created_at',
                    '>=',
                    $dates[0]
                )
                ->whereDate(
                    'created_at',
                    '<=',
                    $dates[1]
                );
        }
    }

    /**
     * Validate date format YYYY-MM-DD.
     */
    private function validDate(string $value): bool
    {
        $date = DateTimeImmutable::createFromFormat(
            '!Y-m-d',
            $value
        );

        return $date !== false
            && $date->format('Y-m-d') === $value;
    }
}
