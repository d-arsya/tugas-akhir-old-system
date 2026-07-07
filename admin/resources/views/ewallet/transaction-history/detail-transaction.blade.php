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
                    <a href="{{ route('ewallet.transaction.history') }}">Transaksi</a>
                </li>
                <li>
                    <span>Detail</span>
                </li>
            </ol>
        </div>
    </header>
    <div class="row">
        <div class="col-12 col-lg-6">
            @include('ewallet.transaction-history.card-user')
        </div>
        <div class="col-12 col-lg-6 mt-3 mt-lg-0">
            @include('ewallet.transaction-history.card-transaction')
        </div>
        <a href="{{ url()->previous() }}" anim="ripple" class="btn tbr_btn tbr_btn-light-info w-50 mt-4 mx-auto"
            data-dismiss="modal">Kembali</a>
    </div>

@endsection
@section('blockfoot')
    <script>
        $('.tbr_ewallet').addClass('nav-expanded');
        $('.tbr_ewallet .tbr_ewallet__transaction_history').addClass('nav-active');
        $('.tbr_ewallet .tbr_circle').removeClass('tbr_bg-primary').addClass('tbr_bg-warning');
    </script>
@endsection
