{{-- Dynamic Form --}}
@if (getInputStatus($setting_forms, 23))
    <div class="form-group mb-2">
        <label
            class="control-label text-lg-right d-flex m-0"
            for="weight"
        >
            {{ getInputLabel($setting_forms, 23) }}
            <span class="help-block ml-2">{{ formInfoText($setting_forms, 23) }}</span>
        </label>
        <div class="row">
            <div class="col-md-6 mb-2">
                <input
                    type="number"
                    min="1"
                    name="weight"
                    id="weight"
                    class="form-control @error('weight') is-invalid @enderror"
                    spellcheck="false"
                    placeholder="Kg"
                    value="{{ $student_grade->weight }}"
                    {{-- {{ !$student_grade->registered_by_admin ? 'disabled' : '' }} --}}
                >
                @error('weight')
                    <span
                        class="invalid-feedback"
                        role="alert"
                    >
                        {{ $message }}
                    </span>
                @enderror
            </div>
            <div class="col-md-6 mb-2">
                <input
                    type="number"
                    min="1"
                    name="height"
                    id="height"
                    class="form-control @error('height') is-invalid @enderror"
                    spellcheck="false"
                    placeholder="Cm"
                    value="{{ $student_grade->height }}"
                    {{-- {{ !$student_grade->registered_by_admin ? 'disabled' : '' }} --}}
                >
                @error('height')
                    <span
                        class="invalid-feedback"
                        role="alert"
                    >
                        {{ $message }}
                    </span>
                @enderror
            </div>
        </div>
    </div>
@endif

{{-- Dynamic Form --}}
@if (getInputStatus($setting_forms, 24))
    <div class="form-group">
        <label
            class="control-label text-lg-right d-flex m-0"
            for="blood_type"
        >
            {{ getInputLabel($setting_forms, 24) }}
            <span class="help-block ml-2">{{ formInfoText($setting_forms, 24) }}</span>
        </label>
        <div class="row">
            <div class="col-md-6">
                <select
                    name="blood_type"
                    id="blood_type"
                    class="form-control @error('blood_type') is-invalid @enderror"
                    data-plugin-selectTwo
                    {{-- {{ !$student_grade->registered_by_admin ? 'disabled' : '' }} --}}
                >
                    <option
                        value=""
                        title="Select"
                        selected
                    >Select</option>
                    <option
                        {{ $student_grade->blood_type == 'a' ? 'selected' : '' }}
                        value="a"
                    >A</option>
                    <option
                        {{ $student_grade->blood_type == 'ab' ? 'selected' : '' }}
                        value="ab"
                    >AB</option>
                    <option
                        {{ $student_grade->blood_type == 'b' ? 'selected' : '' }}
                        value="b"
                    >B</option>
                    <option
                        {{ $student_grade->blood_type == 'o' ? 'selected' : '' }}
                        value="o"
                    >O</option>
                </select>
                @error('blood_type')
                    <span
                        class="invalid-feedback"
                        role="alert"
                    >
                        {{ $message }}
                    </span>
                @enderror
            </div>
        </div>
    </div>
@endif

{{-- Dynamic Form --}}
@if (getInputStatus($setting_forms, 25))
    <div class="form-group">
        <label
            class="control-label text-lg-right d-flex m-0"
            for="visual_condition"
        >
            {{ getInputLabel($setting_forms, 25) }}
            <span class="help-block ml-2">{{ formInfoText($setting_forms, 25) }}</span>
        </label>
        <div class="mt-2">
            <div class="custom-control custom-radio custom-control-inline mr-4">
                <input
                    type="radio"
                    id="normal"
                    name="visual_condition"
                    class="custom-control-input"
                    value="normal"
                    {{ $student_grade->visual_condition != 'abnormal' ? 'checked' : '' }}
                    {{-- {{ !$student_grade->registered_by_admin ? 'disabled' : '' }} --}}
                >
                <label
                    class="custom-control-label"
                    for="normal"
                >Normal</label>
            </div>
            <div class="custom-control custom-radio custom-control-inline">
                <input
                    type="radio"
                    id="abnormal"
                    name="visual_condition"
                    class="custom-control-input"
                    value="abnormal"
                    {{ $student_grade->visual_condition == 'abnormal' ? 'checked' : '' }}
                    {{-- {{ !$student_grade->registered_by_admin ? 'disabled' : '' }} --}}
                >
                <label
                    class="custom-control-label"
                    for="abnormal"
                >Tidak Normal / Berkacamata</label>
            </div>
        </div>
        @error('visual_condition')
            <span
                class="invalid-feedback"
                role="alert"
            >
                {{ $message }}
            </span>
        @enderror
    </div>
@endif

{{-- Dynamic Form --}}
@if (getInputStatus($setting_forms, 26))
    <div class="form-group">
        <label
            class="control-label text-lg-right d-flex m-0"
            for="hearing_condition"
        >
            {{ getInputLabel($setting_forms, 26) }}
            <span class="help-block ml-2">{{ formInfoText($setting_forms, 26) }}</span>
        </label>
        <div class="mt-2">
            <div class="custom-control custom-radio custom-control-inline mr-4">
                <input
                    type="radio"
                    id="hearing_normal"
                    name="hearing_condition"
                    class="custom-control-input"
                    value="normal"
                    {{ $student_grade->hearing_condition != 'abnormal' ? 'checked' : '' }}
                    {{-- {{ !$student_grade->registered_by_admin ? 'disabled' : '' }} --}}
                >
                <label
                    class="custom-control-label"
                    for="hearing_normal"
                >Normal</label>
            </div>
            <div class="custom-control custom-radio custom-control-inline">
                <input
                    type="radio"
                    id="hearing_abnormal"
                    name="hearing_condition"
                    class="custom-control-input"
                    value="abnormal"
                    {{ $student_grade->hearing_condition == 'abnormal' ? 'checked' : '' }}
                    {{-- {{ !$student_grade->registered_by_admin ? 'disabled' : '' }} --}}
                >
                <label
                    class="custom-control-label"
                    for="hearing_abnormal"
                >Kurang Peka Suara</label>
            </div>
        </div>
        @error('hearing_condition')
            <span
                class="invalid-feedback"
                role="alert"
            >
                {{ $message }}
            </span>
        @enderror
    </div>
@endif

{{-- Dynamic Form --}}
@if (getInputStatus($setting_forms, 27))
    <div class="form-group">
        <label
            class="control-label text-lg-right d-flex m-0"
            for="immunization_given"
        >
            {{ getInputLabel($setting_forms, 27) }}
            <span class="help-block ml-2">{{ formInfoText($setting_forms, 27) }}</span>
        </label>
        <select
            name="immunization_given"
            id="immunization_given"
            class="form-control @error('immunization_given') is-invalid @enderror"
            data-plugin-selectTwo
            {{-- {{ !$student_grade->registered_by_admin ? 'disabled' : '' }} --}}
        >
            <option
                value=""
                title="Select"
                selected
            >Select</option>
            <option
                {{ $student_grade->immunization_given == 'complete' ? 'selected' : '' }}
                value="complete"
            >Lengkap</option>
            <option
                {{ $student_grade->immunization_given == 'incomplete' ? 'selected' : '' }}
                value="incomplete"
            >Tidak Lengkap</option>
            <option
                {{ $student_grade->immunization_given == 'not_at_all' ? 'selected' : '' }}
                value="not_at_all"
            >Tidak Imunisasi</option>
        </select>
        @error('immunization_given')
            <span
                class="invalid-feedback"
                role="alert"
            >
                {{ $message }}
            </span>
        @enderror
    </div>
@endif

{{-- Dynamic Form --}}
@if (getInputStatus($setting_forms, 28))
    <div class="row justify-content-center">
        <div class="col-12">
            <div class="text-left">
                <p class="mb-2">{{ getInputLabel($setting_forms, 28) }}</p>
            </div>
            <div class="tbr_disease_wrap">
                @forelse ($student_grade->diseaseHistories() as $index => $disease)
                    <div
                        class="tbr_disease_group"
                        id='element_{{ $index }}'
                    >
                        <div class="form-group mb-1">
                            <input
                                type="text"
                                name="disease_name[]"
                                id="disease_name_{{ $index }}"
                                class="form-control @error("
                                    disease_name.{$index}")
                                    is-invalid
                                @enderror"
                                spellcheck="false"
                                placeholder="Nama Penyakit"
                                value="{{ $disease->disease_name }}"
                                {{-- {{ !$student_grade->registered_by_admin ? 'disabled' : '' }} --}}
                            >
                            @error("disease_name.{$index}")
                                <span
                                    class="invalid-feedback"
                                    role="alert"
                                >
                                    {{ $message }}
                                </span>
                            @enderror
                        </div>
                        <div class="form-group">
                            <select
                                class="form-control @error("
                                    disease_status.{$index}")
                                    is-invalid
                                @enderror"
                                id="disease_status_{{ $index }}"
                                name="disease_status[]"
                                placeholder=""
                                tabindex=""
                                {{-- {{ !$student_grade->registered_by_admin ? 'disabled' : '' }} --}}
                            >
                                <option
                                    selected
                                    value=""
                                >Select</option>
                                <option
                                    {{ $disease->disease_status == 'sembuh' ? 'selected' : '' }}
                                    value="sembuh"
                                >Sembuh</option>
                                <option
                                    {{ $disease->disease_status == 'masa perawatan' ? 'selected' : '' }}
                                    value="masa perawatan"
                                >Masa Perawatan</option>
                                <option
                                    {{ $disease->disease_status == 'belum sembuh' ? 'selected' : '' }}
                                    value="belum sembuh"
                                >Belum Sembuh</option>
                            </select>
                            @error("disease_status.{$index}")
                                <span
                                    class="invalid-feedback"
                                    role="alert"
                                >
                                    {{ $message }}
                                </span>
                            @enderror
                        </div>
                        <button
                            type="button"
                            anim="ripple"
                            class="btn tbr_btn tbr_btn-light-danger {{ $loop->first ? 'tbr_disabled' : 'remove' }} p-0"
                            id="{{ $loop->first ? '' : 'remove_' . $index }}"
                        >
                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                width="24"
                                height="24"
                                viewBox="0 0 24 24"
                            >
                                <g
                                    id="Layer_2"
                                    data-name="Layer 2"
                                    opacity="0.7"
                                >
                                    <g id="close">
                                        <rect
                                            id="Rectangle_1936"
                                            data-name="Rectangle 1936"
                                            width="24"
                                            height="24"
                                            transform="translate(24 24) rotate(180)"
                                            fill="#f64e60"
                                            opacity="0"
                                        />
                                        <path
                                            id="Path_751"
                                            data-name="Path 751"
                                            d="M13.41,12l4.3-4.29a1,1,0,1,0-1.42-1.42L12,10.59,7.71,6.29A1,1,0,0,0,6.29,7.71L10.59,12l-4.3,4.29a1,1,0,1,0,1.42,1.42L12,13.41l4.29,4.3a1,1,0,1,0,1.42-1.42Z"
                                            fill="#f64e60"
                                        />
                                    </g>
                                </g>
                            </svg>
                        </button>
                    </div>
                @empty
                    <div
                        class="tbr_disease_group"
                        id='element_0'
                    >
                        <div class="form-group mb-1">
                            <input
                                type="text"
                                name="disease_name[]"
                                id="disease_name_0"
                                class="form-control @error("
                                    disease_name.0")
                                    is-invalid
                                @enderror"
                                spellcheck="false"
                                placeholder="Nama Penyakit"
                                value=""
                                {{-- {{ !$student_grade->registered_by_admin ? 'disabled' : '' }} --}}
                            >
                            @error('disease_name.0')
                                <span
                                    class="invalid-feedback"
                                    role="alert"
                                >
                                    {{ $message }}
                                </span>
                            @enderror
                        </div>
                        <div class="form-group">
                            <select
                                class="form-control @error("
                                    disease_status.0")
                                    is-invalid
                                @enderror"
                                id="disease_status_0"
                                name="disease_status[]"
                                placeholder=""
                                tabindex=""
                                data-plugin-selectTwo=""
                                {{-- {{ !$student_grade->registered_by_admin ? 'disabled' : '' }} --}}
                            >
                                <option
                                    selected
                                    value=""
                                >Select</option>
                                <option value="sembuh">Sembuh</option>
                                <option value="masa perawatan">Masa Perawatan</option>
                                <option value="belum sembuh">Belum Sembuh</option>
                            </select>
                            @error('disease_status.0')
                                <span
                                    class="invalid-feedback"
                                    role="alert"
                                >
                                    {{ $message }}
                                </span>
                            @enderror
                        </div>
                        <button
                            type="button"
                            anim="ripple"
                            class="btn tbr_btn tbr_btn-light-danger tbr_disabled p-0"
                            id="remove_0"
                        >
                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                width="24"
                                height="24"
                                viewBox="0 0 24 24"
                            >
                                <g
                                    id="Layer_2"
                                    data-name="Layer 2"
                                    opacity="0.7"
                                >
                                    <g id="close">
                                        <rect
                                            id="Rectangle_1936"
                                            data-name="Rectangle 1936"
                                            width="24"
                                            height="24"
                                            transform="translate(24 24) rotate(180)"
                                            fill="#f64e60"
                                            opacity="0"
                                        />
                                        <path
                                            id="Path_751"
                                            data-name="Path 751"
                                            d="M13.41,12l4.3-4.29a1,1,0,1,0-1.42-1.42L12,10.59,7.71,6.29A1,1,0,0,0,6.29,7.71L10.59,12l-4.3,4.29a1,1,0,1,0,1.42,1.42L12,13.41l4.29,4.3a1,1,0,1,0,1.42-1.42Z"
                                            fill="#f64e60"
                                        />
                                    </g>
                                </g>
                            </svg>
                        </button>
                    </div>
                @endforelse
            </div>
            <div class="text-center pt-2">
                <button
                    type="button"
                    anim="ripple"
                    class="btn tbr_btn tbr_btn-light-secondary d-inline-block tbr_add_disease"
                    {{-- {{ !$student_grade->registered_by_admin ? 'disabled' : '' }} --}}
                >Tambah Penyakit</button>
            </div>
        </div>
    </div>
@endif

@if (lineVisible($setting_forms, 23, 28) &&
    (getInputStatus($setting_forms, 30) || lineVisible($setting_forms, 32, 33) || getInputStatus($setting_forms, 35))
)
    <hr class="tbr_divider_solid">
@endif

{{-- Dynamic Form --}}
@if (getInputStatus($setting_forms, 30))
    <div class="row no-gutters justify-content-center">
        <div class="col-12">
            <div class="text-left">
                <p class="mb-2">{{ getInputLabel($setting_forms, 29) }}</p>
            </div>
            <div class="form-group mb-0">
                <textarea
                    class="summernote d-none"
                    id="learning_achievment"
                    name="learning_achievment"
                    {{-- {{ !$student_grade->registered_by_admin ? 'disabled' : '' }} --}}
                >{{ $student_grade->learning_achievment }}</textarea>
                @error('learning_achievment')
                    <span
                        class="invalid-feedback"
                        role="alert"
                    >
                        {{ $message }}
                    </span>
                @enderror
            </div>
        </div>
    </div>
@endif

@if (getInputStatus($setting_forms, 30) &&
    (lineVisible($setting_forms, 32, 33) || getInputStatus($setting_forms, 35))
)
    <hr class="tbr_divider_solid">
@endif

{{-- Dynamic Form --}}
@if (getInputStatus($setting_forms, 32))
    <div class="form-group">
        <label
            class="control-label text-lg-right d-flex m-0"
            for="reading"
        >
            {{ getInputLabel($setting_forms, 32) }}
            <span class="help-block ml-2">{{ formInfoText($setting_forms, 32) }}</span>
        </label>
        <div class="mt-1 pb-2">
            <div class="custom-control custom-radio custom-control-inline mr-4">
                <input
                    type="radio"
                    id="jilid"
                    name="reading"
                    class="custom-control-input"
                    value="jilid"
                    {{ $student_grade->reading != 'quran' ? 'checked' : '' }}
                    {{-- {{ !$student_grade->registered_by_admin ? 'disabled' : '' }} --}}
                >
                <label
                    class="custom-control-label"
                    for="jilid"
                >Jilid</label>
            </div>
            <div class="custom-control custom-radio custom-control-inline">
                <input
                    type="radio"
                    id="quran"
                    name="reading"
                    class="custom-control-input"
                    value="quran"
                    {{ $student_grade->reading == 'quran' ? 'checked' : '' }}
                    {{-- {{ !$student_grade->registered_by_admin ? 'disabled' : '' }} --}}
                >
                <label
                    class="custom-control-label"
                    for="quran"
                >Baca Al-Qur'an</label>
            </div>
        </div>
        @error('reading')
            <span
                class="invalid-feedback"
                role="alert"
            >
                {{ $message }}
            </span>
        @enderror
        <div
            id="toHide-1"
            class="toHide"
            style="{{ $student_grade->reading == 'jilid' ? '' : 'display:none' }}"
        >
            <input
                type="text"
                name="jilid_chapter"
                id="jilid_chapter"
                class="form-control @error('jilid_chapter') is-invalid @enderror"
                spellcheck="false"
                placeholder="Sudah jilid berapa?"
                value="{{ $student_grade->jilid_chapter }}"
                {{-- {{ !$student_grade->registered_by_admin ? 'disabled' : '' }} --}}
            >
            @error('jilid_chapter')
                <span
                    class="invalid-feedback"
                    role="alert"
                >
                    {{ $message }}
                </span>
            @enderror
        </div>
    </div>
@endif

{{-- Dynamic Form --}}
@if (getInputStatus($setting_forms, 33))
    <div class="form-group">
        <label
            class="control-label text-lg-right d-flex m-0"
            for="quran_memorizing"
        >
            {{ getInputLabel($setting_forms, 33) }}
            <span class="help-block ml-2">{{ formInfoText($setting_forms, 33) }}</span>
        </label>
        <textarea
            name="quran_memorizing"
            id="quran_memorizing"
            class="form-control tbr_disables_resizing @error('quran_memorizing') is-invalid @enderror"
            spellcheck="false"
            placeholder="Contoh : Juz 29, 30, Surat Al Waqi’ah s.d. An-Naas"
            rows="3"
            {{-- {{ !$student_grade->registered_by_admin ? 'disabled' : '' }} --}}
        >{{ $student_grade->quran_memorizing }}</textarea>
        @error('quran_memorizing')
            <span
                class="invalid-feedback"
                role="alert"
            >
                {{ $message }}
            </span>
        @enderror
    </div>
@endif

@if (lineVisible($setting_forms, 32, 33) && getInputStatus($setting_forms, 35))
    <hr class="tbr_divider_solid">
@endif

{{-- Dynamic Form --}}
@if (getInputStatus($setting_forms, 35))
    <div class="row no-gutters justify-content-center">
        <div class="col-12">
            <div class="text-left">
                <p class="mb-2">{{ getInputLabel($setting_forms, 34) }}</p>
            </div>
            <div class="form-group mb-0">
                <textarea
                    class="summernote d-none"
                    id="gift"
                    name="gift"
                    {{-- {{ !$student_grade->registered_by_admin ? 'disabled' : '' }} --}}
                >{{ $student_grade->gift }}</textarea>
                @error('gift')
                    <span
                        class="invalid-feedback"
                        role="alert"
                    >
                        {{ $message }}
                    </span>
                @enderror
            </div>
        </div>
    </div>
@endif