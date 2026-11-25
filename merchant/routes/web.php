<?php

use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\Auth\TwoFactorController;
use App\Http\Controllers\Auth\VerificationController;
use App\Http\Controllers\EwalletController;
use App\Http\Controllers\EwalletTransactionHistoryController;
use App\Http\Controllers\QRCodeController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::middleware('active.ip')->group(function () {
    Route::middleware(['guest'])->group(function () {
        Route::get('/', [LoginController::class, 'showLoginForm'])->name('login.form');
        Route::post('/login', [LoginController::class, 'login'])->name('login');

        Route::get('/forgot-password', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
        Route::post('/send-email', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
        Route::get('/reset-form/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
        Route::post('/reset-password', [ResetPasswordController::class, 'reset'])->name('password.update');
        Route::post('/email/verify/send', [VerificationController::class, 'send'])->name('verification.send');
        Route::get('/email/verify/{id}/{hash}', [VerificationController::class, 'verify'])->name('verification.verify')->withoutMiddleware('guest')->middleware('auth');
    });

    Route::middleware([
        'auth',
        'active.merchant',
        'twofactor',
        'prevent.back',
    ])->group(function () {
        Route::get('verify/resend', [TwoFactorController::class, 'resend'])->name('verify.resend');
        Route::resource('verify', TwoFactorController::class)->only(['index', 'store']);

        Route::get('checkEmail', [CheckEmailController::class, 'index'])->name('checkEmail.index');
        Route::patch('checkEmail', [CheckEmailController::class, 'update'])->name('checkEmail.update');

        Route::post('logout', [LoginController::class, 'logout'])->name('logout')->withoutMiddleware(['auth', 'twofactor']);

        Route::prefix('payment-history')->group(function () {
            Route::get('/', [HistoryPaymentController::class, 'index'])->name('paymentHistory');
            Route::get('/{student}/list', [HistoryPaymentController::class, 'listPaymentStudent'])->name('listPaymentStudent');
            Route::get('/{studentInvoice}/detail', [HistoryPaymentController::class, 'detailPayment'])->name('detailPayment');
        });

        Route::prefix('e-wallet')->group(function () {
            Route::get('/login', [EwalletController::class, 'showLoginForm'])->name('ewallet.showLoginForm');
            Route::post('/login', [EwalletController::class, 'login'])->name('ewallet.login');

            Route::middleware('doesntHave.ewallet')->group(function () {
                Route::post('/pin/validation', [EwalletController::class, 'pinValidation'])->name('ewallet.pinValidation');
                Route::get('/pin/create', [EwalletController::class, 'createPin'])->name('ewallet.createPin');
                Route::post('/pin', [EwalletController::class, 'storePin'])->name('ewallet.storePin');
            });

            Route::middleware('active.ewallet')->group(function () {
                Route::get('/pin/edit', [EwalletController::class, 'editPin'])->name('ewallet.editPin');
                Route::post('/pin/validation/prev', [EwalletController::class, 'prevPinValidation'])->name('ewallet.prevPinValidation');
                Route::patch('/pin', [EwalletController::class, 'updatePin'])->name('ewallet.updatePin');

                Route::post('/pin/email/reset', [EwalletController::class, 'sendEmailResetPin'])->name('ewallet.sendEmailResetPin');
                Route::get('/pin/email/reset/{token}', [EwalletController::class, 'showResetPinForm'])
                    ->withoutMiddleware(['active.ewallet'])
                    ->name('ewallet.showResetPinForm');
                Route::patch('/pin/email/reset', [EwalletController::class, 'resetPin'])
                    ->withoutMiddleware(['active.ewallet'])
                    ->name('ewallet.resetPin');

                Route::get('/', [EwalletController::class, 'index'])->name('ewallet.index');
                Route::get('/transaction/list', [EwalletController::class, 'transactionList'])->name('ewallet.transactionList');
                Route::get('/transaction/{ewalletTransaction}/detail', [EwalletController::class, 'transactionDetail'])->name('ewallet.transactionDetail');

                // For purchasing and selling
                Route::get('/transactions/scan-qr/{ewalletTransaction}', [QRCodeController::class, 'scan'])->name('transactions.scan_qr_code');
                Route::post('/transactions/scan-qr/{ewalletTransaction}', [QRCodeController::class, 'validateScan'])->name('transactions.scan_validate_qr_code');
                Route::get('/transactions/scan-qr/{ewalletTransaction}/confirmed', [QRCodeController::class, 'confirmed'])->name('transactions.scan_confirmed_qr_code');
                Route::post('/transactions/validate-pin/{ewalletTransaction}', [TransactionController::class, 'validatePin'])->name('transactions.validate_pin');
                Route::resource('transactions', TransactionController::class);

                Route::get('/transaction-history/list', [EwalletTransactionHistoryController::class, 'list'])->name('transaction-history.list');
                Route::resource('transaction-history', EwalletTransactionHistoryController::class);

                Route::get('/top-up/bank-transfer', [EwalletController::class, 'topUpBankTransfer'])->name('ewallet.topUpBankTransfer');
                Route::post('/top-up/bank-transfer', [EwalletController::class, 'storeTopUpBankTransfer'])->name('ewallet.storeTopUpBankTransfer');
                Route::get('/top-up/confirm/{ewalletTransaction}', [EwalletController::class, 'showConfirmationForm'])->name('ewallet.showConfirmationForm');
                Route::patch('/top-up/confirm/{ewalletTransaction}', [EwalletController::class, 'confirm'])->name('ewallet.confirm');
                Route::get('/top-up/cash', [EwalletController::class, 'topUpCash'])->name('ewallet.topUpCash');

                Route::get('withdraw', [EwalletController::class, 'withdraw'])->name('ewallet.withdraw');
            });

            Route::get('/inactive', [EwalletController::class, 'showInactivePage'])->name('ewallet.showInactivePage');
        });

        Route::get('/profile', function () {
            return view('profile.index');
        })->name('profile');

        Route::get('/setting', [SettingController::class, 'index'])->name('setting');
        Route::get('/setting/email/verify/resend', [SettingController::class, 'resend'])->name('setting.resend');
        Route::patch('/setting/update', [SettingController::class, 'update'])->name('setting.update');
        Route::patch('/setting/update/profile', [SettingController::class, 'updateProfile'])->name('setting.updateProfile');
        Route::patch('/setting/update/twofactor', [SettingController::class, 'updateTwoFactor'])->name('setting.updateTwoFactor');
    });
});

Route::get('/banned', function () {
    $banned_ip = \App\Models\Auth\BannedIp::where('ip_address', request()->ip());

    if (! $banned_ip->exists()) {
        return redirect()->route('login.form');
    }

    return view('errors.ip-banned');
})->name('banned');

Route::get('http-status/{code}', function ($code) {
    return abort($code);
})->where('code', '401|403|404|405|419|429|500|503');

Route::get('/database-not-found', function () {
    return view('errors.database-not-found');
});

Route::get('changelog', function () {
    return view('changelog.index');
})->name('changelog');
