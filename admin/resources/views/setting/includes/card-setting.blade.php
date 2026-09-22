<div class="tbr_form_panel" data-url="{{ route('setting.form.update', $data->id) }}">
    <div class="tbr_fp_icon">
        <img src="{{ asset('assets/svg/icons/doc_' . str_replace(' ', '_', $data->type) . '.svg') }}" alt="{{ $data->type }}">
    </div>
    <div class="tbr_fp_title" id="card-title-{{ $data->id }}">
        <div class="tbr_title">
            {{ Str::limit($data->custom_name ?? $data->default, 30, ' ...') }}
        </div>
        <div class="tbr_required">
            <span class="mr-4 {{ $data->registrant_required ? "tbr_is_required" : "" }}">
                Pendaftar
                <svg xmlns="http://www.w3.org/2000/svg" width="9" height="9.582" viewBox="0 0 9 9.582">
                    <g id="Group_5095" data-name="Group 5095" transform="translate(-2.924)" opacity="0.6">
                        <path id="Path_788" data-name="Path 788" d="M11.829,6.389l-2.613-1.6,2.613-1.6a.2.2,0,0,0,.066-.274l-.768-1.255a.2.2,0,0,0-.274-.066L8.358,3.124V.2a.2.2,0,0,0-.2-.2H6.688a.2.2,0,0,0-.2.2V3.124L3.994,1.6a.2.2,0,0,0-.274.066L2.953,2.919a.2.2,0,0,0,.066.274l2.613,1.6-2.613,1.6a.2.2,0,0,0-.066.274l.768,1.255a.2.2,0,0,0,.274.066L6.489,6.458V9.383a.2.2,0,0,0,.2.2H8.159a.2.2,0,0,0,.2-.2V6.458l2.495,1.526a.2.2,0,0,0,.274-.066l.768-1.255a.2.2,0,0,0-.066-.274Z" transform="translate(0 0)" fill="#abb4be"/>
                    </g>
                </svg>
            </span>
            <span class="{{ $data->admin_required ? "tbr_is_required" : "" }}">
                Admin
                <svg xmlns="http://www.w3.org/2000/svg" width="9" height="9.582" viewBox="0 0 9 9.582">
                    <g id="Group_5095" data-name="Group 5095" transform="translate(-2.924)" opacity="0.6">
                        <path id="Path_788" data-name="Path 788" d="M11.829,6.389l-2.613-1.6,2.613-1.6a.2.2,0,0,0,.066-.274l-.768-1.255a.2.2,0,0,0-.274-.066L8.358,3.124V.2a.2.2,0,0,0-.2-.2H6.688a.2.2,0,0,0-.2.2V3.124L3.994,1.6a.2.2,0,0,0-.274.066L2.953,2.919a.2.2,0,0,0,.066.274l2.613,1.6-2.613,1.6a.2.2,0,0,0-.066.274l.768,1.255a.2.2,0,0,0,.274.066L6.489,6.458V9.383a.2.2,0,0,0,.2.2H8.159a.2.2,0,0,0,.2-.2V6.458l2.495,1.526a.2.2,0,0,0,.274-.066l.768-1.255a.2.2,0,0,0-.066-.274Z" transform="translate(0 0)" fill="#abb4be"/>
                    </g>
                </svg>
            </span>
        </div>
    </div>
    <div class="tbr_fp_actions">
        <div class="tbr_fp_help {{ $data->helper ? '' : 'tbr_fp_help_none' }}">
            @if ($data->helper)
                <span
                    data-toggle="tooltip"
                    data-placement="top"
                    title="{{ $data->helper }}"
                    data-html="true"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" id="Layer_2" data-name="Layer 2" width="24" height="24" viewBox="0 0 24 24">
                        <g id="info">
                            <rect id="Rectangle_2245" data-name="Rectangle 2245" width="24" height="24" transform="translate(24 24) rotate(180)" fill="#ffa800" opacity="0"/>
                            <path id="Path_789" data-name="Path 789" d="M12,2A10,10,0,1,0,22,12,10,10,0,0,0,12,2Zm0,18a8,8,0,1,1,8-8A8,8,0,0,1,12,20Z" fill="#ffa800"/>
                            <circle id="Ellipse_276" data-name="Ellipse 276" cx="1" cy="1" r="1" transform="translate(11 7)" fill="#ffa800"/>
                            <path id="Path_790" data-name="Path 790" d="M12,10a1,1,0,0,0-1,1v5a1,1,0,0,0,2,0V11A1,1,0,0,0,12,10Z" fill="#ffa800"/>
                        </g>
                    </svg>
                </span>
            @endif
        </div>
        <div class="tbr_fp_display">
            <div class="switch switch-success">
                <input
                    type="checkbox"
                    name="status"
                    class="d-none"
                    data-plugin-ios-switch=""
                    value="{{ $data->status }}"
                    {{ $data->status ? 'checked' : '' }}
                >
            </div>
        </div>
        @if ($data->visibility)
        <div
            class="tbr_fp_visibility"
            data-toggle="tooltip"
            data-placement="top"
            title="Klik menjadi putih jika tidak ingin ditampilkan di halaman PSB"
            data-html="true"
        >
        @else
        <div
            class="tbr_fp_visibility"
            data-toggle="tooltip"
            data-placement="top"
            title="Klik menjadi hijau jika ingin ditampilkan di halaman PSB"
            data-html="true"
        >
        @endif
            <div class="custom-control custom-checkbox">
                <input
                    type="checkbox"
                    class="custom-control-input"
                    name="visibility"
                    id="visibility-{{ $data->id }}"
                    value="{{ $data->visibility }}"
                    {{ $data->visibility ? 'checked' : '' }}
                    {{ $data->status ? '' : 'disabled' }}
                >
                <label class="tbr_fpv_label" for="visibility-{{ $data->id }}"></label>
            </div>
        </div>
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
                    <img src="{{ asset('assets/svg/icons/doc_basic_input.svg') }}" alt="Paragraph">
                </div>
            </header>
            <div class="card-body">
                <div class="form-group">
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

                <div class="form-group">
                    <div class="custom-control custom-checkbox">
                        <input type="hidden" name="registrant_required" value="0">
                        <input type="checkbox" class="custom-control-input form-check-input" name="registrant_required" id="registrant_required-{{ $data->id }}" value="1" {{ $data->registrant_required ? 'checked' : '' }}>
                        <label class="custom-control-label form-check-label" for="registrant_required-{{ $data->id }}">
                            Required
                            <p class="mb-0 tbr_text-grey">Form ini wajib untuk diisi oleh pendaftar.</p>
                        </label>
                    </div>
                </div>

                <div class="form-group">
                    <div class="custom-control custom-checkbox">
                        <input type="hidden" name="admin_required" value="0">
                        <input type="checkbox" class="custom-control-input form-check-input" name="admin_required" id="admin_required-{{ $data->id }}" value="1" {{ $data->admin_required ? 'checked' : '' }}>
                        <label class="custom-control-label form-check-label" for="admin_required-{{ $data->id }}">
                            Admin Required
                            <p class="mb-0 tbr_text-grey">Pada saat admin menambahkan pendaftar atau santri.</p>
                        </label>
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
@push('script')
    <script>
        $("[name='visibility']").on("change", function () {
            const closestTooltip = $(this).closest(".tbr_fp_visibility"); // Cari tooltip terdekat (=⌒‿‿⌒=)
            if ($(this).is(":checked")) {
                closestTooltip.attr("title", "Klik menjadi putih jika tidak ingin ditampilkan di halaman PSB");
            } else {
                closestTooltip.attr("title", "Klik menjadi hijau jika ingin ditampilkan di halaman PSB");
            }

            closestTooltip.tooltip('dispose');
            closestTooltip.tooltip();
        })
    </script>
@endpush