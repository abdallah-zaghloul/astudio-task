<?php

namespace Modules\Main\Data\Base;

use Modules\Main\Enums\HTTPErrorCodeEnum;
use Modules\Main\Traits\Response;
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
}
