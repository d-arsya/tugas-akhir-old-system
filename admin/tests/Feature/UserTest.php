<?php

namespace Tests\Feature;

use App\Models\User;
use App\Notifications\CreatePasswordNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Notification;
use Tests\Support\DataHelper;
use Tests\Support\DatatableTest;
use Tests\Support\Superadmin;
use Tests\TestCase;

class UserTest extends TestCase
{
    use DataHelper, DatatableTest, RefreshDatabase, Superadmin, WithFaker;

    /**
     * @return array
     */
    public function userData($override = [])
    {
        return array_merge(
            [
                'name' => $this->faker->name,
                'email' => $this->faker->safeEmail,
                'is_blocked' => 0,
                'gender' => $this->faker->randomElement(['male', 'female']),
                'role' => $this->faker->randomElement(['Admin', 'Bendahara', 'Kasir E-Wallet']),
            ],
            $override
        );
    }

    /** @test */
    public function user_page()
    {
        $response = $this->actingAs($this->superadmin())->get(route('user.index'));

        $response->assertOk();
        $this->datatable_test(route('user.list'));
    }

    /** @test */
    public function create_user()
    {
        $user = $this->userData();
        Notification::fake();

        $response = $this->actingAs($this->superadmin())->json('POST', route('user.store'), $user);

        $response->assertOk();
        $this->assertDatabaseHas('users', $user);
        $this->datatable_test(route('user.list'));
        Notification::assertSentTo(
            [User::where('email', $user['email'])->first()],
            CreatePasswordNotification::class
        );
    }

    /** @test */
    public function edit_page()
    {
        $user = $this->user();
        $response = $this->actingAs($this->superadmin())->get(route('user.edit', $user->id));

        $response->assertOk();
    }

    /** @test */
    public function update_user()
    {
        $user = $this->user();
        $data = Arr::except($this->userData(), 'email');

        $response = $this->actingAs($this->superadmin())->json('PATCH', route('user.update', $user->id), $data);

        $response->assertOk();
        $this->assertDatabaseHas('users', $data);
        $this->datatable_test(route('user.list'));
    }

    /** @test */
    public function delete_user()
    {
        $user = $this->user();
        $response = $this->actingAs($this->superadmin())->json('DELETE', route('user.destroy', $user->id));

        $response->assertOk();
        $this->assertDatabaseMissing('users', ['id' => $user->id]);
        $this->datatable_test(route('user.list'));
    }

    public function validation_data()
    {
        return [
            [['name' => ''], 'name'],
            [['email' => ''], 'email'],
            [['email' => 'asdf'], 'email'],
            [['is_blocked' => ''], 'is_blocked'],
            [['gender' => ''], 'gender'],
            [['role' => ''], 'role'],
        ];
    }

    /**
     * @test
     *
     * @dataProvider validation_data
     */
    public function create_user_validation($user, $key)
    {
        $response = $this->actingAs($this->superadmin())->json('POST', route('user.store'), $this->userData($user));

        $response->assertStatus(422);
        $response->assertJsonValidationErrors($key);
    }

    /**
     * @test
     *
     * @dataProvider validation_data
     */
    public function update_user_validation($user, $key)
    {
        $response = $this->actingAs($this->superadmin())->json('PATCH', route('user.update', $this->user()->id), $this->userData($user));

        if ($key != 'email') {
            $response->assertStatus(422);
            $response->assertJsonValidationErrors($key);
        } else {
            $response->assertStatus(200);
        }
    }
}
