<header class="tbr_header">
    <div class="tbr_bg-white">
        <div class="container">
            <div class="row">
                <div class="col">
                    <div class="tbr_header_wrap">
                        <div class="tbr_flex-item-1">
                            <a href="{{ url('/') }}">
                                <div class="tbr_brand">
                                    @if ($setting_school->logo)
                                        <img src="{{ config('app.admin_url') . Storage::url($setting_school->logo) }}" alt="{{ $setting_school->name }}">
                                    @else 
                                        {{ config('app.name') }}
                                    @endif
                                </div>
                            </a>
                        </div>
                        <div class="tbr_flex-item-2">
                            <div class="tbr_date">
                                <span class="day">{{ formatDate(now(), 'l') }},</span>&nbsp;
                                <span class="date">{{ formatDate(now(), 'd') }}</span>&nbsp;
                                <span class="month">{{ formatDate(now(), 'F') }}</span>&nbsp;
                                <span class="year">{{ formatDate(now(), 'Y') }}</span>
                            </div>
                        </div>
                        <div class="tbr_flex-item-3">
                            @guest
                                @if (Route::has('login'))
                                    <div class="tbr_actions">
                                        <a href="{{ route('login.form') }}" anim="ripple" class="btn tbr_btn tbr_btn-primary tbr_icon-left">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="19" height="20" viewBox="0 0 19 20">
                                                <g id="Group_5660" data-name="Group 5660" transform="translate(19351 14022)">
                                                    <rect id="Rectangle_671" data-name="Rectangle 671" width="2" height="12" rx="1" transform="translate(-19339 -14013) rotate(90)" fill="#fff" opacity="0.3"/>
                                                    <path id="Path_111" data-name="Path 111" d="M20,7.006a1,1,0,1,1,0-2h1a4,4,0,0,1,4,4v6a4,4,0,0,1-4,4H9a4,4,0,0,1-4-4V9A4,4,0,0,1,9,5h1a1,1,0,1,1,0,2H9A2,2,0,0,0,7,9v6a2,2,0,0,0,2,2H21a2,2,0,0,0,2-2v-6a2,2,0,0,0-2-2Z" transform="translate(-19351 -13997) rotate(-90)" fill="#fff" opacity="0.3"/>
                                                    <path id="Path_112" data-name="Path 112" d="M16.793,9.793a1,1,0,0,1,1.414,1.414l-3,3a1,1,0,0,1-1.414,0l-3-3a1,1,0,0,1,1.414-1.414L14.5,12.086Z" transform="translate(-19351.5 -13997.5) rotate(-90)" fill="#fff"/>
                                                </g>
                                            </svg>
                                            Login
                                        </a>
                                    </div>
                                @endif
                            @else
                                <div class="dropdown tbr_dropdown_inline tbr_dropdown_inline-primary tbr_userbox">
                                    <a
                                        href="#"
                                        class="btn dropdown-toggle"
                                        role="button"
                                        id="primaryDropdown"
                                        data-toggle="dropdown"
                                        aria-haspopup="true"
                                        aria-expanded="false"
                                    >
                                        <div class="tbr_profile_info">
                                            <span class="tbr_name">{{ Str::limit(Auth::user()->fullname, 20, ' ...') }}</span>
                                            <span class="tbr_role">Pendaftar</span>
                                        </div>
                                        <i class="icon icon-arrow-down custom-arrow-down"></i>
                                    </a>
                                    <div class="dropdown-menu dropdown-menu-right" aria-labelledby="primaryDropdown">
                                        <a class="dropdown-item" href="{{ route('dashboard') }}">Dashboard</a>
                                        <a class="dropdown-item" href="{{ route('setting.index') }}">Pengaturan</a>
                                        <a
                                            class="dropdown-item"
                                            href="#"
                                            onclick="event.preventDefault();document.getElementById('logout-form').submit();"
                                        >
                                            Keluar dari aplikasi
                                            <form
                                                id="logout-form"
                                                action="{{ route('logout') }}"
                                                method="POST"
                                                class="d-none"
                                            >
                                                @csrf
                                            </form>
                                        </a>
                                    </div>
                                </div>
                            @endguest
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @yield('page-title')
</header>