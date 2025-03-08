<?php

namespace Modules\Main\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Modules\Main\Data\User\UserLoginData;
use Modules\Main\Data\User\UserRegisterData;
use Modules\Main\Http\Controllers\Controller;
use Modules\Main\Services\UserAuthService;
use Modules\Main\Traits\Response;

class UserAuthController extends Controller
{
    use Response;

    public function __construct(
        protected UserAuthService $userAuthService
    ) {
        //
    }


    public function register(UserRegisterData $data): JsonResponse
    {
        $userProfile = $this->userAuthService->register($data);

        return $this->data(
            type: "user",
            data: $userProfile
        );
    }



    public function login(UserLoginData $data): JsonResponse
    {
        $userProfile = $this->userAuthService->login($data);

        return $this->data(
            type: "user",
            data: $userProfile
        );
    }


    public function logout(): JsonResponse
    {
        $this->userAuthService->logout();
        return $this->success();
    }


    public function profile(): JsonResponse
    {
        $user = $this->userAuthService->profile();
        return $this->data(
            type: "user",
            data: $user
        );
    }
}
