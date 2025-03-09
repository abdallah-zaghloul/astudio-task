<?php

namespace App\Data\Base;

use App\Enums\HTTPErrorCodeEnum;
use App\Models\User;
use App\Traits\Response;
use Spatie\LaravelData\Data;
use Illuminate\Validation\Validator;

abstract class BaseData extends Data
{
    use Response;
    public static function withValidator(Validator $validator): void
    {
        if ($validator->fails()) {
            static::error(
                code: HTTPErrorCodeEnum::UNPROCESSABLE_ENTITY,
                errors: $validator->errors(),
            );
        }
    }

    public function onlyFilled(): array
    {
        return array_filter($this->toArray(), fn($value) => filled($value));
    }

    public static function user(string|null $guard = null): ?User
    {
        return request()->user($guard);
    }
}
