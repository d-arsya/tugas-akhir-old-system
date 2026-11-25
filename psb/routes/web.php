<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DemoEmailController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\TwoFactorController;
use App\Http\Controllers\Register\FamilyController;
use App\Http\Controllers\Auth\VerificationController;
use App\Http\Controllers\Register\GuardianController;
use App\Http\Controllers\Register\IdentityController;
use App\Http\Controllers\Register\PersonalController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Invalid\AttachmentController as InvalidAttachmentController;
use App\Http\Controllers\Invalid\FamilyController as InvalidFamilyController;
use App\Http\Controllers\Invalid\GuardianController as InvalidGuardianController;
use App\Http\Controllers\Invalid\IdentityController as InvalidIdentityController;
use App\Http\Controllers\Invalid\PersonalController as InvalidPersonalController;
use App\Http\Controllers\PrintController;
use App\Http\Controllers\Register\AttachmentController;
use App\Http\Controllers\Register\SuccessController;

Route::get('/components', function () {
    return view('component');
});

Route::get('regencies/{province_id}', [LocationController::class, 'getRegencies'])
    ->where('province_id', '[0-9]+')
    ->name('location.getRegencies');

Route::get('districts/{regency_id}', [LocationController::class, 'getDistricts'])
    ->where('regency_id', '[0-9]+')
    ->name('location.getDistricts');

Route::middleware('active.ip')->group(function () {
    Route::middleware(['guest'])->group(function () {
        Route::get('/', [RegisterController::class, 'showRegisterEmailForm'])->name('register.email')->withoutMiddleware('academic.data');
        Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login.form');
        Route::post('/login', [LoginController::class, 'login'])->name('login');

        Route::get('/forgot-password', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
        Route::post('/send-email', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
        Route::get('/reset-form/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
        Route::post('/reset-password', [ResetPasswordController::class, 'reset'])->name('password.update');
        Route::get('/email/verify/{id}', [VerificationController::class, 'show'])->name('verification.notice');
        Route::post('/email/verify/send', [VerificationController::class, 'send'])->name('verification.send')->middleware('verify.throttle:5:1');
        Route::get('/email/verify/{id}/{hash}', [VerificationController::class, 'verify'])->name('verification.verify');

        Route::prefix('register')->group(function () {
            Route::post('/', [RegisterController::class, 'validateEmailData'])->name('register.email.validateEmailData');
            Route::post('/save-to-session', [RegisterController::class, 'saveEmailDataToSession'])->name('register.email.saveEmailDataToSession');

            Route::prefix('data')->middleware(['academic.data'])->group(function () {
                Route::get('/personal', [PersonalController::class, 'showPersonalForm'])->name('register.data.personal');
                Route::post('/personal', [PersonalController::class, 'validatePersonalData'])->name('register.data.validatePersonalData');
                Route::post('/personal/save-to-session', [PersonalController::class, 'savePersonalDataToSession'])->name('register.data.savePersonalDataToSession');

                Route::get('/identity', [IdentityController::class, 'showIdentityForm'])->name('register.data.identity');
                Route::post('/identity', [IdentityController::class, 'validateIdentityData'])->name('register.data.validateIdentityData');
                Route::post('/identity/save-to-session', [IdentityController::class, 'saveIdentityDataToSession'])->name('register.data.saveIdentityDataToSession');

                Route::get('/family', [FamilyController::class, 'showFamilyForm'])->name('register.data.family');
                Route::post('/family', [FamilyController::class, 'validateFamilyData'])->name('register.data.validateFamilyData');
                Route::post('/family/save-to-session', [FamilyController::class, 'saveFamilyDataToSession'])->name('register.data.saveFamilyDataToSession');

                Route::get('/guardian', [GuardianController::class, 'showGuardianForm'])->name('register.data.guardian');
                Route::post('/guardian', [GuardianController::class, 'validateGuardianData'])->name('register.data.validateGuardianData');
                Route::post('/guardian/save-to-session', [GuardianController::class, 'saveGuardianDataToSession'])->name('register.data.saveGuardianDataToSession');

                Route::get('/attachment', [AttachmentController::class, 'showAttachmentForm'])->name('register.data.attachment');
                Route::post('/attachment', [AttachmentController::class, 'validateAttachmentData'])->name('register.data.validateAttachmentData');
            });

            Route::get('/success/{id}', [SuccessController::class, 'showSuccessPage'])->name('register.success');
            Route::get('/print/{id}', [SuccessController::class, 'showRegistrationProof'])->name('register.showRegistrationProof')->where('id', '[0-9]+')->withoutMiddleware('guest');

            Route::get('/demo/email/password/', [DemoEmailController::class, 'index'])->name('demo.email.password');
        });
    });

    // Route::middleware([
    //     'twofactor'
    // ])->group(function () {
    //     Route::get('/', function () {
    //         return view('register.email');
    //     })->name('landing');
    // });

    Route::middleware([
        'auth',
        'active.member',
        'active_kbm.blocked',
        'twofactor',
        'prevent.back',
        'verified'
    ])->group(function () {
        Route::get('verify/resend', [TwoFactorController::class, 'resend'])->name('verify.resend');
        Route::resource('verify', TwoFactorController::class)->only(['index', 'store']);

        Route::post('logout', [LoginController::class, 'logout'])->withoutMiddleware('twofactor')->name('logout');

        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        Route::get('/print/accepted/{registrant}', [PrintController::class, 'printApprovalProof'])->name('print.registration.accepted');
        Route::get('/print/rejected/{registrant}', [PrintController::class, 'printRejectedProof'])->name('print.registration.rejected');
        Route::get('/print/indent-rejected/{registrant}', [PrintController::class, 'printIndentRejectedProof'])->name('print.registration.indent.failed');

        Route::get('/demo/email/password', [DemoEmailController::class, 'index'])->name('demo.email.password');

        Route::prefix('invalid')->group(function () {
            Route::prefix('data')->group(function () {
                Route::get('/personal', [InvalidPersonalController::class, 'showPersonalForm'])->name('invalid.data.personal');
                Route::post('/personal', [InvalidPersonalController::class, 'validatePersonalData'])->name('invalid.data.validatePersonalData');
                Route::post('/personal/save-to-session', [InvalidPersonalController::class, 'savePersonalDataToSession'])->name('invalid.data.savePersonalDataToSession');

                Route::get('/identity', [InvalidIdentityController::class, 'showIdentityForm'])->name('invalid.data.identity');
                Route::post('/identity', [InvalidIdentityController::class, 'validateIdentityData'])->name('invalid.data.validateIdentityData');
                Route::post('/identity/save-to-session', [InvalidIdentityController::class, 'saveIdentityDataToSession'])->name('invalid.data.saveIdentityDataToSession');

                Route::get('/family', [InvalidFamilyController::class, 'showFamilyForm'])->name('invalid.data.family');
                Route::post('/family', [InvalidFamilyController::class, 'validateFamilyData'])->name('invalid.data.validateFamilyData');
                Route::post('/family/save-to-session', [InvalidFamilyController::class, 'saveFamilyDataToSession'])->name('invalid.data.saveFamilyDataToSession');

                Route::get('/guardian', [InvalidGuardianController::class, 'showGuardianForm'])->name('invalid.data.guardian');
                Route::post('/guardian', [InvalidGuardianController::class, 'validateGuardianData'])->name('invalid.data.validateGuardianData');
                Route::post('/guardian/save-to-session', [InvalidGuardianController::class, 'saveGuardianDataToSession'])->name('invalid.data.saveGuardianDataToSession');

                Route::get('/attachment', [InvalidAttachmentController::class, 'showAttachmentForm'])->name('invalid.data.attachment');
                Route::patch('/attachment', [InvalidAttachmentController::class, 'validateAttachmentData'])->name('invalid.data.validateAttachmentData');
            });
        });

        Route::prefix('setting')->group(function () {
            Route::get('/', [SettingController::class, 'index'])->name('setting.index');
            Route::patch('/my-profile', [SettingController::class, 'updateMyProfile'])->name('setting.updateMyProfile');
            Route::patch('/account', [SettingController::class, 'updateSetting'])->name('setting.updateAccount');
            Route::patch('/2fastatus', [SettingController::class, 'update2faStatus'])->name('setting.update2faStatus');
        });
    });
});

Route::get('/banned', function () {
    $banned_ip = \App\Models\BannedIp::where('ip_address', request()->ip());

    if (!$banned_ip->exists()) {
        return redirect()->route('login.form');
    }

    return view('errors.ip-banned');
})->name('banned');

Route::get('http-status/{code}', function ($code) {
    return abort($code);
})->where('code', '401|403|404|405|419|429|500|503');

Route::get('changelog', function () {
    return view('changelog.index');
})->name('changelog');