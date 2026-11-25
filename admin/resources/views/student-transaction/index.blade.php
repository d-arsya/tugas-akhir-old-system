@extends('layouts.app')
@section('title', 'Riwayat Pembayaran')
@section('blockhead')
    <link rel="stylesheet" href="{{ asset('porto/vendor/datatables/media/css/dataTables.bootstrap4.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/datatable.css') }}">
@endsection
@section('content')
    @include('student-invoice.partials.index-page-header')

    <div class="row">
        <div class="col">
            <div class="card tbr_card">
                <div class="card-body p-4">
                    <div class="row mb-2">
                        <div class="col-md-2">
                            <div class="mb-2 w-md-75">
                                <select name="show_entry" id="show_entry" data-plugin-SelectTwo>
                                    <option value="10">10</option>
                                    <option value="25">25</option>
                                    <option value="50">50</option>
                                    <option value="100">100</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                        </div>
                        <div class="col-md-4">
                            <div class="form-group mb-2">
                                <div class="input-daterange input-group tbr_fix_ig">
                                    <span class="input-group-prepend p-0">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
                                            <g id="Layer_2" data-name="Layer 2" opacity="0.5">
                                                <g id="calendar">
                                                    <rect id="Rectangle_543" data-name="Rectangle 543" width="24" height="24" fill="#abb4be" opacity="0"/>
                                                    <path id="Path_101" data-name="Path 101" d="M18,4H17V3a1,1,0,0,0-2,0V4H9V3A1,1,0,0,0,7,3V4H6A3,3,0,0,0,3,7V19a3,3,0,0,0,3,3H18a3,3,0,0,0,3-3V7a3,3,0,0,0-3-3ZM6,6H7V7A1,1,0,0,0,9,7V6h6V7a1,1,0,0,0,2,0V6h1a1,1,0,0,1,1,1v4H5V7A1,1,0,0,1,6,6ZM18,20H6a1,1,0,0,1-1-1V13H19v6A1,1,0,0,1,18,20Z" fill="#abb4be"/>
                                                    <circle id="Ellipse_41" data-name="Ellipse 41" cx="1" cy="1" r="1" transform="translate(7 15)" fill="#abb4be"/>
                                                    <path id="Path_102" data-name="Path 102" d="M16,15H12a1,1,0,0,0,0,2h4a1,1,0,0,0,0-2Z" fill="#abb4be"/>
                                                </g>
                                            </g>
                                        </svg>
                                    </span>
                                    <input
                                        type="text"
                                        name="date_start"
                                        id="date_start"
                                        class="form-control"
                                        autocomplete="off"
                                        {{-- value="{{ formatDate(\Carbon\Carbon::now(), 'd/m/Y') }}" --}}
                                    >
                                    <span class="tbr_ig_center">
                                        Sampai
                                    </span>
                                    <input
                                        type="text"
                                        name="date_end"
                                        id="date_end"
                                        class="form-control tbr_last_input"
                                        autocomplete="off"
                                        {{-- value="{{ formatDate(\Carbon\Carbon::now(), 'd/m/Y') }}" --}}
                                    >
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <input class="form-control" type="text" name="search_filter" id="search_filter" placeholder="Search">
                        </div>
                    </div>
                    <table id="transaction-table" class="table tbr_table table-hover" data-plugin-options='{"searchPlaceholder": "Search"}' style="min-width: 1250px;">
                        <thead>
                            <tr>
                                <th width="7%">No</th>
                                <th width="20%">ID Pembayaran</th>
                                <th width="10%">Nominal</th>
                                <th width="5%">Item</th>
                                <th width="15%">Keterangan</th>
                                <th width="13%">NISP</th>
                                <th width="20%">Atas Nama</th>
                                <th width="10%">Kelas</th>
                                <th width="5%">Actions</th>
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
    <script src="{{ asset('porto/vendor/bootstrap-datepicker/js/bootstrap-datepicker.min.js') }}"></script>
    <script src="{{ asset('porto/vendor/bootstrap-datepicker/locales/bootstrap-datepicker.id.min.js') }}"></script>
    <script src="{{ asset('porto/vendor/moment/luxon.min.js') }}"></script>
    {{-- <script src="{{ asset('assets/js/student-transaction/student-transaction-datatable.js') }}"></script> --}}
    <script src="{{ asset('assets/js/student-transaction/student-transaction-serverside.js') }}"></script>
    <script src="{{ asset('assets/js/student-transaction/student-transaction-filter.js') }}"></script>
    <script src="{{ asset('assets/js/default-delete.js') }}"></script>
    <script>
        const url = "{{ route('studentTransaction.listTransactionServer') }}";
        let InitDatatable;
        var sekali = 0;
        $(function() {
            InitDatatable = initDatatables(url, [8], function() {
                if (typeof(InitDatatable) != "undefined" && sekali == 0) {
                    sekali = 1;
                    $('.input-daterange').change(function() {
                        var from = $("#date_start").val();
                        var to = $("#date_end").val();
                        InitDatatable.draw();
                    });
                }
            });
        })
        // const url = "{{ route('studentTransaction.listTransaction') }}";
        // const urlAll = "{{ route('studentTransaction.listTransactionAll') }}";
        // let InitDatatable;
        // var sekali = 0;

        // $(function() {
        //     InitDatatable = initDatatable(urlAll, [8], function() {
        //         if (typeof(InitDatatable) != "undefined" && sekali == 0) {
        //             sekali = 1;
        //             initDefaultDate();
        //         }
        //     });
        // })

        function initDefaultDate() {
        }
        var date = DateTime.now().toFormat("dd/LL/yyyy");
        //var date_now = DateTime.fromISO(date).toFormat('dd/LLL/yyyy')();
        console.log(date);
        $('#date_start').datepicker('setDate', date);
        $('#date_end').datepicker('setDate', date);

    </script>
    <script>
        $('.tbr_finance').addClass('nav-expanded');
        $('.tbr_finance__history').addClass('nav-active');
    </script>
@endsection