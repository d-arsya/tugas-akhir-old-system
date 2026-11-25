@extends('layouts.app')
@section('title', 'Data Merchant')
@section('blockhead')
<link rel="stylesheet" href="{{ asset('assets/css/datatable.css') }}">
<link rel="stylesheet" href="{{ asset('porto/vendor/datatables/media/css/dataTables.bootstrap4.css') }}">
<link rel="stylesheet" href="{{ asset('porto/vendor/datatables/fixedColumns.dataTables.min.css') }}">
@endsection
@section('content')
    @include('merchant.partials.index-page-header')

    <div class="row">
        <div class="col">
            <div class="text-right">
                <a href="{{ route('merchant.create') }}" anim="ripple" class="btn tbr_btn tbr_btn-info d-inline-flex mb-3">Tambah Merchant</a>
            </div>
            <div class="card tbr_card">
                <div class="card-body p-4">
                    <table class="table tbr_table table-hover" data-plugin-options='{"searchPlaceholder": "Search"}' style="min-width: 1200px;">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nomor Merchant</th>
                                <th>Nama Pemilik</th>
                                <th>Nama Merchant</th>
                                <th>Email</th>
                                <th>Dibuat Pada</th>
                                <th>Status</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('blockfoot')
    <script src="{{ asset('porto/vendor/datatables/media/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('porto/vendor/datatables/media/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('assets/js/merchant/merchant-datatable.js') }}"></script>
    <script>
        const urlActive = "{{ route('merchant.list') }}";
        const orderFalseActive = [0];
        const selectorActive = ".tbr_table";

        $(function() {
            ewalletDatatable = initDatatable(urlActive, orderFalseActive, selectorActive);
        });
    </script>
    <script>
        $('.tbr_master__merchant').addClass('nav-expanded');
        $('.tbr_master__merchant_all').addClass('nav-active');
    </script>
    <script>
        $('.tbr_master').addClass('nav-expanded');
    </script>
@endsection