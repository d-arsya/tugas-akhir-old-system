<?php

namespace Tests\Feature;

use Carbon\Carbon;
use Tests\TestCase;
use Illuminate\Support\Arr;
use Tests\Support\DataHelper;
use Tests\Support\Superadmin;
use Tests\Support\SocietyData;
use Tests\Support\DatatableTest;
use Illuminate\Support\Facades\Log;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class AlumniTest extends TestCase
{
    use RefreshDatabase, Superadmin, DataHelper, SocietyData, DatatableTest;

    /**
     * @test
     */
    public function alumni_index()
    {
        $response = $this->actingAs($this->superadmin())->get(route('alumni.index'));

        $response->assertOk();
        $this->datatable_test(route('alumni.list'));
    }

    /**
     * @test
     */
    public function delete_alumni_by_academic_year()
    {
        $response = $this->actingAs($this->superadmin())
            ->json('DELETE', route('alumni.destroyByGraduationYear', Carbon::make($this->alumni()->graduate_at)->format('Y')));

        $response->assertOk();
        $this->datatable_test(route('alumni.list'));
    }

    /**
    * @test
    */
    public function alumni_by_academic_year() {
        $year = Carbon::make($this->alumni()->graduate_at)->format('Y');
        $response = $this->actingAs($this->superadmin())->get(route('alumni', $year));

        $response->assertOk();
        $this->datatable_test(route('alumni.listByYear', $year));
    }

    /**
    * @test
    */
    public function export_alumni_data() {
        $year = Carbon::make($this->alumni()->graduate_at)->format('Y');
        $response = $this->actingAs($this->superadmin())->get(route('alumni.download', $year));

        $response->assertOk();
        $response->assertDownload('Hasil export data alumni.xlsx');
        $this->datatable_test(route('alumni.listByYear', $year));
    }

    /**
     * @test
     */
    public function delete_alumni()
    {
        $year = Carbon::make($this->alumni()->graduate_at)->format('Y');
        $alumni = $this->alumni();
        $response = $this->actingAs($this->superadmin())
            ->json('DELETE', route('alumni.destroy', $alumni->id));

        $response->assertOk();
        $this->assertDatabaseMissing('alumnis', ['id' => $alumni->id]);
        $this->datatable_test(route('alumni.listByYear', $year));
    }

    /**
    * @test
    */
    public function detail_alumni_page() {
        $response = $this->actingAs($this->superadmin())->get(route('alumni.edit', $this->alumni()->id));

        $response->assertOk();
    }

    /**
    * @test
    */
    public function print_alumni_data() {
        $response = $this->actingAs($this->superadmin())->get(route('alumni.print', $this->alumni()->id));

        $response->assertOk();
    }

    /**
    * @test
    */
    public function update_alumni_data() {
        $data = array_merge(
            $this->allData([
                'disease_name', 'disease_status'
            ]), [
                'marriage_status' => 'married',
                'alumni_phone' => '085229155775'
            ]
        );
        $year = Carbon::make($this->alumni()->graduate_at)->format('Y');

        $alumni = $this->alumni();

        $response = $this->actingAs($this->superadmin())->json('PATCH', route('alumni.update', $alumni->id), $data);

        $response->assertOk();
        $this->assertDatabaseHas('alumnis', $data);
        $this->datatable_test(route('alumni.listByYear', $year));
    }
}
