@extends('layouts.app')
@push('style')
    <style>
        html .strength {
            height: 20px;
            width: 100%;
            background: #ccc;
            margin-top: 10px;
            margin-bottom: 10px;
            border-radius: 4px;
            overflow: hidden;
            transition: height 0.3s;
        }

        html .strength span {
            width: 0px;
            height: 20px;
            display: block;
            transition: width 0.3s;
            text-align: center;
            color: white;
        }
    </style>
@endpush
@section('title', 'Profil Saya')
@section('content')
    <header class="page-header">
        <h2>Profil Saya</h2>
        <div class="right-wrapper text-right">
            <ol class="breadcrumbs">
                <li>
                    <a href="{{ url('/') }}">
                        <i class="bx bx-home-alt" aria-hidden="true"></i>
                    </a>
                </li>
                <li>
                    <a href="{{ route('setting.myProfile') }}">Lainnya</a>
                </li>
                <li>
                    <a href="{{ route('setting.myProfile') }}">Pengaturan</a>
                </li>
                <li>
                    <span>Profil Saya</span>
                </li>
            </ol>
        </div>
    </header>

    <div class="row justify-content-center">
        <div class="col-xl-9 col-lg-10 col-md-12 col-sm-12 col-12">
            <div class="card tbr_card">
                <div class="card-body p-4 px-lg-5">
                    <form action="{{ route('setting.updateMyProfile') }}" method="POST" id="main-form">
                        @csrf
                        @method('PATCH')

                        <div class="form-group row">
                            <label class="col-lg-4 control-label text-lg-right m-0" for="name">
                                Nama Lengkap
                                <span class="help-block">required</span>
                            </label>
                            <div class="col-lg-8">
                                <input
                                    type="text"
                                    name="name"
                                    id="name"
                                    class="form-control"
                                    value="{{ auth()->user()->name }}"
                                    autocomplete="off"
                                >
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-lg-4 control-label text-lg-right m-0" for="gender">
                                Jenis Kelamin
                                <span class="help-block">required</span>
                            </label>
                            <div class="col-lg-8">
                                <div class="custom-control custom-radio mb-2">
                                    <input
                                        type="radio"
                                        name="gender"
                                        id="male"
                                        class="custom-control-input"
                                        value="male"
                                        {{ auth()->user()->gender == "male" ? "checked" : "" }}
                                    >
                                    <label class="custom-control-label" for="male">Laki - Laki</label>
                                </div>
                                <div class="custom-control custom-radio">
                                    <input
                                        type="radio"
                                        name="gender"
                                        id="female"
                                        class="custom-control-input"
                                        value="female"
                                        {{ auth()->user()->gender == "female" ? "checked" : "" }}
                                    >
                                    <label class="custom-control-label" for="female">Perempuan</label>
                                </div>
                            </div>
                        </div>

                        <hr class="tbr_divider">

                        <h4 class="tbr_card_title">Data akun Anda</h4>
                        <p class="tbr_text-grey">
                            Anda dapat mengubah data akun aplikasi milik Anda.
                        </p>

                        <div class="form-group row">
                            <label class="col-lg-4 control-label text-lg-right m-0" for="email">
                                Alamat Email
                                <span class="help-block">required</span>
                            </label>
                            <div class="col-lg-8">
                                <input
                                    type="email"
                                    name="email"
                                    id="email"
                                    class="form-control"
                                    value="{{ auth()->user()->email }}"
                                    autocomplete="off"
                                    required
                                    readonly
                                >
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-lg-4 control-label text-lg-right m-0" for="password">
                                Kata Sandi
                                <span class="help-block">required</span>
                            </label>
                            <div class="col-lg-8">
                                <input
                                    type="password"
                                    name="password"
                                    id="password"
                                    class="form-control"
                                    value=""
                                    autocomplete="off"
                                >
                                <div id="password-strength" class="strength d-none"><span></span></div>
                                <div class="help-block tbr_text-grey">
                                    Ketikkan minimal 8 karakter yang unik dan pastikan anda ingat.
                                    Biarkan tetap kosong jika tidak ingin mengubah kata sandi.
                                </div>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-lg-4 control-label text-lg-right m-0" for="password_confirmation">
                                Tulis ulang kata sandi
                                <span class="help-block">required</span>
                            </label>
                            <div class="col-lg-8">
                                <input
                                    type="password"
                                    name="password_confirmation"
                                    id="password_confirmation"
                                    class="form-control"
                                    value=""
                                    autocomplete="off"
                                >
                                <div class="help-block tbr_text-grey">
                                    Biarkan tetap kosong jika tidak ingin mengubah kata sandi.
                                </div>
                                <div id="week-password-checkbox"></div>
                            </div>
                        </div>

                        <div class="text-right">
                            <a href="" anim="ripple" class="btn tbr_btn tbr_btn-light d-inline-flex mr-2">
                                Kembali
                            </a>
                            <button type="submit" anim="ripple" class="btn tbr_btn tbr_btn-primary d-inline-flex">
                                <span class="tbr_btn_text">Simpan</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('blockfoot')
    <script src="{{ asset('assets/js/default-ajax.js') }}"></script>
    <script src="{{ asset('assets/js/password-meter.js') }}"></script>
    <script>
        $('.tbr_other, .tbr_other__setting').addClass('nav-expanded');
        $('.tbr_other__setting_profile').addClass('nav-active');
    </script>
@endsection