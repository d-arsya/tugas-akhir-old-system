@extends('layouts.app')
@section('title', 'Detail')
@section('blockhead')
    <link rel="stylesheet" href="{{ asset('porto/vendor/summernote/summernote-bs4.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/datatable.css') }}">
    <link rel="stylesheet" href="{{ asset('porto/vendor/datatables/media/css/dataTables.bootstrap4.css') }}">
    <link rel="stylesheet" href="{{ asset('porto/vendor/datatables/fixedColumns.dataTables.min.css') }}">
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
    
    @if($ewalletTransaction->payment_method == 'Bank Transfer (Manual)')
        @include('ewallet.transaction-detail.bank-transfer-detail')
    @elseif($ewalletTransaction->payment_method == 'Cash')
        @include('ewallet.transaction-detail.cash-detail')
    @endif
    @include('ewallet.transaction-detail.update-modal')
    @include('ewallet.transaction-detail.invalid-update-modal')
@endsection
@section('blockfoot')
    <script src="{{ asset('porto/vendor/summernote/summernote.min.js') }}"></script>
    <script src="{{ asset('assets/js/default-ajax2.js') }}"></script>
    <script src="{{ asset('assets/js/modals.js') }}"></script>
    <script src="{{ asset('assets/js/ewallet/update-transaction.js') }}"></script>
    <script>
        $(function() {
            $('#invalid_note').summernote({
                height: 120,
                toolbar: [
                    ['font', ['bold', 'italic', 'underline', 'clear']],
                    ['para', ['ul', 'ol', 'paragraph']],
                ]
            });
        });

        $('.tbr_ewallet').addClass('nav-expanded');
        $('.tbr_ewallet .tbr_ewallet__account').addClass('nav-active');
        $('.tbr_ewallet .tbr_circle').removeClass('tbr_bg-primary').addClass('tbr_bg-warning');
    </script>
@endsection
