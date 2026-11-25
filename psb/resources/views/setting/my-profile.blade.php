<h4 class="tbr_weight-bold mt-2 mb-0 mb-md-2">Profil</h4>
<p class="tbr_text-grey mb-0 mb-md-2">Sesuaikan dengan kebutuhan kamu.</p>
<form action="{{ route('setting.updateMyProfile') }}" method="POST" enctype="multipart/form-data" class="main_form py-3">
    @csrf
    @method('PATCH')
    <div class="form-group row align-items-center mb-4">
        <label class="col-md-4 col-form-label text-md-right" for="name">Nama Lengkap</label>
        <div class="col-md-6">
            <input
                type="text"
                class="form-control"
                name="name"
                id="name"
                value="{{ auth()->user()->fullname }}"
                required
            />
        </div>
    </div>

    <div class="form-group row mb-0">
        <div class="col-md-8 offset-md-4">
            <button type="submit" class="btn tbr_btn tbr_btn-primary submit-button">
                <span class="tbr_btn_text">Update</span>
            </button>
        </div>
    </div>
</form>