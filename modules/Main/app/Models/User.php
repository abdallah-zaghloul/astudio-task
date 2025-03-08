<?php

namespace Modules\Main\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Carbon;
use Laravel\Passport\HasApiTokens;
use Modules\Main\Data\Auth\TokenData;
/**
 * Summary of User
 * @property int $id
 * @property string $name
 * @property string $email
 * @property string $password
 * @property ?Carbon $email_verified_at
 * @property ?TokenData $token
 */
class User extends Authenticatable
{
    /** @use HasFactory<\Modules\Main\Database\FactoriesUserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }


    /**
     * Summary of setTokenAttribute
     * @param bool $logOutOldDevices
     * @return void
     */
    public function setTokenAttribute(bool $logOutOldDevices = true)
    {
        $logOutOldDevices and $this->tokens()->delete();
        /** @var \Laravel\Passport\Token|\Laravel\Passport\TransientToken|null $token */
        $token = $this->createToken("personal_access_token");
        $this->withAccessToken($token);
    }


    /**
     * Summary of getTokenAttribute
     * @return TokenData
     */
    public function getTokenAttribute(): TokenData
    {
        return TokenData::from([
            "access_token" => $this->accessToken?->accessToken ?? request()->bearerToken(),
            "expires_at" => $this->accessToken?->token?->expires_at ?? $this->token()?->expires_at,
        ]);
    }
}
