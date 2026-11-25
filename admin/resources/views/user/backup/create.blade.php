@extends('layouts.app')
@section('title')
    Tambah Pengelola
@endsection
@section('content')
    <header class="page-header">
        <h2>Tambah Pengelola</h2>
        <div class="right-wrapper text-right">
            <ol class="breadcrumbs">
                <li>
                    <a href="{{ url('/') }}">
                        <i class="bx bx-home-alt" aria-hidden="true"></i>
                    </a>
                </li>
                <li>
                    <a href="{{ route('user.index') }}">
                        Pengelola
                    </a>
                </li>
                <li>
                    <span>{{ __('Tambah') }}</span>
                </li>
            </ol>
        </div>
    </header>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card tbr_custom_card">
                <div class="card-body">
                    <form action="{{ route('user.store') }}" method="POST" id="main-form" data-redirect="{{ route('user.index') }}">
                        @csrf
                        @method('POST')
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
                                    <input type="radio" id="male" name="gender" value="male" checked>
                                    <label for="male">Laki - Laki</label>
                                </div>
                                <div class="radio-custom radio-primary">
                                    <input type="radio" id="female" name="gender" value="female">
                                    <label for="female">Perempuan</label>
                                </div>
                            </div>
                        </div>
                        <hr class="solid">
                        <h3>Data akun admin</h3>
                        <p class="text-muted">Anda dapat menambahkan data akun aplikasi untuk admin</p>
                        <div class="form-group row">
                            <label class="col-lg-3 control-label text-lg-right mb-0" for="name">
                                Alamat Email
                                <br>
                                <span class="help-block">required</span>
                            </label>
                            <div class="col-lg-8">
                                <input 
                                type="email" 
                                class="form-control" 
                                name="email" 
                                autocomplete="off"
                                required>
                            </div>
                        </div>
                        {{-- <div class="form-group row">
                            <label class="col-lg-3 control-label text-lg-right mb-0">Password</label>
                            <div class="col-lg-8">
                                <input
                                    type="password"
                                    class="form-control"
                                    name="password"
                                    value=""
                                    required
                                />
                                <span class="help-block text-muted mb-0">Ketikkan minimal 8 karakter yang unik dan pastikan anda ingat.</span>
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
                                    required
                                />
                            </div>
                        </div> --}}
                        <div class="form-group row align-items-start">
                            <label class="col-lg-3 control-label text-lg-right mb-0">
                                Status Akun
                                <br>
                                <span class="help-block">required</span>
                            </label>
                            <div class="col-lg-8">
                                <div class="radio-custom radio-primary">
                                    <input type="radio" id="active" name="blocked" value="0" checked>
                                    <label for="active">Active</label>
                                </div>
                                <div class="radio-custom radio-primary">
                                    <input type="radio" id="deactive" name="blocked" value="1">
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
        $('.tbr_user').addClass('nav-expanded');
        $('.tbr_user_add').addClass('nav-active');
    </script>
@endsection