<div class="tbr_version_item">
    <div class="tbr_timeline">
        <div class="tbr_number tbr_weight-semi-bold">4</div>
    </div>
    <div class="tbr_version_card">
        <div class="tbr_version_card__header" data-toggle="collapse" data-target="#v1_1_2" aria-expanded="false">
            <div class="tbr_version_number tbr_weight-bold">
                <span>Version</span>
                <span>1.1.2</span>
            </div>
            <div class="tbr_published tbr_weight-light tbr_text-grey text-right">
                <span class="d-inline-block d-md-none">21 Okt 21</span>
                <span class="d-none d-md-inline-block">21 Oktober 2021</span>
            </div>
            <div class="tbr_acc_icon">
                <svg xmlns="http://www.w3.org/2000/svg" id="Group_7648" data-name="Group 7648" width="24" height="24" viewBox="0 0 24 24">
                    <path id="Path_1055" data-name="Path 1055" d="M0,0H24V24H0Z" fill="none" fill-rule="evenodd"/>
                    <rect id="Rectangle_3289" data-name="Rectangle 3289" width="2" height="14" rx="1" transform="translate(11 5)" fill="#777" opacity="0.3"/>
                    <path id="Path_1056" data-name="Path 1056" d="M6.707-18.707a1,1,0,0,0-1.414,0,1,1,0,0,0,0,1.414l6,6a1,1,0,0,0,1.383.03l6-5.5a1,1,0,0,0,.062-1.413,1,1,0,0,0-1.413-.062L12.03-13.384Z" transform="translate(0 30)" fill="#777"/>
                </svg>
            </div>
        </div>
        <div id="v1_1_2" class="collapse" data-parent="#accVersion">
            <div class="tbr_version_card__body">
                <div class="my-2">Fixed :</div>
                <ul>
                    <li>Menambahkan <code class="tbr_code_warning">validasi digit</code></li>
                    <li>update <code class="tbr_code_chocolate">testing</code></li>
                    <li>update <code class="tbr_code_chocolate">alumni</code></li>
                    <li>update <code class="tbr_code_chocolate">is_blocked</code></li>
                    <li>Update <code class="tbr_code_warning">academic year quota</code> dan <code class="tbr_code_warning">print student</code></li>
                    <li>update <code class="tbr_code_warning">import santri</code> dan <code class="tbr_code_warning">import psb</code></li>
                    <li>update <code class="tbr_code_warning">validasi email</code> unik pada table <code class="tbr_code_warning">tbr_student</code></li>
                    <li>update <code class="tbr_code_chocolate">middleware</code></li>
                    <li>update <code class="tbr_code_chocolate">delete student</code></li>
                </ul>
                <div class="my-2">Files Updated :</div>
                <ul>
                    <li>app/Exports/<code class="tbr_code_warning">StudentExport.php</code></li>
                    <li>app/Http/Controllers/Auth/<code class="tbr_code_warning">CreatePasswordController.php</code></li>
                    <li>app/Http/Controllers/Auth/<code class="tbr_code_warning">ForgotPasswordController.php</code></li>
                    <li>app/Http/Controllers/Student/<code class="tbr_code_warning">AttachmentController.php</code></li>
                    <li>app/Http/Controllers/<code class="tbr_code_warning">AcademicYearController.php</code></li>
                    <li>app/Http/Controllers/<code class="tbr_code_warning">AlumniController.php</code></li>
                    <li>app/Http/Controllers/<code class="tbr_code_warning">RegistrantController.php</code></li>
                    <li>app/Http/Controllers/<code class="tbr_code_warning">StudentController.php</code></li>
                    <li>app/Http/Middleware/<code class="tbr_code_warning">Development.php</code></li>
                    <li>app/Http/Requests/Register/<code class="tbr_code_warning">EmailRequest.php</code></li>
                    <li>app/Http/Requests/Register/<code class="tbr_code_warning">UpdateRequest.php</code></li>
                    <li>app/Http/Requests/Student/<code class="tbr_code_warning">UpdateRequest.php</code></li>
                    <li>app/Http/Traits/Requests/<code class="tbr_code_warning">PersonalRequest.php</code></li>
                    <li>app/Http/<code class="tbr_code_warning">Kernel.php</code></li>
                    <li>app/Imports/<code class="tbr_code_warning">RegistrantsImport.php</code></li>
                    <li>app/Imports/<code class="tbr_code_warning">StudentImport.php</code></li>
                    <li>app/Models/<code class="tbr_code_warning">StudentGrade.php</code></li>
                    <li>database/migrations/<code class="tbr_code_danger">2014_10_12_100000_create_password_resets_table.php</code></li>
                    <li>public/assets/js/student/<code class="tbr_code_primary">edit-general.js</code></li>
                    <li>resources/views/export/<code class="tbr_code_primary">registrant-import-template.blade.php</code></li>
                    <li>resources/views/export/<code class="tbr_code_primary">student.blade.php</code></li>
                    <li>resources/views/export/<code class="tbr_code_primary">student-import-template.blade.php</code></li>
                    <li>resources/views/print/<code class="tbr_code_primary">student.blade.php</code></li>
                    <li>resources/views/registrant/partials/edit/data/<code class="tbr_code_primary">account.blade.php</code></li>
                    <li>resources/views/student/partials/edit/data/<code class="tbr_code_primary">account.blade.php</code></li>
                    <li>resources/views/student/partials/edit/<code class="tbr_code_primary">widget-info.blade.php</code></li>
                    <li>routes/<code class="tbr_code_warning">web.php</code></li>
                    <li>tests/Feature/<code class="tbr_code_warning">AuthenticationTest.php</code></li>
                    <li>tests/Feature/<code class="tbr_code_warning">CreateStudentTest.php</code></li>
                    <li>tests/Feature/<code class="tbr_code_warning">ImportTemplateTest.php</code></li>
                    <li>tests/Feature/<code class="tbr_code_warning">RegistrantTest.php</code></li>
                    <li>tests/Feature/<code class="tbr_code_warning">SettingFormTest.php</code></li>
                    <li>tests/Feature/<code class="tbr_code_warning">StudentTest.php</code></li>
                    <li>tests/Feature/<code class="tbr_code_warning">UserTest.php</code></li>
                    <li>tests/Support/<code class="tbr_code_warning">DataHelper.php</code></li>
                    <li>tests/Support/<code class="tbr_code_warning">DataSettingForm.php</code></li>
                </ul>
            </div>
        </div>
    </div>
</div>