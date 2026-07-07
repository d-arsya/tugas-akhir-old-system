@extends('layouts.app')
@section('title', 'Detail Pembayaran')
@section('blockhead')
    <link rel="stylesheet" href="{{ asset('assets/css/datatable.css') }}">
    <link rel="stylesheet" href="{{ asset('porto/vendor/datatables/media/css/dataTables.bootstrap4.css') }}">
    <link rel="stylesheet" href="{{ asset('porto/vendor/datatables/fixedColumns.dataTables.min.css') }}">
@endsection
@section('content')
    @include('student-invoice.partials.detail-page-header')

    <div class="row">
        <div class="col-lg-3">
            <div class="card tbr_card mb-3">
                <div class="card-body p-4">
                    <div class="tbr_user_image">
                        <img src="{{ $studentGrade->attach_photo ? Storage::url($studentGrade->attach_photo) : asset('assets/svg/etc/No-Photo.svg') }}" alt="{{ $studentGrade->fullname }}">
                        <span class="tbr_label tbr_label-solid-primary">{{ $studentGrade->student->academicYear->year }}</span>
                    </div>

                    <div class="tbr_block_info">
                        <div>NISP</div>
                        <div class="tbr_weight-italic">{{ $studentGrade->student->nis }}</div>
                    </div>
                    <div class="tbr_block_info">
                        <div>Nama</div>
                        <div class="tbr_weight-italic">{{ $studentGrade->fullname ?? '-' }}</div>
                    </div>
                    <div class="tbr_block_info">
                        <div>Jenjang & Kelas</div>
                        <div class="tbr_weight-italic">{{ $studentGrade->level->name .', Kelas '. $studentGrade->grade .' '. $studentGrade->sub_grade }}</div>
                    </div>
                    <div class="tbr_block_info">
                        <div>Nama Orang Tua atau Wali</div>
                        <div class="tbr_weight-italic">{{ $studentGrade->father_fullname ?? '-' }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-9">
            <div class="row py-0">
                <div class="col-xl-4 col-lg-4 col-md-6 col-sm-6 col-12">
                    <span class="tbr_widget tbr_widget-invoice tbr_widget-primary mb-3" anim="ripple">
                        <img src="{{ asset('assets/svg/icons/dollar-s.svg') }}" alt="icon">
                        <img class="tbr_widget_background" src="{{ asset('assets/svg/etc/Widget-Bg-Invoice.svg') }}" alt="icon">
                        <div class="tbr_widget_content">
                            <div class="tbr_widget_invoice tbr_weight-bold">{{ number_format($total >= 0 ? $total : 0, 0, ",", ".") }}</div>
                            <div class="tbr_widget_desc">Total belum dibayar</div>
                        </div>
                    </span>
                </div>
                <div class="col-xl-4 col-lg-4 col-md-6 col-sm-6 col-12">
                    <span class="tbr_widget tbr_widget-invoice tbr_widget-danger mb-3" anim="ripple">
                        <img src="{{ asset('assets/svg/icons/three-line-45.svg') }}" alt="icon">
                        <img class="tbr_widget_background" src="{{ asset('assets/svg/etc/Widget-Bg-Invoice.svg') }}" alt="icon">
                        <div class="tbr_widget_content">
                            <div class="tbr_widget_invoice tbr_weight-bold">{{ count($invoice->where('status', 'unpaid')) }}</div>
                            <div class="tbr_widget_desc">Item belum dibayar</div>
                        </div>
                    </span>
                </div>
                <div class="col-xl-4 col-lg-4 col-md-6 col-sm-6 col-12">
                    <span class="tbr_widget tbr_widget-invoice tbr_widget-warning mb-3" anim="ripple">
                        <img src="{{ asset('assets/svg/icons/three-line-45.svg') }}" alt="icon">
                        <img class="tbr_widget_background" src="{{ asset('assets/svg/etc/Widget-Bg-Invoice.svg') }}" alt="icon">
                        <div class="tbr_widget_content">
                            <div class="tbr_widget_invoice tbr_weight-bold">{{ count($invoice->where('status', 'unpaid')->where('payment_method', 'installment')) }}</div>
                            <div class="tbr_widget_desc">Item diangsur</div>
                        </div>
                    </span>
                </div>
            </div>
            <div class="row justify-content-center">
                <div class="col-md-12 col-sm-12 col-12">
                    <ul class="nav nav-tabs tbr_tabs" id="myTab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <a class="nav-link {{ request()->query('cancel') ? '':'active' }}" id="bill-tab" data-toggle="tab" href="#bill" role="tab" aria-controls="bill" aria-selected="true">
                                <div class="d-flex align-items-center">
                                    <span class="mx-2 tbr_weight-medium">Tagihan</span>
                                </div>
                            </a>
                        </li>
                        <li class="nav-item" role="presentation">
                            <a class="nav-link" id="history-tab" data-toggle="tab" href="#history" role="tab" aria-controls="history" aria-selected="false">
                                <div class="d-flex align-items-center">
                                    <span class="mx-2 tbr_weight-medium">Riwayat Pembayaran</span>
                                </div>
                            </a>
                        </li>
                        <li class="nav-item" role="presentation">
                            <a class="nav-link {{ request()->query('cancel') ? 'active':'' }}" id="cancel-tab" data-toggle="tab" href="#cancel" role="tab" aria-controls="cancel" aria-selected="false">
                                <div class="d-flex align-items-center">
                                    <span class="mx-2 tbr_weight-medium">Dibatalkan</span>
                                </div>
                            </a>
                        </li>
                    </ul>
                    <div class="tab-content tbr_tab_content" id="myTabContent">
                        <div class="tab-pane fade {{ request()->query('cancel') ? '':'show active' }}" id="bill" role="tabpanel" aria-labelledby="bill-tab">
                            @include('student-invoice.partials.bill')
                        </div>
                        <div class="tab-pane fade" id="history" role="tabpanel" aria-labelledby="history-tab">
                            @include('student-invoice.partials.history')
                        </div>
                        <div class="tab-pane fade {{ request()->query('cancel') ? 'show active':'' }}" id="cancel" role="tabpanel" aria-labelledby="cancel-tab">
                            @include('student-invoice.partials.cancel')
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @include('student-invoice.partials.modal-cancel')
    </div>

@endsection
@section('blockfoot')
    <script src="{{ asset('porto/vendor/datatables/media/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('porto/vendor/datatables/media/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('porto/vendor/datatables/dataTables.fixedColumns.min.js') }}"></script>
    <script src="{{ asset('porto/vendor/datatables/extras/TableTools/anyNumber/anyNumber.js') }}"></script>
    <script src="{{ asset('assets/js/student-invoice/student-transaction-datatable.js') }}"></script>
    {{-- <script src="{{ asset('assets/js/student-invoice/student-bill-datatable.js') }}"></script> --}}
    <script src="{{ asset('assets/js/student-invoice/student-bill-serverside.js') }}"></script>
    <script src="{{ asset('porto/vendor/moment/luxon.min.js') }}"></script>
    <script src="{{ asset('assets/js/student-invoice/student-bill-filter.js') }}"></script>
    <script src="{{ asset('assets/js/student-invoice/student-transaction-filter.js') }}"></script>
    <script src="{{ asset('assets/js/student-invoice/make-transaction.js') }}"></script>
    <script src="{{ asset('assets/js/student-invoice/detail-invoice.js') }}"></script>
    <script src="{{ asset('assets/js/student-invoice/cancel-transaction.js') }}"></script>
    <script src="{{ asset('assets/js/default-ajax2.js') }}"></script>
    {{-- <script src="{{ asset('assets/js/default-delete.js') }}"></script> --}}
    <script>
        let urlBill = "{{ route('studentInvoice.listBillServerSide', $studentGrade->id) }}";
        let urlTransaction = "{{ route('studentInvoice.listTransaction', $studentGrade->id) }}";
        let urlCancel = "{{ route('studentInvoice.listCancel', $studentGrade->id) }}";
        let orderFalseBill = [0,8];
        let selectorBill = ".bill"
        let billDatatable;
        var sekali = 0;

        $(function() {
            billDatatable = initStudentBillDT(urlBill, orderFalseBill, selectorBill, datatableCallback, function(row, data, column) {
                datatableRowCallback(row, data, column);
            });
        });

        let transactionDatatable;
        let orderFalseTransaction = [5];
        let selectorTransaction = ".transaction"

        $('a[data-toggle="tab"]#history-tab').on('shown.bs.tab', function (e) {
            if (!transactionDatatable) {
                transactionDatatable = initCustomDatatables(urlTransaction, orderFalseTransaction, selectorTransaction);
            }
        })

        let cancelDatatable;
        let orderFalseCancel = [5];
        let selectorCancel = ".cancel"
        var getUrlParameter = function getUrlParameter(sParam) {
            var sPageURL = window.location.search.substring(1),
                sURLVariables = sPageURL.split('&'),
                sParameterName,
                i;

            for (i = 0; i < sURLVariables.length; i++) {
                sParameterName = sURLVariables[i].split('=');

                if (sParameterName[0] == sParam) {
                    return typeof sParameterName[1] == undefined ? true : decodeURIComponent(sParameterName[1]);
                }
            }
            return false;
        };
        var cancel = getUrlParameter('cancel');
        $(function () {
            if(cancel) {
                cancelDatatable = initCustomDatatables(urlCancel, orderFalseCancel, selectorCancel);
                $("body").tooltip({ selector: '[data-toggle=tooltip]' });
            }
        });
        $('a[data-toggle="tab"]#cancel-tab').on('shown.bs.tab', function (e) {
            if (!cancelDatatable) {
                cancelDatatable = initCustomDatatables(urlCancel, orderFalseCancel, selectorCancel);
            }
            $(function () {
                $("body").tooltip({ selector: '[data-toggle=tooltip]' });
            });
        })

        // Jika checkbox pada header ter "checked", maka checkbox pada row akan ter "checked" semua.
        // Jika checkbox pada header ter "uncheck", maka checkbox pada row akan ter "uncheck" semua.
        // Jika semua row ter "checklist" maka bulk action ditambahkan class "tbr_active".
        $('#tbr_check_all_header').click(function() {
            if ($(this).is(':checked') && $('.tbr_data_check').length > 0) {
                $('.tbr_data_check').prop('checked', true);
                $('#tbr_bulk_action').addClass('tbr_active');
            } else {
                $('.tbr_data_check').prop('checked', false);
                $('#tbr_bulk_action').removeClass('tbr_active');
            }
        });

        // Ketika semua row ter "checked" dalam hal ini manual satu persatu, maka checkbox pada header ter "checked".
        // Ketika semua row ter "uncheck" dalam hal ini manual satu persatu, maka checkbox pada header yer "uncheck".
        // Jika ada salah satu atau beberapa row ter "checklist" maka bulk action ditambahkan class "tbr_active".
        function checkCheckbox() {
            var length = $('.tbr_data_check').length;
            var totalchecked = 0;

            $('.tbr_data_check').each(function() {
                if ($(this).is(':checked')) {
                    totalchecked+=1;
                }
            });

            if (totalchecked == length) {
                $("#tbr_check_all_header").prop('checked', true);
            } else {
                $('#tbr_check_all_header').prop('checked', false);
            }

            console.log(totalchecked);

            if (totalchecked > 0) {
                $('#tbr_bulk_action').addClass('tbr_active');
            } else {
                $('#tbr_bulk_action').removeClass('tbr_active');
            }
        }
    </script>
     <script>
        $('.tbr_finance').addClass('nav-expanded');
        $('.tbr_finance__student_bill').addClass('nav-active');
    </script>
@endsection
