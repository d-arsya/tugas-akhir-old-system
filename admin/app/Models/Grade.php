<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Grade extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     */
    protected $table = 'grades';

    /**
     * The attributes that aren't mass assignable.
     */
    protected $guarded = [];

    /** Relasi one to one dengan level */
    public function level()
    {
        return $this->hasOne(Level::class, 'id', 'level_id');
    }

    /** Mengambil jumlah student grade yang aktif pada tahun ajaran tertentu */
    public function getTotalStudentGrade(AcademicYear $academic_year)
    {
        return StudentGrade::where([
            'current_academic_year' => $academic_year->year,
            'grade_status'          => 'active',
            'grade'                 => $this->label
        ])->count();
    }

    /** Mengambil status master biaya pada tahun ajaran tertentu */
    public function masterCostStatus(AcademicYear $academic_year)
    {
        $student_cost_term = $academic_year->studentCostTerms()->where([
            'grade'     => $this->label,
            'applied'   => 1
        ]);

        if (!$student_cost_term->exists()) {
            return "<span class='tbr_label tbr_label-danger'>Belum ditentukan</span>";
        }

        return "<span class='tbr_label tbr_label-success'>Sudah ditentukan</span>";
    }

    /** Mengambil note kesanggupan */
    public function getNoteCapability()
    {
        return "Dalam pengerjaan";
    }

    /**
     * Membuat tombol aksi table list kelas
     * pada modul kesanggupan santri
     */
    public function studentCapabilityAction(AcademicYear $academic_year)
    {
        $student_cost_term = $academic_year->studentCostTerms()->where([
            'grade'     => $this->label,
            'applied'   => 1
        ]);

        $student_cost_url = route('studentCost.accounts', [
            'academic_year' => $academic_year->id,
            'grade'         => $this->id
        ]);

        $capability_url = route('studentCapability.capability', [
            'academic_year' => $academic_year->id,
            'grade'         => $this->id
        ]);

        if (!$student_cost_term->exists()) {
            return
            '<div class="action">
                <a  href="' . $student_cost_url . '"
                    data-grade="' . $this->label .'"
                    class="modal-with-zoom-anim ws-normal tbr_academic_year_action tbr_student_cost_btn">
                    <svg id="Group_2494" data-name="Group 2494" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
                        <path id="Path_294" data-name="Path 294" d="M24,0H0V24H24Z" fill="none" fill-rule="evenodd"/>
                        <rect id="Rectangle_1086" data-name="Rectangle 1086" width="2" height="13.961" rx="1" transform="translate(5.039 13) rotate(-90)" fill="#e4007e" opacity="0.3"/>
                        <path id="Path_295" data-name="Path 295" d="M1.707.293A1,1,0,0,0,.293,1.71l6,6.01a1,1,0,0,0,1.383.03l6-5.509A1,1,0,0,0,12.324.764L7.03,5.625Z" transform="translate(10.991 19) rotate(-90)" fill="#e4007e"/>
                    </svg>
                </a>
            </div>';
        }

        return
        '<div class="action">
            <a  href="' . $capability_url . '"
                class="modal-with-zoom-anim ws-normal tbr_academic_year_action">
                <svg id="Group_2494" data-name="Group 2494" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
                    <path id="Path_294" data-name="Path 294" d="M24,0H0V24H24Z" fill="none" fill-rule="evenodd"/>
                    <rect id="Rectangle_1086" data-name="Rectangle 1086" width="2" height="13.961" rx="1" transform="translate(5.039 13) rotate(-90)" fill="#e4007e" opacity="0.3"/>
                    <path id="Path_295" data-name="Path 295" d="M1.707.293A1,1,0,0,0,.293,1.71l6,6.01a1,1,0,0,0,1.383.03l6-5.509A1,1,0,0,0,12.324.764L7.03,5.625Z" transform="translate(10.991 19) rotate(-90)" fill="#e4007e"/>
                </svg>
            </a>
        </div>';
    }
}
