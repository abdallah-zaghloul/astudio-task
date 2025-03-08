<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use App\Data\User\UserLoginData;
use App\Data\User\UserRegisterData;
use App\Http\Controllers\Controller;
use App\Services\UserAuthService;
use App\Traits\Response;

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
