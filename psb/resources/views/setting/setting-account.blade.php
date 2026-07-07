<h4 class="tbr_weight-bold mt-2 mb-0 mb-md-2">Akun</h4>
<p class="tbr_text-grey mb-0 mb-md-2">Sesuaikan dengan kebutuhan kamu.</p>
<form action="{{ route('setting.updateAccount') }}" method="POST" class="secondary_form py-3">
    @csrf
    @method('PATCH')
    <div class="form-group row align-items-center mb-3">
        <label class="col-md-4 col-form-label text-md-right">Email</label>
        <div class="col-md-6">
            <input
                type="text"
                class="form-control"
                name="name"
                value="{{ auth()->user()->email }}"
                required
                readonly
            />
        </div>
    </div> 

    <div class="form-group row align-items-center mb-3">
        <label class="col-md-4 col-form-label text-md-right">Password</label>
        <div class="col-md-6">
            <input
                id="password"
                type="password"
                class="form-control"
                name="password"
                value=""
            />
            <span class="form-text tbr_text-grey mb-0">Kosongkan jika tidak ingin mengganti password.</span>
        </div>     
    </div>

    <div class="form-group row align-items-center mb-4">
        <label class="col-md-4 col-form-label text-md-right">Konfirmasi Password</label>
        <div class="col-md-6">
            <input
                type="password"
                class="form-control"
                name="password_confirmation"
                value=""
            />
            <span class="form-text tbr_text-grey mb-0">Kosongkan jika tidak ingin mengganti password.</span>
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