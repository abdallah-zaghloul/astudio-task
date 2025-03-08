<?php

namespace App\Services;

use Hash;
use App\Data\User\UserLoginData;
use App\Data\User\UserProfileData;
use App\Data\User\UserRegisterData;
use App\Enums\HTTPErrorCodeEnum;
use App\Models\User;
use App\Traits\Response;

class UserAuthService
{
    use Response;

    protected string $guard = "api";
    protected bool $logOutOldDevices = true;


    /**
     * Create a new class instance.
     */
    public function __construct(
        protected User $userRepository
    ) {
        //
    }


    /**
     * Summary of register
     * @param UserRegisterData $data
     * @return UserProfileData
     */
    public function register(UserRegisterData $data): UserProfileData
    {
        /** @var User $user */
        $user = $this->userRepository->create($data->toArray());
        $user->setTokenAttribute($this->logOutOldDevices);
        return UserProfileData::from($user);
    }


    /**
     * Summary of login
     * @param UserLoginData $data
     * @return UserProfileData
     */
    public function login(UserLoginData $data): UserProfileData
    {
        /** @var User $user */
        $user = $this->userRepository->firstWhere($data->only("email")->toArray());
        when(
            Hash::check($data->password, $user->password),
            fn() => $user->setTokenAttribute($this->logOutOldDevices),
            fn() => $this->error(HTTPErrorCodeEnum::UNAUTHORIZED)
        );

        return UserProfileData::from($user);
    }


    /**
     * Summary of logout
     * @return bool
     */
    public function logout(): bool
    {
        /** @var User $user */
        $user = auth($this->guard)->user();
        return (bool) $user?->tokens()?->delete();
    }


    /**
     * Summary of profile
     * @return UserProfileData
     */
    public function profile(): UserProfileData
    {
        /** @var User $user */
        $user = auth($this->guard)->user();
        //refresh user token
        $user->setTokenAttribute($this->logOutOldDevices);
        return UserProfileData::from($user);
    }
}
