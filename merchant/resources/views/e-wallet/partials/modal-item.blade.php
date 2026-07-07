<div class="modal tbr_modal fade" id="modalItem" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-body">
                <img class="mx-auto d-block mb-3" src="{{ asset('assets/svg/icons/eWallet-transaction.svg') }}"
                    alt="icon">
                <form action="{{ route('transactions.store') }}" method="post" autocomplete="off"
                    id="store-transaction-items">
                    @csrf
                    <h5 class="tbr_weight-bold text-center">Transaksi</h5>
                    <p class="text-center mb-5">Masukkan deskripsi dan nominal yang sesuai.</p>
                    <div id="newContentItem">
                        <div class="d-flex flex-column flex-md-row align-items-end" id="contentItem">
                            <div class="row flex-grow-1">
                                <div class="col-12 col-md-6">
                                    <label class="col-form-label" for="desc[]">Deskripsi <span
                                            class="tbr_text-grey text-small"> required</span></label>
                                    <input type="text" class="form-control" name="desc[]" value="" />
                                </div>
                                <div class="col-12 col-md-6">
                                    <label class="col-form-label" for="amount[]">Nominal <span
                                            class="tbr_text-grey text-small"> required</span></label>
                                    <div class="form-group">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                Rp
                                            </div>
                                            <input type="text" class="form-control number-separator" name="amount[]"
                                                id="amount-0">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="ms-4 mb-3 d-flex">
                                <button type="button" class="btn tbr_btn tbr_btn-light-danger p-2"
                                    id="removeContentItem">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M21 5.99991H16V4.32991C15.9765 3.68973 15.7002 3.08497 15.2316 2.64821C14.7629 2.21144 14.1402 1.97831 13.5 1.99991H10.5C9.85975 1.97831 9.23706 2.21144 8.76843 2.64821C8.2998 3.08497 8.02346 3.68973 8 4.32991V5.99991H3C2.73478 5.99991 2.48043 6.10527 2.29289 6.29281C2.10536 6.48034 2 6.7347 2 6.99991C2 7.26513 2.10536 7.51948 2.29289 7.70702C2.48043 7.89456 2.73478 7.99991 3 7.99991H4V18.9999C4 19.7956 4.31607 20.5586 4.87868 21.1212C5.44129 21.6838 6.20435 21.9999 7 21.9999H17C17.7956 21.9999 18.5587 21.6838 19.1213 21.1212C19.6839 20.5586 20 19.7956 20 18.9999V7.99991H21C21.2652 7.99991 21.5196 7.89456 21.7071 7.70702C21.8946 7.51948 22 7.26513 22 6.99991C22 6.7347 21.8946 6.48034 21.7071 6.29281C21.5196 6.10527 21.2652 5.99991 21 5.99991ZM10 4.32991C10 4.16991 10.21 3.99991 10.5 3.99991H13.5C13.79 3.99991 14 4.16991 14 4.32991V5.99991H10V4.32991ZM18 18.9999C18 19.2651 17.8946 19.5195 17.7071 19.707C17.5196 19.8946 17.2652 19.9999 17 19.9999H7C6.73478 19.9999 6.48043 19.8946 6.29289 19.707C6.10536 19.5195 6 19.2651 6 18.9999V7.99991H18V18.9999Z"
                                            fill="#FF8993" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="d-flex justify-content-center mb-5 pb-4 mt-2">
                        <a type="button" class="form-control lh-unset d-flex justify-content-between"
                            id="addContentItem">
                            <p class="text-center mb-0">Tambah Item</p>
                            <svg width="25" height="24" viewBox="0 0 25 24" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M12.5 19C12.2348 19 11.9804 18.8946 11.7929 18.7071C11.6054 18.5196 11.5 18.2652 11.5 18V6C11.5 5.73478 11.6054 5.48043 11.7929 5.29289C11.9804 5.10536 12.2348 5 12.5 5C12.7652 5 13.0196 5.10536 13.2071 5.29289C13.3946 5.48043 13.5 5.73478 13.5 6V18C13.5 18.2652 13.3946 18.5196 13.2071 18.7071C13.0196 18.8946 12.7652 19 12.5 19Z"
                                    fill="#CCCCCC" />
                                <path
                                    d="M6.5 13C6.23478 13 5.98043 12.8946 5.79289 12.7071C5.60536 12.5196 5.5 12.2652 5.5 12C5.5 11.7348 5.60536 11.4804 5.79289 11.2929C5.98043 11.1054 6.23478 11 6.5 11H18.5C18.7652 11 19.0196 11.1054 19.2071 11.2929C19.3946 11.4804 19.5 11.7348 19.5 12C19.5 12.2652 19.3946 12.5196 19.2071 12.7071C19.0196 12.8946 18.7652 13 18.5 13H6.5Z"
                                    fill="#CCCCCC" />
                            </svg>
                        </a>
                    </div>
                    <div class="d-flex justify-content-between mb-4">
                        <button type="button" class="btn tbr_btn tbr_btn-light-grey me-2" data-bs-toggle='modal'
                            data-bs-target='#modalCancel'>Batal</button>
                        <button type="submit" class="btn tbr_btn tbr_btn-info">
                            <div class="tbr_btn_text">Checkout</div>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
