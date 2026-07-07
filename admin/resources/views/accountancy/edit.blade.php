<div id="edit-modal-accountancy" class="zoom-anim-dialog modal-block modal-block-sm mfp-hide tbr_custom_modal tbr_modal_zoom_anim tbr_edit_modal">
    <section class="card tbr_modal_content">
        @isset($accountancy)
            <form action="{{ route('accountancy.update', $accountancy->id) }}" method="POST" class="tbr-edit-form-accountancy">
                @csrf
                @method('PATCH')

                <section class="card">
                    <header class="card-header">
                        <h2 class="card-title">Edit akun</h2>
                        <span>{{ $accountancy->is_parent == 1 ? 'Induk akun' : 'Anak akun' }}</span>
                    </header>
                    <div class="card-body">
                        <div class="form-group mb-3">
                            <label
                                class="control-label text-lg-right d-flex m-0"
                                for="edit_name"
                            >
                                Nama
                                <span class="help-block ml-2">required</span>
                            </label>
                            <input
                                type="text"
                                name="name"
                                id="edit_name"
                                class="form-control"
                                autocomplete="off"
                                spellcheck="false"
                                value="{{ $accountancy->name }}"
                            >
                        </div>

                        @if ($accountancy->parent_id != NULL)
                        <div class="justify-content-center mb-4" id="childData">
                            <div class="card tbr_card">
                                <div class="card-body p-3">
                                    <div class="form-group">
                                        <label
                                            class="control-label text-lg-right d-flex m-0"
                                            for="edit_parent_id"
                                        >
                                            Pilih induk akun
                                            <span class="help-block ml-2">required</span>
                                        </label>
                                        <select
                                            name="parent_id"
                                            id="edit_parent_id"
                                            class="form-control"
                                            data-plugin-selectTwo
                                        >
                                                @foreach ($accounts as $account)
                                                <option value="{{ $account->id }}" {{ $accountancy->parent_id == $account->id ? 'selected' : '' }}>{{ $account->name }}</option>
                                                @endforeach
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label class="control-label d-block mb-3">
                                            <div class="d-flex align-items-center flex-wrap">
                                                <span>Pengelompokan</span>
                                            </div>
                                        </label>
                                        <div class="form-check form-check-inline">
                                            <div class="custom-control custom-radio mr-2">
                                                <input
                                                    type="radio"
                                                    name="group"
                                                    id="income"
                                                    class="custom-control-input"
                                                    value="income"
                                                    {{ $accountancy->group == 'income' ? 'checked' : '' }}
                                                >
                                                <label class="custom-control-label" for="income">Pemasukan</label>
                                            </div>
                                            <div class="custom-control custom-radio">
                                                <input
                                                    type="radio"
                                                    name="group"
                                                    id="expense"
                                                    class="custom-control-input"
                                                    value="expense"
                                                    {{ $accountancy->group == 'expense' ? 'checked' : '' }}
                                                >
                                                <label class="custom-control-label" for="expense">Pengeluaran</label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card tbr_card mb-2">
                                        <div class="card-body p-2">
                                            <div class="custom-control custom-checkbox">
                                                <input type="hidden" name="is_student_cost" value="0">
                                                <input type="checkbox" class="custom-control-input" name="is_student_cost" id="is_student_cost" value="1" {{ $accountancy->is_student_cost == 1 ? 'checked' : '' }}>
                                                <label class="custom-control-label" for="is_student_cost">Tetapkan sebagai biaya santri</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif


                        <div class="form-group">
                            <label
                                class="control-label text-lg-right d-flex m-0"
                                for="edit_note"
                            >
                                Keterangan
                                <span class="help-block ml-2">optional</span>
                            </label>
                            <textarea
                                name="note"
                                id="edit_note"
                                class="form-control"
                                autocomplete="off"
                                spellcheck="false"
                            >{{ $accountancy->note }}</textarea>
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
                                class="btn tbr_btn tbr_btn-primary d-inline-flex tbr_btn_update_accountancy"
                                onclick="specificForm(event, '.tbr-edit-form-accountancy', '.tbr_btn_update_accountancy')"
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