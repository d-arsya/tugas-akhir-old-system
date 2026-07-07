<div id="tbr_update_invalid_status_modal" class="zoom-anim-dialog modal-block modal-block-lg mfp-hide tbr_custom_modal tbr_modal_zoom_anim tbr_modal_confirm tbr_modal_confirm-warning">
    <section class="card">
        <div class="card-body">
            <div class="tbr_confirm_icon text-center">
                <svg xmlns="http://www.w3.org/2000/svg" id="Group_76" data-name="Group 76" width="69" height="69" viewBox="0 0 69 69">
                    <rect id="Rectangle_64" data-name="Rectangle 64" width="69" height="69" fill="none" />
                    <circle id="Ellipse_5" data-name="Ellipse 5" cx="28.5" cy="28.5" r="28.5" transform="translate(6 6)" fill="#f8374b" opacity="0.2" />
                    <path id="Path_6" data-name="Path 6" d="M20.745,34.9a2.875,2.875,0,1,1-2.875,2.875A2.875,2.875,0,0,1,20.745,34.9Zm-4.051-3.254v-4.77h3.623a7.792,7.792,0,0,0,7.909-8.09,7.792,7.792,0,0,0-7.909-8.09c-4.649,0-7.849,3.5-7.849,8.09H7.336A12.746,12.746,0,0,1,20.317,5.922a12.861,12.861,0,1,1,0,25.72Z" transform="translate(13.755 11.104)" fill="#f8374b" fill-rule="evenodd" />
                </svg>
            </div>
            <div class="tbr_confirm_contents text-center">
                <div class="tbr_confirm_title">
                    Konfirmasi <span class="tbr_label tbr_label-danger">Gagal</span>
                </div>
                <div class="text-center">
                    Transaksi akan diubah statusnya menjadi gagal. Apakah benar ingin mengubahnya?
                </div>
            </div>
            <form action="{{ route('ewallet.transactionUpdate', $ewalletTransaction->id) }}" method="post" id="tbr_update_invalid_status_form">
                @csrf
                @method('PATCH')
                <input type="hidden" name="status" value="invalid">
                <div id="tbr_invalid_transaction_textarea">
                    <p class="tbr_weight-italic tbr_text-grey text-center mb-2">Berikan catatan kenapa transaksi ini dikatakan gagal</p>
                    <textarea name="invalid_note" id="invalid_note"></textarea>
                </div>
                <div class="tbr_confirm_actions text-center mt-4">
                    <button type="button" anim="ripple" class="btn tbr_btn tbr_btn-light modal-dismiss d-inline-flex mr-2">
                        Batal
                    </button>
                    <button type="submit" anim="ripple" class="btn tbr_btn tbr_btn-warning d-inline-flex" onclick="specificForm(event, '#tbr_update_invalid_status_form', $(this))">
                        <span class="tbr_btn_text">Ya, benar</span>
                    </button>
                </div>
            </form>
        </div>
    </section>
</div>