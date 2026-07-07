@extends('layouts.app')
@section('title', 'Data PSB - Tahun Ajaran ' . $academic_year->year)
@section('blockhead')
    <link rel="stylesheet" href="{{ asset('porto/vendor/datatables/media/css/dataTables.bootstrap4.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/datatable.css') }}">
@endsection
@section('content')
    @include('registrant.partials.registrant-page-header')
    @include('registrant.partials.group-actions')

    <div class="row">
        <div class="col">
            <ul class="nav nav-tabs tbr_tabs tbr_tabs-primary tbr_tabs-registrant" id="myTab" role="tablist">
                <li class="nav-item" role="presentation">
                    <a class="nav-link active" id="new-data-tab" data-toggle="tab" href="#new-data" role="tab" aria-controls="new-data" aria-selected="true">
                        <div class="d-flex align-items-center justify-content-center">
                            <span class="mx-2 tbr_weight-medium">Baru</span>
                            <span class="tbr_label tbr_label-primary" id="new-registrant-count">{{ $new_registrant_count }}</span>
                        </div>
                    </a>
                </li>
                <li class="nav-item" role="presentation">
                    <a class="nav-link" id="accepted-data-tab" data-toggle="tab" href="#accepted-data" role="tab" aria-controls="accepted-data" aria-selected="true">
                        <div class="d-flex align-items-center justify-content-center">
                            <span class="mx-2 tbr_weight-medium">Diterima</span>
                            <span class="tbr_label tbr_label-success" id="approve-registrant-count">{{ $approve_registrant_count }}</span>
                        </div>
                    </a>
                </li>
                <li class="nav-item" role="presentation">
                    <a class="nav-link" id="rejected-data-tab" data-toggle="tab" href="#rejected-data" role="tab" aria-controls="rejected-data" aria-selected="true">
                        <div class="d-flex align-items-center justify-content-center">
                            <span class="mx-2 tbr_weight-medium">Tidak Diterima</span>
                            <span class="tbr_label tbr_label-danger" id="reject-registrant-count">{{ $reject_registrant_count }}</span>
                        </div>
                    </a>
                </li>
            </ul>
            <div class="tab-content tbr_tab_content" id="myTabContent">
                <div class="tab-pane fade show active overflow-hidden" id="new-data" role="tabpanel" aria-labelledby="new-data-tab">
                    @include('registrant.import.partials.import-failed')
                    @include('registrant.partials.new-data-datatable')
                </div>
                <div class="tab-pane fade overflow-hidden" id="accepted-data" role="tabpanel" aria-labelledby="accepted-data-tab">
                    @include('registrant.partials.accepted-data-datatable')
                </div>
                <div class="tab-pane fade overflow-hidden" id="rejected-data" role="tabpanel" aria-labelledby="rejected-data-tab">
                    @include('registrant.partials.rejected-data-datatable')
                </div>
            </div>
        </div>
    </div>

    @include('include.modal-delete')
@endsection
@section('blockfoot')
    <script src="{{ asset('porto/vendor/datatables/media/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('porto/vendor/datatables/media/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('porto/vendor/bootstrap-datepicker/js/bootstrap-datepicker.min.js') }}"></script>
    <script src="{{ asset('porto/vendor/bootstrap-datepicker/locales/bootstrap-datepicker.id.min.js') }}"></script>
    <script src="{{ asset('porto/vendor/moment/luxon.min.js') }}"></script>
    <script src="{{ asset('porto/vendor/datatables/extras/TableTools/anyNumber/anyNumber.js') }}"></script>
    <script src="{{ asset('assets/js/registrant/registrant-datatable.js') }}"></script>
    <script src="{{ asset('assets/js/registrant/delete.js') }}"></script>
    <script src="{{ asset('assets/js/registrant/filter.js') }}"></script>
    <script src="{{ asset('assets/js/registrant/close-alert-import.js') }}"></script>
    <script>
        const nameVisibility = "{{ getInputStatus($setting_forms, 1) }}";
        const schoolVisibility = "{{ getInputStatus($setting_forms, 19) }}";

        function columnVisible(table, nameColumn, schoolColumn) {
            if (typeof(table) != 'object') {
                return false;
            }

            if (nameVisibility == 0) {
                table.columns(nameColumn).visible(false);
            }

            if (schoolVisibility == 0) {
                table.columns(schoolColumn).visible(false);
            }
        }

        let newRegistrantDatatable = "";
        const newRegistrantUrl = "{{ route('registrant.getNewRegistrantList', request()->route('academic_year')) }}";
        const newRegistrantSelector = "#new-registrant-table";
        $(function() {
            newRegistrantDatatable = initCustomDatatable(newRegistrantUrl, [8], newRegistrantSelector, function() {
                columnVisible(newRegistrantDatatable, 2, 3);
            });
        });

        let approveRegistrantDatatable = "";
        const approveRegistrantUrl = "{{ route('registrant.getApprovedRegistrantList', ['academic_year' => request()->route('academic_year'), 'approval_status' => 'approve']) }}";
        const approveRegistrantSelector = "#approve-registrant-table";
        $(function() {
            approveRegistrantDatatable = initCustomDatatable(approveRegistrantUrl, [8], approveRegistrantSelector, function () {
                columnVisible(approveRegistrantDatatable, 2, 4);
            });
        });

        let rejectRegistrantDatatable = "";
        const rejectRegistrantUrl = "{{ route('registrant.getRejectedRegistrantList', ['academic_year' => request()->route('academic_year'), 'approval_status' => 'reject']) }}";
        const rejectRegistrantSelector = "#reject-registrant-table";
        $(function() {
            rejectRegistrantDatatable = initCustomDatatable(rejectRegistrantUrl, [8], rejectRegistrantSelector, function() {
                columnVisible(rejectRegistrantDatatable, 2, 3);
            });
        });

        $('a[data-toggle="tab"]').on('shown.bs.tab', function(e){
            $($.fn.dataTable.tables(true)).DataTable()
            .columns.adjust();
        });
    </script>
    <script>
        $('.tbr_academic, .tbr_academic__registrant').addClass('nav-expanded');
        $('.tbr_academic__registrant_all').addClass('nav-active');
    </script>
@endsection