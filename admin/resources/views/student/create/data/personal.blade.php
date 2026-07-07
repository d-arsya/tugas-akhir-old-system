@extends('layouts.app')
@section('title', 'Tambah Santri')
@section('blockhead')
    <link
        rel="stylesheet"
        href="{{ asset('assets/css/wizard.css') }}"
    />
    <link
        rel="stylesheet"
        href="{{ asset('porto/vendor/bootstrap-datepicker/css/bootstrap-datepicker3.css') }}"
    >
@endsection
@section('content')
    @include('student.create.data.partials.page-header')

    <div class="row justify-content-center">
        <div class="col-xl-10 col-lg-10 col-md-12 col-sm-12 col-12">
            <div class="tbr_wizard">
                <form
                    action="{{ route('student.create.validatePersonalData') }}"
                    method="POST"
                    id="main-form"
                    data-session-url="{{ route('student.create.savePersonalDataToSession') }}"
                    data-redirect={{ route('student.create.data.identity') }}
                    autocomplete="off"
                >
                    @csrf
                    @include('student.create.data.partials.wizard')
                    <div class="tbr_wizard_body">

                        <div class="form-group row">
                            <label
                                class="col-lg-4 control-label text-lg-right m-0"
                                for="academic_year"
                            >
                                Tahun Ajaran yang Dipilih
                                <span class="help-block">required</span>
                            </label>
                            <div class="col-lg-6">
                                <input
                                    type="hidden"
                                    name="academic_year_id"
                                    value="{{ $personal_data->academic_year_id }}"
                                >
                                <select
                                    name="academic_year_id"
                                    id="academic_year_id"
                                    class="form-control @error('academic_year_id') is-invalid @enderror"
                                    data-plugin-selectTwo
                                    {{ $personal_data->disabled ? 'disabled' : '' }}
                                >
                                    <option
                                        value=""
                                        title="Select"
                                        selected
                                    >Select</option>
                                    @foreach ($academic_years as $academic_year)
                                        <option
                                            value="{{ $academic_year->id }}"
                                            {{ $personal_data->academic_year_id == $academic_year->id ? 'selected' : '' }}
                                        >{{ $academic_year->year }}</option>
                                    @endforeach
                                </select>
                                @error('academic_year_id')
                                    <span
                                        class="invalid-feedback"
                                        role="alert"
                                    >
                                        {{ $message }}
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group row">
                            <label
                                class="col-lg-4 control-label text-lg-right m-0"
                                for="grade"
                            >
                                Kelas
                                <span class="help-block">required</span>
                            </label>
                            <div class="col-lg-6">
                                <input
                                    type="hidden"
                                    name="grade"
                                    value="{{ $personal_data->grade }}"
                                >
                                <select
                                    name="grade"
                                    id="grade"
                                    class="form-control @error('grade') is-invalid @enderror"
                                    data-plugin-selectTwo
                                    {{ $personal_data->disabled ? 'disabled' : '' }}
                                >
                                    <option
                                        value=""
                                        title="Select"
                                        selected
                                    >Select</option>
                                    @foreach ($grades as $grade)
                                        <option
                                            value="{{ $grade->label }}"
                                            {{ $personal_data->grade == $grade->label ? 'selected' : '' }}
                                        >{{ $grade->label }}</option>
                                    @endforeach
                                </select>
                                @error('grade')
                                    <span
                                        class="invalid-feedback"
                                        role="alert"
                                    >
                                        {{ $message }}
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group row">
                            <label
                                class="col-lg-4 control-label text-lg-right m-0"
                                for="sub_grade"
                            >
                                Subkelas
                                <span class="help-block">optional</span>
                            </label>
                            <div class="col-lg-6">
                                <select
                                    name="sub_grade"
                                    id="sub_grade"
                                    class="form-control @error('sub_grade') is-invalid @enderror"
                                    data-plugin-selectTwo
                                >
                                    <option
                                        value="undefined"
                                        title="Select"
                                        selected
                                    >Undefined</option>
                                    @foreach ($sub_grades as $sub_grade)
                                        <option
                                            value="{{ $sub_grade->label }}"
                                            {{ $personal_data->sub_grade == $sub_grade->label ? 'selected' : '' }}
                                        >{{ $sub_grade->label }}</option>
                                    @endforeach
                                </select>
                                @error('sub_grade')
                                    <span
                                        class="invalid-feedback"
                                        role="alert"
                                    >
                                        {{ $message }}
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group row">
                            <label
                                class="col-lg-4 control-label text-lg-right m-0"
                                for="level_id"
                            >
                                Pilih Jenjang
                                <span class="help-block">required</span>
                            </label>
                            <div class="col-lg-6">
                                <input
                                    type="hidden"
                                    name="level_id"
                                    value="{{ $personal_data->level_id }}"
                                >
                                <select
                                    name="level_id"
                                    id="level_id"
                                    class="form-control @error('level_id') is-invalid @enderror"
                                    data-plugin-selectTwo
                                    disabled
                                >
                                    <option
                                        value=""
                                        title="Select"
                                        selected
                                    >Select</option>
                                    @foreach ($levels as $level)
                                        <option
                                            value="{{ $level->id }}"
                                            {{ $personal_data->level_id == $level->id ? 'selected' : '' }}
                                        >{{ $level->name }}</option>
                                    @endforeach
                                </select>
                                @error('level_id')
                                    <span
                                        class="invalid-feedback"
                                        role="alert"
                                    >
                                        {{ $message }}
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group row">
                            <label
                                class="col-lg-4 control-label text-lg-right m-0"
                                for="source"
                            >
                                Sumber
                                <span class="help-block">required</span>
                            </label>
                            <div class="col-lg-6">
                                <select
                                    name="source"
                                    id="source"
                                    class="form-control @error('source') is-invalid @enderror"
                                    data-plugin-selectTwo
                                >
                                    <option
                                        value=""
                                        title="Select"
                                        selected
                                    >Select</option>
                                    <option
                                        {{ $personal_data->source == 'pendaftaran' ? 'selected' : '' }}
                                        value="pendaftaran"
                                    >Pendaftaran</option>
                                    <option
                                        {{ $personal_data->source == 'santri lama' ? 'selected' : '' }}
                                        value="santri lama"
                                    >Santri Lama</option>
                                    <option
                                        {{ $personal_data->source == 'mutasi' ? 'selected' : '' }}
                                        value="mutasi"
                                    >Mutasi</option>
                                </select>
                                @error('source')
                                    <span
                                        class="invalid-feedback"
                                        role="alert"
                                    >
                                        {{ $message }}
                                    </span>
                                @enderror
                            </div>
                        </div>

                        @if (lineVisible($setting_forms, 1, 21))
                            <hr class="tbr_divider_solid">
                        @endif

                        <div class="form-group row">
                            <label class="col-lg-4 control-label text-lg-right m-0" for="nis">
                                NISP
                                <span class="help-block">Optional</span>
                            </label>
                            <div class="col-lg-6">
                                <input
                                    type="number"
                                    name="nis"
                                    id="nis"
                                    class="form-control @error('nis') is-invalid @enderror"
                                    autocomplete="off"
                                    spellcheck="false"
                                    value="{{ $personal_data->nis }}"
                                >
                                <span class="input-block">Nomor induk harus berupa angka dan bersifat unik.</span>
                                @error('nis')
                                    <span
                                        class="invalid-feedback"
                                        role="alert"
                                    >
                                        {{ $message }}
                                    </span>
                                @enderror
                            </div>
                        </div>

                        {{-- Dynamic From --}}
                        @if (getInputStatus($setting_forms, 1))
                            <div class="form-group row">
                                <label
                                    class="col-lg-4 control-label text-lg-right m-0"
                                    for="fullname"
                                >
                                    {{ getInputLabel($setting_forms, 1) }}
                                    <span class="help-block">{{ formInfoText($setting_forms, 1) }}</span>
                                </label>
                                <div class="col-lg-6">
                                    <input
                                        type="text"
                                        name="fullname"
                                        id="fullname"
                                        class="form-control @error('fullname') is-invalid @enderror"
                                        spellcheck="false"
                                        value="{{ $personal_data->fullname }}"
                                    >
                                    @error('fullname')
                                        <span
                                            class="invalid-feedback"
                                            role="alert"
                                        >
                                            {{ $message }}
                                        </span>
                                    @enderror
                                </div>
                            </div>
                        @endif

                        {{-- Dynamic From --}}
                        @if (getInputStatus($setting_forms, 2))
                            <div class="form-group row">
                                <label
                                    class="col-lg-4 control-label text-lg-right m-0"
                                    for="shortname"
                                >
                                    {{ getInputLabel($setting_forms, 2) }}
                                    <span class="help-block">{{ formInfoText($setting_forms, 2) }}</span>
                                </label>
                                <div class="col-lg-6">
                                    <input
                                        type="text"
                                        name="shortname"
                                        id="shortname"
                                        class="form-control @error('shortname') is-invalid @enderror"
                                        spellcheck="false"
                                        value="{{ $personal_data->shortname }}"
                                    >
                                    @error('shortname')
                                        <span
                                            class="invalid-feedback"
                                            role="alert"
                                        >
                                            {{ $message }}
                                        </span>
                                    @enderror
                                </div>
                            </div>
                        @endif

                        {{-- Dynamic From --}}
                        @if (getInputStatus($setting_forms, 3))
                            <div class="form-group row">
                                <label
                                    class="col-lg-4 control-label text-lg-right m-0"
                                    for="religion"
                                >
                                    {{ getInputLabel($setting_forms, 3) }}
                                    <span class="help-block">{{ formInfoText($setting_forms, 3) }}</span>
                                </label>
                                <div class="col-lg-6">
                                    <select
                                        name="religion"
                                        id="religion"
                                        class="form-control form-control @error('religion') is-invalid @enderror"
                                        data-plugin-selectTwo
                                    >
                                        <option
                                            value=""
                                            title="Select"
                                            selected
                                        >Select</option>
                                        <option
                                            value="islam"
                                            {{ $personal_data->religion == 'islam' ? 'selected' : '' }}
                                        >Islam</option>
                                        <option
                                            value="kristen"
                                            {{ $personal_data->religion == 'kristen' ? 'selected' : '' }}
                                        >Kristen</option>
                                        <option
                                            value="katolik"
                                            {{ $personal_data->religion == 'katolik' ? 'selected' : '' }}
                                        >Katolik</option>
                                        <option
                                            value="hindu"
                                            {{ $personal_data->religion == 'hindu' ? 'selected' : '' }}
                                        >Hindu</option>
                                        <option
                                            value="buddha"
                                            {{ $personal_data->religion == 'buddha' ? 'selected' : '' }}
                                        >Buddha</option>
                                        <option
                                            value="konghucu"
                                            {{ $personal_data->religion == 'konghucu' ? 'selected' : '' }}
                                        >Konghucu</option>
                                    </select>
                                    @error('religion')
                                        <span
                                            class="invalid-feedback"
                                            role="alert"
                                        >
                                            {{ $message }}
                                        </span>
                                    @enderror
                                </div>
                            </div>
                        @endif

                        {{-- Dynamic From --}}
                        @if (getInputStatus($setting_forms, 4))
                            <div class="form-group row">
                                <label
                                    class="col-lg-4 control-label text-lg-right m-0"
                                    for="gender"
                                >
                                    {{ getInputLabel($setting_forms, 4) }}
                                    <span class="help-block">{{ formInfoText($setting_forms, 4) }}</span>
                                </label>
                                <div class="col-lg-6">
                                    <div class="mt-2">
                                        <div class="custom-control custom-radio custom-control-inline mr-4">
                                            <input
                                                type="radio"
                                                id="male"
                                                name="gender"
                                                class="custom-control-input"
                                                value="male"
                                                {{ $personal_data->gender != 'female' ? 'checked' : '' }}
                                            >
                                            <label
                                                class="custom-control-label"
                                                for="male"
                                            >Laki - Laki</label>
                                        </div>
                                        <div class="custom-control custom-radio custom-control-inline">
                                            <input
                                                type="radio"
                                                id="female"
                                                name="gender"
                                                class="custom-control-input"
                                                value="female"
                                                {{ $personal_data->gender == 'female' ? 'checked' : '' }}
                                            >
                                            <label
                                                class="custom-control-label"
                                                for="female"
                                            >Perempuan</label>
                                        </div>
                                        @error('gender')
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
                        @endif

                        {{-- Dynamic From --}}
                        @if (getInputStatus($setting_forms, 5))
                            <div class="form-group row">
                                <label
                                    class="col-lg-4 control-label text-lg-right m-0"
                                    for="place_of_birth"
                                >
                                    {{ getInputLabel($setting_forms, 5) }}
                                    <span class="help-block">{{ formInfoText($setting_forms, 5) }}</span>
                                </label>
                                <div class="col-lg-6">
                                    <input
                                        type="text"
                                        name="place_of_birth"
                                        id="place_of_birth"
                                        class="form-control @error('place_of_birth') is-invalid @enderror"
                                        spellcheck="false"
                                        value="{{ $personal_data->place_of_birth }}"
                                    >
                                    @error('place_of_birth')
                                        <span
                                            class="invalid-feedback"
                                            role="alert"
                                        >
                                            {{ $message }}
                                        </span>
                                    @enderror
                                </div>
                            </div>
                        @endif

                        {{-- Dynamic From --}}
                        @if (getInputStatus($setting_forms, 6))
                            <div class="form-group row">
                                <label
                                    class="col-lg-4 control-label text-lg-right m-0"
                                    for="date_of_birth"
                                >
                                    {{ getInputLabel($setting_forms, 6) }}
                                    <span class="help-block">{{ formInfoText($setting_forms, 6) }}</span>
                                </label>
                                <div class="col-lg-6">
                                    <div class="input-group tbr_fix_ig">
                                        <input
                                            type="text"
                                            name="date_of_birth"
                                            id="date_of_birth"
                                            class="form-control @error('date_of_birth') is-invalid @enderror datepicker"
                                            spellcheck="false"
                                            value="{{ $personal_data->date_of_birth }}"
                                            autocomplete="off"
                                            data-plugin-datepicker
                                        >
                                        <div class="input-group-append p-0">
                                            <svg
                                                xmlns="http://www.w3.org/2000/svg"
                                                width="24"
                                                height="24"
                                                viewBox="0 0 24 24"
                                            >
                                                <g
                                                    id="Layer_2"
                                                    data-name="Layer 2"
                                                    opacity="0.5"
                                                >
                                                    <g id="calendar">
                                                        <rect
                                                            id="Rectangle_2009"
                                                            data-name="Rectangle 2009"
                                                            width="24"
                                                            height="24"
                                                            fill="#abb4be"
                                                            opacity="0"
                                                        />
                                                        <path
                                                            id="Path_757"
                                                            data-name="Path 757"
                                                            d="M18,4H17V3a1,1,0,0,0-2,0V4H9V3A1,1,0,0,0,7,3V4H6A3,3,0,0,0,3,7V19a3,3,0,0,0,3,3H18a3,3,0,0,0,3-3V7a3,3,0,0,0-3-3ZM6,6H7V7A1,1,0,0,0,9,7V6h6V7a1,1,0,0,0,2,0V6h1a1,1,0,0,1,1,1v4H5V7A1,1,0,0,1,6,6ZM18,20H6a1,1,0,0,1-1-1V13H19v6A1,1,0,0,1,18,20Z"
                                                            fill="#abb4be"
                                                        />
                                                        <circle
                                                            id="Ellipse_260"
                                                            data-name="Ellipse 260"
                                                            cx="1"
                                                            cy="1"
                                                            r="1"
                                                            transform="translate(7 15)"
                                                            fill="#abb4be"
                                                        />
                                                        <path
                                                            id="Path_758"
                                                            data-name="Path 758"
                                                            d="M16,15H12a1,1,0,0,0,0,2h4a1,1,0,0,0,0-2Z"
                                                            fill="#abb4be"
                                                        />
                                                    </g>
                                                </g>
                                            </svg>
                                        </div>
                                        @error('date_of_birth')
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
                        @endif

                        {{-- Dynamic From --}}
                        @if (getInputStatus($setting_forms, 7))
                            <div class="form-group row">
                                <label
                                    class="col-lg-4 control-label text-lg-right m-0"
                                    for="nationality"
                                >
                                    {{ getInputLabel($setting_forms, 7) }}
                                    <span class="help-block">{{ formInfoText($setting_forms, 7) }}</span>
                                </label>
                                <div class="col-lg-6">
                                    <div class="mt-2">
                                        <div class="custom-control custom-radio custom-control-inline mr-4">
                                            <input
                                                type="radio"
                                                id="wni"
                                                name="nationality"
                                                class="custom-control-input"
                                                value="wni"
                                                {{ $personal_data->nationality != 'wna' ? 'checked' : '' }}
                                            >
                                            <label
                                                class="custom-control-label"
                                                for="wni"
                                            >WNI</label>
                                        </div>
                                        <div class="custom-control custom-radio custom-control-inline">
                                            <input
                                                type="radio"
                                                id="wna"
                                                name="nationality"
                                                class="custom-control-input"
                                                value="wna"
                                                {{ $personal_data->nationality == 'wna' ? 'checked' : '' }}
                                            >
                                            <label
                                                class="custom-control-label"
                                                for="wna"
                                            >WNA</label>
                                        </div>
                                    </div>
                                    @error('nationality')
                                        <span
                                            class="invalid-feedback"
                                            role="alert"
                                        >
                                            {{ $message }}
                                        </span>
                                    @enderror
                                </div>
                            </div>
                        @endif

                        {{-- Dynamic From --}}
                        @if (getInputStatus($setting_forms, 8))
                            <div class="form-group row">
                                <label
                                    class="col-lg-4 control-label text-lg-right m-0"
                                    for="live_with"
                                >
                                    {{ getInputLabel($setting_forms, 8) }}
                                    <span class="help-block">{{ formInfoText($setting_forms, 8) }}</span>
                                </label>
                                <div class="col-lg-6">
                                    <div class="mt-2">
                                        <div class="custom-control custom-radio custom-control-inline mr-4">
                                            <input
                                                type="radio"
                                                id="parent"
                                                name="live_with"
                                                class="custom-control-input"
                                                value="parent"
                                                {{ $personal_data->live_with != 'guardian' ? 'checked' : '' }}
                                            >
                                            <label
                                                class="custom-control-label"
                                                for="parent"
                                            >Orang Tua</label>
                                        </div>
                                        <div class="custom-control custom-radio custom-control-inline">
                                            <input
                                                type="radio"
                                                id="guardian"
                                                name="live_with"
                                                class="custom-control-input"
                                                value="guardian"
                                                {{ $personal_data->live_with == 'guardian' ? 'checked' : '' }}
                                            >
                                            <label
                                                class="custom-control-label"
                                                for="guardian"
                                            >Wali</label>
                                        </div>
                                    </div>
                                    @error('live_with')
                                        <span
                                            class="invalid-feedback"
                                            role="alert"
                                        >
                                            {{ $message }}
                                        </span>
                                    @enderror
                                </div>
                            </div>
                        @endif

                        {{-- Dynamic From --}}
                        @if (getInputStatus($setting_forms, 9))
                            <div class="form-group row">
                                <label
                                    class="col-lg-4 control-label text-lg-right m-0"
                                    for="sibling_order"
                                >
                                    {{ getInputLabel($setting_forms, 9) }}
                                    <span class="help-block">{{ formInfoText($setting_forms, 9) }}</span>
                                </label>
                                <div class="col-lg-6">
                                    <div class="row">
                                        <div class="col-xl-5 col-lg-5 col-md-6 col-6 mb-2 mb-2">
                                            <input
                                                type="number"
                                                min="1"
                                                name="sibling_order"
                                                id="sibling_order"
                                                class="form-control @error('sibling_order') is-invalid @enderror"
                                                spellcheck="false"
                                                placeholder="Ke"
                                                value="{{ $personal_data->sibling_order }}"
                                                onkeypress="return isNumberKey(event)"
                                            >
                                        </div>
                                        <div class="col-xl-5 col-lg-5 col-md-6 col-6 mb-2 mb-2">
                                            <input
                                                type="number"
                                                min="1"
                                                name="number_of_sibling"
                                                id="number_of_sibling"
                                                class="form-control @error('number_of_sibling') is-invalid @enderror"
                                                spellcheck="false"
                                                placeholder="Dari"
                                                value="{{ $personal_data->number_of_sibling }}"
                                                onkeypress="return isNumberKey(event)"
                                            >
                                        </div>
                                    </div>
                                    @if ($errors->has('sibling_order'))
                                        <span
                                            class="invalid-feedback"
                                            role="alert"
                                        >
                                            {{ $errors->first('sibling_order') }}
                                        </span>
                                    @elseif ($errors->has('number_of_sibling'))
                                        <span
                                            class="invalid-feedback"
                                            role="alert"
                                        >
                                            {{ $errors->first('number_of_sibling') }}
                                        </span>
                                    @else
                                    @endif
                                </div>
                            </div>
                        @endif

                        {{-- Dynamic From --}}
                        @if (getInputStatus($setting_forms, 10))
                            <div class="form-group row">
                                <label
                                    class="col-lg-4 control-label text-lg-right m-0"
                                    for="parent_status"
                                >
                                    {{ getInputLabel($setting_forms, 10) }}
                                    <span class="help-block">{{ formInfoText($setting_forms, 10) }}</span>
                                </label>
                                <div class="col-lg-6">
                                    <select
                                        name="parent_status"
                                        id="parent_status"
                                        class="form-control form-control @error('parent_status') is-invalid @enderror"
                                        value="{{ $personal_data->place_of_birth }}"
                                        data-plugin-selectTwo
                                    >
                                        <option
                                            value=""
                                            title="Select"
                                            selected
                                        >Select</option>
                                        <option
                                            value="father&mother"
                                            {{ $personal_data->parent_status == 'father&mother' ? 'selected' : '' }}
                                        >Ayah & Ibu</option>
                                        <option
                                            value="fatherless"
                                            {{ $personal_data->parent_status == 'fatherless' ? 'selected' : '' }}
                                        >Yatim</option>
                                        <option
                                            value="motherless"
                                            {{ $personal_data->parent_status == 'motherless' ? 'selected' : '' }}
                                        >Piatu</option>
                                        <option
                                            value="orphan"
                                            {{ $personal_data->parent_status == 'orphan' ? 'selected' : '' }}
                                        >Yatim Piatu</option>
                                    </select>
                                    @error('parent_status')
                                        <span
                                            class="invalid-feedback"
                                            role="alert"
                                        >
                                            {{ $message }}
                                        </span>
                                    @enderror
                                </div>
                            </div>
                        @endif

                        {{-- Dynamic From --}}
                        @if (getInputStatus($setting_forms, 11))
                            <div class="form-group row">
                                <label
                                    class="col-lg-4 control-label text-lg-right m-0"
                                    for="child_status"
                                >
                                    {{ getInputLabel($setting_forms, 11) }}
                                    <span class="help-block">{{ formInfoText($setting_forms, 11) }}</span>
                                </label>
                                <div class="col-lg-6">
                                    <select
                                        name="child_status"
                                        id="child_status"
                                        class="form-control form-control @error('child_status') is-invalid @enderror"
                                        data-plugin-selectTwo
                                    >
                                        <option
                                            value=""
                                            title="Select"
                                            selected
                                        >Select</option>
                                        <option
                                            value="biological_child"
                                            {{ $personal_data->child_status == 'biological_child' ? 'selected' : '' }}
                                        >Anak Kandung</option>
                                        <option
                                            value="step_child"
                                            {{ $personal_data->child_status == 'step_child' ? 'selected' : '' }}
                                        >Anak Tiri</option>
                                        <option
                                            value="adopted_child"
                                            {{ $personal_data->child_status == 'adopted_child' ? 'selected' : '' }}
                                        >Anak Angkat</option>
                                    </select>
                                    @error('child_status')
                                        <span
                                            class="invalid-feedback"
                                            role="alert"
                                        >
                                            {{ $message }}
                                        </span>
                                    @enderror
                                </div>
                            </div>
                        @endif

                        {{-- Dynamic From --}}
                        @if (getInputStatus($setting_forms, 12))
                            <div class="form-group row">
                                <label
                                    class="col-lg-4 control-label text-lg-right m-0"
                                    for="phone"
                                >
                                    {{ getInputLabel($setting_forms, 12) }}
                                    <span class="help-block">{{ formInfoText($setting_forms, 12) }}</span>
                                </label>
                                <div class="col-lg-6">
                                    <div class="input-group tbr_fix_ig">
                                        <div class="input-group-prepend tbr_text-grey">62</div>
                                        <input
                                            type="number"
                                            min="1"
                                            name="phone"
                                            id="phone"
                                            class="form-control @error('phone') is-invalid @enderror"
                                            spellcheck="false"
                                            value="{{ $personal_data->phone }}"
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
                        @endif

                        {{-- Dynamic From --}}
                        @if (getInputStatus($setting_forms, 13))
                            <div class="form-group row">
                                <label
                                    class="col-lg-4 control-label text-lg-right m-0"
                                    for="province_id"
                                >
                                    {{ getInputLabel($setting_forms, 13) }}
                                    <span class="help-block">{{ formInfoText($setting_forms, 13) }}</span>
                                </label>
                                <div class="col-lg-6">
                                    <div class="form-group mb-2">
                                        <select
                                            name="province_id"
                                            id="province_id"
                                            class="form-control @error('province_id') is-invalid @enderror"
                                            data-plugin-selectTwo
                                        >
                                            <option
                                                value=""
                                                title="Select"
                                                selected
                                            >Provinsi</option>
                                            @foreach ($provinces as $province)
                                                <option
                                                    value="{{ $province->id }}"
                                                    {{ $personal_data->province_id == $province->id ? 'selected' : '' }}
                                                >{{ $province->name }}</option>
                                            @endforeach
                                        </select>
                                        @error('province_id')
                                            <span
                                                class="invalid-feedback"
                                                role="alert"
                                            >
                                                {{ $message }}
                                            </span>
                                        @enderror
                                    </div>

                                    <div class="form-group mb-2">
                                        <select
                                            name="regency_id"
                                            id="regency_id"
                                            class="form-control @error('regency_id') is-invalid @enderror"
                                            data-plugin-selectTwo
                                        >
                                            <option
                                                value=""
                                                title="Select"
                                                selected
                                            >Kabupaten</option>
                                            @foreach ($regencies as $regency)
                                                <option
                                                    value="{{ $regency->id }}"
                                                    {{ $personal_data->regency_id == $regency->id ? 'selected' : '' }}
                                                >{{ $regency->name }}</option>
                                            @endforeach
                                        </select>
                                        @error('regency_id')
                                            <span
                                                class="invalid-feedback"
                                                role="alert"
                                            >
                                                {{ $message }}
                                            </span>
                                        @enderror
                                    </div>

                                    <div class="form-group mb-2">
                                        <select
                                            name="district_id"
                                            id="district_id"
                                            class="form-control @error('district_id') is-invalid @enderror"
                                            data-plugin-selectTwo
                                        >
                                            <option
                                                value=""
                                                title="Select"
                                                selected
                                            >Kecamatan</option>
                                            @foreach ($districts as $district)
                                                <option
                                                    value="{{ $district->id }}"
                                                    {{ $personal_data->district_id == $district->id ? 'selected' : '' }}
                                                >{{ $district->name }}</option>
                                            @endforeach
                                        </select>
                                        @error('district_id')
                                            <span
                                                class="invalid-feedback"
                                                role="alert"
                                            >
                                                {{ $message }}
                                            </span>
                                        @enderror
                                    </div>

                                    <div class="form-group mb-2">
                                        <input
                                            type="text"
                                            name="village"
                                            id="village"
                                            class="form-control form-control @error('village') is-invalid @enderror"
                                            autocomplete="off"
                                            spellcheck="false"
                                            placeholder="Kelurahan"
                                            value="{{ $personal_data->village }}"
                                        >
                                        @error('village')
                                            <span
                                                class="invalid-feedback"
                                                role="alert"
                                            >
                                                {{ $message }}
                                            </span>
                                        @enderror
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group mb-2">
                                                <input
                                                    type="text"
                                                    name="street"
                                                    id="street"
                                                    class="form-control form-control @error('street') is-invalid @enderror"
                                                    autocomplete="off"
                                                    spellcheck="false"
                                                    placeholder="Jalan"
                                                    value="{{ $personal_data->street }}"
                                                >
                                                @error('street')
                                                    <span
                                                        class="invalid-feedback"
                                                        role="alert"
                                                    >
                                                        {{ $message }}
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group mb-2">
                                                <input
                                                    type="text"
                                                    name="rt"
                                                    id="rt"
                                                    class="form-control form-control @error('rt') is-invalid @enderror"
                                                    autocomplete="off"
                                                    spellcheck="false"
                                                    placeholder="RT"
                                                    value="{{ $personal_data->rt }}"
                                                >
                                                @error('rt')
                                                    <span
                                                        class="invalid-feedback"
                                                        role="alert"
                                                    >
                                                        {{ $message }}
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group mb-2">
                                                <input
                                                    type="text"
                                                    name="rw"
                                                    id="rw"
                                                    class="form-control form-control @error('rw') is-invalid @enderror"
                                                    autocomplete="off"
                                                    spellcheck="false"
                                                    placeholder="RW"
                                                    value="{{ $personal_data->rw }}"
                                                >
                                                @error('rw')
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

                                    <div class="form-group">
                                        <input
                                            type="text"
                                            name="sub_village"
                                            id="sub_village"
                                            class="form-control form-control @error('sub_village') is-invalid @enderror"
                                            autocomplete="off"
                                            spellcheck="false"
                                            placeholder="Dusun"
                                            value="{{ $personal_data->sub_village }}"
                                        >
                                        @error('sub_village')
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
                        @endif

                        {{-- Dynamic From --}}
                        @if (getInputStatus($setting_forms, 14))
                            <div class="form-group row">
                                <label
                                    class="col-lg-4 control-label text-lg-right m-0"
                                    for="nisn"
                                >
                                    {{ getInputLabel($setting_forms, 14) }}
                                    <span class="help-block">{{ formInfoText($setting_forms, 14) }}</span>
                                </label>
                                <div class="col-lg-6">
                                    <input
                                        type="number"
                                        name="nisn"
                                        id="nisn"
                                        class="form-control @error('nisn') is-invalid @enderror"
                                        spellcheck="false"
                                        value="{{ $personal_data->nisn }}"
                                    >
                                    @error('nisn')
                                        <span
                                            class="invalid-feedback"
                                            role="alert"
                                        >
                                            {{ $message }}
                                        </span>
                                    @enderror
                                </div>
                            </div>
                        @endif

                        {{-- Dynamic From --}}
                        @if (getInputStatus($setting_forms, 15))
                            <div class="form-group row">
                                <label
                                    class="col-lg-4 control-label text-lg-right m-0"
                                    for="nik"
                                >
                                    {{ getInputLabel($setting_forms, 15) }}
                                    <span class="help-block">{{ formInfoText($setting_forms, 15) }}</span>
                                </label>
                                <div class="col-lg-6">
                                    <input
                                        type="number"
                                        name="nik"
                                        id="nik"
                                        class="form-control @error('nik') is-invalid @enderror"
                                        spellcheck="false"
                                        value="{{ $personal_data->nik }}"
                                    >
                                    @error('nik')
                                        <span
                                            class="invalid-feedback"
                                            role="alert"
                                        >
                                            {{ $message }}
                                        </span>
                                    @enderror
                                </div>
                            </div>
                        @endif

                        {{-- Dynamic From --}}
                        @if (getInputStatus($setting_forms, 16))
                            <div class="form-group row">
                                <label
                                    class="col-lg-4 control-label text-lg-right m-0"
                                    for="ksp"
                                >
                                    {{ getInputLabel($setting_forms, 16) }}
                                    <span class="help-block">{{ formInfoText($setting_forms, 16) }}</span>
                                </label>
                                <div class="col-lg-6">
                                    <input
                                        type="number"
                                        name="ksp"
                                        id="ksp"
                                        class="form-control @error('ksp') is-invalid @enderror"
                                        spellcheck="false"
                                        value="{{ $personal_data->ksp }}"
                                    >
                                    @error('ksp')
                                        <span
                                            class="invalid-feedback"
                                            role="alert"
                                        >
                                            {{ $message }}
                                        </span>
                                    @enderror
                                </div>
                            </div>
                        @endif

                        {{-- Dynamic From --}}
                        @if (getInputStatus($setting_forms, 17))
                            <div class="form-group row">
                                <label
                                    class="col-lg-4 control-label text-lg-right m-0"
                                    for="kip"
                                >
                                    {{ getInputLabel($setting_forms, 17) }}
                                    <span class="help-block">{{ formInfoText($setting_forms, 17) }}</span>
                                </label>
                                <div class="col-lg-6">
                                    <input
                                        type="number"
                                        name="kip"
                                        id="kip"
                                        class="form-control @error('kip') is-invalid @enderror"
                                        spellcheck="false"
                                        value="{{ $personal_data->kip }}"
                                    >
                                    @error('kip')
                                        <span
                                            class="invalid-feedback"
                                            role="alert"
                                        >
                                            {{ $message }}
                                        </span>
                                    @enderror
                                </div>
                            </div>
                        @endif

                        {{-- Dynamic From --}}
                        @if (getInputStatus($setting_forms, 18))
                            <div class="form-group row">
                                <label
                                    class="col-lg-4 control-label text-lg-right m-0"
                                    for="certificate_number"
                                >
                                    {{ getInputLabel($setting_forms, 18) }}
                                    <span class="help-block">{{ formInfoText($setting_forms, 18) }}</span>
                                </label>
                                <div class="col-lg-6">
                                    <input
                                        type="text"
                                        name="certificate_number"
                                        id="certificate_number"
                                        class="form-control @error('certificate_number') is-invalid @enderror"
                                        spellcheck="false"
                                        value="{{ $personal_data->certificate_number }}"
                                    >
                                    @error('certificate_number')
                                        <span
                                            class="invalid-feedback"
                                            role="alert"
                                        >
                                            {{ $message }}
                                        </span>
                                    @enderror
                                </div>
                            </div>
                        @endif

                        {{-- Dynamic From --}}
                        @if (getInputStatus($setting_forms, 19))
                            <div class="form-group row">
                                <label
                                    class="col-lg-4 control-label text-lg-right m-0"
                                    for="school_name"
                                >
                                    {{ getInputLabel($setting_forms, 19) }}
                                    <span class="help-block">{{ formInfoText($setting_forms, 19) }}</span>
                                </label>
                                <div class="col-lg-6">
                                    <input
                                        type="school_name"
                                        name="school_name"
                                        id="school_name"
                                        class="form-control @error('school_name') is-invalid @enderror"
                                        spellcheck="false"
                                        value="{{ $personal_data->school_name }}"
                                    >
                                    @error('school_name')
                                        <span
                                            class="invalid-feedback"
                                            role="alert"
                                        >
                                            {{ $message }}
                                        </span>
                                    @enderror
                                </div>
                            </div>
                        @endif

                        {{-- Dynamic From --}}
                        @if (getInputStatus($setting_forms, 20))
                            <div class="form-group row">
                                <label
                                    class="col-lg-4 control-label text-lg-right m-0"
                                    for="school_phone"
                                >
                                    {{ getInputLabel($setting_forms, 20) }}
                                    <span class="help-block">{{ formInfoText($setting_forms, 20) }}</span>
                                </label>
                                <div class="col-lg-6">
                                    <div class="input-group tbr_fix_ig">
                                        <div class="input-group-prepend tbr_text-grey">62</div>
                                        <input
                                            type="number"
                                            name="school_phone"
                                            min="1"
                                            id="school_phone"
                                            class="form-control @error('school_phone') is-invalid @enderror"
                                            spellcheck="false"
                                            value="{{ $personal_data->school_phone }}"
                                            onkeypress="return isNumberKey(event)"
                                        >
                                        @error('school_phone')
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
                        @endif

                        {{-- Dynamic From --}}
                        @if (getInputStatus($setting_forms, 21))
                            <div class="form-group row">
                                <label
                                    class="col-lg-4 control-label text-lg-right m-0"
                                    for="school_province_id"
                                >
                                    {{ getInputLabel($setting_forms, 21) }}
                                    <span class="help-block">{{ formInfoText($setting_forms, 21) }}</span>
                                </label>
                                <div class="col-lg-6">
                                    <div class="form-group mb-2">
                                        <select
                                            name="school_province_id"
                                            id="school_province_id"
                                            class="form-control @error('school_province_id') is-invalid @enderror"
                                            data-plugin-selectTwo
                                        >
                                            <option
                                                value=""
                                                title="Select"
                                                selected
                                            >Provinsi</option>
                                            @foreach ($provinces as $province)
                                                <option
                                                    value="{{ $province->id }}"
                                                    {{ $personal_data->school_province_id == $province->id ? 'selected' : '' }}
                                                >{{ $province->name }}</option>
                                            @endforeach
                                        </select>
                                        @error('school_province_id')
                                            <span
                                                class="invalid-feedback"
                                                role="alert"
                                            >
                                                {{ $message }}
                                            </span>
                                        @enderror
                                    </div>

                                    <div class="form-group mb-2">
                                        <select
                                            name="school_regency_id"
                                            id="school_regency_id"
                                            class="form-control @error('school_regency_id') is-invalid @enderror"
                                            data-plugin-selectTwo
                                        >
                                            <option
                                                value=""
                                                title="Select"
                                                selected
                                            >Kabupaten</option>
                                            @foreach ($school_regencies as $regency)
                                                <option
                                                    value="{{ $regency->id }}"
                                                    {{ $personal_data->school_regency_id == $regency->id ? 'selected' : '' }}
                                                >{{ $regency->name }}</option>
                                            @endforeach
                                        </select>
                                        @error('school_regency_id')
                                            <span
                                                class="invalid-feedback"
                                                role="alert"
                                            >
                                                {{ $message }}
                                            </span>
                                        @enderror
                                    </div>

                                    <div class="form-group mb-2">
                                        <select
                                            name="school_district_id"
                                            id="school_district_id"
                                            class="form-control @error('school_district_id') is-invalid @enderror"
                                            data-plugin-selectTwo
                                        >
                                            <option
                                                value=""
                                                title="Select"
                                                selected
                                            >Kecamatan</option>
                                            @foreach ($school_districts as $district)
                                                <option
                                                    value="{{ $district->id }}"
                                                    {{ $personal_data->school_district_id == $district->id ? 'selected' : '' }}
                                                >{{ $district->name }}</option>
                                            @endforeach
                                        </select>
                                        @error('school_district_id')
                                            <span
                                                class="invalid-feedback"
                                                role="alert"
                                            >
                                                {{ $message }}
                                            </span>
                                        @enderror
                                    </div>

                                    <div class="form-group mb-2">
                                        <input
                                            type="text"
                                            name="school_address_detail"
                                            id="school_address_detail"
                                            class="form-control form-control @error('school_address_detail') is-invalid @enderror"
                                            autocomplete="off"
                                            spellcheck="false"
                                            placeholder="Detail Alamat"
                                            value="{{ $personal_data->school_address_detail }}"
                                        >
                                        @error('school_address_detail')
                                            <span
                                                class="invalid-feedback"
                                                role="alert"
                                            >
                                                {{ $message }}
                                            </span>
                                        @enderror
                                    </div>

                                    <div class="form-group mb-0">
                                        <input
                                            type="number"
                                            min="1"
                                            name="school_postal_code"
                                            id="school_postal_code"
                                            class="form-control form-control @error('school_postal_code') is-invalid @enderror"
                                            autocomplete="off"
                                            spellcheck="false"
                                            placeholder="Kode POS"
                                            value="{{ $personal_data->school_postal_code }}"
                                            onkeypress="return isNumberKey(event)"
                                        >
                                        @error('school_postal_code')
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
                        @endif

                    </div>
                    <div class="tbr_wizard_footer d-flex justify-content-end align-items-center">
                        <button
                            type="submit"
                            anim="ripple"
                            class="btn tbr_btn tbr_btn-primary tbr_btn-lg tbr_icon-right d-inline-flex"
                        >
                            <div class="tbr_btn_text">
                                Selanjutnya
                                <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    width="8"
                                    height="14"
                                    viewBox="0 0 8 14"
                                >
                                    <path
                                        id="Path_350"
                                        data-name="Path 350"
                                        d="M6.707,15.707a1,1,0,0,1-1.414-1.414l6-6a1,1,0,0,1,1.383-.03l6,5.5a1,1,0,1,1-1.351,1.474L12.03,10.384Z"
                                        transform="translate(16 -5) rotate(90)"
                                        fill="#fff"
                                    />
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
    <script src="{{ asset('porto/vendor/bootstrap-datepicker/js/bootstrap-datepicker.js') }}"></script>
    <script src="{{ asset('porto/vendor/bootstrap-datepicker/locales/bootstrap-datepicker.id.min.js') }}"></script>
    <script src="{{ asset('assets/js/registrant/save-data-to-session.js') }}"></script>
    <script src="{{ asset('assets/js/registrant/province.js') }}"></script>
    <script src="{{ asset('assets/js/registrant/regency.js') }}"></script>
    <script src="{{ asset('assets/js/registrant/submit-data.js') }}"></script>
    <script src="{{ asset('assets/js/input-number-strict.js') }}"></script>
    <script src="{{ asset('assets/js/student/autofill-level.js') }}"></script>
    <script>
        let currentUrl = "{{ request()->url() }}"
        window.history.replaceState({}, document.title, currentUrl);

        initProvince('#province_id', '#regency_id', '#district_id');
        initRegency('#regency_id', '#district_id');

        initProvince('#school_province_id', '#school_regency_id', '#school_district_id');
        initRegency('#school_regency_id', '#school_district_id');
    </script>
    <script>
        $('.tbr_academic, .tbr_academic__student').addClass('nav-expanded');
        $('.tbr_academic__student_add').addClass('nav-active');
        $(".tbr_personal").addClass('tbr_active');
    </script>
@endsection
