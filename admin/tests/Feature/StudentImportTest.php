<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\AcademicYear;
use Tests\Support\DataHelper;
use Tests\Support\Superadmin;
use Illuminate\Http\UploadedFile;
use Tests\Support\RegistrantValidData;
use Illuminate\Support\Facades\Storage;
use Illuminate\Foundation\Testing\RefreshDatabase;

class StudentImportTest extends TestCase
{
    use RefreshDatabase, Superadmin, RegistrantValidData, DataHelper;

    /**
     * @dataProvider file_name
     */
    public function test_can_import_excel($filename, $status_code)
    {
        $response = $this->actingAs($this->superadmin())
            ->json('POST', route('student.import', $this->academicYear()->id), [
                'file' => new UploadedFile(
                    Storage::disk('public')->path($filename),
                    $filename,
                    NULL,
                    NULL,
                    TRUE
                ),
                'grade' => $this->grade()->label,
                'sub_grade' => $this->subGrade()->label
            ]);

        $response->assertStatus($status_code);
    }

    public function file_name()
    {
        return [
            ['student-import.xlsx', 200],
            ['student-import-some-fail.xlsx', 200],
            ['student-import-empty.xlsx', 500],
            ['student-import-fail.xlsx', 500],
        ];
    }

    /**
     * @test
     */
    public function check_data_same()
    {
        $filename = 'student-import-same-data.xlsx';
        $grade = $this->grade()->label;
        $sub_grade = $this->subGrade()->label;

        $response = $this->actingAs($this->superadmin())
            ->json('POST', route('student.import', $this->academicYear()->id), [
                'file' => new UploadedFile(
                    Storage::disk('public')->path($filename),
                    $filename,
                    NULL,
                    NULL,
                    TRUE
                ),
                'grade' => $grade,
                'sub_grade' => $sub_grade
            ]);

        $response->assertOk();
        $this->assertDatabaseHas('student_grades', $this->registrantValidData()->merge([
            'grade' => $grade,
            'sub_grade' => $sub_grade
        ])->toArray());
        $this->assertDatabaseHas('disease_histories', $this->diseaseHistoriesValidData()->merge(['society' => 'student'])->toArray());
    }
}
