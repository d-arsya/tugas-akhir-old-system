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
                @include('student-cost-term.partials.account-card-header')
                <div class="card-body p-4">
                    <button
                        type="button"
                        class="btn tbr_btn tbr_btn-secondary tbr_disabled mb-2"
                        id="tbr_applied_item"
                        data-method="POST"
                        data-url="{{ route('studentCost.applied', [
                            'academic_year' => $academic_year->id,
                            'grade'         => $grade->id
                        ]) }}"
                    ><span class="tbr_btn_text">Terapkan item yang di checklist</span></button>
                    <table class="table tbr_table table-hover" data-plugin-options='{"searchPlaceholder": "Search"}' style="min-width: 1500px;">
                        <thead>
                            <tr>
                                <th width="1%">
                                    <div class="custom-control custom-checkbox">
                                        <input
                                            type="checkbox"
                                            id="tbr_check_all_header"
                                            class="custom-control-input tbr_check_all_header"
                                            {{ $is_all_aplied ? "checked" : "" }}
                                        >
                                        <label class="custom-control-label" for="tbr_check_all_header"></label>
                                    </div>
                                </th>
                                <th width="5%">No</th>
                                <th>Nama</th>
                                <th width="10%">Maximum</th>
                                <th width="10%">Option</th>
                                <th width="10%">Siklus</th>
                                <th width="10%">Pengingat
                                    <svg
                                        data-toggle="tooltip"
                                        data-placement="top"
                                        title="Tagihan akan muncul pada admin dan santri sekian hari sebelum jatuh tempo"
                                        data-html="true"
                                        xmlns="http://www.w3.org/2000/svg" id="Group_6183" data-name="Group 6183" width="24" height="24" viewBox="0 0 24 24">
                                        <rect id="Rectangle_2749" data-name="Rectangle 2749" width="24" height="24" fill="none"/>
                                        <circle id="Ellipse_343" data-name="Ellipse 343" cx="10" cy="10" r="10" transform="translate(2 2)" fill="#ffa800" opacity="0.3"/>
                                        <path id="Path_897" data-name="Path 897" d="M12,16a1,1,0,1,1-1,1A1,1,0,0,1,12,16Zm-1.409-1.132V13.209h1.26A2.71,2.71,0,0,0,14.6,10.4a2.71,2.71,0,0,0-2.751-2.814A2.681,2.681,0,0,0,9.121,10.4H7.336a4.433,4.433,0,0,1,4.515-4.473,4.473,4.473,0,1,1,0,8.946Z" fill="#ffa800" fill-rule="evenodd"/>
                                    </svg>
                                </th>
                                <th width="15%">Jatuh Tempo</th>
                                <th width="15%">Keterangan</th>
                                <th width="5%">Actions</th>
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
    <script src="{{ asset('assets/js/modals.js') }}"></script>
    <script src="{{ asset('assets/js/student-cost/account-datatable.js') }}"></script>
    <script src="{{ asset('porto/vendor/datatables/extras/TableTools/anyNumber/anyNumber.js') }}"></script>
    <script src="{{ asset('assets/js/default-delete.js') }}"></script>
    <script src="{{ asset('assets/js/student/import-modal.js') }}"></script>
    <script src="{{ asset('assets/js/student-cost/bulk-action.js') }}"></script>
    <script>
        const url = "{{ route('studentCost.accountList', ['academic_year' => $academic_year->id, 'grade' => $grade->id]) }}";
        let InitDatatable;
        function checklistRow() {
            $(".tbr_data_check").each(function (index, element) {
                if ($(element).attr('checked')) {
                    $(element).closest("tr").addClass("tbr_selected");

                    if ($("#tbr_applied_item").hasClass("tbr_disabled")) {
                        $("#tbr_applied_item").removeClass("tbr_disabled")
                    }
                }
            });
        }

        $(function() {
            InitDatatable = initDatatable(url, [0, 9], checklistRow);
        })

        $('.tbr_master, .tbr_master__finance').addClass('nav-expanded');
        $('.tbr_master__student_cost').addClass('nav-active');
    </script>
@endsection