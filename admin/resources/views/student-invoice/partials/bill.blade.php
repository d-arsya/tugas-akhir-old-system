<div class="tbr_card_intro">
    <div class="tbr_title">
        <span id="count">50</span>
        Tagihan
    </div>
    <p class="tbr_text-grey m-0">Dimunculkan dari total {{ count($invoice) }} tagihan.</p>
</div>
<div class="row align-items-center justify-content-between">
    <div class="col-md-3">
        <form action="{{ route('studentInvoice.getDataInvoice') }}" method="POST" id="tbr_make-transaction" data-redirect="{{ route('studentInvoice.createTransaction', $studentGrade->id) }}" class="mb-3 mb-md-0 tbr_make-transaction">
            @csrf
            <div class="ids" id="ids">
            </div>
            <input type="hidden" name="student_id" value="{{ $studentGrade->id }}">
            <div id="tbr_bulk_action" class="tbr_bulk_action mb-2">
                <button type="submit" class="btn tbr_btn tbr_btn-primary btn-make-transaction mt-3" onclick="specificForm(event, '.tbr_make-transaction', '.btn-make-transaction')">
                    <span class="tbr_btn_text">Buat Pembayaran</span>
                </button>
            </div>
        </form>
    </div>
    <div class="col-md-6 text-md-right">
        <div class="mb-3 mb-md-0">
            <p class="tbr_text-grey mb-2 mr-2 d-md-inline">Tampilkan / Sembunyikan:</p>
            <div class="d-md-inline">
                <a
                    class="btn tbr_btn tbr_btn-light-success d-inline-flex tbr_paid tbr_deactive mr-2 p-2"
                    onclick="changePaid()"
                    data-toggle="tooltip"
                    data-placement="top"
                    title="Tagihan sudah dibayar"
                >
                    <svg class="invisible-icon" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
                        <g id="Layer_2" data-name="Layer 2" opacity="0.8">
                            <g id="eye-off">
                                <rect id="Rectangle_3256" data-name="Rectangle 3256" width="24" height="24" fill="#28af52" opacity="0"/>
                                <path id="Path_1046" data-name="Path 1046" d="M4.71,3.29A1,1,0,1,0,3.29,4.71l5.63,5.63a3.5,3.5,0,0,0,4.74,4.74l5.63,5.63a1,1,0,1,0,1.42-1.42ZM12,13.5A1.5,1.5,0,0,1,10.5,12v-.07l1.56,1.56Z" fill="#28af52"/>
                                <path id="Path_1047" data-name="Path 1047" d="M12.22,17c-4.3.1-7.12-3.59-8-5A13.7,13.7,0,0,1,6.46,9.28L5,7.87A15.89,15.89,0,0,0,2.13,11.5a1,1,0,0,0,0,1c.63,1.09,4,6.5,9.89,6.5h.25a9.48,9.48,0,0,0,3.23-.67l-1.58-1.58a7.74,7.74,0,0,1-1.7.25Z" fill="#28af52"/>
                                <path id="Path_1048" data-name="Path 1048" d="M21.87,11.5C21.23,10.39,17.7,4.82,11.73,5a9.48,9.48,0,0,0-3.23.67l1.58,1.58A7.74,7.74,0,0,1,11.78,7c4.29-.11,7.11,3.59,8,5a13.7,13.7,0,0,1-2.29,2.72L19,16.13a15.89,15.89,0,0,0,2.91-3.63,1,1,0,0,0-.04-1Z" fill="#28af52"/>
                            </g>
                        </g>
                    </svg>
                    <svg class="visible-icon d-none" id="Layer_2" data-name="Layer 2" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
                        <g id="eye">
                            <rect id="Rectangle_3257" data-name="Rectangle 3257" width="24" height="24" fill="#fff" opacity="0"/>
                            <path id="Path_1049" data-name="Path 1049" d="M21.87,11.5c-.64-1.11-4.16-6.68-10.14-6.5C6.2,5.14,3,10,2.13,11.5a1,1,0,0,0,0,1c.63,1.09,4,6.5,9.89,6.5h.25c5.53-.14,8.74-5,9.6-6.5A1,1,0,0,0,21.87,11.5ZM12.22,17c-4.31.1-7.12-3.59-8-5,1-1.61,3.61-4.9,7.61-5,4.29-.11,7.11,3.59,8,5-1.03,1.61-3.61,4.9-7.61,5Z" fill="#fff"/>
                            <path id="Path_1050" data-name="Path 1050" d="M12,8.5A3.5,3.5,0,1,0,15.5,12,3.5,3.5,0,0,0,12,8.5Zm0,5A1.5,1.5,0,1,1,13.5,12,1.5,1.5,0,0,1,12,13.5Z" fill="#fff"/>
                        </g>
                    </svg>
                </a>
                <a
                    class="btn tbr_btn tbr_btn-light-primary d-inline-flex tbr_unpaid tbr_deactive mr-2 p-2"
                    onclick="changeUnPaid()"
                    data-toggle="tooltip"
                    data-placement="left"
                    title="Tagihan belum masuk masa pengingat"
                >
                    <svg class="invisible-icon" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
                        <g id="Layer_2" data-name="Layer 2" opacity="0.8">
                            <g id="eye-off">
                                <rect id="Rectangle_3256" data-name="Rectangle 3256" width="24" height="24" fill="#28af52" opacity="0"/>
                                <path id="Path_1046" data-name="Path 1046" d="M4.71,3.29A1,1,0,1,0,3.29,4.71l5.63,5.63a3.5,3.5,0,0,0,4.74,4.74l5.63,5.63a1,1,0,1,0,1.42-1.42ZM12,13.5A1.5,1.5,0,0,1,10.5,12v-.07l1.56,1.56Z" fill="#E4007E"/>
                                <path id="Path_1047" data-name="Path 1047" d="M12.22,17c-4.3.1-7.12-3.59-8-5A13.7,13.7,0,0,1,6.46,9.28L5,7.87A15.89,15.89,0,0,0,2.13,11.5a1,1,0,0,0,0,1c.63,1.09,4,6.5,9.89,6.5h.25a9.48,9.48,0,0,0,3.23-.67l-1.58-1.58a7.74,7.74,0,0,1-1.7.25Z" fill="#E4007E"/>
                                <path id="Path_1048" data-name="Path 1048" d="M21.87,11.5C21.23,10.39,17.7,4.82,11.73,5a9.48,9.48,0,0,0-3.23.67l1.58,1.58A7.74,7.74,0,0,1,11.78,7c4.29-.11,7.11,3.59,8,5a13.7,13.7,0,0,1-2.29,2.72L19,16.13a15.89,15.89,0,0,0,2.91-3.63,1,1,0,0,0-.04-1Z" fill="#E4007E"/>
                            </g>
                        </g>
                    </svg>
                    <svg class="visible-icon d-none" id="Layer_2" data-name="Layer 2" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
                        <g id="eye">
                            <rect id="Rectangle_3257" data-name="Rectangle 3257" width="24" height="24" fill="#fff" opacity="0"/>
                            <path id="Path_1049" data-name="Path 1049" d="M21.87,11.5c-.64-1.11-4.16-6.68-10.14-6.5C6.2,5.14,3,10,2.13,11.5a1,1,0,0,0,0,1c.63,1.09,4,6.5,9.89,6.5h.25c5.53-.14,8.74-5,9.6-6.5A1,1,0,0,0,21.87,11.5ZM12.22,17c-4.31.1-7.12-3.59-8-5,1-1.61,3.61-4.9,7.61-5,4.29-.11,7.11,3.59,8,5-1.03,1.61-3.61,4.9-7.61,5Z" fill="#fff"/>
                            <path id="Path_1050" data-name="Path 1050" d="M12,8.5A3.5,3.5,0,1,0,15.5,12,3.5,3.5,0,0,0,12,8.5Zm0,5A1.5,1.5,0,1,1,13.5,12,1.5,1.5,0,0,1,12,13.5Z" fill="#fff"/>
                        </g>
                    </svg>
                </a>
            </div>
        </div>
    </div>
</div>
<div class="row mt-2 mb-2">
    <div class="col-md-2">
        <div class="mb-2">
            <select name="show_entry_bill" id="show_entry_bill" class="w-75" data-plugin-SelectTwo>
                <option value="10">10</option>
                <option value="25">25</option>
                <option value="50">50</option>
                <option value="100">100</option>
            </select>
        </div>
    </div>
    <div class="col-md-7">
        <div class="row justify-content-end">
            <div class="col-md-5">
                <div class="mb-2">
                    <select name="cost" id="cost" class="w-100" data-plugin-SelectTwo>
                        <option value="" selected>Nama Biaya</option>
                        @foreach ($bills as $bill)
                            <option value="{{ $bill->name }}">{{ $bill->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <input class="form-control mb-2" type="text" name="search_filter_bill" id="search_filter_bill" placeholder="Search">
    </div>
</div>
<table id="student-bill-table" class="table tbr_table bill table-hover" data-plugin-options='{"searchPlaceholder": "Search"}' style="min-width: 1000px;">
    <thead>
        <tr>
            <th width="2%">
                <div class="custom-control custom-checkbox">
                    <input
                        type="checkbox"
                        id="tbr_check_all_header"
                        class="custom-control-input tbr_check_all_header"
                    >
                    <label class="custom-control-label" for="tbr_check_all_header"></label>
                </div>
            </th>
            <th width="5%">No</th>
            <th>Nama Biaya</th>
            <th width="13%">Biaya</th>
            <th width="13%">Dibayar</th>
            <th width="13%">Balance</th>
            <th width="15%">Status</th>
            <th width="13%">Jatuh Tempo</th>
            <th width="5%"></th>
        </tr>
    </thead>
    <tbody></tbody>
</table>
