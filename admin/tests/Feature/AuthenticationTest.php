<?php

namespace Tests\Feature;

use Tests\TestCase;
use Tests\Support\Superadmin;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Notification;
use App\Notifications\ResetPasswordNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase, Superadmin;

    /**
    * @test
    */
    public function login_page() {
        $response = $this->get(route('login.form'));

        $response->assertOk();
    }

    /**
    * @test
    */
    public function login() {
        $user = $this->superadmin();

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'admin!321',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('dashboard.index'));
    }

    /**
    * @test
    */
    public function forgot_password_page() {
        $response = $this->get(route('password.request'));

        $response->assertOk();
    }

    /**
     * @test
     */
    public function send_email_request()
    {
        Notification::fake();

        $response = $this->json('POST', route('password.email'), [
            'email' => $this->superadmin()->email
        ]);

        $response->assertOk();
        $this->assertDatabaseHas('user_password_resets', ['email' => $this->superadmin()->email]);
        Notification::assertSentTo($this->superadmin(), ResetPasswordNotification::class);
    }

    /**
     * @test
     */
    public function reset_password_page()
    {
        $response = $this->get(route('password.reset', [
            'token' => Password::createToken($this->superadmin()),
            'email' => $this->superadmin()->email
        ]));

        $response->assertOk();
    }

    /**
     * @test
     */
    public function update_password()
    {
        $data = [
            'email' => $this->superadmin()->email,
            'password' => '12345678',
            'password_confirmation' => '12345678',
            'weak_password' => rand(0, 1),
            'token' => Password::createToken($this->superadmin())
        ];

        DB::table('user_password_resets')->insert([
            'email' => $data['email'],
            'token' => Hash::make($data['token'])
        ]);

        $response = $this->json('POST', route('password.update'), $data);

        $response->assertOk();
    }

    /**
     * @test
     */
    public function create_password_page()
    {
        $response = $this->get(route('password.showCreateForm', [
            'token' => Password::createToken($this->superadmin()),
            'email' => $this->superadmin()->email
        ]));

        $response->assertOk();
    }

    /**
     * @test
     */
    public function create_password()
    {
        $data = [
            'email' => $this->superadmin()->email,
            'password' => '12345678',
            'password_confirmation' => '12345678',
            'weak_password' => rand(0, 1),
            'token' => Password::createToken($this->superadmin())
        ];

        DB::table('user_password_resets')->insert([
            'email' => $data['email'],
            'token' => Hash::make($data['token'])
        ]);

        $response = $this->json('POST', route('password.create'), $data);

        $response->assertOk();
    }
}
