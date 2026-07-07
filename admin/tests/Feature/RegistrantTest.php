<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Support\Arr;
use Tests\Support\DataHelper;
use Tests\Support\Superadmin;
use Tests\Support\SocietyData;
use Tests\Support\DatatableTest;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class RegistrantTest extends TestCase
{
    use RefreshDatabase, Superadmin, DataHelper, SocietyData, DatatableTest;

    /**
     * @test
     */
    public function index_page()
    {
        $response = $this->actingAs($this->superadmin())->get(route('registrant.index'));

        $response->assertOk();
        $this->datatable_test(route('registrant.academicYearList'));
    }

    /**
    * @test
    */
    public function list_registrant_by_academic_year() {
        $academic_year = $this->academicYear();
        $this->datatable_test(route('registrant.getNewRegistrantList', $academic_year->id));
        $this->datatable_test(route('registrant.getApprovedRegistrantList', $academic_year->id));
        $this->datatable_test(route('registrant.getRejectedRegistrantList', $academic_year->id));
    }

    /**
     * @test
     */
    public function filter_by_academic_year_page()
    {
        $response = $this->actingAs($this->superadmin())->get(route('registrant.showAcademicYear', $this->academicYear()->id));

        $response->assertOk();
    }

    public function approvalStatus()
    {
        return [
            [NULL],
            ['wait'],
            ['approve'],
            ['reject']
        ];
    }

    /**
     * @dataProvider approvalStatus
     */
    public function test_export_by_academic_year($approval_status)
    {
        $academic_year = $this->academicYear();

        $response = $this->actingAs($this->superadmin())->get(route('registrant.download', [
            'academic_year' => $academic_year->id,
            'approval_status' => $approval_status
        ]));

        $response->assertOk();
        $response->assertDownload('Data PSB tahun ' . sanitizeFileName($academic_year->year) . '.xlsx');
    }

    /**
     * @test
     */
    public function import_page()
    {
        $response = $this->actingAs($this->superadmin())->get(route('registrant.showImportPage', $this->academicYear()->id));

        $response->assertOk();
    }

    /**
     * @test
     */
    public function update_registrant()
    {
        $registrant_data = array_merge(
            [
                'academic_year_id' => $this->academicYear()->id,
                'level_id' => $this->registrant()->level_id,
                'registration_path' => $this->faker->randomElement(['indent', 'reguler']),
                'is_blocked' => rand(0, 1)
            ],
            $this->allData(),
        );

        $response = $this->actingAs($this->superadmin())->json('PATCH', route('registrant.update', $this->registrant()->id), $registrant_data);

        $response->assertOk();
        $this->assertDatabaseHas('registrants', Arr::except($registrant_data, ['disease_name', 'disease_status' ]));
        $this->list_registrant_by_academic_year();
    }

    /**
     * @test
     */
    public function delete_registrant()
    {
        $registrant = $this->registrant();

        $response = $this->actingAs($this->superadmin())->json('DELETE', route('registrant.destroy', $registrant->id));

        $response->assertOk();
        $this->assertDatabaseMissing('registrants', ['id' => $registrant->id]);
        $this->list_registrant_by_academic_year();
    }
}
