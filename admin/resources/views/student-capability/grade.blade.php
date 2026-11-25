@extends('layouts.app')
@section('title', 'Data Santri - Pilih Kelas')
@section('blockhead')
    <link rel="stylesheet" href="{{ asset('porto/vendor/datatables/media/css/dataTables.bootstrap4.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/datatable.css') }}">
    <link rel="stylesheet" href="{{ asset('porto/vendor/datatables/fixedColumns.dataTables.min.css') }}">
@endsection
@section('content')
    @include('student-capability.partials.grade-page-header')
    <div class="row">
        <div class="col">
            <div class="card tbr_card">
                @include('student-capability.partials.grade-card-header')
                <div class="card-body p-4">
                    <table class="table tbr_table table-hover" data-plugin-options='{"searchPlaceholder": "Search"}'>
                        <thead>
                            <tr>
                                <th width="5%">No</th>
                                <th width="20%">Kelas</th>
                                <th width="20%">Master Biaya</th>
                                <th width="20%">Total Santri</th>
                                <th width="20%">Keterangan</th>
                                <th width="5%">Actions</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    @include('student-capability.partials.modal-student-cost')
@endsection
@section('blockfoot')
    <script src="{{ asset('porto/vendor/datatables/media/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('porto/vendor/datatables/media/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('porto/vendor/datatables/dataTables.fixedColumns.min.js') }}"></script>
    <script src="{{ asset('assets/js/student-capability/modal.js') }}"></script>
    <script src="{{ asset('assets/js/default-datatable.js') }}"></script>
    <script>
        const url = "{{ route('studentCapability.gradeList', $academic_year->id) }}";
        let InitDatatable;
        $(function() {
            InitDatatable = initDatatable(url, [5]);

            $("#tbr_period_form").on("submit", function(event) {
                specificForm(event, '#tbr_period_form', '#tbr_period_form_submit');
            })
        });

        $(document).on("click", ".tbr_student_cost_btn", function (e) {
            e.preventDefault();
            const grade = $(this).data("grade");
            const accountUrl = $(this).attr("href");
            showModalStudentCostTerm(grade, accountUrl);
        });

        $('.tbr_finance').addClass('nav-expanded');
        $('.tbr_finance__student_capability').addClass('nav-active');
    </script>
@endsection
