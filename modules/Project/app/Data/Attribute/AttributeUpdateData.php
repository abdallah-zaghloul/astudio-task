<?php

namespace Modules\Project\Data\Attribute;

use App\Data\Base\BaseData;
use Modules\Project\Enums\AttributeTypeEnum;
use Spatie\LaravelData\Attributes\FromRouteParameter;


class AttributeUpdateData extends BaseData
{
    public function __construct(
        #[FromRouteParameter('id')]
        public int $id,

        public ?string $name,
        public ?AttributeTypeEnum $type
    ) {
    }
}
