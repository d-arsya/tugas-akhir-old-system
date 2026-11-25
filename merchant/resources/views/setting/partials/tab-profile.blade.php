<div class="tab-pane fade" id="personal-tab-pane" role="tabpanel" aria-labelledby="personal-tab"
    tabindex="0">
    @if (auth()->user()->email == null)
    @include('layouts.alert')
    @endif
    <div class="mt-3">
        <div class="tbr_card_intro">
            <h5 class="tbr_weight-bold">Akun Profil Saya</h5>
            <p class="tbr_text-grey m-0">Kamu dapat mengganti password akun setiap saat.</p>
        </div>
        <form action="{{ route('setting.update') }}" method="POST" class="secondary_form py-3">
            @csrf
            @method('PATCH')
            <div class="form-group row align-items-start mb-3">
                <label class="col-lg-4 col-form-label text-lg-end mt-0 pt-0">
                    Email
                    <span class="tbr_text-grey d-block mt-2">required</span>
                </label>
                <div class="col-11 col-lg-6">
                    <input type="email" class="form-control" name="email" 
                        value="{{ auth()->user()->email }}" required />
                    @if (auth()->user()->hasVerifiedEmail() === false &&
                    auth()->user()->email != null)
                    <span class="form-text tbr_text-grey mb-0">Kami sudah mengirimkan link
                        verifikasi ke alamat diatas. <a
                            href="{{ route('setting.resend') }}">Kirim Ulang</a></span>
                    @endif
                </div>
                <div class="col-1 p-0 mt-2">
                    @if (auth()->user()->hasVerifiedEmail())
                    <svg data-toggle="tooltip" data-placement="top" title="Terverifikasi"
                        data-html="true" id="Layer_2" data-name="Layer 2"
                        xmlns="http://www.w3.org/2000/svg" class="alert_svg" width="24"
                        height="24" viewBox="0 0 24 24">
                        <g id="checkmark">
                            <rect id="Rectangle_1103" data-name="Rectangle 1103" width="24"
                                height="24" fill="#36B45E" opacity="0" />
                            <path id="Path_297" data-name="Path 297"
                                d="M9.86,18a1,1,0,0,1-.73-.32L4.27,12.51a1,1,0,1,1,1.46-1.37l4.12,4.39,8.41-9.2a1,1,0,1,1,1.48,1.34l-9.14,10a1,1,0,0,1-.73.33Z"
                                fill="#36B45E" />
                        </g>
                    </svg>
                    @elseif (auth()->user()->hasVerifiedEmail() === false &&
                    auth()->user()->email != null)
                    <svg xmlns="http://www.w3.org/2000/svg" class="alert_svg" width="32"
                        height="32" viewBox="0 0 32 32">
                        <g id="Group_4986" data-name="Group 4986" transform="translate(-3 -3)">
                            <circle id="Ellipse_171" data-name="Ellipse 171" cx="16" cy="16"
                                r="16" transform="translate(3 3)" fill="#FFA801"
                                opacity="0.3" />
                            <g id="Group_4985" data-name="Group 4985">
                                <rect id="Rectangle_1468" data-name="Rectangle 1468" width="3"
                                    height="13" rx="1" transform="translate(18 11)"
                                    fill="#FFA801" />
                                <rect id="Rectangle_1469" data-name="Rectangle 1469" width="3"
                                    height="3" rx="1" transform="translate(18 26)"
                                    fill="#FFA801" />
                            </g>
                        </g>
                    </svg>
                    @else
                    <svg xmlns="http://www.w3.org/2000/svg" class="alert_svg" width="32"
                        height="32" viewBox="0 0 32 32">
                        <g id="Group_4986" data-name="Group 4986" transform="translate(-3 -3)">
                            <circle id="Ellipse_171" data-name="Ellipse 171" cx="16" cy="16"
                                r="16" transform="translate(3 3)" fill="#F8374B"
                                opacity="0.3" />
                            <g id="Group_4985" data-name="Group 4985">
                                <rect id="Rectangle_1468" data-name="Rectangle 1468" width="3"
                                    height="13" rx="1" transform="translate(18 11)"
                                    fill="#F8374B" />
                                <rect id="Rectangle_1469" data-name="Rectangle 1469" width="3"
                                    height="3" rx="1" transform="translate(18 26)"
                                    fill="#F8374B" />
                            </g>
                        </g>
                    </svg>
                    @endif
                </div>
            </div>
            <div class="form-group row align-items-start mb-3">
                <label class="col-lg-4 col-form-label text-lg-end mt-1">Password</label>
                <div class="col-lg-6">
                    <input id="password" type="password" class="form-control" name="password"
                        value="" />
                    <span class="form-text tbr_text-grey mb-0">Kosongkan jika tidak ingin
                        mengganti password.</span>
                </div>
            </div>

            <div class="form-group row align-items-start mb-4">
                <label class="col-lg-4 col-form-label text-lg-end mt-1">Konfirmasi
                    Password</label>
                <div class="col-lg-6">
                    <input type="password" class="form-control" name="password_confirmation"
                        value="" />
                    <span class="form-text tbr_text-grey mb-0">Kosongkan jika tidak ingin
                        mengganti password.</span>
                </div>
            </div>

            <div class="form-group row mb-0">
                <div class="col-lg-8 offset-lg-4">
                    <button type="submit" class="btn tbr_btn tbr_btn-primary submit-button"
                        data-loading-text="Loading...">
                        <span class="tbr_btn_text">Update</span>
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>