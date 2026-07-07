{{-- Form editable ketika pendaftar didaftarkan oleh admin.
Gak paham langsung menghubungi mas Ganzar.
Tambahakan class "tbr_disabled" jika pendaftar mendaftarkan diri lewat halaman depan (PSB).
Lihat contoh form pertama "attach_certificate" --}}

{{-- Dynamic Form --}}
@if (getInputStatus($setting_forms, 63))
    <div class="form-group">
        <label
            class="control-label text-lg-right d-flex mb-2"
            for="attach_certificate"
        >
            {{ getInputLabel($setting_forms, 63) }}
            <span class="help-block ml-2">{{ formInfoText($setting_forms, 63) }}</span>
        </label>
        <div class="input-group">
            {{-- Contoh input file dan review action yang ter disable --}}
            <div class="custom-file tbr_custom_file">
                <input
                    type="file"
                    accept="image/jpeg, image/png"
                    name="attach_certificate"
                    id="attach_certificate"
                    class="custom-file-input"
                    {{ !$registrant->registered_by_admin ? 'disabled' : '' }}
                >
                <label
                    class="custom-file-label text-truncate"
                    for="attach_certificate"
                >
                    @if ($registrant->attach_certificate)
                        {{ last(explode('/', $registrant->attach_certificate)) }}
                    @else
                        Choose file
                    @endif
                </label>
                <span
                    class="invalid-feedback d-none m-0"
                    role="alert"
                    data-name="attach_certificate"
                ></span>
            </div>
            <div class="tbr_attachment_preview d-flex justify-content-center align-items-center {{ !$registrant->registered_by_admin ? 'disabled' : '' }}">
                @if ($registrant->attach_certificate)
                    <a
                        href="{{ Storage::url($registrant->attach_certificate) }}"
                        target="_self"
                        download
                        data-toggle="tooltip"
                        data-placement="top"
                        title="Lihat lampiran sebelumnya dengan cara mendownload."
                        data-html="true"
                        class="mr-2"
                    >
                        <img
                            src="{{ asset('assets/svg/icons/preview_download.svg') }}"
                            alt="Download"
                        >
                    </a>
                @else
                    <span
                        data-toggle="tooltip"
                        data-placement="top"
                        title="Lihat lampiran sebelumnya dengan cara mendownload."
                        data-html="true"
                        class="mr-2"
                    >
                        <img
                            src="{{ asset('assets/svg/icons/preview_download.svg') }}"
                            alt="Download"
                        >
                    </span>
                @endif
                @if ($registrant->attach_certificate)
                    <a
                        href="{{ Storage::url($registrant->attach_certificate) }}"
                        target="_blank"
                        data-toggle="tooltip"
                        data-placement="top"
                        title="Lihat lampiran sebelumnya pada tab baru."
                        data-html="true"
                    >
                        <img
                            src="{{ asset('assets/svg/icons/preview_new_tab.svg') }}"
                            alt="New Tab"
                        >
                    </a>
                @else
                    <span
                        data-toggle="tooltip"
                        data-placement="top"
                        title="Lihat lampiran sebelumnya pada tab baru."
                        data-html="true"
                    >
                        <img
                            src="{{ asset('assets/svg/icons/preview_new_tab.svg') }}"
                            alt="New Tab"
                        >
                    </span>
                @endif
            </div>
        </div>
        <p class="tbr_text-grey tbr_weight-italic mt-2 mb-1">
            Foto yang diupload harus berextensi .jpg, jpeg, dan .png.
        </p>
    </div>

@endif

{{-- Dynamic Form --}}
@if (getInputStatus($setting_forms, 64))
    <div class="form-group">
        <label
            class="control-label text-lg-right d-flex mb-2"
            for="attach_photo"
        >
            {{ getInputLabel($setting_forms, 64) }}
            <span class="help-block ml-2">{{ formInfoText($setting_forms, 64) }}</span>
        </label>
        <div class="input-group">
            <div class="custom-file tbr_custom_file">
                <input
                    type="file"
                    accept="image/jpeg, image/png"
                    name="attach_photo"
                    id="attach_photo"
                    class="custom-file-input"
                    {{ !$registrant->registered_by_admin ? 'disabled' : '' }}
                >
                <label
                    class="custom-file-label text-truncate"
                    for="attach_photo"
                >
                    @if ($registrant->attach_photo)
                        {{ last(explode('/', $registrant->attach_photo)) }}
                    @else
                        Choose file
                    @endif
                </label>
                <span
                    class="invalid-feedback d-none m-0"
                    role="alert"
                    data-name="attach_photo"
                ></span>
            </div>
            <div class="tbr_attachment_preview d-flex justify-content-center align-items-center {{ !$registrant->registered_by_admin ? 'disabled' : '' }}">
                @if ($registrant->attach_photo)
                    <a
                        href="{{ Storage::url($registrant->attach_photo) }}"
                        target="_self"
                        download
                        data-toggle="tooltip"
                        data-placement="top"
                        title="Lihat lampiran sebelumnya dengan cara mendownload."
                        data-html="true"
                        class="mr-2"
                    >
                        <img
                            src="{{ asset('assets/svg/icons/preview_download.svg') }}"
                            alt="Download"
                        >
                    </a>
                @else
                    <span
                        data-toggle="tooltip"
                        data-placement="top"
                        title="Lihat lampiran sebelumnya dengan cara mendownload."
                        data-html="true"
                        class="mr-2"
                    >
                        <img
                            src="{{ asset('assets/svg/icons/preview_download.svg') }}"
                            alt="Download"
                        >
                    </span>
                @endif
                @if ($registrant->attach_photo)
                    <a
                        href="{{ Storage::url($registrant->attach_photo) }}"
                        target="_blank"
                        data-toggle="tooltip"
                        data-placement="top"
                        title="Lihat lampiran sebelumnya pada tab baru."
                        data-html="true"
                    >
                        <img
                            src="{{ asset('assets/svg/icons/preview_new_tab.svg') }}"
                            alt="New Tab"
                        >
                    </a>
                @else
                    <span
                        data-toggle="tooltip"
                        data-placement="top"
                        title="Lihat lampiran sebelumnya pada tab baru."
                        data-html="true"
                    >
                        <img
                            src="{{ asset('assets/svg/icons/preview_new_tab.svg') }}"
                            alt="New Tab"
                        >
                    </span>
                @endif
            </div>
        </div>
        <p class="tbr_text-grey tbr_weight-italic mt-2 mb-1">
            Foto yang diupload harus berextensi .jpg, jpeg, dan .png.
            Foto yang diupload harus dengan ukuran 3 x 4 cm
        </p>
    </div>

@endif

{{-- Dynamic Form --}}
@if (getInputStatus($setting_forms, 65))
    <div class="form-group">
        <label
            class="control-label text-lg-right d-flex mb-2"
            for="attach_family_card"
        >
            {{ getInputLabel($setting_forms, 65) }}
            <span class="help-block ml-2">{{ formInfoText($setting_forms, 65) }}</span>
        </label>
        <div class="input-group">
            <div class="custom-file tbr_custom_file">
                <input
                    type="file"
                    accept="image/jpeg, image/png"
                    name="attach_family_card"
                    id="attach_family_card"
                    class="custom-file-input"
                    {{ !$registrant->registered_by_admin ? 'disabled' : '' }}
                >
                <label
                    class="custom-file-label text-truncate"
                    for="attach_family_card"
                >
                    @if ($registrant->attach_family_card)
                        {{ last(explode('/', $registrant->attach_family_card)) }}
                    @else
                        Choose file
                    @endif
                </label>
                <span
                    class="invalid-feedback d-none m-0"
                    role="alert"
                    data-name="attach_family_card"
                ></span>
            </div>
            <div class="tbr_attachment_preview d-flex justify-content-center align-items-center {{ !$registrant->registered_by_admin ? 'disabled' : '' }}">
                @if ($registrant->attach_family_card)
                    <a
                        href="{{ Storage::url($registrant->attach_family_card) }}"
                        target="_self"
                        download
                        data-toggle="tooltip"
                        data-placement="top"
                        title="Lihat lampiran sebelumnya dengan cara mendownload."
                        data-html="true"
                        class="mr-2"
                    >
                        <img
                            src="{{ asset('assets/svg/icons/preview_download.svg') }}"
                            alt="Download"
                        >
                    </a>
                @else
                    <span
                        data-toggle="tooltip"
                        data-placement="top"
                        title="Lihat lampiran sebelumnya dengan cara mendownload."
                        data-html="true"
                        class="mr-2"
                    >
                        <img
                            src="{{ asset('assets/svg/icons/preview_download.svg') }}"
                            alt="Download"
                        >
                    </span>
                @endif
                @if ($registrant->attach_family_card)
                    <a
                        href="{{ Storage::url($registrant->attach_family_card) }}"
                        target="_blank"
                        data-toggle="tooltip"
                        data-placement="top"
                        title="Lihat lampiran sebelumnya pada tab baru."
                        data-html="true"
                    >
                        <img
                            src="{{ asset('assets/svg/icons/preview_new_tab.svg') }}"
                            alt="New Tab"
                        >
                    </a>
                @else
                    <span
                        data-toggle="tooltip"
                        data-placement="top"
                        title="Lihat lampiran sebelumnya pada tab baru."
                        data-html="true"
                    >
                        <img
                            src="{{ asset('assets/svg/icons/preview_new_tab.svg') }}"
                            alt="New Tab"
                        >
                    </span>
                @endif
            </div>
        </div>
        <p class="tbr_text-grey tbr_weight-italic mt-2 mb-1">
            Foto yang diupload harus berextensi .jpg, jpeg, dan .png.
        </p>
    </div>

@endif

{{-- Dynamic Form --}}
@if (getInputStatus($setting_forms, 66))
    <div class="form-group">
        <label
            class="control-label text-lg-right d-flex mb-2"
            for="attach_ksp"
        >
            {{ getInputLabel($setting_forms, 66) }}
            <span class="help-block ml-2">{{ formInfoText($setting_forms, 66) }}</span>
        </label>
        <div class="input-group">
            <div class="custom-file tbr_custom_file">
                <input
                    type="file"
                    accept="image/jpeg, image/png"
                    name="attach_ksp"
                    id="attach_ksp"
                    class="custom-file-input"
                    {{ !$registrant->registered_by_admin ? 'disabled' : '' }}
                >
                <label
                    class="custom-file-label text-truncate"
                    for="attach_ksp"
                >
                    @if ($registrant->attach_ksp)
                        {{ last(explode('/', $registrant->attach_ksp)) }}
                    @else
                        Choose file
                    @endif
                </label>
                <span
                    class="invalid-feedback d-none m-0"
                    role="alert"
                    data-name="attach_ksp"
                ></span>
            </div>
            <div class="tbr_attachment_preview d-flex justify-content-center align-items-center {{ !$registrant->registered_by_admin ? 'disabled' : '' }}">
                @if ($registrant->attach_ksp)
                    <a
                        href="{{ Storage::url($registrant->attach_ksp) }}"
                        target="_self"
                        download
                        data-toggle="tooltip"
                        data-placement="top"
                        title="Lihat lampiran sebelumnya dengan cara mendownload."
                        data-html="true"
                        class="mr-2"
                    >
                        <img
                            src="{{ asset('assets/svg/icons/preview_download.svg') }}"
                            alt="Download"
                        >
                    </a>
                @else
                    <span
                        data-toggle="tooltip"
                        data-placement="top"
                        title="Lihat lampiran sebelumnya dengan cara mendownload."
                        data-html="true"
                        class="mr-2"
                    >
                        <img
                            src="{{ asset('assets/svg/icons/preview_download.svg') }}"
                            alt="Download"
                        >
                    </span>
                @endif
                @if ($registrant->attach_ksp)
                    <a
                        href="{{ Storage::url($registrant->attach_ksp) }}"
                        target="_blank"
                        data-toggle="tooltip"
                        data-placement="top"
                        title="Lihat lampiran sebelumnya pada tab baru."
                        data-html="true"
                    >
                        <img
                            src="{{ asset('assets/svg/icons/preview_new_tab.svg') }}"
                            alt="New Tab"
                        >
                    </a>
                @else
                    <span
                        data-toggle="tooltip"
                        data-placement="top"
                        title="Lihat lampiran sebelumnya pada tab baru."
                        data-html="true"
                    >
                        <img
                            src="{{ asset('assets/svg/icons/preview_new_tab.svg') }}"
                            alt="New Tab"
                        >
                    </span>
                @endif
            </div>
        </div>
        <p class="tbr_text-grey tbr_weight-italic mt-2 mb-1">
            Foto yang diupload harus berextensi .jpg, jpeg, dan .png.
        </p>
    </div>

@endif

{{-- Dynamic Form --}}
@if (getInputStatus($setting_forms, 67))
    <div class="form-group">
        <label
            class="control-label text-lg-right d-flex mb-2"
            for="attach_kip"
        >
            {{ getInputLabel($setting_forms, 67) }}
            <span class="help-block ml-2">{{ formInfoText($setting_forms, 67) }}</span>
        </label>
        <div class="input-group">
            <div class="custom-file tbr_custom_file">
                <input
                    type="file"
                    accept="image/jpeg, image/png"
                    name="attach_kip"
                    id="attach_kip"
                    class="custom-file-input"
                    {{ !$registrant->registered_by_admin ? 'disabled' : '' }}
                >
                <label
                    class="custom-file-label text-truncate"
                    for="attach_kip"
                >
                    @if ($registrant->attach_kip)
                        {{ last(explode('/', $registrant->attach_kip)) }}
                    @else
                        Choose file
                    @endif
                </label>
                <span
                    class="invalid-feedback d-none m-0"
                    role="alert"
                    data-name="attach_kip"
                ></span>
            </div>
            <div class="tbr_attachment_preview d-flex justify-content-center align-items-center {{ !$registrant->registered_by_admin ? 'disabled' : '' }}">
                @if ($registrant->attach_kip)
                    <a
                        href="{{ Storage::url($registrant->attach_kip) }}"
                        target="_self"
                        download
                        data-toggle="tooltip"
                        data-placement="top"
                        title="Lihat lampiran sebelumnya dengan cara mendownload."
                        data-html="true"
                        class="mr-2"
                    >
                        <img
                            src="{{ asset('assets/svg/icons/preview_download.svg') }}"
                            alt="Download"
                        >
                    </a>
                @else
                    <span
                        data-toggle="tooltip"
                        data-placement="top"
                        title="Lihat lampiran sebelumnya dengan cara mendownload."
                        data-html="true"
                        class="mr-2"
                    >
                        <img
                            src="{{ asset('assets/svg/icons/preview_download.svg') }}"
                            alt="Download"
                        >
                    </span>
                @endif
                @if ($registrant->attach_kip)
                    <a
                        href="{{ Storage::url($registrant->attach_kip) }}"
                        target="_blank"
                        data-toggle="tooltip"
                        data-placement="top"
                        title="Lihat lampiran sebelumnya pada tab baru."
                        data-html="true"
                    >
                        <img
                            src="{{ asset('assets/svg/icons/preview_new_tab.svg') }}"
                            alt="New Tab"
                        >
                    </a>
                @else
                    <span
                        data-toggle="tooltip"
                        data-placement="top"
                        title="Lihat lampiran sebelumnya pada tab baru."
                        data-html="true"
                    >
                        <img
                            src="{{ asset('assets/svg/icons/preview_new_tab.svg') }}"
                            alt="New Tab"
                        >
                    </span>
                @endif
            </div>
        </div>
        <p class="tbr_text-grey tbr_weight-italic mt-2 mb-1">
            Foto yang diupload harus berextensi .jpg, jpeg, dan .png.
        </p>
    </div>

@endif

{{-- Dynamic Form --}}
@if (getInputStatus($setting_forms, 68))
    <div class="form-group">
        <label
            class="control-label text-lg-right d-flex mb-2"
            for="attach_report_card"
        >
            {{ getInputLabel($setting_forms, 68) }}
            <span class="help-block ml-2">{{ formInfoText($setting_forms, 68) }}</span>
        </label>
        <div class="input-group">
            <div class="custom-file tbr_custom_file">
                <input
                    type="file"
                    accept="image/jpeg, image/png"
                    name="attach_report_card"
                    id="attach_report_card"
                    class="custom-file-input"
                    {{ !$registrant->registered_by_admin ? 'disabled' : '' }}
                >
                <label
                    class="custom-file-label text-truncate"
                    for="attach_report_card"
                >
                    @if ($registrant->attach_report_card)
                        {{ last(explode('/', $registrant->attach_report_card)) }}
                    @else
                        Choose file
                    @endif
                </label>
                <span
                    class="invalid-feedback d-none m-0"
                    role="alert"
                    data-name="attach_report_card"
                ></span>
            </div>
            <div class="tbr_attachment_preview d-flex justify-content-center align-items-center {{ !$registrant->registered_by_admin ? 'disabled' : '' }}">
                @if ($registrant->attach_report_card)
                    <a
                        href="{{ Storage::url($registrant->attach_report_card) }}"
                        target="_self"
                        download
                        data-toggle="tooltip"
                        data-placement="top"
                        title="Lihat lampiran sebelumnya dengan cara mendownload."
                        data-html="true"
                        class="mr-2"
                    >
                        <img
                            src="{{ asset('assets/svg/icons/preview_download.svg') }}"
                            alt="Download"
                        >
                    </a>
                @else
                    <span
                        data-toggle="tooltip"
                        data-placement="top"
                        title="Lihat lampiran sebelumnya dengan cara mendownload."
                        data-html="true"
                        class="mr-2"
                    >
                        <img
                            src="{{ asset('assets/svg/icons/preview_download.svg') }}"
                            alt="Download"
                        >
                    </span>
                @endif
                @if ($registrant->attach_report_card)
                    <a
                        href="{{ Storage::url($registrant->attach_report_card) }}"
                        target="_blank"
                        data-toggle="tooltip"
                        data-placement="top"
                        title="Lihat lampiran sebelumnya pada tab baru."
                        data-html="true"
                    >
                        <img
                            src="{{ asset('assets/svg/icons/preview_new_tab.svg') }}"
                            alt="New Tab"
                        >
                    </a>
                @else
                    <span
                        data-toggle="tooltip"
                        data-placement="top"
                        title="Lihat lampiran sebelumnya pada tab baru."
                        data-html="true"
                    >
                        <img
                            src="{{ asset('assets/svg/icons/preview_new_tab.svg') }}"
                            alt="New Tab"
                        >
                    </span>
                @endif
            </div>
        </div>
        <p class="tbr_text-grey tbr_weight-italic mt-2 mb-1">
            Foto yang diupload harus berextensi .jpg, jpeg, dan .png.
        </p>
    </div>

@endif

{{-- Dynamic Form --}}
@if (getInputStatus($setting_forms, 69))
    <div class="form-group">
        <label
            class="control-label text-lg-right d-flex mb-2"
            for="attach_birth_certificate"
        >
            {{ getInputLabel($setting_forms, 69) }}
            <span class="help-block ml-2">{{ formInfoText($setting_forms, 69) }}</span>
        </label>
        <div class="input-group">
            <div class="custom-file tbr_custom_file">
                <input
                    type="file"
                    accept="image/jpeg, image/png"
                    name="attach_birth_certificate"
                    id="attach_birth_certificate"
                    class="custom-file-input"
                    {{ !$registrant->registered_by_admin ? 'disabled' : '' }}
                >
                <label
                    class="custom-file-label text-truncate"
                    for="attach_birth_certificate"
                >
                    @if ($registrant->attach_birth_certificate)
                        {{ last(explode('/', $registrant->attach_birth_certificate)) }}
                    @else
                        Choose file
                    @endif
                </label>
                <span
                    class="invalid-feedback d-none m-0"
                    role="alert"
                    data-name="attach_birth_certificate"
                ></span>
            </div>
            <div class="tbr_attachment_preview d-flex justify-content-center align-items-center {{ !$registrant->registered_by_admin ? 'disabled' : '' }}">
                @if ($registrant->attach_birth_certificate)
                    <a
                        href="{{ Storage::url($registrant->attach_birth_certificate) }}"
                        target="_self"
                        download
                        data-toggle="tooltip"
                        data-placement="top"
                        title="Lihat lampiran sebelumnya dengan cara mendownload."
                        data-html="true"
                        class="mr-2"
                    >
                        <img
                            src="{{ asset('assets/svg/icons/preview_download.svg') }}"
                            alt="Download"
                        >
                    </a>
                @else
                    <span
                        data-toggle="tooltip"
                        data-placement="top"
                        title="Lihat lampiran sebelumnya dengan cara mendownload."
                        data-html="true"
                        class="mr-2"
                    >
                        <img
                            src="{{ asset('assets/svg/icons/preview_download.svg') }}"
                            alt="Download"
                        >
                    </span>
                @endif
                @if ($registrant->attach_birth_certificate)
                    <a
                        href="{{ Storage::url($registrant->attach_birth_certificate) }}"
                        target="_blank"
                        data-toggle="tooltip"
                        data-placement="top"
                        title="Lihat lampiran sebelumnya pada tab baru."
                        data-html="true"
                    >
                        <img
                            src="{{ asset('assets/svg/icons/preview_new_tab.svg') }}"
                            alt="New Tab"
                        >
                    </a>
                @else
                    <span
                        data-toggle="tooltip"
                        data-placement="top"
                        title="Lihat lampiran sebelumnya pada tab baru."
                        data-html="true"
                    >
                        <img
                            src="{{ asset('assets/svg/icons/preview_new_tab.svg') }}"
                            alt="New Tab"
                        >
                    </span>
                @endif
            </div>
        </div>
        <p class="tbr_text-grey tbr_weight-italic mt-2 mb-1">
            Foto yang diupload harus berextensi .jpg, jpeg, dan .png.
        </p>
    </div>
@endif
