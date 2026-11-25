@extends('layouts.app')
@section('title', 'Data Santri - Pilih Kelas')
@section('blockhead')
    <link rel="stylesheet" href="{{ asset('porto/vendor/datatables/media/css/dataTables.bootstrap4.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/datatable.css') }}">
@endsection
@section('content')
    @include('student.partials.grade-page-header')

    <div class="row">
        <div class="col">
            <div class="card tbr_card">
                @include('student.partials.grade-card-header')
                <div class="card-body p-4">
                    <table class="table tbr_table table-hover" data-plugin-options='{"searchPlaceholder": "Search"}' style="min-width: 950px;">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Kelas</th>
                                <th>Jenjang</th>
                                <th>Total Santri</th>
                                <th>KBM Active</th>
                                <th>Naik Kelas</th>
                                <th>Tinggal Kelas</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    @include('include.modal-delete')
    @include('student.partials.modals.import')
@endsection
@section('blockfoot')
    <script src="{{ asset('porto/vendor/datatables/media/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('porto/vendor/datatables/media/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('assets/js/modals.js') }}"></script>
    <script src="{{ asset('assets/js/default-datatable.js') }}"></script>
    <script src="{{ asset('assets/js/default-delete.js') }}"></script>
    <script src="{{ asset('assets/js/student/import-modal.js') }}"></script>
    <script>
        $('.tbr_select2_on_modal').select2({
            dropdownParent: $('#modalImport'),
            theme: "bootstrap"
        });
    </script>
    <script>
        const url = "{{ route('student.gradeList', request()->route('academic_year')) }}";
        console.log(url);
        let InitDatatable;
        $(function() {
            InitDatatable = initDatatable(url, [7]);
        })
    </script>
    <script>
        $('.tbr_academic, .tbr_academic__student').addClass('nav-expanded');
        $('.tbr_academic__student_all').addClass('nav-active');
    </script>
@endsection