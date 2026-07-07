<?php

namespace App\Models;

use App\Traits\Models\SocietyGetterTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Alumni extends Model
{
    use HasFactory, SocietyGetterTrait;

    /**
     * The attributes that aren't mass assignable.
     *
     * @var array
     */
    protected $guarded = [];

    /**
     * Relasi one to many dengan disease history
     *
     * @return collection
     */
    public function diseaseHistories()
    {
        return DiseaseHistory::where([
            'society_id' => $this->id,
            'society' => 'alumni'
        ])->get();
    }

    /**
     * Relasi one to one dengan tahun ajaran
     *
     * @return mixed
     */
    public function academicYear()
    {
        return $this->hasOne(AcademicYear::class, 'id', 'academic_year_id')->withDefault();
    }

    /**
     * Relasi one to one dengan jenjang
     *
     * @return mixed
     */
    public function level()
    {
        return $this->hasOne(Level::class, 'id', 'level_id')->withDefault();
    }

    /**
     * Memformat status pernikahan
     *
     * @return string
     */
    public function getFormatedMarriageStatusAttribute()
    {
        switch ($this->marriage_status) {
            case 'married':
                return 'Menikah';
                break;

            case 'single':
                return 'Belum Menikah';
                break;

            default:
                return "-";
                break;
        }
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
