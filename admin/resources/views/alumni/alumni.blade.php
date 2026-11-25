@extends('layouts.app')
@section('title', 'Data Alumni')
@section('blockhead')
    <link rel="stylesheet" href="{{ asset('porto/vendor/datatables/media/css/dataTables.bootstrap4.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/datatable.css') }}">
@endsection
@section('content')
    @include('alumni.partials.listing-alumni.page-header')

    <div class="row">
        <div class="col">
            <div class="card tbr_card">
                @include('alumni.partials.listing-alumni.card-header')
                <div class="card-body tbr_table_container overflow-hidden p-4">
                    @include('alumni.import.partials.import-failed')
                    @include('alumni.partials.listing-alumni.datatable-tools')

                    <table class="table tbr_table table-hover tbr_student_table" data-plugin-options='{"searchPlaceholder": "Search"}' style="min-width: 1100px;">
                        <thead>
                            <tr>
                                <th width="6%">No</th>
                                <th width="8%">Foto</th>
                                <th width="20%">{{ Str::limit(getInputLabel($setting_forms, 1), 20, '...') }}</th>
                                <th width="10%">Telepon</th>
                                <th width="12%">Provinsi</th>
                                <th width="12%">Kabupaten</th>
                                <th width="23%">Minat Bakat</th>
                                <th width="9%">Actions</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </div>

    @include('include.modal-delete')

    <div
        class="d-none"
        id="invisible-column"
        data-name="{{ getInputStatus($setting_forms, 1) }}"
    >
@endsection
@section('blockfoot')
    <script src="{{ asset('porto/vendor/datatables/media/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('porto/vendor/datatables/media/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('assets/js/default-datatable.js') }}"></script>
    <script src="{{ asset('assets/js/default-delete.js') }}"></script>
    <script src="{{ asset('assets/js/alumni/datatable-tools.js') }}"></script>
    <script src="{{ asset('assets/js/alumni/province.js') }}"></script>
    <script src="{{ asset('assets/js/alumni/close-alert-import.js') }}"></script>
    <script>
        const url = "{{ route('alumni.listByYear', request()->route('graduation_year')) }}";
        let InitDatatable;
        $(function() {
            InitDatatable = initDatatable(url, [1, 7], columnVisible);
        })
    </script>
    <script>
        $('.tbr_academic, .tbr_academic__alumni').addClass('nav-expanded');
        $('.tbr_academic__alumni_all').addClass('nav-active');
    </script>
@endsection