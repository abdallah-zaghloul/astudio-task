<?php

namespace Modules\Project\Data\Project;

use App\Data\Base\BaseData;
use Illuminate\Validation\Rule;
use Modules\Project\Enums\ProjectStatusEnum;
use Spatie\LaravelData\Attributes\FromRouteParameter;
use Spatie\LaravelData\Support\Validation\ValidationContext;


/**
 * Summary of ProjectUpdateData
 * @property int $id
 * @property string $name
 * @property ProjectStatusEnum $status
 */
class ProjectUpdateData extends BaseData
{
    public function __construct(
        #[FromRouteParameter('id')]
        public int $id,

        public ?string $name,
        public ?ProjectStatusEnum $status,
        public ?array $attributeValues,
    ) {
    }


    public static function rules(ValidationContext $context): array
    {
        return [
            "id" => [
                "required",
                Rule::exists("project_user")->where('user_id', static::user()?->id)
            ],
            "name" => [
                "string",
                "max:20"
            ],
        ];
    }
}
