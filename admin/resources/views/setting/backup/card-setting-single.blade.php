<div class="card mt-3" data-url="{{ route('setting.form.update', $data->id) }}">
    <div class="card-body">
        <div class="row no-gutters align-items-center">
            <div class="col-1">
                <i class="icon-pencil"></i>
                {{-- <img class="img-fluid" src="{{ Storage::url('icon/' . $data->type . '.png') }}" alt=""> --}}
            </div>
            <div class="col-lg-6" id="card-title-{{ $data->id }}">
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
                <!-- Button trigger modal -->
                <button type="button" class="btn btn-primary btn-sm btn-block" data-toggle="modal" data-target="#change-title-{{ $data->id }}">
                    <i class="icon-pencil"></i>
                </button>
            </div>
        </div>
    </div>
</div>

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
