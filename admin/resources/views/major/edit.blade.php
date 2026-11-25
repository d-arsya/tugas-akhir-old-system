<div id="edit-modal-mojor" class="zoom-anim-dialog modal-block modal-block-sm mfp-hide tbr_custom_modal tbr_modal_zoom_anim tbr_edit_modal">
    <section class="card tbr_modal_content">
        @isset($majors)
            <form action="{{ route('major.update', $majors->id) }}" method="POST" class="tbr-edit-form">
                @csrf
                @method('PATCH')

                <section class="card">
                    <header class="card-header">
                        <h2 class="card-title">Edit jurusan</h2>
                    </header>
                    <div class="card-body">
                        <div class="form-group">
                            <label class="control-label text-lg-right d-flex m-0" for="name">
                                Nama
                                <span class="help-block ml-2">required</span>
                            </label>
                            <input
                                type="text"
                                name="name"
                                id="name"
                                class="form-control"
                                autocomplete="off"
                                value="{{ $majors->name }}"
                                spellcheck="false"
                            >
                        </div>

                        <div class="form-group">
                            <label class="control-label text-lg-right d-flex m-0" for="editLevel">
                                Jenjang
                                <span class="help-block ml-2">required</span>
                            </label>
                            <select
                                name="level"
                                id="select-level"
                                class="form-control"
                                data-plugin-selectTwo
                            >
                                <option value="" disabled title="Select" selected>Select</option>
                                @foreach ($levels as $level)
                                    <option value="{{ $level->id }}" {{ $level->id == $majors->level_id ? 'selected' : '' }}>
                                        {{ $level->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group mb-1">
                            <label class="control-label text-lg-right d-flex m-0" for="desc">
                                Keterangan
                                <span class="help-block ml-2">optional</span>
                            </label>
                            <textarea
                                name="desc"
                                id="desc"
                                class="form-control tbr_disables_resizing"
                                rows="3"
                                spellcheck="false"
                            >{{ $majors->desc }}</textarea>
                        </div>
                    </div>
                    <footer class="card-footer">
                        <div class="text-right">
                            <button type="button" anim="ripple" class="btn tbr_btn tbr_btn-light modal-dismiss d-inline-flex mr-2">
                                Batal
                            </button>
                            <button
                                type="submit"
                                anim="ripple"
                                class="btn tbr_btn tbr_btn-primary d-inline-flex tbr_btn_update"
                                onclick="specificForm(event, '.tbr-edit-form', '.tbr_btn_update')"
                            >
                                <span class="tbr_btn_text">Simpan</span>
                            </button>
                        </div>
                    </footer>
                </section>
            </form>
        @endisset
    </section>
</div>