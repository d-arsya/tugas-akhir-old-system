<div class="tbr_version_item">
    <div class="tbr_timeline">
        <div class="tbr_number tbr_weight-semi-bold">23</div>
    </div>
    <div class="tbr_version_card">
        <div class="tbr_version_card__header" data-toggle="collapse" data-target="#v1_6_0" aria-expanded="false">
            <div class="tbr_version_number tbr_weight-bold">
                <span>Version</span>
                <span>1.6.0</span>
            </div>
            <div class="tbr_published tbr_weight-light tbr_text-grey text-right">
                <span class="d-inline-block d-md-none">10 Mar 22</span>
                <span class="d-none d-md-inline-block">10 Maret 2022</span>
            </div>
            <div class="tbr_acc_icon">
                <svg xmlns="http://www.w3.org/2000/svg" id="Group_7648" data-name="Group 7648" width="24" height="24" viewBox="0 0 24 24">
                    <path id="Path_1055" data-name="Path 1055" d="M0,0H24V24H0Z" fill="none" fill-rule="evenodd"/>
                    <rect id="Rectangle_3289" data-name="Rectangle 3289" width="2" height="14" rx="1" transform="translate(11 5)" fill="#777" opacity="0.3"/>
                    <path id="Path_1056" data-name="Path 1056" d="M6.707-18.707a1,1,0,0,0-1.414,0,1,1,0,0,0,0,1.414l6,6a1,1,0,0,0,1.383.03l6-5.5a1,1,0,0,0,.062-1.413,1,1,0,0,0-1.413-.062L12.03-13.384Z" transform="translate(0 30)" fill="#777"/>
                </svg>
            </div>
        </div>
        <div id="v1_6_0" class="collapse" data-parent="#accVersion">
            <div class="tbr_version_card__body">
                <div class="my-2">New Features :</div>
                <ul>
                    <li>Menambahkan modul <code class="tbr_code_success">Dompet</code></li>
                    <li>Menambahkan role <code class="tbr_code_success">Kasir E-Wallet</code></li>
                </ul>
                <div class="my-2">Files Updated :</div>
                <ul>
                    <li>app/Http/Controllers/Auth/<code class="tbr_code_warning">LoginController.php</code></li>
                    <li>app/Http/Controllers/<code class="tbr_code_warning">DashboardController.php</code></li>
                    <li>app/Http/Controllers/<code class="tbr_code_warning">EwalletController.php</code></li>
                    <li>app/Http/Controllers/<code class="tbr_code_warning">ReportController.php</code></li>
                    <li>app/Http/Controllers/<code class="tbr_code_warning">StudentCapabilityController.php</code></li>
                    <li>app/Http/Controllers/<code class="tbr_code_warning">UserController.php</code></li>
                    <li>app/Http/Middleware/<code class="tbr_code_warning">ActiveUser.php</code></li>
                    <li>app/Http/Requests/<code class="tbr_code_warning">UserRequest.php</code></li>
                    <li>app/Http/Services/<code class="tbr_code_warning">EwalletService.php</code></li>
                    <li>app/Http/Services/<code class="tbr_code_warning">StudentInvoiceService.php</code></li>
                    <li>app/Http/Traits/<code class="tbr_code_warning">UUIDTraits.php</code></li>
                    <li>app/Models/<code class="tbr_code_warning">Ewallet.php</code></li>
                    <li>app/Models/<code class="tbr_code_warning">EwalletTransaction.php</code></li>
                    <li>app/Models/<code class="tbr_code_warning">Student.php</code></li>
                    <li>app/Models/<code class="tbr_code_warning">StudentInvoice.php</code></li>
                    <li>app/Models/<code class="tbr_code_warning">StudentTransaction.php</code></li>
                    <li>app/Models/<code class="tbr_code_warning">User.php</code></li>
                    <li>app/Notifications/<code class="tbr_code_warning">ResetPinNotification.php</code></li>
                    <li>app/Providers/<code class="tbr_code_warning">AuthServiceProvider.php</code></li>
                    <li>app/Providers/<code class="tbr_code_warning">ViewServiceProvider.php</code></li>
                    <li>config/<code class="tbr_code_warning">app.php</code></li>
                    <li>config/<code class="tbr_code_warning">debugbar.php</code></li>
                    <li>database/factories/<code class="tbr_code_danger">AcademicYearFactory.php</code></li>
                    <li>database/factories/<code class="tbr_code_danger">AccountancyFactory.php</code></li>
                    <li>database/factories/<code class="tbr_code_danger">EwalletFactory.php</code></li>
                    <li>database/factories/<code class="tbr_code_danger">EwalletTransactionFactory.php</code></li>
                    <li>database/factories/<code class="tbr_code_danger">StudentFactory.php</code></li>
                    <li>database/factories/<code class="tbr_code_danger">UserFactory.php</code></li>
                    <li>database/migrations/<code class="tbr_code_danger">2022_02_24_110127_update_users_table_6.php</code></li>
                    <li>database/migrations/<code class="tbr_code_danger">2022_02_24_110639_create_ewallets_table.php</code></li>
                    <li>database/migrations/<code class="tbr_code_danger">2022_02_24_110900_create_ewallet_transactions_table.php</code></li>
                    <li>database/seeders/<code class="tbr_code_danger">DatabaseSeeder.php</code></li>
                    <li>database/seeders/<code class="tbr_code_danger">EwalletSeeder.php</code></li>
                    <li>database/seeders/<code class="tbr_code_danger">EwalletTransactionSeeder.php</code></li>
                    <li>database/seeders/<code class="tbr_code_danger">StudentSeeder.php</code></li>
                    <li>database/seeders/<code class="tbr_code_danger">UserSeeder.php</code></li>
                    <li>public/assets/css/<code class="tbr_code_primary">app.css</code></li>
                    <li>public/assets/css/ewallet/<code class="tbr_code_primary">detail-transaction.css</code></li>
                    <li>public/assets/js/<code class="tbr_code_primary">default-ajax2.js</code></li>
                    <li>public/assets/js/ewallet/<code class="tbr_code_primary">ewallet-datatable-tools.js</code></li>
                    <li>public/assets/js/ewallet/<code class="tbr_code_primary">ewallet-student-serverside.js</code></li>
                    <li>public/assets/js/ewallet/<code class="tbr_code_primary">setting.js</code></li>
                    <li>public/assets/js/ewallet/<code class="tbr_code_primary">transaction-datatable.js</code></li>
                    <li>public/assets/js/ewallet/<code class="tbr_code_primary">update-transaction.js</code></li>
                    <li>public/assets/js/student-invoice/<code class="tbr_code_primary">student-bill-filter.js</code></li>
                    <li>public/assets/js/student-invoice/<code class="tbr_code_primary">student-invoice-serverside.js</code></li>
                    <li>public/assets/svg/icons/<code class="tbr_code_primary">eWallet-Option.svg</code></li>
                    <li>public/assets/svg/icons/<code class="tbr_code_primary">eWallet-Setting.svg</code></li>
                    <li>public/assets/svg/icons/<code class="tbr_code_primary">eWallet-TopUp.svg</code></li>
                    <li>public/assets/svg/icons/<code class="tbr_code_primary">eWallet-Withdraw.svg</code></li>
                    <li>public/assets/svg/icons/<code class="tbr_code_primary">wizard_arrow_active_down.svg</code></li>
                    <li>resources/lang/id/<code class="tbr_code_primary">auth.php</code></li>
                    <li>resources/views/emails/<code class="tbr_code_primary">reset-pin.blade.php</code></li>
                    <li>resources/views/ewallet/<code class="tbr_code_primary">detail.blade.php</code></li>
                    <li>resources/views/ewallet/<code class="tbr_code_primary">index.blade.php</code></li>
                    <li>resources/views/ewallet/<code class="tbr_code_primary">qrcode-print.blade.php</code></li>
                    <li>resources/views/ewallet/<code class="tbr_code_primary">setting.blade.php</code></li>
                    <li>resources/views/ewallet/transaction-detail/<code class="tbr_code_primary">index.blade.php</code></li>
                    <li>resources/views/ewallet/transaction-detail/<code class="tbr_code_primary">invalid-update-modal.blade.php</code></li>
                    <li>resources/views/ewallet/transaction-detail/<code class="tbr_code_primary">update-modal.blade.php</code></li>
                    <li>resources/views/layouts/<code class="tbr_code_primary">sidebar-left.blade.php</code></li>
                    <li>resources/views/student-invoice/<code class="tbr_code_primary">detail-history.blade.php</code></li>
                    <li>resources/views/student-transaction/<code class="tbr_code_primary">detail.blade.php</code></li>
                    <li>resources/views/user/<code class="tbr_code_primary">create.blade.php</code></li>
                    <li>resources/views/user/<code class="tbr_code_primary">edit.blade.php</code></li>
                    <li>routes/<code class="tbr_code_warning">web.php</code></li>
                    <li>tests/Feature/<code class="tbr_code_warning">AccountTest.php</code></li>
                    <li>tests/Feature/<code class="tbr_code_warning">AlumniTest.php</code></li>
                    <li>tests/Feature/Ewallet/<code class="tbr_code_warning">EwalletDatatableTest.php</code></li>
                    <li>tests/Feature/Ewallet/<code class="tbr_code_warning">EwalletTest.php</code></li>
                    <li>tests/Feature/<code class="tbr_code_warning">RegistrantTest.php</code></li>
                    <li>tests/Feature/<code class="tbr_code_warning">UserTest.php</code></li>
                </ul>
            </div>
        </div>
    </div>
</div>
