<?php

namespace Tests\Feature;

use Tests\TestCase;
use Tests\Support\DataHelper;
use Tests\Support\Superadmin;
use Tests\Support\DatatableTest;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;

class LevelTest extends TestCase
{
    use RefreshDatabase, Superadmin, DataHelper, DatatableTest;

    /**
     * @var int
     */
    protected $level_id = 1;

    /**
     * @test
     */
    public function index()
    {
        $this->level_id = $this->grade()->level->id;

        $response = $this->actingAs($this->superadmin())->get(route('level.index'));

        $response->assertOk();
        $this->datatable_test(route('level.list'));
    }

    /**
     * @test
     */
    public function create_level()
    {
        $data = [
            'name' => 'Setingkat Sarjana',
            'status' => 'show'
        ];

        $response = $this->actingAs($this->superadmin())->json('POST', route('level.store'), $data);

        $response->assertOk();
        $this->assertDatabaseHas('levels', $data);
    }

    /**
     * @test
     */
    public function update_level()
    {
        Artisan::call('db:seed --class=LevelSeeder');

        $data = [
            'name' => 'Setingkat Diploma',
            'status' => 'hide'
        ];

        $response = $this->actingAs($this->superadmin())->json('PATCH', route('level.update', $this->level_id), $data);

        $response->assertOk();
        $this->assertDatabaseHas('levels', array_merge(
            $data,
            ['id' => $this->level_id]
        ));
    }

    /**
     * @test
     */
    public function delete_level()
    {
        Artisan::call('db:seed --class=LevelSeeder');

        $response = $this->actingAs($this->superadmin())->json('DELETE', route('level.destroy', $this->level_id));

        $response->assertOk();
        $this->assertDatabaseMissing('levels', ['id' => $this->level_id]);
    }
}
