<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Member;
use App\Http\Middleware\TwoFactor;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Hash;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class LoginTest extends TestCase
{
    /**
     * @test
     *
     * @return void
     */
    public function user_login()
    {
        $member = Member::find(1);

        $response = $this->post('/login', [
            'email' => $member->email,
            'password' => 'tebar!Dev9',
        ]);

        if ($member->hasVerifiedEmail()) {
            return $response->assertRedirect(route('setting.myProfile'));
        }

        $response->assertRedirect(route('verification.notice', $member->id));

        $verificationUrl = URL::temporarySignedRoute(
            'verification.verify',
            now()->addMinutes(60),
            ['id' => $member->id, 'hash' => sha1($member->email)]
        );

        $response = $this->get($verificationUrl);
        $response->assertRedirect('/');
    }
}
