<div id="edit-modal-grade" class="zoom-anim-dialog modal-block modal-block-sm mfp-hide tbr_custom_modal tbr_modal_zoom_anim tbr_edit_modal">
    <section class="card tbr_modal_content">
        @isset($grade_edits)
            <form action="{{ route('grade.update', $grade_edits->id) }}" method="POST" class="tbr-edit-form-grade">
                @csrf
                @method('PATCH')

                <section class="card">
                    <header class="card-header">
                        <h2 class="card-title">Edit kelas</h2>
                    </header>
                    <div class="card-body">
                        <div class="form-group">
                            <input type="hidden" name="id" id="id" value="{{ $grade_edits->id }}">
                            <label class="control-label text-lg-right d-flex m-0" for="edit-level-id">
                                Jenjang
                                <span class="help-block ml-2">required</span>
                            </label>
                            <select
                                name="level_id"
                                id="edit-level-id"
                                class="form-control"
                                data-plugin-selectTwo
                            >
                                <option value="" disabled title="Select" selected>Select</option>
                                @foreach ($level_edits_id as $level)
                                    <option value="{{ $level->id }}" {{ $level->id == $grade_edits->level_id ? 'selected' : '' }}>
                                        {{ $level->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group mb-1">
                            <label class="control-label text-lg-right d-flex m-0" for="edit-label">
                                Label Kelas
                                <span class="help-block ml-2">required</span>
                            </label>
                            <input
                                type="number"
                                name="label"
                                id="edit-label"
                                class="form-control"
                                autocomplete="off"
                                value="{{ $grade_edits->label }}"
                                spellcheck="false"
                                onkeypress="return isNumberKey(event)"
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
                                class="btn tbr_btn tbr_btn-primary d-inline-flex tbr_btn_update_grade"
                                onclick="specificForm(event, '.tbr-edit-form-grade', '.tbr_btn_update_grade')"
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