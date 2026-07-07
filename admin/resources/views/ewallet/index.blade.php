@extends('layouts.app')
@section('title', 'Dompet')
@section('blockhead')
    <link rel="stylesheet" href="{{ asset('assets/css/datatable.css') }}">
    <link rel="stylesheet" href="{{ asset('porto/vendor/datatables/media/css/dataTables.bootstrap4.css') }}">
    <link rel="stylesheet" href="{{ asset('porto/vendor/datatables/fixedColumns.dataTables.min.css') }}">
@endsection
@section('content')
    <header class="page-header">
        <h2>Dompet</h2>
        <div class="right-wrapper text-right">
            <ol class="breadcrumbs">
                <li>
                    <a href="{{ url('/') }}">
                        <i class="bx bx-home-alt" aria-hidden="true"></i>
                    </a>
                </li>
                <li>
                    <span>Dompet</span>
                </li>
            </ol>
        </div>
    </header>

    {{-- Widget --}}
    <div class="tbr_dashboard row">
        <div class="col-lg-4 px-lg-3">
            <span class="tbr_widget tbr_widget-info w-full mb-3 mb-xl-4 p-3" id="tbr_total_saldo" anim="ripple">
                <div class="tbr_widget_icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="31.842" height="31.842" viewBox="0 0 31.842 31.842">
                        <g id="rupiah-money" transform="translate(-0.064)">
                            <rect id="Rectangle_5002" data-name="Rectangle 5002" width="31.842" height="31.842"
                                transform="translate(0.064)" fill="rgba(0,0,0,0)" />
                            <path id="Subtraction_6" data-name="Subtraction 6"
                                d="M16984.521,12777.234a1.317,1.317,0,0,1-.664-.179l-21.826-12.605a1.329,1.329,0,0,1-.621-.807,1.3,1.3,0,0,1,.131-1.006l6.635-11.489a1.326,1.326,0,0,1,1.813-.486l21.832,12.606a1.33,1.33,0,0,1,.486,1.813l-6.637,11.489A1.323,1.323,0,0,1,16984.521,12777.234Zm-7.705-19.3a6,6,0,1,0,6,6A6.007,6.007,0,0,0,16976.816,12757.938Z"
                                transform="translate(-16960.939 -12747.939)" fill="#fff" opacity="0.3" />
                            <path id="Subtraction_5" data-name="Subtraction 5"
                                d="M16987.416,12765.923h-25.211a1.33,1.33,0,0,1-1.326-1.331v-13.264a1.33,1.33,0,0,1,1.326-1.33h25.211a1.33,1.33,0,0,1,1.326,1.33v13.264A1.33,1.33,0,0,1,16987.416,12765.923ZM16974.7,12752a6,6,0,1,0,6,6A6,6,0,0,0,16974.7,12752Z"
                                transform="translate(-16958.824 -12742)" fill="#fff" />
                            <path id="Path_1989" data-name="Path 1989"
                                d="M4.5-9.545l-.859-1.241H2.691v1.241H1.66V-14H3.588a2.475,2.475,0,0,1,1.028.2,1.527,1.527,0,0,1,.671.56,1.543,1.543,0,0,1,.235.859,1.512,1.512,0,0,1-.239.856,1.513,1.513,0,0,1-.678.551l1,1.432Zm-.019-2.838a.706.706,0,0,0-.242-.576,1.083,1.083,0,0,0-.706-.2h-.84v1.553h.84a1.071,1.071,0,0,0,.706-.2A.708.708,0,0,0,4.479-12.383ZM7.776-14a2.475,2.475,0,0,1,1.028.2,1.527,1.527,0,0,1,.671.56,1.543,1.543,0,0,1,.235.859,1.547,1.547,0,0,1-.235.856,1.5,1.5,0,0,1-.671.56,2.51,2.51,0,0,1-1.028.194h-.9v1.228H5.848V-14Zm-.057,2.387a1.083,1.083,0,0,0,.706-.2.7.7,0,0,0,.242-.57.706.706,0,0,0-.242-.576,1.083,1.083,0,0,0-.706-.2h-.84v1.547Z"
                                transform="translate(10.576 28)" fill="#fff" />
                        </g>
                    </svg>
                </div>
                <div class="tbr_widget_content">
                    <div class="tbr_widget_invoice tbr_weight-bold" id="totalBalances">0</div>
                    <div class="tbr_widget_desc">Total saldo keseluruhan</div>
                </div>
            </span>
        </div>
        <div class="col-lg-4 px-lg-1">
            <span class="tbr_widget tbr_widget-primary w-full mb-3 mb-xl-4 p-3" id="tbr_total_saldo" anim="ripple">
                <div class="tbr_widget_icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="31.842" height="31.842" viewBox="0 0 31.842 31.842">
                        <g id="rupiah-money" transform="translate(-0.064)">
                            <rect id="Rectangle_5002" data-name="Rectangle 5002" width="31.842" height="31.842"
                                transform="translate(0.064)" fill="rgba(0,0,0,0)" />
                            <path id="Subtraction_6" data-name="Subtraction 6"
                                d="M16984.521,12777.234a1.317,1.317,0,0,1-.664-.179l-21.826-12.605a1.329,1.329,0,0,1-.621-.807,1.3,1.3,0,0,1,.131-1.006l6.635-11.489a1.326,1.326,0,0,1,1.813-.486l21.832,12.606a1.33,1.33,0,0,1,.486,1.813l-6.637,11.489A1.323,1.323,0,0,1,16984.521,12777.234Zm-7.705-19.3a6,6,0,1,0,6,6A6.007,6.007,0,0,0,16976.816,12757.938Z"
                                transform="translate(-16960.939 -12747.939)" fill="#fff" opacity="0.3" />
                            <path id="Subtraction_5" data-name="Subtraction 5"
                                d="M16987.416,12765.923h-25.211a1.33,1.33,0,0,1-1.326-1.331v-13.264a1.33,1.33,0,0,1,1.326-1.33h25.211a1.33,1.33,0,0,1,1.326,1.33v13.264A1.33,1.33,0,0,1,16987.416,12765.923ZM16974.7,12752a6,6,0,1,0,6,6A6,6,0,0,0,16974.7,12752Z"
                                transform="translate(-16958.824 -12742)" fill="#fff" />
                            <path id="Path_1989" data-name="Path 1989"
                                d="M4.5-9.545l-.859-1.241H2.691v1.241H1.66V-14H3.588a2.475,2.475,0,0,1,1.028.2,1.527,1.527,0,0,1,.671.56,1.543,1.543,0,0,1,.235.859,1.512,1.512,0,0,1-.239.856,1.513,1.513,0,0,1-.678.551l1,1.432Zm-.019-2.838a.706.706,0,0,0-.242-.576,1.083,1.083,0,0,0-.706-.2h-.84v1.553h.84a1.071,1.071,0,0,0,.706-.2A.708.708,0,0,0,4.479-12.383ZM7.776-14a2.475,2.475,0,0,1,1.028.2,1.527,1.527,0,0,1,.671.56,1.543,1.543,0,0,1,.235.859,1.547,1.547,0,0,1-.235.856,1.5,1.5,0,0,1-.671.56,2.51,2.51,0,0,1-1.028.194h-.9v1.228H5.848V-14Zm-.057,2.387a1.083,1.083,0,0,0,.706-.2.7.7,0,0,0,.242-.57.706.706,0,0,0-.242-.576,1.083,1.083,0,0,0-.706-.2h-.84v1.547Z"
                                transform="translate(10.576 28)" fill="#fff" />
                        </g>
                    </svg>
                </div>
                <div class="tbr_widget_content">
                    <div class="tbr_widget_invoice tbr_weight-bold" id="studentBalances">0</div>
                    <div class="tbr_widget_desc">Total saldo santri</div>
                </div>
            </span>
        </div>
        <div class="col-lg-4 px-lg-3">
            <span class="tbr_widget tbr_widget-secondary w-full mb-3 mb-xl-4 p-3" id="tbr_total_saldo" anim="ripple">
                <div class="tbr_widget_icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="31.842" height="31.842" viewBox="0 0 31.842 31.842">
                        <g id="rupiah-money" transform="translate(-0.064)">
                            <rect id="Rectangle_5002" data-name="Rectangle 5002" width="31.842" height="31.842"
                                transform="translate(0.064)" fill="rgba(0,0,0,0)" />
                            <path id="Subtraction_6" data-name="Subtraction 6"
                                d="M16984.521,12777.234a1.317,1.317,0,0,1-.664-.179l-21.826-12.605a1.329,1.329,0,0,1-.621-.807,1.3,1.3,0,0,1,.131-1.006l6.635-11.489a1.326,1.326,0,0,1,1.813-.486l21.832,12.606a1.33,1.33,0,0,1,.486,1.813l-6.637,11.489A1.323,1.323,0,0,1,16984.521,12777.234Zm-7.705-19.3a6,6,0,1,0,6,6A6.007,6.007,0,0,0,16976.816,12757.938Z"
                                transform="translate(-16960.939 -12747.939)" fill="#fff" opacity="0.3" />
                            <path id="Subtraction_5" data-name="Subtraction 5"
                                d="M16987.416,12765.923h-25.211a1.33,1.33,0,0,1-1.326-1.331v-13.264a1.33,1.33,0,0,1,1.326-1.33h25.211a1.33,1.33,0,0,1,1.326,1.33v13.264A1.33,1.33,0,0,1,16987.416,12765.923ZM16974.7,12752a6,6,0,1,0,6,6A6,6,0,0,0,16974.7,12752Z"
                                transform="translate(-16958.824 -12742)" fill="#fff" />
                            <path id="Path_1989" data-name="Path 1989"
                                d="M4.5-9.545l-.859-1.241H2.691v1.241H1.66V-14H3.588a2.475,2.475,0,0,1,1.028.2,1.527,1.527,0,0,1,.671.56,1.543,1.543,0,0,1,.235.859,1.512,1.512,0,0,1-.239.856,1.513,1.513,0,0,1-.678.551l1,1.432Zm-.019-2.838a.706.706,0,0,0-.242-.576,1.083,1.083,0,0,0-.706-.2h-.84v1.553h.84a1.071,1.071,0,0,0,.706-.2A.708.708,0,0,0,4.479-12.383ZM7.776-14a2.475,2.475,0,0,1,1.028.2,1.527,1.527,0,0,1,.671.56,1.543,1.543,0,0,1,.235.859,1.547,1.547,0,0,1-.235.856,1.5,1.5,0,0,1-.671.56,2.51,2.51,0,0,1-1.028.194h-.9v1.228H5.848V-14Zm-.057,2.387a1.083,1.083,0,0,0,.706-.2.7.7,0,0,0,.242-.57.706.706,0,0,0-.242-.576,1.083,1.083,0,0,0-.706-.2h-.84v1.547Z"
                                transform="translate(10.576 28)" fill="#fff" />
                        </g>
                    </svg>
                </div>
                <div class="tbr_widget_content">
                    <div class="tbr_widget_invoice tbr_weight-bold" id="merchantBalances">0</div>
                    <div class="tbr_widget_desc">Total saldo merchant</div>
                </div>
            </span>
        </div>
    </div>
    <div class="row pt-0">
        <div class="col">
            <div class="card tbr_card">
                <div class="card-body p-4">
                    <div class="row mt-2 mb-2">
                        <div class="col-md-2">
                            <div class="mb-2 tbr_w-md-75px">
                                <select name="show_entry_ewallet" id="show_entry_ewallet" data-plugin-SelectTwo>
                                    <option value="10">10</option>
                                    <option value="25">25</option>
                                    <option value="50">50</option>
                                    <option value="100">100</option>
                                </select>
                            </div>
                        </div>
                        <div class="col">
                            <div class="row justify-content-end">
                                <div class="col-md-6">
                                    <input class="form-control mb-2" type="text" name="search_filter_ewallet"
                                        id="search_filter_ewallet" placeholder="Search">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-auto d-flex justify-content-end mb-2 pl-0">

                            <button id="filter-button" anim="ripple"
                                class="btn tbr_btn p-2 tbr_btn-light-warning d-inline-flex mr-15-px">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M1.87494 3C1.13432 3 0.464003 3.43594 0.164003 4.11094C-0.135997 4.78594 -0.0141219 5.57812 0.482753 6.12656L5.24994 11.4281V17.25C5.24994 17.7234 5.47025 18.1688 5.84994 18.45L8.84994 20.7C9.30463 21.0422 9.914 21.0938 10.4203 20.8406C10.9265 20.5875 11.2499 20.0672 11.2499 19.5V11.4281L16.0171 6.13125C16.514 5.58281 16.6359 4.79063 16.3359 4.11563C16.0359 3.44063 15.3656 3 14.6249 3H1.87494Z"
                                        fill="#FFA800" />
                                    <path opacity="0.4"
                                        d="M18 4.5C18 3.67157 18.6716 3 19.5 3H22.5C23.3284 3 24 3.67157 24 4.5C24 5.32843 23.3284 6 22.5 6H19.5C18.6716 6 18 5.32843 18 4.5Z"
                                        fill="#FFA800" />
                                    <path opacity="0.4"
                                        d="M15 19.5C15 18.6716 15.6716 18 16.5 18H22.5C23.3284 18 24 18.6716 24 19.5C24 20.3284 23.3284 21 22.5 21H16.5C15.6716 21 15 20.3284 15 19.5Z"
                                        fill="#FFA800" />
                                    <path opacity="0.4"
                                        d="M15 12C15 11.1716 15.6716 10.5 16.5 10.5H22.5C23.3284 10.5 24 11.1716 24 12C24 12.8284 23.3284 13.5 22.5 13.5H16.5C15.6716 13.5 15 12.8284 15 12Z"
                                        fill="#FFA800" />
                                </svg>

                            </button>
                            <div id="content-filter" class="card tbr_card tbr_advanced--filter" style="display: none">
                                <div class="card-body">
                                    <div class="mb-3">
                                        <select name="ewallet" id="ewallet" class="w-100" data-plugin-SelectTwo>
                                            <option value="" selected>Status E-Wallet</option>
                                            <option value="active">Aktif</option>
                                            <option value="inactive">Nonaktif</option>
                                        </select>
                                    </div>
                                    <div class="mt-3">
                                        <select name="member" id="member" class="w-100" data-plugin-SelectTwo>
                                            <option value="" selected>Pengguna</option>
                                            <option value="santri">Santri</option>
                                            <option value="merchant">Merchant</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <form action="{{ route('ewallet.export') }}" method="GET">
                                <input type="hidden" name="ewallet_status" id="ewallet_status-export--filter">
                                <input type="hidden" name="ewallet_member" id="ewallet_member-export--filter">
                                <button class="btn tbr_btn tbr_btn-info mr-15-px tbr_export d-inline-flex">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <g clip-path="url(#clip0_353_2878)">
                                            <path opacity="0.3"
                                                d="M2 13C2 12.5 2.5 12 3 12C3.5 12 4 12.5 4 13C4 13.3333 4 15 4 18C4 19.1046 4.89543 20 6 20H18C19.1046 20 20 19.1046 20 18V13C20 12.4477 20.4477 12 21 12C21.5523 12 22 12.4477 22 13V18C22 20.2091 20.2091 22 18 22H6C3.79086 22 2 20.2091 2 18C2 15 2 13.3333 2 13Z"
                                                fill="white" />
                                            <path opacity="0.3"
                                                d="M11 14C11 14.5523 11.4477 15 12 15C12.5523 15 13 14.5523 13 14L13 2C13 1.44771 12.5523 1 12 1C11.4477 1 11 1.44771 11 2L11 14Z"
                                                fill="white" />
                                            <path
                                                d="M16.2929 9.29289C16.6834 8.90237 17.3166 8.90237 17.7071 9.29289C18.0976 9.68342 18.0976 10.3166 17.7071 10.7071L12.7071 15.7071C12.331 16.0832 11.7264 16.0991 11.331 15.7433L6.33104 11.2433C5.92053 10.8738 5.88725 10.2415 6.25671 9.83103C6.62617 9.42052 7.25845 9.38725 7.66896 9.7567L11.9638 13.622L16.2929 9.29289Z"
                                                fill="white" />
                                        </g>
                                        <defs>
                                            <clipPath id="clip0_353_2878">
                                                <rect width="24" height="24" fill="white" />
                                            </clipPath>
                                        </defs>
                                    </svg>
                                    <div class="ml-2">Export</div>
                                </button>
                            </form>
                            <a href="{{ route('ewallet.qrCodePrintAll') }}" class="btn tbr_btn tbr_btn-danger d-inline-flex">
                                Download QR
                            </a>
                        </div>
                    </div>
                    <table id="ewallet-table" class="table tbr_table ewallet_id table-hover"
                        data-plugin-options='{"searchPlaceholder": "Search"}'>
                        <thead>
                            <tr>
                                <th width="5%">No</th>
                                {{-- <th>ID</th> --}}
                                <th width="15%">ID E-Wallet</th>
                                <th>Nama Lengkap</th>
                                <th width="12%">Pengguna</th>
                                <th width="15%">Saldo</th>
                                <th width="12%">Transaksi</th>
                                <th width="13%">S. E-Wallet</th>
                                <th width="10%"></th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('blockfoot')
    <script src="{{ asset('porto/vendor/datatables/media/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('porto/vendor/datatables/media/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('porto/vendor/datatables/extras/TableTools/anyNumber/anyNumber.js') }}"></script>
    <script src="{{ asset('assets/js/ewallet/ewallet-student-serverside.js') }}"></script>
    <script src="{{ asset('assets/js/ewallet/ewallet-datatable-tools.js') }}"></script>
    <script src="{{ asset('assets/js/ewallet/ewallet-widget-ajax.js') }}"></script>

    <script>
        let urlActive = "{{ route('ewallet.list') }}";
        let orderFalseActive = [8];
        let selectorActive = ".ewallet_id"
        let ewalletDatatable;
        let ewalletWidgetUrl = "{{ route('ewallet.widget') }}";
        let ewalletWidget;

        $(function() {
            ewalletDatatable = initStudentEwalletDT(urlActive, orderFalseActive, selectorActive);
            ewalletWidget = defaultEwalletWidget(ewalletWidgetUrl, null, null);
            $(document).ready(function() {
                $('#filter-button').click(function(event) {
                    event.stopPropagation();
                    $("#content-filter").fadeToggle(200);
                });
                $("#content-filter").on("click", function(event) {
                    event.stopPropagation();
                });
            });

            $(document).on("click", function() {
                $("#content-filter").hide();
            });
        });


        $('.tbr_ewallet').addClass('nav-expanded');
        $('.tbr_ewallet .tbr_ewallet__account').addClass('nav-active');
        $('.tbr_ewallet .tbr_circle').removeClass('tbr_bg-primary').addClass('tbr_bg-warning');

        $('#ewallet').on("change", function(e) {
            $('#ewallet_status-export--filter').val($(this).val());
            ewalletDatatable.draw();
            defaultEwalletWidget(ewalletWidgetUrl, $(this).val(), $('#member').val());
        });

        $('#member').on("change", function(e) {
            $('#ewallet_member-export--filter').val($(this).val());
            ewalletDatatable.draw();
            defaultEwalletWidget(ewalletWidgetUrl, $('#ewallet').val(), $(this).val());
        });
    </script>
@endsection
