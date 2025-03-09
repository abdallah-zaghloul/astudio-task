<?php

namespace Modules\Project\Data\Project;

use App\Data\Base\BaseData;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Modules\Project\Enums\ProjectStatusEnum;
use Modules\Project\Models\AttributeValue;
use Modules\Project\Models\TimeSheet;


/**
 * Summary of ProjectShowData
 * @property int $id
 * @property string $name
 * @property ProjectStatusEnum $status
 * @property Collection<int, User> $users
 * @property Collection<int, TimeSheet> $timeSheets
 * @property Collection<int, AttributeValue> $attributeValues
 */
class ProjectShowData extends BaseData
{
    public function __construct(
        public int $id,
        public string $name,
        public ProjectStatusEnum $status,
        public ?Carbon $created_at,
        public ?Carbon $updated_at,
        public iterable $timeSheets = [],
        public iterable $attributes = [],
        public iterable $attributeValues = [],
    ) {
    }
}
