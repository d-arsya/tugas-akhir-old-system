<aside id="sidebar-left" class="sidebar-left">
    <div class="sidebar-header">
        <div class="sidebar-title">{{ __('Navigation') }}</div>
        <div class="sidebar-toggle d-none d-md-flex" data-toggle-class="sidebar-left-collapsed" data-target="html" data-fire-event="sidebar-left-toggle">
            <span class="tbr_hamburger_icon">
                <span></span>
                <span></span>
                <span></span>
            </span>
        </div>
    </div>

    <div class="nano">
        <div class="nano-content">
            <nav id="menu" class="nav-main" role="navigation">
                <ul class="nav nav-main">
                    @canany(['do-as-superadmin', 'do-as-admin'], auth()->user())
                    <li class="tbr_dashboard">
                        <a class="nav-link" href="{{ admin_menu_url('dashboard') }}" anim="ripple">
                            <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" id="Group_6822" data-name="Group 6822" width="24" height="24" viewBox="0 0 24 24">
                                <defs>
                                    <linearGradient id="tbr_general" x1="0.5" x2="0.5" y2="1" gradientUnits="objectBoundingBox">
                                        <stop offset="0" stop-color="#feb683"/>
                                        <stop offset="1" stop-color="#ff8993"/>
                                    </linearGradient>
                                </defs>
                                <rect id="Rectangle_473" data-name="Rectangle 473" width="24" height="24" fill="none"/>
                                <path id="Path_86" data-name="Path 86" d="M2.561,10.682,4.682,8.561a1.5,1.5,0,0,1,2.121,0l2.121,2.121a1.5,1.5,0,0,1,0,2.121L6.8,14.925a1.5,1.5,0,0,1-2.121,0L2.561,12.8A1.5,1.5,0,0,1,2.561,10.682Zm12,0,2.121-2.121a1.5,1.5,0,0,1,2.121,0l2.121,2.121a1.5,1.5,0,0,1,0,2.121L18.8,14.925a1.5,1.5,0,0,1-2.121,0L14.561,12.8A1.5,1.5,0,0,1,14.561,10.682Z" fill-rule="evenodd" opacity="0.3" fill="url(#tbr_general)"/>
                                <path id="Path_87" data-name="Path 87" d="M8.561,16.682l2.121-2.121a1.5,1.5,0,0,1,2.121,0l2.121,2.121a1.5,1.5,0,0,1,0,2.121L12.8,20.925a1.5,1.5,0,0,1-2.121,0L8.561,18.8A1.5,1.5,0,0,1,8.561,16.682Zm0-12,2.121-2.121a1.5,1.5,0,0,1,2.121,0l2.121,2.121a1.5,1.5,0,0,1,0,2.121L12.8,8.925a1.5,1.5,0,0,1-2.121,0L8.561,6.8A1.5,1.5,0,0,1,8.561,4.682Z" fill-rule="evenodd" fill="url(#tbr_general)"/>
                            </svg>
                            <span>Dashboard</span>
                        </a>
                    </li>
                    @endcanany

                    @canany(['do-as-superadmin', 'do-as-bendahara'], auth()->user())
                        <li class="tbr_report">
                            <a class="nav-link" href="{{ admin_menu_url('report') }}" anim="ripple">
                                <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" id="Group_7057" data-name="Group 7057" width="24" height="24" viewBox="0 0 24 24">
                                    <defs>
                                        <linearGradient id="tbr_report" x1="0.5" x2="0.5" y2="1" gradientUnits="objectBoundingBox">
                                            <stop offset="0" stop-color="#3aeaad"/>
                                            <stop offset="1" stop-color="#2cf"/>
                                        </linearGradient>
                                    </defs>
                                    <rect id="Rectangle_3128" data-name="Rectangle 3128" width="24" height="24" fill="none"/>
                                    <path id="Path_1021" data-name="Path 1021" d="M8,3v.5A1.5,1.5,0,0,0,9.5,5h5A1.5,1.5,0,0,0,16,3.5V3h2a2,2,0,0,1,2,2V21a2,2,0,0,1-2,2H6a2,2,0,0,1-2-2V5A2,2,0,0,1,6,3Z" fill-rule="evenodd" opacity="0.3" fill="url(#tbr_report)"/>
                                    <path id="Path_1022" data-name="Path 1022" d="M11,2a1,1,0,0,1,2,0h1.5a.5.5,0,0,1,.5.5v1a.5.5,0,0,1-.5.5h-5A.5.5,0,0,1,9,3.5v-1A.5.5,0,0,1,9.5,2Z" fill-rule="evenodd" fill="url(#tbr_report)"/>
                                    <rect id="Rectangle_3129" data-name="Rectangle 3129" width="5" height="2" rx="1" transform="translate(7 10)" opacity="0.3" fill="url(#tbr_report)"/>
                                    <rect id="Rectangle_3130" data-name="Rectangle 3130" width="9" height="2" rx="1" transform="translate(7 14)" opacity="0.3" fill="url(#tbr_report)"/>
                                </svg>
                                <span>Laporan</span>
                            </a>
                        </li>
                    @endcanany

                    @can('do-as-cashier')
                        <li class="nav-parent tbr_ewallet">
                            <a class="nav-link position-relative" anim="ripple">
                                <svg id="Group_6702" data-name="Group 6702" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
                                    <defs>
                                        <linearGradient id="tbr_ewallet" x1="0.5" x2="0.5" y2="1" gradientUnits="objectBoundingBox">
                                            <stop offset="0" stop-color="#6866e9"/>
                                            <stop offset="1" stop-color="#6866e9"/>
                                        </linearGradient>
                                    </defs>
                                    <rect id="Rectangle_3023" data-name="Rectangle 3023" width="24" height="24" fill="none"/>
                                    <rect id="Rectangle_3024" data-name="Rectangle 3024" width="10" height="12" rx="2" transform="translate(2 2)" fill="url(#tbr_ewallet)" opacity="0.3"/>
                                    <path id="Path_963" data-name="Path 963" d="M4,6H20a2,2,0,0,1,2,2V20a2,2,0,0,1-2,2H4a2,2,0,0,1-2-2V8A2,2,0,0,1,4,6ZM18,16a2,2,0,1,0-2-2A2,2,0,0,0,18,16Z" fill="url(#tbr_ewallet)" fill-rule="evenodd"/>
                                </svg>
                                <span>Dompet</span>
                               
                            </a>
                            <ul class="nav nav-children">
                                <li class="tbr_ewallet__account">
                                    <a href="{{ admin_menu_url('ewallet_account') }}">
                                        <img src="{{ asset('assets/svg/icons/menu/circle.svg') }}" alt="Arrow">
                                        <span>Akun Dompet</span>
                                        @if ($unread_transaction > 0)
                                        <div class="tbr_circle tbr_circle-sidebar tbr_bg-primary tbr_weight-bold">{{ $unread_transaction }}</div>
                                    @endif
                                    </a>
                                </li>
                                <li class="tbr_ewallet__transaction_history">
                                    <a href="{{ admin_menu_url('ewallet_history') }}">
                                        <img src="{{ asset('assets/svg/icons/menu/circle.svg') }}" alt="Arrow">
                                        <span>Riwayat Transaksi</span>
                                    </a>
                                </li>
                            
                            </ul>
                        </li>
                    @endcan

                    @canany(['do-as-superadmin', 'do-as-admin'], auth()->user())
                    <li class="nav-parent tbr_academic">
                        <a class="nav-link" href="#" anim="ripple">
                            <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" id="Group_6809" data-name="Group 6809" width="24" height="24" viewBox="0 0 24 24">
                                <defs>
                                    <linearGradient id="tbr_academic" x1="0.5" x2="0.5" y2="1" gradientUnits="objectBoundingBox">
                                        <stop offset="0" stop-color="#6aa5e3"/>
                                        <stop offset="1" stop-color="#6866e9"/>
                                    </linearGradient>
                                </defs>
                                <rect id="Rectangle_2972" data-name="Rectangle 2972" width="24" height="24" fill="none"/>
                                <path id="Path_993" data-name="Path 993" d="M13,18.945V20h1a2,2,0,0,1,2,2H8a2,2,0,0,1,2-2h1V18.945a8.972,8.972,0,0,1-5.206-2.427L4.739,17.674a1,1,0,1,1-1.477-1.348l1.788-1.959a1,1,0,0,1,1.515.044A7,7,0,1,0,16.121,4.341,1,1,0,1,1,17.3,2.726,9,9,0,0,1,13,18.945Z" fill="url(#tbr_academic)"/>
                                <circle id="Ellipse_369" data-name="Ellipse 369" cx="6" cy="6" r="6" transform="translate(6 4)" opacity="0.3" fill="url(#tbr_academic)"/>
                            </svg>
                            <span>Akademik</span>
                        </a>
                        <ul class="nav nav-children">
                            <li class="nav-parent tbr_academic__student">
                                <a class="nav-link" href="#">
                                    <img src="{{ asset('assets/svg/icons/menu/circle.svg') }}" alt="Arrow">
                                    <span>Santri</span>
                                </a>
                                <ul class="nav nav-children">
                                    <li class="tbr_academic__student_all">
                                        <a href="{{ admin_menu_url('academic_student_all') }}">
                                            <img src="{{ asset('assets/svg/icons/menu/circle.svg') }}" alt="Arrow">
                                            <span>Data Santri</span>
                                        </a>
                                    </li>
                                    <li class="tbr_academic__student_add">
                                        <a href="{{ admin_menu_url('academic_student_add') }}">
                                            <img src="{{ asset('assets/svg/icons/menu/circle.svg') }}" alt="Arrow">
                                            <span>Tambah</span>
                                        </a>
                                    </li>
                                </ul>
                            </li>
                            <li class="nav-parent tbr_academic__alumni">
                                <a class="nav-link" href="#">
                                    <img src="{{ asset('assets/svg/icons/menu/circle.svg') }}" alt="Arrow">
                                    <span>Alumni</span>
                                </a>
                                <ul class="nav nav-children">
                                    <li class="tbr_academic__alumni_all">
                                        <a href="{{ admin_menu_url('academic_alumni_all') }}">
                                            <img src="{{ asset('assets/svg/icons/menu/circle.svg') }}" alt="Arrow">
                                            <span>Data Alumni</span>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="{{ admin_menu_url('academic_alumni_dashboard') }}">
                                            <img src="{{ asset('assets/svg/icons/menu/circle.svg') }}" alt="Arrow">
                                            <span>Dashboard</span>
                                        </a>
                                    </li>
                                </ul>
                            </li>
                            <li class="nav-parent tbr_academic__registrant">
                                <a class="nav-link" href="#">
                                    <img src="{{ asset('assets/svg/icons/menu/circle.svg') }}" alt="Arrow">
                                    <span>PSB</span>
                                </a>
                                <ul class="nav nav-children">
                                    <li class="tbr_academic__registrant_all">
                                        <a href="{{ admin_menu_url('academic_registrant_all') }}">
                                            <img src="{{ asset('assets/svg/icons/menu/circle.svg') }}" alt="Arrow">
                                            <span>Data PSB</span>
                                        </a>
                                    </li>
                                    <li class="tbr_academic__registrant_add">
                                        <a href="{{ admin_menu_url('academic_registrant_add') }}">
                                            <img src="{{ asset('assets/svg/icons/menu/circle.svg') }}" alt="Arrow">
                                            <span>Tambah</span>
                                        </a>
                                    </li>
                                </ul>
                            </li>
                        </ul>
                    </li>
                    @endcanany

                    @canany(['do-as-superadmin', 'do-as-bendahara'], auth()->user())
                        <li class="nav-parent tbr_finance">
                            <a class="nav-link" href="#" anim="ripple">
                                <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24.195" height="24" viewBox="0 0 24.195 24">
                                    <defs>
                                        <linearGradient id="tbr_finance" x1="0.5" x2="0.5" y2="1" gradientUnits="objectBoundingBox">
                                            <stop offset="0" stop-color="#c694f9"/>
                                            <stop offset="1" stop-color="#ab64f4"/>
                                        </linearGradient>
                                    </defs>
                                    <g id="Group_6824" data-name="Group 6824" transform="translate(0.195)">
                                        <rect id="Rectangle_2785" data-name="Rectangle 2785" width="24" height="24" fill="none"/>
                                        <path id="Path_957" data-name="Path 957" d="M2,6H21a1,1,0,0,1,1,1V17a1,1,0,0,1-1,1H2a1,1,0,0,1-1-1V7A1,1,0,0,1,2,6Zm9.5,10a4,4,0,1,0-4-4A4,4,0,0,0,11.5,16Z" transform="matrix(0.966, 0.259, -0.259, 0.966, 3.498, -2.568)" fill-rule="evenodd" opacity="0.3" fill="url(#tbr_finance)"/>
                                        <path id="Path_958" data-name="Path 958" d="M2,6H21a1,1,0,0,1,1,1V17a1,1,0,0,1-1,1H2a1,1,0,0,1-1-1V7A1,1,0,0,1,2,6Zm9.5,10a4,4,0,1,0-4-4A4,4,0,0,0,11.5,16Zm0-2a2,2,0,1,0-2-2A2,2,0,0,0,11.5,14Z" fill-rule="evenodd" fill="url(#tbr_finance)"/>
                                    </g>
                                </svg>
                                <span>Pembayaran Santri</span>
                            </a>
                            <ul class="nav nav-children">
                                <li class="tbr_finance__student_bill">
                                    <a href="{{ admin_menu_url('finance_bill') }}">
                                        <img src="{{ asset('assets/svg/icons/menu/circle.svg') }}" alt="Arrow">
                                        <span>Tagihan</span>
                                    </a>
                                </li>
                                <li class="tbr_finance__student_capability">
                                    <a href="{{ admin_menu_url('finance_capability') }}">
                                        <img src="{{ asset('assets/svg/icons/menu/circle.svg') }}" alt="Arrow">
                                        <span>Kesanggupan</span>
                                    </a>
                                </li>
                                <li class="tbr_finance__history">
                                    <a href="{{ admin_menu_url('finance_history') }}">
                                        <img src="{{ asset('assets/svg/icons/menu/circle.svg') }}" alt="Arrow">
                                        <span>Riwayat</span>
                                    </a>
                                </li>
                            </ul>
                        </li>
                    @endcanany

                    @canany(['do-as-superadmin', 'do-as-admin', 'do-as-bendahara', 'do-as-cashier'], auth()->user())
                        <li class="nav-parent tbr_master">
                            <a class="nav-link" href="#" anim="ripple">
                                <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" id="Group_6823" data-name="Group 6823" width="24" height="24" viewBox="0 0 24 24">
                                    <defs>
                                        <linearGradient id="tbr_master" x1="0.5" x2="0.5" y2="1" gradientUnits="objectBoundingBox">
                                            <stop offset="0" stop-color="#6fe3ff"/>
                                            <stop offset="1" stop-color="#2fc7f5"/>
                                        </linearGradient>
                                    </defs>
                                    <path id="Path_987" data-name="Path 987" d="M0,0H24V24H0Z" fill="none" fill-rule="evenodd"/>
                                    <path id="Path_988" data-name="Path 988" d="M4.857,1h6.879a1.5,1.5,0,0,1,.969.355l4.764,4.029A1.5,1.5,0,0,1,18,6.529V19.083C18,20.874,17.98,21,16.143,21H4.857C3.02,21,3,20.874,3,19.083V2.917C3,1.126,3.02,1,4.857,1ZM8,12a1,1,0,0,0,0,2h7a1,1,0,0,0,0-2Zm0,4a1,1,0,0,0,0,2h3a1,1,0,0,0,0-2Z" opacity="0.3" fill="url(#tbr_master)"/>
                                    <path id="Path_989" data-name="Path 989" d="M6.857,3h7.879a1.5,1.5,0,0,1,.969.355l4.764,4.029A1.5,1.5,0,0,1,21,8.529V21.083C21,22.874,20.98,23,19.143,23H6.857C5.02,23,5,22.874,5,21.083V4.917C5,3.126,5.02,3,6.857,3ZM8,12a1,1,0,0,0,0,2h7a1,1,0,0,0,0-2Zm0,4a1,1,0,0,0,0,2h3a1,1,0,0,0,0-2Z" fill="url(#tbr_master)"/>
                                </svg>
                                <span>Data Master</span>
                            </a>
                            <ul class="nav nav-children">
                                @canany(['do-as-superadmin', 'do-as-admin'], auth()->user())
                                    <li class="nav-parent tbr_master__academic_year">
                                        <a class="nav-link" href="#">
                                            <img src="{{ asset('assets/svg/icons/menu/circle.svg') }}" alt="Arrow">
                                            <span>Tahun Ajaran</span>
                                        </a>
                                        <ul class="nav nav-children">
                                            <li class="tbr_master__academic_year_all">
                                                <a href="{{ admin_menu_url('master_academic_year_all') }}">
                                                    <img src="{{ asset('assets/svg/icons/menu/circle.svg') }}" alt="Arrow">
                                                    <span>Semua</span>
                                                </a>
                                            </li>
                                            <li class="tbr_master__academic_year_add">
                                                <a href="{{ admin_menu_url('master_academic_year_add') }}">
                                                    <img src="{{ asset('assets/svg/icons/menu/circle.svg') }}" alt="Arrow">
                                                    <span>Tambah</span>
                                                </a>
                                            </li>
                                        </ul>
                                    </li>
                                @endcanany
                                @canany(['do-as-superadmin', 'do-as-bendahara'], auth()->user())
                                    <li class="nav-parent tbr_master__finance">
                                        <a class="nav-link" href="#">
                                            <img src="{{ asset('assets/svg/icons/menu/circle.svg') }}" alt="Arrow">
                                            <span>Keuangan</span>
                                        </a>
                                        <ul class="nav nav-children">
                                            <li class="tbr_master__student_cost">
                                                <a href="{{ admin_menu_url('master_student_cost') }}">
                                                    <img src="{{ asset('assets/svg/icons/menu/circle.svg') }}" alt="Arrow">
                                                    <span>Biaya Santri</span>
                                                </a>
                                            </li>
                                            <li class="tbr_master__finance_category">
                                                <a href="{{ admin_menu_url('master_finance_category') }}">
                                                    <img src="{{ asset('assets/svg/icons/menu/circle.svg') }}" alt="Arrow">
                                                    <span>Akun</span>
                                                </a>
                                            </li>
                                        </ul>
                                    </li>
                                @endcanany
                                @canany(['do-as-superadmin', 'do-as-admin'], auth()->user())
                                <li class="nav-parent tbr_master__academic">
                                    <a class="nav-link" href="#">
                                        <img src="{{ asset('assets/svg/icons/menu/circle.svg') }}" alt="Arrow">
                                        <span>Akademik</span>
                                    </a>
                                    <ul class="nav nav-children">
                                        <li class="tbr_master__grade">
                                            <a href="{{ admin_menu_url('master_grade') }}">
                                                <img src="{{ asset('assets/svg/icons/menu/circle.svg') }}" alt="Arrow">
                                                <span>Kelas</span>
                                            </a>
                                        </li>
                                        <li class="tbr_master__major">
                                            <a href="{{ admin_menu_url('master_major') }}">
                                                <img src="{{ asset('assets/svg/icons/menu/circle.svg') }}" alt="Arrow">
                                                <span>Jurusan</span>
                                            </a>
                                        </li>
                                        <li class="tbr_master__level">
                                            <a href="{{ admin_menu_url('master_level') }}">
                                                <img src="{{ asset('assets/svg/icons/menu/circle.svg') }}" alt="Arrow">
                                                <span>Jenjang</span>
                                            </a>
                                        </li>
                                    </ul>
                                </li>
                                @endcanany
                                @canany(['do-as-superadmin', 'do-as-admin','do-as-cashier'], auth()->user())
                                <li class="nav-parent tbr_master__merchant">
                                    <a class="nav-link" href="#">
                                        <img src="{{ asset('assets/svg/icons/menu/circle.svg') }}" alt="Arrow">
                                        <span>Merchant</span>
                                    </a>
                                    <ul class="nav nav-children">
                                        <li class="tbr_master__merchant_all">
                                            <a href="{{ admin_menu_url('master_merchant_all') }}">
                                                <img src="{{ asset('assets/svg/icons/menu/circle.svg') }}" alt="Arrow">
                                                <span>Data Merchant</span>
                                            </a>
                                        </li>
                                        <li class="tbr_master__merchant_add">
                                            <a href="{{ admin_menu_url('master_merchant_add') }}"> 
                                                <img src="{{ asset('assets/svg/icons/menu/circle.svg') }}" alt="Arrow">
                                                <span>Tambah</span>
                                            </a>
                                        </li>
                                        
                                    </ul>
                                </li>
                                @endcanany
                            </ul>
                        </li>
                    @endcanany

                    <li class="nav-parent tbr_other">
                        <a class="nav-link" href="#" anim="ripple">
                            <svg id="Group_5834" data-name="Group 5834" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24" height="24" viewBox="0 0 24 24">
                                <defs>
                                  <linearGradient id="linear-gradient" x1="0.5" x2="0.5" y2="1" gradientUnits="objectBoundingBox">
                                    <stop offset="0" stop-color="#c694f9"/>
                                    <stop offset="1" stop-color="#ab64f4"/>
                                  </linearGradient>
                                </defs>
                                <rect id="Rectangle_475" data-name="Rectangle 475" width="24" height="24" fill="none"/>
                                <path id="Path_88" data-name="Path 88" d="M18.622,9.75h.128a2.25,2.25,0,0,1,0,4.5h-.065a.5.5,0,0,0-.358.835l.045.045a2.251,2.251,0,1,1-3.183,3.183l-.039-.039a.5.5,0,0,0-.841.349v.128a2.25,2.25,0,0,1-4.5,0,.524.524,0,0,0-.363-.514.485.485,0,0,0-.532.092l-.045.045A2.251,2.251,0,1,1,5.687,15.19l.039-.039a.5.5,0,0,0-.349-.841H5.25a2.25,2.25,0,0,1,0-4.5.524.524,0,0,0,.514-.363.485.485,0,0,0-.092-.532l-.045-.045A2.251,2.251,0,1,1,8.81,5.687l.039.039a.487.487,0,0,0,.538.1L9.495,5.8a.486.486,0,0,0,.255-.424V5.25a2.25,2.25,0,0,1,4.5,0v.065a.491.491,0,0,0,.3.449.485.485,0,0,0,.532-.092l.045-.045A2.251,2.251,0,1,1,18.313,8.81l-.039.039a.488.488,0,0,0-.1.538l.023.108A.486.486,0,0,0,18.622,9.75Z" opacity="0.3" fill="url(#linear-gradient)"/>
                                <path id="Path_89" data-name="Path 89" d="M12,15a3,3,0,1,0-3-3A3,3,0,0,0,12,15Z" fill-rule="evenodd" fill="url(#linear-gradient)"/>
                              </svg>
                            <span>Lainnya</span>
                        </a>
                        <ul class="nav nav-children">
                            @can('do-as-superadmin', auth()->user())
                                <li class="nav-parent tbr_other__user">
                                    <a class="nav-link" href="#">
                                        <img src="{{ asset('assets/svg/icons/menu/circle.svg') }}" alt="Arrow">
                                        <span>Pengelola</span>
                                    </a>
                                    <ul class="nav nav-children">
                                        <li class="tbr_other__user_all">
                                            <a href="{{ admin_menu_url('other_user_all') }}">
                                                <img src="{{ asset('assets/svg/icons/menu/circle.svg') }}" alt="Arrow">
                                                <span>Semua</span>
                                            </a>
                                        </li>
                                        <li class="tbr_other__user_add">
                                            <a href="{{ admin_menu_url('other_user_add') }}">
                                                <img src="{{ asset('assets/svg/icons/menu/circle.svg') }}" alt="Arrow">
                                                <span>Tambah</span>
                                            </a>
                                        </li>
                                    </ul>
                                </li>
                            @endcan
                            <li class="nav-parent tbr_other__setting">
                                <a class="nav-link" href="#">
                                    <img src="{{ asset('assets/svg/icons/menu/circle.svg') }}" alt="Arrow">
                                    <span>Pengaturan</span>
                                </a>
                                <ul class="nav nav-children">
                                    @canany(['do-as-superadmin', 'do-as-admin'], auth()->user())
                                        <li class="tbr_other__setting_announcement">
                                            <a href="{{ admin_menu_url('other_setting_announcement') }}">
                                                <img src="{{ asset('assets/svg/icons/menu/circle.svg') }}" alt="Arrow">
                                                <span>Pengumuman PSB</span>
                                            </a>
                                        </li>
                                        <li class="tbr_other__setting_form_registrant">
                                            <a href="{{ admin_menu_url('other_setting_form') }}">
                                                <img src="{{ asset('assets/svg/icons/menu/circle.svg') }}" alt="Arrow">
                                                <span>Form Data Santri</span>
                                            </a>
                                        </li>
                                        <li class="tbr_other__setting_profile_school">
                                            <a href="{{ admin_menu_url('other_setting_school') }}">
                                                <img src="{{ asset('assets/svg/icons/menu/circle.svg') }}" alt="Arrow">
                                                <span>Profil Pondok</span>
                                            </a>
                                        </li>
                                    @endcanany
                                    <li class="tbr_other__setting_profile">
                                        <a href="{{ admin_menu_url('other_setting_profile') }}">
                                            <img src="{{ asset('assets/svg/icons/menu/circle.svg') }}" alt="Arrow">
                                            <span>Profil Saya</span>
                                        </a>
                                    </li>
                                    @can('do-as-superadmin', auth()->user())
                                        <li class="tbr_other__setting_system">
                                            <a href="{{ admin_menu_url('other_setting_system') }}">
                                                <img src="{{ asset('assets/svg/icons/menu/circle.svg') }}" alt="Arrow">
                                                <span>Sistem</span>
                                            </a>
                                        </li>
                                    @endcan
                                </ul>
                            </li>
                            @can('do-as-superadmin', auth()->user())
                                <li class="tbr_other__authentication_log">
                                    <a href="{{ admin_menu_url('other_auth_log') }}">
                                        <img src="{{ asset('assets/svg/icons/menu/circle.svg') }}" alt="Arrow">
                                        <span>Authentication Log</span>
                                    </a>
                                </li>
                            @endcan
                        </ul>
                    </li>
                </ul>
            </nav>
        </div>

        <script>
            // Maintain Scroll Position
            if (typeof localStorage != 'undefined') {
                if (localStorage.getItem('sidebar-left-position') != null) {
                    var initialPosition = localStorage.getItem('sidebar-left-position'),
                        sidebarLeft = document.querySelector('#sidebar-left .nano-content');

                    sidebarLeft.scrollTop = initialPosition;
                }
            }
        </script>
    </div>

    {{-- <div class="tbr_theme theme-switch">
        <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24" height="24" viewBox="0 0 24 24">
            <defs>
                <linearGradient id="tbr_night_mode" x1="0.5" x2="0.5" y2="1" gradientUnits="objectBoundingBox">
                    <stop offset="0" stop-color="#3aeaad"/>
                    <stop offset="1" stop-color="#2cf"/>
                </linearGradient>
            </defs>
            <g id="Group_6829" data-name="Group 6829" transform="translate(-24 -703)">
                <g id="Layer_2" data-name="Layer 2" transform="translate(24 703)">
                    <g id="moon">
                        <rect id="Rectangle_3001" data-name="Rectangle 3001" width="24" height="24" opacity="0" fill="url(#tbr_night_mode)"/>
                        <g id="Group_6831" data-name="Group 6831" transform="translate(0 1)">
                            <path id="Path_1006" data-name="Path 1006" d="M12.3,22h-.1a10.31,10.31,0,0,1-7.34-3.15,10.46,10.46,0,0,1-.26-14,10.13,10.13,0,0,1,4-2.74A.985.985,0,0,1,9.9,3.33a8.4,8.4,0,0,0,1.94,8.81,8.47,8.47,0,0,0,8.83,1.94,1,1,0,0,1,1.27,1.29A10.16,10.16,0,0,1,19.6,19a10.28,10.28,0,0,1-7.3,3ZM7.46,4.92A7.93,7.93,0,0,0,6.09,6.14a8.44,8.44,0,0,0,.2,11.32A8.29,8.29,0,0,0,12.22,20h.08a8.34,8.34,0,0,0,6.78-3.49A10.37,10.37,0,0,1,7.46,4.92Z" fill="url(#tbr_night_mode)"/>
                            <path id="Path_1012" data-name="Path 1012" d="M5.2,11.356A.779.779,0,0,0,6,12a.779.779,0,0,0,.8-.64C7.2,9.6,7.6,9.2,9.436,8.718A.646.646,0,0,0,10,8a.779.779,0,0,0-.64-.8C7.6,6.8,7.2,6.4,6.8,4.64A.779.779,0,0,0,6,4a.779.779,0,0,0-.8.64C4.8,6.4,4.4,6.8,2.64,7.2a.82.82,0,0,0,0,1.6C4.4,9.2,4.8,9.6,5.2,11.356Z" transform="translate(10.971 -4)" fill="url(#tbr_night_mode)"/>
                            <path id="Path_1013" data-name="Path 1013" d="M11.006,14.006a1.006,1.006,0,1,0,0,2.012,1.006,1.006,0,0,0,2.012,0,1.006,1.006,0,1,0,0-2.012,1.006,1.006,0,1,0-2.012,0Z" transform="translate(9.977 -5.841)" fill="url(#tbr_night_mode)"/>
                        </g>
                    </g>
                </g>
            </g>
        </svg>
        <span>Night Mode</span>
        <div class="form-group form-check">
            <input type="checkbox" class="form-check-input d-none" id="theme">
            <label class="form-check-label" for="theme"></label>
        </div>
    </div>
    <script src="{{ asset('assets/js/theme.js') }}"></script> --}}
</aside>