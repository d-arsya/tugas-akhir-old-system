<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\AcademicYear;
use Tests\Support\DataHelper;
use Tests\Support\Superadmin;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Facades\Excel;
use Tests\Support\RegistrantValidData;
use Illuminate\Support\Facades\Storage;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class RegistrantImportTest extends TestCase
{
    use RefreshDatabase, Superadmin, RegistrantValidData, DataHelper;

    /**
     * @dataProvider file_name
     */
    public function test_can_import_excel($filename, $status_code)
    {
        $response = $this->actingAs($this->superadmin())
            ->json('POST', route('registrant.import', $this->academicYear()->id), [
                'file' => new UploadedFile(
                    Storage::disk('public')->path($filename),
                    $filename,
                    NULL,
                    NULL,
                    TRUE
                )
            ]);

        $response->assertStatus($status_code);
    }

    public function file_name()
    {
        return [
            ['registrant-import.xlsx', 200],
            ['registrant-import-some-fail.xlsx', 200],
            ['registrant-import-empty.xlsx', 500],
            ['registrant-import-fail.xlsx', 500],
        ];
    }

    /**
     * @test
     */
    public function check_data_same()
    {
        $filename = 'registrant-import-same-data.xlsx';

        $response = $this->actingAs($this->superadmin())
            ->json('POST', route('registrant.import', $this->academicYear()->id), [
                'file' => new UploadedFile(
                    Storage::disk('public')->path($filename),
                    $filename,
                    NULL,
                    NULL,
                    TRUE
                )
            ]);

        $response->assertOk();
        $this->assertDatabaseHas('registrants', $this->registrantValidData()->merge(
            [
                'registered_by_admin' => 1,
                'level_id' => 1,
                'registration_path' => 1,
                'email' => 'wibisono.ira@wasita.co',
                'password' => NULL,
            ]
        )->toArray());
        $this->assertDatabaseHas('disease_histories', $this->diseaseHistoriesValidData()->toArray());
    }
}
