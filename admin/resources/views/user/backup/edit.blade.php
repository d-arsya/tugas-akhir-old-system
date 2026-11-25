@extends('layouts.app')
@section('title', 'Profil Saya')
@section('content')
    <header class="page-header">
        <h2>Detail Pengelola</h2>
        <div class="right-wrapper text-right">
            <ol class="breadcrumbs">
                <li>
                    <a href="{{ url('/') }}">
                        <i class="bx bx-home-alt" aria-hidden="true"></i>
                    </a>
                </li>
                <li>
                    <a href="{{ route('user.index') }}">Pengelola</a>
                </li>
                <li>
                    <span>Detail</span>
                </li>
            </ol>
        </div>
    </header>

    {{-- <div class="row justify-content-center">
        <div class="col-xl-9 col-lg-10 col-md-12 col-sm-12 col-12">
            <div class="card tbr_card">
                <div class="card-body p-4 px-lg-5">
                    <form action="{{ route('user.update', $user->id) }}" method="POST" id="main-form">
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
                                    value="{{ $user->name }}"
                                    autocomplete="off"
                                    required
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
                                        {{ $user->gender == "male" ? "checked" : "" }}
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
                                        {{ $user->gender == "female" ? "checked" : "" }}
                                    >
                                    <label class="custom-control-label" for="female">Perempuan</label>
                                </div>
                            </div>
                        </div>

                        <hr class="tbr_divider">

                        <h4 class="tbr_card_title">Data akun admin</h4>
                        <p class="tbr_text-grey">
                            Anda dapat menambahkan data akun aplikasi untuk admin.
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
                                    value="{{ $user->email }}"
                                    autocomplete="off"
                                    required
                                    readonly
                                >
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-lg-4 control-label text-lg-right m-0" for="gender">
                                Status Akun
                                <span class="help-block">required</span>
                            </label>
                            <div class="col-lg-8">
                                <div class="custom-control custom-radio mb-2">
                                    <input
                                        type="radio"
                                        name="blocked"
                                        id="active"
                                        class="custom-control-input"
                                        value="0"
                                        {{ !$user->blocked ? "checked" : "" }}
                                    >
                                    <label class="custom-control-label" for="active">Active</label>
                                </div>
                                <div class="custom-control custom-radio">
                                    <input
                                        type="radio"
                                        name="blocked"
                                        id="deactive"
                                        class="custom-control-input"
                                        value="1"
                                        {{ $user->blocked ? "checked" : "" }}
                                    >
                                    <label class="custom-control-label" for="deactive">Deactive</label>
                                </div>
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
    </div> --}}

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card tbr_custom_card">
                <div class="card-body">
                    <form action="{{ route('user.update', $user->id) }}" method="POST" id="main-form">
                        @csrf
                        @method('PATCH')
                        <div class="form-group row">
                            <label class="col-lg-3 control-label text-lg-right mb-0" for="name">
                                Nama Lengkap
                                <br>
                                <span class="help-block">required</span>
                            </label>
                            <div class="col-lg-8">
                                <input
                                type="text"
                                class="form-control"
                                name="name"
                                value="{{ $user->name }}"
                                autocomplete="off"
                                required>
                            </div>
                        </div>
                        <div class="form-group row align-items-start">
                            <label class="col-lg-3 control-label text-lg-right mb-0">
                                Jenis Kelamin
                                <br>
                                <span class="help-block">required</span>
                            </label>
                            <div class="col-lg-8">
                                <div class="radio-custom radio-primary">
                                    <input type="radio" id="male" name="gender" value="male" {{ $user->gender == "male" ? "checked" : "" }}>
                                    <label for="male">Laki - Laki</label>
                                </div>
                                <div class="radio-custom radio-primary">
                                    <input type="radio" id="female" name="gender" value="female" {{ $user->gender == "female" ? "checked" : "" }}>
                                    <label for="female">Perempuan</label>
                                </div>
                            </div>
                        </div>
                        <hr class="solid">
                        <h3>Data akun admin</h3>
                        <p class="text-muted">Anda dapat menambahkan data akun aplikasi untuk admin</p>
                        <div class="form-group row">
                            <label class="col-lg-3 control-label text-lg-right mb-0" for="email">
                                Alamat Email
                                <br>
                                <span class="help-block">required</span>
                            </label>
                            <div class="col-lg-8">
                                <input
                                type="email"
                                class="form-control"
                                name="email"
                                value="{{ $user->email }}"
                                autocomplete="off"
                                readonly>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-lg-3 control-label text-lg-right mb-0">Password</label>
                            <div class="col-lg-8">
                                <input
                                    type="password"
                                    class="form-control"
                                    name="password"
                                    value=""
                                />
                                <span class="help-block text-muted mb-0">
                                    Ketikkan minimal 8 karakter yang unik dan pastikan anda ingat.
                                    <br>
                                    Biarkan tetap kosong jika tidak ingin mengubah kata sandi.
                                </span>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-lg-3 control-label text-lg-right mb-0">Konfirmasi Password</label>
                            <div class="col-lg-8">
                                <input
                                    type="password"
                                    class="form-control"
                                    name="password_confirmation"
                                    value=""
                                />
                            </div>
                        </div>
                        <div class="form-group row align-items-start">
                            <label class="col-lg-3 control-label text-lg-right mb-0">
                                Status Akun
                                <br>
                                <span class="help-block">required</span>
                            </label>
                            <div class="col-lg-8">
                                <div class="radio-custom radio-primary">
                                    <input type="radio" id="active" name="blocked" value="0" {{ !$user->blocked ? "checked" : "" }}>
                                    <label for="active">Active</label>
                                </div>
                                <div class="radio-custom radio-primary">
                                    <input type="radio" id="deactive" name="blocked" value="1" {{ $user->blocked ? "checked" : "" }}>
                                    <label for="deactive">Deactive</label>
                                </div>
                            </div>
                        </div>
                        <div class="form-group mt-4 float-right">
                            <a href="" type="button" class="btn btn-default mr-2">Kembali</a>
                            <button type="submit" class="btn btn-primary">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('blockfoot')
    <script src="{{ asset('assets/js/default-ajax.js') }}"></script>
    <script>
        $('.tbr_user').addClass('nav-expanded nav-active');
    </script>
@endsection