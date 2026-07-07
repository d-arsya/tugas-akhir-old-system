<?php

namespace App\Models;

use Carbon\Carbon;
use App\Notifications\VerifyEmail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\URL;
use App\Notifications\ResetPassword;
use App\Notifications\TwoFactorCode;
use Illuminate\Support\Facades\Config;
use Illuminate\Notifications\Notifiable;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Notifications\RegistrantPasswordNotification;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Member extends Authenticatable implements MustVerifyEmail
{
    use HasFactory, Notifiable;

    protected $table = 'registrants';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $guarded = [];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    /**
     * Relasi one to many dengan two factor
     *
     * @return void
     */
    public function twoFactors()
    {
        return $this->hasMany(TwoFactorMember::class, 'registrant_id', 'id');
    }

    /**
     * Relasi one to one dengan level
     *
     * @return void
     */
    public function level()
    {
        return $this->hasOne(Level::class, 'id', 'level_id')->withDefault();
    }

    /**
     * Relasi one to one dengan level
     *
     * @return void
     */
    public function academicYear()
    {
        return $this->hasOne(AcademicYear::class, 'id', 'academic_year_id')->withDefault();
    }

    /**
     * Relasi one to many dengan disease history
     *
     * @return void
     */
    public function diseaseHistories()
    {
        return DiseaseHistory::where([
            'society_id' => $this->id,
            'society' => 'registrant'
        ])->get();
    }

    /**
     * Generate Two Factor Code
     *
     * @return string
     */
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

    /**
     * Generate Ip After Register
     *
     * @return string
     */
    public function generateIpAfterRegister($ip)
    {
        if ($this->twoFactors->contains('two_factor_ip', $ip)) {
            $this->twoFactors->where('two_factor_ip', $ip)->first()->update([
                'two_factor_ip' => $ip,
            ]);
        } else {
            $this->twoFactors()->create([
                'two_factor_ip' => $ip,
            ]);
        }
    }

    /**
     * Reset Two Factor Code
     *
     * @param string $ip
     *
     * @return void
     */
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

    /**
     * Delete Two Factor Code
     *
     * @param string $ip
     *
     * @return void
     */
    public function deleteTwoFactorCode($ip)
    {
        $two_factor = $this->twoFactors()->where('two_factor_ip', $ip)->first();

        if ($two_factor) {
            $this->twoFactors()->delete();
        }
    }

    /**
     * Send the password reset notification.
     *
     * @param  string  $token
     * @return void
     */
    public function sendPasswordResetNotification($token)
    {
        try {
            $this->notify(new ResetPassword($token, 'user', $this->SettingSchoolData()));
        } catch (\Throwable $th) {
            Log::info($th->getMessage());
        }
    }

    /**
     * Mengirim password ke email pendaftar
     *
     * @return void
     */
    public function sendPasswordNotification($password)
    {
        try {
            $this->notify(new RegistrantPasswordNotification($password, $this->SettingSchoolData()));
        } catch (\Throwable $th) {
            Log::info($th->getMessage());
        }
    }

    /**
     * Send the email verification notification.
     *
     * @return void
     */
    public function sendEmailVerificationNotification()
    {
        $verifyUrl = URL::temporarySignedRoute('verification.verify', Carbon::now()->addMinutes(Config::get('auth.verification.expire', 60)), [
            'id' => $this->getKey(),
            'hash' => sha1($this->getEmailForVerification()),
        ]);
        try {
            $this->notify(new VerifyEmail($verifyUrl, $this->SettingSchoolData()));
        } catch (\Throwable $th) {
            Log::info($th->getMessage());
        }
    }

    /**
     * Send the two factor code email verification notification.
     *
     * @param  mixed $code
     * @return void
     */
    public function sendEmailTwoFactorNotification($code)
    {
        try {
            $this->notify(new TwoFactorCode($code, $this->SettingSchoolData()));
        } catch (\Throwable $th) {
            Log::info($th->getMessage());
        }
    }

    /**
     * Mengambil data profil sekolah
     *
     * @return void
     */
    public function SettingSchoolData()
    {
        return SettingSchool::first();
    }
}
