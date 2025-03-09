<?php

namespace Modules\Project\Data\AttributeValue;

use App\Data\Base\BaseData;
use Illuminate\Validation\Rule;
use Spatie\LaravelData\Attributes\FromRouteParameter;
use Spatie\LaravelData\Support\Validation\ValidationContext;


class AttributeValueUpdateData extends BaseData
{
    public function __construct(
        #[FromRouteParameter('id')]
        public int $id,

        public ?int $attribute_id,
        public ?int $entity_id,
        public ?string $value,
    ) {
    }

    public static function rules(ValidationContext $context): array
    {
        return [
            "attribute_id" => [
                "sometimes",
                Rule::exists('attributes', 'id')
            ],
            "entity_id" => [
                "sometimes",
                Rule::exists('projects', 'id')
            ],
            //we can check based on attribute type
            "value" => [
                "sometimes",
                "string",
            ],
        ];
    }
}
