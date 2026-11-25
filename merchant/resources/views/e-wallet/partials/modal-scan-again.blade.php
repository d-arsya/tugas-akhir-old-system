<div class="modal tbr_modal fade" id="modalScanAgain" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-body">
                <img class="mx-auto d-block mb-3" src="{{ asset('assets/svg/icons/ic_people.svg') }}" alt="icon">
                <h5 class="tbr_weight-bold text-center">Data Tidak Ditemukan</h5>
                <p class="text-center mt-4 tbr_ewallet--warning">Data santri tidak ditemukan, silakan melakukan scan
                    ulang barcode santri</p>
                <div class="d-flex justify-content-center mb-4 mt-5">
                    <button type="button" class="btn tbr_btn tbr_btn-warning px-4" data-bs-dismiss='modal'>
                        <div class="tbr_btn_text" onclick="scanAgain()">Scan Ulang</div>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
