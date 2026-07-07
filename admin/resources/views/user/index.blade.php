@extends('layouts.app')
@section('title', 'Semua pengelola')
@section('blockhead')
    <link rel="stylesheet" href="{{ asset('porto/vendor/datatables/media/css/dataTables.bootstrap4.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/datatable.css') }}">
@endsection
@section('content')
    @include('user.partials.index-page-header')

    <div class="row">
        <div class="col">
            <div class="text-right">
                <a href="{{ route('user.create') }}" anim="ripple" class="btn tbr_btn tbr_btn-primary d-inline-flex mb-3">Tambah Pengelola</a>
            </div>
            <div class="card tbr_card">
                <div class="card-body overflow-hidden p-4">
                    <table class="table tbr_table table-hover" data-plugin-options='{"searchPlaceholder": "Search"}' style="min-width: 1100px;">
                        <thead>
                            <tr>
                                <th width="6%">No</th>
                                <th width="20%">Nama Lengkap</th>
                                <th width="20%">Email</th>
                                <th width="13%">Role</th>
                                <th width="23%">Dibuat Pada</th>
                                <th width="11%">Status</th>
                                <th width="7%">Actions</th>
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
        let url = "{{ route('user.list') }}";
        let InitDatatable;
        $(function() {
            InitDatatable = initDatatable(url, [6]);
        })
    </script>
    <script>
        $('.tbr_other, .tbr_other__user').addClass('nav-expanded');
        $('.tbr_other__user_all').addClass('nav-active');
    </script>
@endsection