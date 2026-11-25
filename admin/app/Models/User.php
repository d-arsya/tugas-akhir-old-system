<?php

namespace App\Models;

use App\Notifications\ResetPasswordNotification;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /** The attributes that aren't mass assignable. */
    protected $guarded = [];

    /** The attributes that should be hidden for arrays. */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /** The attributes that should be cast to native types. */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    /** Relasi one to many dengan two factor */
    public function twoFactors()
    {
        return $this->hasMany(TwoFactor::class, 'user_id', 'id');
    }

    /** Generate Two Factor Code */
    public function generateTwoFactorCode($ip)
    {
        $code = rand(100000, 999999);

        if ($this->twoFactors->contains('two_factor_ip', $ip)) {
            $this->twoFactors->where('two_factor_ip', $ip)->first()->update([
                'two_factor_ip' => $ip,
                'two_factor_code' => $code,
                'two_factor_expires_at' => now()->addMinutes(config('auth.two_factor_expired')),
            ]);
        } else {
            $this->twoFactors()->create([
                'two_factor_ip' => $ip,
                'two_factor_code' => $code,
                'two_factor_expires_at' => now()->addMinutes(config('auth.two_factor_expired')),
            ]);
        }

        return $code;
    }

    /** Reset Two Factor Code */
    public function resetTwoFactorCode($ip)
    {
        $two_factor = $this->twoFactors()->where('two_factor_ip', $ip)->first();

        if ($two_factor) {
            $this->twoFactors()->update([
                'two_factor_code' => null,
                'two_factor_expires_at' => null,
            ]);
        }
    }

    /** Delete Two Factor Code */
    public function deleteTwoFactorCode($ip)
    {
        $two_factor = $this->twoFactors()->where('two_factor_ip', $ip)->first();

        if ($two_factor) {
            $this->twoFactors()->delete();
        }
    }

    /** Check if user is superadmin */
    public function isSuperadmin()
    {
        return $this->role == 'Superadmin' ? true : false;
    }

    /** Check if user is Admin */
    public function isAdmin()
    {
        return $this->role == 'Admin' ? true : false;
    }

    /** Check if user is Bendahara */
    public function isBendahara()
    {
        return $this->role == 'Bendahara' ? true : false;
    }

    /** Check if user is Kasir E-Wallet */
    public function isCashier()
    {
        return $this->role == 'Kasir E-Wallet' ? true : false;
    }

    /** Check if user is Merchant */
    public function isMerchant()
    {
        return $this->role == 'Merchant' ? true : false;
    }

    public function merchant()
    {
        return $this->hasOne(Merchant::class);
    }

    /** Send the password reset notification. */
    public function sendPasswordResetNotification($token)
    {
        $user = $this->where('email', $this->email)->first();
        $this->notify(new ResetPasswordNotification($token, $this->email, 'user', $user));
    }
}
