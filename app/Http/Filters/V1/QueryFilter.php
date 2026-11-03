<?php

namespace App\Http\Filters\V1;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

abstract class QueryFilter
{
    protected Builder $builder;

    protected Request $request;

    protected array $allowedFilters = [];

    public function __construct(Request $request)
    {
        $this->request = $request;
    }

    public function apply(Builder $builder): Builder
    {
        $this->builder = $builder;

        foreach ($this->allowedFilters as $filter) {
            $value = $this->request->query($filter);

            if (!is_string($value) || trim($value) === '') {
                continue;
            }

            $this->{$filter}(trim($value));
        }

        return $this->builder;
    }
}
