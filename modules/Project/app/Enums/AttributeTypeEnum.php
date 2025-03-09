<?php

namespace Modules\Project\Enums;

use App\Traits\IterableBackedEnum;

enum AttributeTypeEnum: string
{
    use IterableBackedEnum;
    case Text = 'text';
    case Date = 'date';
    case Number = 'number';
    case Select = 'select';
}
