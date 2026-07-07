<div class="modal tbr_modal fade" id="modalBlockedScan" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-body">
                <img class="mx-auto d-block mb-3" src="{{ asset('assets/svg/icons/ic_blocked.svg') }}" alt="icon">
                <h5 class="tbr_weight-bold text-center">Akun Santri Terblokir</h5>
                <p class="text-center mt-4 tbr_ewallet--warning">Hubungi Admin untuk mengaktifkan kembali akun dompet digital Anda dan membuat pin baru.</p>
                <div class="d-flex justify-content-center mb-4 mt-5">
                    <a href='{{ route('ewallet.index') }}' class="btn tbr_btn tbr_btn-danger px-4">
                        <div class="tbr_btn_text">Kembali</div>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
