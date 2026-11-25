<div
    id="modalTestRegular"
    class="zoom-anim-dialog modal-block modal-block-sm mfp-hide tbr_custom_modal tbr_modal_zoom_anim"
>
    <form
        action="{{ route('registrant.updateStatusData', $registrant->id) }}"
        method="POST"
        id="regular-test-form"
    >
        @csrf
        @method('PATCH')
        <section class="card">
            <header class="card-header">
                <h2 class="card-title">Tes Reguler</h2>
                <span class="tbr_text-grey">{{ $registrant->fullname }}</span>
            </header>
            <div class="card-body">
                <input type="hidden" name="regular_test" value="">
                <div class="form-group">
                    <div class="tbr_mega_radio">
                        <div class="custom-control custom-radio d-flex mb-5">
                            <input
                                type="radio"
                                id="regular-failed"
                                name="regular_test"
                                value="failed"
                                class="custom-control-input"
                                {{ $registrant->regular_test == 'failed' ? 'checked' : '' }}
                            >
                            <label
                                class="custom-control-label"
                                for="regular-failed"
                            >
                                <p class="mb-1 tbr_weight-semi-bold">Tidak Lolos</p>
                                <p class="mb-0 tbr_text-grey tbr_weight-italic">
                                    Kemungkinan besar calon santri tidak diterima.
                                </p>
                                <span class="tbr_mr_border"></span>
                            </label>
                        </div>
                        <div class="custom-control custom-radio d-flex mb-4">
                            <input
                                type="radio"
                                id="regular-success"
                                name="regular_test"
                                value="success"
                                class="custom-control-input"
                                {{ $registrant->regular_test == 'success' ? 'checked' : '' }}
                            >
                            <label
                                class="custom-control-label"
                                for="regular-success"
                            >
                                <p class="mb-1 tbr_weight-semi-bold">Lolos</p>
                                <p class="mb-0 tbr_text-grey tbr_weight-italic">
                                    Dinyatakan telah lolos tes regular dan dapat diterima.
                                </p>
                                <span class="tbr_mr_border"></span>
                            </label>
                        </div>
                    </div>
                </div>
            </div>
            <footer class="card-footer">
                <div class="text-right">
                    <button
                        type="button"
                        anim="ripple"
                        class="btn tbr_btn tbr_btn-light modal-dismiss d-inline-flex mr-2"
                    >
                        Batal
                    </button>
                    <button
                        type="submit"
                        anim="ripple"
                        class="btn tbr_btn tbr_btn-primary d-inline-flex"
                        onclick="specificForm(event, '#regular-test-form', $(this))"
                    >
                        <span class="tbr_btn_text">Simpan</span>
                    </button>
                </div>
            </footer>
        </section>
    </form>
</div>