@extends('layouts.app')
@section('title', 'Form Data Santri')
@section('content')
    <header class="page-header">
        <h2>Form Data Santri</h2>
        <div class="right-wrapper text-right">
            <ol class="breadcrumbs">
                <li>
                    <a href="{{ url('/') }}">
                        <i class="bx bx-home-alt" aria-hidden="true"></i>
                    </a>
                </li>
                <li>
                    <a href="{{ route('setting.form.index') }}">Lainnya</a>
                </li>
                <li>
                    <a href="{{ route('setting.form.index') }}">Pengaturan</a>
                </li>
                <li>
                    <span>Form Data Santri</span>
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
                    @foreach ($personal_datas as $personal_data)
                        @include('setting.includes.card-setting', ['data' => $personal_data])
                    @endforeach
                    @if (count($previous_schools) > 0)
                        <div class="d-flex align-items-center mt-4 mb-3">
                            <span class="tbr_weight-medium text-dark" style="font-size: 15px; font-weight: 600;">Data Sekolah Asal</span>
                        </div>
                        @foreach ($previous_schools as $previous_school)
                            @include('setting.includes.card-setting', ['data' => $previous_school])
                        @endforeach
                    @endif
                </div>
                <div class="tab-pane tbr_form_builder fade" id="identity" role="tabpanel" aria-labelledby="identity-tab">
                    {{-- Data identitas tambahan --}}
                    @if (count($identity_numbers) > 0)
                        <div class="d-flex align-items-center mt-2 mb-3">
                            <span class="tbr_weight-medium text-dark" style="font-size: 15px; font-weight: 600;">Nomor Identitas Tambahan</span>
                        </div>
                        @foreach ($identity_numbers as $identity_number)
                            @include('setting.includes.card-setting', ['data' => $identity_number])
                        @endforeach
                    @endif
                    {{-- Data kesehatan kamu XD --}}
                    @foreach ($health_datas as $health_data)
                        @if ($health_data->type == 'accordion label')
                            @include('setting.includes.card-accordion', ['data' => $health_data, 'top' => false, 'alphabet' => $alphabet_identity[0]])
                        @else
                            @include('setting.includes.card-setting', ['data' => $health_data])
                        @endif
                    @endforeach
                    {{-- Prestasi yang telah kamu raih --}}
                    @foreach ($achievments as $achievment)
                        @if ($achievment->type == 'accordion label')
                            @include('setting.includes.card-accordion', ['data' => $achievment, 'top' => false, 'alphabet' => $alphabet_identity[1]])
                        @else
                            @include('setting.includes.card-setting', ['data' => $achievment])
                        @endif
                    @endforeach
                    {{-- Prestasi dinniyah --}}
                    @foreach ($religious_achievments as $religious_achievment)
                        @if ($religious_achievment->type == 'accordion label')
                            @include('setting.includes.card-accordion', ['data' => $religious_achievment, 'top' => false, 'alphabet' => $alphabet_identity[2]])
                        @else
                            @include('setting.includes.card-setting', ['data' => $religious_achievment])
                        @endif
                    @endforeach
                    {{-- Bakat menonjol --}}
                    @foreach ($gifts as $gift)
                        @if ($gift->type == 'accordion label')
                            @include('setting.includes.card-accordion', ['data' => $gift, 'top' => false, 'alphabet' => $alphabet_identity[3]])
                        @else
                            @include('setting.includes.card-setting', ['data' => $gift])
                        @endif
                    @endforeach
                </div>
                <div class="tab-pane tbr_form_builder fade" id="familiy" role="tabpanel" aria-labelledby="familiy-tab">
                    {{-- Data ayah dan ibu kandung --}}
                    @foreach ($family_datas as $index => $family_data)
                        @if ($family_data->type == 'accordion label')
                            @include('setting.includes.card-accordion', ['data' => $family_data, 'top' => true, 'alphabet' => $alphabet_family[0]])
                        @else
                            @if ($family_data->id == 44)
                                <div class="d-flex my-3 py-1"></div>
                            @endif
                            @include('setting.includes.card-setting', ['data' => $family_data])
                        @endif
                    @endforeach
                    {{-- Data alamat orang tua --}}
                    @foreach ($family_address as $address)
                        @if ($address->type == 'accordion label')
                            @include('setting.includes.card-accordion', ['data' => $address, 'top' => false, 'alphabet' => $alphabet_family[1]])
                        @else
                            @include('setting.includes.card-setting', ['data' => $address])
                        @endif
                    @endforeach
                </div>
                <div class="tab-pane tbr_form_builder fade" id="guardian" role="tabpanel" aria-labelledby="guardian-tab">
                    {{-- Data identitas wali --}}
                    @foreach ($guardian_datas as $guardian_data)
                        @if ($guardian_data->type == 'accordion label')
                            @include('setting.includes.card-accordion', ['data' => $guardian_data, 'top' => true, 'alphabet' => $alphabet_guardian[0]])
                        @else
                            @include('setting.includes.card-setting', ['data' => $guardian_data])
                        @endif
                    @endforeach
                    {{-- Alamat wali --}}
                    @foreach ($guardian_address as $address)
                        @if ($address->type == 'accordion label')
                            @include('setting.includes.card-accordion', ['data' => $address, 'top' => false, 'alphabet' => $alphabet_guardian[1]])
                        @else
                            @include('setting.includes.card-setting', ['data' => $address])
                        @endif
                    @endforeach
                </div>
                <div class="tab-pane tbr_form_builder fade" id="attachment" role="tabpanel" aria-labelledby="attachment-tab">
                    {{-- Data lampiran --}}
                    @foreach ($attachments as $attachment)
                        @include('setting.includes.card-setting', ['data' => $attachment])
                    @endforeach
                </div>
            </div>
        </div>
        <div class="col-xl-4 col-lg-12 col-md-12 col-md-12 col-12">
            <div class="card tbr_card">
                <div class="card-body">
                    <h4 class="tbr_card_sm_title mb-0">Dokumentasi</h4>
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
@endsection
@push('script')
    <script src="{{ asset('porto/vendor/ios7-switch/ios7-switch.js') }}"></script>
    <script src="{{ asset('assets/js/modals.js') }}"></script>
    <script src="{{ asset('assets/js/setting/update-status.js') }}"></script>
    <script src="{{ asset('assets/js/setting/update-visibility.js') }}"></script>
    <script src="{{ asset('assets/js/setting/reset-custom-name.js') }}"></script>
    <script src="{{ asset('assets/js/setting/update-description.js') }}"></script>
    <script>
        $('.tbr_other, .tbr_other__setting').addClass('nav-expanded');
        $('.tbr_other__setting_form_registrant').addClass('nav-active');
    </script>
@endpush