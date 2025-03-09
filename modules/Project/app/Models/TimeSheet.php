<?php

namespace Modules\Project\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Carbon;

/**
 * Summary of TimeSheet
 * @property int $id
 * @property int $user_id
 * @property int $project_id
 * @property string $task_name
 * @property Carbon $date
 * @property int $hours
 * @property User $user
 * @property Project $project
 */
class TimeSheet extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'user_id',
        'project_id',
        'task_name',
        'date',
        'hours'
    ];

    public function casts(): array
    {
        return [
            'date' => 'date'
        ];
    }


    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

}
