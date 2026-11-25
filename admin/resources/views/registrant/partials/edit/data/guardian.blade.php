{{-- Form editable ketika pendaftar didaftarkan oleh admin.
Gak paham langsung menghubungi mas Ganzar. --}}

{{-- Dynamic Form --}}
@if (getInputStatus($setting_forms, 54))
    <div class="form-group">
        <label
            class="control-label text-lg-right d-flex m-0"
            for="guardian_fullname"
        >
            {{ getInputLabel($setting_forms, 54) }}
            <span class="help-block ml-2">{{ formInfoText($setting_forms, 54) }}</span>
        </label>
        <input
            type="text"
            name="guardian_fullname"
            id="guardian_fullname"
            class="form-control @error('guardian_fullname') is-invalid @enderror"
            autocomplete="off"
            spellcheck="false"
            value="{{ $registrant->guardian_fullname }}"
            {{ !$registrant->registered_by_admin ? 'disabled' : '' }}
        >
        @error('guardian_fullname')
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
@if (getInputStatus($setting_forms, 55))
    <div class="form-group">
        <label
            class="control-label text-lg-right d-flex m-0"
            for="guardian_religion"
        >
            {{ getInputLabel($setting_forms, 55) }}
            <span class="help-block ml-2">{{ formInfoText($setting_forms, 55) }}</span>
        </label>
        <select
            name="guardian_religion"
            id="guardian_religion"
            class="form-control @error('guardian_religion') is-invalid @enderror"
            data-plugin-selectTwo
            {{ !$registrant->registered_by_admin ? 'disabled' : '' }}
        >
            <option
                value=""
                title="Select"
                selected
            >Select</option>
            <option
                {{ $registrant->guardian_religion == 'islam' ? 'selected' : '' }}
                value="islam"
            >Islam</option>
            <option
                {{ $registrant->guardian_religion == 'kristen' ? 'selected' : '' }}
                value="kristen"
            >Kristen</option>
            <option
                {{ $registrant->guardian_religion == 'katolik' ? 'selected' : '' }}
                value="katolik"
            >Katolik</option>
            <option
                {{ $registrant->guardian_religion == 'hindu' ? 'selected' : '' }}
                value="hindu"
            >Hindu</option>
            <option
                {{ $registrant->guardian_religion == 'buddha' ? 'selected' : '' }}
                value="buddha"
            >Buddha</option>
            <option
                {{ $registrant->guardian_religion == 'konghucu' ? 'selected' : '' }}
                value="konghucu"
            >Konghucu</option>
        </select>
        @error('guardian_religion')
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
@if (getInputStatus($setting_forms, 56))
    <div class="form-group">
        <label
            class="control-label text-lg-right d-flex m-0"
            for="guardian_nationality"
        >
            {{ getInputLabel($setting_forms, 56) }}
            <span class="help-block ml-2">{{ formInfoText($setting_forms, 56) }}</span>
        </label>
        <input
            type="text"
            name="guardian_nationality"
            id="guardian_nationality"
            class="form-control @error('guardian_nationality') is-invalid @enderror"
            autocomplete="off"
            spellcheck="false"
            value="{{ $registrant->guardian_nationality }}"
            {{ !$registrant->registered_by_admin ? 'disabled' : '' }}
        >
        @error('guardian_nationality')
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
@if (getInputStatus($setting_forms, 57))
    <div class="form-group">
        <label
            class="control-label text-lg-right d-flex m-0"
            for="guardian_last_education"
        >
            {{ getInputLabel($setting_forms, 57) }}
            <span class="help-block ml-2">{{ formInfoText($setting_forms, 57) }}</span>
        </label>
        <select
            name="guardian_last_education"
            id="guardian_last_education"
            class="form-control @error('guardian_last_education') is-invalid @enderror"
            data-plugin-selectTwo
            {{ !$registrant->registered_by_admin ? 'disabled' : '' }}
        >
            <option
                value=""
                title="Select"
                selected
            >Select</option>
            <option
                {{ $registrant->guardian_last_education == 'tidak sekolah' ? 'selected' : '' }}
                value="tidak sekolah"
            >Tidak Sekolah</option>
            <option
                {{ $registrant->guardian_last_education == 'sd' ? 'selected' : '' }}
                value="sd"
            >SD</option>
            <option
                {{ $registrant->guardian_last_education == 'smp' ? 'selected' : '' }}
                value="smp"
            >SMP</option>
            <option
                {{ $registrant->guardian_last_education == 'sma' ? 'selected' : '' }}
                value="sma"
            >SMA</option>
            <option
                {{ $registrant->guardian_last_education == 'diploma' ? 'selected' : '' }}
                value="diploma"
            >Diploma</option>
            <option
                {{ $registrant->guardian_last_education == 's1' ? 'selected' : '' }}
                value="s1"
            >S1</option>
            <option
                {{ $registrant->guardian_last_education == 's2' ? 'selected' : '' }}
                value="s2"
            >S2</option>
            <option
                {{ $registrant->guardian_last_education == 's3' ? 'selected' : '' }}
                value="s3"
            >S3</option>
        </select>
        @error('guardian_last_education')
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
@if (getInputStatus($setting_forms, 58))
    <div class="form-group">
        <label
            class="control-label text-lg-right d-flex m-0"
            for="guardian_phone"
        >
            {{ getInputLabel($setting_forms, 58) }}
            <span class="help-block ml-2">{{ formInfoText($setting_forms, 58) }}</span>
        </label>
        <div class="input-group tbr_fix_ig">
            <div class="input-group-prepend tbr_text-grey">62</div>
            <input
                type="number"
                min="1"
                name="guardian_phone"
                id="guardian_phone"
                class="form-control @error('guardian_phone') is-invalid @enderror"
                spellcheck="false"
                value="{{ $registrant->guardian_phone }}"
                {{ !$registrant->registered_by_admin ? 'disabled' : '' }}
            >
        </div>
        @error('guardian_phone')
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
@if (getInputStatus($setting_forms, 59))
    <div class="form-group">
        <label
            class="control-label text-lg-right d-flex m-0"
            for="guardian_whatsapp"
        >
            {{ getInputLabel($setting_forms, 59) }}
            <span class="help-block ml-2">{{ formInfoText($setting_forms, 59) }}</span>
        </label>
        <div class="input-group tbr_fix_ig">
            <div class="input-group-prepend tbr_text-grey">62</div>
            <input
                type="number"
                min="1"
                name="guardian_whatsapp"
                id="guardian_whatsapp"
                class="form-control @error('guardian_whatsapp') is-invalid @enderror"
                spellcheck="false"
                value="{{ $registrant->guardian_whatsapp }}"
                {{ !$registrant->registered_by_admin ? 'disabled' : '' }}
            >
        </div>
        @error('guardian_whatsapp')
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
@if (getInputStatus($setting_forms, 60))
    <div class="form-group">
        <label
            class="control-label text-lg-right d-flex m-0"
            for="guardian_job"
        >
            {{ getInputLabel($setting_forms, 60) }}
            <span class="help-block ml-2">{{ formInfoText($setting_forms, 60) }}</span>
        </label>
        <input
            type="text"
            name="guardian_job"
            id="guardian_job"
            class="form-control @error('guardian_job') is-invalid @enderror"
            autocomplete="off"
            spellcheck="false"
            value="{{ $registrant->guardian_job }}"
            {{ !$registrant->registered_by_admin ? 'disabled' : '' }}
        >
        @error('guardian_job')
            <span
                class="invalid-feedback"
                role="alert"
            >
                {{ $message }}
            </span>
        @enderror
    </div>
@endif

@if (getInputStatus($setting_forms, 54, 60) && getInputStatus($setting_forms, 62))
    <hr class="tbr_divider_solid">
@endif

{{-- Dynamic Form --}}
@if (getInputStatus($setting_forms, 62))
    <div class="form-group mb-2">
        <label
            class="control-label text-lg-right d-flex m-0"
            for="guardian_province_id"
        >
            {{ getInputLabel($setting_forms, 61) }}
            <span class="help-block ml-2">{{ formInfoText($setting_forms, 62) }}</span>
        </label>
    </div>

    <div class="form-group mb-2">
        <select
            name="guardian_province_id"
            id="guardian_province_id"
            class="form-control @error('guardian_province_id') is-invalid @enderror"
            data-plugin-selectTwo
            {{ !$registrant->registered_by_admin ? 'disabled' : '' }}
        >
            <option
                value=""
                title="Select"
                selected
            >Provinsi</option>
            @foreach ($provinces as $province)
                <option
                    value="{{ $province->id }}"
                    {{ $registrant->guardian_province_id == $province->id ? 'selected' : '' }}
                >{{ $province->name }}</option>
            @endforeach
        </select>
        @error('guardian_province_id')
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
            name="guardian_regency_id"
            id="guardian_regency_id"
            class="form-control @error('guardian_regency_id') is-invalid @enderror"
            data-plugin-selectTwo
            {{ !$registrant->registered_by_admin ? 'disabled' : '' }}
        >
            <option
                value=""
                title="Select"
                selected
            >Kabupaten</option>
            @foreach ($guardian_regencies as $regency)
                <option
                    value="{{ $regency->id }}"
                    {{ $registrant->guardian_regency_id == $regency->id ? 'selected' : '' }}
                >{{ $regency->name }}</option>
            @endforeach
        </select>
        @error('guardian_regency_id')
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
            name="guardian_district_id"
            id="guardian_district_id"
            class="form-control @error('guardian_district_id') is-invalid @enderror"
            data-plugin-selectTwo
            {{ !$registrant->registered_by_admin ? 'disabled' : '' }}
        >
            <option
                value=""
                title="Select"
                selected
            >Kecamatan</option>
            @foreach ($guardian_districts as $district)
                <option
                    value="{{ $district->id }}"
                    {{ $registrant->guardian_district_id == $district->id ? 'selected' : '' }}
                >{{ $district->name }}</option>
            @endforeach
        </select>
        @error('guardian_district_id')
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
            name="guardian_village"
            id="guardian_village"
            class="form-control @error('guardian_village') is-invalid @enderror"
            autocomplete="off"
            spellcheck="false"
            placeholder="Kelurahan"
            value="{{ $registrant->guardian_village }}"
            {{ !$registrant->registered_by_admin ? 'disabled' : '' }}
        >
        @error('guardian_village')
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
                    name="guardian_street"
                    id="guardian_street"
                    class="form-control @error('guardian_street') is-invalid @enderror"
                    autocomplete="off"
                    spellcheck="false"
                    placeholder="Jalan"
                    value="{{ $registrant->guardian_street }}"
                    {{ !$registrant->registered_by_admin ? 'disabled' : '' }}
                >
                @error('guardian_street')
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
                    name="guardian_rt"
                    id="guardian_rt"
                    class="form-control @error('guardian_rt') is-invalid @enderror"
                    autocomplete="off"
                    spellcheck="false"
                    placeholder="RT"
                    value="{{ $registrant->guardian_rt }}"
                    {{ !$registrant->registered_by_admin ? 'disabled' : '' }}
                >
                @error('guardian_rt')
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
                    name="guardian_rw"
                    id="guardian_rw"
                    class="form-control @error('guardian_rw') is-invalid @enderror"
                    autocomplete="off"
                    spellcheck="false"
                    placeholder="RW"
                    value="{{ $registrant->guardian_rw }}"
                    {{ !$registrant->registered_by_admin ? 'disabled' : '' }}
                >
                @error('guardian_rw')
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
            name="guardian_sub_village"
            id="guardian_sub_village"
            class="form-control @error('guardian_sub_village') is-invalid @enderror"
            autocomplete="off"
            spellcheck="false"
            placeholder="Dusun"
            value="{{ $registrant->guardian_sub_village }}"
            {{ !$registrant->registered_by_admin ? 'disabled' : '' }}
        >
        @error('guardian_sub_village')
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
		initProvince('#guardian_province_id', '#guardian_regency_id', '#guardian_district_id');
		initRegency('#guardian_regency_id', '#guardian_district_id');
	</script>
@endpush