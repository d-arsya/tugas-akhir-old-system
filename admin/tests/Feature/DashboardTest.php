<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\AcademicYear;
use App\Models\StudentGrade;
use Tests\Support\DataHelper;
use Tests\Support\Superadmin;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class DashboardTest extends TestCase
{
    use RefreshDatabase, Superadmin, DataHelper;

    /**
    * @test
    */
    public function dashboard_page() {
        $response = $this->actingAs($this->superadmin())->get(route('dashboard.index'));

        $response->assertOk();
    }

    /**
    * @test
    */
    public function dashboard_page_filter() {
        $response = $this->actingAs($this->superadmin())->get(route('dashboard.index', [
            'summary_academic_year' => $this->academicYear()->id
        ]));

        $response->assertOk();
    }

    /**
    * @test
    */
    public function empty_dashboard_chart() {
        $response = $this->actingAs($this->superadmin())->get(route('dashboard.chart'));

        $response->assertOk();
        $response->assertJsonStructure([]);
    }

    /**
    * @test
    */
    public function dashboard_chart() {
        StudentGrade::factory(2)->create();
        Artisan::call('db:seed --class=StudentSeeder');

        $response = $this->actingAs($this->superadmin())->get(route('dashboard.chart'));

        $response->assertOk();
        $response->assertJsonStructure([
            0 => [
                'category',
                'value'
            ]
        ]);
    }

    /**
    * @test
    */
    public function dashboard_chart_with_filter() {
        StudentGrade::factory(2)->create();
        Artisan::call('db:seed --class=StudentSeeder');

        $response = $this->actingAs($this->superadmin())->get(route('dashboard.chart', [
            'grade' => $this->grade()->id
        ]));

        $response->assertOk();
        $response->assertJsonStructure([
            0 => [
                'category',
                'value'
            ]
        ]);
    }

    /**
    * @test
    */
    public function dashboard_pie_chart() {
        Artisan::call('db:seed --class=GradeSeeder');

        $response = $this->actingAs($this->superadmin())->get(route('dashboard.pieChartData'));

        $response->assertOk();
        $response->assertJsonStructure([
            0 => [
                'grade',
                'value'
            ]
        ]);
    }
}
