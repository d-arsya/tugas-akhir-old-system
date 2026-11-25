<div class="modal tbr_custom_modal fade" id="tbr_withdraw_confirmation_modal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content" style="border-radius: 20px;">
            <div class="modal-body">
                <img class="mx-auto d-block mb-3" src="{{ asset('assets/svg/icons/eWallet-With-Draw.svg') }}" alt="icon">
                <form action="{{ route('ewallet.withdraw', $ewallet->id) }}" method="post" autocomplete="off">
                    @csrf
                    <h5 class="tbr_weight-bold text-center">Tarik saldo</h5>
                    <p class="text-center">Masukkan nominal sesuai dengan uang <br>
                        yang ingin ditarik dari {{ $ewallet->ewalletable_type == 'App\Models\Student' ? 'santri' : 'merchant' }}.</p>
                    <div class="tbr_alert_wrapper"></div>
                    <div class="my-3">
                        <div class="tbr_pincode" id="tbr_ewallet_pin"></div>
                    </div>
                    <div class="d-flex justify-content-between px-3">
                        <button anim="ripple" class="btn tbr_btn tbr_btn-light mr-2" data-dismiss="modal">Batal</button>
                        <a href="#" data-url="{{ route('ewallet.validatePin', $ewallet->id) }}" anim="ripple" class="btn tbr_btn tbr_btn-info tbr_withdraw_validate_pin_btn">
                            <div class="tbr_btn_text">Konfirmasi</div>
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>