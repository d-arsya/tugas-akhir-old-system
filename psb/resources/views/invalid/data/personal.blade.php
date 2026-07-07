@extends('layouts.app')
@section('title', 'Invalid Data')
@section('workspace', 'tbr_workspace_bg')
@section('page-title')
    <div class="tbr_page_title">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center">
                <h2 class="tbr_title">Beranda</h2>
                <ul class="tbr_breadcrumbs">
                    <li>
                        <a href="{{ route('dashboard') }}">
                            <div class="d-flex align-items-center">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="17.328" viewBox="0 0 18 17.328">
                                    <path id="Path_113" data-name="Path 113" d="M3.957,8.415l7.521-4.6a1,1,0,0,1,1.043,0l7.521,4.6A2,2,0,0,1,21,10.122V19a2,2,0,0,1-2,2H5a2,2,0,0,1-2-2V10.122A2,2,0,0,1,3.957,8.415ZM10,13a1,1,0,0,0-1,1v3a1,1,0,0,0,1,1h4a1,1,0,0,0,1-1V14a1,1,0,0,0-1-1Z" transform="translate(-3 -3.672)" fill="#e4007e" fill-rule="evenodd"/>
                                </svg>
                                <span class="ml-2">Beranda</span>
                            </div>
                        </a>
                    </li>
                    <li>Invalid Data</li>
                </ul>
            </div>
        </div>
    </div>
@endsection
@section('content')
    <div class="container">
        <div class="tbr_workspace">
            @include('invalid.data.partials.wizard')

            <form
                method="POST"
                class="main-form"
                action="{{ route('invalid.data.validatePersonalData') }}"
                data-session-url="{{ route('invalid.data.savePersonalDataToSession') }}"
                data-redirect="{{ route('invalid.data.identity') }}"
                autocomplete="off"
            >
                @csrf
                <div class="row no-gutters justify-content-center">
                    <div class="col-xl-9 col-lg-9 col-md-10 col-sm-12 col-12">
                        <div class="row">
                            {{-- Dynamic Form --}}
                            @if (getInputVisibility($settings, 1))
                                <div class="col-xl-6 col-lg-6 col-md-6 col-12">
                                    <div class="form-group">
                                        <label for="fullname">
                                            {{ getInputLabel($settings, 1) }}
                                        </label>
                                        <input
                                            type="text"
                                            name="fullname"
                                            id="fullname"
                                            class="form-control @error('fullname') is-invalid @enderror"
                                            value="{{ $registrant->fullname }}"
                                            spellcheck="false"
                                        >
                                        @error('fullname')
                                            <span class="invalid-feedback" role="alert">
                                                {{ $message }}
                                            </span>
                                        @enderror
                                    </div>
                                </div>
                            @endif

                            {{-- Dynamic Form --}}
                            @if (getInputVisibility($settings, 2))
                                <div class="col-xl-6 col-lg-6 col-md-6 col-12">
                                    <div class="form-group">
                                        <label for="shortname">
                                            {{ getInputLabel($settings, 2) }}
                                        </label>
                                        <input
                                            type="text"
                                            name="shortname"
                                            id="shortname"
                                            class="form-control @error('shortname') is-invalid @enderror"
                                            value="{{ $registrant->shortname }}"
                                            spellcheck="false"
                                        >
                                        @error('shortname')
                                            <span class="invalid-feedback" role="alert">
                                                {{ $message }}
                                            </span>
                                        @enderror
                                    </div>
                                </div>
                            @endif

                            {{-- Dynamic Form --}}
                            @if (getInputVisibility($settings, 3))
                                <div class="col-xl-6 col-lg-6 col-md-6 col-12">
                                    <div class="form-group">
                                        <label for="religion">
                                            {{ getInputLabel($settings, 3) }}
                                        </label>
                                        <select
                                            name="religion"
                                            id="religion"
                                            class="form-control @error('religion') is-invalid @enderror"
                                        >
                                            <option value="" title="Select" selected>Select</option>
                                            <option {{ $registrant->religion == 'islam' ? 'selected' : '' }} value="islam">Islam</option>
                                            <option {{ $registrant->religion == 'kristen' ? 'selected' : '' }} value="kristen">Kristen</option>
                                            <option {{ $registrant->religion == 'katolik' ? 'selected' : '' }} value="katolik">Katolik</option>
                                            <option {{ $registrant->religion == 'hindu' ? 'selected' : '' }} value="hindu">Hindu</option>
                                            <option {{ $registrant->religion == 'buddha' ? 'selected' : '' }} value="buddha">Buddha</option>
                                            <option {{ $registrant->religion == 'konghucu' ? 'selected' : '' }} value="konghucu">Konghucu</option>
                                        </select>
                                        @error('religion')
                                            <span class="invalid-feedback" role="alert">
                                                {{ $message }}
                                            </span>
                                        @enderror
                                    </div>
                                </div>
                            @endif

                            {{-- Dynamic Form --}}
                            @if (getInputVisibility($settings, 4))
                                <div class="col-xl-6 col-lg-6 col-md-6 col-12">
                                    <div class="form-group">
                                        <label for="gender">
                                            {{ getInputLabel($settings, 4) }}
                                        </label>
                                        <div class="mt-2">
                                            <div class="custom-control custom-radio custom-control-inline mr-4">
                                                <input type="radio" id="male" name="gender" class="custom-control-input @error('gender') is-invalid @enderror" value="male" {{ $registrant->gender !== 'female' ? "checked" : "" }}>
                                                <label class="custom-control-label" for="male">Laki - Laki</label>
                                            </div>
                                            <div class="custom-control custom-radio custom-control-inline">
                                                <input type="radio" id="female" name="gender" class="custom-control-input @error('gender') is-invalid @enderror" value="female" {{ $registrant->gender == 'female' ? "checked" : "" }}>
                                                <label class="custom-control-label" for="female">Perempuan</label>
                                            </div>
                                        </div>
                                        @error('gender')
                                            <span class="invalid-feedback" role="alert">
                                                {{ $message }}
                                            </span>
                                        @enderror
                                    </div>
                                </div>
                            @endif

                            {{-- Dynamic Form --}}
                            @if (getInputVisibility($settings, 5))
                                <div class="col-xl-6 col-lg-6 col-md-6 col-12">
                                    <div class="form-group">
                                        <label for="place_of_birth">
                                            {{ getInputLabel($settings, 5) }}
                                        </label>
                                        <input
                                            type="text"
                                            name="place_of_birth"
                                            id="place_of_birth"
                                            class="form-control @error('place_of_birth') is-invalid @enderror"
                                            value="{{ $registrant->place_of_birth }}"
                                            spellcheck="false"
                                        >
                                        @error('place_of_birth')
                                            <span class="invalid-feedback" role="alert">
                                                {{ $message }}
                                            </span>
                                        @enderror
                                    </div>
                                </div>
                            @endif

                            {{-- Dynamic Form --}}
                            @if (getInputVisibility($settings, 6))
                                <div class="col-xl-6 col-lg-6 col-md-6 col-12">
                                    <div class="form-group">
                                        <label for="date_of_birth">
                                            {{ getInputLabel($settings, 6) }}
                                        </label>
                                        <div class="input-group tbr_fix_ig">
                                            <input
                                                type="text"
                                                name="date_of_birth"
                                                id="date_of_birth"
                                                class="form-control datepicker @error('date_of_birth') is-invalid @enderror"
                                                value="{{ formatDate($registrant->date_of_birth, 'd-m-Y') }}"
                                                spellcheck="false"
                                                autocomplete="off"
                                            >
                                            <div class="input-group-append p-0">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
                                                    <g id="Layer_2" data-name="Layer 2" opacity="0.5">
                                                        <g id="calendar">
                                                            <rect id="Rectangle_2009" data-name="Rectangle 2009" width="24" height="24" fill="#abb4be" opacity="0"/>
                                                            <path id="Path_757" data-name="Path 757" d="M18,4H17V3a1,1,0,0,0-2,0V4H9V3A1,1,0,0,0,7,3V4H6A3,3,0,0,0,3,7V19a3,3,0,0,0,3,3H18a3,3,0,0,0,3-3V7a3,3,0,0,0-3-3ZM6,6H7V7A1,1,0,0,0,9,7V6h6V7a1,1,0,0,0,2,0V6h1a1,1,0,0,1,1,1v4H5V7A1,1,0,0,1,6,6ZM18,20H6a1,1,0,0,1-1-1V13H19v6A1,1,0,0,1,18,20Z" fill="#abb4be"/>
                                                            <circle id="Ellipse_260" data-name="Ellipse 260" cx="1" cy="1" r="1" transform="translate(7 15)" fill="#abb4be"/>
                                                            <path id="Path_758" data-name="Path 758" d="M16,15H12a1,1,0,0,0,0,2h4a1,1,0,0,0,0-2Z" fill="#abb4be"/>
                                                        </g>
                                                    </g>
                                                </svg>
                                            </div>
                                            @error('date_of_birth')
                                                <span class="invalid-feedback" role="alert">
                                                    {{ $message }}
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            @endif

                            {{-- Dynamic Form --}}
                            @if (getInputVisibility($settings, 7))
                                <div class="col-xl-6 col-lg-6 col-md-6 col-12">
                                    <div class="form-group">
                                        <label for="nationality">
                                            {{ getInputLabel($settings, 7) }}
                                        </label>
                                        <div class="mt-2">
                                            <div class="custom-control custom-radio custom-control-inline mr-4">
                                                <input type="radio" id="wni" name="nationality" class="custom-control-input @error('nationality') is-invalid @enderror" value="wni" {{ $registrant->nationality !== "wna" ? "checked" : "" }}>
                                                <label class="custom-control-label" for="wni">WNI</label>
                                            </div>
                                            <div class="custom-control custom-radio custom-control-inline">
                                                <input type="radio" id="wna" name="nationality" class="custom-control-input @error('nationality') is-invalid @enderror" value="wna" {{ $registrant->nationality == "wna" ? "checked" : "" }}>
                                                <label class="custom-control-label" for="wna">WNA</label>
                                            </div>
                                        </div>
                                        @error('nationality')
                                            <span class="invalid-feedback" role="alert">
                                                {{ $message }}
                                            </span>
                                        @enderror
                                    </div>
                                </div>
                            @endif

                            {{-- Dynamic Form --}}
                            @if (getInputVisibility($settings, 8))
                                <div class="col-xl-6 col-lg-6 col-md-6 col-12">
                                    <div class="form-group">
                                        <label for="live_with">
                                            {{ getInputLabel($settings, 8) }}
                                        </label>
                                        <div class="mt-2">
                                            <div class="custom-control custom-radio custom-control-inline mr-4">
                                                <input type="radio" id="parent" name="live_with" class="custom-control-input @error('live_with') is-invalid @enderror" value="parent" {{ $registrant->live_with !== "guardian" ? "checked" : "" }}>
                                                <label class="custom-control-label" for="parent">Orang Tua</label>
                                            </div>
                                            <div class="custom-control custom-radio custom-control-inline">
                                                <input type="radio" id="guardian" name="live_with" class="custom-control-input @error('live_with') is-invalid @enderror" value="guardian" {{ $registrant->live_with == "guardian" ? "checked" : "" }}>
                                                <label class="custom-control-label" for="guardian">Wali</label>
                                            </div>
                                        </div>
                                        @error('live_with')
                                            <span class="invalid-feedback" role="alert">
                                                {{ $message }}
                                            </span>
                                        @enderror
                                    </div>
                                </div>
                            @endif

                            {{-- Dynamic Form --}}
                            @if (getInputVisibility($settings, 9))
                                <div class="col-xl-6 col-lg-6 col-md-6 col-12">
                                    <div class="form-group">
                                        <label for="sibling_order">
                                            {{ getInputLabel($settings, 9) }}
                                        </label>
                                        <div class="row">
                                            <div class="col-xl-4 col-lg-4 col-md-4 col-6 mb-2">
                                                <input
                                                    type="number"
                                                    name="sibling_order"
                                                    id="sibling_order"
                                                    class="form-control @error('sibling_order') is-invalid @enderror"
                                                    value="{{ $registrant->sibling_order }}"
                                                    spellcheck="false"
                                                    placeholder="Ke"
                                                    min="1"
                                                >
                                                @error('sibling_order')
                                                    <span class="invalid-feedback" role="alert">
                                                        {{ $message }}
                                                    </span>
                                                @enderror
                                            </div>
                                            <div class="col-xl-4 col-lg-4 col-md-4 col-6 mb-2">
                                                <input
                                                    type="number"
                                                    name="number_of_sibling"
                                                    id="number_of_sibling"
                                                    class="form-control @error('number_of_sibling') is-invalid @enderror"
                                                    value="{{ $registrant->number_of_sibling }}"
                                                    spellcheck="false"
                                                    placeholder="Dari"
                                                    min="1"
                                                >
                                                @error('number_of_sibling')
                                                    <span class="invalid-feedback" role="alert">
                                                        {{ $message }}
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif

                            {{-- Dynamic Form --}}
                            @if (getInputVisibility($settings, 10))
                                <div class="col-xl-6 col-lg-6 col-md-6 col-12">
                                    <div class="form-group">
                                        <label for="parent_status">
                                            {{ getInputLabel($settings, 10) }}
                                        </label>
                                        <select
                                            name="parent_status"
                                            id="parent_status"
                                            class="form-control @error('parent_status') is-invalid @enderror"
                                        >
                                            <option value="" title="Select" selected>Select</option>
                                            <option {{ $registrant->parent_status === 'father&mother' ? 'selected' : '' }} value="father&mother">Ayah & Ibu</option>
                                            <option {{ $registrant->parent_status === 'fatherless' ? 'selected' : '' }} value="fatherless">Yatim</option>
                                            <option {{ $registrant->parent_status === 'motherless' ? 'selected' : '' }} value="motherless">Piatu</option>
                                            <option {{ $registrant->parent_status === 'orphan' ? 'selected' : '' }} value="orphan">Yatim Piatu</option>
                                        </select>
                                        @error('parent_status')
                                            <span class="invalid-feedback" role="alert">
                                                {{ $message }}
                                            </span>
                                        @enderror
                                    </div>
                                </div>
                            @endif

                            {{-- Dynamic Form --}}
                            @if (getInputVisibility($settings, 11))
                                <div class="col-xl-6 col-lg-6 col-md-6 col-12">
                                    <div class="form-group">
                                        <label for="child_status">
                                            {{ getInputLabel($settings, 11) }}
                                        </label>
                                        <select
                                            name="child_status"
                                            id="child_status"
                                            class="form-control @error('child_status') is-invalid @enderror"
                                        >
                                            <option value="" title="Select" selected>Select</option>
                                            <option {{ $registrant->child_status == 'biological_child' ? 'selected' : '' }} value="biological_child">Anak Kandung</option>
                                            <option {{ $registrant->child_status == 'step_child' ? 'selected' : '' }} value="step_child">Anak Tiri</option>
                                            <option {{ $registrant->child_status == 'adopted_child' ? 'selected' : '' }} value="adopted_child">Anak Angkat</option>
                                        </select>
                                        @error('child_status')
                                            <span class="invalid-feedback" role="alert">
                                                {{ $message }}
                                            </span>
                                        @enderror
                                    </div>
                                </div>
                            @endif

                            {{-- Dynamic Form --}}
                            @if (getInputVisibility($settings, 12))
                                <div class="col-xl-6 col-lg-6 col-md-6 col-12">
                                    <div class="form-group">
                                        <label for="phone">
                                            {{ getInputLabel($settings, 12) }}
                                        </label>
                                        <div class="input-group tbr_fix_ig">
                                            <div class="input-group-prepend">62</div>
                                            <input
                                                type="number"
                                                name="phone"
                                                id="phone"
                                                class="form-control @error('phone') is-invalid @enderror"
                                                value="{{ $registrant->phone }}"
                                                spellcheck="false"
                                                min="1"
                                            >
                                            @error('phone')
                                                <span class="invalid-feedback" role="alert">
                                                    {{ $message }}
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            @endif

                            {{-- Dynamic Form --}}
                            @if (getInputVisibility($settings, 13))
                                <div class="col-xl-12 col-lg-12 col-md-12 col-12">
                                    <div class="form-group">
                                        <label for="province_id">
                                            {{ getInputLabel($settings, 13) }}
                                        </label>
                                        <div class="row">
                                            <div class="col-xl-6 col-lg-6 col-md-6 col-12 mb-2">
                                                <select
                                                    name="province_id"
                                                    id="province_id"
                                                    class="form-control @error('province_id') is-invalid @enderror"
                                                >
                                                    <option value="" title="Provinsi" selected>Provinsi</option>
                                                    @foreach ($provinces as $province)
                                                        <option value="{{ $province->id }}" {{ $registrant->province_id == $province->id ? "selected" : "" }}>
                                                            {{ $province->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                @error('province_id')
                                                    <span class="invalid-feedback" role="alert">
                                                        {{ $message }}
                                                    </span>
                                                @enderror
                                            </div>
                                            <div class="col-xl-6 col-lg-6 col-md-6 col-12 mb-2">
                                                <select
                                                    name="regency_id"
                                                    id="regency_id"
                                                    class="form-control @error('regency_id') is-invalid @enderror"
                                                >
                                                    <option value="" title="Kabupaten" selected>Kabupaten</option>
                                                    @foreach ($regencies as $regency)
                                                        <option value="{{ $regency->id }}" {{ $registrant->regency_id == $regency->id ? "selected" : "" }}>
                                                            {{ $regency->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                @error('regency_id')
                                                    <span class="invalid-feedback" role="alert">
                                                        {{ $message }}
                                                    </span>
                                                @enderror
                                            </div>
                                            <div class="col-xl-6 col-lg-6 col-md-6 col-12 mb-2">
                                                <select
                                                    name="district_id"
                                                    id="district_id"
                                                    class="form-control @error('district_id') is-invalid @enderror"
                                                >
                                                    <option value="" title="Kecamatan" selected>Kecamatan</option>
                                                    @foreach ($districts as $district)
                                                        <option value="{{ $district->id }}" {{ $registrant->district_id == $district->id ? "selected" : "" }}>
                                                            {{ $district->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                @error('district_id')
                                                    <span class="invalid-feedback" role="alert">
                                                        {{ $message }}
                                                    </span>
                                                @enderror
                                            </div>
                                            <div class="col-xl-6 col-lg-6 col-md-6 col-12 mb-2">
                                                <input
                                                    type="text"
                                                    name="village"
                                                    id="village"
                                                    class="form-control @error('village') is-invalid @enderror"
                                                    value="{{ $registrant->village }}"
                                                    spellcheck="false"
                                                    placeholder="Kelurahan"
                                                >
                                                @error('village')
                                                    <span class="invalid-feedback" role="alert">
                                                        {{ $message }}
                                                    </span>
                                                @enderror
                                            </div>
                                            <div class="col-xl-4 col-lg-4 col-md-6 col-12 mb-2">
                                                <input
                                                    type="text"
                                                    name="street"
                                                    id="street"
                                                    class="form-control @error('street') is-invalid @enderror"
                                                    value="{{ $registrant->street }}"
                                                    spellcheck="false"
                                                    placeholder="Jalan"
                                                >
                                                @error('street')
                                                    <span class="invalid-feedback" role="alert">
                                                        {{ $message }}
                                                    </span>
                                                @enderror
                                            </div>
                                            <div class="col-xl-2 col-lg-2 col-md-6 col-12 mb-2">
                                                <input
                                                    type="text"
                                                    name="rt"
                                                    id="rt"
                                                    class="form-control @error('rt') is-invalid @enderror"
                                                    value="{{ $registrant->rt }}"
                                                    spellcheck="false"
                                                    placeholder="RT"
                                                >
                                                @error('rt')
                                                    <span class="invalid-feedback" role="alert">
                                                        {{ $message }}
                                                    </span>
                                                @enderror
                                            </div>
                                            <div class="col-xl-2 col-lg-2 col-md-6 col-12 mb-2">
                                                <input
                                                    type="text"
                                                    name="rw"
                                                    id="rw"
                                                    class="form-control @error('rw') is-invalid @enderror"
                                                    value="{{ $registrant->rw }}"
                                                    spellcheck="false"
                                                    placeholder="RW"
                                                >
                                                @error('rw')
                                                    <span class="invalid-feedback" role="alert">
                                                        {{ $message }}
                                                    </span>
                                                @enderror
                                            </div>
                                            <div class="col-xl-4 col-lg-4 col-md-6 col-12 mb-2">
                                                <input
                                                    type="text"
                                                    name="sub_village"
                                                    id="sub_village"
                                                    class="form-control @error('sub_village') is-invalid @enderror"
                                                    value="{{ $registrant->sub_village }}"
                                                    spellcheck="false"
                                                    placeholder="Dusun"
                                                >
                                                @error('sub_village')
                                                    <span class="invalid-feedback" role="alert">
                                                        {{ $message }}
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif

                            {{-- Dynamic Form --}}
                            @if (getInputVisibility($settings, 14))
                                <div class="col-xl-6 col-lg-6 col-md-6 col-12">
                                    <div class="form-group">
                                        <label for="nisn">
                                            {{ getInputLabel($settings, 14) }}
                                        </label>
                                        <input
                                            type="text"
                                            name="nisn"
                                            id="nisn"
                                            class="form-control @error('nisn') is-invalid @enderror"
                                            value="{{ $registrant->nisn }}"
                                            spellcheck="false"
                                        >
                                        @error('nisn')
                                            <span class="invalid-feedback" role="alert">
                                                {{ $message }}
                                            </span>
                                        @enderror
                                    </div>
                                </div>
                            @endif

                            {{-- Dynamic Form --}}
                            @if (getInputVisibility($settings, 15))
                                <div class="col-xl-6 col-lg-6 col-md-6 col-12">
                                    <div class="form-group">
                                        <label for="nik">
                                            {{ getInputLabel($settings, 15) }}
                                        </label>
                                        <input
                                            type="text"
                                            name="nik"
                                            id="nik"
                                            class="form-control @error('nik') is-invalid @enderror"
                                            value="{{ $registrant->nik }}"
                                            spellcheck="false"
                                        >
                                        @error('nik')
                                            <span class="invalid-feedback" role="alert">
                                                {{ $message }}
                                            </span>
                                        @enderror
                                    </div>
                                </div>
                            @endif

                            {{-- Dynamic Form --}}
                            @if (getInputVisibility($settings, 16))
                                <div class="col-xl-6 col-lg-6 col-md-6 col-12">
                                    <div class="form-group">
                                        <label for="ksp">
                                            {{ getInputLabel($settings, 16) }}
                                        </label>
                                        <input
                                            type="text"
                                            name="ksp"
                                            id="ksp"
                                            class="form-control @error('ksp') is-invalid @enderror"
                                            value="{{ $registrant->ksp }}"
                                            spellcheck="false"
                                        >
                                        @error('ksp')
                                            <span class="invalid-feedback" role="alert">
                                                {{ $message }}
                                            </span>
                                        @enderror
                                    </div>
                                </div>
                            @endif

                            {{-- Dynamic Form --}}
                            @if (getInputVisibility($settings, 17))
                                <div class="col-xl-6 col-lg-6 col-md-6 col-12">
                                    <div class="form-group">
                                        <label for="kip">
                                            {{ getInputLabel($settings, 17) }}
                                        </label>
                                        <input
                                            type="text"
                                            name="kip"
                                            id="kip"
                                            class="form-control @error('kip') is-invalid @enderror"
                                            value="{{ $registrant->kip }}"
                                            spellcheck="false"
                                        >
                                        @error('kip')
                                            <span class="invalid-feedback" role="alert">
                                                {{ $message }}
                                            </span>
                                        @enderror
                                    </div>
                                </div>
                            @endif

                            {{-- Dynamic Form --}}
                            @if (getInputVisibility($settings, 18))
                                <div class="col-xl-6 col-lg-6 col-md-6 col-12">
                                    <div class="form-group">
                                        <label for="certificate_number">
                                            {{ getInputLabel($settings, 18) }}
                                        </label>
                                        <input
                                            type="text"
                                            name="certificate_number"
                                            id="certificate_number"
                                            class="form-control @error('certificate_number') is-invalid @enderror"
                                            value="{{ $registrant->certificate_number }}"
                                            spellcheck="false"
                                        >
                                        @error('certificate_number')
                                            <span class="invalid-feedback" role="alert">
                                                {{ $message }}
                                            </span>
                                        @enderror
                                    </div>
                                </div>
                            @endif
                        </div>
                        @if (lineVisible($settings, 1, 18) && lineVisible($settings, 19, 21))
                            <hr class="tbr_divider">
                        @endif
                        <div class="row">
                            {{-- Dynamic Form --}}
                            @if (getInputVisibility($settings, 19))
                                <div class="col-xl-6 col-lg-6 col-md-6 col-12">
                                    <div class="form-group">
                                        <label for="school_name">
                                            {{ getInputLabel($settings, 19) }}
                                        </label>
                                        <input
                                            type="text"
                                            name="school_name"
                                            id="school_name"
                                            class="form-control @error('school_name') is-invalid @enderror"
                                            value="{{ $registrant->school_name }}"
                                            spellcheck="false"
                                        >
                                        @error('school_name')
                                            <span class="invalid-feedback" role="alert">
                                                {{ $message }}
                                            </span>
                                        @enderror
                                    </div>
                                </div>
                            @endif

                            {{-- Dynamic Form --}}
                            @if (getInputVisibility($settings, 20))
                                <div class="col-xl-6 col-lg-6 col-md-6 col-12">
                                    <div class="form-group">
                                        <label for="school_phone">
                                            {{ getInputLabel($settings, 20) }}
                                        </label>
                                        <div class="input-group tbr_fix_ig">
                                            <div class="input-group-prepend">62</div>
                                            <input
                                                type="number"
                                                min="1"
                                                name="school_phone"
                                                id="school_phone"
                                                class="form-control @error('school_phone') is-invalid @enderror"
                                                value="{{ $registrant->school_phone }}"
                                                spellcheck="false"
                                            >
                                            @error('school_phone')
                                                <span class="invalid-feedback" role="alert">
                                                    {{ $message }}
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            @endif

                            {{-- Dynamic Form --}}
                            @if (getInputVisibility($settings, 21))
                                <div class="col-xl-12 col-lg-12 col-md-12 col-12">
                                    <div class="form-group">
                                        <label for="school_province_id">
                                            {{ getInputLabel($settings, 21) }}
                                        </label>
                                        <div class="row">
                                            <div class="col-xl-6 col-lg-6 col-md-6 col-12 mb-2">
                                                <select
                                                    name="school_province_id"
                                                    id="school_province_id"
                                                    class="form-control @error('school_province_id') is-invalid @enderror"
                                                >
                                                    <option value="" title="Provinsi" selected>Provinsi</option>
                                                    @foreach ($school_provinces as $province)
                                                        <option value="{{ $province->id }}" {{ $registrant->school_province_id == $province->id ? "selected" : "" }}>
                                                            {{ $province->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                @error('school_province_id')
                                                    <span class="invalid-feedback" role="alert">
                                                        {{ $message }}
                                                    </span>
                                                @enderror
                                            </div>
                                            <div class="col-xl-6 col-lg-6 col-md-6 col-12 mb-2">
                                                <select
                                                    name="school_regency_id"
                                                    id="school_regency_id"
                                                    class="form-control @error('school_regency_id') is-invalid @enderror"
                                                >
                                                    <option value="" title="Kabupaten" selected>Kabupaten</option>
                                                    @foreach ($school_regencies as $regency)
                                                        <option value="{{ $regency->id }}" {{ $registrant->school_regency_id == $regency->id ? "selected" : "" }}>
                                                            {{ $regency->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                @error('school_regency_id')
                                                    <span class="invalid-feedback" role="alert">
                                                        {{ $message }}
                                                    </span>
                                                @enderror
                                            </div>
                                            <div class="col-xl-6 col-lg-6 col-md-6 col-12 mb-2">
                                                <select
                                                    name="school_district_id"
                                                    id="school_district_id"
                                                    class="form-control @error('school_district_id') is-invalid @enderror"
                                                >
                                                    <option value="" title="Kecamatan" selected>Kecamatan</option>
                                                    @foreach ($school_districts as $district)
                                                        <option value="{{ $district->id }}" {{ $registrant->school_district_id == $district->id ? "selected" : "" }}>
                                                            {{ $district->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                @error('school_district_id')
                                                    <span class="invalid-feedback" role="alert">
                                                        {{ $message }}
                                                    </span>
                                                @enderror
                                            </div>
                                            <div class="col-xl-6 col-lg-6 col-md-6 col-12 mb-2">
                                                <input
                                                    type="text"
                                                    name="school_address_detail"
                                                    id="school_address_detail"
                                                    class="form-control @error('school_address_detail') is-invalid @enderror"
                                                    value="{{ $registrant->school_address_detail }}"
                                                    spellcheck="false"
                                                    placeholder="Jalan, Dusun, Kelurahan"
                                                >
                                                @error('school_address_detail')
                                                    <span class="invalid-feedback" role="alert">
                                                        {{ $message }}
                                                    </span>
                                                @enderror
                                            </div>
                                            <div class="col-xl-3 col-lg-3 col-md-3 col-6 mb-2">
                                                <input
                                                    type="number"
                                                    name="school_postal_code"
                                                    id="school_postal_code"
                                                    class="form-control @error('school_postal_code') is-invalid @enderror"
                                                    value="{{ $registrant->school_postal_code }}"
                                                    spellcheck="false"
                                                    placeholder="Kode POS"
                                                    min="1"
                                                >
                                                @error('school_postal_code')
                                                    <span class="invalid-feedback" role="alert">
                                                        {{ $message }}
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>

                        @if (getGroupAllInvisible($settings, 'personal data'))
                            <div class="alert tbr_alert-danger text-center mb-3" role="alert">
                                Kami belum membutuhkan data dibagian atau bidang ini. Silakan abaikan dan klik tombol selanjutnya.
                            </div>
                        @endif

                        <div class="tbr_wizard_action d-flex justify-content-between pt-3">
                            <a href="{{ route('register.email') }}" anim="ripple" class="btn tbr_btn tbr_btn-light-warning tbr_btn-lg d-inline-flex">
                                <svg class="mr-0 mr-md-2" xmlns="http://www.w3.org/2000/svg" width="8" height="14.018" viewBox="0 0 8 14.018">
                                    <path id="Path_350" data-name="Path 350" d="M1.707.293A1,1,0,1,0,.293,1.707l6,6a1,1,0,0,0,1.383.03l6-5.5A1,1,0,1,0,12.325.763L7.03,5.616Z" transform="translate(8) rotate(90)" fill="#ffa800"/>
                                </svg>
                                <span class="d-none d-md-block">Sebelumnya</span>
                            </a>
                            <button type="submit" anim="ripple" class="btn tbr_btn tbr_btn-warning tbr_btn-lg tbr_icon-right d-inline-flex">
                                <div class="tbr_btn_text">
                                    Selanjutnya
                                    <svg xmlns="http://www.w3.org/2000/svg" width="8" height="14" viewBox="0 0 8 14">
                                        <path id="Path_350" data-name="Path 350" d="M6.707,15.707a1,1,0,0,1-1.414-1.414l6-6a1,1,0,0,1,1.383-.03l6,5.5a1,1,0,1,1-1.351,1.474L12.03,10.384Z" transform="translate(16 -5) rotate(90)" fill="#fff"/>
                                    </svg>
                                </div>
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
@section('blockfoot')
    <script src="{{ asset('assets/js/register/save-data-to-session.js') }}"></script>
    <script src="{{ asset('assets/js/register/submit-data.js') }}"></script>
    <script src="{{ asset('assets/js/dynamic-province.js') }}"></script>
    <script src="{{ asset('assets/js/dynamic-regency.js') }}"></script>
    <script>
        initProvince('#province_id', '#regency_id', '#district_id');
        initRegency('#regency_id', '#district_id');

        initProvince('#school_province_id', '#school_regency_id', '#school_district_id');
        initRegency('#school_regency_id', '#school_district_id');

        $(".datepicker").datepicker({
            format: "dd-mm-yyyy",
            autoclose: true,
            todayHighlight: true,
            language: "id",
            endDate: "0d"
        });

        $("select").select2();
    </script>
    <script>
        $(".tbr_personal").addClass('tbr_active');
    </script>
@endsection