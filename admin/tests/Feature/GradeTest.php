<?php

namespace Tests\Feature;

use Tests\TestCase;
use Tests\Support\DataHelper;
use Tests\Support\Superadmin;
use Tests\Support\DatatableTest;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class GradeTest extends TestCase
{
    use RefreshDatabase, Superadmin, WithFaker, DataHelper, DatatableTest;

    /**
     * @var int
     */
    protected $grade_id = 1;

    /**
     * @test
     */
    public function index_page()
    {
        $this->grade_id = $this->grade()->id;

        $response = $this->actingAs($this->superadmin())->get(route('grade.index'));

        $response->assertOk();
        $this->datatable_test(route('grade.list'));
    }

    /**
     * @test
     */
    public function create_grade()
    {
        $data = [
            'label' => rand(7, 100),
            'level_id' => 1
        ];

        $response = $this->actingAs($this->superadmin())->json('POST', route('grade.store'), $data);

        $response->assertOk();
        $this->assertDatabaseHas('grades', $data);
    }

    /**
     * @test
     */
    public function edit_page()
    {
        Artisan::call('db:seed --class=GradeSeeder');

        $response = $this->actingAs($this->superadmin())->get(route('grade.edit', $this->grade_id));

        $response->assertOk();
    }

    /**
     * @test
     */
    public function update_grade()
    {
        Artisan::call('db:seed --class=GradeSeeder');
        $data = [
            'label' => rand(7, 100),
            'level_id' => 2
        ];

        $response = $this->actingAs($this->superadmin())->json('PATCH', route('grade.update', $this->grade_id), $data);

        $response->assertOk();
        $this->assertDatabaseHas('grades', array_merge(
            $data,
            ['id' => $this->grade_id]
        ));
    }

    /**
     * @test
     */
    public function delete_grade()
    {
        Artisan::call('db:seed --class=GradeSeeder');

        $response = $this->actingAs($this->superadmin())->json('DELETE', route('grade.destroy', $this->grade_id));

        $response->assertOk();
        $this->assertDatabaseMissing('grades', ['id' => $this->grade_id]);
    }
}
