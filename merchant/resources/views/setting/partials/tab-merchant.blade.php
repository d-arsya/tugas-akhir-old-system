<div class="tab-pane fade show active" id="merchant-tab-pane" role="tabpanel" aria-labelledby="merchant-tab">
    <div class="mt-3">
        <div class="tbr_card_intro">
            <h5 class="tbr_weight-bold">Akun Profil Merchant</h5>
            <p class="tbr_text-grey m-0">Kamu dapat mengganti informasi akun merchant setiap saat.
            </p>
        </div>
        <form action="{{ route('setting.updateProfile') }}" method="POST" class="secondary_form py-3">
            @csrf
            @method('PATCH')
            <div class="form-group row align-items-start mb-3">
                <label class="col-lg-4 col-form-label text-lg-end mt-0 pt-0" for="name">
                   Nama Merchant
                    <span class="tbr_text-grey d-block mt-2">required</span>
                </label>
                <div class="col-lg-6">
                    <input id="merchant_name" type="text" class="form-control" name="merchant_name" value="{{ auth()->user()->merchant_name }}" />
                </div>
            </div>
            <div class="form-group row align-items-start mb-3">
                <label class="col-lg-4 col-form-label text-lg-end mt-0 pt-0" for="address">
                    Alamat
                    <span class="tbr_text-grey d-block mt-2">required</span>
                </label>
                <div class="col-lg-6">
                    <textarea
                    name="address"
                    id="address"
                    class="form-control tbr_disables_resizing"
                    spellcheck="false"
                    rows="3"
                >{{ auth()->user()->address }}</textarea>
                </div>
            </div>
            <div class="form-group row align-items-start mb-3">
                <label class="col-lg-4 col-form-label text-lg-end mt-0 pt-0" for="phone">
                    Nomor Telepon
                    <span class="tbr_text-grey d-block mt-2">required</span>
                </label>
                <div class="col-lg-6">
                    <div class="input-group tbr_fix_ig">
                        <div class="input-group-prepend tbr_text-grey">62</div>
                        <input
                            type="number"
                            min="1"
                            name="phone"
                            id="phone"
                            class="form-control @error('phone') is-invalid @enderror"
                            spellcheck="false"
                            value="{{ auth()->user()->phone }}"
                            onkeypress="return isNumberKey(event)"
                        >
                        @error('phone')
                            <span
                                class="invalid-feedback"
                                role="alert"
                            >
                                {{ $message }}
                            </span>
                        @enderror
                    </div>
                </div>
            </div>
            <div class="form-group row align-items-center mb-4">
                <label class="col-lg-4 col-form-label text-lg-end mt-1" for="photo">Foto</label>
                <div class="col-lg-6 d-flex align-items-center">
                    @if(auth()->user()->photo)
                    <img id="preview-merchant-photo" src="{{ asset('storage/'.auth()->user()->photo)}}" width="90px"
                    height="90px" class="rounded-circle me-4 object-fit-cover">
                    @else
                    <img id="preview-merchant-photo" src="{{ asset('assets/svg/etc/ic_no-photo.svg')}}" width="90px"
                    height="90px" class="rounded-circle me-4 object-fit-cover">
                    @endif
                        <label for="merchant-photo">
                            <div anim="ripple" class="btn tbr_btn tbr_btn-warning mr-2">Upload
                            </div>
                        </label>
                    <input id="merchant-photo" type="file" name="merchant-photo" accept="image/*" hidden  />

                </div>
            </div>
            <div class="col-lg-8 offset-lg-4">
                <button type="submit" class="btn tbr_btn tbr_btn-primary submit-button"
                    data-loading-text="Loading...">
                    <span class="tbr_btn_text">Update</span>
                </button>
            </div>
        </form>
        
    </div>
</div>