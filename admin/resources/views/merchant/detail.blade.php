@extends('layouts.app')
@section('title', 'Tambah Merchant')
@section('content')
@include('merchant.partials.detail-page-header')

<div class="row justify-content-center">
    <div class="col-xl-9 col-lg-10 col-md-12 col-sm-12 col-12">
        <div class="card tbr_card">
            <div class="card-body p-4 px-lg-5">
                {{-- URL ACTION --}}
                <form action="{{ route('merchant.update', $merchant->id) }}" method="POST" id="main-form"
                    data-redirect="{{route('merchant.index')}}">
                    @csrf
                    @method('PATCH')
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
                            <input type="text" name="name" id="name" class="form-control" spellcheck="false" value="{{ $merchant->name }}">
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
                                    @if($merchant->gender == 'male') checked @endif>
                                <label class="custom-control-label" for="male">Laki - Laki</label>
                            </div>
                            <div class="custom-control custom-radio">
                                <input type="radio" name="gender" id="female" class="custom-control-input"
                                    value="female" @if($merchant->gender == 'female') checked @endif>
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
                            <input type="email" name="email" id="email" class="form-control" spellcheck="false" value="{{ $merchant->email }}">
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
                            <input type="text" name="unique_number" id="unique_number" class="form-control" spellcheck="false" value="{{ $merchant->unique_number }}" disabled>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-lg-4 control-label text-lg-right m-0" for="merchant_name">
                            Nama Merchant
                            <span class="help-block">required</span>
                        </label>
                        <div class="col-lg-8">
                            <input type="text" name="merchant_name" id="merchant_name" class="form-control" spellcheck="false" value="{{ $merchant->merchant_name }}">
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
                            >{{ $merchant->address }}</textarea>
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
                                    value="{{ $merchant->phone }}"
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

                    <div class="form-group row align-items-center">
                        <label class="col-lg-4 control-label text-lg-right m-0" for="photo">
                            Foto
                        </label>
                        <div class="col-lg-8">
                            @if($merchant->photo)
                            <img id="preview-merchant-photo" src="{{ config('app.merchant_url') . '/storage/' . $merchant->photo }}"
                            class="rounded-circle object-fit-cover ms-5" width="90px" height="90px">
                            @else
                            <img id="preview-merchant-photo" src="{{ asset("/assets/svg/etc/ic_no-photo.svg") }}"
                            class="rounded-circle object-fit-cover ms-5" width="90px" height="90px">
                            @endif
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
                                    @if(!$merchant->is_blocked) checked @endif>
                                <label class="custom-control-label" for="active">Active</label>
                            </div>
                            <div class="custom-control custom-radio">
                                <input type="radio" name="is_blocked" id="deactive" class="custom-control-input"
                                    value="1" @if($merchant->is_blocked) checked @endif>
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
    $('.tbr_master__merchant_all').addClass('nav-active');
</script>
<script>
    $('.tbr_master').addClass('nav-expanded');
</script>
@endsection