@extends('layouts.app')
@section('title', 'Kesanggupan Tahun Ajaran ' . $academic_year->year)
@section('blockhead')
    <link rel="stylesheet" href="{{ asset('assets/css/datatable.css') }}">
    <link rel="stylesheet" href="{{ asset('porto/vendor/datatables/media/css/dataTables.bootstrap4.css') }}">
@endsection
@section('content')
    @include('student-capability.partials.capability-page-header')
    <div class="row">
        <div class="col">
            <div class="card tbr_card">
                @include('student-capability.partials.card-header')
                <div class="card-body p-4">
                    <div class="row justify-content-between mb-2">
                        <div class="col-lg-4">
                            <div class="d-flex mb-4 mb-lg-0">
                                <a href="#"  anim="ripple" class="btn tbr_btn mr-2 p-2 tbr_btn-light-warning d-inline-flex tbr_modal_help_btn">
                                    <svg xmlns="http://www.w3.org/2000/svg" id="Group_6183" data-name="Group 6183" width="24" height="24" viewBox="0 0 24 24">
                                        <rect id="Rectangle_2749" data-name="Rectangle 2749" width="24" height="24" fill="none"></rect>
                                        <circle class="tbr_white" id="Ellipse_343" data-name="Ellipse 343" cx="10" cy="10" r="10" transform="translate(2 2)" fill="#ffa800" opacity="0.3"></circle>
                                        <path id="Path_897" data-name="Path 897" d="M12,16a1,1,0,1,1-1,1A1,1,0,0,1,12,16Zm-1.409-1.132V13.209h1.26A2.71,2.71,0,0,0,14.6,10.4a2.71,2.71,0,0,0-2.751-2.814A2.681,2.681,0,0,0,9.121,10.4H7.336a4.433,4.433,0,0,1,4.515-4.473,4.473,4.473,0,1,1,0,8.946Z" fill="#ffa800" fill-rule="evenodd"></path>
                                    </svg>
                                </a>
                                <a
                                    href=""
                                    id="tbr_btn_create_capability"
                                    class="btn tbr_btn tbr_btn-danger btn-block d-inline-flex ml-3 tbr_w_228px tbr_disabled"
                                    data-action=""
                                    data-url="{{ route('studentCapability.storeToSession', [
                                        'academic_year' => $academic_year->id,
                                        'grade'         => $grade
                                    ]) }}"
                                >
                                    <span class="tbr_btn_text">Buat atau ubah kesanggupan</span>
                                </a>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="tbr_w_280px ml-lg-auto">
                                <select name="capability_filter" id="capability_filter" data-plugin-SelectTwo="">
                                    <option value="">Filter kesanggupan (semua)</option>
                                    <option value="Sudah memiliki kesanggupan">Sudah memiliki kesanggupan</option>
                                    <option value="Belum memiliki kesanggupan">Belum memiliki kesanggupan</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <hr class="tbr_divider_solid">
                    <div class="row mb-2">
                        <div class="col-md-2">
                            <div class="w-md-75 mb-2">
                                <select name="show_entry" id="show_entry" data-plugin-SelectTwo>
                                    <option value="10">10</option>
                                    <option value="25">25</option>
                                    <option value="50">50</option>
                                    <option value="100">100</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-7">
                            <div class="row justify-content-end">
                                <div class="col-md-5">
                                    <div class="mb-2">
                                        <select name="subgrade" id="subgrade" data-plugin-SelectTwo>
                                            <option value="" selected>Subkelas</option>
                                            <option value="undefined">Undefined</option>
                                            @foreach ($subgrades as $subgrade)
                                                <option value="{{ $subgrade->label }}">{{ $subgrade->label }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <input class="form-control" type="text" name="search_filter" id="search_filter" placeholder="Search">
                        </div>
                    </div>
                    <table id="student-capability-table" class="table tbr_table table-hover" data-plugin-options='{"searchPlaceholder": "Search"}' style="min-width: 950px;">
                        <thead>
                            <tr>
                                <th width="1%">
                                    <div class="custom-control custom-checkbox">
                                        <input
                                            type="checkbox"
                                            id="tbr_check_all_header"
                                            class="custom-control-input tbr_check_all_header"
                                        >
                                        <label class="custom-control-label" for="tbr_check_all_header"></label>
                                    </div>
                                </th>
                                <th width="5%">No</th>
                                <th>NISP</th>
                                <th>Nama Lengkap</th>
                                <th width="15%">Ortu atau Wali</th>
                                <th width="15%">Subkelas</th>
                                <th width="15%">Kesanggupan</th>
                                <th width="7%"></th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    @include('student-capability.partials.modal-help-create-capability')
@endsection
@section('blockfoot')
    <script src="{{ asset('porto/vendor/datatables/media/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('porto/vendor/datatables/media/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('porto/vendor/select2/js/select2.full.min.js') }}"></script>
    <script src="{{ asset('assets/js/student-capability/capability-datatable.js') }}"></script>
    <script src="{{ asset('assets/js/student-capability/capability-filter.js') }}"></script>
    <script src="{{ asset('assets/js/student-capability/bulk-action.js') }}"></script>
    <script src="{{ asset('assets/js/student-capability/modal.js') }}"></script>
    <script src="{{ asset('assets/js/default-delete.js') }}"></script>
    <script src="{{ asset('assets/js/student-capability/save-data-to-session.js') }}"></script>
    <script>
        const url = "{{ route('studentCapability.capabilityList', ['academic_year' => $academic_year->id, 'grade' => $grade->id]) }}";
        let InitDatatable;
        $(function() {
            InitDatatable = initDatatable(url, [0, 7]);
        });

        $(document).on("click", ".tbr_modal_help_btn", function (e) {
            showModalHelp("#modalHelpCreateCapability");
        });

        $('.tbr_finance').addClass('nav-expanded');
        $('.tbr_finance__student_capability').addClass('nav-active');
    </script>
@endsection