<header class="header">
    <div class="logo-container">
        <a href="{{ url('/') }}" class="logo">
            @if ($setting_school->logo)
                <img src="{{ Storage::url($setting_school->logo) }}" alt="{{ $setting_school->name }}">
            @else
                <h2>{{ config('app.name') }}</h1>
            @endif
        </a>
        <div class="d-md-none toggle-sidebar-left" data-toggle-class="sidebar-left-opened" data-target="html" data-fire-event="sidebar-left-opened">
            <i class="fas fa-bars" aria-label="Toggle sidebar"></i>
        </div>
    </div>

    <div class="header-right">
        <div id="userbox" class="userbox">
            <a href="#" data-toggle="dropdown">
                <div class="profile-info">
                    <span class="name">{{ \Illuminate\Support\Str::words(Auth::user()->name, 2, '') }}</span>
                    <span class="role">{{ Auth::user()->role }}</span>
                </div>
                <span class="tbr_arrow">
                    <i class="icon icon-arrow-down"></i>
                </span>
            </a>

            <div class="dropdown-menu dropdown-menu-right">
                <ul class="list-unstyled mb-0">
                    <li>
                        <a role="menuitem" tabindex="-1" href="{{ route('setting.setting') }}">
                            <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" id="Group_5959" data-name="Group 5959" width="24" height="24" viewBox="0 0 24 24">
                                <defs>
                                    <linearGradient id="tbr_d_setting" x1="0.5" x2="0.5" y2="1" gradientUnits="objectBoundingBox">
                                        <stop offset="0" stop-color="#c694f9"/>
                                        <stop offset="1" stop-color="#ab64f4"/>
                                    </linearGradient>
                                </defs>
                                <rect id="Rectangle_475" data-name="Rectangle 475" width="24" height="24" fill="none"/>
                                <path id="Path_88" data-name="Path 88" d="M18.622,9.75h.128a2.25,2.25,0,0,1,0,4.5h-.065a.5.5,0,0,0-.358.835l.045.045a2.251,2.251,0,1,1-3.183,3.183l-.039-.039a.5.5,0,0,0-.841.349v.128a2.25,2.25,0,0,1-4.5,0,.524.524,0,0,0-.363-.514.485.485,0,0,0-.532.092l-.045.045A2.251,2.251,0,1,1,5.687,15.19l.039-.039a.5.5,0,0,0-.349-.841H5.25a2.25,2.25,0,0,1,0-4.5.524.524,0,0,0,.514-.363.485.485,0,0,0-.092-.532l-.045-.045A2.251,2.251,0,1,1,8.81,5.687l.039.039a.487.487,0,0,0,.538.1L9.495,5.8a.486.486,0,0,0,.255-.424V5.25a2.25,2.25,0,0,1,4.5,0v.065a.491.491,0,0,0,.3.449.485.485,0,0,0,.532-.092l.045-.045A2.251,2.251,0,1,1,18.313,8.81l-.039.039a.488.488,0,0,0-.1.538l.023.108A.486.486,0,0,0,18.622,9.75Z" opacity="0.3" fill="url(#tbr_d_setting)"/>
                                <path id="Path_89" data-name="Path 89" d="M12,15a3,3,0,1,0-3-3A3,3,0,0,0,12,15Z" fill-rule="evenodd" fill="url(#tbr_d_setting)"/>
                            </svg>
                            {{ __('Pengaturan') }}
                        </a>
                    </li>
                    <li>
                        <a role="menuitem" tabindex="-1" href="{{ route('setting.myProfile') }}">
                            <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" id="Group_5958" data-name="Group 5958" width="24" height="24" viewBox="0 0 24 24">
                                <defs>
                                    <linearGradient id="tbr_d_user" x1="0.5" x2="0.5" y2="1" gradientUnits="objectBoundingBox">
                                        <stop offset="0" stop-color="#6aa5e3"/>
                                        <stop offset="1" stop-color="#6866e9"/>
                                    </linearGradient>
                                </defs>
                                <path id="Path_63" data-name="Path 63" d="M0,0H24V24H0Z" fill="none" fill-rule="evenodd"/>
                                <path id="Path_64" data-name="Path 64" d="M12,11a4,4,0,1,1,4-4A4,4,0,0,1,12,11Z" opacity="0.3" fill="url(#tbr_d_user)"/>
                                <path id="Path_65" data-name="Path 65" d="M3,20.2c.388-4.773,4.261-7.2,8.983-7.2C16.771,13,20.7,15.293,21,20.2a.687.687,0,0,1-.751.8H3.727A1.107,1.107,0,0,1,3,20.2Z" fill="url(#tbr_d_user)"/>
                            </svg>
                            {{ __('Profil Saya') }}
                        </a>
                    </li>
                    <li>
                        <a role="menuitem"
                            tabindex="-1"
                            href="{{ route('logout') }}"
                            onclick="event.preventDefault();document.getElementById('logout-form').submit();">
                            <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" id="Group_6516" data-name="Group 6516" width="24" height="24" viewBox="0 0 24 24">
                                <defs>
                                    <linearGradient id="tbr_d_logout" x1="0.5" x2="0.5" y2="1" gradientUnits="objectBoundingBox">
                                        <stop offset="0" stop-color="#FEB683"/>
                                        <stop offset="1" stop-color="#FF8993"/>
                                    </linearGradient>
                                </defs>
                                <rect id="Rectangle_2835" data-name="Rectangle 2835" width="24" height="24" fill="none"/>
                                <path id="Path_985" data-name="Path 985" d="M14.007-7.006a1,1,0,0,0-1,1,1,1,0,0,0,1,1h1a4,4,0,0,0,4-4v-6a4,4,0,0,0-4-4h-12a4,4,0,0,0-4,4v6a4,4,0,0,0,4,4h1a1,1,0,0,0,1-1,1,1,0,0,0-1-1h-1a2,2,0,0,1-2-2v-6a2,2,0,0,1,2-2h12a2,2,0,0,1,2,2v6a2,2,0,0,1-2,2Z" transform="translate(21.007 21.007) rotate(-90)" opacity="0.3" fill="url(#tbr_d_logout)"/>
                                <rect id="Rectangle_2836" data-name="Rectangle 2836" width="2" height="12" rx="1" transform="translate(20 11) rotate(90)" opacity="0.3" fill="url(#tbr_d_logout)"/>
                                <path id="Path_986" data-name="Path 986" d="M21.793,9.793a1,1,0,0,1,1.414,1.414l-3,3a1,1,0,0,1-1.414,0l-3-3a1,1,0,0,1,1.414-1.414L19.5,12.086Z" transform="translate(7.5 31.5) rotate(-90)" fill="url(#tbr_d_logout)"/>
                            </svg>
                            {{ __('Keluar') }}
                        </a>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">@csrf</form>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</header>