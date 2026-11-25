<?php

namespace Tests\Feature\Ewallet;

use App\Models\AcademicYear;
use App\Models\Ewallet;
use App\Models\EwalletTransaction;
use App\Models\Student;
use App\Models\StudentGrade;
use App\Models\User;
use App\Notifications\ResetPinNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class EwalletTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    protected $user = null;

    protected $academicYear = null;

    protected $student = null;

    protected $studentGrade = null;

    protected $ewallet = null;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create(['role' => 'Kasir E-Wallet']);
        $this->academicYear = AcademicYear::factory()->create();
        $this->student = Student::factory()->create([
            'academic_year_id' => $this->academicYear->id,
            'nis' => '2200000',
        ]);
        $this->studentGrade = StudentGrade::factory()->create([
            'student_id' => $this->student->id,
            'current_academic_year' => $this->academicYear->year,
        ]);
        $this->ewallet = Ewallet::factory()->create(['ewalletable_id' => $this->student->id]);
    }

    /** @test */
    public function e_wallet_should_only_accesed_by_cashier_or_superadmin()
    {
        $bendahara = User::factory()->create(['role' => 'Bendahara']);
        $response = $this->actingAs($bendahara)->json('get', route('ewallet'));

        $response->assertForbidden();

        $admin = User::factory()->create(['role' => 'Admin']);
        $response = $this->actingAs($admin)->json('get', route('ewallet'));

        $response->assertForbidden();

        $superadmin = User::factory()->create(['role' => 'Superadmin']);
        $response = $this->actingAs($superadmin)->json('get', route('ewallet'));

        $response->assertOk();
    }

    /** @test */
    public function e_wallet_page_should_ok()
    {
        $response = $this->actingAs($this->user)->json('get', route('ewallet'));

        $response->assertOk();
    }

    /** @test */
    public function detail_ewallet_should_ok()
    {
        $response = $this->actingAs($this->user)->json('get', route('ewallet.detail', $this->ewallet->id));

        $response->assertOk();
    }

    /** @test */
    public function print_qrcode_should_ok()
    {
        $response = $this->actingAs($this->user)->json('get', route('ewallet.qrCodePrint', $this->ewallet->id));

        $response->assertOk();
    }

    /** @test */
    public function detail_transaction_should_ok()
    {
        $ewalletTransaction = EwalletTransaction::factory()->create([
            'ewallet_id' => $this->ewallet->id,
            'status' => 'waiting',
        ]);
        $response = $this->actingAs($this->user)->json('get', route('ewallet.transactionDetail', $ewalletTransaction->id));

        $response->assertOk();
    }

    public function eWalletTransactionProvider()
    {
        return [
            ['waiting', null],
            ['process', null],
            ['valid', null],
            ['invalid', 'Lorem ipsum'],
        ];
    }

    /**
     * @test
     *
     * @dataProvider eWalletTransactionProvider
     */
    public function update_detail_transaction_should_ok($status, $invalidNote)
    {
        $ewalletTransaction = EwalletTransaction::factory()->create([
            'ewallet_id' => $this->ewallet->id,
            'status' => 'waiting',
        ]);
        $response = $this->actingAs($this->user)->json('PATCH', route('ewallet.transactionUpdate', $ewalletTransaction->id), [
            'status' => $status,
            'invalid_note' => $invalidNote,
        ]);

        $response->assertOk();
        $this->assertDatabaseHas('ewallet_transactions', [
            'id' => $ewalletTransaction->id,
            'status' => $status,
            'invalid_note' => $invalidNote,
            'updated_at' => now()->format('Y-m-d H:i:s'),
        ]);
    }

    /** @test */
    public function setting_page_should_ok()
    {
        $response = $this->actingAs($this->user)->json('GET', route('ewallet.setting', $this->ewallet->id));

        $response->assertOk();
    }

    public function eWalletSettingProvider()
    {
        return [
            [false], [true],
        ];
    }

    /**
     * @test
     *
     * @dataProvider eWalletSettingProvider
     */
    public function update_status_e_wallet_should_ok($isActive)
    {
        $response = $this->actingAs($this->user)->json('PATCH', route('ewallet.updateSetting', $this->ewallet->id), [
            'is_active' => $isActive,
        ]);

        $response->assertOk();
        $this->assertDatabaseHas('ewallets', [
            'id' => $this->ewallet->id,
            'is_active' => $isActive,
        ]);
    }

    /** @test */
    public function send_email_reset_pin_should_ok()
    {
        Notification::fake();
        $response = $this->actingAs($this->user)->json('POST', route('ewallet.sendEmailResetPin', $this->ewallet->id));

        $response->assertOk();
        Notification::assertSentTo($this->student, ResetPinNotification::class);
    }
}
