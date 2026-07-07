@extends('layouts.app')
@section('title')
Profil Saya
@endsection
@section('blockhead')
    <link rel="stylesheet" href="{{ asset('vendor/datatables/media/css/dataTables.bootstrap4.css') }}">
@endsection
@section('workspace', 'tbr_workspace_bg')
@section('page-title')
    <div class="tbr_page_title">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center">
                <h2 class="tbr_title">Pengaturan</h2>
                <ul class="tbr_breadcrumbs">
                    <li>
                        <a href="{{ route('profile') }}">
                            <div class="d-flex align-items-center">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="17.328" viewBox="0 0 18 17.328">
                                    <path id="Path_113" data-name="Path 113" d="M3.957,8.415l7.521-4.6a1,1,0,0,1,1.043,0l7.521,4.6A2,2,0,0,1,21,10.122V19a2,2,0,0,1-2,2H5a2,2,0,0,1-2-2V10.122A2,2,0,0,1,3.957,8.415ZM10,13a1,1,0,0,0-1,1v3a1,1,0,0,0,1,1h4a1,1,0,0,0,1-1V14a1,1,0,0,0-1-1Z" transform="translate(-3 -3.672)" fill="#e4007e" fill-rule="evenodd"/>
                                </svg>
                            </div>
                        </a>
                    </li>
                    <li>
                        <span class="ml-2">Profil Saya</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
@endsection
@section('content')
    <div class="container">
        <div class="row">
            <div class="col-lg-3">
                @include('layouts.sidebar-left')
            </div>
            <div class="col-lg-9">
                @if (auth()->user()->email != null)
                    <div class="card tbr_card_dashboard mt-0 mt-lg-5 mb-4">
                @else
                    @include('layouts.alert')
                    <div class="card tbr_card_dashboard mt-0 mb-4">
                @endif
                    <div class="card-body p-4">
                        <div class="tbr_card_intro">
                            <h5 class="tbr_weight-bold">Akun aplikasi</h5>
                            <p class="tbr_text-grey m-0">Kamu dapat mengganti password akun setiap saat.</p>
                        </div>
                        <form action="{{ route('setting.update') }}" method="POST" class="secondary_form py-3">
                            @csrf
                            @method('PATCH')
                            <div class="form-group row align-items-start mb-3">
                                <label class="col-lg-4 col-form-label text-lg-right mt-1">Email</label>
                                <div class="col-11 col-lg-6">
                                    <input
                                        type="email"
                                        class="form-control"
                                        name="email"
                                        value="{{ auth()->user()->email }}"
                                        required
                                    />
                                    @if (auth()->user()->hasVerifiedEmail() === false && auth()->user()->email != null)
                                        <span class="form-text tbr_text-grey mb-0">Kami sudah mengirimkan link verifikasi ke alamat diatas. <a href="{{ route('setting.resend') }}">Kirim Ulang</a></span>
                                    @endif
                                </div>
                                <div class="col-1 p-0 mt-2">
                                    @if (auth()->user()->hasVerifiedEmail())
                                    <svg
                                        data-toggle="tooltip"
                                        data-placement="top"
                                        title="Terverifikasi"
                                        data-html="true"
                                        id="Layer_2" data-name="Layer 2" xmlns="http://www.w3.org/2000/svg" class="alert_svg" width="24" height="24" viewBox="0 0 24 24">
                                        <g id="checkmark">
                                          <rect id="Rectangle_1103" data-name="Rectangle 1103" width="24" height="24" fill="#36B45E" opacity="0"/>
                                          <path id="Path_297" data-name="Path 297" d="M9.86,18a1,1,0,0,1-.73-.32L4.27,12.51a1,1,0,1,1,1.46-1.37l4.12,4.39,8.41-9.2a1,1,0,1,1,1.48,1.34l-9.14,10a1,1,0,0,1-.73.33Z" fill="#36B45E"/>
                                        </g>
                                    </svg>
                                    @elseif (auth()->user()->hasVerifiedEmail() === false && auth()->user()->email != null)
                                    <svg xmlns="http://www.w3.org/2000/svg" class="alert_svg" width="32" height="32" viewBox="0 0 32 32">
                                        <g id="Group_4986" data-name="Group 4986" transform="translate(-3 -3)">
                                          <circle id="Ellipse_171" data-name="Ellipse 171" cx="16" cy="16" r="16" transform="translate(3 3)" fill="#FFA801" opacity="0.3"/>
                                          <g id="Group_4985" data-name="Group 4985">
                                            <rect id="Rectangle_1468" data-name="Rectangle 1468" width="3" height="13" rx="1" transform="translate(18 11)" fill="#FFA801"/>
                                            <rect id="Rectangle_1469" data-name="Rectangle 1469" width="3" height="3" rx="1" transform="translate(18 26)" fill="#FFA801"/>
                                          </g>
                                        </g>
                                    </svg>
                                    @else
                                    <svg xmlns="http://www.w3.org/2000/svg" class="alert_svg" width="32" height="32" viewBox="0 0 32 32">
                                        <g id="Group_4986" data-name="Group 4986" transform="translate(-3 -3)">
                                          <circle id="Ellipse_171" data-name="Ellipse 171" cx="16" cy="16" r="16" transform="translate(3 3)" fill="#F8374B" opacity="0.3"/>
                                          <g id="Group_4985" data-name="Group 4985">
                                            <rect id="Rectangle_1468" data-name="Rectangle 1468" width="3" height="13" rx="1" transform="translate(18 11)" fill="#F8374B"/>
                                            <rect id="Rectangle_1469" data-name="Rectangle 1469" width="3" height="3" rx="1" transform="translate(18 26)" fill="#F8374B"/>
                                          </g>
                                        </g>
                                    </svg>
                                    @endif
                                </div>
                            </div>

                            <div class="form-group row align-items-start mb-3">
                                <label class="col-lg-4 col-form-label text-lg-right mt-1">Password</label>
                                <div class="col-lg-6">
                                    <input
                                        id="password"
                                        type="password"
                                        class="form-control"
                                        name="password"
                                        value=""
                                    />
                                    <span class="form-text tbr_text-grey mb-0">Kosongkan jika tidak ingin mengganti password.</span>
                                </div>
                            </div>

                            <div class="form-group row align-items-start mb-4">
                                <label class="col-lg-4 col-form-label text-lg-right mt-1">Konfirmasi Password</label>
                                <div class="col-lg-6">
                                    <input
                                        type="password"
                                        class="form-control"
                                        name="password_confirmation"
                                        value=""
                                    />
                                    <span class="form-text tbr_text-grey mb-0">Kosongkan jika tidak ingin mengganti password.</span>
                                </div>
                            </div>

                            <div class="form-group row mb-0">
                                <div class="col-lg-8 offset-lg-4">
                                    <button type="submit" class="btn tbr_btn tbr_btn-primary submit-button" data-loading-text="Loading...">
                                        <span class="tbr_btn_text">Update</span>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="card tbr_card_dashboard" style="border-radius: 1.3rem;">
                    <div class="card-body p-4">
                        <div class="tbr_card_intro">
                            <h5 class="tbr_weight-bold">Keamanan</h5>
                            <p class="tbr_text-grey m-0">Amankan akun kamu dengan fitur ini. Atau jika fitur ini menggangu, kamu dapat mematikannya.</p>
                        </div>
                        <form action="{{ route('setting.updateTwoFactor') }}" method="POST" class="tertiary_form py-3">
                            @csrf
                            @method('PATCH')
                            <div class="form-group row align-items-center mb-4">
                                <label class="col-lg-4 col-form-label text-lg-right">Two Factor Authentication</label>
                                <div class="col-lg-6">
                                    <div class="custom-control custom-radio custom-control-inline">
                                        <input type="radio" id="enabled_2fa1" name="enabled_2fa" class="custom-control-input" value="1" {{ auth()->user()->enabled_2fa === 1 ? "checked" : "" }}>
                                        <label class="custom-control-label" for="enabled_2fa1">Aktif</label>
                                    </div>
                                    <div class="custom-control custom-radio custom-control-inline">
                                        <input type="radio" id="enabled_2fa2" name="enabled_2fa" class="custom-control-input" value="0" {{ auth()->user()->enabled_2fa === 0 ? "checked" : "" }}>
                                        <label class="custom-control-label" for="enabled_2fa2">Nonaktif</label>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group row mb-0">
                                <div class="col-lg-8 offset-lg-4">
                                    <button type="submit" class="btn tbr_btn tbr_btn-primary submit-button" data-loading-text="Loading...">
                                        <span class="tbr_btn_text">Update</span>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('blockfoot')
    <script src="{{ asset('assets/js/setting-ajax.js') }}"></script>
    <script>
        function add() {
            $('.tbr_card_dashboard').addClass('mt-lg-5');
        }
    </script>
    <script>
        $('.tbr_setting').addClass('active');

        initAjax('main_form');
        initAjax('secondary_form');
        initAjax('tertiary_form');
        $("select").select2();
    </script>
@endsection