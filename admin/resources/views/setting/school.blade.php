@extends('layouts.app')
@section('title', 'Profil Pondok')
@section('content')
    <header class="page-header">
        <h2>Profil Pondok</h2>
        <div class="right-wrapper text-right">
            <ol class="breadcrumbs">
                <li>
                    <a href="{{ url('/') }}">
                        <i class="bx bx-home-alt" aria-hidden="true"></i>
                    </a>
                </li>
                <li>
                    <a href="{{ route('setting.school.index') }}">Lainnya</a>
                </li>
                <li>
                    <a href="{{ route('setting.school.index') }}">Pengaturan</a>
                </li>
                <li>
                    <span>Profil Pondok</span>
                </li>
            </ol>
        </div>
    </header>

    <div class="row justify-content-center">
        <div class="col-xl-9 col-lg-10 col-md-12 col-sm-12 col-12">
            <div class="card tbr_card">
                <div class="card-body p-4 px-lg-5">
                    <h4 class="tbr_card_title">Profil pondok</h4>
                    <p class="tbr_text-grey">
                        Silakan inputkan data sesuai dengan profil pondok Anda.
                    </p>
                    <form action="{{ route('setting.school.update', 1) }}" method="POST" id="main-form">
                        @csrf
                        @method('PATCH')

                        <div class="form-group row">
                            <label class="col-lg-4 control-label text-lg-right m-0" for="name">
                                Logo Pondok
                                <span class="help-block">optional</span>
                            </label>
                            <div class="col-lg-8">
                                @if ($school->logo)
                                    <div
                                        class="tbr_logo_preview"
                                        id="logoPreview"
                                        style="background-image: url('{{ Storage::url($school->logo) }}')">
                                    </div>
                                @endif
                                <div
                                    class="tbr_logo_preview tbr_d-none"
                                    id="logoPreview">
                                </div>
                                <div class="tbr_form_upload">
                                    <input
                                        type='file'
                                        name="logo"
                                        id="logo"
                                        class="d-none"
                                        accept=".png, .jpg, .jpeg, .svg"
                                    />
                                    <label id="logoBtn" for="logo" anim="ripple" class="btn tbr_btn tbr_btn-secondary d-inline-flex">
                                        Upload
                                    </label>
                                </div>
                                <input type="hidden" name="empty_logo" value="0">
                                <div class="help-block tbr_text-grey tbr_weight-italic">
                                    Kami merekomendasikan logo yang diupload dengan
                                    ascpect ratio 134 x 54 pixels. File yang diupload harus ber extensi
                                    SVG atau PNG dengan background transparan.
                                </div>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-lg-4 control-label text-lg-right m-0" for="name">
                                Favicon
                                <span class="help-block">optional</span>
                            </label>
                            <div class="col-lg-8">
                                @if ($school->favicon)
                                    <div
                                        class="tbr_favicon_preview"
                                        id="faviconPreview"
                                        style="background-image: url('{{ Storage::url($school->favicon) }}')">
                                    </div>
                                @endif
                                <div
                                    class="tbr_favicon_preview tbr_d-none"
                                    id="faviconPreview">
                                </div>
                                <div class="tbr_form_upload">
                                    <input
                                        type='file'
                                        name="favicon"
                                        id="favicon"
                                        class="d-none"
                                        accept=".png, .jpg, .jpeg, .svg"
                                    />
                                    <label for="favicon" anim="ripple" class="btn tbr_btn tbr_btn-secondary d-inline-flex">
                                        Upload
                                    </label>
                                </div>
                                <input type="hidden" name="empty_favicon" value="0">
                                <div class="help-block tbr_text-grey tbr_weight-italic">
                                    Kami merekomendasikan favicon yang diupload dengan
                                    ascpect ratio 62 x 62 pixels. File yang diupload harus ber extensi
                                    PNG dengan background transparan.
                                </div>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-lg-4 control-label text-lg-right m-0" for="name">
                                Nama Pondok
                                <span class="help-block">required</span>
                            </label>
                            <div class="col-lg-8">
                                <input
                                    type="text"
                                    name="name"
                                    id="name"
                                    class="form-control"
                                    value="{{ $school ? $school->name : null }}"
                                    autocomplete="off"
                                >
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-lg-4 control-label text-lg-right m-0" for="slogan">
                                Slogan Pondok
                                <span class="help-block">optional</span>
                            </label>
                            <div class="col-lg-8">
                                <input
                                    type="text"
                                    name="slogan"
                                    id="slogan"
                                    class="form-control"
                                    value="{{ $school ? $school->slogan : null }}"
                                    autocomplete="off"
                                >
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-lg-4 control-label text-lg-right m-0" for="phone">
                                Telepon Pondok
                                <span class="help-block">optional</span>
                            </label>
                            <div class="col-lg-8">
                                <div class="input-group">
                                    <span class="input-group-prepend tbr_text-grey">
                                        62
                                    </span>
                                    <input
                                        type="number"
                                        name="phone"
                                        id="phone"
                                        class="form-control"
                                        value="{{ $school ? $school->phone : null }}"
                                        autocomplete="off"
                                        min="1"
                                        onkeypress="return isNumberKey(event)"
                                    >
                                </div>
                            </div>
                        </div>

                        <hr class="tbr_divider">

                        <h4 class="tbr_card_title">Alamat pondok</h4>
                        <p class="tbr_text-grey">
                            Silakan input alamat pondok secara lengkap mulai dari provinsi sampai ke detailnya.
                        </p>

                        <div class="form-group row">
                            <label class="col-lg-4 control-label text-lg-right m-0" for="province_id">
                                Provinsi
                                <span class="help-block">required</span>
                            </label>
                            <div class="col-lg-8">
                                <select class="form-control" name="province_id" id="province_id" autocomplete="off" data-plugin-selectTwo>
                                    @if ($school->province_id)
                                        @foreach ($provinces as $province)
                                            <option value="{{ $province->id }}" {{ $province->id == $school->province_id ? 'selected' : '' }}>
                                                {{ $province->name }}
                                            </option>
                                        @endforeach
                                    @else
                                        <option value="" selected disabled></option>
                                        @foreach ($provinces as $province)
                                            <option value="{{ $province->id }}">
                                                {{ $province->name }}
                                            </option>
                                        @endforeach
                                    @endif
                                </select>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-lg-4 control-label text-lg-right m-0" for="regency_id">
                                Kabupaten
                                <span class="help-block">required</span>
                            </label>
                            <div class="col-lg-8">
                                <select class="form-control" name="regency_id" id="regency_id" data-plugin-selectTwo>
                                    @if ($school->regency_id)
                                        @foreach ($regencies as $regency)
                                            <option value="{{ $regency->id }}" {{ $regency->id == $school->regency_id ? 'selected' : '' }}>
                                                {{ $regency->name }}
                                            </option>
                                        @endforeach
                                    @endif
                                </select>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-lg-4 control-label text-lg-right m-0" for="district_id">
                                Kecamatan
                                <span class="help-block">required</span>
                            </label>
                            <div class="col-lg-8">
                                <select class="form-control" name="district_id" id="district_id" data-plugin-selectTwo>
                                    @if ($school->district_id)
                                        @foreach ($districts as $district)
                                            <option value="{{ $district->id }}" {{ $district->id == $school->district_id ? 'selected' : '' }}>
                                                {{ $district->name }}
                                            </option>
                                        @endforeach
                                    @endif
                                </select>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-lg-4 control-label text-lg-right m-0" for="full_address">
                                Alamat Pondok
                                <span class="help-block">required</span>
                            </label>
                            <div class="col-lg-8">
                                <textarea
                                    name="full_address"
                                    id="full_address"
                                    class="form-control tbr_disables_resizing"
                                    rows="2"
                                >{{ $school ? $school->full_address : null }}</textarea>
                            </div>
                        </div>

                        <div class="text-right pt-3">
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
    <script src="{{ asset('assets/js/default-ajax-with-file.js') }}"></script>
    <script src="{{ asset('assets/js/setting/upload-logo-school.js') }}"></script>
    <script src="{{ asset('assets/js/province.js') }}"></script>
    <script src="{{ asset('assets/js/regency.js') }}"></script>
    <script src="{{ asset('assets/js/input-number-strict.js') }}"></script>
    <script>
        $('.tbr_other, .tbr_other__setting').addClass('nav-expanded');
        $('.tbr_other__setting_profile_school').addClass('nav-active');
    </script>
@endsection