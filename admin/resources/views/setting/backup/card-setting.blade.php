<div class="tbr_form_panel" data-url="{{ route('setting.form.update', $data->id) }}">
    <div class="tbr_fp_icon">
        <img src="{{ asset('assets/svg/icons/doc_basic_input.svg') }}" alt="Paragraph">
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
        <div
            class="tbr_fp_visibility"
            data-toggle="tooltip" 
            data-placement="top" 
            title=""
            data-html="true"
        >
            <div class="custom-control custom-checkbox">
                <input
                    type="checkbox" 
                    class="custom-control-input" 
                    name="visibility" 
                    id="visibility-{{ $data->id }}"
                    value="{{ $data->visibility }}"
                    {{ $data->visibility ? 'checked' : '' }}
                >
                <label class="tbr_fpv_label" for="visibility-{{ $data->id }}"></label>
            </div>
        </div>
        <button type="button" class="btn tbr_btn tbr_btn-light-primary tbr_fp_setting" data-toggle="modal" data-target="#change-title-">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
                <g id="Layer_2" data-name="Layer 2" opacity="1">
                    <g id="edit">
                        <rect id="Rectangle_1027" data-name="Rectangle 1027" width="24" height="24" fill="#e4007e" opacity="0"/>
                        <path id="Path_286" data-name="Path 286" d="M19.4,7.34,16.66,4.6A2,2,0,0,0,14,4.53l-9,9a2,2,0,0,0-.57,1.21L4,18.91A1,1,0,0,0,5,20h.09l4.17-.38a2,2,0,0,0,1.21-.57l9-9a1.92,1.92,0,0,0-.07-2.71ZM9.08,17.62l-3,.28.27-3L12,9.32l2.7,2.7ZM16,10.68,13.32,8l1.95-2L18,8.73Z" fill="#e4007e"/>
                    </g>
                </g>
            </svg>
        </button>
    </div>
</div>


{{-- <div class="card mt-3" data-url="{{ route('setting.form.update', $data->id) }}">
    <div class="card-body">
        <div class="row no-gutters align-items-center">
            <div class="col-1">
                <i class="icon-pencil"></i>
            </div>
            <div class="col-lg-6" id="card-title-{{ $data->id }}">
                <p>{{ Str::limit($data->custom_name ?? $data->default, 30, '...') }}</p>
                <div class="d-flex">
                    <span class="mr-2">Pendaftar <span class="{{ $data->registrant_required ? "text-danger" : "text-muted" }}">*</span></span>
                    <span>Admin <span class="{{ $data->admin_required ? "text-danger" : "text-muted" }}">*</span></span>
                </div>
            </div>
            <div class="col-lg-1">
                @if ($data->helper)
                    <button type="button" class="btn btn-default" data-toggle="tooltip" data-placement="top" title="{{ $data->helper }}">!</button>
                @endif
            </div>
            <div class="col-lg-2">
                <div class="switch switch-success">
                    <input type="checkbox" name="status" data-plugin-ios-switch="" value="{{ $data->status }}" style="display: none;" {{ $data->status ? 'checked' : '' }}>
                </div>
            </div>
            <div class="col-1">
                <input type="checkbox" name="visibility" id="visibility" value="{{ $data->visibility }}" {{ $data->visibility ? 'checked' : '' }}>
            </div>
            <div class="col-1">
                <button type="button" class="btn btn-primary btn-sm btn-block" data-toggle="modal" data-target="#change-title-{{ $data->id }}">
                    <i class="icon-pencil"></i>
                </button>
            </div>
        </div>
    </div>
</div> --}}

<!-- Modal -->
<div class="modal fade" id="change-title-{{ $data->id }}" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <form action="{{ route('setting.form.update', $data->id) }}" method="post" class="main-form">
            @csrf
            @method('PATCH')
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Keterangan</h5>
                    <i class="icon-pencil"></i>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label for="custom_name">Keterangan</label>
                        <div class="help-block">required</div>
                        <div class="row">
                            <div class="col-md-10">
                                <textarea class="form-control" name="custom_name" id="custom_name" data-default="{{ $data->default }}">{{ $data->custom_name ?? $data->default }}</textarea>
                            </div>
                            <div class="col-md-2">
                                <button type="button" class="btn btn-secondary btn-block" id="reset-custom-name">
                                    <i class="icon-reload"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="form-check">
                            <label class="form-check-label">
                                <input type="hidden" name="registrant_required" value="0">
                                <input type="checkbox" class="form-check-input" name="registrant_required" id="registrant_required" value="1" {{ $data->registrant_required ? 'checked' : '' }}>
                                Required
                            </label>
                            <span class="help-block">Form ini wajib untuk diisi oleh pendaftar.</span>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="form-check">
                            <label class="form-check-label">
                                <input type="hidden" name="admin_required" value="0">
                                <input type="checkbox" class="form-check-input" name="admin_required" id="admin_required" value="1" {{ $data->admin_required ? 'checked' : '' }}>
                                Required
                            </label>
                            <span class="help-block">Pada saat admin menambahkan pendaftar atau santri.</span>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </div>
        </form>
    </div>
</div>
