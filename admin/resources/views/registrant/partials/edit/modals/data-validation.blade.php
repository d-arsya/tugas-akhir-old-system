<div
    id="modalDataValidation"
    class="zoom-anim-dialog modal-block modal-block-lg mfp-hide tbr_custom_modal tbr_modal_zoom_anim"
>
    <form
        action="{{ route('registrant.updateStatusData', $registrant->id) }}"
        method="POST"
        id="data-validation-form"
    >
        @csrf
        @method('PATCH')
        <section class="card">
            <header class="card-header flex-wrap">
                <h2 class="card-title">Pengaturan validasi data</h2>
                <span class="tbr_text-grey">{{ $registrant->fullname }}</span>
            </header>
            <div class="card-body">
                <div class="row justify-content-center">
                    <div class="col-xl-9 col-lg-9 col-md-12 col-12">
                        <div class="form-group">
                            <input type="hidden" name="data_validation" value="">
                            <div class="tbr_mega_radio tbr_mega_radio_inline">
                                <div class="custom-control custom-radio d-flex">
                                    <input
                                        type="radio"
                                        id="cash"
                                        name="data_validation"
                                        value="invalid"
                                        class="custom-control-input"
                                        {{ $registrant->data_validation == 'invalid' ? 'checked' : '' }}
                                    >
                                    <label
                                        class="custom-control-label"
                                        for="cash"
                                    >
                                        <p class="mb-1 tbr_weight-semi-bold">Data belum valid</p>
                                        <p class="mb-0 tbr_text-grey tbr_weight-italic">
                                            Formulir perbaikan data akan diaktifkan.
                                        </p>
                                        <span class="tbr_mr_border"></span>
                                    </label>
                                </div>
                                <div class="custom-control custom-radio d-flex">
                                    <input
                                        type="radio"
                                        id="transfer"
                                        name="data_validation"
                                        value="valid"
                                        class="custom-control-input"
                                        {{ $registrant->data_validation == 'valid' ? 'checked' : '' }}
                                    >
                                    <label
                                        class="custom-control-label"
                                        for="transfer"
                                    >
                                        <p class="mb-1 tbr_weight-semi-bold">Data sudah valid</p>
                                        <p class="mb-0 tbr_text-grey tbr_weight-italic">
                                            Data sudah benar dan bisa lanjut ke tahap berikutnya.
                                        </p>
                                        <span class="tbr_mr_border"></span>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="tbr_visibility_area">
                    <hr class="tbr_divider_solid mt-4 mt-sm-2 mb-3">
                    <p class="tbr_weight-italic tbr_text-grey mb-2">
                        Berikan catatan kepada pendaftar data apa saja yang tidak valid sehingga pendaftar dapat memperbaikinya.
                    </p>
                    <div class="form-group">
                        <textarea
                            name="data_validation_note"
                            id="data_validation_note"
                            class="form-control tbr_disables_resizing summernote d-none"
                            rows="2"
                            {{ $registrant->data_validation == 'invalid' ? '' : 'disabled' }}
                        >{{ $registrant->data_validation_note }}</textarea>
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
                        onclick="specificForm(event, '#data-validation-form', $(this))"
                    >
                        <span class="tbr_btn_text">Simpan</span>
                    </button>
                </div>
            </footer>
        </section>
    </form>
</div>