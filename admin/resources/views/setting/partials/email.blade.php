<h4 class="tbr_card_title">Email</h4>
<p class="tbr_text-grey">
    Anda perlu melakukan konfigurasi email terlebih dahulu sebelum sistem ini digunakan.
    Jika ingin menggunkan konfigurasi dari google, bisa Anda pelajari melalui link
    <a href="https://support.google.com/mail/answer/7126229?hl=en" target="_blank">Support Google</a>.
</p>

<form action="{{ route('setting.updateSmtpConfig') }}" method="POST" class="secondary_form">
    @csrf
    @method('PATCH')

    <div class="form-group row">
        <label class="col-lg-4 control-label text-lg-right m-0" for="from_name">
            From name
            <span class="help-block">required</span>
        </label>
        <div class="col-lg-6">
            <input type="text" class="form-control" name="from_name" id="from_name" value="{{ $setting->from_name }}">
        </div>
    </div>

    <div class="form-group row">
        <label class="col-lg-4 control-label text-lg-right m-0" for="smtp_host">
            SMTP host
            <span class="help-block">required</span>
        </label>
        <div class="col-lg-6">
            <input type="text" class="form-control" name="smtp_host" id="smtp_host" value="{{ $setting->smtp_host }}">
        </div>
    </div>

    <div class="form-group row">
        <label class="col-lg-4 control-label text-lg-right m-0" for="type_of_encryption_ssl">
            Type of encryption
            <span class="help-block">required</span>
        </label>
        <div class="col-lg-6">
            <div class="custom-control custom-radio custom-control-inline mt-2">
                <input type="radio" id="type_of_encryption_ssl" name="type_of_encryption" class="custom-control-input" value="ssl" {{ $setting->type_of_encryption == "ssl" ? "checked" : "" }} checked>
                <label class="custom-control-label" for="type_of_encryption_ssl">SSL 465</label>
            </div>
            <div class="custom-control custom-radio custom-control-inline mt-2">
                <input type="radio" id="type_of_encryption_tls" name="type_of_encryption" class="custom-control-input" value="tls" {{ $setting->type_of_encryption == "tls" ? "checked" : "" }}>
                <label class="custom-control-label" for="type_of_encryption_tls">TLS 587</label>
            </div>
        </div>
    </div>

    <div class="form-group row">
        <label class="col-lg-4 control-label text-lg-right m-0" for="smtp_username">
            SMTP username
            <span class="help-block">required</span>
        </label>
        <div class="col-lg-6">
            <input type="text" name="smtp_username" id="smtp_username" class="form-control" value="{{ $setting->smtp_username }}">
        </div>
    </div>

    <div class="form-group row mb-3">
        <label class="col-lg-4 control-label text-lg-right m-0" for="smtp_password">
            SMTP password
            <span class="help-block">required</span>
        </label>
        <div class="col-lg-6">
            <input type="text" name="smtp_password" id="smtp_password" class="form-control" value="{{ $setting->smtp_password }}">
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