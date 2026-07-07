{{-- Dynamic Form --}}
@if (getInputVisibility($settings, 62))
    <div class="row">
        <div class="col-xl-6 col-lg-6 col-md-6 col-12">
            <div class="form-group">
                <label for="guardian_province_id">Provinsi</label>
                <select
                    name="guardian_province_id"
                    id="guardian_province_id"
                    class="form-control @error('guardian_province_id') is-invalid @enderror"
                >
                    <option value="" title="Select" selected>Select</option>
                    @foreach ($provinces as $province)
                        <option value="{{ $province->id }}" {{ $guardian->guardian_province_id == $province->id ? 'selected' : '' }} >{{ $province->name }}</option>
                    @endforeach
                </select>
                @error('guardian_province_id')
                    <span class="invalid-feedback" role="alert">
                        {{ $message }}
                    </span>
                @enderror
            </div>
        </div>

        <div class="col-xl-6 col-lg-6 col-md-6 col-12">
            <div class="form-group">
                <label for="guardian_regency_id">Kabupaten</label>
                <select
                    name="guardian_regency_id"
                    id="guardian_regency_id"
                    class="form-control @error('guardian_regency_id') is-invalid @enderror"
                >
                    <option value="" title="Select" selected>Select</option>
                    @foreach ($regencies as $regency)
                        <option value="{{ $regency->id }}" {{ $guardian->guardian_regency_id == $regency->id ? 'selected' : '' }}>{{ $regency->name }}</option>
                    @endforeach
                </select>
                @error('guardian_regency_id')
                    <span class="invalid-feedback" role="alert">
                        {{ $message }}
                    </span>
                @enderror
            </div>
        </div>

        <div class="col-xl-6 col-lg-6 col-md-6 col-12">
            <div class="form-group">
                <label for="guardian_district_id">Kecamatan</label>
                <select
                    name="guardian_district_id"
                    id="guardian_district_id"
                    class="form-control @error('guardian_district_id') is-invalid @enderror"
                >
                    <option value="" title="Select" selected>Select</option>
                    @foreach ($districts as $district)
                        <option value="{{ $district->id }}" {{ $guardian->guardian_district_id == $district->id ? 'selected' : '' }}>{{ $district->name }}</option>
                    @endforeach
                </select>
                @error('guardian_district_id')
                    <span class="invalid-feedback" role="alert">
                        {{ $message }}
                    </span>
                @enderror
            </div>
        </div>

        <div class="col-xl-6 col-lg-6 col-md-6 col-12">
            <div class="form-group">
                <label for="guardian_village">Kelurahan</label>
                <input
                    type="text"
                    name="guardian_village"
                    value="{{ $guardian->guardian_village }}"
                    id="guardian_village"
                    class="form-control @error('guardian_village') is-invalid @enderror"
                    spellcheck="false"
                >
                @error('guardian_village')
                    <span class="invalid-feedback" role="alert">
                        {{ $message }}
                    </span>
                @enderror
            </div>
        </div>

        <div class="col-xl-4 col-lg-4 col-md-4 col-12">
            <div class="form-group">
                <label for="guardian_street">Jalan</label>
                <input
                    type="text"
                    name="guardian_street"
                    value="{{ $guardian->guardian_street }}"
                    id="guardian_street"
                    class="form-control @error('guardian_street') is-invalid @enderror"
                    spellcheck="false"
                >
                @error('guardian_street')
                    <span class="invalid-feedback" role="alert">
                        {{ $message }}
                    </span>
                @enderror
            </div>
        </div>

        <div class="col-xl-2 col-lg-2 col-md-2 col-12">
            <div class="form-group">
                <label for="guardian_rt">RT</label>
                <input
                    type="text"
                    name="guardian_rt"
                    value="{{ $guardian->guardian_rt }}"
                    id="guardian_rt"
                    class="form-control @error('guardian_rt') is-invalid @enderror"
                    spellcheck="false"
                >
                @error('guardian_rt')
                    <span class="invalid-feedback" role="alert">
                        {{ $message }}
                    </span>
                @enderror
            </div>
        </div>

        <div class="col-xl-2 col-lg-2 col-md-2 col-12">
            <div class="form-group">
                <label for="guardian_rw">RW</label>
                <input
                    type="text"
                    name="guardian_rw"
                    value="{{ $guardian->guardian_rw }}"
                    id="guardian_rw"
                    class="form-control @error('guardian_rw') is-invalid @enderror"
                    spellcheck="false"
                >
                @error('guardian_rw')
                    <span class="invalid-feedback" role="alert">
                        {{ $message }}
                    </span>
                @enderror
            </div>
        </div>

        <div class="col-xl-4 col-lg-4 col-md-4 col-12">
            <div class="form-group">
                <label for="guardian_sub_village">Dusun</label>
                <input
                    type="text"
                    name="guardian_sub_village"
                    value="{{ $guardian->guardian_sub_village }}"
                    id="guardian_sub_village"
                    class="form-control @error('guardian_sub_village') is-invalid @enderror"
                    spellcheck="false"
                >
                @error('guardian_sub_village')
                    <span class="invalid-feedback" role="alert">
                        {{ $message }}
                    </span>
                @enderror
            </div>
        </div>
    </div>
@endif