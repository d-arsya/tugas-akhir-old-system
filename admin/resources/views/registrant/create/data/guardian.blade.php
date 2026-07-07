@extends('layouts.app')
@section('title', 'Tambah PSB')
@section('blockhead')
    <link rel="stylesheet" href="{{ asset('assets/css/wizard.css') }}" />
@endsection
@section('content')
    @include('registrant.create.data.partials.page-header')

    <div class="row justify-content-center">
        <div class="col-xl-10 col-lg-10 col-md-12 col-sm-12 col-12">
            <div class="tbr_wizard">
                <form
                    action="{{ route('registrant.create.validateGuardianData') }}"
                    method="POST"
                    data-session-url="{{ route('registrant.create.saveGuardianDataToSession') }}"
                    data-redirect="{{ route('registrant.create.data.attachment') }}"
                    id="main-form"
                    autocomplete="off"
                >
                    @csrf
                    @include('registrant.create.data.partials.wizard')
                    <div class="tbr_wizard_body">

                        @if (getGroupAllDisable($setting_forms, 'guardian data', [53, 61]))
                            <div class="alert tbr_alert-danger m-0" role="alert">
                                Kami belum membutuhkan data dibagian atau bidang ini. Silakan abaikan dan klik tombol selanjutnya.
                            </div>
                        @endif

                         {{-- Dynamic From --}}
                        @if (getInputStatus($setting_forms, 54))
                            <div class="form-group row">
                                <label class="col-lg-4 control-label text-lg-right m-0" for="guardian_fullname">
                                    {{ getInputLabel($setting_forms, 54) }}
                                    <span class="help-block">{{ formInfoText($setting_forms, 54) }}</span>
                                </label>
                                <div class="col-lg-6">
                                    <input
                                        type="text"
                                        name="guardian_fullname"
                                        id="guardian_fullname"
                                        class="form-control @error('guardian_fullname') is-invalid @enderror"
                                        autocomplete="off"
                                        spellcheck="false"
                                        value="{{ $guardian->guardian_fullname }}"
                                    >
                                    @error('guardian_fullname')
                                        <span class="invalid-feedback" role="alert">
                                            {{ $message }}
                                        </span>
                                    @enderror
                                </div>
                            </div>
                        @endif

                        {{-- Dynamic From --}}
                        @if (getInputStatus($setting_forms, 55))
                            <div class="form-group row">
                                <label class="col-lg-4 control-label text-lg-right m-0" for="guardian_religion">
                                    {{ getInputLabel($setting_forms, 55) }}
                                    <span class="help-block">{{ formInfoText($setting_forms, 55) }}</span>
                                </label>
                                <div class="col-lg-6">
                                    <select
                                        name="guardian_religion"
                                        id="guardian_religion"
                                        class="form-control @error('guardian_religion') is-invalid @enderror"
                                        data-plugin-selectTwo
                                    >
                                        <option value="" title="Select" selected>Select</option>
                                        <option {{ $guardian->guardian_religion == 'islam' ? 'selected' : '' }} value="islam">Islam</option>
                                        <option {{ $guardian->guardian_religion == 'kristen' ? 'selected' : '' }} value="kristen">Kristen</option>
                                        <option {{ $guardian->guardian_religion == 'katolik' ? 'selected' : '' }} value="katolik">Katolik</option>
                                        <option {{ $guardian->guardian_religion == 'hindu' ? 'selected' : '' }} value="hindu">Hindu</option>
                                        <option {{ $guardian->guardian_religion == 'buddha' ? 'selected' : '' }} value="buddha">Buddha</option>
                                        <option {{ $guardian->guardian_religion == 'konghucu' ? 'selected' : '' }} value="konghucu">Konghucu</option>
                                    </select>
                                    @error('guardian_religion')
                                        <span class="invalid-feedback" role="alert">
                                            {{ $message }}
                                        </span>
                                    @enderror
                                </div>
                            </div>
                        @endif

                        {{-- Dynamic From --}}
                        @if (getInputStatus($setting_forms, 56))
                            <div class="form-group row">
                                <label class="col-lg-4 control-label text-lg-right m-0" for="guardian_nationality">
                                    {{ getInputLabel($setting_forms, 56) }}
                                    <span class="help-block">{{ formInfoText($setting_forms, 56) }}</span>
                                </label>
                                <div class="col-lg-6">
                                    <input
                                        type="text"
                                        name="guardian_nationality"
                                        id="guardian_nationality"
                                        class="form-control @error('guardian_nationality') is-invalid @enderror"
                                        autocomplete="off"
                                        spellcheck="false"
                                        value="{{ $guardian->guardian_nationality }}"
                                    >
                                    @error('guardian_nationality')
                                        <span class="invalid-feedback" role="alert">
                                            {{ $message }}
                                        </span>
                                    @enderror
                                </div>
                            </div>
                        @endif

                        {{-- Dynamic From --}}
                        @if (getInputStatus($setting_forms, 57))
                            <div class="form-group row">
                                <label class="col-lg-4 control-label text-lg-right m-0" for="guardian_last_education">
                                    {{ getInputLabel($setting_forms, 57) }}
                                    <span class="help-block">{{ formInfoText($setting_forms, 57) }}</span>
                                </label>
                                <div class="col-lg-6">
                                    <select
                                        name="guardian_last_education"
                                        id="guardian_last_education"
                                        class="form-control @error('guardian_last_education') is-invalid @enderror"
                                        data-plugin-selectTwo
                                    >
                                        <option value="" title="Select" selected>Select</option>
                                        <option {{ $guardian->guardian_last_education == 'tidak sekolah' ? 'selected' : '' }} value="tidak sekolah">Tidak Sekolah</option>
                                        <option {{ $guardian->guardian_last_education == 'sd' ? 'selected' : '' }} value="sd">SD</option>
                                        <option {{ $guardian->guardian_last_education == 'smp' ? 'selected' : '' }} value="smp">SMP</option>
                                        <option {{ $guardian->guardian_last_education == 'sma' ? 'selected' : '' }} value="sma">SMA</option>
                                        <option {{ $guardian->guardian_last_education == 'diploma' ? 'selected' : '' }} value="diploma">Diploma</option>
                                        <option {{ $guardian->guardian_last_education == 's1' ? 'selected' : '' }} value="s1">S1</option>
                                        <option {{ $guardian->guardian_last_education == 's2' ? 'selected' : '' }} value="s2">S2</option>
                                        <option {{ $guardian->guardian_last_education == 's3' ? 'selected' : '' }} value="s3">S3</option>
                                    </select>
                                    @error('guardian_last_education')
                                        <span class="invalid-feedback" role="alert">
                                            {{ $message }}
                                        </span>
                                    @enderror
                                </div>
                            </div>
                        @endif

                        {{-- Dynamic From --}}
                        @if (getInputStatus($setting_forms, 58))
                            <div class="form-group row">
                                <label class="col-lg-4 control-label text-lg-right m-0" for="guardian_phone">
                                    {{ getInputLabel($setting_forms, 58) }}
                                    <span class="help-block">{{ formInfoText($setting_forms, 58) }}</span>
                                </label>
                                <div class="col-lg-6">
                                    <div class="input-group tbr_fix_ig">
                                        <div class="input-group-prepend tbr_text-grey">62</div>
                                        <input
                                            type="number"
                                            min="1"
                                            name="guardian_phone"
                                            id="guardian_phone"
                                            class="form-control @error('guardian_phone') is-invalid @enderror"
                                            spellcheck="false"
                                            value="{{ $guardian->guardian_phone }}"
                                            onkeypress="return isNumberKey(event)"
                                        >
                                    </div>
                                    @error('guardian_phone')
                                        <span class="invalid-feedback" role="alert">
                                            {{ $message }}
                                        </span>
                                    @enderror
                                </div>
                            </div>
                        @endif

                        {{-- Dynamic From --}}
                        @if (getInputStatus($setting_forms, 59))
                            <div class="form-group row">
                                <label class="col-lg-4 control-label text-lg-right m-0" for="guardian_whatsapp">
                                    {{ getInputLabel($setting_forms, 59) }}
                                    <span class="help-block">{{ formInfoText($setting_forms, 59) }}</span>
                                </label>
                                <div class="col-lg-6">
                                    <div class="input-group tbr_fix_ig">
                                        <div class="input-group-prepend tbr_text-grey">62</div>
                                        <input
                                            type="number"
                                            min="1"
                                            name="guardian_whatsapp"
                                            id="guardian_whatsapp"
                                            class="form-control @error('guardian_whatsapp') is-invalid @enderror"
                                            spellcheck="false"
                                            value="{{ $guardian->guardian_whatsapp }}"
                                            onkeypress="return isNumberKey(event)"
                                        >
                                    </div>
                                    @error('guardian_whatsapp')
                                        <span class="invalid-feedback" role="alert">
                                            {{ $message }}
                                        </span>
                                    @enderror
                                </div>
                            </div>
                        @endif

                        {{-- Dynamic From --}}
                        @if (getInputStatus($setting_forms, 60))
                            <div class="form-group row">
                                <label class="col-lg-4 control-label text-lg-right m-0" for="guardian_job">
                                    {{ getInputLabel($setting_forms, 60) }}
                                    <span class="help-block">{{ formInfoText($setting_forms, 60) }}</span>
                                </label>
                                <div class="col-lg-6">
                                    <input
                                        type="text"
                                        name="guardian_job"
                                        id="guardian_job"
                                        class="form-control @error('guardian_job') is-invalid @enderror"
                                        autocomplete="off"
                                        spellcheck="false"
                                        value="{{ $guardian->guardian_job }}"
                                    >
                                    @error('guardian_job')
                                        <span class="invalid-feedback" role="alert">
                                            {{ $message }}
                                        </span>
                                    @enderror
                                </div>
                            </div>
                        @endif

                        @if (getInputStatus($setting_forms, 54, 60) && getInputStatus($setting_forms, 62))
                            <hr class="tbr_divider_solid">
                        @endif

                        {{-- Dynamic From --}}
                        @if (getInputStatus($setting_forms, 62))
                            <div class="form-group row">
                                <label class="col-lg-4 control-label text-lg-right m-0" for="guardian_province_id">
                                    {{ getInputLabel($setting_forms, 61) }}
                                    <span class="help-block">{{ formInfoText($setting_forms, 62) }}</span>
                                </label>
                                <div class="col-lg-6">
                                    <div class="form-group mb-2">
                                        <select
                                            name="guardian_province_id"
                                            id="guardian_province_id"
                                            class="form-control @error('guardian_province_id') is-invalid @enderror"
                                            data-plugin-selectTwo
                                        >
                                            <option value="" title="Select" selected>Provinsi</option>
                                            @foreach ($provinces as $province)
                                                <option value="{{ $province->id }}" {{ $guardian->guardian_province_id == $province->id ? 'selected' : '' }} >{{ $province->name }}</option>
                                            @endforeach
                                        </select>
                                        @error('guardian_province_id')
                                            <span class="invalid-feedback" role="alert">
                                                {{ $message }}
                                            </span>
                                        @enderror
                                    </div>

                                    <div class="form-group mb-2">
                                        <select
                                            name="guardian_regency_id"
                                            id="guardian_regency_id"
                                            class="form-control @error('guardian_regency_id') is-invalid @enderror"
                                            data-plugin-selectTwo
                                        >
                                            <option value="" title="Select" selected>Kabupaten</option>
                                            @foreach ($regencies as $regency)
                                                <option value="{{ $regency->id }}" {{ $guardian->guardian_regency_id == $regency->id ? 'selected' : '' }}>{{ $regency->name }}</option>
                                            @endforeach
                                        </select>
                                        @error('guardian_regency_id')
                                            <span class="invalid-feedback" role="alert">
                                                {{ $message }}
                                            </span>
                                        @enderror
                                    </div>

                                    <div class="form-group mb-2">
                                        <select
                                            name="guardian_district_id"
                                            id="guardian_district_id"
                                            class="form-control @error('guardian_district_id') is-invalid @enderror"
                                            data-plugin-selectTwo
                                        >
                                            <option value="" title="Select" selected>Kecamatan</option>
                                            @foreach ($districts as $district)
                                                <option value="{{ $district->id }}" {{ $guardian->guardian_district_id == $district->id ? 'selected' : '' }}>{{ $district->name }}</option>
                                            @endforeach
                                        </select>
                                        @error('guardian_district_id')
                                            <span class="invalid-feedback" role="alert">
                                                {{ $message }}
                                            </span>
                                        @enderror
                                    </div>

                                    <div class="form-group mb-2">
                                        <input
                                            type="text"
                                            name="guardian_village"
                                            id="guardian_village"
                                            class="form-control @error('guardian_village') is-invalid @enderror"
                                            autocomplete="off"
                                            spellcheck="false"
                                            placeholder="Kelurahan"
                                            value="{{ $guardian->guardian_village }}"
                                        >
                                        @error('guardian_village')
                                            <span class="invalid-feedback" role="alert">
                                                {{ $message }}
                                            </span>
                                        @enderror
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group mb-2">
                                                <input
                                                    type="text"
                                                    name="guardian_street"
                                                    id="guardian_street"
                                                    class="form-control @error('guardian_street') is-invalid @enderror"
                                                    autocomplete="off"
                                                    spellcheck="false"
                                                    placeholder="Jalan"
                                                    value="{{ $guardian->guardian_street }}"
                                                >
                                                @error('guardian_street')
                                                    <span class="invalid-feedback" role="alert">
                                                        {{ $message }}
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group mb-2">
                                                <input
                                                    type="text"
                                                    name="guardian_rt"
                                                    id="guardian_rt"
                                                    class="form-control @error('guardian_rt') is-invalid @enderror"
                                                    autocomplete="off"
                                                    spellcheck="false"
                                                    placeholder="RT"
                                                    value="{{ $guardian->guardian_rt }}"
                                                >
                                                @error('guardian_rt')
                                                    <span class="invalid-feedback" role="alert">
                                                        {{ $message }}
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group mb-2">
                                                <input
                                                    type="text"
                                                    name="guardian_rw"
                                                    id="guardian_rw"
                                                    class="form-control @error('guardian_rw') is-invalid @enderror"
                                                    autocomplete="off"
                                                    spellcheck="false"
                                                    placeholder="RW"
                                                    value="{{ $guardian->guardian_rw }}"
                                                >
                                                @error('guardian_rw')
                                                    <span class="invalid-feedback" role="alert">
                                                        {{ $message }}
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group mb-0">
                                        <input
                                            type="text"
                                            name="guardian_sub_village"
                                            id="guardian_sub_village"
                                            class="form-control @error('guardian_sub_village') is-invalid @enderror"
                                            autocomplete="off"
                                            spellcheck="false"
                                            placeholder="Dusun"
                                            value="{{ $guardian->guardian_sub_village }}"
                                        >
                                        @error('guardian_sub_village')
                                            <span class="invalid-feedback" role="alert">
                                                {{ $message }}
                                            </span>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        @endif

                    </div>
                    <div class="tbr_wizard_footer d-flex justify-content-between align-items-center">
                        <a href="{{ route('registrant.create.data.family') }}" anim="ripple" class="btn tbr_btn tbr_btn-light tbr_btn-lg tbr_icon-left d-inline-flex">
                            <svg class="mr-0 mr-md-2" xmlns="http://www.w3.org/2000/svg" width="8" height="14" viewBox="0 0 8 14">
                                <path id="Path_350" data-name="Path 350" d="M1.707.293A1,1,0,0,0,.293,1.707l6,6a1,1,0,0,0,1.383.03l6-5.5A1,1,0,1,0,12.324.763L7.03,5.616Z" transform="translate(8) rotate(90)" fill="#abb4be"/>
                            </svg>
                            <span class="d-none d-md-block">Sebelumnya</span>
                        </a>
                        <button type="submit" anim="ripple" class="btn tbr_btn tbr_btn-primary tbr_btn-lg tbr_icon-right d-inline-flex">
                            <div class="tbr_btn_text">
                                Selanjutnya
                                <svg xmlns="http://www.w3.org/2000/svg" width="8" height="14" viewBox="0 0 8 14">
                                    <path id="Path_350" data-name="Path 350" d="M6.707,15.707a1,1,0,0,1-1.414-1.414l6-6a1,1,0,0,1,1.383-.03l6,5.5a1,1,0,1,1-1.351,1.474L12.03,10.384Z" transform="translate(16 -5) rotate(90)" fill="#fff"/>
                                </svg>
                            </div>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
@section('blockfoot')
    <script src="{{ asset('assets/js/registrant/submit-data.js') }}"></script>
    <script src="{{ asset('assets/js/input-number-strict.js') }}"></script>
    <script src="{{ asset('assets/js/registrant/save-data-to-session.js') }}"></script>
    <script src="{{ asset('assets/js/registrant/province.js') }}"></script>
    <script src="{{ asset('assets/js/registrant/regency.js') }}"></script>
    <script>
        initProvince('#guardian_province_id', '#guardian_regency_id', '#guardian_district_id');
        initRegency('#guardian_regency_id', '#guardian_district_id');
    </script>
    <script>
        $('.tbr_academic, .tbr_academic__registrant').addClass('nav-expanded');
        $('.tbr_academic__registrant_add').addClass('nav-active');
        $(".tbr_personal, .tbr_identity, .tbr_family, .tbr_guardian").addClass('tbr_active');
    </script>
@endsection
