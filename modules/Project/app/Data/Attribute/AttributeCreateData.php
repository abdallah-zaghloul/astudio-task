<?php

namespace Modules\Project\Data\Attribute;

use App\Data\Base\BaseData;
use Illuminate\Validation\Rule;
use Modules\Project\Enums\AttributeTypeEnum;
use Spatie\LaravelData\Support\Validation\ValidationContext;


class AttributeCreateData extends BaseData
{
    public function __construct(
        public string $name,
        public ?AttributeTypeEnum $type = AttributeTypeEnum::Text
    ) {
    }

    public static function rules(ValidationContext $context): array
    {
        return [
            "name" => [
                "required",
                "string",
                "max:40"
            ],
            "type" => [
                "sometimes",
                Rule::enum(AttributeTypeEnum::class)
            ],
        ];
    }
}
