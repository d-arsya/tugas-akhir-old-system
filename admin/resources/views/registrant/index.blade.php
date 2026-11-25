@extends('layouts.app')
@section('title', 'Data PSB - Pilih Tahun Ajaran')
@section('blockhead')
    <link rel="stylesheet" href="{{ asset('porto/vendor/datatables/media/css/dataTables.bootstrap4.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/datatable.css') }}">
@endsection
@section('content')
    @include('registrant.partials.index-page-header')

    <div class="row">
        <div class="col">
            <div class="card tbr_card">
                <div class="card-body p-4">
                    <table class="table tbr_table table-hover" data-plugin-options='{"searchPlaceholder": "Search"}' style="min-width: 950px;">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Tahun Ajaran</th>
                                <th>Total Pendaftar</th>
                                <th>Regular</th>
                                <th>Indent</th>
                                <th>Diterima</th>
                                <th>Tidak Diterima</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </div>

    @include('include.modal-delete')
@endsection
@section('blockfoot')
    <script src="{{ asset('porto/vendor/datatables/media/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('porto/vendor/datatables/media/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('assets/js/default-datatable.js') }}"></script>
    <script src="{{ asset('assets/js/default-delete.js') }}"></script>
    <script>
        const url = '{{ route('registrant.academicYearList') }}';
        let InitDatatable;
        $(function() {
            InitDatatable = initDatatable(url, [0, 8]);
        })
    </script>
    <script>
        $('.tbr_academic, .tbr_academic__registrant').addClass('nav-expanded');
        $('.tbr_academic__registrant_all').addClass('nav-active');
    </script>
@endsection