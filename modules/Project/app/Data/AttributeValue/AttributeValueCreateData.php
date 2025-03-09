<?php

namespace Modules\Project\Data\AttributeValue;

use App\Data\Base\BaseData;
use Illuminate\Validation\Rule;
use Modules\Project\Models\Attribute;
use Spatie\LaravelData\Support\Validation\ValidationContext;


class AttributeValueCreateData extends BaseData
{
    private Attribute $attribute;
    public function __construct(
        public int $attribute_id,
        public int $entity_id,
        public string $value,
    ) {
    }

    public static function rules(ValidationContext $context): array
    {
        return [
            "attribute_id" => [
                "required",
                Rule::exists('attributes', 'id')
            ],
            "entity_id" => [
                "required",
                Rule::exists('projects', 'id')
            ],
            //we can check based on attribute type Attribute::find($this->attribute_id)?->type
            "value" => [
                "required",
                "string",
            ],
        ];
    }
}
