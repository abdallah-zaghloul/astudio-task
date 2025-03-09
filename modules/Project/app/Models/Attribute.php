<?php

namespace Modules\Project\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Collection;
use Modules\Project\Enums\AttributeTypeEnum;
use Modules\Project\Models\AttributeValue;
use Modules\Project\Models\Scopes\AttributeScope;

/**
 * Summary of Attribute
 * @property int $id
 * @property string $name
 * @property AttributeTypeEnum $type
 * @property Collection<int, AttributeValue> $values
 */
class Attribute extends Model
{
    use HasFactory, AttributeScope;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'name',
        'type'
    ];

    protected $hidden = ['laravel_through_key'];

    public function casts(): array
    {
        return [
            'type' => AttributeTypeEnum::class
        ];
    }


    public function values()
    {
        return $this->hasMany(AttributeValue::class)->without('attribute');
    }
}
