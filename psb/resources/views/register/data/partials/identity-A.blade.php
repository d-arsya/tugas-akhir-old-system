<div class="row">
    {{-- Dynamic Form --}}
    @if (getInputVisibility($settings, 23))
        <div class="col-xl-6 col-lg-6 col-md-6 col-12">
            <div class="form-group">
                <label for="weight">
                    {{ getInputLabel($settings, 23) }}
                </label>
                <div class="row">
                    <div class="col-xl-6 col-lg-6 col-md-6 col-6 mb-2">
                        <input
                            type="number"
                            min="1"
                            name="weight"
                            value="{{ $identity->weight }}"
                            id="weight"
                            class="form-control @error('weight') is-invalid @enderror"
                            spellcheck="false"
                            placeholder="Kg"
                        >
                    </div>
                    <div class="col-xl-6 col-lg-6 col-md-6 col-6 mb-2">
                        <input
                            type="number"
                            min="1"
                            name="height"
                            value="{{ $identity->height }}"
                            id="height"
                            class="form-control @error('height') is-invalid @enderror"
                            spellcheck="false"
                            placeholder="Cm"
                        >
                    </div>
                </div>
                @if ($errors->has('weight'))
                    <span class="invalid-feedback" role="alert">
                        {{ $errors->first('weight')}}
                    </span>
                @elseif ($errors->has('height'))
                    <span class="invalid-feedback" role="alert">
                        {{ $errors->first('height')}}
                    </span>
                @else
                @endif
            </div>
        </div>
    @endif

    {{-- Dynamic Form --}}
    @if (getInputVisibility($settings, 24))
        <div class="col-xl-6 col-lg-6 col-md-6 col-12">
            <div class="form-group">
                <label for="blood_type">
                    {{ getInputLabel($settings, 24) }}
                </label>
                <select
                    name="blood_type"
                    id="blood_type"
                    class="form-control @error('blood_type') is-invalid @enderror"
                >
                    <option value="" title="Select" selected>Select</option>
                    <option {{ $identity->blood_type == 'a' ? 'selected' : '' }} value="a">A</option>
                    <option {{ $identity->blood_type == 'ab' ? 'selected' : '' }} value="ab">AB</option>
                    <option {{ $identity->blood_type == 'b' ? 'selected' : '' }} value="b">B</option>
                    <option {{ $identity->blood_type == 'o' ? 'selected' : '' }} value="o">O</option>
                </select>
                @error('blood_type')
                    <span class="invalid-feedback" role="alert">
                        {{ $message }}
                    </span>
                @enderror
            </div>
        </div>
    @endif

    {{-- Dynamic Form --}}
    @if (getInputVisibility($settings, 25))
        <div class="col-xl-6 col-lg-6 col-md-6 col-12">
            <div class="form-group">
                <label for="visual_condition">
                    {{ getInputLabel($settings, 25) }}
                </label>
                <div class="mt-2">
                    <div class="custom-control custom-radio custom-control-inline mr-4">
                        <input type="radio" id="normal" name="visual_condition" class="custom-control-input @error('visual_condition') is-invalid @enderror" value="normal" {{ $identity->visual_condition !== "abnormal" ? "checked" : "" }}>
                        <label class="custom-control-label" for="normal">Normal</label>
                    </div>
                    <div class="custom-control custom-radio custom-control-inline">
                        <input type="radio" id="abnormal" name="visual_condition" class="custom-control-input @error('visual_condition') is-invalid @enderror" value="abnormal" {{ $identity->visual_condition == "abnormal" ? "checked" : "" }}>
                        <label class="custom-control-label" for="abnormal">Tidak Normal / Berkacamata</label>
                    </div>
                </div>
                @error('visual_condition')
                    <span class="invalid-feedback" role="alert">
                        {{ $message }}
                    </span>
                @enderror
            </div>
        </div>
    @endif

    {{-- Dynamic Form --}}
    @if (getInputVisibility($settings, 26))
        <div class="col-xl-6 col-lg-6 col-md-6 col-12">
            <div class="form-group">
                <label for="hearing_condition">
                    {{ getInputLabel($settings, 26) }}
                </label>
                <div class="mt-2">
                    <div class="custom-control custom-radio custom-control-inline mr-4">
                        <input type="radio" id="hearing_normal" name="hearing_condition" class="custom-control-input @error('hearing_condition') is-invalid @enderror" value="normal" {{ $identity->hearing_condition !== "abnormal" ? "checked" : "" }}>
                        <label class="custom-control-label" for="hearing_normal">Normal</label>
                    </div>
                    <div class="custom-control custom-radio custom-control-inline">
                        <input type="radio" id="hearing_abnormal" name="hearing_condition" class="custom-control-input @error('hearing_condition') is-invalid @enderror" value="abnormal" {{ $identity->hearing_condition == "abnormal" ? "checked" : "" }}>
                        <label class="custom-control-label" for="hearing_abnormal">Kurang Peka Suara</label>
                    </div>
                </div>
                @error('hearing_condition')
                    <span class="invalid-feedback" role="alert">
                        {{ $message }}
                    </span>
                @enderror
            </div>
        </div>
    @endif

    {{-- Dynamic Form --}}
    @if (getInputVisibility($settings, 27))
        <div class="col-xl-6 col-lg-6 col-md-6 col-12">
            <div class="form-group">
                <label for="immunization_given">
                    {{ getInputLabel($settings, 27) }}
                </label>
                <select
                    name="immunization_given"
                    id="immunization_given"
                    class="form-control @error('immunization_given') is-invalid @enderror"
                >
                    <option value="" title="Select" selected>Select</option>
                    <option {{ $identity->immunization_given == 'complete' ? 'selected' : '' }} value="complete">Lengkap</option>
                    <option {{ $identity->immunization_given == 'incomplete' ? 'selected' : '' }} value="incomplete">Tidak Lengkap</option>
                    <option {{ $identity->immunization_given == 'not_at_all' ? 'selected' : '' }} value="not_at_all">Tidak Imunisasi</option>
                </select>
                @error('immunization_given')
                    <span class="invalid-feedback" role="alert">
                        {{ $message }}
                    </span>
                @enderror
            </div>
        </div>
    @endif
</div>

@if (lineVisible($settings, 23, 27) && getInputVisibility($settings, 28))
    <hr class="tbr_divider">
@endif

{{-- Dynamic Form --}}
@if (getInputVisibility($settings, 28))
    <div class="row justify-content-center">
        <div class="col-xl-10 col-lg-10 col-md-12 col-12">
            <div class="text-center">
                <p>{{ getInputLabel($settings, 28) }}</p>
            </div>
            <div class="tbr_disease_wrap">
                @forelse (Arr::wrap($identity->disease_name) as $index => $disease_name)
                    @php
                        $disease_status = $identity->disease_status[$index];
                    @endphp
                    <div class="tbr_disease_group" id='element_{{ $index }}'>
                        <div class="form-group mb-1">
                            <input
                                type="text"
                                name="disease_name[]"
                                id="disease_name_{{ $index }}"
                                class="form-control @error("disease_name.{$index}") is-invalid @enderror"
                                spellcheck="false"
                                placeholder="Nama Penyakit"
                                value="{{ $disease_name }}"
                            >
                            @error("disease_name.{$index}")
                                <span class="invalid-feedback" role="alert">
                                    {{ $message }}
                                </span>
                            @enderror
                        </div>
                        <div class="form-group">
                            <select
                                class="form-control @error("disease_status.{$index}") is-invalid @enderror"
                                id="disease_status_{{ $index }}"
                                name="disease_status[]"
                                placeholder=""
                                tabindex=""
                            >
                                <option selected value="">Select</option>
                                <option {{ $disease_status == 'sembuh' ? 'selected' : '' }} value="sembuh">Sembuh</option>
                                <option {{ $disease_status == 'masa perawatan' ? 'selected' : '' }} value="masa perawatan">Masa Perawatan</option>
                                <option {{ $disease_status == 'belum sembuh' ? 'selected' : '' }} value="belum sembuh">Belum Sembuh</option>
                            </select>
                            @error("disease_status.{$index}")
                                <span class="invalid-feedback" role="alert">
                                    {{ $message }}
                                </span>
                            @enderror
                        </div>
                        <button type="button" anim="ripple" class="btn tbr_btn tbr_btn-light-danger {{ $loop->first ? 'tbr_disabled' : 'remove' }} p-0" id="{{ $loop->first ? '' : 'remove_' . $index }}">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
                                <g id="Layer_2" data-name="Layer 2" opacity="0.7">
                                    <g id="close">
                                        <rect id="Rectangle_1936" data-name="Rectangle 1936" width="24" height="24" transform="translate(24 24) rotate(180)" fill="#f64e60" opacity="0"/>
                                        <path id="Path_751" data-name="Path 751" d="M13.41,12l4.3-4.29a1,1,0,1,0-1.42-1.42L12,10.59,7.71,6.29A1,1,0,0,0,6.29,7.71L10.59,12l-4.3,4.29a1,1,0,1,0,1.42,1.42L12,13.41l4.29,4.3a1,1,0,1,0,1.42-1.42Z" fill="#f64e60"/>
                                    </g>
                                </g>
                            </svg>
                        </button>
                    </div>
                @empty
                    <div class="tbr_disease_group" id='element_0'>
                        <div class="form-group mb-1">
                            <input
                                type="text"
                                name="disease_name[]"
                                id="disease_name_0"
                                class="form-control @error("disease_name.0") is-invalid @enderror"
                                spellcheck="false"
                                placeholder="Nama Penyakit"
                                value=""
                            >
                            @error("disease_name.0")
                                <span class="invalid-feedback" role="alert">
                                    {{ $message }}
                                </span>
                            @enderror
                        </div>
                        <div class="form-group">
                            <select
                                class="form-control @error("disease_status.0") is-invalid @enderror"
                                id="disease_status_0"
                                name="disease_status[]"
                                placeholder=""
                                tabindex=""
                            >
                                <option selected value="">Select</option>
                                <option value="sembuh">Sembuh</option>
                                <option value="masa perawatan">Masa Perawatan</option>
                                <option value="belum sembuh">Belum Sembuh</option>
                            </select>
                            @error("disease_status.0")
                                <span class="invalid-feedback" role="alert">
                                    {{ $message }}
                                </span>
                            @enderror
                        </div>
                        <button type="button" anim="ripple" class="btn tbr_btn tbr_btn-light-danger tbr_disabled p-0">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
                                <g id="Layer_2" data-name="Layer 2" opacity="0.7">
                                    <g id="close">
                                        <rect id="Rectangle_1936" data-name="Rectangle 1936" width="24" height="24" transform="translate(24 24) rotate(180)" fill="#f64e60" opacity="0"/>
                                        <path id="Path_751" data-name="Path 751" d="M13.41,12l4.3-4.29a1,1,0,1,0-1.42-1.42L12,10.59,7.71,6.29A1,1,0,0,0,6.29,7.71L10.59,12l-4.3,4.29a1,1,0,1,0,1.42,1.42L12,13.41l4.29,4.3a1,1,0,1,0,1.42-1.42Z" fill="#f64e60"/>
                                    </g>
                                </g>
                            </svg>
                        </button>
                    </div>
                @endforelse
            </div>
            <div class="text-center pt-2">
                <button type="button" anim="ripple" class="btn tbr_btn tbr_btn-light-secondary d-inline-block tbr_add_disease">Tambah Penyakit</button>
            </div>
        </div>
    </div>
@endif