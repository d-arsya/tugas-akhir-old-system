@extends('layouts.app')
@section('title')
    Dompet Digital
@endsection
@section('blockhead')
@endsection
@section('workspace', 'tbr_workspace_bg')
@section('page-title')
    <div class="tbr_page_title">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center">
                <h2 class="tbr_title">Aktivasi Dompet Digital</h2>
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
                        <a href="{{ route('ewallet.index') }}" class="ms-2">Dompet Digital</a>
                    </li>
                    <li>
                        <a href="{{ route('ewallet.index') }}" class="ms-2">Transaksi</a>
                    </li>
                    <li>
                        <span class="ms-2">Detail</span>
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
                @if ($ewalletTransaction->status == 'invalid')
                    <div class="card mt-lg-5 mb-4 mb-lg-n3 tbr_card_dashboard">
                        <div class="card-body p-4">
                            <div class="d-flex">
                                <img class="me-3" src="{{ asset('assets/svg/icons/Admin-Info.svg') }}" alt="icon">
                                <div>
                                    <h5 class="tbr_weight-bold">Info</h5>
                                    <p class="mb-0">
                                        {!! $ewalletTransaction->invalid_note !!}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
                <div class="card mt-lg-5 tbr_card_dashboard">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between">
                            <div>
                                <div class="d-flex align-items-center mb-2">
                                    <h5 class="tbr_weight-bold mb-0 me-2">{{ $ewalletTransaction->name }}</h5>
                                    <img src="{{ $ewalletTransaction->icon_status_path }}" alt="icon">
                                </div>
                                <p class="mb-0">
                                    {{ formatFromTo($ewalletTransaction->created_at, 'Y-m-d H:i:s', 'l, d F Y \j\a\m H:i') }}
                                </p>
                                <p class="mb-0">{{ formatFromTo('2023-09-12', 'Y-m-d H:i:s', 'l, d F Y \j\a\m H:i') }}</p>
                            </div>
                            <div>
                                {!! $ewalletTransaction->status_label !!}
                            </div>
                        </div>
                        @if ($ewalletTransaction->status == 'process')
                            <div class="alert tbr_alert tbr_alert-success mt-4">
                                <p class="text-center tbr_weight-bold m-0">
                                    Kamu sudah melakukan konfirmasi dan berhasil kami terima. Mohon ditunggu ya 😊
                                </p>
                            </div>
                        @endif

                        @if ($ewalletTransaction->payment_method == 'Bank Transfer (Manual)')
                            @include('e-wallet.bank-transfer-transaction-detail')
                        @elseif($ewalletTransaction->payment_method == 'Cash')
                            @include('e-wallet.cash-transaction-detail')
                        @elseif($ewalletTransaction->payment_method == 'E-Wallet')
                            @include('e-wallet.transaction-history.detail')
                        @endif

                        @if ($ewalletTransaction->payment_note)
                            <div class="d-flex justify-content-center align-items-center mt-4 mb-3">
                                <div class="w-50">
                                    <p class="text-center tbr_text-grey mb-2">Catatan Kamu</p>
                                    <p>{{ $ewalletTransaction->payment_note }}</p>
                                </div>
                            </div>
                        @endif
                        <hr>
                        <p class="text-center">Jika ada pertanyaan terkait transaksi ini, silakan langsung menghubungi
                            bagian pembayaran Pondok ROJA.</p>
                    </div>
                </div>
            </div>
            <a href="{{ route('ewallet.index') }}" class="btn tbr_btn-back p-2 me-2">
                <img src="{{ asset('assets/svg/icons/Arrow-Left.svg') }}" alt="icon">
            </a>
        </div>
    </div>
@endsection
@section('blockfoot')
    <script>
        $(document).ready(function() {
            $('.tbr_copy_button').on('click', function(e) {
                e.preventDefault();
                $('.tbr_copy_code').select();
                document.execCommand('copy');

                $(this).tooltip('show');
            }).on("mouseleave", function() {
                setTimeout(() => {
                    $(this).tooltip('hide');
                }, 500);
            });
        });
    </script>
@endsection
