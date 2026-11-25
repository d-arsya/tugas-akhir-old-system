<?php

namespace App\Models;

use App\Notifications\ResetPinNotification;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class Merchant extends Model
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'unique_number',
        'phone',
        'photo',
        'address',
        'user_id',
        'name',
        'email',
        'email_verified_at',
        'password',
        'remember_token',
        'merchant_name',
        'gender',
        'is_blocked',
    ];

    /** Relasi polymorphic One to one dengan ewallet */
    public function ewallet()
    {
        return $this->morphOne(Ewallet::class, 'ewalletable');
    }

    /** Mengirim email reset pin */
    public function sendEmailResetPinNotification($token)
    {
        $settingSchoolData = SettingSchool::first();
        $this->notify(new ResetPinNotification($token, $settingSchoolData));
    }
}
