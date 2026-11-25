<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Grade;
use App\Models\Student;
use App\Models\SubGrade;
use Illuminate\Support\Arr;
use App\Models\AcademicYear;
use App\Models\StudentGrade;
use Tests\Support\DataHelper;
use Tests\Support\Superadmin;
use Tests\Support\SocietyData;
use Tests\Support\DatatableTest;
use Illuminate\Support\Facades\Log;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class StudentTest extends TestCase
{
    use RefreshDatabase, Superadmin, SocietyData, WithFaker, DataHelper, DatatableTest;

    /**
     * @test
     */
    public function index_page()
    {
        $response = $this->actingAs($this->superadmin())->get(route('student.index'));

        $response->assertOk();
        $this->datatable_test(route('student.academicYearList'));
    }

    /**
     * @test
     */
    public function grade_page()
    {
        $response = $this->actingAs($this->superadmin())->get(route('student.grades', $this->academicYear()->id));

        $response->assertOk();
        $this->datatable_test(route('student.gradeList', $this->academicYear()->id));
    }

    /**
     * @test
     */
    public function chooseGradeSubGrade()
    {
        $response = $this->actingAs($this->superadmin())->json('POST', route('student.selectGrade', $this->academicYear()->id), [
            'grade' => $this->grade()->label,
            'sub_grade' => $this->subGrade()->label
        ]);

        $response->assertOk();
    }

    /**
     * @test
     */
    public function import_page()
    {
        $response = $this->actingAs($this->superadmin())->get(route('student.import', [
            'academic_year' => $this->academicYear()->id,
            'grade' => $this->grade()->label,
            'sub_grade' => $this->subGrade()->label
        ]));

        $response->assertOk();
    }

    /**
     * @test
     */
    public function downloadTemplate()
    {
        $response = $this->actingAs($this->superadmin())->get(route('student.exportTemplate', $this->academicYear()->id));

        $response->assertOk();
        $response->assertDownload('"Template import santri.xlsx"');
    }

    /**
     * @test
     */
    public function next_grade()
    {
        $student_grade = $this->studentGrade();
        $response = $this->actingAs($this->superadmin())->json('POST', route('student.nextGrades'), [
            'id' => [$student_grade->id]
        ]);

        $response->assertOk();
        $this->assertDatabaseHas('student_grades', array_merge($student_grade->only('student_id'), ['grade' => $student_grade->grade + 1]));
        $this->datatable_test(route('student.studentList', [
            'academic_year' => getAcademicYearId($student_grade->current_academic_year),
            'grade' => $student_grade->grade,
            'level_id' => $student_grade->level_id
        ]));
    }

    /**
     * @test
     */
    public function stay_class()
    {
        $student_grade = $this->studentGrade();
        $response = $this->actingAs($this->superadmin())->json('POST', route('student.stayGrades'), [
            'id' => [$student_grade->id]
        ]);

        $response->assertOk();
        $this->assertDatabaseHas('student_grades', array_merge($student_grade->only(['student_id', 'grade']), ['grade_note' => 'tinggal kelas']));
        $this->datatable_test(route('student.studentList', [
            'academic_year' => getAcademicYearId($student_grade->current_academic_year),
            'grade' => $student_grade->grade,
            'level_id' => $student_grade->level_id
        ]));
    }

    /**
     * @test
     */
    public function update_major()
    {
        $student_grade = $this->studentGrade();
        $major = $this->major();
        $response = $this->actingAs($this->superadmin())->json('POST', route('student.updateMajor'), [
            'id' => [$student_grade->id],
            'major' => $major->name
        ]);

        $response->assertOk();
        $this->assertDatabaseHas('student_grades', array_merge($student_grade->only(['student_id']), ['major_name' => $major->name]));
        $this->datatable_test(route('student.studentList', [
            'academic_year' => getAcademicYearId($student_grade->current_academic_year),
            'grade' => $student_grade->grade,
            'level_id' => $student_grade->level_id
        ]));
    }

    /**
     * @test
     */
    public function update_account_status()
    {
        $student_grade = $this->studentGrade();
        $blocked = rand(0, 1);

        $response = $this->actingAs($this->superadmin())->json('POST', route('student.updateMajor'), [
            'id' => [$student_grade->id],
            'is_blocked' => $blocked
        ]);

        $response->assertOk();
        $this->assertDatabaseHas('students', ['id' => $student_grade->student_id, 'is_blocked' => $blocked]);
        $this->datatable_test(route('student.studentList', [
            'academic_year' => getAcademicYearId($student_grade->current_academic_year),
            'grade' => $student_grade->grade,
            'level_id' => $student_grade->level_id
        ]));
    }

    /**
     * @test
     */
    public function students()
    {
        $param = [
            'academic_year' => $this->studentGrade()->student->academic_year_id,
            'grade' => $this->studentGrade()->grade,
            'level_id' => $this->studentGrade()->level_id
        ];

        $response = $this->actingAs($this->superadmin())->get(route('student.students', $param));

        $response->assertOk();
        $this->datatable_test(route('student.studentList', $param));
    }

    /**
     * @test
     */
    public function edit_student()
    {
        $response = $this->actingAs($this->superadmin())->get(route('student.edit', $this->student()->id));

        $response->assertOk();
    }

    /**
     * @test
     */
    public function update_student()
    {
        $student_grade = $this->studentGrade();
        $student_data = array_merge(
            [
                'nis'                   => '2000001',
                'academic_year'         => $this->academicYear()->id,
                'level_id'              => $student_grade->level_id,
                'is_blocked'            => 1,
                'current_academic_year' => $this->academicYear()->year
            ],
            $this->allData(),
        );

        $response = $this->actingAs($this->superadmin())->json('PATCH', route('student.update', $student_grade->id), $student_data);

        $response->assertOk();
        $this->assertDatabaseHas('student_grades', Arr::except($student_data, ['nis', 'disease_name', 'disease_status', 'is_blocked', 'registration_path', 'email', 'password', 'academic_year']));
        $this->datatable_test(route('student.studentList', [
            'academic_year' => getAcademicYearId($student_grade->current_academic_year),
            'grade'         => $student_grade->grade,
            'level_id'      => $student_grade->level_id
        ]));
    }

    /**
     * @test
     */
    public function delete_student()
    {
        $student_grade = $this->studentGrade();
        $param = [
            'academic_year' => getAcademicYearId($student_grade->current_academic_year),
            'grade'         => $student_grade->grade,
            'level_id'      => $student_grade->level_id
        ];

        $response = $this->actingAs($this->superadmin())->json('DELETE', route('student.delete', $student_grade->id));

        $response->assertOk();

        $this->assertDatabaseMissing('student_grades', ['id' => $student_grade->id]);
        $this->assertDatabaseMissing('disease_histories', ['society_id' => $student_grade->id, 'society' => 'student']);
        $this->datatable_test(route('student.studentList', $param));
    }
}
