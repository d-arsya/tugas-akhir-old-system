<div class="modal tbr_custom_modal fade" id="modalResetPin" tabindex="-1" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog modal-lg">
        <div class="modal-content" style="border-radius: 20px;">
            <div class="modal-body">
                <img class="mx-auto d-block mb-3" src="{{ asset('assets/svg/icons/ic_pin.svg') }}" alt="icon">
                <form action="{{ route('ewallet.withdraw', $ewallet->id) }}" method="post" autocomplete="off">
                    @csrf
                    <h5 class="tbr_weight-bold text-center" id="title">Reset Pin</h5>
                    <p class="text-center" id="subtitle">Ubah pin dompet untuk menarik saldo {{ $ewallet->ewalletable_type == 'App\Models\Merchant' ? 'merchant' : ($ewallet->ewalletable_type == 'App\Models\Student' ? 'santri' : '-') }}.</p>
                    <div class="tbr_alert_wrapper"></div>
                    <div class="my-3">
                        <div class="tbr_pincode" id="tbr_ewallet_pin"></div>
                        <div class="tbr_pincode d-none" id="tbr_ewallet_pin2"></div>
                    </div>
                    <div class="d-flex justify-content-between px-3">
                        <button type="button" anim="ripple" class="btn tbr_btn tbr_btn-light mr-2" id="buttonBackReset">Batal</button>
                        <a href="#" data-url="{{ route('ewallet.resetPin', $ewallet->id) }}" anim="ripple"
                            class="btn tbr_btn tbr_btn-info tbr_withdraw_validate_pin_btn">
                            <div class="tbr_btn_text">Selanjutnya</div>
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
