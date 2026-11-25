<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Accountancy;
use Tests\Support\DataHelper;
use Tests\Support\Superadmin;
use Tests\Support\DatatableTest;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class AccountTest extends TestCase
{
    use RefreshDatabase, Superadmin, DatatableTest, WithFaker;

    /**
     * @return array
     */
    public function userData($override = [])
    {
        return array_merge(
            [
                'name'            => 'Syahriah',
                'is_parent'       => '0',
                'parent_id'       => '1',
                'group'           => 'income',
                'is_student_cost' => 1,
                'note'            => 'Lorem ipsum'
            ],
            $override
        );
    }

    /**
     * @test
     */
    public function index_page()
    {
        $response = $this->actingAs($this->superadmin())->get(route('accountancy.index'));

        $response->assertOk();
        $this->datatable_test(route('accountancy.list'));
    }

    public function create_data()
    {
        return [
            [$this->userData([
                'name'            => 'Pembayaran Santri',
                'is_parent'       => 1,
                'parent_id'       => NULL,
                'group'           => NULL,
                'is_student_cost' => NULL
            ])],
            [$this->userData()]
        ];
    }

    /**
     * @test
     * @dataProvider create_data
     */
    public function create_account($data)
    {
        $response = $this->actingAs($this->superadmin())->json('POST', route('accountancy.store'), $data);

        $response->assertOk();
        $this->assertDatabaseHas('accountancies', $data);
        $this->datatable_test(route('accountancy.list'));
    }

    public function validation_data()
    {
        return [
            [['name' => ''], 'name', 422],
            [['is_parent' => ''], 'is_parent', 422],
            [[
                'is_parent' => '0',
                'parent_id' => ''
            ], 'parent_id', 422],
            [[
                'is_parent' => '1',
                'parent_id' => '',
                'is_student_cost' => ''
            ], 'parent_id', 200],
            [['group' => ''], 'group', 200],
            [['is_student_cost' => ''], 'is_student_cost', 200],
            [['note' => 'asdf'], 'note', 200]
        ];
    }

    /**
     * @test
     * @dataProvider validation_data
     */
    public function validate_create_account($user, $key, $http_response)
    {
        $response = $this->actingAs($this->superadmin())->json('POST', route('accountancy.store'), $this->userData($user));

        $response->assertStatus($http_response);
        if ($http_response == 422) {
            $response->assertJsonValidationErrors($key);
        }
    }

    public function update_data()
    {
        return [
            [$this->userData([
                'is_parent'       => 1,
                'parent_id'       => NULL,
                'group'           => NULL,
                'is_student_cost' => 0
            ])],
            [$this->userData()]
        ];
    }

    /**
    * @test
    * @dataProvider update_data
    */
    public function update_account($data) {
        $accountancy = $data['is_parent'] == 1 ? Accountancy::factory()->create() : Accountancy::factory()->create([
            'is_parent'       => 0,
            'parent_id'       => Accountancy::factory()->create()->id,
            'group'           => 'income',
            'is_student_cost' => $this->faker->boolean,
        ]);

        $response = $this->actingAs($this->superadmin())->json('PATCH', route('accountancy.update', $accountancy->id), $data);

        $response->assertOk();
        $this->assertDatabaseHas('accountancies', $data);
        $this->datatable_test(route('accountancy.list'));
    }

    /**
     * @test
     * @dataProvider validation_data
     */
    public function validate_update_account($user, $key, $http_response)
    {
        $user_data = $this->userData($user);
        $accountancy = $user_data['is_parent'] == 1 ? Accountancy::factory()->create() : Accountancy::factory()->create([
            'is_parent'       => 0,
            'parent_id'       => Accountancy::factory()->create()->id,
            'group'           => 'income',
            'is_student_cost' => $this->faker->boolean,
        ]);
        $response = $this->actingAs($this->superadmin())->json('PATCH', route('accountancy.update', $accountancy->id), $this->userData($user));

        $response->assertStatus($http_response);
        if ($http_response == 422) {
            $response->assertJsonValidationErrors($key);
        }
    }

    /**
     * @test
     */
    function delete_parent_accountancy_should_ok()
    {
        $accountancy = Accountancy::factory()->create();

        $response = $this->actingAs($this->superadmin())->json('DELETE', route('accountancy.destroy', $accountancy->id));

        $response->assertOk();
        $this->assertDatabaseMissing('accountancies', $accountancy->toArray());
        $this->datatable_test(route('accountancy.list'));
    }

    /**
     * @test
     */
    function delte_child_accountancy_should_ok()
    {
        $accountancy = Accountancy::factory()->create([
            'is_parent'       => 0,
            'parent_id'       => Accountancy::factory()->create()->id,
            'group'           => $this->faker->randomElement(['income', 'expense']),
            'is_student_cost' => $this->faker->boolean,
        ]);

        $response = $this->actingAs($this->superadmin())->json('DELETE', route('accountancy.destroy', $accountancy->id));

        $response->assertOk();
        $this->assertDatabaseMissing('accountancies', $accountancy->toArray());
        $this->datatable_test(route('accountancy.list'));
    }

    /**
     * @test
     */
    function delete_parent_has_child_accountancy_should_delegated()
    {
        $parent_accountancy    = Accountancy::factory()->create();
        $delegated_accountancy = Accountancy::factory()->create();
        $child_accountancy     = Accountancy::factory(5)->create([
            'is_parent'       => 0,
            'parent_id'       => $parent_accountancy->id,
            'group'           => $this->faker->randomElement(['income', 'expense']),
            'is_student_cost' => $this->faker->boolean,
        ]);

        $delegated_accountancy_child_count = $delegated_accountancy->childs->count();

        $response = $this->actingAs($this->superadmin())->json('PATCH', route('accountancy.delegateChild', $parent_accountancy->id), [
            'parent_id' => $delegated_accountancy->id
        ]);

        $response->assertOk();
        $this->assertDatabaseMissing('accountancies', ['id' => $parent_accountancy->id]);
        $this->assertTrue(
            Accountancy::find($delegated_accountancy->id)->childs->count() != $delegated_accountancy_child_count
        );
    }
}
