<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\URL;
use Illuminate\Notifications\Notifiable;
use App\Traits\Models\SocietyGetterTrait;
use App\Notifications\RegistrantEmailVerify;
use App\Notifications\InvalidDataNotification;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Notifications\RegistrantPasswordNotification;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Registrant extends Authenticatable implements MustVerifyEmail
{
    use HasFactory, Notifiable, SocietyGetterTrait;

    /**
     * Attribute yang tidak boleh mass assignment
     *
     * @var array
     */
    protected $guarded = [];

    /**
     * One to one relation with academic year
     *
     * @return mixed
     */
    public function academicYear()
    {
        return $this->hasOne(AcademicYear::class, 'id', 'academic_year_id');
    }

    /**
     * One to one relation with level
     *
     * @return mixed
     */
    public function level()
    {
        return $this->hasOne(Level::class, 'id', 'level_id');
    }

    /**
     * One to one relation with major
     *
     * @return mixed
     */
    public function grade()
    {
        return (object) ['name' => 'IT'];
    }

    /**
     * Relasi one to many dengan disease history
     *
     * @return collection
     */
    public function diseaseHistories()
    {
        return DiseaseHistory::where([
            'society_id' => $this->id,
            'society' => 'registrant'
        ])->get();
    }

    /**
     * Mengirim email verifikasi notifikasi
     *
     * @return void
     */
    public function sendEmailVerificationNotification()
    {
        try {
            $verification_url = URL::temporarySignedRoute(
                'registrant.verification.verify',
                Carbon::now()->addMinutes(config('auth.verification.expire', 60)),
                [
                    'id' => $this->getKey(),
                    'hash' => sha1($this->getEmailForVerification()),
                ]
            );
            $verification_url = str_replace(env('APP_URL'), env('REGISTRANT_URL'), $verification_url);

            $this->notify(new RegistrantEmailVerify($verification_url, $this->SettingSchoolData()));
        } catch (\Throwable $th) {
            Log::info($th->getMessage());
        }
    }

    /**
     * Mengirim password ke email pendaftar
     *
     * @return mixed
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
     * Mengirim pemberitahuan data invalid ke email pendaftar
     *
     * @return mixed
     */
    public function sendInvalidDataNotification()
    {
        try {
            $this->notify(new InvalidDataNotification($this->SettingSchoolData()));
        } catch (\Throwable $th) {
            Log::info($th->getMessage());
        }
    }

    /**
     * Mengambil data profil sekolah
     *
     * @return mixed
     */
    public function SettingSchoolData()
    {
        return SettingSchool::first();
    }

    /**
     * Delete the model from the database.
     *
     * @return void
     */
    public function delete()
    {
        $this->deleteDiseaseHistories();
        parent::delete();
    }

    /**
     * Menghapus riwayat penyakit pendaftar
     *
     * @return mixed
     */
    public function deleteDiseaseHistories()
    {
        foreach ($this->diseaseHistories() as $key => $disease_history) {
            $disease_history->delete();
        }
    }
}
