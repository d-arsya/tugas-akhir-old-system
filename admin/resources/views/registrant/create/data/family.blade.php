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
                    action="{{ route('registrant.create.validateFamilyData') }}"
                    method="POST"
                    data-session-url="{{ route('registrant.create.saveFamilyDataToSession') }}"
                    data-redirect="{{ route('registrant.create.data.guardian') }}"
                    id="main-form"
                    autocomplete="off"
                >
                    @csrf
                    @include('registrant.create.data.partials.wizard')
                    <div class="tbr_wizard_body">

                        @if (getGroupAllDisable($setting_forms, 'family data', [36, 51]))
                            <div class="alert tbr_alert-danger m-0" role="alert">
                                Kami belum membutuhkan data dibagian atau bidang ini. Silakan abaikan dan klik tombol selanjutnya.
                            </div>
                        @endif

                        {{-- Dynamic From --}}
                        @if (getInputStatus($setting_forms, 37))
                            <div class="form-group row">
                                <label class="col-lg-4 control-label text-lg-right m-0" for="father_fullname">
                                    {{ getInputLabel($setting_forms, 37) }}
                                    <span class="help-block">{{ formInfoText($setting_forms, 37) }}</span>
                                </label>
                                <div class="col-lg-6">
                                    <input
                                        type="text"
                                        name="father_fullname"
                                        id="father_fullname"
                                        class="form-control @error('father_fullname') is-invalid @enderror"
                                        autocomplete="off"
                                        spellcheck="false"
                                        value="{{ $family->father_fullname }}"
                                    >
                                    @error('father_fullname')
                                        <span class="invalid-feedback" role="alert">
                                            {{ $message }}
                                        </span>
                                    @enderror
                                </div>
                            </div>
                        @endif

                        {{-- Dynamic From --}}
                        @if (getInputStatus($setting_forms, 38))
                            <div class="form-group row">
                                <label class="col-lg-4 control-label text-lg-right m-0" for="father_religion">
                                    {{ getInputLabel($setting_forms, 38) }}
                                    <span class="help-block">{{ formInfoText($setting_forms, 38) }}</span>
                                </label>
                                <div class="col-lg-6">
                                    <select
                                        name="father_religion"
                                        id="father_religion"
                                        class="form-control @error('father_religion') is-invalid @enderror"
                                        data-plugin-selectTwo
                                    >
                                        <option value="" title="Select" selected>Select</option>
                                        <option {{ $family->father_religion == 'islam' ? 'selected' : '' }} value="islam">Islam</option>
                                        <option {{ $family->father_religion == 'kristen' ? 'selected' : '' }} value="kristen">Kristen</option>
                                        <option {{ $family->father_religion == 'katolik' ? 'selected' : '' }} value="katolik">Khatolik</option>
                                        <option {{ $family->father_religion == 'hindu' ? 'selected' : '' }} value="hindu">Hindu</option>
                                        <option {{ $family->father_religion == 'buddha' ? 'selected' : '' }} value="buddha">Buddha</option>
                                        <option {{ $family->father_religion == 'konghucu' ? 'selected' : '' }} value="konghucu">Konghucu</option>
                                    </select>
                                    @error('father_religion')
                                        <span class="invalid-feedback" role="alert">
                                            {{ $message }}
                                        </span>
                                    @enderror
                                </div>
                            </div>
                        @endif

                        {{-- Dynamic From --}}
                        @if (getInputStatus($setting_forms, 39))
                            <div class="form-group row">
                                <label class="col-lg-4 control-label text-lg-right m-0" for="father_nationality">
                                    {{ getInputLabel($setting_forms, 39) }}
                                    <span class="help-block">{{ formInfoText($setting_forms, 39) }}</span>
                                </label>
                                <div class="col-lg-6">
                                    <input
                                        type="text"
                                        name="father_nationality"
                                        id="father_nationality"
                                        class="form-control @error('father_nationality') is-invalid @enderror"
                                        autocomplete="off"
                                        spellcheck="false"
                                        value="{{ $family->father_nationality }}"
                                    >
                                    @error('father_nationality')
                                        <span class="invalid-feedback" role="alert">
                                            {{ $message }}
                                        </span>
                                    @enderror
                                </div>
                            </div>
                        @endif

                        {{-- Dynamic From --}}
                        @if (getInputStatus($setting_forms, 40))
                            <div class="form-group row">
                                <label class="col-lg-4 control-label text-lg-right m-0" for="father_last_education">
                                    {{ getInputLabel($setting_forms, 40) }}
                                    <span class="help-block">{{ formInfoText($setting_forms, 40) }}</span>
                                </label>
                                <div class="col-lg-6">
                                    <select
                                        name="father_last_education"
                                        id="father_last_education"
                                        class="form-control @error('father_last_education') is-invalid @enderror"
                                        data-plugin-selectTwo
                                    >
                                        <option value="" title="Select" selected>Select</option>
                                        <option {{ $family->father_last_education == 'tidak sekolah' ? 'selected' : '' }} value="tidak sekolah">Tidak Sekolah</option>
                                        <option {{ $family->father_last_education == 'sd' ? 'selected' : '' }} value="sd">SD</option>
                                        <option {{ $family->father_last_education == 'smp' ? 'selected' : '' }} value="smp">SMP</option>
                                        <option {{ $family->father_last_education == 'sma' ? 'selected' : '' }} value="sma">SMA</option>
                                        <option {{ $family->father_last_education == 'diploma' ? 'selected' : '' }} value="diploma">Diploma</option>
                                        <option {{ $family->father_last_education == 's1' ? 'selected' : '' }} value="s1">S1</option>
                                        <option {{ $family->father_last_education == 's2' ? 'selected' : '' }} value="s2">S2</option>
                                        <option {{ $family->father_last_education == 's3' ? 'selected' : '' }} value="s3">S3</option>
                                    </select>
                                    @error('father_last_education')
                                        <span class="invalid-feedback" role="alert">
                                            {{ $message }}
                                        </span>
                                    @enderror
                                </div>
                            </div>
                        @endif

                        {{-- Dynamic From --}}
                        @if (getInputStatus($setting_forms, 41))
                            <div class="form-group row">
                                <label class="col-lg-4 control-label text-lg-right m-0" for="father_phone">
                                    {{ getInputLabel($setting_forms, 41) }}
                                    <span class="help-block">{{ formInfoText($setting_forms, 41) }}</span>
                                </label>
                                <div class="col-lg-6">
                                    <div class="input-group tbr_fix_ig">
                                        <div class="input-group-prepend tbr_text-grey">62</div>
                                        <input
                                            type="number"
                                            min="1"
                                            name="father_phone"
                                            id="father_phone"
                                            class="form-control @error('father_phone') is-invalid @enderror"
                                            spellcheck="false"
                                            value="{{ $family->father_phone }}"
                                            onkeypress="return isNumberKey(event)"
                                        >
                                    </div>
                                    @error('father_phone')
                                        <span class="invalid-feedback" role="alert">
                                            {{ $message }}
                                        </span>
                                    @enderror
                                </div>
                            </div>
                        @endif

                        {{-- Dynamic From --}}
                        @if (getInputStatus($setting_forms, 42))
                            <div class="form-group row">
                                <label class="col-lg-4 control-label text-lg-right m-0" for="father_whatsapp">
                                    {{ getInputLabel($setting_forms, 42) }}
                                    <span class="help-block">{{ formInfoText($setting_forms, 42) }}</span>
                                </label>
                                <div class="col-lg-6">
                                    <div class="input-group tbr_fix_ig">
                                        <div class="input-group-prepend tbr_text-grey">62</div>
                                        <input
                                            type="number"
                                            min="1"
                                            name="father_whatsapp"
                                            id="father_whatsapp"
                                            class="form-control @error('father_whatsapp') is-invalid @enderror"
                                            spellcheck="false"
                                            value="{{ $family->father_whatsapp }}"
                                            onkeypress="return isNumberKey(event)"
                                        >
                                    </div>
                                    @error('father_whatsapp')
                                        <span class="invalid-feedback" role="alert">
                                            {{ $message }}
                                        </span>
                                    @enderror
                                </div>
                            </div>
                        @endif

                        {{-- Dynamic From --}}
                        @if (getInputStatus($setting_forms, 43))
                            <div class="form-group row">
                                <label class="col-lg-4 control-label text-lg-right m-0" for="father_job">
                                    {{ getInputLabel($setting_forms, 43) }}
                                    <span class="help-block">{{ formInfoText($setting_forms, 43) }}</span>
                                </label>
                                <div class="col-lg-6">
                                    <input
                                        type="text"
                                        name="father_job"
                                        id="father_job"
                                        class="form-control @error('father_job') is-invalid @enderror"
                                        autocomplete="off"
                                        spellcheck="false"
                                        value="{{ $family->father_job }}"
                                    >
                                    @error('father_job')
                                        <span class="invalid-feedback" role="alert">
                                            {{ $message }}
                                        </span>
                                    @enderror
                                </div>
                            </div>
                        @endif

                        @if (lineVisible($setting_forms, 37, 43) &&
                            (lineVisible($setting_forms, 44, 50) || getInputStatus($setting_forms, 52))
                        )
                            <hr class="tbr_divider_solid">
                        @endif

                        {{-- Dynamic From --}}
                        @if (getInputStatus($setting_forms, 44))
                            <div class="form-group row">
                                <label class="col-lg-4 control-label text-lg-right m-0" for="mother_fullname">
                                    {{ getInputLabel($setting_forms, 44) }}
                                    <span class="help-block">{{ formInfoText($setting_forms, 44) }}</span>
                                </label>
                                <div class="col-lg-6">
                                    <input
                                        type="text"
                                        name="mother_fullname"
                                        id="mother_fullname"
                                        class="form-control @error('mother_fullname') is-invalid @enderror"
                                        autocomplete="off"
                                        spellcheck="false"
                                        value="{{ $family->mother_fullname }}"
                                    >
                                    @error('mother_fullname')
                                        <span class="invalid-feedback" role="alert">
                                            {{ $message }}
                                        </span>
                                    @enderror
                                </div>
                            </div>
                        @endif

                        {{-- Dynamic From --}}
                        @if (getInputStatus($setting_forms, 45))
                            <div class="form-group row">
                                <label class="col-lg-4 control-label text-lg-right m-0" for="mother_religion">
                                    {{ getInputLabel($setting_forms, 45) }}
                                    <span class="help-block">{{ formInfoText($setting_forms, 45) }}</span>
                                </label>
                                <div class="col-lg-6">
                                    <select
                                        name="mother_religion"
                                        id="mother_religion"
                                        class="form-control @error('mother_religion') is-invalid @enderror"
                                        data-plugin-selectTwo
                                    >
                                        <option value="" title="Select" selected>Select</option>
                                        <option {{ $family->mother_religion == 'islam' ? 'selected' : '' }} value="islam">Islam</option>
                                        <option {{ $family->mother_religion == 'kristen' ? 'selected' : '' }} value="kristen">Kristen</option>
                                        <option {{ $family->mother_religion == 'katolik' ? 'selected' : '' }} value="katolik">Khatolik</option>
                                        <option {{ $family->mother_religion == 'hindu' ? 'selected' : '' }} value="hindu">Hindu</option>
                                        <option {{ $family->mother_religion == 'buddha' ? 'selected' : '' }} value="buddha">Buddha</option>
                                        <option {{ $family->mother_religion == 'konghucu' ? 'selected' : '' }} value="konghucu">Konghucu</option>
                                    </select>
                                    @error('mother_religion')
                                        <span class="invalid-feedback" role="alert">
                                            {{ $message }}
                                        </span>
                                    @enderror
                                </div>
                            </div>
                        @endif

                        {{-- Dynamic From --}}
                        @if (getInputStatus($setting_forms, 46))
                            <div class="form-group row">
                                <label class="col-lg-4 control-label text-lg-right m-0" for="mother_nationality">
                                    {{ getInputLabel($setting_forms, 46) }}
                                    <span class="help-block">{{ formInfoText($setting_forms, 46) }}</span>
                                </label>
                                <div class="col-lg-6">
                                    <input
                                        type="text"
                                        name="mother_nationality"
                                        id="mother_nationality"
                                        class="form-control @error('mother_nationality') is-invalid @enderror"
                                        autocomplete="off"
                                        spellcheck="false"
                                        value="{{ $family->mother_nationality }}"
                                    >
                                    @error('mother_nationality')
                                        <span class="invalid-feedback" role="alert">
                                            {{ $message }}
                                        </span>
                                    @enderror
                                </div>
                            </div>
                        @endif

                        {{-- Dynamic From --}}
                        @if (getInputStatus($setting_forms, 47))
                            <div class="form-group row">
                                <label class="col-lg-4 control-label text-lg-right m-0" for="mother_last_education">
                                    {{ getInputLabel($setting_forms, 47) }}
                                    <span class="help-block">{{ formInfoText($setting_forms, 47) }}</span>
                                </label>
                                <div class="col-lg-6">
                                    <select
                                        name="mother_last_education"
                                        id="mother_last_education"
                                        class="form-control @error('mother_last_education') is-invalid @enderror"
                                        data-plugin-selectTwo
                                    >
                                        <option value="" title="Select" selected>Select</option>
                                        <option {{ $family->mother_last_education == 'tidak sekolah' ? 'selected' : '' }} value="tidak sekolah">Tidak Sekolah</option>
                                        <option {{ $family->mother_last_education == 'sd' ? 'selected' : '' }} value="sd">SD</option>
                                        <option {{ $family->mother_last_education == 'smp' ? 'selected' : '' }} value="smp">SMP</option>
                                        <option {{ $family->mother_last_education == 'sma' ? 'selected' : '' }} value="sma">SMA</option>
                                        <option {{ $family->mother_last_education == 'diploma' ? 'selected' : '' }} value="diploma">Diploma</option>
                                        <option {{ $family->mother_last_education == 's1' ? 'selected' : '' }} value="s1">S1</option>
                                        <option {{ $family->mother_last_education == 's2' ? 'selected' : '' }} value="s2">S2</option>
                                        <option {{ $family->mother_last_education == 's3' ? 'selected' : '' }} value="s3">S3</option>
                                    </select>
                                    @error('mother_last_education')
                                        <span class="invalid-feedback" role="alert">
                                            {{ $message }}
                                        </span>
                                    @enderror
                                </div>
                            </div>
                        @endif

                        {{-- Dynamic From --}}
                        @if (getInputStatus($setting_forms, 48))
                            <div class="form-group row">
                                <label class="col-lg-4 control-label text-lg-right m-0" for="mother_phone">
                                    {{ getInputLabel($setting_forms, 48) }}
                                    <span class="help-block">{{ formInfoText($setting_forms, 48) }}</span>
                                </label>
                                <div class="col-lg-6">
                                    <div class="input-group tbr_fix_ig">
                                        <div class="input-group-prepend tbr_text-grey">62</div>
                                        <input
                                            type="number"
                                            min="1"
                                            name="mother_phone"
                                            id="mother_phone"
                                            class="form-control @error('mother_phone') is-invalid @enderror"
                                            spellcheck="false"
                                            value="{{ $family->mother_phone }}"
                                            onkeypress="return isNumberKey(event)"
                                        >
                                    </div>
                                    @error('mother_phone')
                                        <span class="invalid-feedback" role="alert">
                                            {{ $message }}
                                        </span>
                                    @enderror
                                </div>
                            </div>
                        @endif

                        {{-- Dynamic From --}}
                        @if (getInputStatus($setting_forms, 49))
                            <div class="form-group row">
                                <label class="col-lg-4 control-label text-lg-right m-0" for="mother_whatsapp">
                                    {{ getInputLabel($setting_forms, 49) }}
                                    <span class="help-block">{{ formInfoText($setting_forms, 49) }}</span>
                                </label>
                                <div class="col-lg-6">
                                    <div class="input-group tbr_fix_ig">
                                        <div class="input-group-prepend tbr_text-grey">62</div>
                                        <input
                                            type="number"
                                            min="1"
                                            name="mother_whatsapp"
                                            id="mother_whatsapp"
                                            class="form-control @error('mother_whatsapp') is-invalid @enderror"
                                            spellcheck="false"
                                            value="{{ $family->mother_whatsapp }}"
                                            onkeypress="return isNumberKey(event)"
                                        >
                                    </div>
                                    @error('mother_whatsapp')
                                        <span class="invalid-feedback" role="alert">
                                            {{ $message }}
                                        </span>
                                    @enderror
                                </div>
                            </div>
                        @endif

                        {{-- Dynamic From --}}
                        @if (getInputStatus($setting_forms, 50))
                            <div class="form-group row">
                                <label class="col-lg-4 control-label text-lg-right m-0" for="mother_job">
                                    {{ getInputLabel($setting_forms, 50) }}
                                    <span class="help-block">{{ formInfoText($setting_forms, 50) }}</span>
                                </label>
                                <div class="col-lg-6">
                                    <input
                                        type="text"
                                        name="mother_job"
                                        id="mother_job"
                                        class="form-control @error('mother_job') is-invalid @enderror"
                                        autocomplete="off"
                                        spellcheck="false"
                                        value="{{ $family->mother_job }}"
                                    >
                                    @error('mother_job')
                                        <span class="invalid-feedback" role="alert">
                                            {{ $message }}
                                        </span>
                                    @enderror
                                </div>
                            </div>
                        @endif

                        @if (lineVisible($setting_forms, 44, 50) && getInputStatus($setting_forms, 52))
                            <hr class="tbr_divider_solid">
                        @endif

                        {{-- Dynamic From --}}
                        @if (getInputStatus($setting_forms, 52))
                            <div class="form-group row">
                                <label class="col-lg-4 control-label text-lg-right m-0" for="family_province_id">
                                    {{ getInputLabel($setting_forms, 51) }}
                                    <span class="help-block">{{ formInfoText($setting_forms, 52) }}</span>
                                </label>
                                <div class="col-lg-6">
                                    <div class="form-group mb-2">
                                        <select
                                            name="family_province_id"
                                            id="family_province_id"
                                            class="form-control @error('family_province_id') is-invalid @enderror"
                                            data-plugin-selectTwo
                                        >
                                            <option value="" title="Select" selected>Provinsi</option>
                                            @foreach ($provinces as $province)
                                                <option value="{{ $province->id }}" {{ $family->family_province_id == $province->id ? 'selected' : '' }}>{{ $province->name }}</option>
                                            @endforeach
                                        </select>
                                        @error('family_province_id')
                                            <span class="invalid-feedback" role="alert">
                                                {{ $message }}
                                            </span>
                                        @enderror
                                    </div>

                                    <div class="form-group mb-2">
                                        <select
                                            name="family_regency_id"
                                            id="family_regency_id"
                                            class="form-control @error('family_regency_id') is-invalid @enderror"
                                            data-plugin-selectTwo
                                        >
                                            <option value="" title="Select" selected>Kabupaten</option>
                                            @foreach ($regencies as $regency)
                                                <option value="{{ $regency->id }}" {{ $family->family_regency_id == $regency->id ? 'selected' : '' }}>{{ $regency->name }}</option>
                                            @endforeach
                                        </select>
                                        @error('family_regency_id')
                                            <span class="invalid-feedback" role="alert">
                                                {{ $message }}
                                            </span>
                                        @enderror
                                    </div>

                                    <div class="form-group mb-2">
                                        <select
                                            name="family_district_id"
                                            id="family_district_id"
                                            class="form-control @error('family_district_id') is-invalid @enderror"
                                            data-plugin-selectTwo
                                        >
                                            <option value="" title="Select" selected>Kecamatan</option>
                                            @foreach ($districts as $district)
                                                <option value="{{ $district->id }}" {{ $family->family_district_id == $district->id ? 'selected' : '' }}>{{ $district->name }}</option>
                                            @endforeach
                                        </select>
                                        @error('family_district_id')
                                            <span class="invalid-feedback" role="alert">
                                                {{ $message }}
                                            </span>
                                        @enderror
                                    </div>

                                    <div class="form-group mb-2">
                                        <input
                                            type="text"
                                            name="family_village"
                                            id="family_village"
                                            class="form-control @error('family_village') is-invalid @enderror"
                                            autocomplete="off"
                                            spellcheck="false"
                                            placeholder="Kelurahan"
                                            value="{{ $family->family_village }}"
                                        >
                                        @error('family_village')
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
                                                    name="family_street"
                                                    id="family_street"
                                                    class="form-control @error('family_street') is-invalid @enderror"
                                                    autocomplete="off"
                                                    spellcheck="false"
                                                    placeholder="Jalan"
                                                    value="{{ $family->family_street }}"
                                                >
                                                @error('family_street')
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
                                                    name="family_rt"
                                                    id="family_rt"
                                                    class="form-control @error('family_rt') is-invalid @enderror"
                                                    autocomplete="off"
                                                    spellcheck="false"
                                                    placeholder="RT"
                                                    value="{{ $family->family_rt }}"
                                                >
                                                @error('family_rt')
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
                                                    name="family_rw"
                                                    id="family_rw"
                                                    class="form-control @error('family_rw') is-invalid @enderror"
                                                    autocomplete="off"
                                                    spellcheck="false"
                                                    placeholder="RW"
                                                    value="{{ $family->family_rt }}"
                                                >
                                                @error('family_rw')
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
                                            name="family_sub_village"
                                            id="family_sub_village"
                                            class="form-control @error('family_sub_village') is-invalid @enderror"
                                            autocomplete="off"
                                            spellcheck="false"
                                            placeholder="Dusun"
                                            value="{{ $family->family_sub_village }}"
                                        >
                                        @error('family_sub_village')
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
                        <a href="{{ route('registrant.create.data.identity') }}" anim="ripple" class="btn tbr_btn tbr_btn-light tbr_btn-lg tbr_icon-left d-inline-flex">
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
                            </span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
@section('blockfoot')
    <script src="{{ asset('assets/js/input-number-strict.js') }}"></script>
    <script src="{{ asset('assets/js/registrant/save-data-to-session.js') }}"></script>
    <script src="{{ asset('assets/js/registrant/submit-data.js') }}"></script>
    <script src="{{ asset('assets/js/registrant/province.js') }}"></script>
    <script src="{{ asset('assets/js/registrant/regency.js') }}"></script>
    <script>
        initProvince('#family_province_id', '#family_regency_id', '#family_district_id');
        initRegency('#family_regency_id', '#family_district_id');
    </script>
    <script>
        $('.tbr_academic, .tbr_academic__registrant').addClass('nav-expanded');
        $('.tbr_academic__registrant_add').addClass('nav-active');
        $(".tbr_personal, .tbr_identity, .tbr_family").addClass('tbr_active');
    </script>
@endsection
