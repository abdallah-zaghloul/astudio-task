<?php

namespace Modules\Main\Traits;

use Illuminate\Http\Exceptions\HttpResponseException;
use Modules\Main\Enums\HTTPErrorCodeEnum;
use Symfony\Component\HttpFoundation\Response as Code;
use function Illuminate\Support\enum_value;


trait Response
{
    public static function success(?string $message = null)
    {
        return response()->json(
            data: [
                "message" => $message ?? trans("response.success"),
                "type" => "success",
            ],
            status: Code::HTTP_OK
        );
    }



    public static function data(string $type, mixed $data, string $message)
    {
        return response()->json(
            data: [
                "message" => $message,
                "type" => $type,
                $type => $data
            ]
        );
    }



    public static function error(
        HTTPErrorCodeEnum|int $code,
        mixed $errors = [],
        ?string $message = null,
        ?string $type = "error",
        bool $shouldThrow = true
    ) {

        $response = response()->json(
            data: collect([
                "message" => $message ?? trans("response.error"),
                "type" => $type,
            ])->when(
                    filled($errors),
                    fn($data) => $data->put($type, $errors)
                ),
            status: enum_value($code)
        );

        return when(
            $shouldThrow,
            fn() => throw new HttpResponseException($response),
            $response
        );
    }
}
