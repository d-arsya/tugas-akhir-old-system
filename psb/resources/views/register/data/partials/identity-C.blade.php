<div class="row no-gutters justify-content-center">
    <div class="col-xl-6 col-lg-6 col-md-8 col-sm-12 col-12 tbr_last_form_group">
        {{-- Dynamic Form --}}
        @if (getInputVisibility($settings, 32))
            <div class="form-group">
                <label for="reading">
                    {{ getInputLabel($settings, 32) }}
                </label>
                <div class="mt-1 pb-2">
                    <div class="custom-control custom-radio custom-control-inline mr-4">
                        <input type="radio" id="jilid" name="reading" class="custom-control-input @error('reading') is-invalid @enderror" value="jilid" {{ $identity->reading !== "quran" ? "checked" : "" }}>
                        <label class="custom-control-label" for="jilid">Jilid</label>
                    </div>
                    <div class="custom-control custom-radio custom-control-inline">
                        <input type="radio" id="quran" name="reading" class="custom-control-input @error('reading') is-invalid @enderror" value="quran" {{ $identity->reading == "quran" ? "checked" : "" }}>
                        <label class="custom-control-label" for="quran">Baca Al-Qur'an</label>
                    </div>
                </div>
                @error('reading')
                    <span class="invalid-feedback my-3" role="alert">
                        {{ $message }}
                    </span>
                @enderror
                <div class="toHide {{ $identity->reading !== "quran" ? "" : "d-none" }}">
                    <input
                        type="text"
                        name="jilid_chapter"
                        id="jilid_chapter"
                        class="form-control @error('jilid_chapter') is-invalid @enderror"
                        spellcheck="false"
                        placeholder="Sudah jilid berapa?"
                        value="{{ $identity->jilid_chapter }}"
                    >
                    @error('jilid_chapter')
                        <span class="invalid-feedback" role="alert">
                            {{ $message }}
                        </span>
                    @enderror
                </div>
            </div>
        @endif

        {{-- Dynamic Form --}}
        @if (getInputVisibility($settings, 33))
            <div class="form-group">
                <label for="quran_memorizing">
                    {{ getInputLabel($settings, 33) }}
                </label>
                <textarea
                    name="quran_memorizing"
                    id="quran_memorizing"
                    class="form-control tbr_disables_resizing @error('quran_memorizing') is-invalid @enderror"
                    spellcheck="false"
                    placeholder="Contoh : Juz 29, 30, Surat Al Waqi’ah s.d. An-Naas"
                    rows="3"
                >{{ $identity->quran_memorizing }}</textarea>
                @error('quran_memorizing')
                    <span class="invalid-feedback" role="alert">
                        {{ $message }}
                    </span>
                @enderror
            </div>
        @endif
    </div>
</div>