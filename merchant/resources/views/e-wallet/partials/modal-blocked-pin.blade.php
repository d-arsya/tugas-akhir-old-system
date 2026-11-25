<div class="modal tbr_modal fade" id="modalBlockedPin" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-body">
                <img class="mx-auto d-block mb-3" src="{{ asset('assets/svg/icons/Secret-Key.svg') }}" alt="icon">
                <h5 class="tbr_weight-bold text-center">Akun Anda telah terblokir </h5>
                <p class="text-center mt-4 mb-4">Hubungi Admin untuk mengaktifkan kembali akun dompet digital Anda dan membuat pin baru.</p>
                <div class="d-flex justify-content-center mb-4 mt-5">
                    <a href="{{ route('transaction-history.index') }}" class="btn tbr_btn tbr_btn-info px-4 me-3">Kembali</a>
                </div>
            </div>
        </div>
    </div>
</div>
