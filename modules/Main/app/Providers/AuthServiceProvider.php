<?php

namespace Modules\Main\Providers;

use Illuminate\Auth\AuthServiceProvider as BaseAuthServiceProvider;
use Laravel\Passport\Passport;

class AuthServiceProvider extends BaseAuthServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        Passport::ignoreRoutes();
    }


    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Passport::hashClientSecrets();
        Passport::personalAccessTokensExpireIn(
            date: now()->addMinutes(config('passport.personal_access_token.expire_in_min'))
        );

        /*** Third-Party
            Passport::tokensExpireIn(now()->addDays(15));
            Passport::refreshTokensExpireIn(now()->addDays(30));
        **/
    }
}
