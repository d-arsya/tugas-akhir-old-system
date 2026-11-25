@extends('layouts.app')
@section('title')
    Dompet Digital
@endsection
@section('blockhead')
    <link rel="stylesheet" href="{{ asset('assets/css/datatable.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/datatables/media/css/dataTables.bootstrap4.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/select2-bootstrap-theme/select2-bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap-datepicker/css/bootstrap-datepicker.min.css') }}">
@endsection
@section('workspace', 'tbr_workspace_bg')
@section('page-title')
    <div class="tbr_page_title">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center">
                <h2 class="tbr_title">Dompet Digital</h2>
                <ul class="tbr_breadcrumbs">
                    <li>
                        <a href="{{ route('profile') }}">
                            <div class="d-flex align-items-center">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="17.328"
                                    viewBox="0 0 18 17.328">
                                    <path id="Path_113" data-name="Path 113"
                                        d="M3.957,8.415l7.521-4.6a1,1,0,0,1,1.043,0l7.521,4.6A2,2,0,0,1,21,10.122V19a2,2,0,0,1-2,2H5a2,2,0,0,1-2-2V10.122A2,2,0,0,1,3.957,8.415ZM10,13a1,1,0,0,0-1,1v3a1,1,0,0,0,1,1h4a1,1,0,0,0,1-1V14a1,1,0,0,0-1-1Z"
                                        transform="translate(-3 -3.672)" fill="#e4007e" fill-rule="evenodd" />
                                </svg>
                            </div>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('ewallet.index') }}" class="ms-2">Dompet Digital</a>
                    </li>
                    <li>
                        <span class="ms-2">Transaksi</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
@endsection
@section('content')
    <div class="container tbr_ewallet">
        @if (session()->has('error'))
            <div class="alert tbr_alert-danger text-center mt-lg-5 mb-0">
                {{ session()->get('error') }}
            </div>
        @endif
        <div class="row">
            <div class="col-lg-3">
                @include('layouts.sidebar-left')
            </div>
            <div class="col-lg-9">
                <div class="row justify-content-between align-items-center mt-lg-5 mb-4">
                    <div class="col-md-5">

                    </div>
                    <div class="col-md-7">
                        <div class="d-flex justify-content-center justify-content-lg-end">
                            <button class="btn tbr_btn tbr_btn-info me-3" data-bs-toggle='modal'
                                data-bs-target='#modalItem'>
                                <img class="me-1" src="{{ asset('assets/svg/icons/ic_plus.svg') }}" alt="icon">
                                Transaksi
                            </button>
                        </div>
                    </div>
                </div>
                <div class="card tbr_card_dashboard">
                    <div class="card-body tbr_bg_all_transaction">
                        <div class="d-flex justify-content-center align-items-center my-4">
                            <div id="tbr_filtered_count">0</div>
                            <div>
                                <h5 class="m-0 tbr_weight-bold">Transaksi</h5>
                                <p class="m-0">Dari total {{ $ewalletTransactions->count() }} transaksi</p>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-5 mb-2">
                                <div class="input-group input-daterange">
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <img src="{{ asset('assets/svg/icons/eWallet-Datepicker.svg') }}"
                                                alt="icon">
                                        </div>
                                        <input name="dateStart" id="dateStart" type="text" class="form-control"
                                            autocomplete="off">
                                        <input name="dateEnd" id="dateEnd" type="text" class="form-control"
                                            autocomplete="off">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3 offset-md-1 mb-2">
                                <select name="filter_status" id="tbr_filter_status" class="form-control">
                                    <option value="">Status</option>
                                    <option value="valid">Berhasil</option>
                                    <option value="waiting">Menunggu</option>
                                </select>
                            </div>
                            <div class="col-md-3 mb-2">
                                <div id="tbr_search_input">
                                    <input type="text" name="search" class="form-control" placeholder="Search">
                                </div>
                            </div>
                        </div>
                        <table id="merchant-transaction-table" class="table tbr_table table-hover w-100"
                            data-plugin-options='{"searchPlaceholder": "Search"}' {{-- style="min-width: 1000px" --}}>
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>ID E-Wallet</th>
                                    <th>Nama Santri</th>
                                    <th>Nominal</th>
                                    <th>Tanggal</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @include('e-wallet.partials.modal-item')
    @include('e-wallet.partials.modal-cancel')
@endsection
@section('blockfoot')
    <script src="{{ asset('vendor/datatables/media/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('vendor/datatables/media/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('vendor/select2/js/select2.min.js') }}"></script>
    <script src="{{ asset('vendor/bootstrap-datepicker/js/bootstrap-datepicker.js') }}"></script>
    <script src="{{ asset('assets/js/e-wallet/datatable-transaction-history.js') }}"></script>
    <script src="{{ asset('assets/js/default-ajax.js') }}"></script>
    <script src="{{ asset('vendor/autoNumeric/autoNumeric.min.js') }}"></script>
    <script src="{{ asset('assets/js/transaction/transaction-ajax.js') }}"></script>
    <script>
        var url = "{{ route('transaction-history.list') }}";
        var orderFalse = [5];
        var table = "";

        $('#store-transaction-items').off().on('submit', function(e) {
            addTransactionAjax(e, $(this));
        });

        var indexAmount = 1;

        $(function() {
            table = initDatatable(url, orderFalse);

            table.on('draw.dt', function() {
                // initialize bootstrap 4.6 tooltip
                $('[data-toggle="tooltip"]').tooltip();
            });

            new AutoNumeric('#amount-0', {
                allowDecimalPadding: false,
                minimumValue: 0,
                decimalCharacter: ",",
                digitGroupSeparator: ".",
                defaultValueOverride: "",
                modifyValueOnWheel: false,
            });

            $(document).on('click', '#addContentItem', function(e) {
                e.preventDefault();
                var html = '';
                html += `<div class="d-flex flex-column flex-md-row align-items-end" id="contentItem">
                            <div class="row flex-grow-1">
                                <div class="col-12 col-md-6">
                                    <label class="col-form-label" for="desc[]">Deskripsi <span class="tbr_text-grey text-small"> required</span></label>
                                    <input  type="text" class="form-control" name="desc[]" value="" />
                                </div>
                                <div class="col-12 col-md-6">
                                    <label class="col-form-label" for="amount[]">Nominal <span class="tbr_text-grey text-small"> required</span></label>
                                    <div class="form-group">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                Rp
                                            </div>
                                            <input type="text" class="form-control number-separator" name="amount[]" id="amount-${indexAmount}">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="ms-4 mb-3 d-flex">
                                <button type="button" class="btn tbr_btn tbr_btn-light-danger p-2" id="removeContentItem">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M21 5.99991H16V4.32991C15.9765 3.68973 15.7002 3.08497 15.2316 2.64821C14.7629 2.21144 14.1402 1.97831 13.5 1.99991H10.5C9.85975 1.97831 9.23706 2.21144 8.76843 2.64821C8.2998 3.08497 8.02346 3.68973 8 4.32991V5.99991H3C2.73478 5.99991 2.48043 6.10527 2.29289 6.29281C2.10536 6.48034 2 6.7347 2 6.99991C2 7.26513 2.10536 7.51948 2.29289 7.70702C2.48043 7.89456 2.73478 7.99991 3 7.99991H4V18.9999C4 19.7956 4.31607 20.5586 4.87868 21.1212C5.44129 21.6838 6.20435 21.9999 7 21.9999H17C17.7956 21.9999 18.5587 21.6838 19.1213 21.1212C19.6839 20.5586 20 19.7956 20 18.9999V7.99991H21C21.2652 7.99991 21.5196 7.89456 21.7071 7.70702C21.8946 7.51948 22 7.26513 22 6.99991C22 6.7347 21.8946 6.48034 21.7071 6.29281C21.5196 6.10527 21.2652 5.99991 21 5.99991ZM10 4.32991C10 4.16991 10.21 3.99991 10.5 3.99991H13.5C13.79 3.99991 14 4.16991 14 4.32991V5.99991H10V4.32991ZM18 18.9999C18 19.2651 17.8946 19.5195 17.7071 19.707C17.5196 19.8946 17.2652 19.9999 17 19.9999H7C6.73478 19.9999 6.48043 19.8946 6.29289 19.707C6.10536 19.5195 6 19.2651 6 18.9999V7.99991H18V18.9999Z" fill="#FF8993"/>
                                    </svg>
                                </button>
                            </div>
                        </div>`

                $("#newContentItem").append(html);
                new AutoNumeric(`#amount-${indexAmount}`, {
                    allowDecimalPadding: false,
                    minimumValue: 0,
                    decimalCharacter: ",",
                    digitGroupSeparator: ".",
                    defaultValueOverride: "",
                    modifyValueOnWheel: false,
                });
                indexAmount++;
            });

            $(document).on('click', '#removeContentItem', function() {
                $(this).closest('#contentItem').remove();
            });
        })
    </script>
@endsection
