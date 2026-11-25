<?php

namespace Tests\Support;

use Tests\TestCase;
use App\Models\User;
use App\Models\Grade;
use App\Models\Major;
use App\Models\Alumni;
use App\Models\Student;
use App\Models\SubGrade;
use App\Models\Registrant;
use App\Models\Accountancy;
use App\Models\SettingForm;
use App\Models\AcademicYear;
use App\Models\Level;
use App\Models\StudentGrade;
use App\Models\StudentCapability;
use Illuminate\Support\Facades\Log;
use App\Models\StudentCostCapability;
use Illuminate\Support\Facades\Artisan;

trait DataHelper
{
    /**
     * Mengambil satu tahun ajaran secara acak
     *
     * @return object
     */
    public function academicYear()
    {
        if(AcademicYear::count() == 0) {
            Artisan::call('db:seed --class=AcademicYearSeeder');
        }

        return AcademicYear::inRandomOrder()->first();
    }

    /**
     * Mengambil satu kelas secara acak
     *
     * @return object
     */
    public function grade()
    {
        if(Grade::count() == 0) {
            Artisan::call('db:seed --class=GradeSeeder');
        }

        if(Level::count() == 0) {
            Artisan::call('db:seed --class=LevelSeeder');
        }

        return Grade::with('level')->inRandomOrder()->first();
    }

    /**
     * Mengambil satu sub kelas secara acak
     *
     * @return object
     */
    public function subGrade()
    {
        return SubGrade::inRandomOrder()->first();
    }

    /**
     * Mengambil satu jenjang secara acak
     *
     * @return object
     */
    public function major()
    {
        return Major::inRandomOrder()->first();
    }

    /**
     * Mengambil satu santri secara acak
     *
     * @return object
     */
    public function student()
    {
        return Student::inRandomOrder()->first();
    }

    /**
     * Mengambil satu data kbm santri secara acak
     *
     * @return object
     */
    public function studentGrade()
    {
        StudentGrade::factory(10)->create();
        Artisan::call('db:seed --class=StudentSeeder');
        return StudentGrade::inRandomOrder()->first();
    }

    /**
     * Mengambil satu psb secara acak
     *
     * @return object
     */
    public function registrant()
    {
        return Registrant::inRandomOrder()->first();
    }

    /**
     * Mengambil satu alumni secara acak
     *
     * @return object
     */
    public function alumni()
    {
        if(Alumni::count() == 0) {
            Alumni::factory(10)->create();
        }

        return Alumni::inRandomOrder()->first();
    }

    /**
     * Mengambil satu item kesanggupan secara acak
     *
     * @return object
     */
    public function studentCapability()
    {
        return StudentCapability::inRandomOrder()->first();
    }

    /**
     * Mengambil satu alumni secara acak
     *
     * @return object
     */
    public function user()
    {
        return User::where('role', '!=', 'superadmin')->inRandomOrder()->first();
    }

    /**
     * Mengambil satu akun pembayaran secara acak
     *
     * @param  mixed $is_parent
     * @return object
     */
    public function accountancy($is_parent)
    {
        if (Accountancy::count() == 0) {
            Artisan::call('db:seed --class=AccountancySeeder');
        }
        return Accountancy::where('is_parent', $is_parent)->inRandomOrder()->first();
    }

    /**
     * Mengambil semua data pengaturan form
     *
     * @return object
     */
    public function settingForms()
    {
        return SettingForm::all();
    }

    /**
     * Id label dan status kolom pada form setting
     *
     * @return array
     */
    public function idDataProvider()
    {
        if ($this instanceof TestCase) {
            $this->setUp();
        }

        $data = [];
        $setting_forms = $this->settingForms();

        foreach ($setting_forms->where('group', 'personal data')->pluck('id')->toArray() as $key => $id) {
            $data[] = [$id, $id];
        }

        foreach ($setting_forms->where('sub_group', 'data kesehatan kamu')->whereNotIn('type', ['accordion label'])->pluck('id')->toArray() as $key => $id) {
            $data[] = [$id, $id];
        }

        $data[] = [29, 30];

        foreach ($setting_forms->where('sub_group', 'prestasi dinniyah')->whereNotIn('type', ['accordion label'])->pluck('id')->toArray() as $key => $id) {
            $data[] = [$id, $id];
        }

        $data[] = [34, 35];

        foreach ($setting_forms->where('sub_group', 'ayah kandung & ibu kandung')->whereNotIn('type', ['accordion label'])->pluck('id')->toArray() as $key => $id) {
            $data[] = [$id, $id];
        }

        $data[] = [51, 52];

        foreach ($setting_forms->where('sub_group', 'identitas wali')->whereNotIn('type', ['accordion label'])->pluck('id')->toArray() as $key => $id) {
            $data[] = [$id, $id];
        }

        $data[] = [61, 62];

        return $data;
    }
}
