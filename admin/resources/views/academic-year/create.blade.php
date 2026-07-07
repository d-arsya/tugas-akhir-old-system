@extends('layouts.app')
@section('title', 'Tambah Tahun Ajaran')
@section('blockhead')
    <link rel="stylesheet" href="{{ asset('porto/vendor/datatables/media/css/dataTables.bootstrap4.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/datatable.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/ios7-switch.css') }}" />
@endsection
@section('content')
    @include('academic-year.partials.create-page-header')

    <div class="row justify-content-center">
        <div class="col-xl-5 col-lg-5 col-md-12 col-sm-12 col-12">
            <div class="card tbr_card mb-3 mb-lg-0">
                <div class="card-body p-4">
                    <h4 class="tbr_card_title mb-3">Data tahun ajaran</h4>
                    <form
                        action="{{ route('academic-year.store') }}"
                        method="POST"
                        id="main-form"
                        data-redirect={{ route('academic-year.index') }}
                    >
                        @csrf

                        <div class="form-group">
                            <label
                                class="control-label text-lg-right d-flex m-0"
                                for="year"
                            >
                                Tahun Ajaran
                                <span class="help-block ml-2">required</span>
                            </label>
                            <div class="tbr_input_acy">
                                <input
                                    type="number"
                                    min="1"
                                    max="9999"
                                    class="form-control"
                                    id="start_year"
                                    name="start_year"
                                    placeholder="0000"
                                    onkeypress="return isNumberKey(event)"
                                >
                                <div class="tbr_saparator">/</div>
                                <input
                                    type="number"
                                    min="1"
                                    max="9999"
                                    class="form-control"
                                    id="end_year"
                                    name="end_year"
                                    placeholder="0000"
                                    onkeypress="return isNumberKey(event)"
                                    readonly
                                >
                            </div>
                            <span class="help-block tbr_text-grey">
                                Tahun ajaran harus urut dari tahun ajaran terkecil ke tahun ajaran terbesar.
                            </span>
                        </div>
                        <div class="tbr_date_range mb-4">
                            <label
                                class="control-label text-lg-right d-flex m-0"
                                for="serial_number"
                            >
                                Atur periode (dalam 1 tahun)
                                <span class="help-block ml-2">required</span>
                            </label>
                            <div
                                class="input-group tbr_fix_ig mr-4"
                            >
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
                                    name="cost_date_start"
                                    id="cost_date_start"
                                    class="form-control"
                                >
                                <span class="tbr_ig_center">
                                    Sampai
                                </span>
                                <input
                                    type="text"
                                    name="cost_date_end"
                                    id="cost_date_end"
                                    class="form-control tbr_last_input"
                                    readonly
                                >
                            </div>
                        </div>
                        <ul class="nav nav-tabs tbr_tabs" id="myTab" role="tablist">
                            <li class="nav-item" role="presentation">
                                <a class="nav-link academic_year active" id="psb-tab" data-toggle="tab" href="#psb" role="tab" aria-controls="psb" aria-selected="true">
                                    <div class="d-flex align-items-center">
                                        <span class="mx-2 tbr_weight-bold">PSB</span>
                                    </div>
                                </a>
                            </li>
                            <li class="nav-item" role="presentation">
                                <a class="nav-link academic_year" id="akademik-tab" data-toggle="tab" href="#akademik" role="tab" aria-controls="akademik" aria-selected="false">
                                    <div class="d-flex align-items-center">
                                        <span class="mx-2 tbr_weight-bold">Akademik</span>
                                    </div>
                                </a>
                            </li>
                        </ul>
                        <div class="tab-content tbr_tab_content academic_year" id="myTabContent">
                            <div class="tab-pane academic_year fade show active" id="psb" role="tabpanel" aria-labelledby="psb-tab">
                                <div class="form-group">
                                    <label
                                        class="control-label text-lg-right d-flex m-0"
                                        for="active_kbm"
                                    >
                                        Tanggal mulai aktif KBM
                                        <span class="help-block ml-2">required</span>
                                    </label>
                                    <div class="input-group tbr_fix_ig">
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
                                            name="active_kbm"
                                            id="active_kbm"
                                            class="form-control"
                                            spellcheck="false"
                                            onkeypress="return isNumberKey(event)"
                                            data-plugin-datepicker=""
                                            data-plugin-options='{
                                                "format": "dd-mm-yyyy",
                                                "autoclose": "true",
                                                "todayHighlight": "true",
                                                "language": "id"
                                            }'
                                        >
                                    </div>
                                </div>
        
                                <div class="form-group">
                                    <label
                                        class="control-label text-lg-right d-flex m-0"
                                        for="note"
                                    >
                                        Catatan
                                        <span class="help-block ml-2">optional</span>
                                    </label>
                                    <textarea
                                        name="note"
                                        id="note"
                                        class="form-control tbr_disables_resizing"
                                        spellcheck="false"
                                        rows="3"
                                    ></textarea>
                                    <span class="help-block tbr_text-grey">
                                        Dapat berupa informasi singkat seperti tanggal mulai dan akhir PSB
                                    </span>
                                </div>
        
                                <div class="form-group">
                                    <label
                                        class="control-label text-lg-right d-flex m-0"
                                        for="serial_number"
                                    >
                                        Nomor Urut
                                        <span class="help-block ml-2">required</span>
                                    </label>
                                    <input
                                        type="text"
                                        name="serial_number"
                                        id="serial_number"
                                        class="form-control"
                                        spellcheck="false"
                                        onkeypress="return isNumberKey(event)"
                                    >
                                    <span class="help-block tbr_text-grey">
                                        Tentukan nomor urut mulai untuk para pendaftar
                                        misalnya 01, 001, 0001, dll.
                                    </span>
                                </div>
        
                                <div class="tbr_switch_block mb-4">
                                    <div class="form-group row align-items-center mb-0">
                                        <div class="col-8">
                                            <label
                                                class="tbr_weight-italic mb-0"
                                                for="status"
                                            >
                                                Klik menjadi hijau maka status PSB akan dibuka.
                                            </label>
                                        </div>
                                        <div class="col-4">
                                            <input
                                                type="hidden"
                                                name="status"
                                                value="0"
                                            >
                                            <div class="switch switch-lg tbr_switch-secondary">
                                                <input
                                                    type="checkbox"
                                                    name="status"
                                                    id="status-1"
                                                    data-plugin-ios-switch=""
                                                    value="1"
                                                >
                                            </div>
                                        </div>
                                    </div>
                                    <div
                                        class="tbr_radio_block text-left text-sm-center form-group"
                                        id="academic-year-type"
                                        style="display: none;"
                                    >
                                        <div class="p-2">
                                            <div class="custom-control custom-radio custom-control-inline m-2">
                                                <input
                                                    type="radio"
                                                    id="reguler"
                                                    name="type"
                                                    class="custom-control-input"
                                                    value="reguler"
                                                    checked
                                                >
                                                <label
                                                    class="custom-control-label"
                                                    for="reguler"
                                                >Jalur Reguler</label>
                                            </div>
                                            <div class="custom-control custom-radio custom-control-inline m-2">
                                                <input
                                                    type="radio"
                                                    id="indent"
                                                    name="type"
                                                    class="custom-control-input"
                                                    value="indent"
                                                >
                                                <label
                                                    class="custom-control-label"
                                                    for="indent"
                                                >Jalur Indent</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane academic_year fade" id="akademik" role="tabpanel" aria-labelledby="akademik-tab">
                                <div class="tbr_switch_block mb-4">
                                    <div class="form-group row align-items-center mb-0">
                                        <div class="col-8">
                                            <label
                                                class="tbr_weight-italic mb-0"
                                                for="is_current"
                                            >
                                                Klik menjadi hijau maka status Akademik akan berjalan.
                                            </label>
                                        </div>
                                        <div class="col-4">
                                            <input
                                                type="hidden"
                                                name="is_current"
                                                value="0"
                                            >
                                            <div class="switch switch-lg tbr_switch-secondary">
                                                <input
                                                    type="checkbox"
                                                    name="is_current"
                                                    id="is_current-1"
                                                    data-plugin-ios-switch=""
                                                    value="1"
                                                >
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <span class="help-block">
                                    Ketika memberikan status <span class="tbr_weight-bold">berjalan</span> pada tahun ajaran ini maka secara otomatis tahun ajaran yang lain (berlalu) statusnya berubah menjadi <span class="tbr_weight-bold">berakhir</span>.
                                </span>
                            </div>
                        </div>

                        <div class="text-right mt-4">
                            <button
                                type="submit"
                                anim="ripple"
                                class="btn tbr_btn tbr_btn-primary d-inline-flex"
                            >
                                <span class="tbr_btn_text">Simpan</span>
                            </button>
                        </div>

                        {{-- Modal --}}
                        @foreach ($levels as $index => $level)
                            <div
                                id="add-quota-{{ $level->id }}"
                                data-index="{{ $index }}"
                                tabindex="-1"
                                role="dialog"
                                class="zoom-anim-dialog modal-block modal-block-sm mfp-hide tbr_custom_modal tbr_modal_zoom_anim tbr_edit_modal"
                            >
                                <input
                                    type="hidden"
                                    name="level_id[]"
                                    value="{{ $level->id }}"
                                >
                                <div class="tbr_modal_content">
                                    <section class="card">
                                        <header class="card-header">
                                            <h2 class="card-title">Tambah atau edit kuota</h2>
                                        </header>
                                        <div class="card-body">
                                            <div class="form-group">
                                                <label
                                                    class="control-label text-lg-right d-flex m-0"
                                                    for="level_name_{{ $index }}"
                                                >
                                                    Nama Jenjang
                                                    <span class="help-block ml-2">required</span>
                                                </label>
                                                <input
                                                    type="text"
                                                    name="level_name"
                                                    id="level_name_{{ $index }}"
                                                    class="form-control"
                                                    autocomplete="off"
                                                    value="{{ $level->name }}"
                                                    spellcheck="false"
                                                    readonly
                                                >
                                            </div>

                                            <div class="form-group mb-1">
                                                <label
                                                    class="control-label text-lg-right d-flex m-0"
                                                    for="quota_{{ $index }}"
                                                >
                                                    Kuota Peserta
                                                    <span class="help-block ml-2">required</span>
                                                </label>
                                                <input
                                                    type="number"
                                                    min="0"
                                                    name="quota[]"
                                                    id="quota_{{ $index }}"
                                                    class="form-control"
                                                    autocomplete="off"
                                                    value="{{ $level->name }}"
                                                    spellcheck="false"
                                                >
                                            </div>
                                        </div>
                                        <footer class="card-footer">
                                            <div class="text-right">
                                                <button
                                                    type="button"
                                                    anim="ripple"
                                                    class="btn tbr_btn tbr_btn-light modal-dismiss d-inline-flex mr-2"
                                                >
                                                    Batal
                                                </button>
                                                <button
                                                    type="button"
                                                    anim="ripple"
                                                    class="btn tbr_btn tbr_btn-primary d-inline-flex saveQuota"
                                                >
                                                    <span class="tbr_btn_text">Simpan</span>
                                                </button>
                                            </div>
                                        </footer>
                                    </section>
                                </div>
                            </div>
                        @endforeach
                    </form>
                </div>
            </div>
        </div>
        <div class="col-xl-7 col-lg-7 col-md-12 col-sm-12 col-12">
            <div class="card tbr_card">
                <div class="card-body p-4">
                    <h4 class="tbr_card_title">Kuota jenjang</h4>
                    <p class="tbr_text-grey">
                        Silakan tambahakan kuota pada masing-masing jenjang.
                    </p>

                    <table
                        class="table tbr_table"
                        data-plugin-options='{"searchPlaceholder": "Search"}'
                        style="min-width: 580px;"
                        data-url=""
                    >
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Jenjang</th>
                                <th>Kuota</th>
                                <th>PSB</th>
                                <th>
                                    TMQ
                                    <svg
                                        class="ml-1"
                                        data-toggle="tooltip"
                                        data-placement="top"
                                        title="Dari kenaikan jenjang."
                                        data-html="true"
                                        xmlns="http://www.w3.org/2000/svg" id="Group_6183" data-name="Group 6183" width="24" height="24" viewBox="0 0 24 24">
                                        <rect id="Rectangle_2749" data-name="Rectangle 2749" width="24" height="24" fill="none"/>
                                        <circle id="Ellipse_343" data-name="Ellipse 343" cx="10" cy="10" r="10" transform="translate(2 2)" fill="#ffa800" opacity="0.3"/>
                                        <path id="Path_897" data-name="Path 897" d="M12,16a1,1,0,1,1-1,1A1,1,0,0,1,12,16Zm-1.409-1.132V13.209h1.26A2.71,2.71,0,0,0,14.6,10.4a2.71,2.71,0,0,0-2.751-2.814A2.681,2.681,0,0,0,9.121,10.4H7.336a4.433,4.433,0,0,1,4.515-4.473,4.473,4.473,0,1,1,0,8.946Z" fill="#ffa800" fill-rule="evenodd"/>
                                    </svg>
                                </th>
                                <th>Sisa</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </div>

    @include('academic-year.confirmation-modal')
    @include('academic-year.confirmation-modal-closed')
@endsection
@section('blockfoot')
    <script src="{{ asset('porto/vendor/datatables/media/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('porto/vendor/datatables/media/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('porto/vendor/bootstrap-datepicker/js/bootstrap-datepicker.min.js') }}"></script>
    <script src="{{ asset('porto/vendor/select2/js/select2.js') }}"></script>
    <script src="{{ asset('porto/vendor/ios7-switch/ios7-switch.js') }}"></script>
    <script src="{{ asset('assets/js/default-datatable.js') }}"></script>
    <script src="{{ asset('assets/js/default-ajax.js') }}"></script>
    <script src="{{ asset('assets/js/academic-year/hide-type-checkbox.js') }}"></script>
    <script src="{{ asset('assets/js/input-number-strict.js') }}"></script>
    <script src="{{ asset('assets/js/academic-year/input-academic-year-name.js') }}"></script>
    <script src="{{ asset('assets/js/student-cost/period.js') }}"></script>
    <script>
        const url = "{{ route('academic-year.levelList') }}";
        let table = "";
        $(function() {
            table = initDatatable(url, [6]);
        });
    </script>
    <script src="{{ asset('assets/js/add-quota.js') }}"></script>
    <script>
        $('.tbr_master, .tbr_master__academic_year').addClass('nav-expanded');
        $('.tbr_master__academic_year_add').addClass('nav-active');
    </script>
@endsection