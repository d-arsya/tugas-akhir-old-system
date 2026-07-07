<?php

use App\Http\Controllers\AcademicYearController;
use App\Http\Controllers\AccountancyController;
use App\Http\Controllers\AlumniController;
use App\Http\Controllers\Auth\CreatePasswordController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\Auth\TwoFactorController;
use App\Http\Controllers\AuthLogController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DemoEmailController;
use App\Http\Controllers\DummyController;
use App\Http\Controllers\EwalletController;
use App\Http\Controllers\EwalletTransactionHistoryController;
use App\Http\Controllers\GradeController;
use App\Http\Controllers\LevelController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\MajorController;
use App\Http\Controllers\MerchantController;
use App\Http\Controllers\MyprofileController;
use App\Http\Controllers\Registrant\AttachmentController;
use App\Http\Controllers\Registrant\FamilyController;
use App\Http\Controllers\Registrant\GuardianController;
use App\Http\Controllers\Registrant\IdentityController;
use App\Http\Controllers\Registrant\PersonalController;
use App\Http\Controllers\RegistrantController;
use App\Http\Controllers\ReportArrearController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SettingAnncsController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\SettingFormController;
use App\Http\Controllers\SettingSchoolController;
use App\Http\Controllers\Student\AttachmentController as StudentAttachmentController;
use App\Http\Controllers\Student\FamilyController as StudentFamilyController;
use App\Http\Controllers\Student\GuardianController as StudentGuardianController;
use App\Http\Controllers\Student\IdentityController as StudentIdentityController;
use App\Http\Controllers\Student\PersonalController as StudentPersonalController;
use App\Http\Controllers\StudentCapabilityController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\StudentCostTermController;
use App\Http\Controllers\StudentInvoiceController;
use App\Http\Controllers\StudentTransactionController;
use App\Http\Controllers\SubGradeController;
use App\Http\Controllers\UserController;
use App\Models\AcademicYear;
use App\Models\Registrant;
use Illuminate\Support\Facades\Route;

Route::prefix('transaction-history')->group(function () {
    Route::get('/', fn () => view('ewallet.transaction-history.index'))->name('ewallet.transaction.history');
    Route::get('/transaction-history/detail', fn () => view('ewallet.transaction-history.detail-transaction'))->name('ewallet.transaction.history.detail');
    Route::get('/transaction-history/export', [EwalletTransactionHistoryController::class, 'export'])->name('ewallet.transaction.history.export');
});

// Route::get('/transaction-history/list', function () {
//     return DataTables::of([
//         [
//             'id_ewallet' => 0,
//             'full_name' => 'Ricky Verdiyanto',
//             'type_transaction' => 'Pembelian',
//             'method' => 'E-Wallet',
//             'amount' => 'Rp 200.000',
//             'date' => '18 Januari 2023',
//         ],
//     ])
//         ->addColumn('owned', function () {
//             return "<span class='tbr_label tbr_label-danger'>Santri</span>";
//         })
//         ->addColumn('ewallet_status', function () {
//             return "<span class='tbr_label tbr_label-success'>Aktif</span>";
//         })
//         ->addColumn('action', function () {
//             $actions =
//                 '<div class="action">
//                         <a href="'.route('ewallet.transaction.history.detail').'" class="tbr_academic_year_action">
//                             <svg id="Group_6786" data-name="Group 6786" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
//                                 <rect id="Rectangle_2778" data-name="Rectangle 2778" width="24" height="24" fill="none"></rect>
//                                 <rect id="Rectangle_2779" data-name="Rectangle 2779" width="16" height="3" rx="1.5" transform="translate(4 5)" fill="#e4007e"></rect>
//                                 <path id="Path_954" data-name="Path 954" d="M5.5,15h13a1.5,1.5,0,0,1,0,3H5.5a1.5,1.5,0,0,1,0-3Zm0-5h13a1.5,1.5,0,0,1,0,3H5.5a1.5,1.5,0,0,1,0-3Z" fill="#e4007e" fill-rule="evenodd" opacity="0.3"></path>
//                             </svg>
//                         </a>
//                     </div>';

//             return $actions;
//         })
//         ->addIndexColumn()
//         ->rawColumns(['owned', 'ewallet_status', 'action'])
//         ->make(true);
// })->name('ewallet.transaction.history.list');

Route::middleware(['active.ip', 'prevent.back'])->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('/register', [RegisterController::class, 'showRegistrationForm']);
        Route::post('/register', [RegisterController::class, 'register'])->name('register');

        Route::get('/', [LoginController::class, 'showLoginForm'])->name('login.form');
        Route::post('/login', [LoginController::class, 'login'])->name('login');

        Route::get('/forgot-password', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
        Route::post('/send-email', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
        Route::get('/reset-form/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
        Route::post('/reset-password', [ResetPasswordController::class, 'reset'])->name('password.update');

        Route::get('/create-form/{token}', [CreatePasswordController::class, 'showCreateForm'])->name('password.showCreateForm');
        Route::post('/create-password', [CreatePasswordController::class, 'reset'])->name('password.create');
    });

    Route::middleware([
        'auth',
        'active.user',
        'twofactor',
    ])->group(function () {
        Route::get('/home', function () {
            return redirect()->route('auth-log.index');
        })->name('home');

        Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard.index');
        Route::middleware(['asAdmin'])->group(function () {
            Route::get('dashboard/chart/{grade?}', [DashboardController::class, 'chartStudent'])->name('dashboard.chart');
            Route::get('dashboard/pie-chart', [DashboardController::class, 'pieChartData'])->name('dashboard.pieChartData');
        });

        Route::get('verify/resend', [TwoFactorController::class, 'resend'])->middleware('throttle.back:1,1,two-factor')->name('verify.resend');
        Route::resource('verify', TwoFactorController::class)->only(['index', 'store']);

        Route::post('logout', [LoginController::class, 'logout'])->withoutMiddleware('twofactor')->name('logout');

        Route::get('/auth-log', [AuthLogController::class, 'index'])->name('auth-log.index');
        Route::get('/auth-log/list', [AuthLogController::class, 'list'])->name('auth-log.list');

        Route::middleware([
            'asAdmin',
        ])->group(function () {
            Route::prefix('registrant')->group(function () {
                Route::get('/', [RegistrantController::class, 'index'])->name('registrant.index');
                Route::get('/academic-year/list', [RegistrantController::class, 'academicYearList'])->name('registrant.academicYearList');

                Route::get('/academic-year/{academic_year}/', [RegistrantController::class, 'showAcademicYear'])->name('registrant.showAcademicYear')->where('id', '[0-9]+');
                Route::post('/academic-year/{academic_year}/delete-failed-data', [RegistrantController::class, 'deleteSessionFailedData'])->name('deleteSessionFailedData')->where('id', '[0-9]+');
                Route::get('/academic-year/{academic_year}/import', [RegistrantController::class, 'showImportPage'])->name('registrant.showImportPage');
                Route::post('/academic-year/{academic_year}/import', [RegistrantController::class, 'import'])->name('registrant.import');
                Route::get('/academic-year/{academic_year}/export-template', [RegistrantController::class, 'exportTemplate'])->withoutMiddleware('prevent.back')->name('registrant.exportTemplate');
                Route::get('/academic-year/{academic_year}/new-list', [RegistrantController::class, 'getNewRegistrantList'])->name('registrant.getNewRegistrantList');
                Route::get('/academic-year/{academic_year}/approved-list', [RegistrantController::class, 'getApprovedRegistrantList'])->name('registrant.getApprovedRegistrantList');
                Route::get('/academic-year/{academic_year}/rejected-list', [RegistrantController::class, 'getRejectedRegistrantList'])->name('registrant.getRejectedRegistrantList');
                Route::delete('/{registrant}/delete', [RegistrantController::class, 'destroy'])->name('registrant.destroy');
                Route::get('/academic-year/{academic_year}/download/{approval_status?}', [RegistrantController::class, 'download'])->withoutMiddleware('prevent.back')->name('registrant.download');

                // Development route
                Route::get('/demo/print/{approval_status?}', function ($approval_status) {
                    return view('export.registrant', [
                        'registrants' => Registrant::all(),
                        'academic_year' => AcademicYear::first(),
                    ]);
                });

                Route::get('/demo/email/invalid-data', [DemoEmailController::class, 'index'])->name('demo.email.invalid.data');

                // Create registrant route
                Route::prefix('/create')->group(function () {
                    Route::get('/personal', [PersonalController::class, 'personal'])->name('registrant.create.data.personal');
                    Route::post('/personal', [PersonalController::class, 'validatePersonalData'])->name('registrant.create.validatePersonalData');
                    Route::post('/personal/save-to-session', [PersonalController::class, 'savePersonalDataToSession'])->name('registrant.create.savePersonalDataToSession');

                    Route::get('/identity', [IdentityController::class, 'identity'])->name('registrant.create.data.identity');
                    Route::post('/identity', [IdentityController::class, 'validateIdentityData'])->name('registrant.create.validateIdentityData');
                    Route::post('/identity/save-to-session', [IdentityController::class, 'saveIdentityDataToSession'])->name('registrant.create.saveIdentityDataToSession');

                    Route::get('/family', [FamilyController::class, 'family'])->name('registrant.create.data.family');
                    Route::post('/family', [FamilyController::class, 'validateFamilyData'])->name('registrant.create.validateFamilyData');
                    Route::post('/family/save-to-session', [FamilyController::class, 'saveFamilyDataToSession'])->name('registrant.create.saveFamilyDataToSession');

                    Route::get('/guardian', [GuardianController::class, 'guardian'])->name('registrant.create.data.guardian');
                    Route::post('/guardian', [GuardianController::class, 'validateGuardianData'])->name('registrant.create.validateGuardianData');
                    Route::post('/guardian/save-to-session', [GuardianController::class, 'saveGuardianDataToSession'])->name('registrant.create.saveGuardianDataToSession');

                    Route::get('/attachment', [AttachmentController::class, 'attachment'])->name('registrant.create.data.attachment');
                    Route::post('/attachment', [AttachmentController::class, 'validateAttachmentData'])->name('registrant.create.validateAttachmentData');
                });

                // Edit & update registrant route
                Route::get('/{registrant}', [RegistrantController::class, 'edit'])->name('registrant.edit');
                Route::patch('/{registrant}/status-data', [RegistrantController::class, 'updateStatusData'])->name('registrant.updateStatusData');
                Route::patch('/{registrant}', [RegistrantController::class, 'update'])->name('registrant.update');
                Route::get('/print/{registrant}', [Registrantcontroller::class, 'print'])->name('registrant.print');
            });

            Route::prefix('student')->group(function () {
                Route::get('/', [StudentController::class, 'index'])->name('student.index');
                Route::get('/academic-year/list', [StudentController::class, 'academicYearList'])->name('student.academicYearList');
                Route::delete('/academic-year/{academic_year}/delete', [StudentController::class, 'deleteStudentByAcademicYear'])->name('student.deleteStudentByAcademicYear');

                Route::get('/academic-year/{academic_year}', [StudentController::class, 'grades'])->name('student.grades');
                Route::get('/academic-year/{academic_year}/list', [StudentController::class, 'gradeList'])->name('student.gradeList');
                Route::post('/academic-year/{academic_year}/import/select-grade', [StudentController::class, 'selectGrade'])->name('student.selectGrade');
                Route::get('/academic-year/{academic_year}/import', [StudentController::class, 'showImportPage'])->name('student.showImportPage');
                Route::post('/academic-year/{academic_year}/import', [StudentController::class, 'import'])->name('student.import');
                Route::get('/academic-year/{academic_year}/import/export-template', [StudentController::class, 'exportTemplate'])->withoutMiddleware('prevent.back')->name('student.exportTemplate');
                Route::delete('/academic-year/{academic_year}/grade/{grade}/delete', [StudentController::class, 'deleteStudentByGrade'])->name('student.deleteStudentByGrade');

                Route::get('/create', [StudentController::class, 'create'])->name('student.create');
                Route::get('/academic-year/{academic_year}/grade/{grade}/level/{level_id}', [StudentController::class, 'students'])->name('student.students');
                Route::post('/academic-year/{academic_year}/grade/{grade}/level/{level_id}/delete-failed-data', [StudentController::class, 'deleteSessionFailedData'])->name('student.deleteSessionFailedData');
                Route::get('/academic-year/{academic_year}/grade/{grade}/level/{level_id}/list', [StudentController::class, 'studentList'])->name('student.studentList');
                Route::get('/academic-year/{academic_year}/grade/{grade}/level/{level_id}/download', [StudentController::class, 'download'])->withoutMiddleware('prevent.back')->name('student.download');
                Route::delete('/{student_grade}/delete', [StudentController::class, 'destroy'])->name('student.delete');

                Route::get('/{student_grade}', [StudentController::class, 'edit'])->name('student.edit');
                Route::get('{student_grade}/print', [StudentController::class, 'print'])->name('student.print');
                Route::patch('/{student_grade}', [StudentController::class, 'update'])->name('student.update');
                Route::post('/next-grades', [StudentController::class, 'nextGrades'])->name('student.nextGrades');
                Route::post('/stay-grades', [StudentController::class, 'stayGrades'])->name('student.stayGrades');
                Route::post('/update-major', [StudentController::class, 'updateMajor'])->name('student.updateMajor');
                Route::post('/update-sub-grade', [StudentController::class, 'updateSubGrade'])->name('student.updateSubGrade');
                Route::post('/update-status', [StudentController::class, 'updateStatus'])->name('student.updateStatus');
                Route::post('/dropout', [StudentController::class, 'dropout'])->name('student.dropout');
                Route::post('/graduate', [StudentController::class, 'graduate'])->name('student.graduate');

                Route::prefix('academic-year/id')->group(function () {
                    // Listing "grade"
                    Route::get('/', function () {
                        return view('student.grade');
                    })->name('student.grade');

                    Route::prefix('grade/id')->group(function () {
                        // Listing "student"
                        Route::get('/', function () {
                            return view('student.student');
                        })->name('student');

                        // Detail "student"
                        // Route::get('/detail/id', function () {
                        //     return view('student.edit');
                        // })->name('student.edit');
                    });
                });

                // Add new "student"
                Route::prefix('/create')->group(function () {
                    Route::get('/personal', [StudentPersonalController::class, 'personal'])->name('student.create.data.personal');
                    Route::post('/personal', [StudentPersonalController::class, 'validatePersonalData'])->name('student.create.validatePersonalData');
                    Route::post('/personal/save-to-session', [StudentPersonalController::class, 'savePersonalDataToSession'])->name('student.create.savePersonalDataToSession');

                    Route::get('/identity', [StudentIdentityController::class, 'identity'])->name('student.create.data.identity');
                    Route::post('/identity', [StudentIdentityController::class, 'validateIdentityData'])->name('student.create.validateIdentityData');
                    Route::post('/identity/save-to-session', [StudentIdentityController::class, 'saveIdentityDataToSession'])->name('student.create.saveIdentityDataToSession');

                    Route::get('/family', [StudentFamilyController::class, 'family'])->name('student.create.data.family');
                    Route::post('/family', [StudentFamilyController::class, 'validateFamilyData'])->name('student.create.validateFamilyData');
                    Route::post('/family/save-to-session', [StudentFamilyController::class, 'saveFamilyDataToSession'])->name('student.create.saveFamilyDataToSession');

                    Route::get('/guardian', [StudentGuardianController::class, 'guardian'])->name('student.create.data.guardian');
                    Route::post('/guardian', [StudentGuardianController::class, 'validateGuardianData'])->name('student.create.validateGuardianData');
                    Route::post('/guardian/save-to-session', [StudentGuardianController::class, 'saveGuardianDataToSession'])->name('student.create.saveGuardianDataToSession');

                    Route::get('/attachment', [StudentAttachmentController::class, 'attachment'])->name('student.create.data.attachment');
                    Route::post('/attachment', [StudentAttachmentController::class, 'validateAttachmentData'])->name('student.create.validateAttachmentData');
                });
            });

            Route::prefix('alumni')->group(function () {
                // Listing "graduation year"
                Route::get('/', [AlumniController::class, 'index'])->name('alumni.index');
                Route::get('/list', [AlumniController::class, 'list'])->name('alumni.list');
                Route::get('/list/archive', [AlumniController::class, 'listArchive'])->name('list.archive');
                Route::delete('/delete-by-graduation-year/{graduation_year}', [AlumniController::class, 'destroyByGraduationYear'])->name('alumni.destroyByGraduationYear');

                Route::prefix('graduation-year')->group(function () {
                    // Detail "alumni"
                    Route::get('/detail/{alumni}', [AlumniController::class, 'edit'])->name('alumni.edit');
                    // Print detail "alumni"
                    Route::get('/detail/{alumni}/print', [AlumniController::class, 'print'])->name('alumni.print');
                    Route::patch('/detail/{alumni}/update', [AlumniController::class, 'update'])->name('alumni.update');
                    // Listing "alumni"
                    Route::get('/{graduation_year}', [AlumniController::class, 'graduationYear'])->name('alumni');
                    Route::post('/{graduation_year}/delete-failed-data', [AlumniController::class, 'deleteSessionFailedData'])->name('alumni.deleteSessionFailedData');
                    Route::get('/{graduation_year}/list', [AlumniController::class, 'listByYear'])->name('alumni.listByYear');
                    Route::get('/{graduation_year}/import', [AlumniController::class, 'showImportPage'])->name('alumni.showImportPage');
                    Route::post('/{graduation_year}/import', [AlumniController::class, 'import'])->name('alumni.import');
                    Route::get('/{graduation_year}/export-template', [AlumniController::class, 'exportTemplate'])->withoutMiddleware('prevent.back')->name('alumni.exportTemplate');
                    // Download data "alumni"
                    Route::get('/{graduation_year}/download', [AlumniController::class, 'download'])->name('alumni.download')->withoutMiddleware('prevent.back');
                });

                Route::delete('{alumni}/delete', [AlumniController::class, 'destroy'])->name('alumni.destroy');
            });
        });

        Route::get('academic-year/list', [AcademicYearController::class, 'list'])->name('academic-year.list');
        Route::get('academic-year/level/list', [AcademicYearController::class, 'levelList'])->name('academic-year.levelList');
        Route::get('academic-year/level/edit-list/{id}', [AcademicYearController::class, 'editLevelList'])->name('academic-year.editLevelList');
        Route::get('academic-year/{academic_year}/delete', [AcademicYearController::class, 'showDeleteForm'])->name('academic_year.showDeleteForm');
        Route::get('academic-year/{academic_year}/delegate-registrant', [AcademicYearController::class, 'showDelegateRegistrantForm'])->name('academic_year.showDelegateRegistrantForm');
        Route::patch('academic-year/{academic_year}/delegate-registrant', [AcademicYearController::class, 'delegateRegistrant'])->name('academic_year.delegateRegistrant');
        Route::get('academic-year/{academic_year}/delegate-student', [AcademicYearController::class, 'showDelegateStudentForm'])->name('academic_year.showDelegateStudentForm');
        Route::patch('academic-year/{academic_year}/delegate-student', [AcademicYearController::class, 'delegateStudent'])->name('academic_year.delegateStudent');
        Route::get('academic-year/{academic_year}/delegate-alumni', [AcademicYearController::class, 'showDelegateAlumniForm'])->name('academic_year.showDelegateAlumniForm');
        Route::patch('academic-year/{academic_year}/delegate-alumni', [AcademicYearController::class, 'delegateAlumni'])->name('academic_year.delegateAlumni');
        Route::resource('academic-year', AcademicYearController::class)->parameter('academic-year', 'academic_year')->except('show');

        Route::get('user/list', [UserController::class, 'list'])->name('user.list');
        Route::resource('user', UserController::class);

        Route::get('major/list', [MajorController::class, 'list'])->name('major.list');
        Route::resource('major', MajorController::class);

        Route::get('level/list', [LevelController::class, 'list'])->name('level.list');
        Route::get('level/{level}/delete', [LevelController::class, 'showDestroy'])->name('level.showDestroy');
        Route::delete('level/{level}/delete', [LevelController::class, 'destroy'])->name('level.destroy');
        Route::get('level/{level}/delegate-major', [LevelController::class, 'showDelegateMajor'])->name('level.showDelegateMajor');
        Route::patch('level/{level}/delegate-major', [LevelController::class, 'delegateMajor'])->name('level.delegateMajor');
        Route::get('level/{level}/delegate-grade', [LevelController::class, 'showDelegateGrade'])->name('level.showDelegateGrade');
        Route::patch('level/{level}/delegate-grade', [LevelController::class, 'delegateGrade'])->name('level.delegateGrade');
        Route::get('level/{level}/delegate-registrant', [LevelController::class, 'showDelegateRegistrant'])->name('level.showDelegateRegistrant');
        Route::patch('level/{level}/delegate-registrant', [LevelController::class, 'delegateRegistrant'])->name('level.delegateRegistrant');
        Route::get('level/{level}/delegate-student', [LevelController::class, 'showDelegateStudent'])->name('level.showDelegateStudent');
        Route::patch('level/{level}/delegate-student', [LevelController::class, 'delegateStudent'])->name('level.delegateStudent');
        Route::resource('level', LevelController::class)->except('delete');

        Route::get('grade/list', [GradeController::class, 'list'])->name('grade.list');
        Route::resource('grade', GradeController::class);

        Route::get('merchant/list', [MerchantController::class, 'list'])->name('merchant.list');
        Route::resource('merchant', MerchantController::class);

        Route::get('sub-grade/list', [SubGradeController::class, 'list'])->name('sub-grade.list');
        Route::resource('sub-grade', SubGradeController::class)->parameter('sub-grade', 'sub_grade')->only('store', 'edit', 'update', 'destroy');

        Route::get('accountancy/list', [AccountancyController::class, 'list'])->name('accountancy.list');
        Route::resource('accountancy', AccountancyController::class)->except(['create', 'show']);
        Route::get('accountancy/{accountancy}/delete', [AccountancyController::class, 'showDestroy'])->name('accountancy.showDestroy');
        Route::delete('accountancy/{accountancy}/delete', [AccountancyController::class, 'destroy'])->name('accountancy.destroy');
        Route::get('accountancy/{accountancy}/delegate-child', [AccountancyController::class, 'showDelegateChild'])->name('accountancy.showDelegateChild');
        Route::patch('accountancy/{accountancy}/delegate-child', [AccountancyController::class, 'delegateChild'])->name('accountancy.delegateChild');

        Route::prefix('student-cost')->group(function () {
            Route::get('/', [StudentCostTermController::class, 'index'])->name('studentCost.index');
            Route::get('/academic-year/list', [StudentCostTermController::class, 'academicYearList'])->name('studentCost.academicYearList');
            Route::get('/academic-year/{academic_year}', [StudentCostTermController::class, 'grade'])->name('studentCost.grade');
            Route::get('/academic-year/{academic_year}/list', [StudentCostTermController::class, 'gradeList'])->name('studentCost.gradeList');
            Route::get('/academic-year/{academic_year}/grade/{grade}', [StudentCostTermController::class, 'account'])->name('studentCost.accounts');
            Route::patch('/academic-year/{academic_year}/grade/{grade}/applied', [StudentCostTermController::class, 'applied'])->name('studentCost.applied');
            Route::get('/academic-year/{academic_year}/grade/{grade}/list', [StudentCostTermController::class, 'accountList'])->name('studentCost.accountList');
            Route::get('/academic-year/{academic_year}/grade/{grade}/accountancy/{accountancy}/create', [StudentCostTermController::class, 'create'])->name('studentCost.create');
            Route::post('/academic-year/{academic_year}/grade/{grade}/accountancy/{accountancy}', [StudentCostTermController::class, 'store'])->name('studentCost.store');
            Route::get('/academic-year/{academic_year}/grade/{grade}/accountancy/{accountancy}/edit', [StudentCostTermController::class, 'edit'])->name('studentCost.edit');
            Route::patch('/academic-year/{academic_year}/grade/{grade}/accountancy/{accountancy}', [StudentCostTermController::class, 'update'])->name('studentCost.update');
        });

        Route::middleware([
            'asBendahara',
        ])->group(function () {
            Route::prefix('student-invoice')->name('studentInvoice.')->group(function () {
                Route::get('/', [StudentInvoiceController::class, 'index'])->name('index');
                Route::get('/student-grade/listServer', [StudentInvoiceController::class, 'studentListServerSide'])->name('studentListServer');
                Route::get('/student-grade/{studentGrade}/detail', [StudentInvoiceController::class, 'edit'])->name('edit');
                Route::get('/student-grade/{studentGrade}/detail/listBill/serverside', [StudentInvoiceController::class, 'listBillServerSide'])->name('listBillServerSide');
                Route::patch('/student/{studentInvoice}/detail/update', [StudentInvoiceController::class, 'update'])->name('update');
                Route::get('/student-grade/detail-bill/{invoice}', [StudentInvoiceController::class, 'detailBill'])->name('detailBill');
                Route::get('/student-grade/{studentGrade}/detail/listTransaction', [StudentInvoiceController::class, 'listTransaction'])->name('listTransaction');
                Route::get('/student-grade/{studentGrade}/detail/listCancel', [StudentInvoiceController::class, 'listCancel'])->name('listCancel');
                Route::get('/student-grade/detail-transaction/{transaction}', [StudentInvoiceController::class, 'editTransaction'])->name('detailTransaction');
                Route::patch('/student-grade/detail-transaction/{transaction}/cancel', [StudentInvoiceController::class, 'cancelTransaction'])->name('cancelTransaction');
                Route::patch('/student-grade/detail-transaction/{transaction}/update', [StudentInvoiceController::class, 'updateTransaction'])->name('updateTransaction');
                Route::post('/student-grade/detail-bill/data-invoice', [StudentInvoiceController::class, 'getDataInvoice'])->name('getDataInvoice');
                Route::get('/student-grade/{studentGrade}/detail-bill/create-transaction', [StudentInvoiceController::class, 'createTransaction'])->name('createTransaction');
                Route::post('/student-grade/detail-bill/store-transaction', [StudentInvoiceController::class, 'storeTransaction'])->name('storeTransaction');
                Route::get('/student-grade/detail-bill/{transaction}/transaction/print', [StudentInvoiceController::class, 'printTransaction'])->name('printTransaction');
                Route::get('/student-grade/detail-bill/{transaction}/transaction/download', [StudentInvoiceController::class, 'downloadTransaction'])->name('downloadTransaction');
            });

            Route::prefix('student-capability')->name('studentCapability.')->group(function () {
                Route::get('/', [StudentCapabilityController::class, 'academicYear'])->name('academicYear');
                Route::get('/list', [StudentCapabilityController::class, 'academicYearList'])->name('academicYearList');
                Route::get('/academic-year/{academic_year}', [StudentCapabilityController::class, 'grade'])->name('grade');
                Route::get('/academic-year/{academic_year}/list', [StudentCapabilityController::class, 'gradeList'])->name('gradeList');
                Route::get('/academic-year/{academic_year}/grade/{grade}', [StudentCapabilityController::class, 'capability'])->name('capability');
                Route::get('/academic-year/{academic_year}/grade/{grade}/list', [StudentCapabilityController::class, 'capabilityList'])->name('capabilityList');
                Route::post('/academic-year/{academic_year}/grade/{grade}/store-to-session', [StudentCapabilityController::class, 'storeToSession'])->name('storeToSession');
                Route::get('/academic-year/{academic_year}/grade/{grade}/mass-create', [StudentCapabilityController::class, 'massCreate'])->name('massCreate');
                Route::get('/academic-year/{academic_year}/grade/{grade}/mass-create/account-list', [StudentCapabilityController::class, 'massCreateAccountList'])->name('massCreateAccountList');
                Route::post('/academic-year/{academic_year}/grade/{grade}/mass-store', [StudentCapabilityController::class, 'massStore'])->name('massStore');
                Route::get('/academic-year/{academic_year}/grade/{grade}/mass-edit', [StudentCapabilityController::class, 'massEdit'])->name('massEdit');
                Route::get('/academic-year/{academic_year}/grade/{grade}/mass-edit/account-list', [StudentCapabilityController::class, 'massEditAccountList'])->name('massEditAccountList');
                Route::post('/academic-year/{academic_year}/grade/{grade}/mass-update', [StudentCapabilityController::class, 'massUpdate'])->name('massUpdate');
                Route::get('/student-grade/{student_grade}', [StudentCapabilityController::class, 'studentCapability'])->name('studentCapability');
                Route::get('/student-grade/{student_grade}/list', [StudentCapabilityController::class, 'studentCapabilityList'])->name('studentCapabilityList');
                Route::post('/student-grade/{student_grade}', [StudentCapabilityController::class, 'store'])->name('store');
                Route::post('/student-grade/{student_grade}/change', [StudentCapabilityController::class, 'change'])->name('change');
                Route::get('/{student_capability}/student-grade/{student_grade}', [StudentCapabilityController::class, 'studentCapabilityItem'])->name('studentCapabilityItem');
                Route::get('/{student_capability}/list/student-grade/{student_grade}', [StudentCapabilityController::class, 'studentCapabilityItemList'])->name('studentCapabilityItemList');
                Route::get('/{student_capability}/student-grade/{student_grade}/print', [StudentCapabilityController::class, 'print'])->name('print');
                Route::get('/{student_capability}/student-grade/{student_grade}/download', [StudentCapabilityController::class, 'downloadPDF'])->name('download');
                Route::patch('/{student_capability}/student-grade/{student_grade}/update', [StudentCapabilityController::class, 'update'])->name('update');
                Route::post('/{student_capability}/student-grade/{student_grade}/publish', [StudentCapabilityController::class, 'publishInvoice'])->name('publishInvoice');
            });

            Route::prefix('student-transaction')->name('studentTransaction.')->group(function () {
                Route::get('/', [StudentTransactionController::class, 'index'])->name('index');
                Route::get('/list', [StudentTransactionController::class, 'listTransaction'])->name('listTransaction');
                Route::get('/listAll', [StudentTransactionController::class, 'listTransactionAll'])->name('listTransactionAll');
                Route::get('/listServer', [StudentTransactionController::class, 'listTransactionServer'])->name('listTransactionServer');
                Route::get('/{transaction}/edit', [StudentTransactionController::class, 'edit'])->name('edit');
            });
        });

        Route::prefix('report')->middleware([
            'asBendahara',
        ])->group(function () {
            Route::get('/', [ReportController::class, 'index'])->name('report.index');
            Route::get('/income', [ReportController::class, 'income'])->name('report.income');
            Route::get('/income/detail-list', [ReportController::class, 'detailList'])->name('report.detailList');
            Route::get('/income/export-detail', [ReportController::class, 'exportDetail'])->withoutMiddleware('prevent.back')->name('report.exportDetail');

            Route::get('/income/recap-list', [ReportController::class, 'recapList'])->name('report.recapList');
            Route::get('/income/export-recap', [ReportController::class, 'exportRecap'])->withoutMiddleware('prevent.back')->name('report.exportRecap');

            Route::get('/arrear', [ReportArrearController::class, 'arrear'])->name('report.arrear');
            Route::get('/arrear-list', [ReportArrearController::class, 'arrearList'])->name('report.arrearList');
            Route::get('/export-arrear', [ReportArrearController::class, 'exportArrear'])->withoutMiddleware('prevent.back')->name('report.exportArrear');
        });

        Route::prefix('e-wallet')->middleware('can:do-as-cashier')->group(function () {
            Route::get('/', [EwalletController::class, 'index'])->name('ewallet');
            Route::get('/export', [EwalletController::class, 'export'])->withoutMiddleware('prevent.back')->name('ewallet.export');
            Route::get('/list', [EwalletController::class, 'ewalletList'])->name('ewallet.list');
            Route::get('/widget', [EwalletController::class, 'ewalletWIdget'])->name('ewallet.widget');
            Route::get('/printAll', [EwalletController::class, 'qrCodePrintAll'])->name('ewallet.qrCodePrintAll');
            Route::get('/{ewallet}', [EwalletController::class, 'detail'])->name('ewallet.detail');
            Route::get('/{ewallet}/setting', [EwalletController::class, 'setting'])->name('ewallet.setting');
            Route::patch('/{ewallet}/setting', [EwalletController::class, 'updateSetting'])->name('ewallet.updateSetting');
            Route::post('/{ewallet}/send-email-reset-pin', [EwalletController::class, 'sendEmailResetPin'])->name('ewallet.sendEmailResetPin');
            Route::get('/{ewallet}/transaction/list', [EwalletController::class, 'transactionList'])->name('ewallet.transactionList');
            Route::get('/transaction/{ewalletTransaction}', [EwalletController::class, 'transactionDetail'])->name('ewallet.transactionDetail');
            Route::patch('/transaction/{ewalletTransaction}', [EwalletController::class, 'transactionUpdate'])->name('ewallet.transactionUpdate');
            Route::post('/{ewallet}/validatePinConfirm', [EwalletController::class, 'validatePinConfirm'])->name('ewallet.validatePinConfirm');
            Route::get('/{ewallet}/validatePinView', [EwalletController::class, 'validatePinView'])->name('ewallet.validatePinView');
            Route::get('/{ewallet}/blockedPinView', [EwalletController::class, 'blockedPinView'])->name('ewallet.blockedPinView');
            Route::post('/{ewallet}/validatePin', [EwalletController::class, 'validatePin'])->name('ewallet.validatePin');
            Route::get('/{ewallet}/print', [EwalletController::class, 'qrCodePrint'])->name('ewallet.qrCodePrint');
            Route::post('/{ewallet}/topUp', [EwalletController::class, 'topUp'])->name('ewallet.topUp');
            Route::post('/{ewallet}/withdraw', [EwalletController::class, 'withdraw'])->name('ewallet.withdraw');
            Route::post('/{ewallet}/resetPin', [EwalletController::class, 'resetPin'])->name('ewallet.resetPin');

            Route::prefix('transaction-history')->name('transaction.history.')->group(function () {
                Route::get('list', [EwalletTransactionHistoryController::class, 'list'])->name('list');
                Route::get('detail/{ewalletTransaction}', [EwalletTransactionHistoryController::class, 'detail'])->name('detail');
            });
        });

        Route::prefix('setting')->group(function () {
            Route::get('/', [SettingController::class, 'setting'])->name('setting.setting');
            Route::patch('/backup-frquency', [SettingController::class, 'updateBackupFrequency'])->name('setting.updateBackupFrequency');
            Route::patch('/smtp-config', [SettingController::class, 'updateSmtpConfig'])->name('setting.updateSmtpConfig');
            Route::patch('/enabled-2fa', [SettingController::class, 'update2faStatus'])->name('setting.update2faStatus');
            Route::get('/my-profile', [MyprofileController::class, 'myProfile'])->name('setting.myProfile');
            Route::patch('/my-profile', [MyprofileController::class, 'updateMyProfile'])->name('setting.updateMyProfile');
            Route::get('/download-db', [SettingController::class, 'downloadDB'])->name('setting.downloadDB')->withoutMiddleware('prevent.back');

            Route::resource('form', SettingFormController::class, ['as' => 'setting'])->only(['index', 'update']);
            Route::resource('announcement', SettingAnncsController::class, ['as' => 'setting'])->only(['index', 'update']);
            Route::resource('school', SettingSchoolController::class, ['as' => 'setting'])->only(['index', 'update']);
        });

        Route::get('/regency/{id}', [LocationController::class, 'getRegency'])->name('location.getRegency');
        Route::get('/district/{id}', [LocationController::class, 'getDistrict'])->name('location.getDistrict');
        Route::get('/regency-with-selected-province/{id}', [LocationController::class, 'getRegencyWithSelectedProvince'])->name('location.getRegencyWithSelectedProvince');
        Route::get('/get-major-by-level/{level_id}', [MajorController::class, 'getMajorByLevel'])->name('location.getMajorByLevel');
        Route::post('/get-level-by-grade/{grade}', [LevelController::class, 'getLevelByGrade'])->name('location.getLevelByGrade');

        Route::get('/server-side/province', [LocationController::class, 'serverSideProvince'])->name('location.serverSideProvince');
        Route::get('/server-side/regency', [LocationController::class, 'serverSideRegency'])->name('location.serverSideRegency');
        Route::get('/server-side/district', [LocationController::class, 'serverSideDistrict'])->name('location.serverSideDistrict');
        Route::get('/levellist', [LevelController::class, 'levelList'])->name('kbm.level.list');
    });
});

Route::get('/banned', function () {
    $banned_ip = \App\Models\BannedIp::where('ip_address', request()->ip());

    if (! $banned_ip->exists()) {
        return redirect()->route('login.form');
    }

    return view('errors.ip-banned');
})->name('banned');

Route::get('http-status/{code}', function ($code) {
    return abort($code);
})->where('code', '401|403|404|419|429|500|503');

Route::get('/database-not-found', function () {
    return view('errors.database-not-found');
});

Route::get('/email/verify/{id}/{hash}', function () {
    return abort(404);
})->name('registrant.verification.verify');

Route::get('coming-soon', function () {
    return view('coming-soon.index');
})->name('coming.soon');

Route::get('changelog', function () {
    return view('changelog.index');
})->name('changelog');

// Development route
Route::prefix('/dev')->group(function () {
    Route::get('registrant-import-template', [RegistrantController::class, 'importTemplate'])->name('dev.registrant-import-template');
    Route::get('student-import-template', [StudentController::class, 'importTemplate'])->name('dev.student-import-template');
});

Route::get('/email', function () {
    return view('emails.top-up');
});

Route::get('/pdf/download', [DummyController::class, 'download'])->name('kuitansi');
