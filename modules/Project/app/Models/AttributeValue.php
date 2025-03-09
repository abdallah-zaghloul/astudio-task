<?php

namespace Modules\Project\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Carbon;
use Modules\Project\Models\Scopes\AttributeValueScope;

/**
 * Summary of AttributeValue
 * @property int $id
 * @property int $attribute_id
 * @property int $entity_id
 * @property string $value
 * @property ?Carbon $created_at
 * @property ?Carbon $updated_at
 * @property Attribute $attribute
 * @property Project $project
 */
class AttributeValue extends Model
{
    use HasFactory, AttributeValueScope;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'attribute_id',
        'entity_id',
        'value'
    ];


    public function attribute()
    {
        return $this->belongsTo(Attribute::class);
    }

    public function project()
    {
        return $this->belongsTo(Project::class, 'entity_id');
    }

}
