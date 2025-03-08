<?php

namespace App\Data\User;

use Illuminate\Support\Carbon;
use App\Data\Auth\TokenData;
use App\Data\Base\BaseData;
use App\Models\User;
use Spatie\LaravelData\Data;
use Illuminate\Validation\Validator;
use Spatie\LaravelData\Attributes\Validation\Rule;
use Spatie\LaravelData\Attributes\Optional;


class UserProfileData extends BaseData
{
    public function __construct(
        public ?string $name,
        public string $email,
        public ?Carbon $created_at,
        public ?Carbon $updated_at,
        public ?Carbon $deleted_at,
        public ?Carbon $email_verified_at,

        public TokenData $token
    ) {
    }
}
