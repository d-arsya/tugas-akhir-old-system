<h4 class="tbr_card_title">Backup database</h4>
<p class="tbr_text-grey">
    File backup database akan dikirimkan melalui email superadmin.
    Silakan tentukan frekuensi backup database setiap saat untuk sistem ini.
</p>

<form action="{{ route('setting.updateBackupFrequency') }}" method="POST" class="main_form">
    @csrf
    @method('PATCH')

    <div class="form-group">
        <div class="form-group row mb-2">
            <label class="col-lg-4 control-label text-lg-right m-0" for="type_of_encryption_ssl">
                Frekuensi
                <span class="help-block">optional</span>
            </label>
            <div class="col-lg-6">
                <div class="input-group">
                    <input type="number" min="1" class="form-control" name="backup_frequency" id="backup_frequency" value="{{ $setting->backup_frequency }}" onkeypress="return isNumberKey(event)">
                    <div class="input-group-append">
                        Hari
                    </div>
                </div>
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

<hr class="tbr_divider">

<div class="text-center mb-2">
    <p class="mb-3">Klik tombol di bawah ini untuk mendownload file backup secara langsung.</p>
    <a href="{{ route('setting.downloadDB') }}" anim="ripple" class="btn tbr_btn tbr_btn-secondary d-inline-flex">
        <span class="tbr_btn_text">Download</span>
    </a>
</div>