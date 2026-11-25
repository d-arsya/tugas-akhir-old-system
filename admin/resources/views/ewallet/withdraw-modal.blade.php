<div class="modal tbr_custom_modal fade" id="tbr_withdraw_modal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content" style="border-radius: 20px;">
            <div class="modal-body">
                <img class="mx-auto d-block mb-3" src="{{ asset('assets/svg/icons/eWallet-With-Draw.svg') }}" alt="icon">
                <form action="{{ route('ewallet.validatePinConfirm', $ewallet->id) }}" method="post" autocomplete="off">
                    @csrf
                    <h5 class="tbr_weight-bold text-center">Tarik saldo</h5>
                    <p class="text-center">Masukkan nominal sesuai dengan uang <br>
                        yang ingin ditarik oleh {{ $ewallet->ewalletable_type == 'App\Models\Student' ? 'santri' : 'merchant' }}.</p>
                    <div class="form-group tbr_w-lg-290px my-4 px-3">
                        <label
                            class="control-label text-lg-right d-flex m-0"
                            for="amount"
                        >
                            Nominal
                            <span class="help-block ml-2">required</span>
                        </label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                Rp
                            </div>
                            <input type="text" class="form-control number-separator" name="amount" id="amount">
                        </div>
                    </div>
                    <div class="d-flex justify-content-between px-3">
                        <button anim="ripple" class="btn tbr_btn tbr_btn-light mr-2" data-dismiss="modal">Batal</button>
                        <button type="submit" anim="ripple" class="btn tbr_btn tbr_btn-info">
                            <div class="tbr_btn_text">Selanjutnya</div>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>