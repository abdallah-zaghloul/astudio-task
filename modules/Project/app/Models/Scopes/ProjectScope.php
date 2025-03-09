<?php

namespace Modules\Project\Models\Scopes;

use App\Traits\HasQueryFilter;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\Enums\FilterOperator;
use Spatie\QueryBuilder\QueryBuilder;
/**
 * Summary of ProjectScopes
 * @method Builder forUserRelations()
 */
trait ProjectScope
{
    use HasQueryFilter;
    public function scopeForUserRelations(Builder $query): Builder
    {
        return $query->with(['timeSheets', 'attributes', 'attributeValues']);
    }


    public function forUser(int $user_id): QueryBuilder
    {
        return QueryBuilder::for(static::class)
            ->forUserRelations()
            ->whereHas('users', fn($query) => $query->where('user_id', $user_id))
            ->allowedFilters(
                $this->columnFilters()
                    ->merge($this->eavFilters())
                    ->toArray()
            );
    }


    public function eavFilters(): Collection
    {
        return $this->queryFilters()
            ->except($this->columns())
            ->map(fn($value, $name) => AllowedFilter::scope($name, 'EAV'));
    }

    public function columnFilters()
    {
        return $this->queryFilters()
            ->only($this->columns())
            ->map(fn($value, $name) => AllowedFilter::operator(
                $name,
                FilterOperator::DYNAMIC,
            ));
    }


    public function scopeEAV(Builder $query, string $value)
    {
        $name = $this->queryFilters()->search($value);
        return $query->whereRelation('attributes', 'name', $name)
            ->whereRelation('attributeValues', 'value', $value);
    }

}
