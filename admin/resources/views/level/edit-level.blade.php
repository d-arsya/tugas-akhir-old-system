<div id="edit-modal-level" class="zoom-anim-dialog modal-block modal-block-sm mfp-hide tbr_custom_modal tbr_modal_zoom_anim tbr_edit_modal">
    <section class="card tbr_modal_content">
        @isset($level_edits)
            <form action="{{ route('level.update', $level_edits->id) }}" method="post" class="tbr-edit-form-level">
                @csrf
                @method('PATCH')

                <section class="card">
                    <header class="card-header">
                        <h2 class="card-title">Edit keterangan</h2>
                    </header>
                    <div class="card-body">
                        <div class="form-group mb-4">
                            <label class="control-label text-lg-right d-flex m-0" for="name">
                                Nama Jenjang
                                <span class="help-block ml-2">required</span>
                            </label>
                            <input
                                type="text"
                                name="name"
                                id="name"
                                class="form-control"
                                autocomplete="off"
                                value="{{ $level_edits->name }}"
                                spellcheck="false"
                            >
                        </div>

                        <div class="form-group mb-1">
                            <label class="form-check-label" for="">
                                <span class="tbr_weight-semi-bold">PSB (Pendaftaran Santri Baru)</span>
                                <p class="mb-2 tbr_text-grey">Silakan pilih ingin ditampilkan pada halaman PSB atau tidak.</p>
                            </label>
                            <div class="custom-control custom-radio custom-control-inline">
                                <input
                                    type="radio"
                                    name="status"
                                    id="show_edit"
                                    class="custom-control-input"
                                    value="show"
                                    {{ $level_edits->status == 'show' ? "checked" : "" }}
                                >
                                <label class="custom-control-label" for="show_edit">Ditampilkan</label>
                            </div>
                            <div class="custom-control custom-radio custom-control-inline">
                                <input
                                    type="radio"
                                    name="status"
                                    id="hide_edit"
                                    class="custom-control-input"
                                    value="hide"
                                    {{ $level_edits->status == 'hide' ? "checked" : "" }}
                                >
                                <label class="custom-control-label" for="hide_edit">Tidak ditampilkan</label>
                            </div>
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
                                class="btn tbr_btn tbr_btn-primary d-inline-flex tbr_btn_update_level"
                                onclick="specificForm(event, '.tbr-edit-form-level', '.tbr_btn_update_level')"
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