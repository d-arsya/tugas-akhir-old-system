<div class="tab-pane fade" id="security-tab-pane" role="tabpanel" aria-labelledby="security-tab" tabindex="0">
    <div style="border-radius: 1.3rem;">
        <div class="mt-3">
            <div class="tbr_card_intro">
                <h5 class="tbr_weight-bold">Keamanan</h5>
                <p class="tbr_text-grey m-0">Amankan akun kamu dengan fitur ini. Atau jika fitur ini
                    menggangu,
                    kamu dapat mematikannya.</p>
            </div>
            <form action="{{ route('setting.updateTwoFactor') }}" method="POST" class="tertiary_form py-3">
                @csrf
                @method('PATCH')
                <div class="form-group row align-items-center mb-4">
                    <label class="col-lg-4 col-form-label text-lg-end">Two Factor
                        Authentication</label>
                    <div class="col-lg-6">
                        <div class="d-flex">
                            <div class="form-check me-4">
                                <input type="radio" id="enabled_2fa1" name="enabled_2fa" class="form-check-input"
                                    value="1" {{ auth()->user()->enabled_2fa
                                === 1 ? "checked" : "" }}>
                                <label class="form-check-label" for="enabled_2fa1">Aktif</label>
                            </div>
                            <div class="form-check">
                                <input type="radio" id="enabled_2fa2" name="enabled_2fa" class="form-check-input"
                                    value="0" {{ auth()->user()->enabled_2fa
                                === 0 ? "checked" : "" }}>
                                <label class="form-check-label" for="enabled_2fa2">Nonaktif</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="form-group row mb-0">
                    <div class="col-lg-8 offset-lg-4">
                        <button type="submit" class="btn tbr_btn tbr_btn-primary submit-button" data-loading-text="Loading...">
                            <span class="tbr_btn_text">Update</span>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>