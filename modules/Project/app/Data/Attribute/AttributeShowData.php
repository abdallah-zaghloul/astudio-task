<?php

namespace Modules\Project\Data\Attribute;

use App\Data\Base\BaseData;
use Illuminate\Support\Carbon;
use Modules\Project\Enums\AttributeTypeEnum;


class AttributeShowData extends BaseData
{
    public function __construct(
        public int $id,
        public string $name,
        public AttributeTypeEnum $type,
        public ?Carbon $created_at,
        public ?Carbon $updated_at,
        public iterable $values = []
    ) {
    }
}
