@extends('layouts.app')
@section('title')
    Dompet Digital
@endsection
@section('blockhead')
    <link rel="stylesheet" href="{{ asset('assets/css/datatable.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/datatables/media/css/dataTables.bootstrap4.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/select2-bootstrap-theme/select2-bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap-datepicker/css/bootstrap-datepicker.min.css') }}">
@endsection
@section('workspace', 'tbr_workspace_bg')
@section('page-title')
    <div class="tbr_page_title">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center">
                <h2 class="tbr_title">Dompet Digital</h2>
                <ul class="tbr_breadcrumbs">
                    <li>
                        <a href="{{ route('profile') }}">
                            <div class="d-flex align-items-center">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="17.328"
                                    viewBox="0 0 18 17.328">
                                    <path id="Path_113" data-name="Path 113"
                                        d="M3.957,8.415l7.521-4.6a1,1,0,0,1,1.043,0l7.521,4.6A2,2,0,0,1,21,10.122V19a2,2,0,0,1-2,2H5a2,2,0,0,1-2-2V10.122A2,2,0,0,1,3.957,8.415ZM10,13a1,1,0,0,0-1,1v3a1,1,0,0,0,1,1h4a1,1,0,0,0,1-1V14a1,1,0,0,0-1-1Z"
                                        transform="translate(-3 -3.672)" fill="#e4007e" fill-rule="evenodd" />
                                </svg>
                            </div>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('ewallet.index') }}" class="ml-2">Dompet Digital</a>
                    </li>
                    <li>
                        <span class="ml-2">Transaksi</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
@endsection
@section('content')
    <div class="container tbr_ewallet">
        @if (session()->has('error'))
            <div class="alert tbr_alert-danger text-center mt-lg-5 mb-0">
                {{ session()->get('error') }}
            </div>
        @endif
        <div class="row">
            <div class="col-lg-3">
                @include('layouts.sidebar-left')
            </div>
            <div class="col-lg-9">
                <div class="card mt-lg-5 tbr_card_dashboard">
                    <div class="card-body tbr_bg_all_transaction">
                        <div class="d-flex justify-content-center align-items-center my-4">
                            <div id="tbr_filtered_count">0</div>
                            <div>
                                <h5 class="m-0 tbr_weight-bold">Transaksi</h5>
                                <p class="m-0">Dari total {{ $ewalletTransactions->count() }} transaksi</p>
                            </div>
                        </div>
                        <div class="row justify-content-between">
                            <div class="col-md-5 mb-2">
                                <div class="input-group input-daterange">
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <img src="{{ asset('assets/svg/icons/eWallet-Datepicker.svg') }}"
                                                alt="icon">
                                        </div>
                                        <input name="dateStart" id="dateStart" type="text" class="form-control"
                                            autocomplete="off">
                                        <input name="dateEnd" id="dateEnd" type="text" class="form-control"
                                            autocomplete="off">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 mb-2">
                                <div id="tbr_search_input">
                                    <input type="text" name="search" class="form-control" placeholder="Search">
                                </div>
                            </div>
                        </div>
                        <table id="merchant-transaction-table" class="table tbr_table table-hover w-100"
                            data-plugin-options='{"searchPlaceholder": "Search"}' >
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th width='16%'>ID E-Wallet</th>
                                    <th width='21%'>Nama Merchant</th>
                                    <th>Nominal</th>
                                    <th>Tanggal</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('blockfoot')
    <script src="{{ asset('vendor/datatables/media/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('vendor/datatables/media/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('vendor/select2/js/select2.min.js') }}"></script>
    <script src="{{ asset('vendor/bootstrap-datepicker/js/bootstrap-datepicker.js') }}"></script>
    <script src="{{ asset('assets/js/e-wallet/datatable-transaction-history.js') }}"></script>
    <script src="{{ asset('assets/js/default-ajax.js') }}"></script>
    <script src="{{ asset('vendor/autoNumeric/autoNumeric.min.js') }}"></script>
    <script>
        var url = "{{ route('transaction-history.list') }}";
        var orderFalse = [5];
        var table = "";


        $(function() {
            table = initDatatable(url, orderFalse);

            table.on('draw.dt', function() {
                // initialize bootstrap 4.6 tooltip
                $('[data-toggle="tooltip"]').tooltip();
            });


        })
    </script>
@endsection
