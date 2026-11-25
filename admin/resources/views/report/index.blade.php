@extends('layouts.app')
@section('title', 'Laporan')
@section('blockhead')

@endsection
@section('content')
    <header class="page-header">
        <h2>Laporan</h2>
        <div class="right-wrapper text-right">
            <ol class="breadcrumbs">
                <li>
                    <a href="{{ url('/') }}">
                        <i class="bx bx-home-alt" aria-hidden="true"></i>
                    </a>
                </li>
                <li>
                    <span>Laporan</span>
                </li>
            </ol>
        </div>
    </header>

    <div>
        <h5>Laporan pembayaran santri</h5>
        <p>Silakan pilih terlebih dahulu :</p>
    </div>

    <div class="tbr_report_main">
        <div class="row">
            <div class="col-lg-4 mb-4 mb-lg-0">
                <a href="{{ route('report.income') }}" class="card tbr_card h-100">
                    <div class="card-body position-relative">
                        <div class="d-flex">
                            <div class="mr-3">
                                <img src="{{ asset('assets/svg/icons/Laporan Pemasukkan.svg') }}" alt="icon">
                            </div>
                            <div class="mb-3">
                                <h6 class="font-weight-bold text-warning">Laporan Pemasukkan</h6>
                                <p class="text-color-grey line-height-7">Laporan uang masuk dari riwayat pembayaran santri secara umum dan uang masuk dikelompokkan berdasarkan akun.</p>
                            </div>
                        </div>
                        <div class="position-absolute bottom-0 right-0 p-3">
                            <button class="btn tbr_btn tbr_btn-secondary p-2 ml-2">
                                <svg id="Group_2494" data-name="Group 2494" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
                                    <path class="tbr_except" id="Path_294" data-name="Path 294" d="M24,0H0V24H24Z" fill="none" fill-rule="evenodd"></path>
                                    <rect class="tbr_except" id="Rectangle_1086" data-name="Rectangle 1086" width="2" height="13.961" rx="1" transform="translate(5.039 13) rotate(-90)" fill="#FFFFFF" opacity="0.3"></rect>
                                    <path class="tbr_except" id="Path_295" data-name="Path 295" d="M1.707.293A1,1,0,0,0,.293,1.71l6,6.01a1,1,0,0,0,1.383.03l6-5.509A1,1,0,0,0,12.324.764L7.03,5.625Z" transform="translate(10.991 19) rotate(-90)" fill="#FFFFFF"></path>
                                </svg>
                            </button>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-lg-4">
                <a href="{{ route('report.arrear') }}" class="card tbr_card h-100">
                    <div class="card-body position-relative">
                        <div class="d-flex">
                            <div class="mr-3">
                                <img src="{{ asset('assets/svg/icons/Laporan Tunggakan.svg') }}" alt="icon">
                            </div>
                            <div class="mb-3">
                                <h6 class="font-weight-bold text-warning">Laporan Tunggakan</h6>
                                <p class="text-color-grey line-height-7">Tagihan-tagihan yang sudah over due dan belum dibayarkan oleh santri.</p>
                            </div>
                        </div>
                        <div class="position-absolute bottom-0 right-0 p-3">
                            <button class="btn tbr_btn tbr_btn-secondary p-2 ml-2">
                                <svg id="Group_2494" data-name="Group 2494" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
                                    <path class="tbr_except" id="Path_294" data-name="Path 294" d="M24,0H0V24H24Z" fill="none" fill-rule="evenodd"></path>
                                    <rect class="tbr_except" id="Rectangle_1086" data-name="Rectangle 1086" width="2" height="13.961" rx="1" transform="translate(5.039 13) rotate(-90)" fill="#FFFFFF" opacity="0.3"></rect>
                                    <path class="tbr_except" id="Path_295" data-name="Path 295" d="M1.707.293A1,1,0,0,0,.293,1.71l6,6.01a1,1,0,0,0,1.383.03l6-5.509A1,1,0,0,0,12.324.764L7.03,5.625Z" transform="translate(10.991 19) rotate(-90)" fill="#FFFFFF"></path>
                                </svg>
                            </button>
                        </div>
                    </div>
                </a>
            </div>
        </div>
        <hr class="solid my-5" />
    </div>
@endsection
@section('blockfoot')
    <script>
        $('.tbr_report .nav-link').addClass('nav-active');
    </script>
@endsection