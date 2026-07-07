@extends('layouts.app')
@section('title', 'Invalid Data')
@section('workspace', 'tbr_workspace_bg')
@section('page-title')
    <div class="tbr_page_title">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center">
                <h2 class="tbr_title">Beranda</h2>
                <ul class="tbr_breadcrumbs">
                    <li>
                        <a href="{{ route('dashboard') }}">
                            <div class="d-flex align-items-center">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="17.328" viewBox="0 0 18 17.328">
                                    <path id="Path_113" data-name="attach_Path 113" d="M3.957,8.415l7.521-4.6a1,1,0,0,1,1.043,0l7.521,4.6A2,2,0,0,1,21,10.122V19a2,2,0,0,1-2,2H5a2,2,0,0,1-2-2V10.122A2,2,0,0,1,3.957,8.415ZM10,13a1,1,0,0,0-1,1v3a1,1,0,0,0,1,1h4a1,1,0,0,0,1-1V14a1,1,0,0,0-1-1Z" transform="translate(-3 -3.672)" fill="#e4007e" fill-rule="evenodd"/>
                                </svg>
                                <span class="ml-2">Beranda</span>
                            </div>
                        </a>
                    </li>
                    <li>Invalid Data</li>
                </ul>
            </div>
        </div>
    </div>
@endsection
@section('content')
    <div class="container">
        <div class="tbr_workspace">
            @include('invalid.data.partials.wizard')

            <form
                action="{{ route('invalid.data.validateAttachmentData') }}"
                method="POST"
                class="main-form"
                autocomplete="off"
            >
                @csrf
                @method('PATCH')
                <div class="row no-gutters justify-content-center">
                    <div class="col-12">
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
                        <div class="tbr_inline_attachment">
                            {{-- Dynamic Form --}}
                            @if (getInputVisibility($settings, 63))
                                <div class="form-group row">
                                    <label class="col-md-5 col-form-label text-md-right pt-1">
                                        {{ getInputLabel($settings, 63) }}
                                        {{-- <span class="tbr_form_required">{{ formInfoText(63) }}</span> --}}
                                    </label>
                                    <div class="col-md-7">
                                        <div class="input-group">
                                            <div class="custom-file tbr_custom_file">
                                                <input
                                                    type="file"
                                                    name="attach_certificate"
                                                    id="attach_certificate"
                                                    class="custom-file-input"
                                                    accept="image/jpeg, image/png"
                                                >
                                                <label class="custom-file-label text-truncate" for="attach_certificate">
                                                    @if (auth()->user()->attach_certificate)
                                                        {{ last(explode('/', auth()->user()->attach_certificate)) }}
                                                    @else
                                                        Choose file
                                                    @endif
                                                </label>
                                            </div>
                                            <div class="tbr_attachment_preview d-flex justify-content-center align-items-center">
                                                @if ((auth()->user()->attach_certificate))
                                                    <a
                                                        href="{{ env('ADMIN_URL') . Storage::url(auth()->user()->attach_certificate) }}"
                                                        target="_self"
                                                        download
                                                        data-toggle="tooltip"
                                                        data-placement="top"
                                                        title="Lihat lampiran sebelumnya dengan cara mendownload."
                                                        data-html="true"
                                                        class="mr-2"
                                                    >
                                                        <img src="{{ asset('assets/svg/icons/preview_download.svg') }}" alt="Download">
                                                    </a>
                                                @else
                                                    <span
                                                        data-toggle="tooltip"
                                                        data-placement="top"
                                                        title="Lihat lampiran sebelumnya dengan cara mendownload."
                                                        data-html="true"
                                                        class="mr-2"
                                                    >
                                                        <img src="{{ asset('assets/svg/icons/preview_download.svg') }}" alt="Download">
                                                    </span>
                                                @endif
                                                @if ((auth()->user()->attach_certificate))
                                                    <a
                                                        href="{{ env('ADMIN_URL') . Storage::url(auth()->user()->attach_certificate) }}"
                                                        target="_blank"
                                                        data-toggle="tooltip"
                                                        data-placement="top"
                                                        title="Lihat lampiran sebelumnya pada tab baru."
                                                        data-html="true"
                                                    >
                                                        <img src="{{ asset('assets/svg/icons/preview_new_tab.svg') }}" alt="New Tab">
                                                    </a>
                                                @else
                                                    <span
                                                        data-toggle="tooltip"
                                                        data-placement="top"
                                                        title="Lihat lampiran sebelumnya pada tab baru."
                                                        data-html="true"
                                                    >
                                                        <img src="{{ asset('assets/svg/icons/preview_new_tab.svg') }}" alt="New Tab">
                                                    </span>
                                                @endif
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
                                        {{-- <span class="tbr_form_required">{{ formInfoText(64) }}</span> --}}
                                    </label>
                                    <div class="col-md-7">
                                        <div class="input-group">
                                            <div class="custom-file tbr_custom_file">
                                                <input
                                                    type="file"
                                                    name="attach_photo"
                                                    id="attach_photo"
                                                    class="custom-file-input"
                                                    accept="image/jpeg, image/png"
                                                >
                                                <label class="custom-file-label text-truncate" for="attach_photo">
                                                    @if (auth()->user()->attach_photo)
                                                        {{ last(explode('/', auth()->user()->attach_photo)) }}
                                                    @else
                                                        Choose file
                                                    @endif
                                                </label>
                                            </div>
                                            <div class="tbr_attachment_preview d-flex justify-content-center align-items-center">
                                                @if ((auth()->user()->attach_photo))
                                                    <a
                                                        href="{{ env('ADMIN_URL') . Storage::url(auth()->user()->attach_photo) }}"
                                                        target="_self"
                                                        download
                                                        data-toggle="tooltip"
                                                        data-placement="top"
                                                        title="Lihat lampiran sebelumnya dengan cara mendownload."
                                                        data-html="true"
                                                        class="mr-2"
                                                    >
                                                        <img src="{{ asset('assets/svg/icons/preview_download.svg') }}" alt="Download">
                                                    </a>
                                                @else
                                                    <span
                                                        data-toggle="tooltip"
                                                        data-placement="top"
                                                        title="Lihat lampiran sebelumnya dengan cara mendownload."
                                                        data-html="true"
                                                        class="mr-2"
                                                    >
                                                        <img src="{{ asset('assets/svg/icons/preview_download.svg') }}" alt="Download">
                                                    </span>
                                                @endif
                                                @if ((auth()->user()->attach_photo))
                                                    <a
                                                        href="{{ env('ADMIN_URL') . Storage::url(auth()->user()->attach_photo) }}"
                                                        target="_blank"
                                                        data-toggle="tooltip"
                                                        data-placement="top"
                                                        title="Lihat lampiran sebelumnya pada tab baru."
                                                        data-html="true"
                                                    >
                                                        <img src="{{ asset('assets/svg/icons/preview_new_tab.svg') }}" alt="New Tab">
                                                    </a>
                                                @else
                                                    <span
                                                        data-toggle="tooltip"
                                                        data-placement="top"
                                                        title="Lihat lampiran sebelumnya pada tab baru."
                                                        data-html="true"
                                                    >
                                                        <img src="{{ asset('assets/svg/icons/preview_new_tab.svg') }}" alt="New Tab">
                                                    </span>
                                                @endif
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
                                        {{-- <span class="tbr_form_required">{{ formInfoText(65) }}</span> --}}
                                    </label>
                                    <div class="col-md-7">
                                        <div class="input-group">
                                            <div class="custom-file tbr_custom_file">
                                                <input
                                                    type="file"
                                                    name="attach_family_card"
                                                    id="attach_family_card"
                                                    class="custom-file-input"
                                                    accept="image/jpeg, image/png"
                                                >
                                                <label class="custom-file-label text-truncate" for="attach_family_card">
                                                    @if (auth()->user()->attach_family_card)
                                                        {{ last(explode('/', auth()->user()->attach_family_card)) }}
                                                    @else
                                                        Choose file
                                                    @endif
                                                </label>
                                            </div>
                                            <div class="tbr_attachment_preview d-flex justify-content-center align-items-center">
                                                @if ((auth()->user()->attach_family_card))
                                                    <a
                                                        href="{{ env('ADMIN_URL') . Storage::url(auth()->user()->attach_family_card) }}"
                                                        target="_self"
                                                        download
                                                        data-toggle="tooltip"
                                                        data-placement="top"
                                                        title="Lihat lampiran sebelumnya dengan cara mendownload."
                                                        data-html="true"
                                                        class="mr-2"
                                                    >
                                                        <img src="{{ asset('assets/svg/icons/preview_download.svg') }}" alt="Download">
                                                    </a>
                                                @else
                                                    <span
                                                        data-toggle="tooltip"
                                                        data-placement="top"
                                                        title="Lihat lampiran sebelumnya dengan cara mendownload."
                                                        data-html="true"
                                                        class="mr-2"
                                                    >
                                                        <img src="{{ asset('assets/svg/icons/preview_download.svg') }}" alt="Download">
                                                    </span>
                                                @endif
                                                @if ((auth()->user()->attach_family_card))
                                                    <a
                                                        href="{{ env('ADMIN_URL') . Storage::url(auth()->user()->attach_family_card) }}"
                                                        target="_blank"
                                                        data-toggle="tooltip"
                                                        data-placement="top"
                                                        title="Lihat lampiran sebelumnya pada tab baru."
                                                        data-html="true"
                                                    >
                                                        <img src="{{ asset('assets/svg/icons/preview_new_tab.svg') }}" alt="New Tab">
                                                    </a>
                                                @else
                                                    <span
                                                        data-toggle="tooltip"
                                                        data-placement="top"
                                                        title="Lihat lampiran sebelumnya pada tab baru."
                                                        data-html="true"
                                                    >
                                                        <img src="{{ asset('assets/svg/icons/preview_new_tab.svg') }}" alt="New Tab">
                                                    </span>
                                                @endif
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
                                        {{-- <span class="tbr_form_required">{{ formInfoText(66) }}</span> --}}
                                    </label>
                                    <div class="col-md-7">
                                        <div class="input-group">
                                            <div class="custom-file tbr_custom_file">
                                                <input
                                                    type="file"
                                                    name="attach_ksp"
                                                    id="attach_ksp"
                                                    class="custom-file-input"
                                                    accept="image/jpeg, image/png"
                                                >
                                                <label class="custom-file-label text-truncate" for="attach_ksp">
                                                    @if (auth()->user()->attach_ksp)
                                                        {{ last(explode('/', auth()->user()->attach_ksp)) }}
                                                    @else
                                                        Choose file
                                                    @endif
                                                </label>
                                            </div>
                                            <div class="tbr_attachment_preview d-flex justify-content-center align-items-center">
                                                @if ((auth()->user()->attach_ksp))
                                                    <a
                                                        href="{{ env('ADMIN_URL') . Storage::url(auth()->user()->attach_ksp) }}"
                                                        target="_self"
                                                        download
                                                        data-toggle="tooltip"
                                                        data-placement="top"
                                                        title="Lihat lampiran sebelumnya dengan cara mendownload."
                                                        data-html="true"
                                                        class="mr-2"
                                                    >
                                                        <img src="{{ asset('assets/svg/icons/preview_download.svg') }}" alt="Download">
                                                    </a>
                                                @else
                                                    <span
                                                        data-toggle="tooltip"
                                                        data-placement="top"
                                                        title="Lihat lampiran sebelumnya dengan cara mendownload."
                                                        data-html="true"
                                                        class="mr-2"
                                                    >
                                                        <img src="{{ asset('assets/svg/icons/preview_download.svg') }}" alt="Download">
                                                    </span>
                                                @endif
                                                @if ((auth()->user()->attach_ksp))
                                                    <a
                                                        href="{{ env('ADMIN_URL') . Storage::url(auth()->user()->attach_ksp) }}"
                                                        target="_blank"
                                                        data-toggle="tooltip"
                                                        data-placement="top"
                                                        title="Lihat lampiran sebelumnya pada tab baru."
                                                        data-html="true"
                                                    >
                                                        <img src="{{ asset('assets/svg/icons/preview_new_tab.svg') }}" alt="New Tab">
                                                    </a>
                                                @else
                                                    <span
                                                        data-toggle="tooltip"
                                                        data-placement="top"
                                                        title="Lihat lampiran sebelumnya pada tab baru."
                                                        data-html="true"
                                                    >
                                                        <img src="{{ asset('assets/svg/icons/preview_new_tab.svg') }}" alt="New Tab">
                                                    </span>
                                                @endif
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
                                        {{-- <span class="tbr_form_required">{{ formInfoText(67) }}</span> --}}
                                    </label>
                                    <div class="col-md-7">
                                        <div class="input-group">
                                            <div class="custom-file tbr_custom_file">
                                                <input
                                                    type="file"
                                                    name="attach_kip"
                                                    id="attach_kip"
                                                    class="custom-file-input"
                                                    accept="image/jpeg, image/png"
                                                >
                                                <label class="custom-file-label text-truncate" for="attach_kip">
                                                    @if (auth()->user()->attach_kip)
                                                        {{ last(explode('/', auth()->user()->attach_kip)) }}
                                                    @else
                                                        Choose file
                                                    @endif
                                                </label>
                                            </div>
                                            <div class="tbr_attachment_preview d-flex justify-content-center align-items-center">
                                                @if ((auth()->user()->attach_kip))
                                                    <a
                                                        href="{{ env('ADMIN_URL') . Storage::url(auth()->user()->attach_kip) }}"
                                                        target="_self"
                                                        download
                                                        data-toggle="tooltip"
                                                        data-placement="top"
                                                        title="Lihat lampiran sebelumnya dengan cara mendownload."
                                                        data-html="true"
                                                        class="mr-2"
                                                    >
                                                        <img src="{{ asset('assets/svg/icons/preview_download.svg') }}" alt="Download">
                                                    </a>
                                                @else
                                                    <span
                                                        data-toggle="tooltip"
                                                        data-placement="top"
                                                        title="Lihat lampiran sebelumnya dengan cara mendownload."
                                                        data-html="true"
                                                        class="mr-2"
                                                    >
                                                        <img src="{{ asset('assets/svg/icons/preview_download.svg') }}" alt="Download">
                                                    </span>
                                                @endif
                                                @if ((auth()->user()->attach_kip))
                                                    <a
                                                        href="{{ env('ADMIN_URL') . Storage::url(auth()->user()->attach_kip) }}"
                                                        target="_blank"
                                                        data-toggle="tooltip"
                                                        data-placement="top"
                                                        title="Lihat lampiran sebelumnya pada tab baru."
                                                        data-html="true"
                                                    >
                                                        <img src="{{ asset('assets/svg/icons/preview_new_tab.svg') }}" alt="New Tab">
                                                    </a>
                                                @else
                                                    <span
                                                        data-toggle="tooltip"
                                                        data-placement="top"
                                                        title="Lihat lampiran sebelumnya pada tab baru."
                                                        data-html="true"
                                                    >
                                                        <img src="{{ asset('assets/svg/icons/preview_new_tab.svg') }}" alt="New Tab">
                                                    </span>
                                                @endif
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
                                        {{-- <span class="tbr_form_required">{{ formInfoText(68) }}</span> --}}
                                    </label>
                                    <div class="col-md-7">
                                        <div class="input-group">
                                            <div class="custom-file tbr_custom_file">
                                                <input
                                                    type="file"
                                                    name="attach_report_card"
                                                    id="attach_report_card"
                                                    class="custom-file-input"
                                                    accept="image/jpeg, image/png"
                                                >
                                                <label class="custom-file-label text-truncate" for="attach_report_card">
                                                    @if (auth()->user()->attach_report_card)
                                                        {{ last(explode('/', auth()->user()->attach_report_card)) }}
                                                    @else
                                                        Choose file
                                                    @endif
                                                </label>
                                            </div>
                                            <div class="tbr_attachment_preview d-flex justify-content-center align-items-center">
                                                @if ((auth()->user()->attach_report_card))
                                                    <a
                                                        href="{{ env('ADMIN_URL') . Storage::url(auth()->user()->attach_report_card) }}"
                                                        target="_self"
                                                        download
                                                        data-toggle="tooltip"
                                                        data-placement="top"
                                                        title="Lihat lampiran sebelumnya dengan cara mendownload."
                                                        data-html="true"
                                                        class="mr-2"
                                                    >
                                                        <img src="{{ asset('assets/svg/icons/preview_download.svg') }}" alt="Download">
                                                    </a>
                                                @else
                                                    <span
                                                        data-toggle="tooltip"
                                                        data-placement="top"
                                                        title="Lihat lampiran sebelumnya dengan cara mendownload."
                                                        data-html="true"
                                                        class="mr-2"
                                                    >
                                                        <img src="{{ asset('assets/svg/icons/preview_download.svg') }}" alt="Download">
                                                    </span>
                                                @endif
                                                @if ((auth()->user()->attach_report_card))
                                                    <a
                                                        href="{{ env('ADMIN_URL') . Storage::url(auth()->user()->attach_report_card) }}"
                                                        target="_blank"
                                                        data-toggle="tooltip"
                                                        data-placement="top"
                                                        title="Lihat lampiran sebelumnya pada tab baru."
                                                        data-html="true"
                                                    >
                                                        <img src="{{ asset('assets/svg/icons/preview_new_tab.svg') }}" alt="New Tab">
                                                    </a>
                                                @else
                                                    <span
                                                        data-toggle="tooltip"
                                                        data-placement="top"
                                                        title="Lihat lampiran sebelumnya pada tab baru."
                                                        data-html="true"
                                                    >
                                                        <img src="{{ asset('assets/svg/icons/preview_new_tab.svg') }}" alt="New Tab">
                                                    </span>
                                                @endif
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
                                        {{-- <span class="tbr_form_required">{{ formInfoText(69) }}</span> --}}
                                    </label>
                                    <div class="col-md-7">
                                        <div class="input-group">
                                            <div class="custom-file tbr_custom_file">
                                                <input
                                                    type="file"
                                                    name="attach_birth_certificate"
                                                    id="attach_birth_certificate"
                                                    class="custom-file-input"
                                                    accept="image/jpeg, image/png"
                                                >
                                                <label class="custom-file-label text-truncate" for="attach_birth_certificate">
                                                    @if (auth()->user()->attach_birth_certificate)
                                                        {{ last(explode('/', auth()->user()->attach_birth_certificate)) }}
                                                    @else
                                                        Choose file
                                                    @endif
                                                </label>
                                            </div>
                                            <div class="tbr_attachment_preview d-flex justify-content-center align-items-center">
                                                @if ((auth()->user()->attach_birth_certificate))
                                                    <a
                                                        href="{{ env('ADMIN_URL') . Storage::url(auth()->user()->attach_birth_certificate) }}"
                                                        target="_self"
                                                        download
                                                        data-toggle="tooltip"
                                                        data-placement="top"
                                                        title="Lihat lampiran sebelumnya dengan cara mendownload."
                                                        data-html="true"
                                                        class="mr-2"
                                                    >
                                                        <img src="{{ asset('assets/svg/icons/preview_download.svg') }}" alt="Download">
                                                    </a>
                                                @else
                                                    <span
                                                        data-toggle="tooltip"
                                                        data-placement="top"
                                                        title="Lihat lampiran sebelumnya dengan cara mendownload."
                                                        data-html="true"
                                                        class="mr-2"
                                                    >
                                                        <img src="{{ asset('assets/svg/icons/preview_download.svg') }}" alt="Download">
                                                    </span>
                                                @endif
                                                @if ((auth()->user()->attach_birth_certificate))
                                                    <a
                                                        href="{{ env('ADMIN_URL') . Storage::url(auth()->user()->attach_birth_certificate) }}"
                                                        target="_blank"
                                                        data-toggle="tooltip"
                                                        data-placement="top"
                                                        title="Lihat lampiran sebelumnya pada tab baru."
                                                        data-html="true"
                                                    >
                                                        <img src="{{ asset('assets/svg/icons/preview_new_tab.svg') }}" alt="New Tab">
                                                    </a>
                                                @else
                                                    <span
                                                        data-toggle="tooltip"
                                                        data-placement="top"
                                                        title="Lihat lampiran sebelumnya pada tab baru."
                                                        data-html="true"
                                                    >
                                                        <img src="{{ asset('assets/svg/icons/preview_new_tab.svg') }}" alt="New Tab">
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                        <span class="invalid-feedback d-none" role="alert" data-name="attach_birth_certificate"></span>
                                        <p class="tbr_text-grey tbr_weight-italic mt-2 mb-1">
                                            Foto yang diupload harus berextensi .jpg, jpeg, dan .png
                                        </p>
                                    </div>
                                </div>
                            @endif
                        </div>

                        <div class="tbr_wizard_action d-flex justify-content-between pt-3">
                            <a href="{{ route('invalid.data.guardian') }}" anim="ripple" class="btn tbr_btn tbr_btn-light-warning tbr_btn-lg tbr_icon-left d-inline-flex">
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
        </div>
    </div>
@endsection
@section('blockfoot')
    <script src="{{ asset('assets/js/register/submit-data-with-file.js') }}"></script>
    <script src="{{ asset('assets/js/register/max-file-size.js') }}"></script>
    <script>
        $(".tbr_personal, .tbr_identity, .tbr_family, .tbr_guardian, .tbr_attachment").addClass('tbr_active');
    </script>
@endsection
