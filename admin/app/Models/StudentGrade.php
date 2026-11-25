<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\Models\SocietyGetterTrait;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class StudentGrade extends Model
{
    use HasFactory, SocietyGetterTrait, SoftDeletes;

    /**
     * The attributes that aren't mass assignable.
     */
    protected $guarded = [];

    /**
     * One to one relation with student account
     */
    public function student()
    {
        return $this->hasOne(Student::class, 'id', 'student_id')->withDefault();
    }

    /**
     * One to one relation with grade
     */
    public function hasGrade()
    {
        return (object) ['name' => 'IT'];
    }

    /**
     * One to one relation with level
     */
    public function level()
    {
        return $this->hasOne(Level::class, 'id', 'level_id')->withDefault();
    }

    /**
     * one to many relation with student invoice
     */
    public function studentInvoices()
    {
        return $this->hasMany(StudentInvoice::class, 'student_grade_id', 'id');
    }

    /**
     * one to many relation with student transaction
     */
    public function studentTransactions()
    {
        return $this->hasMany(StudentTransaction::class, 'student_grade_id', 'id');
    }

    /** Relasi one to one dangan StudentCapabilities */
    public function StudentCapabilities()
    {
        return $this->hasMany(StudentCapability::class, 'student_grade_id');
    }

    /**
     * Relasi one to many dengan disease history
     */
    public function diseaseHistories()
    {
        return DiseaseHistory::where([
            'society_id' => $this->id,
            'society' => 'student'
        ])->get();
    }

    /**
     * Menghapus riwayat penyakit pendaftar
     */
    public function deleteDiseaseHistories()
    {
        foreach ($this->diseaseHistories() as $key => $disease_history) {
            $disease_history->delete();
        }
    }

    /**
     * Delete the model from the database.
     */
    public function delete()
    {
        $this->deleteDiseaseHistories();

        $student_id = $this->student_id;

        parent::delete();

        if (!$this->where('student_id', $student_id)->count()) {
            $this->student()->delete();
        }
    }

    /**
     * Alamat lengkap untuk excel
     */
    public function getFullAddressExcelAttribute()
    {
        return
            $this->street . ', RT ' . $this->rw . ', RW ' . $this->rt .
            ', <br/> Dusun ' . $this->sub_village .
            ', <br/> Kelurahan ' . $this->village . ', ' . '<br/>' .
            getDistrictName($this->district_id) . ', ' . '<br/>' .
            getRegencyName($this->regency_id) . ', ' . '<br/>' .
            getProvinceName($this->province_id);
    }

    /**
     * Memformat status orang tua ke bahasa indonesia.
     */
    public function getTranslateParentStatusAttribute()
    {
        if($this->parent_status == null) {
            return null;
        }

        return [
            'father&mother' => 'Ayah dan Ibu',
            'fatherless' => 'Yatim',
            'motherless' => 'Piatu',
            'orphan' => 'Yatim Piatu'
        ][$this->parent_status];
    }

    /**
     * Mengambil jumlah kesanggupuan siswa
     * untuk datatable list kesanggupan
     */
    public function getStudentCapabilityCountAttribute()
    {
        $total = $this->studentCapabilities->count();
        $alreadyHasCapability = $total ? 'Sudah memiliki kesanggupan' : 'Belum memiliki kesanggupan';

        return "<span class='d-none'>$alreadyHasCapability</span> $total Kesanggupan";
    }
}
