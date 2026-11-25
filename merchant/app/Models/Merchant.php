<?php

namespace App\Models;

use App\Models\Auth\TwoFactor;
use App\Notifications\ResetPinNotification;
use App\Notifications\TwoFactorNotification;
use App\Notifications\VerifyEmailNotification;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Config;
use Log;
use URL;

class Merchant extends Authenticatable
{
    use Notifiable;

    /**
     * Define fillable columns.
     */
    protected $fillable = [
        'name',
        'merchant_name',
        'phone',
        'address',
        'email',
        'password',
        'enabled_2fa',
        'email_verified_at',
        'photo',
    ];

    /**
     * Define relationship with merchant_two_factors table.
     */
    public function twoFactors(): HasMany
    {
        return $this->hasMany(TwoFactor::class);
    }

    /**
     * Define relationship with ewallets table.
     */
    public function ewallet()
    {
        return $this->morphOne(Ewallet::class, 'ewalletable');
    }

    /**
     * Generate two factors if enabled.
     */
    public function generateTwoFactorCode($ip): int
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

    /**
     * Send two factor notification.
     */
    public function sendEmailTwoFactorNotification($code): void
    {
        try {
            $this->notify(new TwoFactorNotification($code, SettingSchool::first()));
        } catch (\Throwable $th) {
            info($th);
        }
    }

    /**
     * Reset two factor code.
     */
    public function resetTwoFactorCode($ip): void
    {
        $two_factor = $this->twoFactors()->where('two_factor_ip', $ip)->first();

        if ($two_factor) {
            $this->twoFactors()->update([
                'two_factor_code' => null,
                'two_factor_expires_at' => null,
            ]);
        }
    }

    /**
     * Delete two factor code.
     */
    public function deleteTwoFactorCode($ip): void
    {
        $two_factor = $this->twoFactors()->where('two_factor_ip', $ip)->first();

        if ($two_factor) {
            $this->twoFactors()->delete();
        }
    }

    /**
     * Send email verification notification.
     */
    public function sendEmailVerificationNotification()
    {
        $verifyUrl = URL::temporarySignedRoute('verification.verify', Carbon::now()->addMinutes(Config::get('auth.verification.expire', 60)), [
            'id' => $this->getKey(),
            'hash' => sha1($this->getEmailForVerification()),
        ]);
        try {
            $this->notify(new VerifyEmailNotification($verifyUrl, SettingSchool::first()));
        } catch (\Throwable $th) {
            Log::info($th->getMessage());
        }
    }

    /**
     * Send email reset pin notification.
     */
    public function sendEmailResetPinNotification($token)
    {
        $this->notify(new ResetPinNotification($token, SettingSchool::first()));
    }
}
