@extends('layouts.app')
@section('title', 'Tambah PSB')
@section('blockhead')
    <link rel="stylesheet" href="{{ asset('assets/css/wizard.css') }}" />
@endsection
@section('content')
    @include('registrant.create.data.partials.page-header')

    <div class="row justify-content-center">
        <div class="col-xl-10 col-lg-10 col-md-12 col-sm-12 col-12">
            <div class="tbr_wizard">
                <form
                    action="{{ route('registrant.create.validateAttachmentData') }}"
                    method="POST"
                    id="main-form"
                    autocomplete="off"
                >
                    @csrf
                    @include('registrant.create.data.partials.wizard')
                    <div class="tbr_wizard_body">

                        @if (getGroupAllDisable($setting_forms, 'attachment data'))
                            <div class="alert tbr_alert-danger m-0" role="alert">
                                Kami belum membutuhkan data dibagian atau bidang ini. Silakan abaikan dan klik tombol selanjutnya.
                            </div>
                        @endif

                        {{-- Dynamic From --}}
                        @if (getInputStatus($setting_forms, 63))
                            <div class="form-group row">
                                <label class="col-lg-4 control-label text-lg-right m-0" for="attach_certificate">
                                    {{ getInputLabel($setting_forms, 63) }}
                                    <span class="tbr_form_required">{{ formInfoText($setting_forms, 63) }}</span>
                                </label>
                                <div class="col-lg-8">
                                    <div class="input-group">
                                        <div class="custom-file tbr_custom_file">
                                            <input
                                                type="file"
                                                name="attach_certificate"
                                                id="attach_certificate"
                                                class="custom-file-input"
                                                accept="image/jpeg, image/png"
                                            >
                                            <label class="custom-file-label text-truncate" for="attach_certificate">Choose file</label>
                                        </div>
                                    </div>
                                    <span class="invalid-feedback d-none" role="alert" data-name="attach_certificate"></span>
                                    <p class="tbr_text-grey tbr_weight-italic mt-2 mb-1">
                                        Foto yang diupload harus berextensi .jpg, jpeg, dan .png.
                                    </p>
                                </div>
                            </div>
                        @endif

                         {{-- Dynamic From --}}
                        @if (getInputStatus($setting_forms, 64))
                            <div class="form-group row">
                                <label class="col-lg-4 control-label text-lg-right m-0" for="attach_photo">
                                    {{ getInputLabel($setting_forms, 64) }}
                                    <span class="tbr_form_required">{{ formInfoText($setting_forms, 64) }}</span>
                                </label>
                                <div class="col-lg-8">
                                    <div class="input-group">
                                        <div class="custom-file tbr_custom_file">
                                            <input
                                                type="file"
                                                name="attach_photo"
                                                id="attach_photo"
                                                class="custom-file-input"
                                                accept="image/jpeg, image/png"
                                            >
                                            <label class="custom-file-label text-truncate" for="attach_photo">Choose file</label>
                                        </div>
                                    </div>
                                    <span class="invalid-feedback d-none" role="alert" data-name="attach_photo"></span>
                                    <p class="tbr_text-grey tbr_weight-italic mt-2 mb-1">
                                        Foto yang diupload harus berextensi .jpg, jpeg, dan .png.
                                        Foto yang diupload harus dengan ukuran 3 x 4 cm
                                    </p>
                                </div>
                            </div>
                        @endif

                         {{-- Dynamic From --}}
                        @if (getInputStatus($setting_forms, 65))
                            <div class="form-group row">
                                <label class="col-lg-4 control-label text-lg-right m-0" for="attach_family_card">
                                    {{ getInputLabel($setting_forms, 65) }}
                                    <span class="tbr_form_required">{{ formInfoText($setting_forms, 65) }}</span>
                                </label>
                                <div class="col-lg-8">
                                    <div class="input-group">
                                        <div class="custom-file tbr_custom_file">
                                            <input
                                                type="file"
                                                name="attach_family_card"
                                                id="attach_family_card"
                                                class="custom-file-input"
                                                accept="image/jpeg, image/png"
                                            >
                                            <label class="custom-file-label text-truncate" for="attach_family_card">Choose file</label>
                                        </div>
                                    </div>
                                    <span class="invalid-feedback d-none" role="alert" data-name="attach_family_card"></span>
                                    <p class="tbr_text-grey tbr_weight-italic mt-2 mb-1">
                                        Foto yang diupload harus berextensi .jpg, jpeg, dan .png.
                                    </p>
                                </div>
                            </div>
                        @endif

                         {{-- Dynamic From --}}
                        @if (getInputStatus($setting_forms, 66))
                            <div class="form-group row">
                                <label class="col-lg-4 control-label text-lg-right m-0" for="attach_ksp">
                                    {{ getInputLabel($setting_forms, 66) }}
                                    <span class="tbr_form_required">{{ formInfoText($setting_forms, 66) }}</span>
                                </label>
                                <div class="col-lg-8">
                                    <div class="input-group">
                                        <div class="custom-file tbr_custom_file">
                                            <input
                                                type="file"
                                                name="attach_ksp"
                                                id="attach_ksp"
                                                class="custom-file-input"
                                                accept="image/jpeg, image/png"
                                            >
                                            <label class="custom-file-label text-truncate" for="attach_ksp">Choose file</label>
                                        </div>
                                    </div>
                                    <span class="invalid-feedback d-none" role="alert" data-name="attach_ksp"></span>
                                    <p class="tbr_text-grey tbr_weight-italic mt-2 mb-1">
                                        Foto yang diupload harus berextensi .jpg, jpeg, dan .png.
                                    </p>
                                </div>
                            </div>
                        @endif

                         {{-- Dynamic From --}}
                        @if (getInputStatus($setting_forms, 67))
                            <div class="form-group row">
                                <label class="col-lg-4 control-label text-lg-right m-0" for="attach_kip">
                                    {{ getInputLabel($setting_forms, 67) }}
                                    <span class="tbr_form_required">{{ formInfoText($setting_forms, 67) }}</span>
                                </label>
                                <div class="col-lg-8">
                                    <div class="input-group">
                                        <div class="custom-file tbr_custom_file">
                                            <input
                                                type="file"
                                                name="attach_kip"
                                                id="attach_kip"
                                                class="custom-file-input"
                                                accept="image/jpeg, image/png"
                                            >
                                            <label class="custom-file-label text-truncate" for="attach_kip">Choose file</label>
                                        </div>
                                    </div>
                                    <span class="invalid-feedback d-none" role="alert" data-name="attach_kip"></span>
                                    <p class="tbr_text-grey tbr_weight-italic mt-2 mb-1">
                                        Foto yang diupload harus berextensi .jpg, jpeg, dan .png.
                                    </p>
                                </div>
                            </div>
                        @endif

                         {{-- Dynamic From --}}
                        @if (getInputStatus($setting_forms, 68))
                            <div class="form-group row">
                                <label class="col-lg-4 control-label text-lg-right m-0" for="attach_report_card">
                                    {{ getInputLabel($setting_forms, 68) }}
                                    <span class="tbr_form_required">{{ formInfoText($setting_forms, 68) }}</span>
                                </label>
                                <div class="col-lg-8">
                                    <div class="input-group">
                                        <div class="custom-file tbr_custom_file">
                                            <input
                                                type="file"
                                                name="attach_report_card"
                                                id="attach_report_card"
                                                class="custom-file-input"
                                                accept="image/jpeg, image/png"
                                            >
                                            <label class="custom-file-label text-truncate" for="attach_report_card">Choose file</label>
                                        </div>
                                    </div>
                                    <span class="invalid-feedback d-none" role="alert" data-name="attach_report_card"></span>
                                    <p class="tbr_text-grey tbr_weight-italic mt-2 mb-1">
                                        Foto yang diupload harus berextensi .jpg, jpeg, dan .png.
                                    </p>
                                </div>
                            </div>
                        @endif

                         {{-- Dynamic From --}}
                        @if (getInputStatus($setting_forms, 69))
                            <div class="form-group row">
                                <label class="col-lg-4 control-label text-lg-right m-0" for="attach_birth_certificate">
                                    {{ getInputLabel($setting_forms, 69) }}
                                    <span class="tbr_form_required">{{ formInfoText($setting_forms, 69) }}</span>
                                </label>
                                <div class="col-lg-8">
                                    <div class="input-group">
                                        <div class="custom-file tbr_custom_file">
                                            <input
                                                type="file"
                                                name="attach_birth_certificate"
                                                id="attach_birth_certificate"
                                                class="custom-file-input"
                                                accept="image/jpeg, image/png"
                                            >
                                            <label class="custom-file-label text-truncate" for="attach_birth_certificate">Choose file</label>
                                        </div>
                                    </div>
                                    <span class="invalid-feedback d-none" role="alert" data-name="attach_birth_certificate"></span>
                                    <p class="tbr_text-grey tbr_weight-italic mt-2 mb-1">
                                        Foto yang diupload harus berextensi .jpg, jpeg, dan .png.
                                    </p>
                                </div>
                            </div>
                        @endif

                    </div>
                    <div class="tbr_wizard_footer d-flex justify-content-between align-items-center">
                        <a href="{{ route('registrant.create.data.guardian') }}" anim="ripple" class="btn tbr_btn tbr_btn-light tbr_btn-lg tbr_icon-left d-inline-flex">
                            <svg class="mr-0 mr-md-2" xmlns="http://www.w3.org/2000/svg" width="8" height="14" viewBox="0 0 8 14">
                                <path id="Path_350" data-name="Path 350" d="M1.707.293A1,1,0,0,0,.293,1.707l6,6a1,1,0,0,0,1.383.03l6-5.5A1,1,0,1,0,12.324.763L7.03,5.616Z" transform="translate(8) rotate(90)" fill="#abb4be"/>
                            </svg>
                            <span class="d-none d-md-block">Sebelumnya</span>
                        </a>
                        <button type="submit" anim="ripple" class="btn tbr_btn tbr_btn-primary tbr_btn-lg tbr_icon-right d-inline-flex">
                            <div class="tbr_btn_text">
                                Selanjutnya
                                <svg xmlns="http://www.w3.org/2000/svg" width="8" height="14" viewBox="0 0 8 14">
                                    <path id="Path_350" data-name="Path 350" d="M6.707,15.707a1,1,0,0,1-1.414-1.414l6-6a1,1,0,0,1,1.383-.03l6,5.5a1,1,0,1,1-1.351,1.474L12.03,10.384Z" transform="translate(16 -5) rotate(90)" fill="#fff"/>
                                </svg>
                            </span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
@section('blockfoot')
    <script src="{{ asset('assets/js/registrant/submit-data-with-file.js') }}"></script>
    <script src="{{ asset('assets/js/max-file-size.js') }}"></script>
    <script>
        $('.tbr_academic, .tbr_academic__registrant').addClass('nav-expanded');
        $('.tbr_academic__registrant_add').addClass('nav-active');
        $(".tbr_personal, .tbr_identity, .tbr_family, .tbr_guardian, .tbr_attachment").addClass('tbr_active');
    </script>
@endsection
