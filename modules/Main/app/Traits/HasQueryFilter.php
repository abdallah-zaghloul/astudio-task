<?php

namespace App\Traits;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

trait HasQueryFilter
{
    public function queryFilters(): Collection
    {
        return collect(request()->query(config('query-builder.parameters.filter')));
    }

    public function querySorts(): Collection
    {
        return collect(request()->query(config('query-builder.parameters.sort')));
    }

    public function queryIncludes(): Collection
    {
        return collect(request()->query(config('query-builder.parameters.include')));
    }

    public function queryFields(): Collection
    {
        return collect(request()->query(config('query-builder.parameters.fields')));
    }

    public function queryAppends(): Collection
    {
        return collect(request()->query(config('query-builder.parameters.append')));
    }

    public function columns(): Collection
    {
        return Cache::get(
            $table = $this->getTable(),
            fn() => tap(
                collect(Schema::getColumnListing($table)),
                fn($columns) => Cache::put($table, $columns)
            )
        );
    }

}
