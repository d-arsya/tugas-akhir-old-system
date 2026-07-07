@extends('layouts.app')
@section('title', 'Sistem')
@section('content')
    <header class="page-header">
        <h2>Sistem</h2>
        <div class="right-wrapper text-right">
            <ol class="breadcrumbs">
                <li>
                    <a href="{{ url('/') }}">
                        <i class="bx bx-home-alt" aria-hidden="true"></i>
                    </a>
                </li>
                <li>
                    <a href="{{ route('setting.setting') }}">Lainnya</a>
                </li>
                <li>
                    <a href="{{ route('setting.setting') }}">Pengaturan</a>
                </li>
                <li>
                    <span>Sistem</span>
                </li>
            </ol>
        </div>
    </header>

    <div class="row justify-content-center">
        <div class="col-xl-9 col-lg-10 col-md-12 col-sm-12 col-12">
            <ul class="nav nav-tabs tbr_tabs" id="myTab" role="tablist">
                <li class="nav-item" role="presentation">
                    <a class="nav-link active" id="database-backup-tab" data-toggle="tab" href="#database-backup" role="tab" aria-controls="database-backup" aria-selected="true">
                        <div class="d-flex align-items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" id="Layer_2" data-name="Layer 2" width="24" height="24" viewBox="0 0 24 24">
                                <g id="hard-drive">
                                    <rect id="Rectangle_2837" data-name="Rectangle 2837" width="24" height="24" fill="#abb4be" opacity="0"/>
                                    <path id="Path_987" data-name="Path 987" d="M20.79,11.34,17.45,4.66A3,3,0,0,0,14.76,3H9.24A3,3,0,0,0,6.55,4.66L3.21,11.34a2,2,0,0,0-.21.9V18a3,3,0,0,0,3,3H18a3,3,0,0,0,3-3V12.24A2,2,0,0,0,20.79,11.34ZM8.34,5.55A1,1,0,0,1,9.24,5h5.52a1,1,0,0,1,.9.55L18.38,11H5.62ZM18,19H6a1,1,0,0,1-1-1V13H19v5A1,1,0,0,1,18,19Z" fill="#abb4be"/>
                                    <path id="Path_988" data-name="Path 988" d="M16,15H12a1,1,0,0,0,0,2h4a1,1,0,0,0,0-2Z" fill="#abb4be"/>
                                    <circle id="Ellipse_375" data-name="Ellipse 375" cx="1" cy="1" r="1" transform="translate(7 15)" fill="#abb4be"/>
                                </g>
                            </svg>
                            <span class="mx-2 tbr_weight-medium">Backup Database</span>
                        </div>
                    </a>
                </li>
                <li class="nav-item" role="presentation">
                    <a class="nav-link" id="email-tab" data-toggle="tab" href="#email" role="tab" aria-controls="email" aria-selected="false">
                        <div class="d-flex align-items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" id="Layer_2" data-name="Layer 2" width="24" height="24" viewBox="0 0 24 24">
                                <g id="paper-plane">
                                    <rect id="Rectangle_2840" data-name="Rectangle 2840" width="24" height="24" fill="#abb4be" opacity="0"/>
                                    <path id="Path_991" data-name="Path 991" d="M21,4a1.31,1.31,0,0,0-.06-.27V3.64a.884.884,0,0,0-.49-.49h-.09A.86.86,0,0,0,20.05,3H20a1,1,0,0,0-.3,0L1.7,9a1,1,0,0,0,0,1.9l8.53,2.84,2.84,8.53a1,1,0,0,0,1.9,0l6-18A1,1,0,0,0,21,4ZM16.3,6.29l-5.57,5.57L5.16,10ZM14,18.84l-1.86-5.57L17.71,7.7Z" fill="#abb4be"/>
                                </g>
                            </svg>
                            <span class="mx-2 tbr_weight-medium">Email</span>
                        </div>
                    </a>
                </li>
                <li class="nav-item" role="presentation">
                    <a class="nav-link" id="security-tab" data-toggle="tab" href="#security" role="tab" aria-controls="security" aria-selected="false">
                        <div class="d-flex align-items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" id="Layer_2" data-name="Layer 2" width="24" height="24" viewBox="0 0 24 24">
                                <g id="shield">
                                    <rect id="Rectangle_2839" data-name="Rectangle 2839" width="24" height="24" fill="#abb4be" opacity="0"/>
                                    <path id="Path_990" data-name="Path 990" d="M12,21.85a2,2,0,0,1-1-.25l-.3-.17A15.17,15.17,0,0,1,3,8.23V8.09A2,2,0,0,1,4,6.34L11,2.4a2,2,0,0,1,2,0l7,3.94a2,2,0,0,1,1,1.75v.14a15.17,15.17,0,0,1-7.72,13.2l-.3.17A2,2,0,0,1,12,21.85Zm0-17.7L5,8.09v.14a13.15,13.15,0,0,0,6.7,11.45l.3.17.3-.17A13.15,13.15,0,0,0,19,8.23V8.09Z" fill="#abb4be"/>
                                </g>
                            </svg>
                            <span class="mx-2 tbr_weight-medium">Keamanan</span>
                        </div>
                    </a>
                </li>
            </ul>
            <div class="tab-content tbr_tab_content" id="myTabContent">
                <div class="tab-pane fade show active" id="database-backup" role="tabpanel" aria-labelledby="database-backup-tab">
                    @include('setting.partials.backup-db')
                </div>
                <div class="tab-pane fade" id="email" role="tabpanel" aria-labelledby="email-tab">
                    @include('setting.partials.email')
                </div>
                <div class="tab-pane fade" id="security" role="tabpanel" aria-labelledby="security-tab">
                    @include('setting.partials.security')
                </div>
            </div>
        </div>
    </div>
@endsection
@section('blockfoot')
    <script src="{{ asset('assets/js/setting/setting-ajax.js') }}"></script>
    <script src="{{ asset('assets/js/input-number-strict.js') }}"></script>
    <script>
        initAjax('main_form');
        initAjax('secondary_form');
        initAjax('tertiary_form');
    </script>
    <script>
        $('.tbr_other, .tbr_other__setting').addClass('nav-expanded');
        $('.tbr_other__setting_system').addClass('nav-active');
    </script>
@endsection