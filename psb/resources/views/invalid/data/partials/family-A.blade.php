<div class="row">
    {{-- Dynamic Form --}}
    @if (getInputVisibility($settings, 37))
        <div class="col-xl-6 col-lg-6 col-md-6 col-12">
            <div class="form-group">
                <label for="father_fullname">
                    {{ getInputLabel($settings, 37) }}
                </label>
                <input
                    type="text"
                    name="father_fullname"
                    value="{{ $family->father_fullname }}"
                    id="father_fullname"
                    class="form-control @error('father_fullname') is-invalid @enderror"
                    spellcheck="false"
                >
                @error('father_fullname')
                    <span class="invalid-feedback" role="alert">
                        {{ $message }}
                    </span>
                @enderror
            </div>
        </div>
    @endif

    {{-- Dynamic Form --}}
    @if (getInputVisibility($settings, 38))
        <div class="col-xl-6 col-lg-6 col-md-6 col-12">
            <div class="form-group">
                <label for="father_religion">
                    {{ getInputLabel($settings, 38) }}
                </label>
                <select
                    name="father_religion"
                    id="father_religion"
                    class="form-control @error('father_religion') is-invalid @enderror"
                >
                    <option value="" title="Select" selected>Select</option>
                    <option {{ $family->father_religion == 'islam' ? 'selected' : '' }} value="islam">Islam</option>
                    <option {{ $family->father_religion == 'kristen' ? 'selected' : '' }} value="kristen">Kristen</option>
                    <option {{ $family->father_religion == 'katolik' ? 'selected' : '' }} value="katolik">Katolik</option>
                    <option {{ $family->father_religion == 'hindu' ? 'selected' : '' }} value="hindu">Hindu</option>
                    <option {{ $family->father_religion == 'buddha' ? 'selected' : '' }} value="buddha">Buddha</option>
                    <option {{ $family->father_religion == 'konghucu' ? 'selected' : '' }} value="konghucu">Konghucu</option>
                </select>
                @error('father_religion')
                    <span class="invalid-feedback" role="alert">
                        {{ $message }}
                    </span>
                @enderror
            </div>
        </div>
    @endif

    {{-- Dynamic Form --}}
    @if (getInputVisibility($settings, 39))
        <div class="col-xl-6 col-lg-6 col-md-6 col-12">
            <div class="form-group">
                <label for="father_nationality">
                    {{ getInputLabel($settings, 39) }}
                </label>
                <input
                    type="text"
                    name="father_nationality"
                    value="{{ $family->father_nationality }}"
                    id="father_nationality"
                    class="form-control @error('father_nationality') is-invalid @enderror"
                    spellcheck="false"
                >
                @error('father_nationality')
                    <span class="invalid-feedback" role="alert">
                        {{ $message }}
                    </span>
                @enderror
            </div>
        </div>
    @endif

    {{-- Dynamic Form --}}
    @if (getInputVisibility($settings, 40))
        <div class="col-xl-6 col-lg-6 col-md-6 col-12">
            <div class="form-group">
                <label for="father_last_education">
                    {{ getInputLabel($settings, 40) }}
                </label>
                <select
                    name="father_last_education"
                    id="father_last_education"
                    class="form-control @error('father_last_education') is-invalid @enderror"
                >
                    <option value="" title="Select" selected>Select</option>
                    <option {{ $family->father_last_education == 'tidak sekolah' ? 'selected' : '' }} value="tidak sekolah">Tidak Sekolah</option>
                    <option {{ $family->father_last_education == 'sd' ? 'selected' : '' }} value="sd">SD</option>
                    <option {{ $family->father_last_education == 'smp' ? 'selected' : '' }} value="smp">SMP</option>
                    <option {{ $family->father_last_education == 'sma' ? 'selected' : '' }} value="sma">SMA</option>
                    <option {{ $family->father_last_education == 'diploma' ? 'selected' : '' }} value="diploma">Diploma</option>
                    <option {{ $family->father_last_education == 's1' ? 'selected' : '' }} value="s1">S1</option>
                    <option {{ $family->father_last_education == 's2' ? 'selected' : '' }} value="s2">S2</option>
                    <option {{ $family->father_last_education == 's3' ? 'selected' : '' }} value="s3">S3</option>
                </select>
                @error('father_last_education')
                    <span class="invalid-feedback" role="alert">
                        {{ $message }}
                    </span>
                @enderror
            </div>
        </div>
    @endif

    {{-- Dynamic Form --}}
    @if (getInputVisibility($settings, 41))
        <div class="col-xl-6 col-lg-6 col-md-6 col-12">
            <div class="form-group">
                <label for="father_phone">
                    {{ getInputLabel($settings, 41) }}
                </label>
                <div class="input-group tbr_fix_ig">
                    <div class="input-group-prepend">62</div>
                    <input
                        type="number"
                        min="1"
                        name="father_phone"
                        value="{{ $family->father_phone }}"
                        id="father_phone"
                        class="form-control @error('father_phone') is-invalid @enderror"
                        spellcheck="false"
                    >
                </div>
                @error('father_phone')
                    <span class="invalid-feedback" role="alert">
                        {{ $message }}
                    </span>
                @enderror
            </div>
        </div>
    @endif

    {{-- Dynamic Form --}}
    @if (getInputVisibility($settings, 42))
        <div class="col-xl-6 col-lg-6 col-md-6 col-12">
            <div class="form-group">
                <label for="father_whatsapp">
                    {{ getInputLabel($settings, 42) }}
                </label>
                <div class="input-group tbr_fix_ig">
                    <div class="input-group-prepend">62</div>
                    <input
                        type="number"
                        min="1"
                        name="father_whatsapp"
                        value="{{ $family->father_whatsapp }}"
                        id="father_whatsapp"
                        class="form-control @error('father_whatsapp') is-invalid @enderror"
                        spellcheck="false"
                    >
                </div>
                @error('father_whatsapp')
                    <span class="invalid-feedback" role="alert">
                        {{ $message }}
                    </span>
                @enderror
            </div>
        </div>
    @endif

    {{-- Dynamic Form --}}
    @if (getInputVisibility($settings, 43))
        <div class="col-xl-6 col-lg-6 col-md-6 col-12">
            <div class="form-group">
                <label for="father_job">
                    {{ getInputLabel($settings, 43) }}
                </label>
                <input
                    type="text"
                    name="father_job"
                    value="{{ $family->father_job }}"
                    id="father_job"
                    class="form-control @error('father_job') is-invalid @enderror"
                    spellcheck="false"
                >
                @error('father_job')
                    <span class="invalid-feedback" role="alert">
                        {{ $message }}
                    </span>
                @enderror
            </div>
        </div>
    @endif
</div>

@if (lineVisible($settings, 37, 43) && lineVisible($settings, 44, 50))
    <hr class="tbr_divider">
@endif

<div class="row">
    {{-- Dynamic Form --}}
    @if (getInputVisibility($settings, 44))
        <div class="col-xl-6 col-lg-6 col-md-6 col-12">
            <div class="form-group">
                <label for="mother_fullname">
                    {{ getInputLabel($settings, 44) }}
                </label>
                <input
                    type="text"
                    name="mother_fullname"
                    value="{{ $family->mother_fullname }}"
                    id="mother_fullname"
                    class="form-control @error('mother_fullname') is-invalid @enderror"
                    spellcheck="false"
                >
                @error('mother_fullname')
                    <span class="invalid-feedback" role="alert">
                        {{ $message }}
                    </span>
                @enderror
            </div>
        </div>
    @endif

    {{-- Dynamic Form --}}
    @if (getInputVisibility($settings, 45))
        <div class="col-xl-6 col-lg-6 col-md-6 col-12">
            <div class="form-group">
                <label for="mother_religion">
                    {{ getInputLabel($settings, 45) }}
                </label>
                <select
                    name="mother_religion"
                    id="mother_religion"
                    class="form-control @error('mother_religion') is-invalid @enderror"
                >
                    <option value="" title="Select" selected>Select</option>
                    <option {{ $family->mother_religion == 'islam' ? 'selected' : '' }} value="islam">Islam</option>
                    <option {{ $family->mother_religion == 'kristen' ? 'selected' : '' }} value="kristen">Kristen</option>
                    <option {{ $family->mother_religion == 'katolik' ? 'selected' : '' }} value="katolik">Katolik</option>
                    <option {{ $family->mother_religion == 'hindu' ? 'selected' : '' }} value="hindu">Hindu</option>
                    <option {{ $family->mother_religion == 'buddha' ? 'selected' : '' }} value="buddha">Buddha</option>
                    <option {{ $family->mother_religion == 'konghucu' ? 'selected' : '' }} value="konghucu">Konghucu</option>
                </select>
                @error('mother_religion')
                    <span class="invalid-feedback" role="alert">
                        {{ $message }}
                    </span>
                @enderror
            </div>
        </div>
    @endif

    {{-- Dynamic Form --}}
    @if (getInputVisibility($settings, 46))
        <div class="col-xl-6 col-lg-6 col-md-6 col-12">
            <div class="form-group">
                <label for="mother_nationality">
                    {{ getInputLabel($settings, 46) }}
                </label>
                <input
                    type="text"
                    name="mother_nationality"
                    value="{{ $family->mother_nationality }}"
                    id="mother_nationality"
                    class="form-control @error('mother_nationality') is-invalid @enderror"
                    spellcheck="false"
                >
                @error('mother_nationality')
                    <span class="invalid-feedback" role="alert">
                        {{ $message }}
                    </span>
                @enderror
            </div>
        </div>
    @endif

    {{-- Dynamic Form --}}
    @if (getInputVisibility($settings, 47))
        <div class="col-xl-6 col-lg-6 col-md-6 col-12">
            <div class="form-group">
                <label for="mother_last_education">
                    {{ getInputLabel($settings, 47) }}
                </label>
                <select
                    name="mother_last_education"
                    id="mother_last_education"
                    class="form-control @error('mother_last_education') is-invalid @enderror"
                >
                    <option value="" title="Select" selected>Select</option>
                    <option {{ $family->mother_last_education == 'tidak sekolah' ? 'selected' : '' }} value="tidak sekolah">Tidak Sekolah</option>
                    <option {{ $family->mother_last_education == 'sd' ? 'selected' : '' }} value="sd">SD</option>
                    <option {{ $family->mother_last_education == 'smp' ? 'selected' : '' }} value="smp">SMP</option>
                    <option {{ $family->mother_last_education == 'sma' ? 'selected' : '' }} value="sma">SMA</option>
                    <option {{ $family->mother_last_education == 'diploma' ? 'selected' : '' }} value="diploma">Diploma</option>
                    <option {{ $family->mother_last_education == 's1' ? 'selected' : '' }} value="s1">S1</option>
                    <option {{ $family->mother_last_education == 's2' ? 'selected' : '' }} value="s2">S2</option>
                    <option {{ $family->mother_last_education == 's3' ? 'selected' : '' }} value="s3">S3</option>
                </select>
                @error('mother_last_education')
                    <span class="invalid-feedback" role="alert">
                        {{ $message }}
                    </span>
                @enderror
            </div>
        </div>
    @endif

    {{-- Dynamic Form --}}
    @if (getInputVisibility($settings, 48))
        <div class="col-xl-6 col-lg-6 col-md-6 col-12">
            <div class="form-group">
                <label for="mother_phone">
                    {{ getInputLabel($settings, 48) }}
                </label>
                <div class="input-group tbr_fix_ig">
                    <div class="input-group-prepend">62</div>
                    <input
                        type="number"
                        min="1"
                        name="mother_phone"
                        value="{{ $family->mother_phone }}"
                        id="mother_phone"
                        class="form-control @error('mother_phone') is-invalid @enderror"
                        spellcheck="false"
                    >
                </div>
                @error('mother_phone')
                    <span class="invalid-feedback" role="alert">
                        {{ $message }}
                    </span>
                @enderror
            </div>
        </div>
    @endif

    {{-- Dynamic Form --}}
    @if (getInputVisibility($settings, 49))
        <div class="col-xl-6 col-lg-6 col-md-6 col-12">
            <div class="form-group">
                <label for="mother_whatsapp">
                    {{ getInputLabel($settings, 49) }}
                </label>
                <div class="input-group tbr_fix_ig">
                    <div class="input-group-prepend">62</div>
                    <input
                        type="number"
                        min="1"
                        name="mother_whatsapp"
                        value="{{ $family->mother_whatsapp }}"
                        id="mother_whatsapp"
                        class="form-control @error('mother_whatsapp') is-invalid @enderror"
                        spellcheck="false"
                    >
                </div>
                @error('mother_whatsapp')
                    <span class="invalid-feedback" role="alert">
                        {{ $message }}
                    </span>
                @enderror
            </div>
        </div>
    @endif

    {{-- Dynamic Form --}}
    @if (getInputVisibility($settings, 50))
        <div class="col-xl-6 col-lg-6 col-md-6 col-12">
            <div class="form-group">
                <label for="mother_job">
                    {{ getInputLabel($settings, 50) }}
                </label>
                <input
                    type="text"
                    name="mother_job"
                    value="{{ $family->mother_job }}"
                    id="mother_job"
                    class="form-control @error('mother_job') is-invalid @enderror"
                    spellcheck="false"
                >
                @error('mother_job')
                    <span class="invalid-feedback" role="alert">
                        {{ $message }}
                    </span>
                @enderror
            </div>
        </div>
    @endif
</div>