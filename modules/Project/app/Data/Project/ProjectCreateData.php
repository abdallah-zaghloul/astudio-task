<?php

namespace Modules\Project\Data\Project;

use App\Data\Base\BaseData;
use Illuminate\Validation\Rule;
use Modules\Project\Enums\ProjectStatusEnum;
use Spatie\LaravelData\Support\Validation\ValidationContext;


class ProjectCreateData extends BaseData
{
    public function __construct(
        public string $name,
        public ?ProjectStatusEnum $status = ProjectStatusEnum::Inactive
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
            "status" => [
                "required",
                Rule::enum(ProjectStatusEnum::class)
            ],
        ];
    }
}
