@extends('layouts.app')
@section('title', 'Laporan')

@section('blockhead')
    <link rel="stylesheet" href="{{ asset('porto/vendor/datatables/media/css/dataTables.bootstrap4.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/datatable.css') }}">
@endsection

@section('content')
    <header class="page-header">
        <h2>Laporan Pemasukkan</h2>
        <div class="right-wrapper text-right">
            <ol class="breadcrumbs">
                <li>
                    <a href="{{ url('/') }}">
                        <i class="bx bx-home-alt" aria-hidden="true"></i>
                    </a>
                </li>
                <li>
                    <span>Laporan Pemasukkan</span>
                </li>
            </ol>
        </div>
    </header>

    <div class="row">
        <div class="col">
            <ul class="nav nav-tabs tbr_tabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <a class="nav-link active" id="detail-tab" data-toggle="tab" href="#detail" role="tab" aria-controls="detail" aria-selected="true">
                        <div class="d-flex align-items-center">
                            <span class="mx-2 tbr_weight-medium">Rincian</span>
                        </div>
                    </a>
                </li>
                <li class="nav-item" role="presentation">
                    <a class="nav-link" id="recapitulation-tab" data-toggle="tab" href="#recapitulation" role="tab" aria-controls="recapitulation" aria-selected="true">
                        <div class="d-flex align-items-center">
                            <span class="mx-2 tbr_weight-medium">Rekapitulasi</span>
                        </div>
                    </a>
                </li>
            </ul>
            <div class="tab-content tbr_tab_content mb-4 mb-xl-0">
                <div class="tab-pane fade show active" id="detail" role="tabpanel" aria-labelledby="detail-tab">
                    <div class="tbr_report_filter">
                        <div class="tbr_report_input tbr_report_input--daterange">
                            <div class="form-group">
                                <div class="input-daterange input-group tbr_fix_ig">
                                    <span class="input-group-prepend p-0">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
                                            <g id="Layer_2" data-name="Layer 2" opacity="0.5">
                                                <g id="calendar">
                                                    <rect id="Rectangle_543" data-name="Rectangle 543" width="24" height="24" fill="#abb4be" opacity="0"/>
                                                    <path id="Path_101" data-name="Path 101" d="M18,4H17V3a1,1,0,0,0-2,0V4H9V3A1,1,0,0,0,7,3V4H6A3,3,0,0,0,3,7V19a3,3,0,0,0,3,3H18a3,3,0,0,0,3-3V7a3,3,0,0,0-3-3ZM6,6H7V7A1,1,0,0,0,9,7V6h6V7a1,1,0,0,0,2,0V6h1a1,1,0,0,1,1,1v4H5V7A1,1,0,0,1,6,6ZM18,20H6a1,1,0,0,1-1-1V13H19v6A1,1,0,0,1,18,20Z" fill="#abb4be"/>
                                                    <circle id="Ellipse_41" data-name="Ellipse 41" cx="1" cy="1" r="1" transform="translate(7 15)" fill="#abb4be"/>
                                                    <path id="Path_102" data-name="Path 102" d="M16,15H12a1,1,0,0,0,0,2h4a1,1,0,0,0,0-2Z" fill="#abb4be"/>
                                                </g>
                                            </g>
                                        </svg>
                                    </span>
                                    <input
                                        type="text"
                                        name="date_start"
                                        id="date_start"
                                        class="form-control"
                                        autocomplete="off"
                                    >
                                    <input
                                        type="text"
                                        name="date_end"
                                        id="date_end"
                                        class="form-control tbr_last_input"
                                        autocomplete="off"
                                    >
                                </div>
                            </div>
                        </div>
                        <div class="tbr_report_input">
                            <select name="academic_year" id="academic_year_filter" data-plugin-selectTwo>
                                <option value="" title="Tahun Ajaran">Tahun Ajaran</option>
                                @foreach ($academic_years as $academic_year)
                                    <option value="{{ $academic_year->current_academic_year }}">{{ $academic_year->current_academic_year }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="tbr_report_input">
                            <select name="grade" id="grade_filter" data-plugin-selectTwo>
                                <option value="" title="Kelas">Kelas</option>
                                @foreach ($grades as $grade)
                                    <option value="{{ $grade->label }}">{{ $grade->label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="tbr_report_input">
                            <select name="sub_grade" id="sub_grade_filter" data-plugin-selectTwo>
                                <option value="" title="Subkelas">Subkelas</option>
                                <option value="undefined">Undefined</option>
                                @foreach ($sub_grades as $sub_grade)
                                    <option value="{{ $sub_grade->label }}">{{ $sub_grade->label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="tbr_report_input tbr_report_input--filter">
                            <button id="tbr_filter_data" class="btn tbr_btn tbr_btn-light-primary btn-block">Filter</button>
                        </div>
                        <div class="tbr_report_input tbr_report_input--export">
                            <a href="{{ route('report.exportDetail') }}" target="_blank" class="btn tbr_btn tbr_btn-success" id="tbr_export_detail">
                                <svg class="mr-2" xmlns="http://www.w3.org/2000/svg" id="Group_2400" data-name="Group 2400" width="24" height="24" viewBox="0 0 24 24" class="__web-inspector-hide-shortcut__">
                                    <rect id="Rectangle_1001" data-name="Rectangle 1001" width="24" height="24" fill="none"></rect>
                                    <path id="Path_281" data-name="Path 281" d="M17,8a1,1,0,0,1,0-2h1a4,4,0,0,1,4,4v8a4,4,0,0,1-4,4H6a4,4,0,0,1-4-4V9.993a4,4,0,0,1,4-4H7a1,1,0,0,1,0,2H6a2,2,0,0,0-2,2V18a2,2,0,0,0,2,2H18a2,2,0,0,0,2-2V10a2,2,0,0,0-2-2Z" fill="#fff" opacity="0.3"></path>
                                    <rect id="Rectangle_1002" data-name="Rectangle 1002" width="2" height="12" rx="1" transform="translate(13 14) rotate(180)" fill="#fff" opacity="0.3"></rect>
                                    <path id="Path_282" data-name="Path 282" d="M12-2.586,14.293-.293a1,1,0,0,0,1.414,0,1,1,0,0,0,0-1.414l-3-3a1,1,0,0,0-1.414,0l-3,3a1,1,0,0,0,0,1.414,1,1,0,0,0,1.414,0Z" transform="translate(0 5)" fill="#fff"></path>
                                </svg>
                                Export
                            </a>
                        </div>
                    </div>

                    <div class="row justify-content-center my-4">
                        <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6 col-12">
                            <span class="tbr_widget tbr_widget-invoice tbr_widget-primary mb-3" anim="ripple">
                                <img src="{{ asset('/assets/svg/icons/dollar-s.svg') }}" alt="icon">
                                <img class="tbr_widget_background" src="{{ asset('/assets/svg/etc/Widget-Bg-Invoice.svg') }}" alt="icon">
                                <div class="tbr_widget_content">
                                    <div class="tbr_widget_invoice tbr_weight-bold " id="tbr_total_income">0</div>
                                    <div class="tbr_widget_desc">Total uang masuk</div>
                                </div>
                            </span>
                        </div>
                        <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6 col-12">
                            <span class="tbr_widget tbr_widget-invoice tbr_widget-secondary mb-3" anim="ripple">
                                <img src="{{ asset('/assets/svg/icons/three-line-45.svg') }}" alt="icon">
                                <img class="tbr_widget_background" src="{{ asset('/assets/svg/etc/Widget-Bg-Invoice.svg') }}" alt="icon">
                                <div class="tbr_widget_content">
                                    <div class="tbr_widget_invoice tbr_weight-bold" id="tbr_total_data">0</div>
                                    <div class="tbr_widget_desc">Total item pembayaran</div>
                                </div>
                            </span>
                        </div>
                    </div>

                    <table class="table tbr_table table-hover tbr_detail_table" data-plugin-options='{"searchPlaceholder": "Search"}' style="min-width: 950px;">
                        <thead>
                            <tr>
                                <th width="7%">No</th>
                                <th>ID Pembayaran</th>
                                <th width="15%">Atas Nama</th>
                                <th width="10%">NISP</th>
                                <th width="15%">Nominal</th>
                                <th width="15%">Keterangan</th>
                                <th width="10%">Kelas</th>
                                <th width="10%">Subkelas</th>
                            </tr>
                        </thead>
                    </table>
                </div>
                <div class="tab-pane fade" id="recapitulation" role="tabpanel" aria-labelledby="recapitulation-tab">
                    <div class="tbr_report_filter">
                        <div class="tbr_report_input tbr_report_input--daterange">
                            <div class="form-group">
                                <div class="input-daterange input-group tbr_fix_ig">
                                    <span class="input-group-prepend p-0">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
                                            <g id="Layer_2" data-name="Layer 2" opacity="0.5">
                                                <g id="calendar">
                                                    <rect id="Rectangle_543" data-name="Rectangle 543" width="24" height="24" fill="#abb4be" opacity="0"/>
                                                    <path id="Path_101" data-name="Path 101" d="M18,4H17V3a1,1,0,0,0-2,0V4H9V3A1,1,0,0,0,7,3V4H6A3,3,0,0,0,3,7V19a3,3,0,0,0,3,3H18a3,3,0,0,0,3-3V7a3,3,0,0,0-3-3ZM6,6H7V7A1,1,0,0,0,9,7V6h6V7a1,1,0,0,0,2,0V6h1a1,1,0,0,1,1,1v4H5V7A1,1,0,0,1,6,6ZM18,20H6a1,1,0,0,1-1-1V13H19v6A1,1,0,0,1,18,20Z" fill="#abb4be"/>
                                                    <circle id="Ellipse_41" data-name="Ellipse 41" cx="1" cy="1" r="1" transform="translate(7 15)" fill="#abb4be"/>
                                                    <path id="Path_102" data-name="Path 102" d="M16,15H12a1,1,0,0,0,0,2h4a1,1,0,0,0,0-2Z" fill="#abb4be"/>
                                                </g>
                                            </g>
                                        </svg>
                                    </span>
                                    <input
                                        type="text"
                                        name="date_start"
                                        id="recap_date_start"
                                        class="form-control"
                                        autocomplete="off"
                                    >
                                    <input
                                        type="text"
                                        name="date_end"
                                        id="recap_date_end"
                                        class="form-control tbr_last_input"
                                        autocomplete="off"
                                    >
                                </div>
                            </div>
                        </div>
                        <div class="tbr_report_input">
                            <select name="academic_year" id="recap_academic_year_filter" data-plugin-selectTwo>
                                <option value="" title="Tahun Ajaran">Tahun Ajaran</option>
                                @foreach ($academic_years as $academic_year)
                                    <option value="{{ $academic_year->current_academic_year }}">{{ $academic_year->current_academic_year }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="tbr_report_input">
                            <select name="grade" id="recap_grade_filter" data-plugin-selectTwo>
                                <option value="" title="Kelas">Kelas</option>
                                @foreach ($grades as $grade)
                                    <option value="{{ $grade->label }}">{{ $grade->label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="tbr_report_input">
                            <select name="sub_grade" id="recap_sub_grade_filter" data-plugin-selectTwo>
                                <option value="" title="Subkelas">Subkelas</option>
                                <option value="undefined">Undefined</option>
                                @foreach ($sub_grades as $sub_grade)
                                    <option value="{{ $sub_grade->label }}">{{ $sub_grade->label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="tbr_report_input tbr_report_input--filter">
                            <button id="tbr_filter_recap_data" class="btn tbr_btn tbr_btn-light-primary btn-block">Filter</button>
                        </div>
                        <div class="tbr_report_input tbr_report_input--export">
                            <a href="{{ route('report.exportRecap') }}" target="_blank" class="btn tbr_btn tbr_btn-success" id="tbr_export_recap">
                                <svg class="mr-2" xmlns="http://www.w3.org/2000/svg" id="Group_2400" data-name="Group 2400" width="24" height="24" viewBox="0 0 24 24" class="__web-inspector-hide-shortcut__">
                                    <rect id="Rectangle_1001" data-name="Rectangle 1001" width="24" height="24" fill="none"></rect>
                                    <path id="Path_281" data-name="Path 281" d="M17,8a1,1,0,0,1,0-2h1a4,4,0,0,1,4,4v8a4,4,0,0,1-4,4H6a4,4,0,0,1-4-4V9.993a4,4,0,0,1,4-4H7a1,1,0,0,1,0,2H6a2,2,0,0,0-2,2V18a2,2,0,0,0,2,2H18a2,2,0,0,0,2-2V10a2,2,0,0,0-2-2Z" fill="#fff" opacity="0.3"></path>
                                    <rect id="Rectangle_1002" data-name="Rectangle 1002" width="2" height="12" rx="1" transform="translate(13 14) rotate(180)" fill="#fff" opacity="0.3"></rect>
                                    <path id="Path_282" data-name="Path 282" d="M12-2.586,14.293-.293a1,1,0,0,0,1.414,0,1,1,0,0,0,0-1.414l-3-3a1,1,0,0,0-1.414,0l-3,3a1,1,0,0,0,0,1.414,1,1,0,0,0,1.414,0Z" transform="translate(0 5)" fill="#fff"></path>
                                </svg>
                                Export
                            </a>
                        </div>
                    </div>

                    <div class="row justify-content-center my-4">
                        <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6 col-12">
                            <span class="tbr_widget tbr_widget-invoice tbr_widget-primary mb-3" anim="ripple">
                                <img src="{{ asset('/assets/svg/icons/dollar-s.svg') }}" alt="icon">
                                <img class="tbr_widget_background" src="{{ asset('/assets/svg/etc/Widget-Bg-Invoice.svg') }}" alt="icon">
                                <div class="tbr_widget_content">
                                    <div class="tbr_widget_invoice tbr_weight-bold " id="tbr_total_recap_income">0</div>
                                    <div class="tbr_widget_desc">Total uang masuk</div>
                                </div>
                            </span>
                        </div>
                        <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6 col-12">
                            <span class="tbr_widget tbr_widget-invoice tbr_widget-secondary mb-3" anim="ripple">
                                <img src="{{ asset('/assets/svg/icons/three-line-45.svg') }}" alt="icon">
                                <img class="tbr_widget_background" src="{{ asset('/assets/svg/etc/Widget-Bg-Invoice.svg') }}" alt="icon">
                                <div class="tbr_widget_content">
                                    <div class="tbr_widget_invoice tbr_weight-bold" id="tbr_total_recap_data">0</div>
                                    <div class="tbr_widget_desc">Total item pembayaran</div>
                                </div>
                            </span>
                        </div>
                    </div>

                    <table class="table tbr_table table-hover tbr_recap_table" data-plugin-options='{"searchPlaceholder": "Search"}' style="min-width: 950px;">
                        <thead>
                            <tr>
                                <th width="7%">No</th>
                                <th>Nama Biaya</th>
                                <th>Uang Masuk</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <ul class="tbr_sticky_toolbar">
        <li class="tbr_sticky_toolbar_item" id="tbr_filter_reset">
            <a href="#" onclick="" class="tbr_sticky_toolbar-orange">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
                    <g id="Layer_2" data-name="Layer 2" opacity="0.5">
                        <g id="refresh">
                            <rect id="Rectangle_1152" data-name="Rectangle 1152" width="24" height="24" fill="#ffa800" opacity="0"></rect>
                            <path id="Path_304" data-name="Path 304" d="M3.742,13.43a1,1,0,0,1,1.252.65A7.151,7.151,0,0,0,11.876,19a7.106,7.106,0,0,0,7.192-7,7.106,7.106,0,0,0-7.192-7A7.279,7.279,0,0,0,7.218,6.67l2.174-.36a1,1,0,1,1,.321,1.98l-4.247.7h-.17a1,1,0,0,1-.341-.06.331.331,0,0,1-.1-.06.782.782,0,0,1-.2-.11l-.09-.11c0-.05-.09-.09-.13-.15s0-.1-.05-.14a1.339,1.339,0,0,1-.07-.18l-.751-4a1.019,1.019,0,0,1,2-.38l.27,1.45A9.234,9.234,0,0,1,11.876,3a9.108,9.108,0,0,1,9.195,9,9.108,9.108,0,0,1-9.195,9,9.134,9.134,0,0,1-8.834-6.32,1,1,0,0,1,.7-1.25Z" transform="translate(-0.036)" fill="#ffa800"></path>
                        </g>
                    </g>
                </svg>
            </a>
        </li>
        <li class="tbr_sticky_toolbar_item">
            <a href="{{ route('report.index') }}" class="tbr_sticky_toolbar-info">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
                    <g id="Layer_2" data-name="Layer 2" opacity="0.5">
                        <g id="arrow-back">
                            <rect id="Rectangle_1737" data-name="Rectangle 1737" width="24" height="24" transform="translate(24) rotate(90)" fill="#6866e9" opacity="0"></rect>
                            <path id="Path_690" data-name="Path 690" d="M19,11H7.14l3.63-4.36A1,1,0,0,0,9.23,5.36l-5,6a1.19,1.19,0,0,0-.09.15.127.127,0,0,1-.07.13.961.961,0,0,0,0,.72.127.127,0,0,0,.07.13,1.19,1.19,0,0,0,.09.15l5,6a1,1,0,1,0,1.54-1.28L7.14,13H19a1,1,0,0,0,0-2Z" fill="#6866e9"></path>
                        </g>
                    </g>
                </svg>
            </a>
        </li>
    </ul>
@endsection
@section('blockfoot')
    <script src="{{ asset('porto/vendor/moment/luxon.min.js') }}"></script>
    <script src="{{ asset('porto/vendor/bootstrap-datepicker/js/bootstrap-datepicker.min.js') }}"></script>
    <script src="{{ asset('porto/vendor/bootstrap-datepicker/locales/bootstrap-datepicker.id.min.js') }}"></script>
    <script src="{{ asset('porto/vendor/datatables/media/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('porto/vendor/datatables/media/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('assets/js/report/income-datatable.js') }}"></script>
    <script src="{{ asset('assets/js/report/recap-datatable.js') }}"></script>
    <script>
        var detailDatatable = "";
        var recapDatatable = "";

        var url = "{{ route('report.detailList') }}"
        var recapUrl = "{{ route('report.recapList') }}"
        var orderFalse = [0];

        $(function() {
            detailDatatable = initDetailDatatable(url, orderFalse, function() {
                $('[data-toggle="tooltip"]').tooltip({
                    trigger: "manual",
                    container: 'body',
                    boundary: 'viewport',
                });

                $('[data-toggle="tooltip"]').on('mouseenter', function () {
                    $(this).tooltip('show');
                });

                $('[data-toggle="tooltip"]').on('mouseleave', function () {
                    const currentElement = $(this);
                    if ($('.tbr_income_desc:hover').length == 0) {
                        currentElement.tooltip('hide');
                    }
                });

                $(document).on('mouseleave', '.tbr_income_desc', function () {
                    $(this).tooltip ('hide');
                })
            });

            $("#recapitulation-tab").on("shown.bs.tab", function (e) {
                if (recapDatatable == "") {
                    var recapOrderFalse = [];

                    let date = DateTime.now().toFormat("dd/LL/yyyy");

                    $('#recap_date_start').datepicker('setDate', date);
                    $('#recap_date_end').datepicker('setDate', date);

                    recapDatatable = initRecapDatatable(recapUrl, recapOrderFalse);
                }
            })
        });

        $('html').addClass('sidebar-left-collapsed');
        $('.tbr_report .nav-link').addClass('nav-active');
    </script>
    <script src="{{ asset('assets/js/report/income-filter.js') }}"></script>
@endsection