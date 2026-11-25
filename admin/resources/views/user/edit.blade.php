@extends('layouts.app')
@section('title', 'Detail Pengelola')
@section('content')
    @include('user.partials.edit-page-header')

    <div class="row justify-content-center">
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
                                    spellcheck="false"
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
                            <label class="col-lg-4 control-label text-lg-right m-0" for="role">
                                Role
                                <span class="help-block">required</span>
                            </label>
                            <div class="col-lg-8">
                                <select
                                    name="role"
                                    id="role"
                                    class="form-control @error('role') is-invalid @enderror"
                                    data-plugin-selectTwo
                                >
                                    <option
                                        value=""
                                        title="Select"
                                        selected
                                    >Select</option>
                                        <option value="Admin" {{ $user->role == 'Admin' ? 'selected' : '' }}>Admin</option>
                                        <option value="Bendahara" {{ $user->role == 'Bendahara' ? 'selected' : '' }}>Bendahara</option>
                                        <option value="Kasir E-Wallet" {{ $user->role == 'Kasir E-Wallet' ? 'selected' : '' }}>Kasir E-Wallet</option>
                                </select>
                            </div>
                        </div>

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
                                    spellcheck="false"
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
                                        name="is_blocked"
                                        id="active"
                                        class="custom-control-input"
                                        value="0"
                                        {{ !$user->is_blocked ? "checked" : "" }}
                                    >
                                    <label class="custom-control-label" for="active">Active</label>
                                </div>
                                <div class="custom-control custom-radio">
                                    <input
                                        type="radio"
                                        name="is_blocked"
                                        id="deactive"
                                        class="custom-control-input"
                                        value="1"
                                        {{ $user->is_blocked ? "checked" : "" }}
                                    >
                                    <label class="custom-control-label" for="deactive">Deactive</label>
                                </div>
                            </div>
                        </div>

                        <div class="text-right">
                            <a href="{{ route('user.index') }}" anim="ripple" class="btn tbr_btn tbr_btn-light d-inline-flex mr-2">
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
    <script>
        $('.tbr_other, .tbr_other__user').addClass('nav-expanded');
        $('.tbr_other__user_all').addClass('nav-active');
    </script>
@endsection
