<div class="card tbr_card">
    <div class="card-body">
        {{-- Form di bawah ini (level) enable ketika pendaftar didaftarkan oleh admin
		Gak paham langsung hubungi mas Ganzar --}}
        <div class="form-group mb-4">
            <select
                class="form-control"
                name="level_id"
                id="level_id"
                autocomplete="off"
                data-plugin-selectTwo
                {{ !$registrant->registered_by_admin ? 'disabled' : '' }}
            >
                <option
                    value=""
                    selected
                >Select</option>
                @foreach ($levels as $level)
                    <option value="{{ $level->id }}" {{ $registrant->level_id == $level->id ? 'selected' : '' }}>{{ $level->name }}</option>
                @endforeach
            </select>
        </div>

        <p class="tbr_weight-semi-bold mb-0">Tahun Ajaran {{ $registrant->academicYear->year }}</p>
        <p class="tbr_text-grey">Jalur {{ ucfirst($registrant->registration_path) }}</p>
        <input type="hidden" name="registration_path" value="{{ $registrant->registration_path }}">
        <input type="hidden" name="academic_year_id" value="{{ $registrant->academicYear->id }}">

        {{-- Class : "tbr_progress-success", "tbr_progress-failed", "tbr_progress-waiting" --}}
        <div
            class="tbr_progress_widget mb-0"
            id="data-validation-checkbox"
        >
            {{-- Validasi data --}}
            @if ($registrant->data_validation == 'valid')
                <a
                    href="#modalDataValidation"
                    class="modal-with-zoom-anim ws-normal tbr_progress_item tbr_progress-success"
                >
                    <div class="tbr_progress_icon"></div>
                    <div class="tbr_progress_content">
                        <span class="tbr_progress_title">Validasi Data</span>
                        <span class="tbr_progress_note">Data Valid</span>
                    </div>
                </a>
            @elseif ($registrant->data_validation == 'invalid')
                <a
                    href="#modalDataValidation"
                    class="modal-with-zoom-anim ws-normal tbr_progress_item tbr_progress-failed"
                >
                    <div class="tbr_progress_icon"></div>
                    <div class="tbr_progress_content">
                        <span class="tbr_progress_title">Validasi Data</span>
                        <span class="tbr_progress_note">Data tidak valid</span>
                    </div>
                </a>
            @elseif ($registrant->data_validation == 'fixed')
                <a
                    href="#modalDataValidation"
                    class="modal-with-zoom-anim ws-normal tbr_progress_item tbr_progress-waiting"
                >
                    <div class="tbr_progress_icon"></div>
                    <div class="tbr_progress_content">
                        <span class="tbr_progress_title">Validasi Data</span>
                        <span class="tbr_progress_note">Sudah diperbaiki</span>
                    </div>
                </a>
            @else
                <a
                    href="#modalDataValidation"
                    class="modal-with-zoom-anim ws-normal tbr_progress_item"
                    disabled
                >
                    <div class="tbr_progress_icon"></div>
                    <div class="tbr_progress_content">
                        <span class="tbr_progress_title">Validasi Data</span>
                    </div>
                </a>
            @endif

            {{-- Tes indent --}}
            @if ($registrant->registration_path == 'indent')
                @if ($registrant->indent_test == 'success')
                    <a
                        href="#modalTestIndent"
                        class="modal-with-zoom-anim ws-normal tbr_progress_item tbr_progress-success"
                    >
                        <div class="tbr_progress_icon"></div>
                        <div class="tbr_progress_content">
                            <span class="tbr_progress_title">Tes Indent</span>
                            <span class="tbr_progress_note">Lolos tes</span>
                        </div>
                    </a>
                @elseif ($registrant->indent_test == 'failed')
                    <a
                        href="#modalTestIndent"
                        class="modal-with-zoom-anim ws-normal tbr_progress_item tbr_progress-failed"
                    >
                        <div class="tbr_progress_icon"></div>
                        <div class="tbr_progress_content">
                            <span class="tbr_progress_title">Tes Indent</span>
                            <span class="tbr_progress_note">Tidak lolos tes</span>
                        </div>
                    </a>
                @else
                    @if ($registrant->data_validation == 'valid')
                        <a
                            href="#modalTestIndent"
                            class="modal-with-zoom-anim ws-normal tbr_progress_item"
                        >
                            <div class="tbr_progress_icon"></div>
                            <div class="tbr_progress_content">
                                <span class="tbr_progress_title">Tes Indent</span>
                            </div>
                        </a>
                    @else
                        <span class="tbr_progress_item">
                            <div class="tbr_progress_icon"></div>
                            <div class="tbr_progress_content">
                                <span class="tbr_progress_title">Tes Indent</span>
                            </div>
                        </span>
                    @endif
                @endif
            @endif

            {{-- Tes reguler --}}
            @if ($registrant->registration_path == 'indent' && $registrant->indent_test == 'failed' || $registrant->registration_path == 'reguler')
                @if ($registrant->regular_test == 'success')
                    <a
                        href="#modalTestRegular"
                        class="modal-with-zoom-anim ws-normal tbr_progress_item tbr_progress-success"
                    >
                        <div class="tbr_progress_icon"></div>
                        <div class="tbr_progress_content">
                            <span class="tbr_progress_title">Tes Regular</span>
                            <span class="tbr_progress_note">Lolos tes</span>
                        </div>
                    </a>
                @elseif ($registrant->regular_test == 'failed')
                    <a
                        href="#modalTestRegular"
                        class="modal-with-zoom-anim ws-normal tbr_progress_item tbr_progress-failed"
                    >
                        <div class="tbr_progress_icon"></div>
                        <div class="tbr_progress_content">
                            <span class="tbr_progress_title">Tes Regular</span>
                            <span class="tbr_progress_note">Tidak lolos tes</span>
                        </div>
                    </a>
                @else
                    @if ($registrant->registration_path == 'reguler' && $registrant->data_validation == 'valid' || $registrant->registration_path == 'indent' && $registrant->data_validation == 'valid')
                        <a
                            href="#modalTestRegular"
                            class="modal-with-zoom-anim ws-normal tbr_progress_item"
                        >
                            <div class="tbr_progress_icon"></div>
                            <div class="tbr_progress_content">
                                <span class="tbr_progress_title">Tes Regular</span>
                            </div>
                        </a>
                    @else
                        @if ($registrant->indent_test == 'success')
                            <a
                                href="#modalTestRegular"
                                class="modal-with-zoom-anim ws-normal tbr_progress_item"
                            >
                                <div class="tbr_progress_icon"></div>
                                <div class="tbr_progress_content">
                                    <span class="tbr_progress_title">Tes Regular</span>
                                </div>
                            </a>
                        @else
                            <span class="tbr_progress_item">
                                <div class="tbr_progress_icon"></div>
                                <div class="tbr_progress_content">
                                    <span class="tbr_progress_title">Tes Regular</span>
                                </div>
                            </span>
                        @endif
                    @endif
                @endif
            @endif

            <div class="tbr_progress_item tbr_progress-success">
                <div class="custom-control custom-checkbox">
                    <input
                        type="checkbox"
                        class="custom-control-input tbr_progress_set_status"
                        id="progressSetStatus"
						{{ collapseRegistrantStatus($registrant) ? '' : 'disabled' }}
                        {{ collapseRegistrantStatus($registrant) ? 'checked' : '' }}
                    >
                    <label
                        class="custom-control-label"
                        for="progressSetStatus"
                    >
                        <span class="tbr_weight-semi-bold">Pengumuman Hasil</span>
                        <span class="tbr_weight-semi-bold tbr_text-grey"><em>Tentukan hasilnya :</em></span>
                    </label>
                </div>
            </div>
        </div>

        <div
            class="tbr_registrant_status mb-4 pl-5"
            style="{{ !collapseRegistrantStatus($registrant) ? 'display: none' : '' }}"
        >
            <div class="form-group pt-3">
                <div class="custom-control custom-radio tbr_cr_status mb-2">
                    <input
                        type="radio"
                        name="approval_status"
                        id="wait"
                        class="custom-control-input"
                        value="wait"
                        {{ $registrant->approval_status == 'wait' ? 'checked disabled' : '' }}
                    >
                    <label
                        class="custom-control-label tbr_weight-medium tbr_cr_label"
                        for="wait"
                    >Menunggu Pengumuman</label>
                </div>
                <div class="custom-control custom-radio tbr_cr_status mb-2">
                    <input
                        type="radio"
                        name="approval_status"
                        id="reserve"
                        class="custom-control-input"
                        value="reserve"
                        {{ $registrant->approval_status == 'reserve' ? 'checked disabled' : '' }}
                    >
                    <label
                        class="custom-control-label tbr_weight-medium tbr_cr_label"
                        for="reserve"
                    >Cadangan</label>
                </div>
                <div class="custom-control custom-radio tbr_cr_status mb-2">
                    <input
                        type="radio"
                        name="approval_status"
                        id="approve"
                        class="custom-control-input"
                        value="approve"
                        {{ $registrant->approval_status == 'approve' ? 'checked disabled' : '' }}
                    >
                    <label
                        class="custom-control-label tbr_weight-medium tbr_cr_label"
                        for="approve"
                    >Diterima</label>
                </div>
                <div class="custom-control custom-radio tbr_cr_status mb-0">
                    <input
                        type="radio"
                        name="approval_status"
                        id="reject"
                        class="custom-control-input"
                        value="reject"
                        {{ $registrant->approval_status == 'reject' ? 'checked disabled' : '' }}
                    >
                    <label
                        class="custom-control-label tbr_weight-medium tbr_cr_label"
                        for="reject"
                    >Tidak Diterima</label>
                </div>
            </div>
        </div>

        <hr class="tbr_divider_solid">

        <div class="d-flex align-items-center justify-content-between mt-4 pt-1">
            <div class="tbr_more_actions d-flex">
                <a
                    href="{{ route('registrant.showAcademicYear', $registrant->academicYear->id) }}"
                    anim="ripple"
                    class="btn tbr_btn tbr_btn-light-info p-2 mr-2"
                >
                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        id="Group_2494"
                        data-name="Group 2494"
                        width="24"
                        height="24"
                        viewBox="0 0 24 24"
                    >
                        <path
                            class="tbr_except"
                            id="Path_294"
                            data-name="Path 294"
                            d="M0,0H24V24H0Z"
                            fill="none"
                            fill-rule="evenodd"
                        />
                        <rect
                            class="tbr_white"
                            id="Rectangle_1086"
                            data-name="Rectangle 1086"
                            width="2"
                            height="14"
                            rx="1"
                            transform="translate(5 13) rotate(-90)"
                            fill="#6866e9"
                            opacity="0.3"
                        />
                        <path
                            id="Path_295"
                            data-name="Path 295"
                            d="M3.707,15.707a1,1,0,0,1-1.414-1.414l6-6a1,1,0,0,1,1.383-.03l6,5.5a1,1,0,1,1-1.351,1.474L9.03,10.384Z"
                            transform="translate(-3 21) rotate(-90)"
                            fill="#6866e9"
                        />
                    </svg>
                </a>
                <a
                    href="{{ route('registrant.print', $registrant->id) }}"
                    anim="ripple"
                    class="btn tbr_btn tbr_btn-light-danger p-2"
                    target="_blank"
                >
                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        id="Group_2762"
                        data-name="Group 2762"
                        width="24"
                        height="24"
                        viewBox="0 0 24 24"
                    >
                        <rect
                            id="Rectangle_1223"
                            data-name="Rectangle 1223"
                            width="24"
                            height="24"
                            fill="none"
                        />
                        <path
                            id="Path_403"
                            data-name="Path 403"
                            d="M16,17v4a1,1,0,0,1-1,1H9a1,1,0,0,1-1-1V17H5a2,2,0,0,1-2-2V8A2,2,0,0,1,5,6H19a2,2,0,0,1,2,2v7a2,2,0,0,1-2,2Zm1.5-6A1.5,1.5,0,1,0,16,9.5,1.5,1.5,0,0,0,17.5,11ZM10,14v6h4V14Z"
                            fill="#f8374b"
                            fill-rule="evenodd"
                        />
                        <rect
                            class="tbr_white"
                            id="Rectangle_1224"
                            data-name="Rectangle 1224"
                            width="8"
                            height="2"
                            rx="1"
                            transform="translate(8 2)"
                            fill="#f8374b"
                            opacity="0.3"
                        />
                    </svg>
                </a>
            </div>
            <button
                type="submit"
                anim="ripple"
                class="btn tbr_btn tbr_btn-primary"
                onclick="specificFormWithFile(event, '#main-form', $(this))"
            >
                <span class="tbr_btn_text">Simpan</span>
            </button>
        </div>
    </div>
</div>