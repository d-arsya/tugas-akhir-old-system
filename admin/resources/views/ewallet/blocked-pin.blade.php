@extends('layouts.app')
@section('title', 'Detail')
@section('blockhead')
<link rel="stylesheet" href="{{ asset('assets/css/ewallet/detail-transaction.css') }}">

@endsection
@section('content')
<header class="page-header">
    <h2>Detail</h2>
    <div class="right-wrapper text-right">
        <ol class="breadcrumbs">
            <li>
                <a href="{{ url('/') }}">
                    <i class="bx bx-home-alt" aria-hidden="true"></i>
                </a>
            </li>
            <li>
                <a href="{{ route('ewallet') }}">Dompet</a>
            </li>
            <li>
                <a href="{{ route('ewallet.detail', ['ewallet' => $ewallet->id]) }}">Transaksi</a>
            </li>
            <li>
                <span>Detail</span>
            </li>
        </ol>
    </div>
</header>

<div class="tbr_custom_row justify-content-center">
    <div class="tbr_col_info w-lg-50 w-md-50 w-xl-50 w-sm-100 mx-0">
        <div class="card tbr_card">
            <div class="card-body p-4">
                <img class="mx-auto d-block mb-3" src="{{ asset('assets/svg/icons/ic_ewallet_blocked.svg') }}"
                    alt="icon">
                <h5 class="tbr_weight-bold text-center">Akun Anda telah diblokir</h5>
                <p class="text-center">Hubungi Kasir E-Wallet untuk mengaktifkan kembali akun dompet digital Anda dan membuat pin baru.</p>
                <div class="d-flex justify-content-center">
                    <a href="{{ route('ewallet.detail', ['ewallet' => $ewallet->id]) }}" anim="ripple"
                        class="btn tbr_btn tbr_btn-info tbr_withdraw_validate_pin_btn">
                        <div class="tbr_btn_text">Kembali</div>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@section('blockfoot')
<script>
        $('html').addClass('sidebar-left-collapsed');

        $('.tbr_ewallet .nav-link').addClass('nav-active');
        $('.tbr_ewallet .tbr_circle').removeClass('tbr_bg-primary').addClass('tbr_bg-warning');
</script>
@endsection
