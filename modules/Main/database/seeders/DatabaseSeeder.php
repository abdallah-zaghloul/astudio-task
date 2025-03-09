<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Hash;
use Illuminate\Database\Seeder;
use App\Models\User;
use Laravel\Passport\Passport;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        static::generateTestUser();
    }

    public static function generateTestUser(): User
    {
        static::setPassportServerClientCredentials();
        return User::updateOrCreate(
            [
                'email' => ($email = '3bdallahzaghloul@gmail.com')
            ],
            [
                'name' => 'Abdallah Zaghloul',
                'email' => $email,
                'password' => 'Password-1234', //password automatically hashed due to casting in User model
            ]
        );
    }

    protected static function setPassportServerClientCredentials(): void
    {
        Passport::client()->updateOrCreate([
            'id' => config('passport.personal_access_client.id'),
        ], [
            'id' => config('passport.personal_access_client.id'),
            'secret' => config('passport.personal_access_client.secret'),
            'redirect' => config('app.url'),
            'name' => 'Laravel Personal Access Client',
            'personal_access_client' => true,
            'password_client' => false,
            'revoked' => false
        ]);

        Passport::personalAccessClient()->updateOrCreate([
            'client_id' => config('passport.personal_access_client.id'),
        ]);
    }
}
