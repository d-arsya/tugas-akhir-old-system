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
use App\Notifications\ResetPinNotification;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Student extends Authenticatable
{
    use HasFactory, Notifiable;

    /** The attributes that are mass assignable. */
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

    /** One to one relation with academic year */
    public function academicYear()
    {
        return $this->hasOne(AcademicYear::class, 'id', 'academic_year_id')->withDefault();
    }

    /** One to many relation with students */
    public function studentGrades()
    {
        return $this->hasMany(StudentGrade::class, 'student_id', 'id');
    }

    /** one to many relation with student capability */
    public function studentCapability()
    {
        return $this->hasMany(StudentCapability::class, 'student_id', 'id');
    }

    /** one to many relation with student invoices */
    public function invoices()
    {
        return $this->hasMany(StudentInvoice::class, 'student_id', 'id');
    }

    /** Relasi one to many dengan two factor */
    public function twoFactors()
    {
        return $this->hasMany(TwoFactorStudent::class, 'student_id', 'id');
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

     /** Generate Ip After Register */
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

    /** Update email */
    public function updateEmail($email)
    {
        $this->update([
            'email' => $email,
        ]);
    }

    /** Delete Two Factor Code */
    public function deleteTwoFactorCode($ip)
    {
        $two_factor = $this->twoFactors()->where('two_factor_ip', $ip)->first();

        if ($two_factor) {
            $this->twoFactors()->delete();
        }
    }

    /** Send the password reset notification. */
    public function sendPasswordResetNotification($token)
    {
        try {
            $this->notify(new ResetPassword($token, 'user', $this->SettingSchoolData()));
        } catch (\Throwable $th) {
            Log::info($th->getMessage());
        }
    }

    /** Send the two factor code email verification notification. */
    public function sendEmailTwoFactorNotification($code)
    {
        try {
            $this->notify(new TwoFactorCode($code, $this->SettingSchoolData()));
        } catch (\Throwable $th) {
            Log::info($th->getMessage());
        }
    }

    /** Send the email verification notification. */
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

    /** Mengirim email reset pin */
    public function sendEmailResetPinNotification($token)
    {
        $this->notify(new ResetPinNotification($token, $this->SettingSchoolData()));
    }

    /** Mengambil data profil sekolah */
    public function SettingSchoolData()
    {
        return SettingSchool::first();
    }

    /** Relasi polymorphic One to one dengan ewallet */
    public function ewallet()
    {
        return $this->morphOne(Ewallet::class, 'ewalletable');
    }

    /** Relasi polymorphic One to one dengan ewallet active */
    public function activeEwallet()
    {
        return $this->morphOne(Ewallet::class, 'ewalletable')->where('is_active', 1);
    }

    /** Relasi polymorphic One to one dengan ewallet active dan memiliki transaksi */
    public function activeEwalletAndHasTransactions()
    {
        return $this->activeEwallet()->has('ewalletTransactions');
    }
}
