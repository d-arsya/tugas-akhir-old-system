@extends('layouts.app')
@section('title')
Isi Saldo
@endsection
@section('blockhead')
@endsection
@section('workspace', 'tbr_workspace_bg')
@section('page-title')
    <div class="tbr_page_title">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center">
                <h2 class="tbr_title">Isi Saldo</h2>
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
                        <a href="{{ route('ewallet.index') }}" class="ms-2">Isi Saldo</a>
                    </li>
                    <li>
                        <span class="ms-2">Bank Transfer</span>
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
                        <div class="alert tbr_alert-info mb-5">
                            <h5 class="tbr_weight-bold tbr_text-info text-center tbr_fs-20px my-1">Isi saldo via bank transfer</h5>
                        </div>
                        <div class="d-flex flex-column flex-md-row mb-5">
                            <img class="me-5" src="{{ asset('assets/svg/illustration/bank-transfer/Request.svg') }}" alt="illustration">
                            <div class="d-flex mt-4">
                                <div class="me-4 mx-lg-4">
                                    <div class="tbr_circle tbr_circle-info tbr_fs-20px tbr_weight-bold">1</div>
                                </div>
                                <div>
                                    <h5 class="tbr_weight-bold">Buat permintaan</h5>
                                    <p>Kamu harus melakukan permintaan (transaksi) terlebih dahulu.</p>
                                    <p>
                                        Pergi ke dashboard dompet kamu → klik tombol isi saldo → pilih bank transfer
                                        → masukkan nominal → klik tombol <span class="tbr_text-info">Selanjutnya</span>
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="d-flex flex-column flex-md-row mb-5">
                            <img class="me-5" src="{{ asset('assets/svg/illustration/bank-transfer/ATM-Mechine.svg') }}" alt="illustration">
                            <div class="d-flex mt-4">
                                <div class="me-4 mx-lg-4">
                                    <div class="tbr_circle tbr_circle-info tbr_fs-20px tbr_weight-bold">2</div>
                                </div>
                                <div>
                                    <h5 class="tbr_weight-bold">Transfer</h5>
                                    <p>Kamu harus harus melakukan transfer ke nomor rekening di bawah ini terlebih dahulu.</p>
                                    <img class="tbr_w-lg-230px mb-4" src="{{ asset('assets/svg/icons/BSI-Bank.svg') }}" alt="illustration">
                                    <div>
                                        <div class="d-flex">
                                            <input type="text" value="9898 6652 2522 888" class="tbr_copy_code">
                                            <h5 class="tbr_weight-bold tbr_fs-20px me-3">9898 6652 2522 888</h5>
                                            <a
                                                href="#"
                                                class="tbr_copy_button tbr_weight-bold tbr_text-info"
                                                data-toggle="tooltip"
                                                data-placement="top"
                                                data-trigger="manual"
                                                title="Nomor rekening berhasil disalin."
                                            >
                                                <img src="{{ asset('assets/svg/icons/eWallet-Copy.svg') }}" alt="icon">
                                                Salin
                                            </a>
                                        </div>
                                        <p class="mb-0">A.n. Tabungan Pondok ROJA</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="d-flex flex-column flex-md-row mb-5">
                            <img class="me-5" src="{{ asset('assets/svg/illustration/bank-transfer/People.svg') }}" alt="illustration">
                            <div class="d-flex mt-4">
                                <div class="me-4 mx-lg-4">
                                    <div class="tbr_circle tbr_circle-info tbr_fs-20px tbr_weight-bold">3</div>
                                </div>
                                <div>
                                    <h5 class="tbr_weight-bold">Konfirmasi</h5>
                                    <p>Bila sudah transfer, segera lakukan konfirmasi pada transaksi yang statusnya masih <span class="tbr_weight-bold">Menunggu</span>.</p>
                                    <div class="alert tbr_alert-primary">
                                        Saldo kamu tidak akan bertambah bila belum melakukan konfirmasi dan disetujui.
                                    </div>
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
