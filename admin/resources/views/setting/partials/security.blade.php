<h4 class="tbr_card_title">Keamanan</h4>
<p class="tbr_text-grey">
    Kami menyediakan fasilitas keamanan untuk akun Anda. Kami merekomendasikan untuk selalu
    mengaktifkan two factor authentication. Jika Anda tidak membutuhkannya, silakan dinonaktifkan.
</p>

<form action="{{ route('setting.update2faStatus') }}" method="POST" class="tertiary_form">
    @csrf
    @method('PATCH')

    <div class="form-group row mb-3">
        <label class="col-lg-4 control-label text-lg-right m-0" for="type_of_encryption_ssl">
            Two factor authentication
            <span class="help-block">optional</span>
        </label>
        <div class="col-lg-6">
            <div class="custom-control custom-radio custom-control-inline mt-2">
                <input type="radio" id="enabled_2fa" name="enabled_2fa" class="custom-control-input" value="1" {{ $setting->enabled_2fa == 1 ? "checked" : "" }}>
                <label class="custom-control-label" for="enabled_2fa">Aktif</label>
            </div>
            <div class="custom-control custom-radio custom-control-inline mt-2">
                <input type="radio" id="disabled_2fa" name="enabled_2fa" class="custom-control-input" value="0" {{ $setting->enabled_2fa == 0 ? "checked" : "" }}>
                <label class="custom-control-label" for="disabled_2fa">Nonaktif</label>
            </div>
        </div>
    </div>

    <div class="row justify-content-end pb-2">
        <div class="col-lg-8">
            <div class="text-center text-lg-left">
                <button type="submit" anim="ripple" class="btn tbr_btn tbr_btn-primary d-inline-flex">
                    <span class="tbr_btn_text">Simpan</span>
                </button>
            </div>
        </div>
    </div>
</form>