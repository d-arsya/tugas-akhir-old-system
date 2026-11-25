@extends('register.data.partials.data-wizard')
@section('title')
    Lampiran
@endsection
@section('improve-attachment', 'mb-4')
@section('wizard-content')
    <form
        action="{{ route('register.data.validateAttachmentData') }}"
        method="POST"
        class="main-form"
        autocomplete="off"
    >
        @csrf
        <div class="row no-gutters justify-content-center">
            <div class="col-xl-9 col-lg-9 col-md-10 col-sm-12 col-12">
                @if (getGroupAllInvisible($settings, 'attachment data'))
                    <div class="alert tbr_alert-danger text-center mb-3" role="alert">
                        Kami belum membutuhkan data dibagian atau bidang ini. Silakan abaikan dan klik tombol selanjutnya.
                    </div>
                @else
                    <div class="row justify-content-center mb-3">
                        <div class="col-xl-7 col-lg-7 col-md-10 col-sm-12 col-12">
                            <p class="tbr_text-grey text-center">
                                Silahkan upload lampiran dengan foto yang bagus agar kami
                                dapat membaca informasi yang ada pada lampiran.
                            </p>
                        </div>
                    </div>
                @endif

                {{-- Dynamic Form --}}
                @if (getInputVisibility($settings, 63))
                    <div class="form-group row">
                        <label class="col-md-5 col-form-label text-md-right pt-1">
                            {{ getInputLabel($settings, 63) }}
                            <span class="tbr_form_required">{{ formInfoText($settings, 63) }}</span>
                        </label>
                        <div class="col-md-7">
                            <div class="input-group">
                                <div class="custom-file tbr_custom_file">
                                    <input
                                        type="file"
                                        name="attach_certificate"
                                        id="certificate"
                                        class="custom-file-input"
                                        accept="image/jpeg, image/png"
                                    >
                                    <label class="custom-file-label" for="certificate">Choose file</label>
                                </div>
                            </div>
                            <span class="invalid-feedback d-none" role="alert" data-name="attach_certificate"></span>
                            <p class="tbr_text-grey tbr_weight-italic mt-2 mb-1">
                                Foto yang diupload harus berextensi .jpg, jpeg, dan .png
                            </p>
                        </div>
                    </div>
                @endif

                {{-- Dynamic Form --}}
                @if (getInputVisibility($settings, 64))
                    <div class="form-group row">
                        <label class="col-md-5 col-form-label text-md-right pt-1">
                            {{ getInputLabel($settings, 64) }}
                            <span class="tbr_form_required">{{ formInfoText($settings, 64) }}</span>
                        </label>
                        <div class="col-md-7">
                            <div class="input-group">
                                <div class="custom-file tbr_custom_file">
                                    <input
                                        type="file"
                                        name="attach_photo"
                                        id="photo"
                                        class="custom-file-input"
                                        accept="image/jpeg, image/png"
                                    >
                                    <label class="custom-file-label" for="photo">Choose file</label>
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

                {{-- Dynamic Form --}}
                @if (getInputVisibility($settings, 65))
                    <div class="form-group row">
                        <label class="col-md-5 col-form-label text-md-right pt-1">
                            {{ getInputLabel($settings, 65) }}
                            <span class="tbr_form_required">{{ formInfoText($settings, 65) }}</span>
                        </label>
                        <div class="col-md-7">
                            <div class="input-group">
                                <div class="custom-file tbr_custom_file">
                                    <input
                                        type="file"
                                        name="attach_family_card"
                                        id="family_card"
                                        class="custom-file-input"
                                        accept="image/jpeg, image/png"
                                    >
                                    <label class="custom-file-label" for="family_card">Choose file</label>
                                </div>
                            </div>
                            <span class="invalid-feedback d-none" role="alert" data-name="attach_family_card"></span>
                            <p class="tbr_text-grey tbr_weight-italic mt-2 mb-1">
                                Foto yang diupload harus berextensi .jpg, jpeg, dan .png
                            </p>
                        </div>
                    </div>
                @endif

                {{-- Dynamic Form --}}
                @if (getInputVisibility($settings, 66))
                    <div class="form-group row">
                        <label class="col-md-5 col-form-label text-md-right pt-1">
                            {{ getInputLabel($settings, 66) }}
                            <span class="tbr_form_required">{{ formInfoText($settings, 66) }}</span>
                        </label>
                        <div class="col-md-7">
                            <div class="input-group">
                                <div class="custom-file tbr_custom_file">
                                    <input
                                        type="file"
                                        name="attach_ksp"
                                        id="ksp"
                                        class="custom-file-input"
                                        accept="image/jpeg, image/png"
                                    >
                                    <label class="custom-file-label" for="ksp">Choose file</label>
                                </div>
                            </div>
                            <span class="invalid-feedback d-none" role="alert" data-name="attach_ksp"></span>
                            <p class="tbr_text-grey tbr_weight-italic mt-2 mb-1">
                                Foto yang diupload harus berextensi .jpg, jpeg, dan .png
                            </p>
                        </div>
                    </div>
                @endif

                {{-- Dynamic Form --}}
                @if (getInputVisibility($settings, 67))
                    <div class="form-group row">
                        <label class="col-md-5 col-form-label text-md-right pt-1">
                            {{ getInputLabel($settings, 67) }}
                            <span class="tbr_form_required">{{ formInfoText($settings, 67) }}</span>
                        </label>
                        <div class="col-md-7">
                            <div class="input-group">
                                <div class="custom-file tbr_custom_file">
                                    <input
                                        type="file"
                                        name="attach_kip"
                                        id="kip"
                                        class="custom-file-input"
                                        accept="image/jpeg, image/png"
                                    >
                                    <label class="custom-file-label" for="kip">Choose file</label>
                                </div>
                            </div>
                            <span class="invalid-feedback d-none" role="alert" data-name="attach_kip"></span>
                            <p class="tbr_text-grey tbr_weight-italic mt-2 mb-1">
                                Foto yang diupload harus berextensi .jpg, jpeg, dan .png
                            </p>
                        </div>
                    </div>
                @endif

                {{-- Dynamic Form --}}
                @if (getInputVisibility($settings, 68))
                    <div class="form-group row">
                        <label class="col-md-5 col-form-label text-md-right pt-1">
                            {{ getInputLabel($settings, 68) }}
                            <span class="tbr_form_required">{{ formInfoText($settings, 68) }}</span>
                        </label>
                        <div class="col-md-7">
                            <div class="input-group">
                                <div class="custom-file tbr_custom_file">
                                    <input
                                        type="file"
                                        name="attach_report_card"
                                        id="report_card"
                                        class="custom-file-input"
                                        accept="image/jpeg, image/png"
                                    >
                                    <label class="custom-file-label" for="report_card">Choose file</label>
                                </div>
                            </div>
                            <span class="invalid-feedback d-none" role="alert" data-name="attach_report_card"></span>
                            <p class="tbr_text-grey tbr_weight-italic mt-2 mb-1">
                                Foto yang diupload harus berextensi .jpg, jpeg, dan .png
                            </p>
                        </div>
                    </div>
                @endif

                {{-- Dynamic Form --}}
                @if (getInputVisibility($settings, 69))
                    <div class="form-group row">
                        <label class="col-md-5 col-form-label text-md-right pt-1">
                            {{ getInputLabel($settings, 69) }}
                            <span class="tbr_form_required">{{ formInfoText($settings, 69) }}</span>
                        </label>
                        <div class="col-md-7">
                            <div class="input-group">
                                <div class="custom-file tbr_custom_file">
                                    <input
                                        type="file"
                                        name="attach_birth_certificate"
                                        id="birth_certificate"
                                        class="custom-file-input"
                                        accept="image/jpeg, image/png"
                                    >
                                    <label class="custom-file-label" for="birth_certificate">Choose file</label>
                                </div>
                            </div>
                            <span class="invalid-feedback d-none" role="alert" data-name="attach_birth_certificate"></span>
                            <p class="tbr_text-grey tbr_weight-italic mt-2 mb-1">
                                Foto yang diupload harus berextensi .jpg, jpeg, dan .png
                            </p>
                        </div>
                    </div>
                @endif

                <div class="tbr_wizard_action d-flex justify-content-between pt-3">
                    <a href="{{ route('register.data.guardian') }}" anim="ripple" class="btn tbr_btn tbr_btn-light-warning tbr_btn-lg tbr_icon-left d-inline-flex">
                        <svg class="mr-0 mr-md-2" xmlns="http://www.w3.org/2000/svg" width="8" height="14.018" viewBox="0 0 8 14.018">
                            <path id="Path_350" data-name="attach_Path 350" d="M1.707.293A1,1,0,1,0,.293,1.707l6,6a1,1,0,0,0,1.383.03l6-5.5A1,1,0,1,0,12.325.763L7.03,5.616Z" transform="translate(8) rotate(90)" fill="#ffa800"/>
                        </svg>
                        <span class="d-none d-md-block">Sebelumnya</span>
                    </a>
                    <button type="submit" anim="ripple" class="btn tbr_btn tbr_btn-warning tbr_btn-lg tbr_icon-right d-inline-flex">
                        <div class="tbr_btn_text">
                            Selanjutnya
                            <svg xmlns="http://www.w3.org/2000/svg" width="8" height="14" viewBox="0 0 8 14">
                                <path id="Path_350" data-name="attach_Path 350" d="M6.707,15.707a1,1,0,0,1-1.414-1.414l6-6a1,1,0,0,1,1.383-.03l6,5.5a1,1,0,1,1-1.351,1.474L12.03,10.384Z" transform="translate(16 -5) rotate(90)" fill="#fff"/>
                            </svg>
                        </div>
                    </button>
                </div>
            </div>
        </div>
    </form>
@endsection
@section('subwizard-nav')
    <script src="{{ asset('assets/js/register/submit-data-with-file.js') }}"></script>
    <script src="{{ asset('assets/js/register/max-file-size.js') }}"></script>
    <script>
        $(".tbr_personal, .tbr_identity, .tbr_family, .tbr_guardian, .tbr_attachment").addClass('tbr_active');
    </script>
@endsection
