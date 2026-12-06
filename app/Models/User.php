<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['email', 'password', 'role'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const ROLE_SO = 'SO';

    public const ROLE_CBM = 'CBM';

    public const ROLE_TESTER = 'Tester';

    /** @var array<int, string> */
    public const ROLES = [
        self::ROLE_SO,
        self::ROLE_CBM,
        self::ROLE_TESTER,
    ];

    /** @var array<string, string> */
    public const ROLE_LABELS = [
        self::ROLE_SO => 'SO (System Owner)',
        self::ROLE_CBM => 'CBM (Condition Based Maintenance)',
        self::ROLE_TESTER => 'Tester (Testing Semua Role)',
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

    public function isTester(): bool
    {
        return $this->role === self::ROLE_TESTER;
    }

    /**
     * Role aktif pada session saat ini.
     * User selain Tester selalu terkunci ke role miliknya di database.
     */
    public function activeRole(): string
    {
        if ($this->isTester()) {
            $sessionRole = session('login_role');

            if (is_string($sessionRole) && in_array($sessionRole, self::ROLES, true)) {
                return $sessionRole;
            }

            return self::ROLE_TESTER;
        }

        return in_array($this->role, self::ROLES, true)
            ? $this->role
            : self::ROLE_SO;
    }

    public function isCbmView(): bool
    {
        return $this->activeRole() === self::ROLE_CBM;
    }

    public function canAccessWoWrite(): bool
    {
        return in_array($this->activeRole(), [self::ROLE_SO, self::ROLE_TESTER], true);
    }

    public function canAccessCbmWrite(): bool
    {
        return in_array($this->activeRole(), [self::ROLE_CBM, self::ROLE_TESTER], true);
    }

    public function canEditEquipmentStatus(): bool
    {
        return in_array($this->activeRole(), [self::ROLE_SO, self::ROLE_TESTER], true);
    }
}
