@extends('auth.layouts.app')
@section('title')
    Forgot Password
@endsection
@section('content')
    <div class="container">
        <div class="row">
            <div class="col">
                <div class="tbr_auth_wrap">
                    <div class="card tbr_card">
                        <div class="card-header">
                            <h5 class="tbr_title tbr_weight-bold">Forgot Password</h5>
                        </div>
                        <div class="card-body py-4">

                            <div class="text-center mb-4">
                                <p>
                                    Masukkan alamat email kamu pada form di
                                    bawah untuk meminta tautan reset password.
                                </p>
                            </div>

                            @if (session('status'))
                                <div class="alert tbr_alert-secondary text-center mb-4" role="alert">
                                    {{ session('status') }}
                                </div>
                            @endif

                            @if (isset($_COOKIE['reset-password-throttle-end']))
                                <div class="alert tbr_alert-danger text-center mb-4" id="throttle-alert" data-throttle-end="{{ $_COOKIE['reset-password-throttle-end'] }}">
                                    Harap tunggu setelah <span id="seconds">00</span> detik, sebelum mengirim email lagi.
                                </div>
                            @endif

                            {{-- <form method="POST" action="{{ route('password.email') }}"> --}}
                            <form method="POST" action="{{ route('password.email') }}">
                                @csrf
                                <div class="form-group mb-4">
                                    <input 
                                        type="email" 
                                        class="form-control @error('email') is-invalid @enderror" 
                                        id="email" 
                                        name="email" 
                                        value="{{ old('email') }}" 
                                        autocomplete="email"
                                        placeholder="Email"
                                        required 
                                        autofocus
                                    >
                                    @error('email')
                                        <span class="invalid-feedback" role="alert">
                                            {{ $message }}
                                        </span>
                                    @enderror
                                </div>

                                <button type="submit" anim="ripple" class="btn tbr_btn tbr_btn-primary mx-auto">Submit</button>
                                <div class="text-center">
                                    <p class="pt-2 mt-4 mb-0">
                                        Anda sudah ingat?
                                        <a href="{{ url('/') }}">Login</a>
                                    </p>
                                </div>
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

                let seconds = Math.floor((distance % (1000 * 60)) / 1000);

                seconds < 10 ? $("#seconds").html(`0${seconds}`) : $("#seconds").html(seconds);

                if (distance < 0) {
                    $("#throttle-alert").remove();
                }
            }, 1000);
        }
    </script>
@endpush