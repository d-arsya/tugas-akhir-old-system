{{-- Dynamic Form --}}
@if (getInputVisibility($settings, 52))
    <div class="row">
        <div class="col-xl-6 col-lg-6 col-md-6 col-12">
            <div class="form-group">
                <label for="family_province_id">Provinsi</label>
                <select
                    name="family_province_id"
                    id="family_province_id"
                    class="form-control @error('family_province_id') is-invalid @enderror"
                >
                    <option value="" title="Select" selected>Select</option>
                    @foreach ($provinces as $province)
                        <option value="{{ $province->id }}" {{ $family->family_province_id == $province->id ? 'selected' : '' }}>{{ $province->name }}</option>
                    @endforeach
                </select>
                @error('family_province_id')
                    <span class="invalid-feedback" role="alert">
                        {{ $message }}
                    </span>
                @enderror
            </div>
        </div>

        <div class="col-xl-6 col-lg-6 col-md-6 col-12">
            <div class="form-group">
                <label for="family_regency_id">Kabupaten</label>
                <select
                    name="family_regency_id"
                    id="family_regency_id"
                    class="form-control @error('family_regency_id') is-invalid @enderror"
                >
                    <option value="" title="Select" selected>Select</option>
                    @foreach ($regencies as $regency)
                        <option value="{{ $regency->id }}" {{ $family->family_regency_id == $regency->id ? 'selected' : '' }}>{{ $regency->name }}</option>
                    @endforeach
                </select>
                @error('family_regency_id')
                    <span class="invalid-feedback" role="alert">
                        {{ $message }}
                    </span>
                @enderror
            </div>
        </div>

        <div class="col-xl-6 col-lg-6 col-md-6 col-12">
            <div class="form-group">
                <label for="family_district_id">Kecamatan</label>
                <select
                    name="family_district_id"
                    id="family_district_id"
                    class="form-control @error('family_district_id') is-invalid @enderror"
                >
                    <option value="" title="Select" selected>Select</option>
                    @foreach ($districts as $district)
                        <option value="{{ $district->id }}" {{ $family->family_district_id == $district->id ? 'selected' : '' }}>{{ $district->name }}</option>
                    @endforeach
                </select>
                @error('family_district_id')
                    <span class="invalid-feedback" role="alert">
                        {{ $message }}
                    </span>
                @enderror
            </div>
        </div>

        <div class="col-xl-6 col-lg-6 col-md-6 col-12">
            <div class="form-group">
                <label for="family_village">Kelurahan</label>
                <input
                    type="text"
                    name="family_village"
                    value="{{ $family->family_village }}"
                    id="family_village"
                    class="form-control @error('family_village') is-invalid @enderror"
                    spellcheck="false"
                >
                @error('family_village')
                    <span class="invalid-feedback" role="alert">
                        {{ $message }}
                    </span>
                @enderror
            </div>
        </div>

        <div class="col-xl-4 col-lg-4 col-md-4 col-12">
            <div class="form-group">
                <label for="family_street">Jalan</label>
                <input
                    type="text"
                    name="family_street"
                    value="{{ $family->family_street }}"
                    id="family_street"
                    class="form-control @error('family_street') is-invalid @enderror"
                    spellcheck="false"
                >
                @error('family_street')
                    <span class="invalid-feedback" role="alert">
                        {{ $message }}
                    </span>
                @enderror
            </div>
        </div>

        <div class="col-xl-2 col-lg-2 col-md-2 col-12">
            <div class="form-group">
                <label for="family_rt">RT</label>
                <input
                    type="text"
                    name="family_rt"
                    value="{{ $family->family_rt }}"
                    id="family_rt"
                    class="form-control @error('family_rt') is-invalid @enderror"
                    spellcheck="false"
                >
                @error('family_rt')
                    <span class="invalid-feedback" role="alert">
                        {{ $message }}
                    </span>
                @enderror
            </div>
        </div>

        <div class="col-xl-2 col-lg-2 col-md-2 col-12">
            <div class="form-group">
                <label for="family_rw">RW</label>
                <input
                    type="text"
                    name="family_rw"
                    value="{{ $family->family_rw }}"
                    id="family_rw"
                    class="form-control @error('family_rw') is-invalid @enderror"
                    spellcheck="false"
                >
                @error('family_rw')
                    <span class="invalid-feedback" role="alert">
                        {{ $message }}
                    </span>
                @enderror
            </div>
        </div>

        <div class="col-xl-4 col-lg-4 col-md-4 col-12">
            <div class="form-group">
                <label for="family_sub_village">Dusun</label>
                <input
                    type="text"
                    name="family_sub_village"
                    value="{{ $family->family_sub_village }}"
                    id="family_sub_village"
                    class="form-control @error('family_sub_village') is-invalid @enderror"
                    spellcheck="false"
                >
                @error('family_sub_village')
                    <span class="invalid-feedback" role="alert">
                        {{ $message }}
                    </span>
                @enderror
            </div>
        </div>
    </div>
@endif