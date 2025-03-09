<?php

namespace Modules\Project\Models\Scopes;

use Illuminate\Database\Eloquent\Builder;

/**
 * Summary of AttributeScopes
 * @method Builder forUserRelations()
 */
trait AttributeValueScope
{
    public function scopeForUserRelations(Builder $query)
    {
        return $query->with('attribute');
    }
}
