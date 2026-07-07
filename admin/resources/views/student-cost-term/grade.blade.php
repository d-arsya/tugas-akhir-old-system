@extends('layouts.app')
@section('title', 'Data Santri - Pilih Kelas')
@section('blockhead')
    <link rel="stylesheet" href="{{ asset('porto/vendor/datatables/media/css/dataTables.bootstrap4.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/datatable.css') }}">
    <link rel="stylesheet" href="{{ asset('porto/vendor/datatables/fixedColumns.dataTables.min.css') }}">
@endsection
@section('content')
    @include('student-cost-term.partials.account-page-header')
    <div class="row">
        <div class="col">
            <div class="card tbr_card">
                <div class="card-body p-4">
                    <table class="table tbr_table table-hover" data-plugin-options='{"searchPlaceholder": "Search"}'>
                        <thead>
                            <tr>
                                <th width="19%">No</th>
                                <th width="40%">Kelas</th>
                                <th width="40%">Item digunakan</th>
                                <th width="1%">Actions</th>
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
    <script src="{{ asset('porto/vendor/datatables/dataTables.fixedColumns.min.js') }}"></script>
    <script src="{{ asset('porto/vendor/datatables/extras/TableTools/anyNumber/anyNumber.js') }}"></script>
    <script src="{{ asset('porto/vendor/bootstrap-datepicker/js/bootstrap-datepicker.min.js') }}"></script>
    <script src="{{ asset('assets/js/default-ajax2.js') }}"></script>
    <script src="{{ asset('assets/js/modals.js') }}"></script>
    <script src="{{ asset('assets/js/default-datatable.js') }}"></script>
    <script src="{{ asset('assets/js/default-delete.js') }}"></script>
    <script src="{{ asset('assets/js/student/import-modal.js') }}"></script>
    <script>
        const url = "{{ route('studentCost.gradeList', $academic_year->id) }}";
        let InitDatatable;
        $(function() {
            InitDatatable = initDatatable(url, [3]);

            $("#tbr_period_form").on("submit", function(event) {
                specificForm(event, '#tbr_period_form', '#tbr_period_form_submit');
            })
        });

        $('.tbr_master, .tbr_master__finance').addClass('nav-expanded');
        $('.tbr_master__student_cost').addClass('nav-active');
    </script>
@endsection
