@extends('layouts.app')
@section('title')
    Scan Barcode Santri
@endsection
@section('blockhead')
    <style>
        .scan-region-highlight-svg {
            stroke: white !important;
        }
    </style>
@endsection
@section('workspace', 'tbr_workspace_bg')
@section('page-title')
    <div class="tbr_page_title">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center">
                <h2 class="tbr_title">Scan Barcode Santri</h2>
                <ul class="tbr_breadcrumbs">
                    <li>
                        <a href="{{ route('profile') }}">
                            <div class="d-flex align-items-center">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="17.328" viewBox="0 0 18 17.328">
                                    <path id="Path_113" data-name="Path 113"
                                        d="M3.957,8.415l7.521-4.6a1,1,0,0,1,1.043,0l7.521,4.6A2,2,0,0,1,21,10.122V19a2,2,0,0,1-2,2H5a2,2,0,0,1-2-2V10.122A2,2,0,0,1,3.957,8.415ZM10,13a1,1,0,0,0-1,1v3a1,1,0,0,0,1,1h4a1,1,0,0,0,1-1V14a1,1,0,0,0-1-1Z"
                                        transform="translate(-3 -3.672)" fill="#e4007e" fill-rule="evenodd" />
                                </svg>
                            </div>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('ewallet.index') }}" class="ms-2">Scan Barcode Santri</a>
                    </li>
                    <li>
                        <span class="ms-2">Transaksi</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
@endsection
@section('content')
    <div class="container">
        @if (session()->has('error'))
            <div class="alert tbr_alert-danger text-center mt-lg-5 mb-0">
                {{ session()->get('error') }}
            </div>
        @endif
        <div class="d-none">
            @include('layouts.sidebar-left')
        </div>
        {{-- <div id="reader" class="mt-5" width="600px"></div> --}}
        <div class="d-flex justify-content-center mt-5 mw-100">
            <div class="position-relative mx-3">
                <video id="qr-video" class="mw-100 rounded-4">
                </video>
                <button class="btn tbr_btn tbr_btn-dark p-2 position-absolute d-none" id="flashButton"
                    style="top: 20px;right: 20px;">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                        xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M10.3574 18.5882V12.616H7.64279C7.51929 12.6143 7.39881 12.5776 7.29539 12.5101C7.19197 12.4426 7.10987 12.3471 7.05866 12.2347C7.00744 12.1223 6.98923 11.9977 7.00613 11.8753C7.02304 11.753 7.07437 11.638 7.15415 11.5437L13.4793 4.21412C13.5691 4.1168 13.6859 4.04849 13.8147 4.01794C13.9435 3.98739 14.0785 3.996 14.2025 4.04265C14.3264 4.0893 14.4336 4.17188 14.5103 4.2798C14.587 4.38773 14.6297 4.5161 14.633 4.64846V10.7293H17.3477C17.4724 10.7317 17.594 10.7691 17.6985 10.8373C17.803 10.9056 17.8862 11.0018 17.9386 11.1151C17.9909 11.2283 18.0104 11.354 17.9947 11.4778C17.979 11.6016 17.9288 11.7185 17.8499 11.8151L11.6062 19.0497C11.545 19.2153 11.4205 19.3498 11.2601 19.4236C11.0998 19.4974 10.9167 19.5045 10.7511 19.4433C10.5855 19.3821 10.451 19.2577 10.3772 19.0973C10.3033 18.9369 10.2962 18.7538 10.3574 18.5882Z"
                            fill="#F8F8F8" />
                    </svg>
                </button>
            </div>

        </div>
        <div class="alert tbr_alert-danger text-center mt-5 mb-0">
            Letakkan QR code santri pada bingkai
        </div>
    </div>
    @include('e-wallet.partials.modal-scan-again')
    @include('e-wallet.partials.modal-blocked-scan')
@endsection
@section('blockfoot')
    <script src={{ asset('assets/js/qr-scanner.umd.min.js') }}></script>
    <script src="{{ asset('assets/js/default-ajax.js') }}"></script>
    <script>
        const video = document.getElementById('qr-video');
        let qrUrl = "{{ route('transactions.scan_validate_qr_code', $ewalletTransaction->id) }}"

        let qrScanner;
        const stack_topleft = {
            dir1: "down",
            dir2: "left",
            push: "bottom",
            spacing1: 50,
            spacing2: 100
        }

        /**
         * Fungsi untuk memulai ulang kamera
         */
         function scanAgain() {
             qrScanner.start();
        }

        $(async function() {

            /**
             * Inisiasi QRCode scanner
             */
            let hasCamera = await QrScanner.hasCamera();
            if (!hasCamera) {

                new PNotify({
                    title: "Gagal!",
                    text: "Device tidak mendukung kamera",
                    addclass: "notification-error",
                    icon: "tbr_icon_error",
                    type: "error",
                    stack: stack_topleft,
                    width: "348px",
                    buttons: {
                        sticker: false
                    }
                })
            } else {
                try {
                    qrScanner = new QrScanner(video, result => {
                        qrScanner.stop();

                        // Ajax call
                        $.ajax({
                            url: qrUrl,
                            type: "POST",
                            data: {
                                "qr": result.data,
                                "_token": "{{ csrf_token() }}"
                            },
                            dataType: "json",
                            success: function(res) {
                                window.location = res.redirect
                            },
                            error: function(res) {
                                let errorList = ""
                                if (typeof res.responseJSON.errors === "object") {
                                    $.each(res.responseJSON.errors, function(key, value) {
                                        if (value.length > 1) {
                                            $.each(value, function(key, value) {
                                                errorList += value + "<br/>"
                                            })
                                        } else {
                                            errorList += value + "<br/>"
                                        }
                                    })
                                } else {
                                    errorList += res.responseJSON.message
                                }

                                // $("#modalScanAgain").modal('show');
                                $(".tbr_ewallet--warning").text(errorList);

                                if (res.responseJSON?.status === "session_expired") {
                                    setTimeout(function() {
                                        window.location.reload()
                                    }, 1000)
                                }
                                if(res.responseJSON.is_blocked){
                                    $("#modalBlockedScan").modal('show');
                                }else{
                                    $("#modalScanAgain").modal('show');
                                }
                                
                            }
                        });

                    }, {
                        returnDetailedScanResult: true,
                        highlightScanRegion: true,
                        maxScansPerSecond: 10
                    });
                    await qrScanner.start();
                    let hasFlash = await qrScanner.hasFlash();
                    if (hasFlash) {
                        $("#flashButton").removeClass('d-none');
                    }
                } catch (err) {
                    if (err.toString().includes("Camera not found.")) {
                        new PNotify({
                            title: "Gagal!",
                            text: 'Silahkan memberi izin untuk akses kamera',
                            addclass: "notification-error",
                            icon: "tbr_icon_error",
                            type: "error",
                            stack: stack_topleft,
                            width: "348px",
                            buttons: {
                                sticker: false
                            }
                        })
                    } else {
                        alert(err);
                    }
                }
            }

            /**
             * Jika tombol flashbutton dipencet
             */
            $("#flashButton").on('click', async function(e) {
                e.preventDefault();
                if (qrScanner) {
                    await qrScanner.toggleFlash();
                    let isFlashOn = await qrScanner.isFlashOn();
                    if (isFlashOn) {
                        $(this).removeClass('tbr_btn-dark');
                        $(this).addClass('tbr_btn-warning');
                    } else {
                        $(this).removeClass('tbr_btn-warning');
                        $(this).addClass('tbr_btn-dark');

                    }
                }
                // alert(qrScanner);
            });
        })
    </script>
@endsection
