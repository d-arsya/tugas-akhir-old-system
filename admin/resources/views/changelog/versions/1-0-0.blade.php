<div class="tbr_version_item">
    <div class="tbr_timeline">
        <div class="tbr_number tbr_weight-semi-bold">1</div>
    </div>
    <div class="tbr_version_card">
        <div class="tbr_version_card__header" data-toggle="collapse" data-target="#v1_0_0" aria-expanded="false">
            <div class="tbr_version_number tbr_weight-bold">
                <span>Version</span>
                <span>1.0.0</span>
            </div>
            <div class="tbr_published tbr_weight-light tbr_text-grey text-right">
                <span class="d-inline-block d-md-none">23 Sep 21</span>
                <span class="d-none d-md-inline-block">23 September 2021</span>
            </div>
            <div class="tbr_acc_icon">
                <svg xmlns="http://www.w3.org/2000/svg" id="Group_7648" data-name="Group 7648" width="24" height="24" viewBox="0 0 24 24">
                    <path id="Path_1055" data-name="Path 1055" d="M0,0H24V24H0Z" fill="none" fill-rule="evenodd"/>
                    <rect id="Rectangle_3289" data-name="Rectangle 3289" width="2" height="14" rx="1" transform="translate(11 5)" fill="#777" opacity="0.3"/>
                    <path id="Path_1056" data-name="Path 1056" d="M6.707-18.707a1,1,0,0,0-1.414,0,1,1,0,0,0,0,1.414l6,6a1,1,0,0,0,1.383.03l6-5.5a1,1,0,0,0,.062-1.413,1,1,0,0,0-1.413-.062L12.03-13.384Z" transform="translate(0 30)" fill="#777"/>
                </svg>
            </div>
        </div>
        <div id="v1_0_0" class="collapse" data-parent="#accVersion">
            <div class="tbr_version_card__body">
                <div class="my-2">New Features :</div>
                <ul>
                    <li>Menambahkan module <code class="tbr_code_success">authentication</code></li>
                    <li>Menambahkan module <code class="tbr_code_success">dashboard</code></li>
                    <li>Menambahkan module <code class="tbr_code_success">data psb</code></li>
                    <li>Menambahkan module <code class="tbr_code_success">data santri</code></li>
                    <li>Menambahkan module <code class="tbr_code_success">data alumni</code></li>
                    <li>Menambahkan module <code class="tbr_code_success">tahun ajaran</code></li>
                    <li>Menambahkan module <code class="tbr_code_success">jurusan</code></li>
                    <li>Menambahkan module <code class="tbr_code_success">jenjang</code></li>
                    <li>Menambahkan module <code class="tbr_code_success">pengelola</code></li>
                    <li>Menambahkan module <code class="tbr_code_success">setting</code></li>
                    <li>Menambahkan module <code class="tbr_code_success">error page</code></li>
                </ul>
                <div class="my-2">New Dependency :</div>
                <ul>
                    <li><code class="tbr_code_warning">maatwebsite/excel</code> untuk export data ke dalam excel</li>
                    <li><code class="tbr_code_warning">spatie/db-dumper</code> untuk export database</li>
                    <li><code class="tbr_code_warning">yajra/laravel-datatables-oracle</code> untuk datatable serverside</li>
                </ul>
                <div class="my-2">Files Updated :</div>
                <ul>
                    <li>app/<code class="tbr_code_warning">Exports/...</code></li>
                    <li>app/Helpers/<code class="tbr_code_warning">Helper.php</code></li>
                    <li>app/Http/<code class="tbr_code_warning">Controllers/...</code></li>
                    <li>app/Http/Middleware<code class="tbr_code_warning">ActiveUser.php</code></li>
                    <li>app/Http/Middleware<code class="tbr_code_warning">Authenticate.php</code></li>
                    <li>app/Http/Middleware<code class="tbr_code_warning">DbGone.php</code></li>
                    <li>app/Http/Middleware<code class="tbr_code_warning">Development.php</code></li>
                    <li>app/Http/Middleware<code class="tbr_code_warning">EncryptCookies.php</code></li>
                    <li>app/Http/Middleware<code class="tbr_code_warning">IpMiddleware.php</code></li>
                    <li>app/Http/Middleware<code class="tbr_code_warning">PreventBack.php</code></li>
                    <li>app/Http/Middleware<code class="tbr_code_warning">PreventRequestsDuringMaintenance.php</code></li>
                    <li>app/Http/Middleware<code class="tbr_code_warning">RedirectIfAuthenticated.php</code></li>
                    <li>app/Http/Middleware<code class="tbr_code_warning">SuperadminExist.php</code></li>
                    <li>app/Http/Middleware<code class="tbr_code_warning">ThrottleBack.php</code></li>
                    <li>app/Http/Middleware<code class="tbr_code_warning">TrimStrings.php</code></li>
                    <li>app/Http/Middleware<code class="tbr_code_warning">TrustHosts.php</code></li>
                    <li>app/Http/Middleware<code class="tbr_code_warning">TrustProxies.php</code></li>
                    <li>app/Http/Middleware<code class="tbr_code_warning">TwoFactor.php</code></li>
                    <li>app/Http/Middleware<code class="tbr_code_warning">VerifyCsrfToken.php</code></li>
                    <li>app/Http/<code class="tbr_code_warning">Requests/...</code></li>
                    <li>app/Http/<code class="tbr_code_warning">Services/...</code></li>
                    <li>app/Http/<code class="tbr_code_warning">Traits/...</code></li>
                    <li>app/Http/<code class="tbr_code_warning">Kernel.php</code></li>
                    <li>app/<code class="tbr_code_warning">Imports/...</code></li>
                    <li>app/<code class="tbr_code_warning">Listeners/...</code></li>
                    <li>app/<code class="tbr_code_warning">Models/...</code></li>
                    <li>app/<code class="tbr_code_warning">Notifications/...</code></li>
                    <li>app/<code class="tbr_code_warning">Policies/...</code></li>
                    <li>app/<code class="tbr_code_warning">Rules/...</code></li>
                    <li>app/<code class="tbr_code_warning">Traits/...</code></li>
                    <li>config/<code class="tbr_code_warning">app.php</code></li>
                    <li>config/<code class="tbr_code_warning">database.php</code></li>
                    <li>config/<code class="tbr_code_warning">datatables.php</code></li>
                    <li><code class="tbr_code_danger">database/</code></li>
                    <li>public/<code class="tbr_code_primary">assets/...</code></li>
                    <li>public/<code class="tbr_code_primary">porto/...</code></li>
                    <li>resources/<code class="tbr_code_primary">views/...</code></li>
                    <li>routes/<code class="tbr_code_warning">web.php</code></li>
                    <li><code class="tbr_code_warning">tests/...</code></li>
                </ul>
            </div>
        </div>
    </div>
</div>