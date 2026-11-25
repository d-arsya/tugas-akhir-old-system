<div class="row no-gutters justify-content-center">
    <div class="col-12">
        <div class="text-left">
            <p class="mb-2">Minat bakat yang dimiliki</p>
        </div>
        <div class="form-group">
            <textarea
                class="summernote d-none"
                id="alumni_talent"
                name="alumni_talent"
            >{{ $alumni->alumni_talent }}</textarea>
            @error('alumni_talent')
                <span class="invalid-feedback" role="alert">
                    {{ $message }}
                </span>
            @enderror
        </div>
    </div>
</div>

<hr class="tbr_divider_solid">

<div class="row no-gutters justify-content-center">
    <div class="col-12">
        <div class="text-left">
            <p class="mb-2">Studi lanjutan atau jurusan</p>
        </div>
        <div class="form-group">
            <textarea
                class="summernote d-none"
                id="advanced_study"
                name="advanced_study"
            >{{ $alumni->advanced_study }}</textarea>
            @error('advanced_study')
                <span class="invalid-feedback" role="alert">
                    {{ $message }}
                </span>
            @enderror
        </div>
    </div>
</div>

<hr class="tbr_divider_solid">

<div class="row no-gutters justify-content-center">
    <div class="col-12">
        <div class="text-left">
            <p class="mb-2">Profesi atau aktivitas kegiatan</p>
        </div>
        <div class="form-group">
            <textarea
                class="summernote d-none"
                id="profession"
                name="profession"
            >{{ $alumni->profession }}</textarea>
            @error('profession')
                <span class="invalid-feedback" role="alert">
                    {{ $message }}
                </span>
            @enderror
        </div>
    </div>
</div>

<hr class="tbr_divider_solid">

<div class="form-group">
    <label class="control-label text-lg-right d-flex m-0" for="marriage_status">
        Status Menikah
        <span class="help-block ml-2">required</span>
    </label>
    <div class="mt-2">
        <div class="custom-control custom-radio custom-control-inline mr-4">
            <input type="radio" id="married" name="marriage_status" class="custom-control-input" value="married" {{ $alumni->marriage_status == 'married' ? 'checked' : '' }}>
            <label class="custom-control-label" for="married">Sudah Menikah</label>
        </div>
        <div class="custom-control custom-radio custom-control-inline">
            <input type="radio" id="single" name="marriage_status" class="custom-control-input" value="single" {{ $alumni->marriage_status == 'single' ? 'checked' : '' }}>
            <label class="custom-control-label" for="single">Belum Menikah</label>
        </div>
    </div>
    @error('marriage_status')
        <span class="invalid-feedback" role="alert">
            {{ $message }}
        </span>
    @enderror
</div>

<div class="form-group">
    <label class="control-label text-lg-right d-flex m-0" for="alumni_phone">
        Nomor Telepon
        <span class="help-block ml-2">required</span>
    </label>
    <div class="input-group tbr_fix_ig">
        <div class="input-group-prepend tbr_text-grey">62</div>
        <input
            type="number"
            min="1"
            name="alumni_phone"
            id="alumni_phone"
            class="form-control @error('alumni_phone') is-invalid @enderror"
            spellcheck="false"
            value="{{ $alumni->alumni_phone }}"
            onkeypress="return isNumberKey(event)"
        >
        @error('alumni_phone')
            <span class="invalid-feedback" role="alert">
                {{ $message }}
            </span>
        @enderror
    </div>
</div>

<div class="form-group">
    <label class="control-label text-lg-right d-flex m-0" for="alumni_email">
        Email
        <span class="help-block ml-2">optional</span>
    </label>
    <input
        type="text"
        name="alumni_email"
        id="alumni_email"
        class="form-control @error('alumni_email') is-invalid @enderror"
        autocomplete="off"
        value="{{ $alumni->alumni_email }}"
        spellcheck="false"
    >
    @error('alumni_email')
        <span class="invalid-feedback" role="alert">
            {{ $message }}
        </span>
    @enderror
</div>

<div class="form-group mb-2">
    <label class="control-label text-lg-right d-flex m-0" for="alumni_province_id">
        Alamat
        <span class="help-block ml-2">optional</span>
    </label>
</div>

<div class="form-group mb-2">
    <select
        name="alumni_province_id"
        id="alumni_province_id"
        class="form-control @error('alumni_province_id') is-invalid @enderror"
        data-plugin-selectTwo
    >
        <option value="" title="Select" selected>Provinsi</option>
        @foreach ($provinces as $province)
            <option
                value="{{ $province->id }}"
                {{ $alumni->alumni_province_id == $province->id ? 'selected' : '' }}
            >
                {{ $province->name }}
            </option>
        @endforeach
    </select>
    @error('alumni_province_id')
        <span class="invalid-feedback" role="alert">
            {{ $message }}
        </span>
    @enderror
</div>

<div class="form-group mb-2">
    <select
        name="alumni_regency_id"
        id="alumni_regency_id"
        class="form-control @error('alumni_regency_id') is-invalid @enderror"
        data-plugin-selectTwo
    >
        <option value="" title="Select" selected>Kabupaten</option>
        @foreach ($alumni_regencies as $alumni_regency)
            <option
                value="{{ $alumni_regency->id }}"
                {{ $alumni->alumni_regency_id == $alumni_regency->id ? 'selected' : '' }}
            >
                {{ $alumni_regency->name }}
            </option>
        @endforeach
    </select>
    @error('alumni_regency_id')
        <span class="invalid-feedback" role="alert">
            {{ $message }}
        </span>
    @enderror
</div>

<div class="form-group mb-2">
    <select
        name="alumni_district_id"
        id="alumni_district_id"
        class="form-control @error('alumni_district_id') is-invalid @enderror"
        data-plugin-selectTwo
    >
        <option value="" title="Select" selected>Kecamatan</option>
        @foreach ($alumni_districts as $alumni_district)
            <option
                value="{{ $alumni_district->id }}"
                {{ $alumni->alumni_district_id == $alumni_district->id ? 'selected' : '' }}
            >
                {{ $alumni_district->name }}
            </option>
        @endforeach
    </select>
    @error('alumni_district_id')
        <span class="invalid-feedback" role="alert">
            {{ $message }}
        </span>
    @enderror
</div>

<div class="form-group mb-2">
    <input
        type="text"
        name="alumni_village"
        id="alumni_village"
        class="form-control @error('alumni_village') is-invalid @enderror"
        autocomplete="off"
        spellcheck="false"
        placeholder="Kelurahan"
        value="{{ $alumni->alumni_village }}"
    >
    @error('alumni_village')
        <span class="invalid-feedback" role="alert">
            {{ $message }}
        </span>
    @enderror
</div>

<div class="row">
    <div class="col-md-6">
        <div class="form-group mb-2">
            <input
                type="text"
                name="alumni_street"
                id="alumni_street"
                class="form-control @error('alumni_street') is-invalid @enderror"
                autocomplete="off"
                spellcheck="false"
                placeholder="Jalan"
                value="{{ $alumni->alumni_street }}"
            >
            @error('alumni_street')
                <span class="invalid-feedback" role="alert">
                    {{ $message }}
                </span>
            @enderror
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group mb-2">
            <input
                type="text"
                name="alumni_rt"
                id="alumni_rt"
                class="form-control @error('alumni_rt') is-invalid @enderror"
                autocomplete="off"
                spellcheck="false"
                placeholder="RT"
                value="{{ $alumni->alumni_rt }}"
            >
            @error('alumni_rt')
                <span class="invalid-feedback" role="alert">
                    {{ $message }}
                </span>
            @enderror
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group mb-2">
            <input
                type="text"
                name="alumni_rw"
                id="alumni_rw"
                class="form-control @error('alumni_rw') is-invalid @enderror"
                autocomplete="off"
                spellcheck="false"
                placeholder="RW"
                value="{{ $alumni->alumni_rw }}"
            >
            @error('alumni_rw')
                <span class="invalid-feedback" role="alert">
                    {{ $message }}
                </span>
            @enderror
        </div>
    </div>
</div>

<div class="form-group">
    <input
        type="text"
        name="alumni_sub_village"
        id="alumni_sub_village"
        class="form-control @error('alumni_sub_village') is-invalid @enderror"
        autocomplete="off"
        spellcheck="false"
        placeholder="Dusun"
        value="{{ $alumni->alumni_sub_village }}"
    >
    @error('alumni_sub_village')
        <span class="invalid-feedback" role="alert">
            {{ $message }}
        </span>
    @enderror
</div>

@push('script')
    <script>
        initProvince('#alumni_province_id', '#alumni_regency_id', '#alumni_district_id');
        initRegency('#alumni_regency_id', '#alumni_district_id');
    </script>
@endpush