<?php

namespace Tests\Feature\Ewallet;

use Tests\TestCase;
use App\Models\Student;
use Illuminate\Support\Str;
use Illuminate\Http\UploadedFile;
use App\Models\EwalletTransaction;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use App\Notifications\ResetPinNotification;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Notification;

class EwalletTest extends TestCase
{
    /** @test */
    public function create_pin_page_should_ok()
    {
        $student = Student::doesntHave('ewallet')->first();
        $response = $this->actingAs($student)->get(route('ewallet.createPin'));
        $response->assertOk();
        $response->assertViewIs('e-wallet.create-pin');
    }

    /** @test */
    public function student_doesnt_have_ewallet_shouled_redirect_to_create_pin_page()
    {
        $student = Student::doesntHave('ewallet')->first();
        $response = $this->actingAs($student)->get(route('ewallet.index'));
        $response->assertRedirect(route('ewallet.createPin'));
    }

    /** @test */
    public function active_ewallet_should_redirect_to_index_page()
    {
        $student = Student::has('activeEwallet')->first();
        $response = $this->actingAs($student)->get(route('ewallet.createPin'));
        $response->assertStatus(302);
        $response->assertRedirect(route('ewallet.index'));
    }

    /** @test */
    public function store_pin_should_ok()
    {
        $student = Student::doesntHave('ewallet')->first();

        $response = $this->actingAs($student)->json('POST', route('ewallet.storePin'), [
            'pin' => '123456',
            'pin_confirmation' => '123456'
        ]);

        $response->assertOk();
        $this->assertDatabaseHas('ewallets', ['pin' => '123456']);
        $this->assertTrue(session()->has('login_ewallet'));

        $student->ewallet->delete();
    }

    /** @test */
    public function login_page_should_ok()
    {
        $student = Student::has('activeEwallet')->first();
        $response = $this->actingAs($student)->get(route('ewallet.login'));
        $response->assertOk();
        $response->assertViewIs('e-wallet.login');
    }

    /** @test */
    public function login_action_should_ok()
    {
        $student = Student::has('activeEwallet')->first();
        $response = $this->actingAs($student)->json('POST', route('ewallet.login'), [
            'pin' => $student->ewallet->pin
        ]);

        $response->assertOk();
        $response->assertJson([
            'message' => 'Selamat Anda berhasil login.',
            'redirect' => route('ewallet.index')
        ]);
        $this->assertTrue(session()->has('login_ewallet'));
    }

    /** @test */
    public function edit_pin_page_should_ok()
    {
        session()->put('login_ewallet', true);
        $student = Student::has('activeEwallet')->first();
        $response = $this->actingAs($student)->get(route('ewallet.editPin'));
        $response->assertOk();
        $response->assertViewIs('e-wallet.edit-pin');
    }

    /** @test */
    public function update_pin_should_ok()
    {
        session()->put('login_ewallet', true);
        $student = Student::has('activeEwallet')->first();

        $response = $this->actingAs($student)->json('PATCH', route('ewallet.updatePin'), [
            'pin' => '123456',
            'pin_confirmation' => '123456'
        ]);

        $response->assertOk();
        $this->assertDatabaseHas('ewallets', ['pin' => '123456']);
    }

    /** @test */
    public function send_email_reset_pin_should_ok()
    {
        session()->put('login_ewallet', true);
        Notification::fake();
        $student = Student::has('activeEwallet')->first();

        $response = $this->actingAs($student)->json('POST', route('ewallet.sendEmailResetPin'));

        $response->assertOk();
        Notification::assertSentTo($student, ResetPinNotification::class);
        $response->assertJson(['message' => 'Cek email kamu ya. Kami sudah mengirimkan tautan untuk mereset pin kamu.']);
    }

    /** @test */
    public function show_reset_pin_should_ok()
    {
        session()->put('login_ewallet', true);
        $student = Student::has('activeEwallet')->first();
        $token = Str::random(10);
        $student->ewallet->update([
            'reset_pin_token' => Hash::make($token),
            'reset_pin_expired' => now()->addMinutes(60)
        ]);

        $response = $this->actingAs($student)->get(route('ewallet.showResetPinForm', $token));

        $response->assertOk();
        $response->assertViewIs('e-wallet.reset-pin');
    }

    /** @test */
    public function reset_pin_should_ok()
    {
        session()->put('login_ewallet', true);
        $student = Student::has('activeEwallet')->first();
        $token = Str::random(10);
        $student->ewallet->update([
            'reset_pin_token' => Hash::make($token),
            'reset_pin_expired' => now()->addMinutes(60)
        ]);

        $response = $this->actingAs($student)->json('PATCH', route('ewallet.resetPin'), [
            'pin' => '123456',
            'pin_confirmation' => '123456'
        ]);

        $response->assertOk();
        $this->assertDatabaseHas('ewallets', ['pin' => '123456']);
        $student = Student::find($student->id);
        $this->assertNull($student->ewallet->reset_pin_token);
        $this->assertNull($student->ewallet->reset_pin_expired);
    }

    /** @test */
    public function index_page_should_ok()
    {
        session()->put('login_ewallet', true);
        $student = Student::has('activeEwallet')->first();
        $response = $this->actingAs($student)->get(route('ewallet.index'));
        $response->assertOk();
        $response->assertViewIs('e-wallet.index');
    }

    /** @test */
    public function top_up_cash_tutorial_page_should_ok()
    {
        session()->put('login_ewallet', true);
        $student = Student::has('activeEwallet')->first();
        $response = $this->actingAs($student)->get(route('ewallet.topUpCash'));
        $response->assertOk();
        $response->assertViewIs('e-wallet.top-up.cash');
    }

    /** @test */
    public function top_up_bank_transfer_tutorial_page_should_ok()
    {
        session()->put('login_ewallet', true);
        $student = Student::has('activeEwallet')->first();
        $response = $this->actingAs($student)->get(route('ewallet.topUpBankTransfer'));
        $response->assertOk();
        $response->assertViewIs('e-wallet.top-up.bank-transfer');
    }

    /** @test */
    public function store_top_up_bank_transfer_should_ok()
    {
        session()->put('login_ewallet', true);
        $student = Student::has('activeEwallet')->first();

        $response = $this->actingAs($student)->json('POST', route('ewallet.storeTopUpBankTransfer'), [
            'amount' => '123456',
        ]);

        $response->assertOk();
        $this->assertDatabaseHas('ewallet_transactions', [
            'name'                 => 'Isi saldo',
            'type'                 => 'income',
            'amount'               => 123456,
            'status'               => 'waiting',
            'payment_method'       => 'Bank Transfer (Manual)',
            'payment_account'      => 'BSI 9898 6652 2522 888',
            'payment_on_behalf_of' => 'Pondok ROJA',
        ]);
        $this->assertNotEmpty($student->ewallet->ewalletTransactions->last()->code);
        $this->assertTrue(12 == strlen($student->ewallet->ewalletTransactions->last()->code));
        $this->assertNotEmpty($student->ewallet->ewalletTransactions->last()->transfer_news_number);
        $this->assertTrue(2 == strlen($student->ewallet->ewalletTransactions->last()->transfer_news_number));

        $student->ewallet->ewalletTransactions->last()->delete();
    }

    /** @test */
    public function top_up_confirmation_page_should_ok()
    {
        session()->put('login_ewallet', true);
        $student = Student::has('activeEwallet')->first();
        $student->ewallet->ewalletTransactions()->create([
            'name'                 => 'Isi saldo',
            'type'                 => 'income',
            'amount'               => 123456,
            'status'               => 'waiting',
            'payment_method'       => 'Bank Transfer (Manual)',
            'payment_account'      => 'BSI 9898 6652 2522 888',
            'payment_on_behalf_of' => 'Pondok ROJA',
        ]);

        $response = $this->actingAs($student)->get(route('ewallet.showConfirmationForm', $student->ewallet->ewalletTransactions->last()->id));
        $response->assertOk();
        $response->assertViewIs('e-wallet.confirmation');

        $student->ewallet->ewalletTransactions->last()->delete();
    }

    /** @test */
    public function top_up_confirmation_action_should_ok()
    {
        Storage::fake('local');
        session()->put('login_ewallet', true);
        $student = Student::has('activeEwallet')->first();
        $student->ewallet->ewalletTransactions()->create([
            'name'                 => 'Isi saldo',
            'type'                 => 'income',
            'amount'               => 123456,
            'status'               => 'waiting',
            'payment_method'       => 'Bank Transfer (Manual)',
            'payment_account'      => 'BSI 9898 6652 2522 888',
            'payment_on_behalf_of' => 'Pondok ROJA',
        ]);

        $response = $this->actingAs($student)->json('PATCH', route('ewallet.confirm', $student->ewallet->ewalletTransactions->last()->id), [
            'payment_date'       => now()->subMinutes(10)->format('d/m/Y'),
            'payment_note'       => 'Pembayaran dari bank BCA',
            'payment_attachment' => UploadedFile::fake()->image('payment_attachment.jpg'),
        ]);
        $response->assertOk();
        $this->assertDatabaseHas('ewallet_transactions', [
            'name'                 => 'Isi saldo',
            'type'                 => 'income',
            'amount'               => 123456,
            'status'               => 'process',
            'payment_method'       => 'Bank Transfer (Manual)',
            'payment_account'      => 'BSI 9898 6652 2522 888',
            'payment_on_behalf_of' => 'Pondok ROJA',
        ]);
        Storage::disk('local')->assertExists($student->ewallet->ewalletTransactions->last()->payment_attachment);

        $student->ewallet->ewalletTransactions->last()->delete();
    }

    /** @test */
    public function inactive_ewallet_should_redirect_to_inactive_page()
    {
        $student = Student::has('activeEwallet')->first();
        $student->ewallet->update([
            'is_active' => 0
        ]);

        $response = $this->actingAs($student)->get(route('ewallet.index'));
        $response->assertStatus(302);
        $response->assertRedirect(route('ewallet.showInactivePage'));

        $student->ewallet->update([
            'is_active' => 1
        ]);
    }

    /** @test */
    public function transaction_detail_should_ok()
    {
        session()->put('login_ewallet', true);
        $student = Student::has('activeEwalletAndHasTransactions')->first();
        $transaction = $student->ewallet->ewalletTransactions()->first();

        $response = $this->actingAs($student)->json('GET', route('ewallet.transactionDetail', $transaction->id));
        $response->assertOk();
    }
}
