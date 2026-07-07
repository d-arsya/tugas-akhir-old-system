@extends('layouts.app')
@section('title')
Pembayaran Santri
@endsection
@section('blockhead')
    <link rel="stylesheet" href="{{ asset('vendor/datatables/media/css/dataTables.bootstrap4.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/datatable.css') }}">
@endsection
@section('workspace', 'tbr_workspace_bg')
@section('page-title')
    <div class="tbr_page_title">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center">
                <h2 class="tbr_title">Pembayaran Santri</h2>
                <ul class="tbr_breadcrumbs">
                    <li>
                        <a href="{{ route('paymentHistory') }}">
                            <div class="d-flex align-items-center">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="17.328" viewBox="0 0 18 17.328">
                                    <path id="Path_113" data-name="Path 113" d="M3.957,8.415l7.521-4.6a1,1,0,0,1,1.043,0l7.521,4.6A2,2,0,0,1,21,10.122V19a2,2,0,0,1-2,2H5a2,2,0,0,1-2-2V10.122A2,2,0,0,1,3.957,8.415ZM10,13a1,1,0,0,0-1,1v3a1,1,0,0,0,1,1h4a1,1,0,0,0,1-1V14a1,1,0,0,0-1-1Z" transform="translate(-3 -3.672)" fill="#e4007e" fill-rule="evenodd"/>
                                </svg>
                            </div>
                        </a>
                    </li>
                    <li>
                        <span class="ml-2">Pembayaran Santri</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
@endsection
@section('content')
    <div class="container">
        <div class="row">
            <div class="col-md-3">
                @include('layouts.sidebar-left')
            </div>
            <div class="col-md-9">
                @if (!isset($_COOKIE['tbr_ewallet_notif_' . auth()->user()->id]) && !auth()->user()->ewallet()->exists())
                    <div class="card tbr_card_dashboard mb-n3 mt-md-5" id="tbr_ewallet_notif" data-user-id="{{ auth()->user()->id }}">
                        <div class="card-body">
                            <div class="d-flex align-items-start">
                                <img class="mr-3" src="{{ asset('assets/svg/icons/eWallet.svg') }}" alt="eWallet">
                                <div class="d-block mt-2">
                                    <h5 class="tbr_weight-bold">Sekarang sudah ada dompet digital</h5>
                                    <p>Gunakan dompet digital kamu agar dapat melakukan transaksi.</p>
                                </div>
                            </div>
                            <div class="d-flex justify-content-end">
                                <button class="btn tbr_btn tbr_btn-light-grey mr-3" id="tbr_hide_ewallet_notif" data-cookie-domain="{{ config('session.domain') }}">Sembunyikan</button>
                                <a href="{{ route('ewallet.createPin') }}" class="btn tbr_btn tbr_btn-info">Aktifkan Sekarang</a>
                            </div>
                        </div>
                    </div>
                @endif
                @if (auth()->user()->email != null)
                    <div class="row item mt-0 mt-lg-5">
                @else
                    @include('layouts.alert')
                    <div class="row item mt-0">
                @endif
                    <div class="col-xl-4 col-lg-4 col-md-6 col-sm-6 col-12">
                        <span class="tbr_widget tbr_widget-primary mb-3" anim="ripple">
                            <div class="tbr_widget_icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="32.09" height="31.842" viewBox="0 0 32.09 31.842">
                                    <g id="Group_8510" data-name="Group 8510" transform="translate(0.06)">
                                        <rect id="Rectangle_5002" data-name="Rectangle 5002" width="31.842" height="31.842" transform="translate(0.064)" fill="none"/>
                                        <path id="Path_1951" data-name="Path 1951" d="M1.327,0H26.535a1.327,1.327,0,0,1,1.327,1.327V14.594a1.327,1.327,0,0,1-1.327,1.327H1.327A1.327,1.327,0,0,1,0,14.594V1.327A1.327,1.327,0,0,1,1.327,0Zm12.6,13.268A5.307,5.307,0,1,0,8.624,7.961,5.307,5.307,0,0,0,13.931,13.268Z" transform="translate(7.9 2.061) rotate(30)" fill="#fff" fill-rule="evenodd" opacity="0.3"/>
                                        <path id="Path_1952" data-name="Path 1952" d="M2.327,6H27.535a1.327,1.327,0,0,1,1.327,1.327V20.594a1.327,1.327,0,0,1-1.327,1.327H2.327A1.327,1.327,0,0,1,1,20.594V7.327A1.327,1.327,0,0,1,2.327,6Zm12.6,13.268a5.307,5.307,0,1,0-5.307-5.307A5.307,5.307,0,0,0,14.931,19.268Zm0-2.654a2.654,2.654,0,1,0-2.654-2.654A2.653,2.653,0,0,0,14.931,16.614Z" transform="translate(1.054 1.96)" fill="#fff" fill-rule="evenodd"/>
                                    </g>
                                </svg>
                            </div>
                            <div class="tbr_widget_content">
                                <div class="tbr_widget_info tbr_weight-bold">{{ number_format($total >= 0 ? $total : 0, 0, ",", ".") }}</div>
                                <div class="tbr_widget_desc">Total belum dibayar</div>
                            </div>
                        </span>
                    </div>
                    <div class="col-xl-4 col-lg-4 col-md-6 col-sm-6 col-12">
                        <span class="tbr_widget tbr_widget-danger mb-3" anim="ripple">
                            <div class="tbr_widget_icon">
                                <svg xmlns="http://www.w3.org/2000/svg" id="Group_8511" data-name="Group 8511" width="32" height="32" viewBox="0 0 32 32">
                                    <rect id="Rectangle_2891" data-name="Rectangle 2891" width="32" height="32" fill="none"/>
                                    <rect id="Rectangle_3014" data-name="Rectangle 3014" width="20" height="4" rx="2" transform="translate(6 8)" fill="#fff"/>
                                    <rect id="Rectangle_3015" data-name="Rectangle 3015" width="20" height="4" rx="2" transform="translate(6 14)" fill="#fff" opacity="0.3"/>
                                    <rect id="Rectangle_3016" data-name="Rectangle 3016" width="20" height="4" rx="2" transform="translate(6 20)" fill="#fff" opacity="0.3"/>
                                </svg>
                            </div>
                            <div class="tbr_widget_content">
                                <div class="tbr_widget_info tbr_weight-bold">{{ count($invoice->where('status', 'unpaid')) }}</div>
                                <div class="tbr_widget_desc">Item belum dibayar</div>
                            </div>
                        </span>
                    </div>
                    <div class="col-xl-4 col-lg-4 col-md-6 col-sm-6 col-12">
                        <span class="tbr_widget tbr_widget-warning mb-3" anim="ripple">
                            <div class="tbr_widget_icon">
                                <svg xmlns="http://www.w3.org/2000/svg" id="Group_8511" data-name="Group 8511" width="32" height="32" viewBox="0 0 32 32">
                                    <rect id="Rectangle_2891" data-name="Rectangle 2891" width="32" height="32" fill="none"/>
                                    <rect id="Rectangle_3014" data-name="Rectangle 3014" width="20" height="4" rx="2" transform="translate(6 8)" fill="#fff"/>
                                    <rect id="Rectangle_3015" data-name="Rectangle 3015" width="20" height="4" rx="2" transform="translate(6 14)" fill="#fff" opacity="0.3"/>
                                    <rect id="Rectangle_3016" data-name="Rectangle 3016" width="20" height="4" rx="2" transform="translate(6 20)" fill="#fff" opacity="0.3"/>
                                </svg>
                            </div>
                            <div class="tbr_widget_content">
                                <div class="tbr_widget_info tbr_weight-bold">{{ count($invoice->where('status', 'unpaid')->where('payment_method', 'installment')) }}</div>
                                <div class="tbr_widget_desc">Item diangsur</div>
                            </div>
                        </span>
                    </div>
                </div>
                <div class="card tbr_card_dashboard " style="border-radius: 1.3rem;">
                    <div class="card-body p-4">
                        <h5 class="tbr_weight-bold">Pembayaran Santri</h5>
                        <div class="row mt-4 mb-2">
                            <div class="col-md-2">
                                <div class="mb-2">
                                    <select name="show_entry" id="show_entry" data-plugin-SelectTwo>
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
                                            <select name="status" id="status" data-plugin-SelectTwo>
                                                <option value="" selected>Status</option>
                                                <option value="sudah" >Dibayar</option>
                                                <option value="belum" >Belum Dibayar</option>
                                                <option value="angsur" >Diangsur</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <input class="form-control" type="text" name="search_filter" id="search_filter" placeholder="Search">
                            </div>
                        </div>
                        <table id="student-payment-table" class="table tbr_table table-hover" data-plugin-options='{"searchPlaceholder": "Search"}' style="min-width: 850px;">
                            <thead>
                                <tr>
                                    <th width="5%">No</th>
                                    <th>Uraian Biaya</th>
                                    <th width="10%">Ditagihkan</th>
                                    <th width="15%">Biaya</th>
                                    <th width="15%">Dibayar</th>
                                    <th width="20%">Status</th>
                                    <th width="5%"></th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('blockfoot')
    <script src="{{ asset('vendor/datatables/media/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('vendor/datatables/media/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('vendor/datatables/extras/TableTools/anyNumber/anyNumber.js') }}"></script>
    <script src="{{ asset('vendor/moment/luxon.min.js') }}"></script>
    <script src="{{ asset('assets/js/payment-history-datatable.js') }}"></script>
    <script src="{{ asset('assets/js/payment-history-filter.js') }}"></script>
    <script src="{{ asset('assets/js/setting-ajax.js') }}"></script>
    <script src="{{ asset('assets/js/ewallet-notification.js') }}"></script>
    <script>
        const url = "{{ route('listPaymentStudent', Auth::user()->id) }}";
        const DateTime = luxon.DateTime;
        let InitDatatable;
        $(function() {
            InitDatatable = initDatatable(url, [6], "", function(row, data, column) {
                var date = data[2];
                var date1 = date.substring(
                    date.indexOf(">") + 1,
                    date.lastIndexOf("</")
                );
                var date2 = Math.round(DateTime.now().toMillis() / 1000);
                var status = $($(data[5])[1]).text();
                console.log();

                if (date1 < date2 && status != 'Dibayar') {
                    $("td", row).css("background-color", "#FDEDEF");
                }
            });
        })

        function add() {
            $('.item').addClass('mt-md-5');
        }

        $('.tbr_setting').addClass('active');

        initAjax('main_form');
        initAjax('secondary_form');
        initAjax('tertiary_form');
        $("select").select2();
    </script>
@endsection