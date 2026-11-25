<div class="row">
    {{-- Dynamic Form --}}
    @if (getInputVisibility($settings, 54))
        <div class="col-xl-6 col-lg-6 col-md-6 col-12">
            <div class="form-group">
                <label for="guardian_fullname">
                    {{ getInputLabel($settings, 54) }}
                </label>
                <input
                    type="text"
                    name="guardian_fullname"
                    value="{{ $guardian->guardian_fullname }}"
                    id="guardian_fullname"
                    class="form-control @error('guardian_fullname') is-invalid @enderror"
                    spellcheck="false"
                >
                @error('guardian_fullname')
                    <span class="invalid-feedback" role="alert">
                        {{ $message }}
                    </span>
                @enderror
            </div>
        </div>
    @endif

    {{-- Dynamic Form --}}
    @if (getInputVisibility($settings, 55))
        <div class="col-xl-6 col-lg-6 col-md-6 col-12">
            <div class="form-group">
                <label for="guardian_religion">
                    {{ getInputLabel($settings, 55) }}
                </label>
                <select
                    name="guardian_religion"
                    id="guardian_religion"
                    class="form-control @error('guardian_religion') is-invalid @enderror"
                >
                    <option value="" title="Select" selected>Select</option>
                    <option {{ $guardian->guardian_religion == 'islam' ? 'selected' : '' }} value="islam">Islam</option>
                    <option {{ $guardian->guardian_religion == 'kristen' ? 'selected' : '' }} value="kristen">Kristen</option>
                    <option {{ $guardian->guardian_religion == 'katolik' ? 'selected' : '' }} value="katolik">Katolik</option>
                    <option {{ $guardian->guardian_religion == 'hindu' ? 'selected' : '' }} value="hindu">Hindu</option>
                    <option {{ $guardian->guardian_religion == 'buddha' ? 'selected' : '' }} value="buddha">Buddha</option>
                    <option {{ $guardian->guardian_religion == 'konghucu' ? 'selected' : '' }} value="konghucu">Konghucu</option>
                </select>
                @error('guardian_religion')
                    <span class="invalid-feedback" role="alert">
                        {{ $message }}
                    </span>
                @enderror
            </div>
        </div>
    @endif

    {{-- Dynamic Form --}}
    @if (getInputVisibility($settings, 56))
        <div class="col-xl-6 col-lg-6 col-md-6 col-12">
            <div class="form-group">
                <label for="guardian_nationality">
                    {{ getInputLabel($settings, 56) }}
                </label>
                <input
                    type="text"
                    name="guardian_nationality"
                    value="{{ $guardian->guardian_nationality }}"
                    id="guardian_nationality"
                    class="form-control @error('guardian_nationality') is-invalid @enderror"
                    spellcheck="false"
                >
                @error('guardian_nationality')
                    <span class="invalid-feedback" role="alert">
                        {{ $message }}
                    </span>
                @enderror
            </div>
        </div>
    @endif

    {{-- Dynamic Form --}}
    @if (getInputVisibility($settings, 57))
        <div class="col-xl-6 col-lg-6 col-md-6 col-12">
            <div class="form-group">
                <label for="guardian_last_education">
                    {{ getInputLabel($settings, 57) }}
                </label>
                <select
                    name="guardian_last_education"
                    id="guardian_last_education"
                    class="form-control @error('guardian_last_education') is-invalid @enderror"
                >
                    <option value="" title="Select" selected>Select</option>
                    <option {{ $guardian->guardian_last_education == 'tidak sekolah' ? 'selected' : '' }} value="tidak sekolah">Tidak Sekolah</option>
                    <option {{ $guardian->guardian_last_education == 'sd' ? 'selected' : '' }} value="sd">SD</option>
                    <option {{ $guardian->guardian_last_education == 'smp' ? 'selected' : '' }} value="smp">SMP</option>
                    <option {{ $guardian->guardian_last_education == 'sma' ? 'selected' : '' }} value="sma">SMA</option>
                    <option {{ $guardian->guardian_last_education == 'diploma' ? 'selected' : '' }} value="diploma">Diploma</option>
                    <option {{ $guardian->guardian_last_education == 's1' ? 'selected' : '' }} value="s1">S1</option>
                    <option {{ $guardian->guardian_last_education == 's2' ? 'selected' : '' }} value="s2">S2</option>
                    <option {{ $guardian->guardian_last_education == 's3' ? 'selected' : '' }} value="s3">S3</option>
                </select>
                @error('guardian_last_education')
                    <span class="invalid-feedback" role="alert">
                        {{ $message }}
                    </span>
                @enderror
            </div>
        </div>
    @endif

    {{-- Dynamic Form --}}
    @if (getInputVisibility($settings, 58))
        <div class="col-xl-6 col-lg-6 col-md-6 col-12">
            <div class="form-group">
                <label for="guardian_phone">
                    {{ getInputLabel($settings, 58) }}
                </label>
                <div class="input-group tbr_fix_ig">
                    <div class="input-group-prepend">62</div>
                    <input
                        type="number"
                        min="1"
                        name="guardian_phone"
                        value="{{ $guardian->guardian_phone }}"
                        id="guardian_phone"
                        class="form-control @error('guardian_phone') is-invalid @enderror"
                        spellcheck="false"
                    >
                </div>
                @error('guardian_phone')
                    <span class="invalid-feedback" role="alert">
                        {{ $message }}
                    </span>
                @enderror
            </div>
        </div>
    @endif

    {{-- Dynamic Form --}}
    @if (getInputVisibility($settings, 59))
        <div class="col-xl-6 col-lg-6 col-md-6 col-12">
            <div class="form-group">
                <label for="guardian_whatsapp">
                    {{ getInputLabel($settings, 59) }}
                </label>
                <div class="input-group tbr_fix_ig">
                    <div class="input-group-prepend">62</div>
                    <input
                        type="number"
                        min="1"
                        name="guardian_whatsapp"
                        value="{{ $guardian->guardian_whatsapp }}"
                        id="guardian_whatsapp"
                        class="form-control @error('guardian_whatsapp') is-invalid @enderror"
                        spellcheck="false"
                    >
                </div>
                @error('guardian_whatsapp')
                    <span class="invalid-feedback" role="alert">
                        {{ $message }}
                    </span>
                @enderror
            </div>
        </div>
    @endif

    {{-- Dynamic Form --}}
    @if (getInputVisibility($settings, 60))
        <div class="col-xl-6 col-lg-6 col-md-6 col-12">
            <div class="form-group">
                <label for="guardian_job">
                    {{ getInputLabel($settings, 60) }}
                </label>
                <input
                    type="text"
                    name="guardian_job"
                    value="{{ $guardian->guardian_job }}"
                    id="guardian_job"
                    class="form-control @error('guardian_job') is-invalid @enderror"
                    spellcheck="false"
                >
                @error('guardian_job')
                    <span class="invalid-feedback" role="alert">
                        {{ $message }}
                    </span>
                @enderror
            </div>
        </div>
    @endif
</div>