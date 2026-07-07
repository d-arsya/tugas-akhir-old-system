@extends('layouts.app')
@section('title', 'Formulir Data Santri')
@section('content')
    <header class="page-header">
        <h2>Formulir Data Santri</h2>
        <div class="right-wrapper text-right">
            <ol class="breadcrumbs">
                <li>
                    <a href="{{ url('/') }}">
                        <i class="bx bx-home-alt" aria-hidden="true"></i>
                    </a>
                </li>
                <li>
                    <a href="{{ route('setting.setting') }}">Pengaturan</a>
                </li>
                <li>
                    <span>Formulir Data Santri</span>
                </li>
            </ol>
        </div>
    </header>

    <div class="row">
        <div class="col-xl-8 col-lg-12 col-md-12 col-md-12 col-12">
            <ul class="nav nav-tabs tbr_tabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <a class="nav-link active" id="personal-data-tab" data-toggle="tab" href="#personal-data" role="tab" aria-controls="personal-data" aria-selected="true">
                        <div class="d-flex align-items-center">
                            <span class="mx-2 tbr_weight-medium">Data Diri</span>
                        </div>
                    </a>
                </li>
                <li class="nav-item" role="presentation">
                    <a class="nav-link" id="identity-tab" data-toggle="tab" href="#identity" role="tab" aria-controls="identity" aria-selected="true">
                        <div class="d-flex align-items-center">
                            <span class="mx-2 tbr_weight-medium">Indentitas</span>
                        </div>
                    </a>
                </li>
                <li class="nav-item" role="presentation">
                    <a class="nav-link" id="familiy-tab" data-toggle="tab" href="#familiy" role="tab" aria-controls="familiy" aria-selected="true">
                        <div class="d-flex align-items-center">
                            <span class="mx-2 tbr_weight-medium">Keluarga</span>
                        </div>
                    </a>
                </li>
                <li class="nav-item" role="presentation">
                    <a class="nav-link" id="guardian-tab" data-toggle="tab" href="#guardian" role="tab" aria-controls="guardian" aria-selected="true">
                        <div class="d-flex align-items-center">
                            <span class="mx-2 tbr_weight-medium">Wali</span>
                        </div>
                    </a>
                </li>
                <li class="nav-item" role="presentation">
                    <a class="nav-link" id="attachment-tab" data-toggle="tab" href="#attachment" role="tab" aria-controls="attachment" aria-selected="true">
                        <div class="d-flex align-items-center">
                            <span class="mx-2 tbr_weight-medium">Lampiran</span>
                        </div>
                    </a>
                </li>
            </ul>
            <div class="tab-content tbr_tab_content mb-4 mb-xl-0" id="myTabContent">
                <div class="tab-pane fade show active tbr_form_builder" id="personal-data" role="tabpanel" aria-labelledby="personal-data-tab">
                    {{-- <div class="tbr_form_panel">
                        <div class="tbr_fp_icon">
                            <img src="{{ asset('assets/svg/icons/doc_basic_input.svg') }}" alt="Paragraph">
                        </div>
                        <div class="tbr_fp_title">
                            <div class="tbr_title">
                                Nama Lengkap (sesuai akta)
                            </div>
                            <div class="tbr_required">
                                <span class="mr-4">
                                    Pendaftar
                                    <svg xmlns="http://www.w3.org/2000/svg" width="9" height="9.582" viewBox="0 0 9 9.582">
                                        <g id="Group_5095" data-name="Group 5095" transform="translate(-2.924)" opacity="0.6">
                                            <path id="Path_788" data-name="Path 788" d="M11.829,6.389l-2.613-1.6,2.613-1.6a.2.2,0,0,0,.066-.274l-.768-1.255a.2.2,0,0,0-.274-.066L8.358,3.124V.2a.2.2,0,0,0-.2-.2H6.688a.2.2,0,0,0-.2.2V3.124L3.994,1.6a.2.2,0,0,0-.274.066L2.953,2.919a.2.2,0,0,0,.066.274l2.613,1.6-2.613,1.6a.2.2,0,0,0-.066.274l.768,1.255a.2.2,0,0,0,.274.066L6.489,6.458V9.383a.2.2,0,0,0,.2.2H8.159a.2.2,0,0,0,.2-.2V6.458l2.495,1.526a.2.2,0,0,0,.274-.066l.768-1.255a.2.2,0,0,0-.066-.274Z" transform="translate(0 0)" fill="#abb4be"/>
                                        </g>
                                    </svg>
                                </span>
                                <span>
                                    Admin
                                    <svg xmlns="http://www.w3.org/2000/svg" width="9" height="9.582" viewBox="0 0 9 9.582">
                                        <g id="Group_5095" data-name="Group 5095" transform="translate(-2.924)" opacity="0.6">
                                            <path id="Path_788" data-name="Path 788" d="M11.829,6.389l-2.613-1.6,2.613-1.6a.2.2,0,0,0,.066-.274l-.768-1.255a.2.2,0,0,0-.274-.066L8.358,3.124V.2a.2.2,0,0,0-.2-.2H6.688a.2.2,0,0,0-.2.2V3.124L3.994,1.6a.2.2,0,0,0-.274.066L2.953,2.919a.2.2,0,0,0,.066.274l2.613,1.6-2.613,1.6a.2.2,0,0,0-.066.274l.768,1.255a.2.2,0,0,0,.274.066L6.489,6.458V9.383a.2.2,0,0,0,.2.2H8.159a.2.2,0,0,0,.2-.2V6.458l2.495,1.526a.2.2,0,0,0,.274-.066l.768-1.255a.2.2,0,0,0-.066-.274Z" transform="translate(0 0)" fill="#abb4be"/>
                                        </g>
                                    </svg>
                                </span>
                            </div>
                        </div>
                        <div class="tbr_fp_actions">
                            <div
                                class="tbr_fp_help"
                                data-toggle="tooltip" 
                                data-placement="top" 
                                title="Klik menjadi putih jika tidak ingin ditampilkan di halaman PSB."
                                data-html="true"
                            >
                                <svg xmlns="http://www.w3.org/2000/svg" id="Layer_2" data-name="Layer 2" width="24" height="24" viewBox="0 0 24 24">
                                    <g id="info">
                                        <rect id="Rectangle_2245" data-name="Rectangle 2245" width="24" height="24" transform="translate(24 24) rotate(180)" fill="#ffa800" opacity="0"/>
                                        <path id="Path_789" data-name="Path 789" d="M12,2A10,10,0,1,0,22,12,10,10,0,0,0,12,2Zm0,18a8,8,0,1,1,8-8A8,8,0,0,1,12,20Z" fill="#ffa800"/>
                                        <circle id="Ellipse_276" data-name="Ellipse 276" cx="1" cy="1" r="1" transform="translate(11 7)" fill="#ffa800"/>
                                        <path id="Path_790" data-name="Path 790" d="M12,10a1,1,0,0,0-1,1v5a1,1,0,0,0,2,0V11A1,1,0,0,0,12,10Z" fill="#ffa800"/>
                                    </g>
                                </svg>
                            </div>
                            <div class="tbr_fp_display">
                                <div class="switch switch-success">
                                    <input
                                        type="checkbox"
                                        name="status"
                                        class="d-none"
                                        data-plugin-ios-switch=""
                                        value=""
                                    >
                                </div>
                            </div>
                            <div
                                class="tbr_fp_visibility"
                                data-toggle="tooltip" 
                                data-placement="top" 
                                title="Klik menjadi putih jika tidak ingin ditampilkan di halaman PSB."
                                data-html="true"
                            >
                                <div class="custom-control custom-checkbox">
                                    <input
                                        type="checkbox" 
                                        class="custom-control-input" 
                                        name="remember" 
                                        id="remember"
                                    >
                                    <label class="tbr_fpv_label" for="remember"></label>
                                </div>
                            </div>
                            <button type="button" class="btn tbr_btn tbr_btn-light-primary tbr_fp_setting" data-toggle="modal" data-target="#change-title-">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
                                    <g id="Layer_2" data-name="Layer 2" opacity="1">
                                        <g id="edit">
                                            <rect id="Rectangle_1027" data-name="Rectangle 1027" width="24" height="24" fill="#e4007e" opacity="0"/>
                                            <path id="Path_286" data-name="Path 286" d="M19.4,7.34,16.66,4.6A2,2,0,0,0,14,4.53l-9,9a2,2,0,0,0-.57,1.21L4,18.91A1,1,0,0,0,5,20h.09l4.17-.38a2,2,0,0,0,1.21-.57l9-9a1.92,1.92,0,0,0-.07-2.71ZM9.08,17.62l-3,.28.27-3L12,9.32l2.7,2.7ZM16,10.68,13.32,8l1.95-2L18,8.73Z" fill="#e4007e"/>
                                        </g>
                                    </g>
                                </svg>
                            </button>
                        </div>
                    </div> --}}
                </div>
                <div class="tab-pane fade" id="identity" role="tabpanel" aria-labelledby="identity-tab">
                </div>
                <div class="tab-pane fade" id="familiy" role="tabpanel" aria-labelledby="familiy-tab">
                </div>
                <div class="tab-pane fade" id="guardian" role="tabpanel" aria-labelledby="guardian-tab">
                </div>
                <div class="tab-pane fade" id="attachment" role="tabpanel" aria-labelledby="attachment-tab">
                </div>
            </div>
        </div>
        
        <div class="col-xl-4 col-lg-12 col-md-12 col-md-12 col-12">
            <div class="card tbr_card">
                <div class="card-body">
                    <h4 class="tbr_card_title mb-1">Dokumentasi</h4>
                    <p class="tbr_text-grey">
                        Keterangan attribute form
                    </p>

                    <div class="tbr_doc_list">
                        <div class="tbr_list_item">
                            <img src="{{ asset('assets/svg/icons/doc_paragraph.svg') }}" alt="Paragraph">
                            <span>Paragraph</span>
                        </div>
                        <div class="tbr_list_item">
                            <img src="{{ asset('assets/svg/icons/doc_basic_input.svg') }}" alt="Basic Input">
                            <span>Basic Input</span>
                        </div>
                        <div class="tbr_list_item">
                            <img src="{{ asset('assets/svg/icons/doc_input_number.svg') }}" alt="Input Number">
                            <span>Input Number</span>
                        </div>
                        <div class="tbr_list_item">
                            <img src="{{ asset('assets/svg/icons/doc_radio_button.svg') }}" alt="Radio Button">
                            <span>Radio Button</span>
                        </div>
                        <div class="tbr_list_item">
                            <img src="{{ asset('assets/svg/icons/doc_checkbox.svg') }}" alt="Checkbox">
                            <span>Checkbox</span>
                        </div>
                        <div class="tbr_list_item">
                            <img src="{{ asset('assets/svg/icons/doc_datepicker.svg') }}" alt="Datepicker">
                            <span>Datepicker</span>
                        </div>
                        <div class="tbr_list_item">
                            <img src="{{ asset('assets/svg/icons/doc_combo_box.svg') }}" alt="Combo Box">
                            <span>Combo Box</span>
                        </div>
                        <div class="tbr_list_item">
                            <img src="{{ asset('assets/svg/icons/doc_address_group.svg') }}" alt="Address Group">
                            <span>Address Group</span>
                        </div>
                        <div class="tbr_list_item">
                            <img src="{{ asset('assets/svg/icons/doc_location_group.svg') }}" alt="Location Group">
                            <span>Location Group</span>
                        </div>
                        <div class="tbr_list_item">
                            <img src="{{ asset('assets/svg/icons/doc_upload.svg') }}" alt="Upload">
                            <span>Upload</span>
                        </div>
                        <div class="tbr_list_item">
                            <img src="{{ asset('assets/svg/icons/doc_texteditor.svg') }}" alt="Texteditor">
                            <span>Texteditor</span>
                        </div>
                        <div class="tbr_list_item">
                            <img src="{{ asset('assets/svg/icons/doc_accordion_label.svg') }}" alt="Accordion Label">
                            <span>Accordion Label</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row">
        <div class="col-lg-8">
            <div class="tabs">
                <ul class="nav nav-tabs">
                    {{-- <li class="nav-item active">
                        <a class="nav-link active" href="#personal-data" data-toggle="tab">Data diri</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#identitas" data-toggle="tab">Identitas</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#family" data-toggle="tab">Keluarga</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#guardian" data-toggle="tab">Wali</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#attachment" data-toggle="tab">Lampiran</a>
                    </li> --}}
                </ul>
                <div class="tab-content">
                    <div id="personal-data" class="tab-pane active">
                        @foreach ($personal_datas as $personal_data)
                            @include('setting.includes.card-setting', ['data' => $personal_data])
                        @endforeach
                    </div>
                    <div id="identitas" class="tab-pane">
                        {{-- Data kesehatan kamu XD --}}
                        @foreach ($health_datas as $health_data)
                            @if ($loop->first)
                                @include('setting.includes.card-accordion', ['data' => $health_data, 'top' => true, 'alphabet' => 'A'])
                            @else
                                @include('setting.includes.card-setting', ['data' => $health_data])
                            @endif
                        @endforeach
                        {{-- Prestasi yang telah kamu raih --}}
                        @foreach ($achievments as $achievment)
                            @if ($loop->first)
                                @include('setting.includes.card-accordion', ['data' => $achievment, 'top' => false, 'alphabet' => 'B'])
                            @else
                                @include('setting.includes.card-setting-single', ['data' => $achievment])
                            @endif
                        @endforeach
                        {{-- Prestasi dinniyah --}}
                        @foreach ($religious_achievments as $religious_achievment)
                            @if ($loop->first)
                                @include('setting.includes.card-accordion', ['data' => $religious_achievment, 'top' => false, 'alphabet' => 'C'])
                            @else
                                @include('setting.includes.card-setting', ['data' => $religious_achievment])
                            @endif
                        @endforeach
                        {{-- Bakat menonjol --}}
                        @foreach ($gifts as $gift)
                            @if ($loop->first)
                                @include('setting.includes.card-accordion', ['data' => $gift, 'top' => false, 'alphabet' => 'D'])
                            @else
                                @include('setting.includes.card-setting-single', ['data' => $gift])
                            @endif
                        @endforeach
                    </div>
                    <div id="family" class="tab-pane">
                        {{-- Data ayah dan ibu kandung --}}
                        @foreach ($family_datas as $family_data)
                            @if ($loop->first)
                                @include('setting.includes.card-accordion', ['data' => $family_data, 'top' => true, 'alphabet' => 'A'])
                            @else
                                @include('setting.includes.card-setting', ['data' => $family_data])
                            @endif
                        @endforeach
                        {{-- Data alamat orang tua --}}
                        @foreach ($family_address as $address)
                            @if ($loop->first)
                                @include('setting.includes.card-accordion', ['data' => $address, 'top' => false, 'alphabet' => 'B'])
                            @else
                                @include('setting.includes.card-setting-single', ['data' => $address])
                            @endif
                        @endforeach
                    </div>
                    <div id="guardian" class="tab-pane">
                        {{-- Data identitas wali --}}
                        @foreach ($guardian_datas as $guardian_data)
                            @if ($loop->first)
                                @include('setting.includes.card-accordion', ['data' => $guardian_data, 'top' => true, 'alphabet' => 'A'])
                            @else
                                @include('setting.includes.card-setting', ['data' => $guardian_data])
                            @endif
                        @endforeach
                        {{-- Alamat wali --}}
                        @foreach ($guardian_address as $address)
                            @if ($loop->first)
                                @include('setting.includes.card-accordion', ['data' => $address, 'top' => false, 'alphabet' => 'B'])
                            @else
                                @include('setting.includes.card-setting-single', ['data' => $address])
                            @endif
                        @endforeach
                    </div>
                    <div id="attachment" class="tab-pane">
                        {{-- Data lampiran --}}
                        @foreach ($attachments as $attachment)
                            @include('setting.includes.card-setting', ['data' => $attachment])
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card">
                <div class="card-body">
                    <h3 class="mt-0">Dokumentasi</h3>
                    <span class="mb-4">Keterangan attribute form</span>
                </div>
            </div>
        </div>
    </div>
@endsection
@push('script')
    <script src="{{ asset('porto/vendor/ios7-switch/ios7-switch.js') }}"></script>
    <script src="{{ asset('assets/js/setting/update-status.js') }}"></script>
    <script src="{{ asset('assets/js/setting/update-visibility.js') }}"></script>
    <script src="{{ asset('assets/js/setting/reset-custom-name.js') }}"></script>
    <script src="{{ asset('assets/js/setting/update-description.js') }}"></script>
    <script>
        $('.tbr_setting').addClass('nav-expanded');
        $('.tbr_setting_form_registrant').addClass('nav-active');
    </script>
@endpush