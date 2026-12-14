<?php

namespace App\Models;

use App\Notifications\AdminResetPasswordNotification;
use Illuminate\Database\Eloquent\Factories\HasFactory;
// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;
use Laravel\Fortify\Contracts\PasskeyUser;
use Laravel\Fortify\PasskeyAuthenticatable;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable implements PasskeyUser
{
    use HasFactory, HasRoles, LogsActivity, Notifiable, PasskeyAuthenticatable, TwoFactorAuthenticatable {
        LogsActivity::shouldLogEvent as protected shouldLogEventWithSpatieRules;
    }

    protected $fillable = ['name', 'mobile', 'avatar', 'email', 'password', 'is_active'];

    protected $hidden = ['password', 'two_factor_secret', 'two_factor_recovery_codes', 'remember_token'];

    public function getDefaultGuardName(): string
    {
        if (auth('admin')->check()) {
            return 'admin';
        }

        return 'web';
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logAll()->useLogName('user');
    }

    protected function shouldLogEvent(string $eventName): bool
    {
        return ActivityLogSetting::isEnabledFor(static::class)
            && $this->shouldLogEventWithSpatieRules($eventName);
    }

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
     * Get the user's initials
     */
    public function initials(): string
    {
        return Str::of($this->name)->explode(' ')->take(2)->map(fn ($word) => Str::substr($word, 0, 1))->implode('');
    }

    public function getRoleNames()
    {
        return $this->roles->pluck('name');
    }

    public function getFormattedRoleNamesAttribute()
    {
        return $this->getRoleNames()->map(fn ($role) => ucfirst(str_replace('-', ' ', $role)))->implode(', ');
    }

    public function sendPasswordResetNotification($token): void
    {
        $this->notify(new AdminResetPasswordNotification($token));
    }
}
