<?php

namespace Modules\Project\Enums;

use App\Traits\IterableBackedEnum;

enum ProjectStatusEnum: string
{
    use IterableBackedEnum;
    case Active = 'active';
    case Inactive = 'inactive';
    case Completed = 'completed';
}
