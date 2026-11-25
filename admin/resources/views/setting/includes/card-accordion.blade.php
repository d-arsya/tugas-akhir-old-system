<div class="tbr_form_panel tbr_form_acc_panel" data-url="{{ route('setting.form.update', $data->id) }}">
    <div class="d-flex">
        <div class="tbr_fp_icon mr-2">
            <img src="{{ asset('assets/svg/icons/doc_accordion_label.svg') }}" alt="accordion">
        </div>
        <div class="tbr_fp_icon tbr_weight-semi-bold tbr_text-grey alphabet-icon">
            @if ($alphabet == '')
                <img src="{{ asset('assets/svg/icons/visibility_hidden.svg') }}" alt="">
            @else
                {{ $alphabet }}
            @endif
        </div>
    </div>
    <div class="tbr_fp_title" id="card-title-{{ $data->id }}">
        <div class="tbr_title">
            {{ Str::limit($data->custom_name ?? $data->default, 30, ' ...') }}
        </div>
    </div>
    <div class="tbr_fp_single_actions">
        <a
            href="#change-title-{{ $data->id }}"
            class="btn tbr_btn tbr_btn-light-primary tbr_fp_setting modal-with-zoom-anim ws-normal"
            anim="ripple"
            data-target="#change-title-{{ $data->id }}"
        >
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
                <g id="Layer_2" data-name="Layer 2" opacity="1">
                    <g id="edit">
                        <rect id="Rectangle_1027" data-name="Rectangle 1027" width="24" height="24" fill="#e4007e" opacity="0"/>
                        <path id="Path_286" data-name="Path 286" d="M19.4,7.34,16.66,4.6A2,2,0,0,0,14,4.53l-9,9a2,2,0,0,0-.57,1.21L4,18.91A1,1,0,0,0,5,20h.09l4.17-.38a2,2,0,0,0,1.21-.57l9-9a1.92,1.92,0,0,0-.07-2.71ZM9.08,17.62l-3,.28.27-3L12,9.32l2.7,2.7ZM16,10.68,13.32,8l1.95-2L18,8.73Z" fill="#e4007e"/>
                    </g>
                </g>
            </svg>
        </a>
    </div>
</div>

<div id="change-title-{{ $data->id }}" class="zoom-anim-dialog modal-block modal-block-sm mfp-hide tbr_custom_modal tbr_modal_zoom_anim">
    <form action="{{ route('setting.form.update', $data->id) }}" method="post" class="main-form">
        @csrf
        @method('PATCH')
        <section class="card">
            <header class="card-header">
                <h2 class="card-title">Edit keterangan</h2>
                <div class="tbr_fp_icon">
                    <img src="{{ asset('assets/svg/icons/doc_accordion_label.svg') }}" alt="Paragraph">
                </div>
            </header>
            <div class="card-body">
                <div class="form-group mb-1">
                    <label class="control-label text-lg-right d-flex m-0" for="custom_name-{{ $data->id }}">
                        Keterangan
                        <span class="help-block ml-2">required</span>
                    </label>
                    <div class="row">
                        <div class="col">
                            <div class="d-flex align-items-start">
                                <textarea
                                    name="custom_name"
                                    id="custom_name-{{ $data->id }}"
                                    class="form-control tbr_disables_resizing"
                                    rows="3"
                                    data-default="{{ $data->default }}"
                                    spellcheck="false"
                                >{{ $data->custom_name ?? $data->default }}</textarea>
                                <button type="button" class="btn tbr_btn tbr_btn-light-primary p-2 ml-3" id="reset-custom-name" anim="ripple">
                                    <svg xmlns="http://www.w3.org/2000/svg" id="Group_5176" data-name="Group 5176" width="24" height="24" viewBox="0 0 24 24">
                                        <rect id="Rectangle_2304" data-name="Rectangle 2304" width="24" height="24" fill="none"/>
                                        <path id="Path_798" data-name="Path 798" d="M8.433,7.174l.975.683a.5.5,0,0,1-.13.884L5.891,9.858A.5.5,0,0,1,5.234,9.4l-.1-3.557a.5.5,0,0,1,.787-.423l.806.565A8,8,0,1,1,4,12H6A6,6,0,1,0,8.433,7.174Z" fill="#e4007e"/>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <footer class="card-footer">
                <div class="text-right">
                    <button type="button" anim="ripple" class="btn tbr_btn tbr_btn-light modal-dismiss d-inline-flex mr-2">
                        Batal
                    </button>
                    <button type="submit" anim="ripple" class="btn tbr_btn tbr_btn-primary d-inline-flex">
                        <span class="tbr_btn_text">Simpan</span>
                    </button>
                </div>
            </footer>
        </section>
    </form>
</div>