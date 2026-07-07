@extends('layouts.app')
@section('title', 'Tambah PSB')
@section('blockhead')
    <link rel="stylesheet" href="{{ asset('porto/vendor/summernote/summernote-bs4.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/wizard.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/dynamic-form.css') }}" />
@endsection
@section('content')
    @include('registrant.create.data.partials.page-header')

    <div class="row justify-content-center">
        <div class="col-xl-10 col-lg-10 col-md-12 col-sm-12 col-12">
            <div class="tbr_wizard">
                <form
                    action="{{ route('registrant.create.validateIdentityData') }}"
                    method="POST"
                    data-session-url="{{ route('registrant.create.saveIdentityDataToSession') }}"
                    id="main-form"
                    data-redirect="{{ route('registrant.create.data.family') }}"
                    autocomplete="off"
                >
                    @csrf

                    @include('registrant.create.data.partials.wizard')
                    <div class="tbr_wizard_body">

                        @if (getGroupAllDisable($setting_forms, 'identity data', [22, 29, 31, 34]))
                            <div class="alert tbr_alert-danger m-0" role="alert">
                                Kami belum membutuhkan data dibagian atau bidang ini. Silakan abaikan dan klik tombol selanjutnya.
                            </div>
                        @endif

                        {{-- Dynamic From --}}
                        @if (getInputStatus($setting_forms, 23))
                            <div class="form-group row">
                                <label class="col-lg-4 control-label text-lg-right m-0" for="weight">
                                    {{ getInputLabel($setting_forms, 23) }}
                                    <span class="help-block">{{ formInfoText($setting_forms, 23) }}</span>
                                </label>
                                <div class="col-lg-6">
                                    <div class="row">
                                        <div class="col-md-6 mb-2">
                                            <input
                                                type="number"
                                                min="1"
                                                name="weight"
                                                value="{{ $identity->weight }}"
                                                id="weight"
                                                class="form-control @error('weight') is-invalid @enderror"
                                                spellcheck="false"
                                                placeholder="Kg"
                                            >
                                        </div>
                                        <div class="col-md-6 mb-2">
                                            <input
                                                type="number"
                                                min="1"
                                                name="height"
                                                value="{{ $identity->height }}"
                                                id="height"
                                                class="form-control @error('height') is-invalid @enderror"
                                                spellcheck="false"
                                                placeholder="Cm"
                                            >
                                        </div>
                                    </div>
                                    @if ($errors->has('weight'))
                                        <span class="invalid-feedback" role="alert">
                                            {{ $errors->first('weight')}}
                                        </span>
                                    @elseif ($errors->has('height'))
                                        <span class="invalid-feedback" role="alert">
                                            {{ $errors->first('height')}}
                                        </span>
                                    @else
                                    @endif
                                </div>
                            </div>
                        @endif

                        {{-- Dynamic From --}}
                        @if (getInputStatus($setting_forms, 24))
                            <div class="form-group row">
                                <label class="col-lg-4 control-label text-lg-right m-0" for="blood_type">
                                    {{ getInputLabel($setting_forms, 24) }}
                                    <span class="help-block">{{ formInfoText($setting_forms, 24) }}</span>
                                </label>
                                <div class="col-lg-6">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <select
                                                name="blood_type"
                                                id="blood_type"
                                                class="form-control @error('blood_type') is-invalid @enderror"
                                                data-plugin-selectTwo
                                            >
                                                <option value="" title="Select" selected>Select</option>
                                                <option value="a" {{ $identity->blood_type == 'a' ? 'selected' : '' }}>A</option>
                                                <option value="ab" {{ $identity->blood_type == 'ab' ? 'selected' : '' }}>AB</option>
                                                <option value="b" {{ $identity->blood_type == 'b' ? 'selected' : '' }}>B</option>
                                                <option value="o" {{ $identity->blood_type == 'o' ? 'selected' : '' }}>O</option>
                                            </select>
                                            @error('blood_type')
                                                <span class="invalid-feedback" role="alert">
                                                    {{ $message }}
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif

                        {{-- Dynamic From --}}
                        @if (getInputStatus($setting_forms, 25))
                            <div class="form-group row">
                                <label class="col-lg-4 control-label text-lg-right m-0" for="visual_condition">
                                    {{ getInputLabel($setting_forms, 25) }}
                                    <span class="help-block">{{ formInfoText($setting_forms, 25) }}</span>
                                </label>
                                <div class="col-lg-6">
                                    <div class="mt-2">
                                        <div class="custom-control custom-radio custom-control-inline mr-4">
                                            <input type="radio" id="normal" name="visual_condition" class="custom-control-input" value="normal" {{ $identity->visual_condition != 'abnormal' ? 'checked' : '' }}>
                                            <label class="custom-control-label" for="normal">Normal</label>
                                        </div>
                                        <div class="custom-control custom-radio custom-control-inline">
                                            <input type="radio" id="abnormal" name="visual_condition" class="custom-control-input" value="abnormal" {{ $identity->visual_condition == 'abnormal' ? 'checked' : '' }}>
                                            <label class="custom-control-label" for="abnormal">Tidak Normal / Berkacamata</label>
                                        </div>
                                    </div>
                                    @error('visual_condition')
                                        <span class="invalid-feedback" role="alert">
                                            {{ $message }}
                                        </span>
                                    @enderror
                                </div>
                            </div>
                        @endif

                        {{-- Dynamic From --}}
                        @if (getInputStatus($setting_forms, 26))
                            <div class="form-group row">
                                <label class="col-lg-4 control-label text-lg-right m-0" for="hearing_condition">
                                    {{ getInputLabel($setting_forms, 26) }}
                                    <span class="help-block">{{ formInfoText($setting_forms, 26) }}</span>
                                </label>
                                <div class="col-lg-6">
                                    <div class="mt-2">
                                        <div class="custom-control custom-radio custom-control-inline mr-4">
                                            <input type="radio" id="hearing_normal" name="hearing_condition" class="custom-control-input" value="normal" {{ $identity->hearing_condition != 'abnormal' ? 'checked' : '' }}>
                                            <label class="custom-control-label" for="hearing_normal">Normal</label>
                                        </div>
                                        <div class="custom-control custom-radio custom-control-inline">
                                            <input type="radio" id="hearing_abnormal" name="hearing_condition" class="custom-control-input" value="abnormal" {{ $identity->hearing_condition == 'abnormal' ? 'checked' : '' }}>
                                            <label class="custom-control-label" for="hearing_abnormal">Kurang Peka Suara</label>
                                        </div>
                                    </div>
                                    @error('hearing_condition')
                                        <span class="invalid-feedback" role="alert">
                                            {{ $message }}
                                        </span>
                                    @enderror
                                </div>
                            </div>
                        @endif

                        {{-- Dynamic From --}}
                        @if (getInputStatus($setting_forms, 27))
                            <div class="form-group row">
                                <label class="col-lg-4 control-label text-lg-right m-0" for="immunization_given">
                                    {{ getInputLabel($setting_forms, 27) }}
                                    <span class="help-block">{{ formInfoText($setting_forms, 27) }}</span>
                                </label>
                                <div class="col-lg-6">
                                    <select
                                        name="immunization_given"
                                        id="immunization_given"
                                        class="form-control @error('immunization_given') is-invalid @enderror"
                                        data-plugin-selectTwo
                                    >
                                        <option value="" title="Select" selected>Select</option>
                                        <option value="complete" {{ $identity->immunization_given == 'complete' ? 'selected' : '' }}>Lengkap</option>
                                        <option value="incomplete" {{ $identity->immunization_given == 'incomplete' ? 'selected' : '' }}>Tidak Lengkap</option>
                                        <option value="not_at_all" {{ $identity->immunization_given == 'not_at_all' ? 'selected' : '' }}>Tidak Imunisasi</option>
                                    </select>
                                    @error('immunization_given')
                                        <span class="invalid-feedback" role="alert">
                                            {{ $message }}
                                        </span>
                                    @enderror
                                </div>
                            </div>
                        @endif

                        {{-- Dynamic Form --}}
                        @if (getInputStatus($setting_forms, 28))
                            <div class="row justify-content-center">
                                <div class="col-xl-10 col-lg-10 col-md-12 col-sm-12 col-12">
                                    <div class="text-center">
                                        <p class="mb-2">{{ getInputLabel($setting_forms, 28) }}</p>
                                    </div>
                                    <div class="tbr_disease_wrap">
                                        @forelse (Arr::wrap($identity->disease_name) as $index => $disease_name)
                                            @php
                                                $disease_status = $identity->disease_status[$index];
                                            @endphp
                                            <div class="tbr_disease_group" id='element_{{ $index }}'>
                                                <div class="form-group mb-1">
                                                    <input
                                                        type="text"
                                                        name="disease_name[]"
                                                        id="disease_name_{{ $index }}"
                                                        class="form-control @error("disease_name.{$index}") is-invalid @enderror"
                                                        spellcheck="false"
                                                        placeholder="Nama Penyakit"
                                                        value="{{ $disease_name }}"
                                                    >
                                                    @error("disease_name.{$index}")
                                                        <span class="invalid-feedback" role="alert">
                                                            {{ $message }}
                                                        </span>
                                                    @enderror
                                                </div>
                                                <div class="form-group">
                                                    <select
                                                        class="form-control @error("disease_status.{$index}") is-invalid @enderror"
                                                        id="disease_status_{{ $index }}"
                                                        name="disease_status[]"
                                                        placeholder=""
                                                        tabindex=""
                                                    >
                                                        <option selected value="">Select</option>
                                                        <option {{ $disease_status == 'sembuh' ? 'selected' : '' }} value="sembuh">Sembuh</option>
                                                        <option {{ $disease_status == 'masa perawatan' ? 'selected' : '' }} value="masa perawatan">Masa Perawatan</option>
                                                        <option {{ $disease_status == 'belum sembuh' ? 'selected' : '' }} value="belum sembuh">Belum Sembuh</option>
                                                    </select>
                                                    @error("disease_status.{$index}")
                                                        <span class="invalid-feedback" role="alert">
                                                            {{ $message }}
                                                        </span>
                                                    @enderror
                                                </div>
                                                <button type="button" anim="ripple" class="btn tbr_btn tbr_btn-light-danger {{ $loop->first ? 'tbr_disabled' : 'remove' }} p-0" id="{{ $loop->first ? '' : 'remove_' . $index }}">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
                                                        <g id="Layer_2" data-name="Layer 2" opacity="0.7">
                                                            <g id="close">
                                                                <rect id="Rectangle_1936" data-name="Rectangle 1936" width="24" height="24" transform="translate(24 24) rotate(180)" fill="#f64e60" opacity="0"/>
                                                                <path id="Path_751" data-name="Path 751" d="M13.41,12l4.3-4.29a1,1,0,1,0-1.42-1.42L12,10.59,7.71,6.29A1,1,0,0,0,6.29,7.71L10.59,12l-4.3,4.29a1,1,0,1,0,1.42,1.42L12,13.41l4.29,4.3a1,1,0,1,0,1.42-1.42Z" fill="#f64e60"/>
                                                            </g>
                                                        </g>
                                                    </svg>
                                                </button>
                                            </div>
                                        @empty
                                            <div class="tbr_disease_group" id='element_0'>
                                                <div class="form-group mb-1">
                                                    <input
                                                        type="text"
                                                        name="disease_name[]"
                                                        id="disease_name_0"
                                                        class="form-control @error("disease_name.0") is-invalid @enderror"
                                                        spellcheck="false"
                                                        placeholder="Nama Penyakit"
                                                        value=""
                                                    >
                                                    @error("disease_name.0")
                                                        <span class="invalid-feedback" role="alert">
                                                            {{ $message }}
                                                        </span>
                                                    @enderror
                                                </div>
                                                <div class="form-group">
                                                    <select
                                                        class="form-control @error("disease_status.0") is-invalid @enderror"
                                                        id="disease_status_0"
                                                        name="disease_status[]"
                                                        placeholder=""
                                                        tabindex=""
                                                    >
                                                        <option selected value="">Select</option>
                                                        <option value="sembuh">Sembuh</option>
                                                        <option value="masa perawatan">Masa Perawatan</option>
                                                        <option value="belum sembuh">Belum Sembuh</option>
                                                    </select>
                                                    @error("disease_status.0")
                                                        <span class="invalid-feedback" role="alert">
                                                            {{ $message }}
                                                        </span>
                                                    @enderror
                                                </div>
                                                <button type="button" anim="ripple" class="btn tbr_btn tbr_btn-light-danger tbr_disabled p-0" id="">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
                                                        <g id="Layer_2" data-name="Layer 2" opacity="0.7">
                                                            <g id="close">
                                                                <rect id="Rectangle_1936" data-name="Rectangle 1936" width="24" height="24" transform="translate(24 24) rotate(180)" fill="#f64e60" opacity="0"/>
                                                                <path id="Path_751" data-name="Path 751" d="M13.41,12l4.3-4.29a1,1,0,1,0-1.42-1.42L12,10.59,7.71,6.29A1,1,0,0,0,6.29,7.71L10.59,12l-4.3,4.29a1,1,0,1,0,1.42,1.42L12,13.41l4.29,4.3a1,1,0,1,0,1.42-1.42Z" fill="#f64e60"/>
                                                            </g>
                                                        </g>
                                                    </svg>
                                                </button>
                                            </div>
                                        @endforelse
                                    </div>
                                    <div class="text-center pt-2">
                                        <button type="button" anim="ripple" class="btn tbr_btn tbr_btn-light-secondary d-inline-block tbr_add_disease">Tambah Penyakit</button>
                                    </div>
                                </div>
                            </div>
                        @endif

                        @if (lineVisible($setting_forms, 23, 28) &&
                            (getInputStatus($setting_forms, 30) || lineVisible($setting_forms, 32, 33) || getInputStatus($setting_forms, 35))
                        )
                            <hr class="tbr_divider_solid">
                        @endif

                        {{-- Dynamic Form --}}
                        @if (getInputStatus($setting_forms, 30))
                            <div class="row no-gutters justify-content-center">
                                <div class="col-xl-10 col-lg-10 col-md-12 col-sm-12 col-12">
                                    <div class="text-center">
                                        <p class="mb-2">{{ getInputLabel($setting_forms, 29) }}</p>
                                    </div>
                                    <div class="form-group mb-0">
                                        <textarea
                                            class="summernote d-none"
                                            id="learning_achievment"
                                            name="learning_achievment"
                                        >{!! $identity->learning_achievment !!}</textarea>
                                        @error('learning_achievment')
                                            <span class="invalid-feedback" role="alert">
                                                {{ $message }}
                                            </span>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        @endif

                        @if (getInputStatus($setting_forms, 30) &&
                            (lineVisible($setting_forms, 32, 33) || getInputStatus($setting_forms, 35))
                        )
                            <hr class="tbr_divider_solid">
                        @endif

                        {{-- Dynamic From --}}
                        @if (getInputStatus($setting_forms, 32))
                            <div class="form-group row">
                                <label class="col-lg-4 control-label text-lg-right m-0" for="reading">
                                    {{ getInputLabel($setting_forms, 32) }}
                                    <span class="help-block">{{ formInfoText($setting_forms, 32) }}</span>
                                </label>
                                <div class="col-lg-6">
                                    <div class="mt-2 pb-2">
                                        <div class="custom-control custom-radio custom-control-inline mr-4">
                                            <input type="radio" id="jilid" name="reading" class="custom-control-input" value="jilid" {{ $identity->reading != 'quran' ? 'checked' : '' }}>
                                            <label class="custom-control-label" for="jilid">Jilid</label>
                                        </div>
                                        <div class="custom-control custom-radio custom-control-inline">
                                            <input type="radio" id="quran" name="reading" class="custom-control-input" value="quran" {{ $identity->reading == 'quran' ? 'checked' : '' }}>
                                            <label class="custom-control-label" for="quran">Baca Al-Qur'an</label>
                                        </div>
                                    </div>
                                    @error('reading')
                                        <span class="invalid-feedback" role="alert">
                                            {{ $message }}
                                        </span>
                                    @enderror
                                    <div id="toHide-1" class="toHide" style="{{ $identity->reading != 'jilid' ? 'display:none' : '' }}">
                                        <input
                                            type="text"
                                            name="jilid_chapter"
                                            id="jilid_chapter"
                                            class="form-control @error('jilid_chapter') is-invalid @enderror"
                                            spellcheck="false"
                                            placeholder="Sudah jilid berapa?"
                                            value="{{ $identity->jilid_chapter }}"
                                        >
                                        @error('jilid_chapter')
                                            <span class="invalid-feedback" role="alert">
                                                {{ $message }}
                                            </span>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        @endif

                        {{-- Dynamic From --}}
                        @if (getInputStatus($setting_forms, 33))
                            <div class="form-group row">
                                <label class="col-lg-4 control-label text-lg-right m-0" for="quran_memorizing">
                                    {{ getInputLabel($setting_forms, 33) }}
                                    <span class="help-block">{{ formInfoText($setting_forms, 33) }}</span>
                                </label>
                                <div class="col-lg-7">
                                    <textarea
                                        name="quran_memorizing"
                                        id="quran_memorizing"
                                        class="form-control tbr_disables_resizing @error('quran_memorizing') is-invalid @enderror"
                                        spellcheck="false"
                                        placeholder="Contoh : Juz 29, 30, Surat Al Waqi’ah s.d. An-Naas"
                                        rows="3"
                                    >{!! $identity->quran_memorizing !!}</textarea>
                                    @error('quran_memorizing')
                                        <span class="invalid-feedback" role="alert">
                                            {{ $message }}
                                        </span>
                                    @enderror
                                </div>
                            </div>
                        @endif

                        @if (lineVisible($setting_forms, 32, 33) && getInputStatus($setting_forms, 35))
                            <hr class="tbr_divider_solid">
                        @endif

                        {{-- Dynamic Form --}}
                        @if (getInputStatus($setting_forms, 35))
                            <div class="row no-gutters justify-content-center">
                                <div class="col-xl-10 col-lg-10 col-md-12 col-sm-12 col-12">
                                    <div class="text-center">
                                        <p class="mb-2">{{ getInputLabel($setting_forms, 34) }}</p>
                                    </div>
                                    <div class="form-group mb-0">
                                        <textarea
                                            class="summernote d-none"
                                            id="gift"
                                            name="gift"
                                        >{{ $identity->gift }}</textarea>
                                        @error('gift')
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
                        <a href="{{ route('registrant.create.data.personal') }}" anim="ripple" class="btn tbr_btn tbr_btn-light tbr_btn-lg tbr_icon-left d-inline-flex">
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
    <script src="{{ asset('porto/vendor/summernote/summernote.min.js') }}"></script>
    <script src="{{ asset('porto/vendor/summernote/lang/summernote-id-ID.min.js') }}"></script>
    <script src="{{ asset('assets/js/registrant/create-general.js') }}"></script>
    <script src="{{ asset('assets/js/registrant/create-disease-history.js') }}"></script>
    <script src="{{ asset('assets/js/registrant/save-data-to-session.js') }}"></script>
    <script src="{{ asset('assets/js/registrant/submit-data.js') }}"></script>
    <script>
        $('.tbr_academic, .tbr_academic__registrant').addClass('nav-expanded');
        $('.tbr_academic__registrant_add').addClass('nav-active');
        $(".tbr_personal, .tbr_identity").addClass('tbr_active');
    </script>
@endsection