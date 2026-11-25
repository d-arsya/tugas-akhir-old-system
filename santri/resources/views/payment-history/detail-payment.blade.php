@extends('layouts.app')
@section('title')
Detail Tagihan
@endsection
@section('blockhead')
    <link rel="stylesheet" href="{{ asset('assets/css/student-payment/custom-detail.css') }}">
@endsection
@section('workspace', 'tbr_workspace_bg')
@section('page-title')
    <div class="tbr_page_title">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center">
                <h2 class="tbr_title">Pembayaran Santri</h2>
                <ul class="tbr_breadcrumbs">
                    <li>
                        <a href="{{ route('paymentHistory') }}">
                            <div class="d-flex align-items-center">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="17.328" viewBox="0 0 18 17.328">
                                    <path id="Path_113" data-name="Path 113" d="M3.957,8.415l7.521-4.6a1,1,0,0,1,1.043,0l7.521,4.6A2,2,0,0,1,21,10.122V19a2,2,0,0,1-2,2H5a2,2,0,0,1-2-2V10.122A2,2,0,0,1,3.957,8.415ZM10,13a1,1,0,0,0-1,1v3a1,1,0,0,0,1,1h4a1,1,0,0,0,1-1V14a1,1,0,0,0-1-1Z" transform="translate(-3 -3.672)" fill="#e4007e" fill-rule="evenodd"/>
                                </svg>
                            </div>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('paymentHistory') }}">Pembayaran Santri</a>
                    </li>
                    <li>
                        <span class="ml-2">Detail</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
@endsection
@section('content')
    <div class="container">
        <div class="row">
            <div class="col-lg-3">
                @include('layouts.sidebar-left')
            </div>
            <div class="col-md-9">
                @if (auth()->user()->email != null)
                    <div class="d-flex align-items-start mt-0 mt-md-5">
                @else
                    @include('layouts.alert')
                    <div class="d-flex align-items-start mt-0">
                @endif
                    <div class="card tbr_card_dashboard">
                        <div class="card-body p-4">
                            <div class="row">
                                <div class="tbr_card_intro col-lg-9">
                                    <h5 class="tbr_weight-bold">Detail Tagihan</h5>
                                    <p class="tbr_text-grey m-0">Kami informasikan untuk detail tagihan {{ $invoice->name }}</p>
                                </div>
                                <div class="col-lg-3 text-right">
                                    <div class="d-flex align-items-center justify-content-start justify-content-lg-end mt-3 mt-lg-0 mb-1 mb-lg-0">
                                        @if ($invoice->status === 'paid')
                                            <span class='tbr_label tbr_label-success'>
                                                Lunas
                                            </span>
                                        @elseif($invoice->status === 'unpaid')
                                            <span class='tbr_label tbr_label-danger'>
                                                Belum Dibayar
                                            </span>
                                        @else
                                            <span class='tbr_label tbr_label-warning'>
                                                Diangsur
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <hr>
                            <div class="row mb-4">
                                <div class="col-lg-7">
                                    <p class="tbr_text-grey text-weight-600 m-0 mt-4">Detail Tagihan</p>
                                    <div class="overflow-auto">
                                        <table class="mt-0 mb-25 invoice-table">
                                            <tr>
                                                <td class="text-default">Nama Tagihan</td>
                                                <td class="text-default text-weight-600">{{ $invoice->name }}</td>
                                            </tr>
                                            <tr>
                                                <td class="text-default">Biaya Tagihan</td>
                                                <td class="text-default text-weight-600">{{ 'Rp. ' . number_format($invoice->amount, 0, ",", ".") }}</td>
                                            </tr>
                                            <tr>
                                                <td class="text-default">Tanggal Jatuh Tempo</td>
                                                <td class="text-default text-weight-600">{{ formatDate($invoice->due_date, 'd F Y') }}</td>
                                            </tr>
                                            <tr>
                                                <td class="text-default">Catatan</td>
                                                <td class="text-default text-weight-600">{{ $invoice->note }}</td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                                <div class="col-lg-5">
                                    <p class="tbr_text-grey text-weight-600 m-0 mt-4 mr-3">Ditagihkan kepada</p>
                                    <table class="mt-0 mb-25 billed-table">
                                        <tr>
                                            <td class="text-default text-weight-600">{{ Auth::user()->studentGrades()->firstWhere('grade_status', 'active')->fullname }}</td>
                                        </tr>
                                        <tr>
                                            <td class="text-default text-weight-600">{{ Auth::user()->nis }}</td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                            <div class="table-style">
                                <table class="cost-table">
                                    <thead>
                                        <tr>
                                            <th class="tbr_text-grey text-weight-600">Keterangan</th>
                                            <th class="tbr_text-grey text-weight-600">Dibayar tanggal</th>
                                            <th class="tbr_text-grey text-weight-600">Jumlah</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if(count($transactions->studentTransactions) > 0)
                                            @foreach ($transactions->studentTransactions->where('status', 'valid') as $key => $transaction)
                                            @php
                                                if(count($transaction->studentInvoices) > 1 && $transaction->studentInvoices[$key]->status === 'paid' && $transaction->studentInvoices[$key]->payment_method === 'cash') {
                                                    $installment = ($transaction->amount - $transaction->studentInvoices[$key]->amount);
                                                }
                                            @endphp
                                            <tr>
                                                <td>{{ $transaction->desc }}</td>
                                                <td>{{ formatDate($transaction->paid_at, 'd F Y \j\a\m H:i') }}</td>
                                                <td>{{ 'Rp. ' . number_format(count($transaction->studentInvoices) > 1 && $transaction->studentInvoices[$key]->status === 'paid' && $transaction->studentInvoices[$key]->payment_method === 'cash' ? $installment : $transaction->amount, 0, ",", ".") }}</td>
                                            </tr>
                                            @endforeach
                                        @else
                                            <tr>
                                                <td colspan="5" align="center">Belum ada transaksi untuk tagihan ini.</td>
                                            </tr>
                                        @endif
                                    </tbody>
                                    <tfoot>
                                        <tr class="tbr_text-grey text-weight-600">
                                            <th colspan="2" class="tbr_text-grey text-weight-600">Sisa yang harus dibayar</th>
                                            <th colspan="1" class="tbr_text-danger text-weight-600">{{  $cost_remain > 0 ? 'Rp. ' .number_format($cost_remain, 0, ",", ".") : 'Rp. '. 0 }}</th>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                            <p class="tbr_text-grey">Jika ada pertanyaan terkait tagihan ini, silakan langsung menghubungi bagian pembayaran PONDOK ROJA</p>
                        </div>
                    </div>
                    <a anim="ripple" href="{{ route('paymentHistory') }}" class="btn tbr_btn tbr_btn-back d-none d-lg-inline-flex ml-4">
                        <svg xmlns="http://www.w3.org/2000/svg" id="Group_2494" data-name="Group 2494" width="24" height="24" viewBox="0 0 24 24">
                            <path id="Path_294" data-name="Path 294" d="M0,0H24V24H0Z" fill="none" fill-rule="evenodd"></path>
                            <rect id="Rectangle_1086" data-name="Rectangle 1086" width="2" height="14" rx="1" transform="translate(5 13) rotate(-90)" fill="#6866e9" opacity="0.3"></rect>
                            <path id="Path_295" data-name="Path 295" d="M3.707,15.707a1,1,0,0,1-1.414-1.414l6-6a1,1,0,0,1,1.383-.03l6,5.5a1,1,0,1,1-1.351,1.474L9.03,10.384Z" transform="translate(-3 21) rotate(-90)" fill="#6866e9"></path>
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('blockfoot')
    <script src="{{ asset('assets/js/setting-ajax.js') }}"></script>
    <script>
        function add() {
            $('.align-items-start').addClass('mt-md-5');
        }
    </script>
    <script>
        $('.tbr_setting').addClass('active');

        initAjax('main_form');
        initAjax('secondary_form');
        initAjax('tertiary_form');
        $("select").select2();
    </script>
@endsection