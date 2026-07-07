<div class="card {{ $top ? 'mt-3' : 'mt-5' }}" data-url="{{ route('setting.form.update', $data->id) }}">
    <div class="card-body">
        <div class="row no-gutters align-items-center">
            <div class="col-1">
                <i class="icon-pencil"></i>
                {{-- <img class="img-fluid" src="{{ Storage::url('icon/' . $data->type . '.png') }}" alt=""> --}}
            </div>
            <div class="col-1">
                <h4 class="m-0">{{ $alphabet }}</h4>
            </div>
            <div class="col-lg-9" id="card-title-{{ $data->id }}">
                <p class="m-0">{{ Str::limit($data->custom_name ?? $data->default, 30, '...') }}</p>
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
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </div>
        </form>
    </div>
</div>
