<?php

namespace Tests\Feature;

use Tests\TestCase;
use Tests\Support\DataHelper;
use Tests\Support\Superadmin;
use Tests\Support\DatatableTest;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class SubGradeTest extends TestCase
{
    use RefreshDatabase, Superadmin, WithFaker, DataHelper, DatatableTest;

    /**
     * @var int
     */
    protected $sub_grade_id = 1;

    /**
     * @test
     */
    public function create_grade()
    {
        $this->sub_grade_id = $this->subGrade()->id;

        $data = [
            'label' => $this->faker->word()
        ];

        $response = $this->actingAs($this->superadmin())->json('POST', route('sub-grade.store'), $data);

        $response->assertOk();
        $this->assertDatabaseHas('sub_grades', $data);
        $this->datatable_test(route('sub-grade.list'));
    }

    /**
     * @test
     */
    public function edit_page()
    {
        $response = $this->actingAs($this->superadmin())->get(route('sub-grade.edit', $this->sub_grade_id));

        $response->assertOk();
    }

    /**
     * @test
     */
    public function update_grade()
    {
        $data = [
            'label' => $this->faker->word()
        ];

        $response = $this->actingAs($this->superadmin())->json('PATCH', route('sub-grade.update', $this->sub_grade_id), $data);

        $response->assertOk();
        $this->assertDatabaseHas('sub_grades', array_merge($data, ['id' => $this->sub_grade_id]));
        $this->datatable_test(route('sub-grade.list'));
    }

    /**
     * @test
     */
    public function delete_grade()
    {
        $response = $this->actingAs($this->superadmin())->json('DELETE', route('sub-grade.destroy', $this->sub_grade_id));

        $response->assertOk();
        $this->assertDatabaseMissing('sub_grades', ['id' => $this->sub_grade_id]);
        $this->datatable_test(route('sub-grade.list'));
    }
}
