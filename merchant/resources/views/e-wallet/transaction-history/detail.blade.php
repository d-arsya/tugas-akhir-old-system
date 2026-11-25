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
                <h2 class="tbr_title">Detail Riwayat Transaksi</h2>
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
                        <a href="{{ route('ewallet.index') }}" class="ms-2">Riwayat Transaksi</a>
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
                <div class="card mt-lg-5 tbr_card_dashboard">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between">
                            <div>
                                <div class="d-flex align-items-center mb-2">
                                    @if ($ewalletTransaction->type == 'purchase')
                                        @if ($ewalletTransaction->status == 'waiting')
                                            @if ($ewalletTransaction->ewalletTransactionDetail()->exists())
                                                <h5 class="tbr_weight-bold mb-0 me-2">Menunggu Konfirmasi Transaksi</h5>
                                            @else
                                                <h5 class="tbr_weight-bold mb-0 me-2">Menunggu Scan Barcode Santri</h5>
                                            @endif
                                        @elseif($ewalletTransaction->status == 'valid')
                                            <h5 class="tbr_weight-bold mb-0 me-2">Penjualan Berhasil</h5>
                                        @endif
                                    @endif
                                    <img src="{{ $ewalletTransaction->icon_status_path }}" alt="icon">
                                </div>
                                <p class="mb-0">
                                    {{ formatFromTo($ewalletTransaction->created_at, 'Y-m-d H:i:s', 'l, d F Y \j\a\m H:i') }}
                                </p>
                            </div>
                            <div>
                                {!! $ewalletTransaction->status_label !!}
                            </div>
                        </div>
                        @include('e-wallet.transaction-history.partials.card-payment')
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
