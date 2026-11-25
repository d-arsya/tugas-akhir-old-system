<?php

namespace Tests\Feature\Ewallet;

use Tests\TestCase;
use App\Models\Student;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class EwalletValidationTest extends TestCase
{
    /** @test */
    public function previous_pin_validation_should_ok()
    {
        session()->put('login_ewallet', true);
        $student = Student::has('activeEwallet')->first();

        $response = $this->actingAs($student)->json('POST', route('ewallet.prevPinValidation'), [
            'pin' => $student->ewallet->pin
        ]);

        $response->assertOk();
        $response->assertJson(['message' => 'Pin valid.']);
    }

    public function dataProviderValidation()
    {
        return [
            'empty' => [
                'pin' => '',
                'message' => 'Kolom pin wajib untuk diisi.'
            ],
            'not_numeric' => [
                'pin' => 'abc',
                'message' => 'Pin harus berupa angka.'
            ],
            'not_6_digits' => [
                'pin' => '12345',
                'message' => 'Pin harus terdiri dari 6 angka.'
            ],
            'confirmation_not_match' => [
                'pin' => '123456',
                'message' => 'Pin tidak cocok!'
            ],
        ];
    }

    /**
     * @dataProvider dataProviderValidation
     * @test
     */
    public function pin_validation_should_ok($pin, $message)
    {
        $student = Student::doesntHave('ewallet')->first();

        $response = $this->actingAs($student)->json('POST', route('ewallet.storePin'), ['pin' => $pin]);

        $response->assertStatus(422);
        $response->assertJson(['errors' => [
            'pin' => [$message]
        ]]);
    }

    public function dataProviderCreateTopUp()
    {
        return [
            'empty' => [
                'amount' => '',
                'message' => 'Kolom nominal wajib untuk diisi.'
            ],
            'not_numeric' => [
                'amount' => 'abc',
                'message' => 'Kolom nominal minimal bernilai 1000.'
            ],
            'under_min_amount' => [
                'amount' => '1',
                'message' => 'Kolom nominal minimal bernilai 1000.'
            ],
        ];
    }

    /**
     * @test
     * @dataProvider dataProviderCreateTopUp
     */
    public function create_top_up_validation_should_ok($amount, $message)
    {
        session()->put('login_ewallet', true);
        $student = Student::has('activeEwallet')->first();

        $response = $this->actingAs($student)->json('POST', route('ewallet.storeTopUpBankTransfer'), [
            'amount' => $amount
        ]);

        $response->assertStatus(422);
        $response->assertJson(['errors' => [
            'amount' => [$message]
        ]]);
    }
}
