<?php

namespace Modules\Project\Models\Scopes;

use Illuminate\Contracts\Database\Query\Builder;

/**
 * Summary of AttributeScopes
 * @method Builder forUserRelations()
 */
trait AttributeScope
{
    public function scopeForUserRelations(Builder $query)
    {
        return $query->with('values');
    }
}
