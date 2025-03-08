<?php

namespace Modules\Main\Data\User;

use Illuminate\Validation\Rule;
use Modules\Main\Data\Base\BaseData;
use Spatie\LaravelData\Support\Validation\ValidationContext;

class UserLoginData extends BaseData
{
    public function __construct(
        public string $email,
        public string $password
    ) {
    }

    public static function rules(ValidationContext $context): array
    {
        return [
            "email" => [
                "required",
                "email",
                "max:255",
                Rule::exists("users", "email")
            ],
            "password" => [
                "required",
                "string",
                "max:20"
            ],
        ];
    }

}
