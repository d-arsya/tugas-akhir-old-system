<h4 class="tbr_weight-bold mt-2 mb-0 mb-md-2">Kemanan</h4>
<p class="tbr_text-grey mb-0 mb-md-2">Sesuaikan dengan kebutuhan kamu.</p>
<form action="{{ route('setting.update2faStatus') }}" method="POST" class="tertiary_form py-3">
    @csrf
    @method('PATCH')
    <div class="form-group row align-items-center mb-4">
        <label class="col-md-4 col-form-label text-md-right">Two Factor Authentication</label>
        <div class="col-md-6">
            <div class="custom-control custom-radio custom-control-inline">
                <input type="radio" id="enabled_2fa1" name="enabled_2fa" class="custom-control-input" value="1" {{ auth()->user()->enabled_2fa == 1 ? "checked" : "" }}>
                <label class="custom-control-label" for="enabled_2fa1">Aktif</label>
            </div>
            <div class="custom-control custom-radio custom-control-inline">
                <input type="radio" id="enabled_2fa2" name="enabled_2fa" class="custom-control-input" value="0" {{ auth()->user()->enabled_2fa == 0 ? "checked" : "" }}>
                <label class="custom-control-label" for="enabled_2fa2">Nonaktif</label>
            </div>
        </div>
    </div>

    <div class="form-group row mb-0">
        <div class="col-md-8 offset-md-4">
            <button type="submit" class="btn tbr_btn tbr_btn-primary submit-button" data-loading-text="Loading...">
                <span class="tbr_btn_text">Update</span>
            </button>
        </div>
    </div>
</form>