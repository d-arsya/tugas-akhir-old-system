@extends('layouts.app')
@section('title', 'Import PSB')
@section('blockhead')
    <link rel="stylesheet" href="{{ asset('porto/vendor/datatables/media/css/dataTables.bootstrap4.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/datatable.css') }}">
@endsection
@section('content')
    @include('registrant.import.partials.page-header')

    <div class="row justify-content-center">
        <div class="col-xl-8 col-lg-8 col-md-12 col-sm-12 col-12">
            @include('cheatsheet.index')
        </div>

        <div class="col-xl-4 col-lg-4 col-md-12 col-sm-12 col-12">
            <div class="card tbr_card tbr_card_import">
                <div class="card-body p-4">
                    <a
                        href="{{ route('registrant.showAcademicYear', $academic_year->id) }}"
                        class="tbr_ci_back"
                        data-toggle="tooltip"
                        data-placement="bottom"
                        title="Kembali"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" id="Group_6763" data-name="Group 6763" width="24" height="24" viewBox="0 0 24 24">
                            <path id="Path_972" data-name="Path 972" d="M0,0H24V24H0Z" fill="none" fill-rule="evenodd"/>
                            <rect id="Rectangle_2922" data-name="Rectangle 2922" width="2" height="14" rx="1" transform="translate(5 13) rotate(-90)" fill="#6866e9" opacity="0.3"/>
                            <path id="Path_973" data-name="Path 973" d="M3.707,15.707a1,1,0,0,1-1.414-1.414l6-6a1,1,0,0,1,1.383-.03l6,5.5a1,1,0,1,1-1.351,1.474L9.03,10.384Z" transform="translate(-3 21) rotate(-90)" fill="#6866e9"/>
                        </svg>
                    </a>
                    <div class="text-center">
                        <img src="{{ asset('assets/svg/etc/Import.svg') }}" alt="Import">
                        <h4 class="tbr_card_title mt-3">Import file</h4>
                        <p class="tbr_text-grey">
                            Import file dengan ekstensi *.xls, *.xlsx
                            dengan ukuran maksimal 12 MB.
                        </p>
                        <div class="alert tbr_alert-success py-3 pl-3 pr-2 mb-0" role="alert">
                            <div class="d-flex align-items-center tbr_ci_template_block">
                                <svg xmlns="http://www.w3.org/2000/svg" id="Group_6427" data-name="Group 6427" width="36" height="36" viewBox="0 0 36 36">
                                    <path id="Path_239" data-name="Path 239" d="M0,0H36V36H0Z" fill="none" fill-rule="evenodd"/>
                                    <path id="Path_240" data-name="Path 240" d="M6.786,2H18.6a2.25,2.25,0,0,1,1.453.532L27.2,8.576a2.25,2.25,0,0,1,.8,1.718V29.125C28,31.811,27.969,32,25.214,32H6.786C4.031,32,4,31.811,4,29.125V4.875C4,2.189,4.031,2,6.786,2Z" transform="translate(2 1)" fill="#28af52" opacity="0.3"/>
                                    <rect id="Rectangle_837" data-name="Rectangle 837" width="14" height="3" rx="1.5" transform="translate(9 17)" fill="#28af52"/>
                                    <rect id="Rectangle_838" data-name="Rectangle 838" width="8" height="3" rx="1.5" transform="translate(9 23)" fill="#28af52"/>
                                </svg>
                                <span class="text-left">
                                    Download file psb-template
                                    .xls sebagai format import.
                                </span>
                            </div>
                            <a href="{{ route('registrant.exportTemplate', request()->route('academic_year')) }}" anim="ripple" class="btn tbr_btn tbr_btn-light-success d-inline-flex mx-auto mt-3">Download</a>
                        </div>
                    </div>
                    <form action="{{ route('registrant.import', request()->route('academic_year')) }}" method="POST" id="main-form" enctype="multipart/form-data">
                        @csrf
                        <div class="form-group tbr_ci_form text-truncate mt-4">
                            <div class="custom-file">
                                <input type="file" class="custom-file-input" id="customFile" name="file" accept=".csv, application/vnd.openxmlformats-officedocument.spreadsheetml.sheet, application/vnd.ms-excel" data-max-size="4">
                                <label class="custom-file-label" for="customFile">
                                    <svg xmlns="http://www.w3.org/2000/svg" id="Group_2111" data-name="Group 2111" width="24" height="24" viewBox="0 0 24 24">
                                        <rect id="Rectangle_836" data-name="Rectangle 836" width="24" height="24" fill="none"/>
                                        <path id="Path_238" data-name="Path 238" d="M3.5,21h17A1.5,1.5,0,0,0,22,19.5V8.5A1.5,1.5,0,0,0,20.5,7H10L7.439,4.439A1.5,1.5,0,0,0,6.379,4H3.5A1.5,1.5,0,0,0,2,5.5v14A1.5,1.5,0,0,0,3.5,21Z" fill="#abb4be" fill-rule="evenodd" opacity="0.3"/>
                                    </svg>
                                    Choose file
                                </label>
                            </div>
                            <button type="submit" anim="ripple" class="btn tbr_btn tbr_btn-primary">
                                <div class="tbr_btn_text">Import</div>
                            </button>
                        </div>
                        <span class="invalid-feedback mt-2" role="alert" data-name="file"></span>
                    </form>
                    <div class="alert tbr_alert-warning tbr_ci_note mb-0 mt-4" role="alert">
                        <ul>
                            <li>Format data sesuai dengan template yang disediakan.</li>
                            <li>Email harus besifat unique.</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
@section('blockfoot')
    <script src="{{ asset('porto/vendor/datatables/media/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('porto/vendor/datatables/media/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('porto/vendor/clipboard/clipboard.min.js') }}"></script>
    <script src="{{ asset('assets/js/import/simple-datatable.js') }}"></script>
    <script src="{{ asset('assets/js/import/copy.js') }}"></script>
    <script src="{{ asset('assets/js/import/extension.js') }}"></script>
    <script src="{{ asset('assets/js/registrant/import-ajax.js') }}"></script>
    <script src="{{ asset('assets/js/location-datatable.js') }}"></script>
    <script src="{{ asset('assets/js/excel-max-file-size.js') }}"></script>
    <script>
        const provinceUrl = "{{ route('location.serverSideProvince') }}";
        const regencyUrl = "{{ route('location.serverSideRegency') }}";
        const districtUrl = "{{ route('location.serverSideDistrict') }}";
        const levelUrl = "{{ route('kbm.level.list') }}";
        let provinceTable = "";
        let regencyTable = "";
        let districtTable = "";
        let levelTable = "";

        $('a[href="#v-location"]').on('shown.bs.tab', function (e) {
            if (typeof(provinceTable) != 'object') {
                console.log(typeof(provinceTable));
                provinceTable = initLocationDatatable(provinceUrl, $("#province-table"));
                regencyTable = initLocationDatatable(regencyUrl, $("#regency-table"));
                districtTable = initDistrictDatatable(districtUrl, $("#district-table"));
            }
        });

        $(function() {
            if (typeof(levelTable) != 'object') {
                console.log(typeof(levelTable));
                levelTable = initLocationDatatable(levelUrl, $("#level-table"));
            }
        });
    </script>
    <script>
        $('.tbr_academic, .tbr_academic__registrant').addClass('nav-expanded');
        $('.tbr_academic__registrant_all').addClass('nav-active');
    </script>
@endsection