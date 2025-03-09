<?php

namespace Modules\Project\Data\AttributeValue;

use App\Data\Base\BaseData;
use Carbon\Carbon;
use Modules\Project\Models\Attribute;
use Spatie\LaravelData\Attributes\LoadRelation;


class AttributeValueShowData extends BaseData
{
    public function __construct(
        public int $id,
        public int $entity_id,
        public int $attribute_id,
        public string $value,
        public ?Carbon $created_at,
        public ?Carbon $updated_at,
        public ?Attribute $attribute
    ) {
    }
}
