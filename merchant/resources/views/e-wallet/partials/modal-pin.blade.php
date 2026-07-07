<div class="modal tbr_modal fade" id="modalPin" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-body">
                <img class="mx-auto d-block mb-3" src="{{ asset('assets/svg/icons/Secret-Key.svg') }}" alt="icon">
                <h5 class="tbr_weight-bold text-center">Masukkan Pin</h5>
                <p class="text-center mt-4 mb-4">Memastikan bahwa benar dompet ini milik kamu.</p>
                <div class="tbr_label tbr_label-danger w-100 text-center mb-4 py-2 d-none tbr_alert--wrapper"></div>
                <div class="tbr_pincode" id="tbr_ewallet_pin"></div>
                <div class="d-flex justify-content-between mb-4 mt-5">
                    <button class="btn tbr_btn tbr_btn-light-grey px-4 me-3" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn tbr_btn tbr_btn-info px-4" id="buttonPay">
                        <div class="tbr_btn_text">Bayar</div>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
