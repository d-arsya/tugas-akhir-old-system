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

<div class="tbr_custom_row justify-content-center">
    <div class="tbr_col_info w-lg-50 w-md-50 w-xl-50 w-sm-100 mx-0">
        <div class="card tbr_card">
            <div class="card-body p-4">
                <img class="mx-auto d-block mb-3" src="{{ asset('assets/svg/icons/eWallet-With-Draw.svg') }}"
                    alt="icon">
                <form action="{{ route('ewallet.withdraw', $ewallet->id) }}" method="post" autocomplete="off" id="withdraw_form">
                    @csrf
                    <h5 class="tbr_weight-bold text-center">Tarik saldo</h5>
                    <p class="text-center">Minta {{ $ewallet->ewalletable_type == 'App\Models\Student' ? 'santri' :
                        'merchant' }} untuk memasukkan pin dompet <br>
                        dengan keyboard yang Anda punya.</p>
                    <div class="tbr_alert_wrapper"></div>
                    <div class="my-3">
                        <div class="tbr_pincode" id="tbr_ewallet_pin"></div>
                    </div>
                    <div class="d-flex justify-content-between px-3">
                        <a href="{{ route('ewallet.detail', $ewallet->id) }}" anim="ripple" class="btn tbr_btn tbr_btn-light mr-2">Batal</a>
                        <a href="#" data-url="{{ route('ewallet.validatePin', $ewallet->id) }}" anim="ripple"
                            class="btn tbr_btn tbr_btn-info tbr_withdraw_validate_pin_btn">
                            <div class="tbr_btn_text">Konfirmasi</div>
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
@section('blockfoot')
<script src="https://cdn.jsdelivr.net/npm/pincode-input@0.4.2/dist/pincode-input.min.js"></script>
<script src="{{ asset('assets/js/custom-default-ajax.js') }}"></script>
<script src="{{ asset('assets/js/ewallet/validate-pin.js') }}"></script>
<script>
        $('html').addClass('sidebar-left-collapsed');

        $('.tbr_ewallet .nav-link').addClass('nav-active');
        $('.tbr_ewallet .tbr_circle').removeClass('tbr_bg-primary').addClass('tbr_bg-warning');
</script>
@endsection
