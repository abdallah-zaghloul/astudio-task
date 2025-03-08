<?php

namespace Modules\Main\Data\Auth;

use Illuminate\Support\Carbon;
use Modules\Main\Data\Base\BaseData;
use Spatie\LaravelData\Attributes\Computed;


class TokenData extends BaseData
{
    #[Computed]
    public ?int $expire_in_min;
    public function __construct(
        public string $access_token,
        public ?Carbon $expires_at,

    ) {
        $this->expire_in_min = when(
            filled($this->expires_at),
            now()->diffInMinutes($this->expires_at),
            config("passport.personal_access_token.expiry_in_min")
        );
    }
}
