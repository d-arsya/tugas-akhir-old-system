<div class="modal tbr_modal fade" id="modalBalanceLow" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-body">
                <img class="mx-auto d-block mb-3" src="{{ asset('assets/svg/icons/ic_balance.svg') }}" alt="icon">
                <h5 class="tbr_weight-bold text-center">Saldo Tidak Mencukupi</h5>
                <p class="text-center mt-4 mb-4">Silakan melakukan isi ulang saldo terlebih dahulu untuk melanjutkan transaksi. </p>
                <div class="d-flex justify-content-center mb-4 mt-5">
                    <a href="{{ route('ewallet.index') }}" class="btn tbr_btn tbr_btn-info px-4 me-3">Kembali</a>
                </div>
            </div>
        </div>
    </div>
</div>
