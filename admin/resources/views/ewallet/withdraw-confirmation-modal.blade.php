<div class="modal tbr_custom_modal fade" id="tbr_withdraw_confirmation_modal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content" style="border-radius: 20px;">
            <div class="modal-body">
                <div class="tbr_confirm_icon mb-3 text-center">
                    <svg width="67" height="67" viewBox="0 0 67 67" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path opacity="0.3" d="M33.5 62C49.2401 62 62 49.2401 62 33.5C62 17.7599 49.2401 5 33.5 5C17.7599 5 5 17.7599 5 33.5C5 49.2401 17.7599 62 33.5 62Z" fill="#FFA800"/>
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M33.409 44.978C33.9776 44.978 34.5335 45.1466 35.0063 45.4625C35.4791 45.7784 35.8476 46.2274 36.0652 46.7528C36.2828 47.2781 36.3397 47.8562 36.2288 48.4139C36.1178 48.9716 35.844 49.4838 35.4419 49.8859C35.0399 50.288 34.5276 50.5618 33.9699 50.6727C33.4122 50.7837 32.8341 50.7267 32.3088 50.5091C31.7834 50.2915 31.3344 49.923 31.0185 49.4502C30.7026 48.9775 30.534 48.4216 30.534 47.853C30.534 47.0905 30.8369 46.3592 31.3761 45.82C31.9152 45.2809 32.6465 44.978 33.409 44.978ZM29.358 41.724V36.954H32.981C34.0396 36.9707 35.0906 36.7714 36.0696 36.3684C37.0487 35.9654 37.9353 35.3671 38.6755 34.61C39.4156 33.853 39.9937 32.953 40.3745 31.9651C40.7552 30.9771 40.9306 29.922 40.89 28.864C40.9306 27.806 40.7552 26.7508 40.3745 25.7629C39.9937 24.775 39.4156 23.875 38.6755 23.1179C37.9353 22.3608 37.0487 21.7625 36.0696 21.3595C35.0906 20.9565 34.0396 20.7573 32.981 20.774C28.332 20.774 25.132 24.274 25.132 28.864H20C19.9839 27.1603 20.3096 25.4707 20.9577 23.895C21.6059 22.3193 22.5634 20.8896 23.7735 19.6903C24.9837 18.491 26.4221 17.5465 28.0035 16.9127C29.585 16.2788 31.2775 15.9685 32.981 16C34.6833 15.9788 36.3729 16.2957 37.9517 16.9325C39.5306 17.5692 40.9673 18.5131 42.1786 19.7094C43.3899 20.9056 44.3516 22.3305 45.008 23.9013C45.6644 25.4721 46.0024 27.1576 46.0024 28.86C46.0024 30.5624 45.6644 32.2479 45.008 33.8187C44.3516 35.3895 43.3899 36.8143 42.1786 38.0106C40.9673 39.2069 39.5306 40.1508 37.9517 40.7875C36.3729 41.4243 34.6833 41.7412 32.981 41.72L29.358 41.724Z" fill="#FFA800"/>
                    </svg>
                </div>
                <h5 class="tbr_weight-bold text-center mb-4">Konfirmasi</h5>
                <div class="d-flex justify-content-center">
                    <div class="row w-100">
                        <div class="col-lg-1 col-md-1 col-sm-0">

                        </div>
                        <div class="col-5">
                            <p>ID eWallet</p>
                        </div>
                        <div class="col-1">
                            :
                        </div>
                        <div class="col-5">
                            {{ $ewallet->unique_id }}
                        </div>
                    </div>
                </div>
                <div class="d-flex justify-content-center">
                    <div class="row w-100">
                        <div class="col-lg-1 col-md-1 col-sm-0">

                        </div>
                        <div class="col-5">
                            <p>Total Pembayaran</p>
                        </div>
                        <div class="col-1">
                            :
                        </div>
                        <div class="col-5">
                            <p id="withdraw-amount">Rp 0</p>
                        </div>
                    </div>
                </div>
                <div class="d-flex justify-content-center">
                    <div class="row w-100">
                        <div class="col-lg-1 col-md-1 col-sm-0">

                        </div>
                        <div class="col-5">
                            <p>Metode</p>
                        </div>
                        <div class="col-1">
                            :
                        </div>
                        <div class="col-5">
                            Cash
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-center">
                    <p class="text-center w-75">
                        Transaksi penarikan saldo akan diproses.<br>
                        Apakah benar ingin melanjutkannya?
                    </p>
                </div>

                <div class="justify-content-center">
                    <div class="d-flex justify-content-center px-3">
                        <button anim="ripple" class="btn tbr_btn tbr_btn-light mr-4" data-dismiss="modal">Batal</button>
                        <button type="submit" anim="ripple" class="btn tbr_btn tbr_btn-warning">
                            <div class="tbr_btn_text">Konfirmasi</div>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
