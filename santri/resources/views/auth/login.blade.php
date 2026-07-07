@extends('auth.layouts.app')
@section('title')
    Login
@endsection
@section('content')
    <div class="container">
        <div class="row">
            <div class="col">
                <div class="tbr_auth_wrap">
                    <div class="card tbr_card">
                        <div class="card-header">
                            <h5 class="tbr_title tbr_weight-bold">Login</h5>
                        </div>
                        <div class="card-body py-4">
                            <div class="text-center mb-4">
                                <p>
                                    Silakan masuk ke sistem kami untuk
                                    melihat informasi riwayat pembayaran baru.
                                </p>
                            </div>

							{{-- <div class="alert tbr_alert-danger text-center mb-4">
								Pendaftaran pada tahun ajaran yang kamu ikuti sudah berakhir.
								Kamu sudah tidak diperbolehkan masuk ke sistem PSB.
							</div> --}}

                            @if (session()->has('error'))
                                <div class="alert tbr_alert-danger text-center mb-4">
                                    {{ session('error') }}
                                </div>
                            @endif

                            @if (isset($_COOKIE['login-status']))
                                <div class="alert tbr_alert-danger mb-4" id="throttle-alert" data-throttle-end="{{ $_COOKIE['throttle-end'] }}">
                                    Anda sudah melakukan 5 kali percobaan gagal. Silahkan tunggu setelah <span id="seconds">00</span> detik.
                                    Jika Anda mencoba login pada waktu tersebut, maka IP Anda akan kami banned.
                                </div>
                            @endif

                            <form method="POST" action="{{ route('login') }}">
                                @csrf
                                <div class="form-group">
                                    <input
                                        type="text"
                                        class="form-control @error('nis') is-invalid @enderror"
                                        id="nis"
                                        name="nis"
                                        value="{{ old('nis') }}"
                                        placeholder="Nomor Induk Santri"
                                        spellcheck="false"
                                        required
                                        autofocus
                                    >
                                    @error('nis')
                                        <span class="invalid-feedback" role="alert">
                                            {{ $message }}
                                        </span>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <input
                                        type="password"
                                        class="form-control @error('password') is-invalid @enderror"
                                        id="password"
                                        name="password"
                                        autocomplete="current-password"
                                        placeholder="Password"
                                        spellcheck="false"
                                        required
                                    >
                                    @error('password')
                                        <span class="invalid-feedback" role="alert">
                                            {{ $message }}
                                        </span>
                                    @enderror
                                </div>

                                <div class="row no-gutters mb-3">
                                    <div class="col-6">
                                        <div class="form-group">
                                            <div class="custom-control custom-checkbox">
                                                <input type="checkbox" class="custom-control-input" id="remember" name="remember">
                                                <label class="custom-control-label" for="remember">Remember Me</label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="text-right">
                                            <a href="{{ route('password.request') }}">Forgot Password</a>
                                        </div>
                                    </div>
                                </div>

                                <button type="submit" anim="ripple" class="btn tbr_btn tbr_btn-primary tbr_icon-left mx-auto">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="19" height="20" viewBox="0 0 19 20">
                                        <g id="Group_5660" data-name="Group 5660" transform="translate(19351 14022)">
                                            <rect id="Rectangle_671" data-name="Rectangle 671" width="2" height="12" rx="1" transform="translate(-19339 -14013) rotate(90)" fill="#fff" opacity="0.3"/>
                                            <path id="Path_111" data-name="Path 111" d="M20,7.006a1,1,0,1,1,0-2h1a4,4,0,0,1,4,4v6a4,4,0,0,1-4,4H9a4,4,0,0,1-4-4V9A4,4,0,0,1,9,5h1a1,1,0,1,1,0,2H9A2,2,0,0,0,7,9v6a2,2,0,0,0,2,2H21a2,2,0,0,0,2-2v-6a2,2,0,0,0-2-2Z" transform="translate(-19351 -13997) rotate(-90)" fill="#fff" opacity="0.3"/>
                                            <path id="Path_112" data-name="Path 112" d="M16.793,9.793a1,1,0,0,1,1.414,1.414l-3,3a1,1,0,0,1-1.414,0l-3-3a1,1,0,0,1,1.414-1.414L14.5,12.086Z" transform="translate(-19351.5 -13997.5) rotate(-90)" fill="#fff"/>
                                        </g>
                                    </svg>
                                    Login
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@push('script')
    <script src="https://moment.github.io/luxon/global/luxon.min.js"></script>
    <script>
        if ($("#throttle-alert").length) {
            const DateTime = luxon.DateTime;
            const throttle_end = $("#throttle-alert").data('throttle-end');
            let countDownDate = DateTime.fromSQL(throttle_end).toMillis();

            setInterval(() => {
                let now = DateTime.now().toMillis();
                let distance = countDownDate - now;
                console.log(distance);

                let minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                let seconds = Math.floor((distance % (1000 * 60)) / 1000);

                minutes < 10 ? $("#minutes").html(`0${minutes}`) : $("#minutes").html(minutes);
                seconds < 10 ? $("#seconds").html(`0${seconds}`) : $("#seconds").html(seconds);

                if (distance < 0) {
                    $("#throttle-alert").remove();
                }
            }, 1000);
        }
    </script>
@endpush
