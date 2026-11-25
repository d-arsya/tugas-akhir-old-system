@extends('auth.layouts.app')
@section('title')
    Verification
@endsection
@section('content')
    <div class="container">
        <div class="row">
            <div class="col">
                <div class="tbr_auth_wrap">
                    <div class="card tbr_card">
                        <div class="card-header">
                            <h5 class="tbr_title tbr_weight-bold">Verifikasi</h5>
                        </div>
                        <div class="card-body pt-4">
                            <div class="text-center mb-4">
                                <p>
                                    Sebelum melanjutkan, harap periksa email Anda.
                                    Jika Anda tidak menerima link verifikasi silakan klik
                                    tombol di bawah ini.
                                </p>
                            </div>

                            @if (session('success'))
                                <div class="alert tbr_alert-secondary text-center mb-4" role="alert">
                                    Link verifikasi baru telah dikirim ke alamat email Anda.
                                </div>
                            @endif

                            @if (session()->has('error'))
                                <div class="alert tbr_alert-danger text-center mb-4" role="alert">
                                    {{ session('error') }}
                                </div>
                            @endif

                            @if (isset($_COOKIE['verify-email-throttle-end']))
                                <div class="alert tbr_alert-danger text-center mb-4" id="throttle-alert" data-throttle-end="{{ $_COOKIE['verify-email-throttle-end'] }}">
                                    Harap tunggu selama <span id="seconds">00</span> detik, sebelum Anda mengirim email lagi.
                                </div>
                            @endif

                            <form class="d-inline" method="POST" action="{{ route('verification.send') }}">
                                @csrf
                                <input type="hidden" name="id" value="{{ request()->route('id') }}">
                                <button type="submit" anim="ripple" class="btn tbr_btn tbr_btn-primary mx-auto">Kirim link verifikasi</button>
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