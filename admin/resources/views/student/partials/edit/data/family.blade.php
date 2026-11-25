{{-- Dynamic Form --}}
@if (getInputStatus($setting_forms, 37))
    <div class="form-group">
        <label
            class="control-label text-lg-right d-flex m-0"
            for="father_fullname"
        >
            {{ getInputLabel($setting_forms, 37) }}
            <span class="help-block ml-2">{{ formInfoText($setting_forms, 37) }}</span>
        </label>
        <input
            type="text"
            name="father_fullname"
            id="father_fullname"
            class="form-control @error('father_fullname') is-invalid @enderror"
            autocomplete="off"
            spellcheck="false"
            value="{{ $student_grade->father_fullname }}"
            {{-- {{ !$student_grade->registered_by_admin ? 'disabled' : '' }} --}}
        >
        @error('father_fullname')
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
@if (getInputStatus($setting_forms, 38))
    <div class="form-group">
        <label
            class="control-label text-lg-right d-flex m-0"
            for="father_religion"
        >
            {{ getInputLabel($setting_forms, 38) }}
            <span class="help-block ml-2">{{ formInfoText($setting_forms, 38) }}</span>
        </label>
        <select
            name="father_religion"
            id="father_religion"
            class="form-control @error('father_religion') is-invalid @enderror"
            data-plugin-selectTwo
            {{-- {{ !$student_grade->registered_by_admin ? 'disabled' : '' }} --}}
        >
            <option
                value=""
                title="Select"
                selected
            >Select</option>
            <option
                {{ $student_grade->father_religion == 'islam' ? 'selected' : '' }}
                value="islam"
            >Islam</option>
            <option
                {{ $student_grade->father_religion == 'kristen' ? 'selected' : '' }}
                value="kristen"
            >Kristen</option>
            <option
                {{ $student_grade->father_religion == 'katolik' ? 'selected' : '' }}
                value="katolik"
            >Katolik</option>
            <option
                {{ $student_grade->father_religion == 'hindu' ? 'selected' : '' }}
                value="hindu"
            >Hindu</option>
            <option
                {{ $student_grade->father_religion == 'buddha' ? 'selected' : '' }}
                value="buddha"
            >Buddha</option>
            <option
                {{ $student_grade->father_religion == 'konghucu' ? 'selected' : '' }}
                value="konghucu"
            >Konghucu</option>
        </select>
        @error('father_religion')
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
@if (getInputStatus($setting_forms, 39))
    <div class="form-group">
        <label
            class="control-label text-lg-right d-flex m-0"
            for="father_nationality"
        >
            {{ getInputLabel($setting_forms, 39) }}
            <span class="help-block ml-2">{{ formInfoText($setting_forms, 39) }}</span>
        </label>
        <input
            type="text"
            name="father_nationality"
            id="father_nationality"
            class="form-control @error('father_nationality') is-invalid @enderror"
            autocomplete="off"
            spellcheck="false"
            value="{{ $student_grade->father_nationality }}"
            {{-- {{ !$student_grade->registered_by_admin ? 'disabled' : '' }} --}}
        >
        @error('father_nationality')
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
@if (getInputStatus($setting_forms, 40))
    <div class="form-group">
        <label
            class="control-label text-lg-right d-flex m-0"
            for="father_last_education"
        >
            {{ getInputLabel($setting_forms, 40) }}
            <span class="help-block ml-2">{{ formInfoText($setting_forms, 40) }}</span>
        </label>
        <select
            name="father_last_education"
            id="father_last_education"
            class="form-control @error('father_last_education') is-invalid @enderror"
            data-plugin-selectTwo
            {{-- {{ !$student_grade->registered_by_admin ? 'disabled' : '' }} --}}
        >
            <option
                value=""
                title="Select"
                selected
            >Select</option>
            <option
                {{ $student_grade->father_last_education == 'tidak sekolah' ? 'selected' : '' }}
                value="tidak sekolah"
            >Tidak Sekolah</option>
            <option
                {{ $student_grade->father_last_education == 'sd' ? 'selected' : '' }}
                value="sd"
            >SD</option>
            <option
                {{ $student_grade->father_last_education == 'smp' ? 'selected' : '' }}
                value="smp"
            >SMP</option>
            <option
                {{ $student_grade->father_last_education == 'sma' ? 'selected' : '' }}
                value="sma"
            >SMA</option>
            <option
                {{ $student_grade->father_last_education == 'diploma' ? 'selected' : '' }}
                value="diploma"
            >Diploma</option>
            <option
                {{ $student_grade->father_last_education == 's1' ? 'selected' : '' }}
                value="s1"
            >S1</option>
            <option
                {{ $student_grade->father_last_education == 's2' ? 'selected' : '' }}
                value="s2"
            >S2</option>
            <option
                {{ $student_grade->father_last_education == 's3' ? 'selected' : '' }}
                value="s3"
            >S3</option>
        </select>
        @error('father_last_education')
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
@if (getInputStatus($setting_forms, 41))
    <div class="form-group">
        <label
            class="control-label text-lg-right d-flex m-0"
            for="father_phone"
        >
            {{ getInputLabel($setting_forms, 41) }}
            <span class="help-block ml-2">{{ formInfoText($setting_forms, 41) }}</span>
        </label>
        <div class="input-group tbr_fix_ig">
            <div class="input-group-prepend tbr_text-grey">62</div>
            <input
                type="number"
                min="1"
                name="father_phone"
                id="father_phone"
                class="form-control @error('father_phone') is-invalid @enderror"
                spellcheck="false"
                value="{{ $student_grade->father_phone }}"
                {{-- {{ !$student_grade->registered_by_admin ? 'disabled' : '' }} --}}
            >
        </div>
        @error('father_phone')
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
@if (getInputStatus($setting_forms, 42))
    <div class="form-group">
        <label
            class="control-label text-lg-right d-flex m-0"
            for="father_whatsapp"
        >
            {{ getInputLabel($setting_forms, 42) }}
            <span class="help-block ml-2">{{ formInfoText($setting_forms, 42) }}</span>
        </label>
        <div class="input-group tbr_fix_ig">
            <div class="input-group-prepend tbr_text-grey">62</div>
            <input
                type="number"
                min="1"
                name="father_whatsapp"
                id="father_whatsapp"
                class="form-control @error('father_whatsapp') is-invalid @enderror"
                spellcheck="false"
                value="{{ $student_grade->father_whatsapp }}"
                {{-- {{ !$student_grade->registered_by_admin ? 'disabled' : '' }} --}}
            >
        </div>
        @error('father_whatsapp')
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
@if (getInputStatus($setting_forms, 43))
    <div class="form-group">
        <label
            class="control-label text-lg-right d-flex m-0"
            for="father_job"
        >
            {{ getInputLabel($setting_forms, 43) }}
            <span class="help-block ml-2">{{ formInfoText($setting_forms, 43) }}</span>
        </label>
        <input
            type="text"
            name="father_job"
            id="father_job"
            class="form-control @error('father_job') is-invalid @enderror"
            autocomplete="off"
            spellcheck="false"
            value="{{ $student_grade->father_job }}"
            {{-- {{ !$student_grade->registered_by_admin ? 'disabled' : '' }} --}}
        >
        @error('father_job')
            <span
                class="invalid-feedback"
                role="alert"
            >
                {{ $message }}
            </span>
        @enderror
    </div>
@endif

@if (lineVisible($setting_forms, 37, 43) &&
    (lineVisible($setting_forms, 44, 50) || getInputStatus($setting_forms, 52))
)
    <hr class="tbr_divider_solid">
@endif

@if (getInputStatus($setting_forms, 44))
    <div class="form-group">
        <label
            class="control-label text-lg-right d-flex m-0"
            for="mother_fullname"
        >
            {{ getInputLabel($setting_forms, 44) }}
            <span class="help-block ml-2">{{ formInfoText($setting_forms, 44) }}</span>
        </label>
        <input
            type="text"
            name="mother_fullname"
            id="mother_fullname"
            class="form-control @error('mother_fullname') is-invalid @enderror"
            autocomplete="off"
            spellcheck="false"
            value="{{ $student_grade->mother_fullname }}"
            {{-- {{ !$student_grade->registered_by_admin ? 'disabled' : '' }} --}}
        >
        @error('mother_fullname')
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
@if (getInputStatus($setting_forms, 45))
    <div class="form-group">
        <label
            class="control-label text-lg-right d-flex m-0"
            for="mother_religion"
        >
            {{ getInputLabel($setting_forms, 45) }}
            <span class="help-block ml-2">{{ formInfoText($setting_forms, 45) }}</span>
        </label>
        <select
            name="mother_religion"
            id="mother_religion"
            class="form-control @error('mother_religion') is-invalid @enderror"
            data-plugin-selectTwo
            {{-- {{ !$student_grade->registered_by_admin ? 'disabled' : '' }} --}}
        >
            <option
                value=""
                title="Select"
                selected
            >Select</option>
            <option
                {{ $student_grade->mother_religion == 'islam' ? 'selected' : '' }}
                value="islam"
            >Islam</option>
            <option
                {{ $student_grade->mother_religion == 'kristen' ? 'selected' : '' }}
                value="kristen"
            >Kristen</option>
            <option
                {{ $student_grade->mother_religion == 'katolik' ? 'selected' : '' }}
                value="katolik"
            >Katolik</option>
            <option
                {{ $student_grade->mother_religion == 'hindu' ? 'selected' : '' }}
                value="hindu"
            >Hindu</option>
            <option
                {{ $student_grade->mother_religion == 'buddha' ? 'selected' : '' }}
                value="buddha"
            >Buddha</option>
            <option
                {{ $student_grade->mother_religion == 'konghucu' ? 'selected' : '' }}
                value="konghucu"
            >Konghucu</option>
        </select>
        @error('mother_religion')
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
@if (getInputStatus($setting_forms, 46))
    <div class="form-group">
        <label
            class="control-label text-lg-right d-flex m-0"
            for="mother_nationality"
        >
            {{ getInputLabel($setting_forms, 46) }}
            <span class="help-block ml-2">{{ formInfoText($setting_forms, 46) }}</span>
        </label>
        <input
            type="text"
            name="mother_nationality"
            id="mother_nationality"
            class="form-control @error('mother_nationality') is-invalid @enderror"
            autocomplete="off"
            spellcheck="false"
            value="{{ $student_grade->mother_nationality }}"
            {{-- {{ !$student_grade->registered_by_admin ? 'disabled' : '' }} --}}
        >
        @error('mother_nationality')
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
@if (getInputStatus($setting_forms, 47))
    <div class="form-group">
        <label
            class="control-label text-lg-right d-flex m-0"
            for="mother_last_education"
        >
            {{ getInputLabel($setting_forms, 47) }}
            <span class="help-block ml-2">{{ formInfoText($setting_forms, 47) }}</span>
        </label>
        <select
            name="mother_last_education"
            id="mother_last_education"
            class="form-control @error('mother_last_education') is-invalid @enderror"
            data-plugin-selectTwo
            {{-- {{ !$student_grade->registered_by_admin ? 'disabled' : '' }} --}}
        >
            <option
                value=""
                title="Select"
                selected
            >Select</option>
            <option
                {{ $student_grade->mother_last_education == 'tidak sekolah' ? 'selected' : '' }}
                value="tidak sekolah"
            >Tidak Sekolah</option>
            <option
                {{ $student_grade->mother_last_education == 'sd' ? 'selected' : '' }}
                value="sd"
            >SD</option>
            <option
                {{ $student_grade->mother_last_education == 'smp' ? 'selected' : '' }}
                value="smp"
            >SMP</option>
            <option
                {{ $student_grade->mother_last_education == 'sma' ? 'selected' : '' }}
                value="sma"
            >SMA</option>
            <option
                {{ $student_grade->mother_last_education == 'diploma' ? 'selected' : '' }}
                value="diploma"
            >Diploma</option>
            <option
                {{ $student_grade->mother_last_education == 's1' ? 'selected' : '' }}
                value="s1"
            >S1</option>
            <option
                {{ $student_grade->mother_last_education == 's2' ? 'selected' : '' }}
                value="s2"
            >S2</option>
            <option
                {{ $student_grade->mother_last_education == 's3' ? 'selected' : '' }}
                value="s3"
            >S3</option>
        </select>
        @error('mother_last_education')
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
@if (getInputStatus($setting_forms, 48))
    <div class="form-group">
        <label
            class="control-label text-lg-right d-flex m-0"
            for="mother_phone"
        >
            {{ getInputLabel($setting_forms, 48) }}
            <span class="help-block ml-2">{{ formInfoText($setting_forms, 48) }}</span>
        </label>
        <div class="input-group tbr_fix_ig">
            <div class="input-group-prepend tbr_text-grey">62</div>
            <input
                type="number"
                min="1"
                name="mother_phone"
                id="mother_phone"
                class="form-control @error('mother_phone') is-invalid @enderror"
                spellcheck="false"
                value="{{ $student_grade->mother_phone }}"
                {{-- {{ !$student_grade->registered_by_admin ? 'disabled' : '' }} --}}
            >
        </div>
        @error('mother_phone')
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
@if (getInputStatus($setting_forms, 49))
    <div class="form-group">
        <label
            class="control-label text-lg-right d-flex m-0"
            for="mother_whatsapp"
        >
            {{ getInputLabel($setting_forms, 49) }}
            <span class="help-block ml-2">{{ formInfoText($setting_forms, 49) }}</span>
        </label>
        <div class="input-group tbr_fix_ig">
            <div class="input-group-prepend tbr_text-grey">62</div>
            <input
                type="number"
                min="1"
                name="mother_whatsapp"
                id="mother_whatsapp"
                class="form-control @error('mother_whatsapp') is-invalid @enderror"
                spellcheck="false"
                value="{{ $student_grade->mother_whatsapp }}"
                {{-- {{ !$student_grade->registered_by_admin ? 'disabled' : '' }} --}}
            >
        </div>
        @error('mother_whatsapp')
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
@if (getInputStatus($setting_forms, 50))
    <div class="form-group">
        <label
            class="control-label text-lg-right d-flex m-0"
            for="mother_job"
        >
            {{ getInputLabel($setting_forms, 50) }}
            <span class="help-block ml-2">{{ formInfoText($setting_forms, 50) }}</span>
        </label>
        <input
            type="text"
            name="mother_job"
            id="mother_job"
            class="form-control @error('mother_job') is-invalid @enderror"
            autocomplete="off"
            spellcheck="false"
            value="{{ $student_grade->mother_job }}"
            {{-- {{ !$student_grade->registered_by_admin ? 'disabled' : '' }} --}}
        >
        @error('mother_job')
            <span
                class="invalid-feedback"
                role="alert"
            >
                {{ $message }}
            </span>
        @enderror
    </div>
@endif

@if (lineVisible($setting_forms, 44, 50) && getInputStatus($setting_forms, 52))
    <hr class="tbr_divider_solid">
@endif

{{-- Dynamic Form --}}
@if (getInputStatus($setting_forms, 52))
    <div class="form-group mb-2">
        <label
            class="control-label text-lg-right d-flex m-0"
            for="family_province_id"
        >
            {{ getInputLabel($setting_forms, 51) }}
            <span class="help-block ml-2">{{ formInfoText($setting_forms, 52) }}</span>
        </label>
    </div>

    <div class="form-group mb-2">
        <select
            name="family_province_id"
            id="family_province_id"
            class="form-control @error('family_province_id') is-invalid @enderror"
            data-plugin-selectTwo
            {{-- {{ !$student_grade->registered_by_admin ? 'disabled' : '' }} --}}
        >
            <option
                value=""
                title="Select"
                selected
            >Provinsi</option>
            @foreach ($provinces as $province)
                <option
                    value="{{ $province->id }}"
                    {{ $student_grade->family_province_id == $province->id ? 'selected' : '' }}
                >{{ $province->name }}</option>
            @endforeach
        </select>
        @error('family_province_id')
            <span
                class="invalid-feedback"
                role="alert"
            >
                {{ $message }}
            </span>
        @enderror
    </div>

    <div class="form-group mb-2">
        <select
            name="family_regency_id"
            id="family_regency_id"
            class="form-control @error('family_regency_id') is-invalid @enderror"
            data-plugin-selectTwo
            {{-- {{ !$student_grade->registered_by_admin ? 'disabled' : '' }} --}}
        >
            <option
                value=""
                title="Select"
                selected
            >Kabupaten</option>
            @foreach ($family_regencies as $regency)
                <option
                    value="{{ $regency->id }}"
                    {{ $student_grade->family_regency_id == $regency->id ? 'selected' : '' }}
                >{{ $regency->name }}</option>
            @endforeach
        </select>
        @error('family_regency_id')
            <span
                class="invalid-feedback"
                role="alert"
            >
                {{ $message }}
            </span>
        @enderror
    </div>

    <div class="form-group mb-2">
        <select
            name="family_district_id"
            id="family_district_id"
            class="form-control @error('family_district_id') is-invalid @enderror"
            data-plugin-selectTwo
            {{-- {{ !$student_grade->registered_by_admin ? 'disabled' : '' }} --}}
        >
            <option
                value=""
                title="Select"
                selected
            >Kecamatan</option>
            @foreach ($family_districts as $district)
                <option
                    value="{{ $district->id }}"
                    {{ $student_grade->family_district_id == $district->id ? 'selected' : '' }}
                >{{ $district->name }}</option>
            @endforeach
        </select>
        @error('family_district_id')
            <span
                class="invalid-feedback"
                role="alert"
            >
                {{ $message }}
            </span>
        @enderror
    </div>

    <div class="form-group mb-2">
        <input
            type="text"
            name="family_village"
            id="family_village"
            class="form-control @error('family_village') is-invalid @enderror"
            autocomplete="off"
            spellcheck="false"
            placeholder="Kelurahan"
            value="{{ $student_grade->family_village }}"
            {{-- {{ !$student_grade->registered_by_admin ? 'disabled' : '' }} --}}
        >
        @error('family_village')
            <span
                class="invalid-feedback"
                role="alert"
            >
                {{ $message }}
            </span>
        @enderror
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="form-group mb-2">
                <input
                    type="text"
                    name="family_street"
                    id="family_street"
                    class="form-control @error('family_street') is-invalid @enderror"
                    autocomplete="off"
                    spellcheck="false"
                    placeholder="Jalan"
                    value="{{ $student_grade->family_street }}"
            		{{-- {{ !$student_grade->registered_by_admin ? 'disabled' : '' }} --}}
                >
                @error('family_street')
                    <span
                        class="invalid-feedback"
                        role="alert"
                    >
                        {{ $message }}
                    </span>
                @enderror
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group mb-2">
                <input
                    type="text"
                    name="family_rt"
                    id="family_rt"
                    class="form-control @error('family_rt') is-invalid @enderror"
                    autocomplete="off"
                    spellcheck="false"
                    placeholder="RT"
                    value="{{ $student_grade->family_rt }}"
            		{{-- {{ !$student_grade->registered_by_admin ? 'disabled' : '' }} --}}
                >
                @error('family_rt')
                    <span
                        class="invalid-feedback"
                        role="alert"
                    >
                        {{ $message }}
                    </span>
                @enderror
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group mb-2">
                <input
                    type="text"
                    name="family_rw"
                    id="family_rw"
                    class="form-control @error('family_rw') is-invalid @enderror"
                    autocomplete="off"
                    spellcheck="false"
                    placeholder="RW"
                    value="{{ $student_grade->family_rw }}"
            		{{-- {{ !$student_grade->registered_by_admin ? 'disabled' : '' }} --}}
                >
                @error('family_rw')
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

    <div class="form-group mb-0">
        <input
            type="text"
            name="family_sub_village"
            id="family_sub_village"
            class="form-control @error('family_sub_village') is-invalid @enderror"
            autocomplete="off"
            spellcheck="false"
            placeholder="Dusun"
            value="{{ $student_grade->family_sub_village }}"
            {{-- {{ !$student_grade->registered_by_admin ? 'disabled' : '' }} --}}
        >
        @error('family_sub_village')
            <span
                class="invalid-feedback"
                role="alert"
            >
                {{ $message }}
            </span>
        @enderror
    </div>
@endif

@push('script')
	<script>
		initProvince('#family_province_id', '#family_regency_id', '#family_district_id');
		initRegency('#family_regency_id', '#family_district_id');
	</script>
@endpush