@extends('layouts.app')
@section('title')
Pengaturan Pin
@endsection
@section('blockhead')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/pincode-input@0.4.2/dist/pincode-input.min.css" />
@endsection
@section('workspace', 'tbr_workspace_bg')
@section('page-title')
    <div class="tbr_page_title">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center">
                <h2 class="tbr_title">Pengaturan Pin</h2>
                <ul class="tbr_breadcrumbs">
                    <li>
                        <a href="{{ route('profile') }}">
                            <div class="d-flex align-items-center">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="17.328" viewBox="0 0 18 17.328">
                                    <path id="Path_113" data-name="Path 113" d="M3.957,8.415l7.521-4.6a1,1,0,0,1,1.043,0l7.521,4.6A2,2,0,0,1,21,10.122V19a2,2,0,0,1-2,2H5a2,2,0,0,1-2-2V10.122A2,2,0,0,1,3.957,8.415ZM10,13a1,1,0,0,0-1,1v3a1,1,0,0,0,1,1h4a1,1,0,0,0,1-1V14a1,1,0,0,0-1-1Z" transform="translate(-3 -3.672)" fill="#e4007e" fill-rule="evenodd"/>
                                </svg>
                            </div>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('ewallet.index') }}" class="ms-2">Dompet Digital</a>
                    </li>
                    <li>
                        <span class="ms-2">Pengaturan Pin</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
@endsection
@section('content')
    <div class="container tbr_ewallet">
        <div class="row">
            <div class="col-lg-3">
                @include('layouts.sidebar-left')
            </div>
            <div class="col-lg-9">
                <div class="card mt-lg-5 tbr_card_dashboard">
                    <div class="card-body tbr_bg_secret">
                        <div id="tbr_prev_pin">
                            <div class="d-flex flex-column align-items-center">
                                <div class="mt-2 mb-4">
                                    <img src="{{ asset('assets/svg/icons/Secret-Key.svg') }}" alt="Secret-Key.svg">
                                </div>
                                <h5 class="text-center tbr_weight-bold">Masukkan pin lama</h5>
                                <p class="text-center">Demi keamanan, masukkan pin lama kamu terlebih dahulu ya.</p>
                                <div class="tbr_alert_wrapper"></div>
                                <div class="my-3">
                                    <div class="tbr_pincode" id="tbr_ewallet_prev_pin"></div>
                                </div>
                            </div>
                            @if (isset($_COOKIE['throttle-end-' . auth()->user()->id]))
                                <div class="row justify-content-center">
                                    <div class="col-lg-6">
                                        <div class="alert tbr_alert-danger border-0" id="throttle-alert-{{ auth()->user()->id }}" data-throttle-end="{{ $_COOKIE['throttle-end-' . auth()->user()->id] }}">
                                            <span>
                                                Anda sudah mengirim email 5 kali. <br>
                                                Silahkan tunggu setelah <span id="minutes">00</span> menit <span id="seconds">00</span> detik.
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            @endif
                            <div class="d-flex align-items-center justify-content-between">
                                <p class="mb-0">Kamu lupa? <a id="tbr_email_reset_pin" href="{{ route('ewallet.sendEmailResetPin') }}">reset pin</a></p>
                                <a href="#" data-url="{{ route('ewallet.prevPinValidation') }}" class="btn tbr_btn tbr_btn-info tbr_next">
                                    <div class="tbr_btn_text">Selanjutnya</div>
                                </a>
                            </div>
                        </div>
                        <div class="d-none" id="tbr_validate_pin">
                            <div class="d-flex flex-column align-items-center">
                                <div class="mt-2 mb-4">
                                    <img src="{{ asset('assets/svg/icons/Secret-Key.svg') }}" alt="Secret-Key.svg">
                                </div>
                                <h5 class="text-center tbr_weight-bold">Pengaturan Pin</h5>
                                <p class="text-center">Biar dompet kamu aman, pastikan kamu menggantinya secara berkala ya.</p>
                                <div class="tbr_alert_wrapper"></div>
                                <div class="my-3">
                                    <div class="tbr_pincode" id="tbr_ewallet_pin"></div>
                                </div>
                            </div>
                            <div class="d-flex justify-content-between">
                                <a href="{{ route('ewallet.index') }}" class="btn tbr_btn tbr_btn-light-grey me-3">Batal</a>
                                <a href="#" data-url="{{ route('ewallet.pinValidation') }}" class="btn tbr_btn tbr_btn-info tbr_next">
                                    <div class="tbr_btn_text">Selanjutnya</div>
                                </a>
                            </div>
                        </div>
                        <div class="d-none" id="tbr_confirm_pin">
                            <div class="d-flex flex-column align-items-center">
                                <div class="mt-2 mb-4">
                                    <img src="{{ asset('assets/svg/icons/Secret-Key.svg') }}" alt="Secret-Key.svg">
                                </div>
                                <h5 class="text-center tbr_weight-bold">Konfirmasi pin</h5>
                                <p class="text-center">Untuk memastikan kamu ingat, masukkan ulang pin di bawah ini ya.</p>
                                <div class="tbr_alert_wrapper"></div>
                                <div class="my-3">
                                    <div class="tbr_pincode" id="tbr_ewallet_pin_confirm"></div>
                                </div>
                            </div>
                            <div class="d-flex justify-content-between">
                                <button class="btn tbr_btn tbr_btn-light-grey me-3" id="tbr_reset_pin">Ulangi</button>
                                <a href="#" data-url="{{ route('ewallet.updatePin') }}" class="btn tbr_btn tbr_btn-info tbr_next">
                                    <div class="tbr_btn_text">Selanjutnya</div>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('blockfoot')
    <script src="https://cdn.jsdelivr.net/npm/pincode-input@0.4.2/dist/pincode-input.min.js"></script>
    <script src="https://moment.github.io/luxon/global/luxon.min.js"></script>
    <script src="{{ asset('assets/js/e-wallet/update-pin.js') }}"></script>
    <script>
        var merchantId = "{{ auth()->user()->id }}";
        var prevPincodeInputValue = "";
        var prevPincodeInput = new PincodeInput('#tbr_ewallet_prev_pin', {
            count: 6,
            secure: true,
            previewDuration: 200,
            onInput: (value) => {
                prevPincodeInputValue = value;

                if (value.length == 6) {
                    $("#tbr_ewallet_prev_pin .pincode-input:last-child").blur();
                }
            }
        });

        $(function() {
            $("#tbr_ewallet_prev_pin .pincode-input:first-child").trigger('focus');

            $("#tbr_reset_pin").on("click", function() {
                $("#tbr_validate_pin").removeClass("d-none");
                $("#tbr_confirm_pin").addClass("d-none");

                $(".pincode-input").each(function(index, el) {
                    $(el).val(null);
                });

                $("#tbr_validate_pin").find(".tbr_alert_wrapper").html("")

                $(".pincode-input:first-child").focus();
            });
        });
    </script>
    <script src="{{ asset('assets/js/e-wallet/email-throttle.js') }}"></script>
@endsection