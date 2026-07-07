<div id="edit-modal-sub-grade" class="zoom-anim-dialog modal-block modal-block-sm mfp-hide tbr_custom_modal tbr_modal_zoom_anim tbr_edit_modal">
    <section class="card tbr_modal_content">
        @isset($sub_grade)
            <form action="{{ route('sub-grade.update', $sub_grade->id) }}" method="POST" class="tbr-edit-form-sub-grade">
                @csrf
                @method('PATCH')

                <section class="card">
                    <header class="card-header">
                        <h2 class="card-title">Edit Subkelas</h2>
                    </header>
                    <div class="card-body">
                        <div class="form-group mb-1">
                            <label class="control-label text-lg-right d-flex m-0" for="sub-grade">
                                Label Subkelas
                                <span class="help-block ml-2">required</span>
                            </label>
                            <input
                                type="text"
                                name="label"
                                id="label"
                                class="form-control"
                                autocomplete="off"
                                value="{{ $sub_grade->label }}"
                                spellcheck="false"
                            >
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
                                class="btn tbr_btn tbr_btn-primary d-inline-flex tbr_btn_update_sub_grade"
                                onclick="specificForm(event, '.tbr-edit-form-sub-grade', '.tbr_btn_update_sub_grade')"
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