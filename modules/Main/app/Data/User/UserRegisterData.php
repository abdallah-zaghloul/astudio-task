<?php

namespace Modules\Main\Data\User;

use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Modules\Main\Data\Base\BaseData;
use Spatie\LaravelData\Support\Validation\ValidationContext;

class UserRegisterData extends BaseData
{
    public function __construct(
        public string $name,
        public string $email,
        public string $password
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
            "email" => [
                "required",
                "email",
                "max:255",
                Rule::unique("users", "email")
            ],
            "password" => [
                "required",
                Password::min(8)
                ->max(20)
                ->mixedCase()
            ],
        ];
    }

}
