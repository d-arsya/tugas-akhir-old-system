<div class="modal tbr_modal fade" id="modalCancel" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-body">
                <img class="mx-auto d-block mb-3" src="{{ asset('assets/svg/icons/ic_confirmation.svg') }}" alt="icon">
                <h5 class="tbr_weight-bold text-center">Konfirmasi</h5>
                <p class="text-center mt-4">Jika transaksi dibatalkan, data akan terhapus.<br>
                    Apakah Anda yakin akan membatalkan transaksi ini?</p>
                <div class="d-flex justify-content-center mb-4 mt-5">
                    <a id="cancelButton" class="btn tbr_btn tbr_btn-light-grey px-4 me-3"
                        data-url="{{ route('transaction-history.destroy', ['transaction_history' => $ewalletTransaction->id]) }}">Ya</a>
                    <button type="button" class="btn tbr_btn tbr_btn-warning px-4" data-bs-dismiss="modal">
                        <div class="tbr_btn_text">Tidak</div>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
