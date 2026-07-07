@extends('layouts.app')
@section('title', 'Tambah Merchant')
@section('content')
@include('merchant.partials.create-page-header')

<div class="row justify-content-center">
    <div class="col-xl-9 col-lg-10 col-md-12 col-sm-12 col-12">
        <div class="card tbr_card">
            <div class="card-body p-4 px-lg-5">
                {{-- URL ACTION --}}
                <form action="{{ route('merchant.store') }}" method="POST" id="main-form"
                    data-redirect="{{route('merchant.index')}}">
                    @csrf
                    @method('POST')
                    <h4 class="tbr_card_title">Data pemilik akun</h4>
                    <p class="tbr_text-grey">
                        Anda dapat menambahkan data akun aplikasi untuk pemilik akun.
                    </p>

                    <div class="form-group row">
                        <label class="col-lg-4 control-label text-lg-right m-0" for="name">
                            Nama Lengkap
                            <span class="help-block">required</span>
                        </label>
                        <div class="col-lg-8">
                            <input type="text" name="name" id="name" class="form-control" spellcheck="false">
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-lg-4 control-label text-lg-right m-0" for="gender">
                            Jenis Kelamin
                            <span class="help-block">required</span>
                        </label>
                        <div class="col-lg-8">
                            <div class="custom-control custom-radio mb-2">
                                <input type="radio" name="gender" id="male" class="custom-control-input" value="male"
                                    checked>
                                <label class="custom-control-label" for="male">Laki - Laki</label>
                            </div>
                            <div class="custom-control custom-radio">
                                <input type="radio" name="gender" id="female" class="custom-control-input"
                                    value="female">
                                <label class="custom-control-label" for="female">Perempuan</label>
                            </div>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-lg-4 control-label text-lg-right m-0" for="email">
                            Alamat Email
                            <span class="help-block">required</span>
                        </label>
                        <div class="col-lg-8">
                            <input type="email" name="email" id="email" class="form-control" spellcheck="false">
                        </div>
                    </div>

                    <hr class="tbr_divider">

                    <h4 class="tbr_card_title">Data merchant</h4>
                    <p class="tbr_text-grey">
                        Anda dapat menambahkan data akun aplikasi untuk merchant.
                    </p>

                    <div class="form-group row">
                        <label class="col-lg-4 control-label text-lg-right m-0" for="unique_number">
                            Nomor Merchant
                            <span class="help-block">required</span>
                        </label>
                        <div class="col-lg-8">
                            <input type="text" value="{{ $unique_number }}" class="form-control" spellcheck="false" disabled>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-lg-4 control-label text-lg-right m-0" for="merchant_name">
                            Nama Merchant
                            <span class="help-block">required</span>
                        </label>
                        <div class="col-lg-8">
                            <input type="text" name="merchant_name" id="merchant_name" class="form-control" spellcheck="false">
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-lg-4 control-label text-lg-right m-0" for="address">
                            Alamat
                            <span class="help-block">required</span>
                        </label>
                        <div class="col-lg-8">
                            <textarea
                                name="address"
                                id="address"
                                class="form-control tbr_disables_resizing"
                                spellcheck="false"
                                rows="3"
                            ></textarea>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-lg-4 control-label text-lg-right m-0" for="address">
                            Nomor Telepon
                            <span class="help-block">required</span>
                        </label>
                        <div class="col-lg-8">
                            <div class="input-group tbr_fix_ig">
                                <div class="input-group-prepend tbr_text-grey">62</div>
                                <input
                                    type="number"
                                    min="1"
                                    name="phone"
                                    id="phone"
                                    class="form-control @error('phone') is-invalid @enderror"
                                    spellcheck="false"
                                    value=""
                                    onkeypress="return isNumberKey(event)"
                                >
                                @error('phone')
                                    <span
                                        class="invalid-feedback"
                                        role="alert"
                                    >
                                        {{ $message }}
                                    </span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-lg-4 control-label text-lg-right m-0" for="gender">
                            Status Akun
                            <span class="help-block">required</span>
                        </label>
                        <div class="col-lg-8">
                            <div class="custom-control custom-radio mb-2">
                                <input type="radio" name="is_blocked" id="active" class="custom-control-input" value="0"
                                    checked>
                                <label class="custom-control-label" for="active">Active</label>
                            </div>
                            <div class="custom-control custom-radio">
                                <input type="radio" name="is_blocked" id="deactive" class="custom-control-input"
                                    value="1">
                                <label class="custom-control-label" for="deactive">Deactive</label>
                            </div>
                        </div>
                    </div>

                    <div class="text-right">
                        <a href="{{ route('merchant.index') }}" anim="ripple"
                            class="btn tbr_btn tbr_btn-light d-inline-flex mr-2">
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
<script src="{{ asset('assets/js/input-number-strict.js') }}"></script>
<script>
    $('.tbr_master__merchant').addClass('nav-expanded');
    $('.tbr_master__merchant_add').addClass('nav-active');
</script>
<script>
    $('.tbr_master').addClass('nav-expanded');
</script>
@endsection