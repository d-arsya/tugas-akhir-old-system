<div class="modal tbr_modal fade" id="tbr_top_up_modal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-body">
                <img class="mx-auto d-block mb-3" src="{{ asset('assets/svg/icons/eWallet-Top-Up.svg') }}" alt="icon">
                <form action="{{ route('ewallet.storeTopUpBankTransfer') }}" method="post" autocomplete="off">
                    @csrf
                    <h5 class="tbr_weight-bold text-center">Isi saldo</h5>
                    <p class="text-center">Masukkan nominal yang ingin kamu kehendaki</p>
                    <div class="form-group tbr_w-lg-290px mx-auto my-3">
                        <div class="input-group">
                            <div class="input-group-prepend">
                                Rp
                            </div>
                            <input type="text" class="form-control number-separator" name="amount">
                        </div>
                    </div>
                    <div class="d-flex justify-content-center mb-4">
                        <button class="btn tbr_btn tbr_btn-light-grey mr-2" data-dismiss="modal">Batal</button>
                        <button type="submit" class="btn tbr_btn tbr_btn-info">
                            <div class="tbr_btn_text">Selanjutnya</div>
                        </button>
                    </div>
                    <p class="text-center">
                        Kamu belum tau langkah-langkah dalam mengisi saldo?
                    </p>
                    <div class="d-flex justify-content-center">
                        <a href="{{ route('ewallet.topUpBankTransfer') }}" class="btn tbr_btn tbr_btn-light-info">Baca Panduan</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>