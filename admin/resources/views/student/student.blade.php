@extends('layouts.app')
@section('title', 'Data Santri')
@section('blockhead')
    <link rel="stylesheet" href="{{ asset('porto/vendor/datatables/media/css/dataTables.bootstrap4.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/datatable.css') }}">
@endsection
@section('content')
    @include('student.partials.listing-student.page-header')

    <div
        class="d-none"
        id="invisible-column"
        data-name="{{ getInputStatus($setting_forms, 1) }}"
        data-dateofbirth="{{ getInputStatus($setting_forms, 6) }}"
        data-father="{{ getInputStatus($setting_forms, 37) }}"
        data-mother="{{ getInputStatus($setting_forms, 44) }}"
    >
    </div>

    <div class="row">
        <div class="col">
            <div class="card tbr_card">
                @include('student.partials.listing-student.card-header')
                <div class="card-body overflow-hidden tbr_table_container p-4">
                    @include('student.import.partials.import-failed')
                    @include('student.partials.listing-student.bulk-action')
                    @include('student.partials.listing-student.datatable-tools')

                    <table class="table tbr_table tbr_student_table" data-plugin-options='{"searchPlaceholder": "Search"}' style="min-width: 1450px;">
                        <thead>
                            <tr>
                                <th width="2%">
                                    <div class="custom-control custom-checkbox">
                                        <input
                                            type="checkbox"
                                            id="tbr_check_all_header"
                                            class="custom-control-input tbr_check_all_header"
                                        >
                                        <label class="custom-control-label" for="tbr_check_all_header"></label>
                                    </div>
                                </th>
                                <th width="4%">No</th>
                                <th width="6%">Foto</th>
                                <th width="8%">NISP</th>
                                <th width="17%">{{ Str::limit(getInputLabel($setting_forms, 1), 20, ' ...') }}</th>
                                <th width="9%">{{ getInputLabel($setting_forms, 6) }}</th>
                                <th width="11%">Orang Tua</th>
                                <th width="8%">Jurusan</th>
                                <th width="8%">Subkelas</th>
                                <th width="12.5%">Keterangan</th>
                                <th width="8.5%">S. Account</th>
                                <th width="6%">Actions</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </div>

    @include('include.modal-delete')
    @include('student.partials.modals.listing-confirm-change-major')
    @include('student.partials.modals.listing-confirm-change-status')
    @include('student.partials.modals.listing-confirm-lulus')
    @include('student.partials.modals.listing-confirm-naik-kelas')
    @include('student.partials.modals.listing-confirm-tinggal-kelas')
    @include('student.partials.modals.listing-confirm-sub-grade')
@endsection
@section('blockfoot')
    <script src="{{ asset('porto/vendor/datatables/media/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('porto/vendor/datatables/media/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('assets/js/student/student-datatable.js') }}"></script>
    <script src="{{ asset('assets/js/default-delete.js') }}"></script>
    <script src="{{ asset('assets/js/modals.js') }}"></script>
    <script src="{{ asset('assets/js/student/edit-general.js?v=').time() }}"></script>
    <script src="{{ asset('assets/js/student/bulk-action-ajax.js') }}"></script>
    <script src="{{ asset('assets/js/student/datatable-tools.js') }}"></script>
    <script src="{{ asset('assets/js/student/close-alert-import.js') }}"></script>
    <script>
        const url = "{{ route('student.studentList', ['academic_year' => request()->route('academic_year'), 'grade' => request()->route('grade'), 'level_id' => request()->route('level_id')]) }}";
        let InitDatatable;
        $(function() {
            InitDatatable = initDatatable(url, [0, 11], datatableCallback);
        });

        // Jika checkbox pada header ter "checked", maka checkbox pada row akan ter "checked" semua.
        // Jika checkbox pada header ter "uncheck", maka checkbox pada row akan ter "uncheck" semua.
        // Jika semua row ter "checklist" maka bulk action ditambahkan class "tbr_active".
        $('#tbr_check_all_header').click(function() {
            if ($(this).is(':checked')) {
                $('.tbr_data_check').prop('checked', true);
                $('#tbr_bulk_action').addClass('tbr_active');
            } else {
                $('.tbr_data_check').prop('checked', false);
                $('#tbr_bulk_action').removeClass('tbr_active');
            }
        });

        // Ketika semua row ter "checked" dalam hal ini manual satu persatu, maka checkbox pada header ter "checked".
        // Ketika semua row ter "uncheck" dalam hal ini manual satu persatu, maka checkbox pada header yer "uncheck".
        // Jika ada salah satu atau beberapa row ter "checklist" maka bulk action ditambahkan class "tbr_active".
        function checkCheckbox() {
            var length = $('.tbr_data_check').length;
            var totalchecked = 0;

            $('.tbr_data_check').each(function() {
                if ($(this).is(':checked')) {
                    totalchecked+=1;
                }
            });

            if (totalchecked == length) {
                $("#tbr_check_all_header").prop('checked', true);
            } else {
                $('#tbr_check_all_header').prop('checked', false);
            }

            if (totalchecked > 0) {
                $('#tbr_bulk_action').addClass('tbr_active');
            } else {
                $('#tbr_bulk_action').removeClass('tbr_active');
            }
        }
    </script>
    <script>
        $('.tbr_academic, .tbr_academic__student').addClass('nav-expanded');
        $('.tbr_academic__student_all').addClass('nav-active');
    </script>
@endsection