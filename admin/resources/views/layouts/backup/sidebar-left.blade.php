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
                    <li class="tbr_dashboard">
                        <a class="nav-link" href="{{ route('dashboard.index') }}" anim="ripple">
                            <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" id="Group_5847" data-name="Group 5847" width="24" height="24" viewBox="0 0 24 24">
                                <defs>
                                    <linearGradient id="tbr_dashboard" x1="0.5" x2="0.5" y2="1" gradientUnits="objectBoundingBox">
                                        <stop offset="0" stop-color="#feb683"/>
                                        <stop offset="1" stop-color="#ff8993"/>
                                    </linearGradient>
                                </defs>
                                <rect id="Rectangle_473" data-name="Rectangle 473" width="24" height="24" fill="none"/>
                                <path id="Path_86" data-name="Path 86" d="M2.561,10.682,4.682,8.561a1.5,1.5,0,0,1,2.121,0l2.121,2.121a1.5,1.5,0,0,1,0,2.121L6.8,14.925a1.5,1.5,0,0,1-2.121,0L2.561,12.8A1.5,1.5,0,0,1,2.561,10.682Zm12,0,2.121-2.121a1.5,1.5,0,0,1,2.121,0l2.121,2.121a1.5,1.5,0,0,1,0,2.121L18.8,14.925a1.5,1.5,0,0,1-2.121,0L14.561,12.8A1.5,1.5,0,0,1,14.561,10.682Z" fill-rule="evenodd" opacity="0.3" fill="url(#tbr_dashboard)"/>
                                <path id="Path_87" data-name="Path 87" d="M8.561,16.682l2.121-2.121a1.5,1.5,0,0,1,2.121,0l2.121,2.121a1.5,1.5,0,0,1,0,2.121L12.8,20.925a1.5,1.5,0,0,1-2.121,0L8.561,18.8A1.5,1.5,0,0,1,8.561,16.682Zm0-12,2.121-2.121a1.5,1.5,0,0,1,2.121,0l2.121,2.121a1.5,1.5,0,0,1,0,2.121L12.8,8.925a1.5,1.5,0,0,1-2.121,0L8.561,6.8A1.5,1.5,0,0,1,8.561,4.682Z" fill-rule="evenodd" fill="url(#tbr_dashboard)"/>
                            </svg>
                            <span>Dashboard</span>
                        </a>
                    </li>

                    <li class="nav-parent tbr_registrant">
                        <a class="nav-link" href="#" anim="ripple">
                            <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" id="Group_5957" data-name="Group 5957" width="24" height="24" viewBox="0 0 24 24">
                                <defs>
                                    <linearGradient id="tbr_registrant" x1="0.5" x2="0.5" y2="1" gradientUnits="objectBoundingBox">
                                        <stop offset="0" stop-color="#6aa5e3"/>
                                        <stop offset="1" stop-color="#6866e9"/>
                                    </linearGradient>
                                </defs>
                                <path id="Path_83" data-name="Path 83" d="M0,0H24V24H0Z" fill="none" fill-rule="evenodd"/>
                                <path id="Path_84" data-name="Path 84" d="M18,14a3,3,0,1,1,3-3A3,3,0,0,1,18,14ZM9,11a4,4,0,1,1,4-4A4,4,0,0,1,9,11Z" opacity="0.3" fill="url(#tbr_registrant)"/>
                                <path id="Path_85" data-name="Path 85" d="M17.6,15c3.406.037,6.188,1.759,6.4,5.4a.51.51,0,0,1-.543.6H19.6A9.956,9.956,0,0,0,17.6,15ZM0,20.2C.388,15.427,4.262,13,8.983,13,13.771,13,17.7,15.293,18,20.2a.687.687,0,0,1-.751.8H.728A1.107,1.107,0,0,1,0,20.2Z" fill="url(#tbr_registrant)"/>
                            </svg>
                            <span>PSB</span>
                        </a>
                        <ul class="nav nav-children">
                            <li class="tbr_registrant_academic_year_all">
                                <a href="{{ route('registrant.index') }}">
                                    Data PSB
                                </a>
                            </li>
                            <li class="tbr_registrant_add">
                                <a href="{{ route('registrant.create.data.personal') }}">
                                    Tambah
                                </a>
                            </li>
                        </ul>
                    </li>

                    <li class="nav-parent tbr_student">
                        <a class="nav-link" href="#" anim="ripple">
                            <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" id="Group_5953" data-name="Group 5953" width="24" height="24" viewBox="0 0 24 24">
                                <defs>
                                    <linearGradient id="tbr_student" x1="0.5" x2="0.5" y2="1" gradientUnits="objectBoundingBox">
                                        <stop offset="0" stop-color="#c694f9"/>
                                        <stop offset="1" stop-color="#ab64f4"/>
                                    </linearGradient>
                                </defs>
                                <path id="Path_83" data-name="Path 83" d="M0,0H24V24H0Z" fill="none" fill-rule="evenodd"/>
                                <path id="Path_84" data-name="Path 84" d="M18,14a3,3,0,1,1,3-3A3,3,0,0,1,18,14ZM9,11a4,4,0,1,1,4-4A4,4,0,0,1,9,11Z" opacity="0.3" fill="url(#tbr_student)"/>
                                <path id="Path_85" data-name="Path 85" d="M17.6,15c3.406.037,6.188,1.759,6.4,5.4a.51.51,0,0,1-.543.6H19.6A9.956,9.956,0,0,0,17.6,15ZM0,20.2C.388,15.427,4.262,13,8.983,13,13.771,13,17.7,15.293,18,20.2a.687.687,0,0,1-.751.8H.728A1.107,1.107,0,0,1,0,20.2Z" fill="url(#tbr_student)"/>
                            </svg>
                            <span>Santri</span>
                        </a>
                        <ul class="nav nav-children">
                            <li class="tbr_student_academic_year_all">
                                <a href="{{ route('student.index') }}">
                                    Data Santri
                                </a>
                            </li>
                            <li class="tbr_student_create">
                                <a href="{{ route('student.create.data.personal', ['sidebar' => true]) }}">
                                    Tambah
                                </a>
                            </li>
                        </ul>
                    </li>

                    <li class="tbr_alumni">
                        <a class="nav-link" href="{{ route('alumni.index') }}" anim="ripple">
                            <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" id="Group_5955" data-name="Group 5955" width="24" height="24" viewBox="0 0 24 24">
                                <defs>
                                    <linearGradient id="tbr_alumni" x1="0.5" x2="0.5" y2="1" gradientUnits="objectBoundingBox">
                                        <stop offset="0" stop-color="#6fe3ff"/>
                                        <stop offset="1" stop-color="#2fc7f5"/>
                                    </linearGradient>
                                </defs>
                                <rect id="Rectangle_2523" data-name="Rectangle 2523" width="24" height="24" fill="none"/>
                                <path id="Path_851" data-name="Path 851" d="M6,2H18a3,3,0,0,1,3,3V19a3,3,0,0,1-3,3H6a3,3,0,0,1-3-3V5A3,3,0,0,1,6,2Zm6,9a2,2,0,1,0-2-2A2,2,0,0,0,12,11ZM7,16.5c-.012.163.264.5.4.5h9.177A.417.417,0,0,0,17,16.5c-.163-3.067-2.348-4.5-5.008-4.5A4.648,4.648,0,0,0,7,16.5Z" fill-rule="evenodd" fill="url(#tbr_alumni)"/>
                            </svg>
                            <span>Alumni</span>
                        </a>
                    </li>

                    <li class="nav-parent tbr_academic_year">
                        <a class="nav-link" href="#" anim="ripple">
                            <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" id="Group_5954" data-name="Group 5954" width="24" height="24" viewBox="0 0 24 24">
                                <defs>
                                    <linearGradient id="tbr_academic_year" x1="0.5" x2="0.5" y2="1" gradientUnits="objectBoundingBox">
                                        <stop offset="0" stop-color="#ed8bff"/>
                                        <stop offset="1" stop-color="#de2ff5"/>
                                    </linearGradient>
                                </defs>
                                <rect id="Rectangle_472" data-name="Rectangle 472" width="24" height="24" fill="none"/>
                                <path id="Path_81" data-name="Path 81" d="M11.674,8.331,15,6.1l-.878-.878a1,1,0,0,1,0-1.414l1.414-1.414a1,1,0,0,1,1.414,0L22.607,8.05a1,1,0,0,1,0,1.414l-1.414,1.414a1,1,0,0,1-1.414,0L18.9,10l-2.231,3.326a7.174,7.174,0,0,1,.2,2.883l-.432,3.2a1,1,0,0,1-1.7.573L5.021,10.264a1,1,0,0,1,.573-1.7l3.2-.432A7.175,7.175,0,0,1,11.674,8.331Z" fill-rule="evenodd" fill="url(#tbr_academic_year)"/>
                                <path id="Path_82" data-name="Path 82" d="M5.55,13.95v5.714l1.5,2.286,1.5-2.286V13.95Z" transform="translate(14.757 0.272) rotate(45)" fill-rule="evenodd" opacity="0.3" fill="url(#tbr_academic_year)"/>
                            </svg>
                            <span>Tahun Ajaran</span>
                        </a>
                        <ul class="nav nav-children">
                            <li class="tbr_academic_year_all">
                                <a href="{{ route('academic-year.index') }}">
                                    Semua
                                </a>
                            </li>
                            <li class="tbr_academic_year_create">
                                <a href="{{ route('academic-year.create') }}">
                                    Tambah
                                </a>
                            </li>
                        </ul>
                    </li>

                    <li class="tbr_major">
                        <a class="nav-link" href="{{ route('major.index') }}" anim="ripple">
                            <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" id="Group_5961" data-name="Group 5961" width="24" height="24" viewBox="0 0 24 24">
                                <defs>
                                    <linearGradient id="tbr_major" x1="0.5" x2="0.5" y2="1" gradientUnits="objectBoundingBox">
                                        <stop offset="0" stop-color="#3aeaad"/>
                                        <stop offset="1" stop-color="#2cf"/>
                                    </linearGradient>
                                </defs>
                                <rect id="Rectangle_2303" data-name="Rectangle 2303" width="24" height="24" fill="none"/>
                                <path id="Path_796" data-name="Path 796" d="M5,3H19l4,5H1Z" fill-rule="evenodd" opacity="0.3" fill="url(#tbr_major)"/>
                                <path id="Path_797" data-name="Path 797" d="M23,8,12,20,1,8Z" fill-rule="evenodd" fill="url(#tbr_major)"/>
                            </svg>
                            <span>Jurusan</span>
                        </a>
                    </li>

                    <li class="tbr_level">
                        <a class="nav-link" href="{{ route('level.index') }}" anim="ripple">
                            <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" id="Group_5960" data-name="Group 5960" width="24" height="24" viewBox="0 0 24 24">
                                <defs>
                                    <linearGradient id="tbr_level" x1="0.5" x2="0.5" y2="1" gradientUnits="objectBoundingBox">
                                        <stop offset="0" stop-color="#feb683"/>
                                        <stop offset="1" stop-color="#ff8993"/>
                                    </linearGradient>
                                </defs>
                                <path id="Path_60" data-name="Path 60" d="M0,0H24V24H0Z" fill="none" fill-rule="evenodd"/>
                                <path id="Path_61" data-name="Path 61" d="M12.934,16.072l6.426-5.116.158-.125a1.5,1.5,0,0,0,0-2.35L12.934,3.243a1.5,1.5,0,0,0-1.867,0L4.475,8.485a1.5,1.5,0,0,0,0,2.347l.156.124,6.436,5.117A1.5,1.5,0,0,0,12.934,16.072Z" fill="url(#tbr_level)"/>
                                <path id="Path_62" data-name="Path 62" d="M11.056,18.671l-5.72-4.548a.9.9,0,0,0-1.269.145l-.007.009h0a.909.909,0,0,0,.162,1.275l0,0L11.087,20.8a1.5,1.5,0,0,0,1.822,0l6.858-5.244a.915.915,0,0,0,.171-1.283l0-.005h0a.911.911,0,0,0-1.278-.161l-.009.007L12.924,18.67A1.5,1.5,0,0,1,11.056,18.671Z" fill-rule="evenodd" opacity="0.3" fill="url(#tbr_level)"/>
                            </svg>
                            <span>Jenjang</span>
                        </a>
                    </li>

                    @can('viewAny', auth()->user())
                        <li class="nav-parent tbr_user">
                            <a class="nav-link" href="#" anim="ripple">
                                <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" id="Group_5958" data-name="Group 5958" width="24" height="24" viewBox="0 0 24 24">
                                    <defs>
                                        <linearGradient id="tbr_user" x1="0.5" x2="0.5" y2="1" gradientUnits="objectBoundingBox">
                                            <stop offset="0" stop-color="#6aa5e3"/>
                                            <stop offset="1" stop-color="#6866e9"/>
                                        </linearGradient>
                                    </defs>
                                    <path id="Path_63" data-name="Path 63" d="M0,0H24V24H0Z" fill="none" fill-rule="evenodd"/>
                                    <path id="Path_64" data-name="Path 64" d="M12,11a4,4,0,1,1,4-4A4,4,0,0,1,12,11Z" opacity="0.3" fill="url(#tbr_user)"/>
                                    <path id="Path_65" data-name="Path 65" d="M3,20.2c.388-4.773,4.261-7.2,8.983-7.2C16.771,13,20.7,15.293,21,20.2a.687.687,0,0,1-.751.8H3.727A1.107,1.107,0,0,1,3,20.2Z" fill="url(#tbr_user)"/>
                                </svg>
                                <span>Pengelola</span>
                            </a>
                            <ul class="nav nav-children">
                                <li class="tbr_user_all">
                                    <a href="{{ route('user.index') }}">
                                        Semua
                                    </a>
                                </li>
                                <li class="tbr_user_add">
                                    <a href="{{ route('user.create') }}">
                                        Tambah
                                    </a>
                                </li>
                            </ul>
                        </li>
                    @endcan

                    <li class="nav-parent tbr_setting">
                        <a class="nav-link" href="#" anim="ripple">
                            <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" id="Group_5959" data-name="Group 5959" width="24" height="24" viewBox="0 0 24 24">
                                <defs>
                                    <linearGradient id="tbr_setting" x1="0.5" x2="0.5" y2="1" gradientUnits="objectBoundingBox">
                                        <stop offset="0" stop-color="#c694f9"/>
                                        <stop offset="1" stop-color="#ab64f4"/>
                                    </linearGradient>
                                </defs>
                                <rect id="Rectangle_475" data-name="Rectangle 475" width="24" height="24" fill="none"/>
                                <path id="Path_88" data-name="Path 88" d="M18.622,9.75h.128a2.25,2.25,0,0,1,0,4.5h-.065a.5.5,0,0,0-.358.835l.045.045a2.251,2.251,0,1,1-3.183,3.183l-.039-.039a.5.5,0,0,0-.841.349v.128a2.25,2.25,0,0,1-4.5,0,.524.524,0,0,0-.363-.514.485.485,0,0,0-.532.092l-.045.045A2.251,2.251,0,1,1,5.687,15.19l.039-.039a.5.5,0,0,0-.349-.841H5.25a2.25,2.25,0,0,1,0-4.5.524.524,0,0,0,.514-.363.485.485,0,0,0-.092-.532l-.045-.045A2.251,2.251,0,1,1,8.81,5.687l.039.039a.487.487,0,0,0,.538.1L9.495,5.8a.486.486,0,0,0,.255-.424V5.25a2.25,2.25,0,0,1,4.5,0v.065a.491.491,0,0,0,.3.449.485.485,0,0,0,.532-.092l.045-.045A2.251,2.251,0,1,1,18.313,8.81l-.039.039a.488.488,0,0,0-.1.538l.023.108A.486.486,0,0,0,18.622,9.75Z" opacity="0.3" fill="url(#tbr_setting)"/>
                                <path id="Path_89" data-name="Path 89" d="M12,15a3,3,0,1,0-3-3A3,3,0,0,0,12,15Z" fill-rule="evenodd" fill="url(#tbr_setting)"/>
                            </svg>
                            <span>Pengaturan</span>
                        </a>
                        <ul class="nav nav-children">
                            <li class="tbr_setting_announcement">
                                <a href="{{ route('setting.announcement.index') }}">
                                    Pengumuman PSB
                                </a>
                            </li>
                            <li class="tbr_setting_form_registrant">
                                <a href="{{ route('setting.form.index') }}">
                                    Formulir Data Santri
                                </a>
                            </li>
                            <li class="tbr_setting_profile_school">
                                <a href="{{ route('setting.school.index') }}">
                                    Profil Pondok
                                </a>
                            </li>
                            <li class="tbr_setting_profile">
                                <a href="{{ route('setting.myProfile') }}">
                                    Profil Saya
                                </a>
                            </li>
                            @can('viewAny', auth()->user())
                                <li class="tbr_setting_system">
                                    <a href="{{ route('setting.setting') }}">
                                        Sistem
                                    </a>
                                </li>
                            @endcan
                        </ul>
                    </li>

                    @can('viewAny', auth()->user())
                        <li class="tbr_auth_log">
                            <a class="nav-link" href="{{ route('auth-log.index') }}" anim="ripple">
                                <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" id="Group_6516" data-name="Group 6516" width="24" height="24" viewBox="0 0 24 24">
                                    <defs>
                                        <linearGradient id="tbr_auth_log" x1="0.5" x2="0.5" y2="1" gradientUnits="objectBoundingBox">
                                            <stop offset="0" stop-color="#6fe3ff"/>
                                            <stop offset="1" stop-color="#2fc7f5"/>
                                        </linearGradient>
                                    </defs>
                                    <rect id="Rectangle_2835" data-name="Rectangle 2835" width="24" height="24" fill="none"/>
                                    <path id="Path_985" data-name="Path 985" d="M4,4l7.631-1.431a2,2,0,0,1,.737,0L20,4v9.283A8.511,8.511,0,0,1,16,20.5l-3.47,2.169a1,1,0,0,1-1.06,0L8,20.5a8.511,8.511,0,0,1-4-7.217Z" fill-rule="evenodd" opacity="0.3" fill="url(#tbr_auth_log)"/>
                                    <path id="Path_986" data-name="Path 986" d="M14.5,11a1,1,0,0,1,1,1v3a1,1,0,0,1-1,1h-5a1,1,0,0,1-1-1V12a1,1,0,0,1,1-1v-.5a2.5,2.5,0,0,1,5,0ZM12,9a1.5,1.5,0,0,0-1.5,1.5V11h3v-.5A1.5,1.5,0,0,0,12,9Z" fill-rule="evenodd" fill="url(#tbr_auth_log)"/>
                                </svg>
                                <span>Authentication Log</span>
                            </a>
                        </li>
                    @endcan
                </ul>
            </nav>
        </div>

        <script>
            // Maintain Scroll Position
            if (typeof localStorage !== 'undefined') {
                if (localStorage.getItem('sidebar-left-position') !== null) {
                    var initialPosition = localStorage.getItem('sidebar-left-position'),
                        sidebarLeft = document.querySelector('#sidebar-left .nano-content');

                    sidebarLeft.scrollTop = initialPosition;
                }
            }
        </script>
    </div>
</aside>