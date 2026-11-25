@extends('layouts.app')
@section('title', 'Detail Biaya Santri')
@section('blockhead')
    <link rel="stylesheet" href="{{ asset('assets/css/dynamic-form.css') }}" />
@endsection
@section('content')
    @include('student-cost-term.partials.edit-page-header')

    <div class="row justify-content-center">
        <div class="col-xl-9 col-lg-10 col-md-12 col-sm-12 col-12">
            <div class="card tbr_card">
                <div class="card-body p-4 px-lg-5">
                    <h4 class="tbr_card_title">{{ $account->name }}</h4>
                    <p class="tbr_text-grey">
                        Sesuaikan dengan kebutuhan pokok.
                    </p>
                    <form
                        action="{{ route('studentCost.update', [
                            'academic_year'    => $academic_year->id,
                            'grade'            => $grade->id,
                            'accountancy'      => $account->id
                        ]) }}"
                        method="POST"
                        id="main-form"
                        data-redirect=""
                        autocomplete="off"
                    >
                        @csrf
                        @method('PATCH')

                        <div class="form-group row">
                            <label
                                class="col-lg-3 control-label text-lg-right m-0"
                                for="gender"
                            >
                                Tipe Biaya
                                <span class="help-block">required</span>
                            </label>
                            <div class="col-lg-8">
                                <p class="tbr_text-grey mb-1">
                                    Silakan pilih berbasis maksimum atau pilihan
                                </p>
                                <div class="mt-1">
                                    <div class="custom-control custom-radio custom-control-inline mr-4">
                                        <input
                                            type="radio"
                                            id="maximum"
                                            name="type"
                                            class="custom-control-input"
                                            value="maximum"
                                            onclick="javascript:showOptionData()"
                                            checked
                                            {{ $student_cost_term->type == 'maximum' ? 'checked' : '' }}
                                        >
                                        <label
                                            class="custom-control-label"
                                            for="maximum"
                                        >Maximum</label>
                                    </div>
                                    <div class="custom-control custom-radio custom-control-inline">
                                        <input
                                            type="radio"
                                            id="option"
                                            name="type"
                                            class="custom-control-input"
                                            value="option"
                                            onclick="javascript:showOptionData()"
                                            {{ $student_cost_term->type == 'option' ? 'checked' : '' }}
                                        >
                                        <label
                                            class="custom-control-label"
                                            for="option"
                                        >Option (Pilihan)</label>
                                    </div>
                                </div>
                                <div class="d-flex mt-3">
                                    <div class="card tbr_cost_card w-100 mr-2">
                                        <div class="card-body">
                                            <div class="tbr_option_wrap" id="optionmaximum" {{ ($student_cost_term->type == 'maximum' ? '' : 'hidden') }}>
                                                <div class="form-group">
                                                    <label class="control-label" for="cost">
                                                        <span class="help-block">Tentukan nilai maksimumnya</span>
                                                    </label>
                                                    <div class="input-group tbr_fix_ig w-75">
                                                        <div class="input-group-prepend tbr_text-grey">Rp</div>
                                                        <input
                                                            type="text"
                                                            min="1"
                                                            max="9"
                                                            name="amount"
                                                            id="amount"
                                                            class="form-control number-separator"
                                                            spellcheck="false"
                                                            autocomplete="off"
                                                            value="{{ $student_cost_term->type == 'maximum' ? formatNumberTwoComas($amount[0]->amount) : '' }}"
                                                        >
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="tbr_option_wrap" id="optionpilihan" {{ $student_cost_term->type == 'option' ? '' : 'hidden' }}>
                                                @forelse ($amount as $index => $amounts)
                                                    <div class="tbr_option_group" id='element_{{ $index }}'>
                                                        <div class="form-group mb-1">
                                                            <div class="input-group tbr_fix_ig">
                                                                <div class="input-group-prepend tbr_text-grey">Rp</div>
                                                                <input
                                                                    type="text"
                                                                    min="1"
                                                                    name="amounts[]"
                                                                    id="amount_{{ $index }}"
                                                                    class="form-control number-separator"
                                                                    spellcheck="false"
                                                                    autocomplete="off"
                                                                    value="{{ $student_cost_term->type == 'option' ? formatNumberTwoComas($amounts->amount) :'' }}"
                                                                >
                                                            </div>
                                                        </div>
                                                        <button type="button" anim="ripple" class="btn tbr_btn tbr_btn-light-danger {{ $index == 0 ? 'tbr_disabled': 'remove'}} p-0" id="remove_{{ $index }}">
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
                                                    <div class="tbr_option_group" id='element_0'>
                                                        <div class="form-group mb-1">
                                                            <div class="input-group tbr_fix_ig">
                                                                <div class="input-group-prepend tbr_text-grey">Rp</div>
                                                                <input
                                                                    type="text"
                                                                    min="1"
                                                                    name="amounts[]"
                                                                    id="amount"
                                                                    class="form-control number-separator"
                                                                    spellcheck="false"
                                                                    autocomplete="off"
                                                                >
                                                            </div>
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
                                                <div class="text-center pt-2">
                                                    <a type="button" class="tbr_add_option">Tambah Item</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div id="toolTipMax" {{ ($student_cost_term->type == 'maximum' ? '' : 'hidden') }}>
                                        <svg
                                            data-toggle="tooltip"
                                            data-placement="top"
                                            title="Anda hanya diperbolehkan menentukan nilai kesanggupan setiap santri tidak lebih dari nilai maximum"
                                            data-html="true"
                                            xmlns="http://www.w3.org/2000/svg" id="Group_6183" data-name="Group 6183" width="24" height="24" viewBox="0 0 24 24">
                                            <rect id="Rectangle_2749" data-name="Rectangle 2749" width="24" height="24" fill="none"/>
                                            <circle id="Ellipse_343" data-name="Ellipse 343" cx="10" cy="10" r="10" transform="translate(2 2)" fill="#ffa800" opacity="0.3"/>
                                            <path id="Path_897" data-name="Path 897" d="M12,16a1,1,0,1,1-1,1A1,1,0,0,1,12,16Zm-1.409-1.132V13.209h1.26A2.71,2.71,0,0,0,14.6,10.4a2.71,2.71,0,0,0-2.751-2.814A2.681,2.681,0,0,0,9.121,10.4H7.336a4.433,4.433,0,0,1,4.515-4.473,4.473,4.473,0,1,1,0,8.946Z" fill="#ffa800" fill-rule="evenodd"/>
                                        </svg>
                                    </div>
                                    <div id="toolTipOpt" {{ ($student_cost_term->type == 'option' ? '' : 'hidden') }}>
                                        <svg
                                            data-toggle="tooltip"
                                            data-placement="top"
                                            title="Anda hanya diperbolehkan memilih salah satu sesuai dengan kesanggupan santri saat membuat kesepakatan"
                                            data-html="true"
                                            xmlns="http://www.w3.org/2000/svg" id="Group_6183" data-name="Group 6183" width="24" height="24" viewBox="0 0 24 24">
                                            <rect id="Rectangle_2749" data-name="Rectangle 2749" width="24" height="24" fill="none"/>
                                            <circle id="Ellipse_343" data-name="Ellipse 343" cx="10" cy="10" r="10" transform="translate(2 2)" fill="#ffa800" opacity="0.3"/>
                                            <path id="Path_897" data-name="Path 897" d="M12,16a1,1,0,1,1-1,1A1,1,0,0,1,12,16Zm-1.409-1.132V13.209h1.26A2.71,2.71,0,0,0,14.6,10.4a2.71,2.71,0,0,0-2.751-2.814A2.681,2.681,0,0,0,9.121,10.4H7.336a4.433,4.433,0,0,1,4.515-4.473,4.473,4.473,0,1,1,0,8.946Z" fill="#ffa800" fill-rule="evenodd"/>
                                        </svg>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label
                                class="col-lg-3 control-label text-lg-right m-0"
                                for="gender"
                            >
                                Periode
                                <span class="help-block">required</span>
                            </label>
                            <div id="periodDiv" class="col">
                                <div class="mt-2 {{ $applied != null ? 'tbr_disabled' : '' }}">
                                    <div class="custom-control custom-radio custom-control-inline mr-4">
                                        <input
                                            type="radio"
                                            id="once"
                                            name="period"
                                            class="custom-control-input"
                                            value="once"
                                            checked
                                            onclick="javascript:showPeriodData()"
                                            {{ $student_cost_term->period == 'once' ? 'checked' : '' }}
                                        >
                                        <label
                                            class="custom-control-label"
                                            for="once"
                                        >Sekali</label>
                                    </div>
                                    <div class="custom-control custom-radio custom-control-inline">
                                        <input
                                            type="radio"
                                            id="monthly"
                                            name="period"
                                            class="custom-control-input"
                                            value="monthly"
                                            onclick="javascript:showPeriodData()"
                                            {{ $student_cost_term->period == 'monthly' ? 'checked' : '' }}
                                        >
                                        <label
                                            class="custom-control-label"
                                            for="monthly"
                                        >Bulanan</label>
                                    </div>
                                </div>
                                <div>
                                    @include('student-cost-term.edit.once')
                                    @include('student-cost-term.edit.monthly')
                                </div>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between">
                            <a class="btn tbr_btn mr-2 p-2 tbr_btn-light d-inline-flex mr-2" onclick="resetEdit()">
                                <img src="{{ asset('assets/svg/icons/reset.svg') }}" alt="reset">
                            </a>
                            <div>
                                <a href="{{ route('studentCost.accounts', [
                                    'academic_year' => $student_cost_term->academic_year_id,
                                    'grade' => $grade->id
                                ]) }}" anim="ripple" class="btn tbr_btn tbr_btn-light d-inline-flex mr-2">
                                    Kembali
                                </a>
                                <button type="submit" anim="ripple" class="btn tbr_btn tbr_btn-primary d-inline-flex">
                                    <span class="tbr_btn_text">Simpan</span>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('blockfoot')
    <script src="{{ asset('assets/js/default-ajax.js') }}"></script>
    <script src="{{ asset('assets/js/student-cost/create-option.js') }}"></script>
    <script src="{{ asset('porto/vendor/bootstrap-datepicker/js/bootstrap-datepicker.min.js') }}"></script>
    <script src="{{ asset('porto/vendor/bootstrap-datepicker/locales/bootstrap-datepicker.id.min.js') }}"></script>
    <script src="{{ asset('porto/vendor/autoNumeric/autoNumeric.min.js') }}"></script>
    <script src="{{ asset('assets/js/input-daterangepicker.js') }}"></script>
    <script src="{{ asset('assets/js/student-cost/general.js') }}"></script>
    <script>
        $('.tbr_master, .tbr_master__finance').addClass('nav-expanded');
        $('.tbr_master__student_cost').addClass('nav-active');
    </script>

    @yield('subblockfootonce')
    @yield('subblockfootmonth')
    @yield('subblockfootyear')
@endsection