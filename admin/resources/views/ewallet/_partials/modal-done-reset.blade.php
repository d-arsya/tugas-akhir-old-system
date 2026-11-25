<div class="modal tbr_custom_modal fade" id="modalDoneReset" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content" style="border-radius: 20px;">
            <div class="modal-body">
                <img class="mx-auto d-block mb-3" src="{{ asset('assets/svg/icons/ic_done.svg') }}" alt="icon">
                <h5 class="tbr_weight-bold text-center">Pin telah berhasil direset</h5>
                <p class="text-center">Silakan gunakan pin untuk melakukan tarik saldo {{ $ewallet->ewalletable_type == 'App\Models\Merchant' ? 'merchant' : ($ewallet->ewalletable_type == 'App\Models\Student' ? 'santri' : '-') }}.</p>
                <div class="d-flex justify-content-center px-3">
                    <a href="" anim="ripple" class="btn tbr_btn tbr_btn-info">
                        <div class="tbr_btn_text">Kembali</div>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
