@extends('layouts.app')
@section('title')
    {{ $setting->slogan == null ? 'Goes tagline here' : $setting->slogan }}
@endsection
@section('content')
    <div class="container">
        <div class="row">
            <div class="col">
                <div class="card tbr_card">
                    <div class="card-header">
                        <div class="row">
                            <div class="col">
                                <ul class="tbr_wizard_label">
                                    <li class="tbr_active"><span>1</span></li>
                                    <li><span>2</span></li>
                                    <li><span>3</span></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="card-body pt-0">
                        <div class="tbr_wizard_title">
                            <h2 class="tbr_title tbr_weight-bold">Formulir Pendaftaran Santri Baru Tahun Ajaran {{ session('academic_year')->year }}</h2>
                            <p class="m-0 tbr_text-grey tbr_weight-italic">
                                Jalur Pendaftaran : {{ session('academic_year')->type }}
                            </p>
                        </div>
                        <div class="tbr_wizard_content">
                            <div class="row justify-content-center">
                                <div class="col-xl-9 col-lg-9 col-md-9 col-sm-12 col-12">
                                    <div class="alert tbr_alert-warning d-flex justify-content-start align-items-center mb-4" role="alert">
                                        <svg class="mr-3" xmlns="http://www.w3.org/2000/svg" id="Group_5255" data-name="Group 5255" width="24" height="24" viewBox="0 0 24 24">
                                            <rect id="Rectangle_2339" data-name="Rectangle 2339" width="24" height="24" fill="none"/>
                                            <circle id="Ellipse_293" data-name="Ellipse 293" cx="10" cy="10" r="10" transform="translate(2 2)" fill="#ffa800" opacity="0.3"/>
                                            <rect id="Rectangle_2340" data-name="Rectangle 2340" width="2" height="7" rx="1" transform="translate(11 10)" fill="#ffa800"/>
                                            <rect id="Rectangle_2341" data-name="Rectangle 2341" width="2" height="2" rx="1" transform="translate(11 7)" fill="#ffa800"/>
                                        </svg>
                                        {{ session('academic_year')->note }}
                                    </div>
                                </div>
                            </div>
                            <div class="row no-gutters justify-content-center">
                                <div class="col-xl-5 col-lg-6 col-md-9 col-sm-12 col-12">
                                    <form
                                        action="{{ route('register.email.validateEmailData') }}"
                                        method="POST"
                                        class="main-form"
                                        data-redirect="{{ route('register.data.personal') }}"
                                        data-session-url="{{ route('register.email.saveEmailDataToSession') }}"
                                        autocomplete="off"
                                    >
                                        @csrf
                                        <div class="form-group tbr_select-lg">
                                            <label for="level">Kamu ingin mendaftar pada jenjang apa?</label>
                                            <select
                                                name="level_id"
                                                id="level"
                                                class="form-control @error('level_id') is-invalid @enderror"
                                            >
                                                <option value="" selected>Select</option>
                                                @foreach ($levels as $level)
                                                    <option {{ $email->level_id == $level->id ? "selected" : "" }} value="{{ $level->id }}">{{ $level->name }}</option>
                                                @endforeach
                                            </select>
                                            @error('level_id')
                                                <span class="invalid-feedback" role="alert">
                                                    {{ $message }}
                                                </span>
                                            @enderror
                                        </div>

                                        <div class="form-group mb-0">
                                            <label for="email">Untuk informasi penerimaan, kami membutuhkan email kamu</label>
                                            <div class="input-group tbr_input_group_icon-right">
                                                <input
                                                    type="email"
                                                    name="email"
                                                    id="email"
                                                    class="form-control tbr_form_control-lg @error('email') is-invalid @enderror"
                                                    spellcheck="false"
                                                    placeholder="yourmail.address@gmail.com"
                                                    value="{{ $email->email }}"
                                                >
                                                <div class="tbr_icon">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="16" viewBox="0 0 20 16">
                                                        <path id="Path_703" data-name="Path 703" d="M19,4H5A3,3,0,0,0,2,7V17a3,3,0,0,0,3,3H19a3,3,0,0,0,3-3V7a3,3,0,0,0-3-3Zm-.67,2L12,10.75,5.67,6ZM19,18H5a1,1,0,0,1-1-1V7.25l7.4,5.55a1,1,0,0,0,1.2,0L20,7.25V17A1,1,0,0,1,19,18Z" transform="translate(-2 -4)" fill="#abb4be" opacity="0.3"/>
                                                    </svg>
                                                </div>
                                            </div>
                                            @error('email')
                                                <span class="invalid-feedback" role="alert">
                                                    {{ $message }}
                                                </span>
                                            @enderror
                                        </div>

                                        <div class="tbr_wizard_action text-center">
                                            <button type="submit" anim="ripple" class="btn tbr_btn tbr_btn-warning tbr_btn-lg tbr_icon-right d-inline-flex">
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
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('blockfoot')
    <script src="{{ asset('assets/js/register/save-data-to-session.js') }}"></script>
    <script src="{{ asset('assets/js/register/submit-data.js') }}"></script>
    <script>
        var isOperaHigh = (navigator.userAgent.indexOf('OPR/') > -1) && (navigator.userAgent.indexOf('Mobile') > -1) && (navigator.userAgent.indexOf('Presto/') < 0);
        var isOperaExtreme = (navigator.userAgent.indexOf('Opera Mini/') > -1) && (navigator.userAgent.indexOf('Presto/') > -1);
        if (isOperaHigh || isOperaExtreme) {
            alert("Silakan gunakan browser Google Chrome atau Mozzila Firefox, agar fitur dalam applikasi dapat berjalan dengan maksimal.");
        }
        $("select").select2();
    </script>
@endsection