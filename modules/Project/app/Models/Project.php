<?php

namespace Modules\Project\Models;

use App\Models\User;
use App\Traits\HasQueryFilter;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Modules\Project\Enums\ProjectStatusEnum;
use Modules\Project\Models\Scopes\ProjectScope;

/**
 * Summary of Project
 * @property int $id
 * @property string $name
 * @property ProjectStatusEnum $status,
 * @property ?Carbon $created_at
 * @property ?Carbon $updated_at
 * @property Collection<int, User> $users
 * @property Collection<int, TimeSheet> $timeSheets
 * @property Collection<int, AttributeValue> $attributeValues
 */
class Project extends Model
{
    use HasFactory, ProjectScope;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'name',
        'status'
    ];

    protected $hidden = ['pivot'];

    public function casts(): array
    {
        return [
            'status' => ProjectStatusEnum::class
        ];
    }

    public function users()
    {
        return $this->belongsToMany(User::class);
    }


    public function timeSheets()
    {
        return $this->hasMany(TimeSheet::class);
    }


    public function attributes()
    {
        return $this->hasManyThrough(
            Attribute::class,       // Final target model (Attributes)
            AttributeValue::class,  // Intermediate model (AttributeValues)
            'entity_id',            // Foreign key in AttributeValues (points to Projects)
            'id',                   // Foreign key in Attributes (primary key)
            'id',                   // Local key in Projects
            'attribute_id'   // Local key in AttributeValues (points to Attributes)
        );
    }


    public function attributeValues()
    {
        return $this->hasMany(AttributeValue::class, 'entity_id');
    }

}
