@extends('layouts.app')
@section('title')
    Dompet Digital
@endsection
@section('blockhead')
@endsection
@section('workspace', 'tbr_workspace_bg')
@section('page-title')
    <div class="tbr_page_title">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center">
                <h2 class="tbr_title">Aktivasi Dompet Digital</h2>
                <ul class="tbr_breadcrumbs">
                    <li>
                        <a href="{{ route('profile') }}">
                            <div class="d-flex align-items-center">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="17.328" viewBox="0 0 18 17.328">
                                    <path id="Path_113" data-name="Path 113" d="M3.957,8.415l7.521-4.6a1,1,0,0,1,1.043,0l7.521,4.6A2,2,0,0,1,21,10.122V19a2,2,0,0,1-2,2H5a2,2,0,0,1-2-2V10.122A2,2,0,0,1,3.957,8.415ZM10,13a1,1,0,0,0-1,1v3a1,1,0,0,0,1,1h4a1,1,0,0,0,1-1V14a1,1,0,0,0-1-1Z" transform="translate(-3 -3.672)" fill="#e4007e" fill-rule="evenodd" />
                                </svg>
                            </div>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('ewallet.index') }}" class="ml-2">Dompet Digital</a>
                    </li>
                    <li>
                        <a href="{{ route('ewallet.index') }}" class="ml-2">Transaksi</a>
                    </li>
                    <li>
                        <a href="{{ route('ewallet.transactionDetail', $ewalletTransaction->id) }}" class="ml-2">Detail</a>
                    </li>
                    <li>
                        <span class="ml-2">Konfirmasi</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
@endsection
@section('content')
    <div class="container tbr_ewallet">
        <div class="row">
            <div class="col-lg-3">
                @include('layouts.sidebar-left')
            </div>
            <div class="col-lg-9">
                <div class="card mt-lg-5 tbr_card_dashboard">
                    <div class="card-body p-4">
                        <h5 class="tbr_weight-bold mr-2">Konfirmasi</h5>
                        <p class="mb-5">Konfirmasi akan kami proses maksimal 1 x 24 jam. Bila ada pertanyaan segera hubungi pihak Pondok ROJA</p>
                        <form action="{{ route('ewallet.confirm', $ewalletTransaction->id) }}" method="post" class="tbr_main_form" autocomplete="off">
                            @csrf
                            @method('PATCH')
                            <div class="form-group row">
                                <div class="col-md-4">
                                    <label for="" class="float-md-right mt-2">ID eWallet & Transaction</label>
                                </div>
                                <div class="col-md-6">
                                    <div class="row">
                                        <div class="col-md-5">
                                            <div class="form-group mb-md-0">
                                                <input type="text" class="form-control" value="{{ $ewalletTransaction->ewallet->unique_id }}" readonly>
                                            </div>
                                        </div>
                                        <div class="col-md-7">
                                            <div class="form-group mb-0">
                                                <input type="text" class="form-control" value="{{ $ewalletTransaction->code }}" readonly>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class="col-md-4">
                                    <label for="" class="float-md-right mt-2">Nominal yang ditransfer</label>
                                </div>
                                <div class="col-md-6">
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            Rp
                                        </div>
                                        <input type="text" class="form-control number-separator" value="{{ substr(rupiah($ewalletTransaction->total_amount), 3) }}" readonly>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class="col-md-4">
                                    <label for="" class="float-md-right mt-2">Bank Tujuan</label>
                                </div>
                                <div class="col-md-6">
                                    {{-- <input type="text" class="form-control" value="{{ $ewalletTransaction->destination_bank }}" readonly> --}}
                                    <input type="text" class="form-control" value="BSI 7192852646 a.n Tabungan Pondok ROJA" readonly>
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class="col-md-4">
                                    <label for="" class="float-md-right mt-2">Tanggal Transfer</label>
                                </div>
                                <div class="col-md-6">
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <img src="{{ asset('assets/svg/icons/eWallet-Datepicker.svg') }}" alt="icon">
                                        </div>
                                        <input type="text" class="form-control input-datepicker" name="payment_date" id="payment_date">
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class="col-md-4">
                                    <label for="" class="float-md-right mt-2">Keterangan</label>
                                </div>
                                <div class="col-md-6">
                                    <textarea name="payment_note" id="payment_note" cols="30" rows="5" class="form-control"></textarea>
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class="col-md-4">
                                    <label for="" class="float-md-right mt-2">Bukti Transfer</label>
                                </div>
                                <div class="col-md-6">
                                    <div class="d-flex align-items-center">
                                        <label for="payment_attachment" class="btn tbr_btn tbr_btn-secondary mr-2">
                                            Upload
                                        </label>
                                        <input type="file" class="d-none" name="payment_attachment" id="payment_attachment">
                                        <span class="tbr_filename mb-2"></span>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class="col-md-4">
                                </div>
                                <div class="col-md-6">
                                    <button type="submit" class="btn btn-block tbr_btn tbr_btn-info">
                                        <div class="tbr_btn_text">
                                            <img src="{{ asset('assets/svg/icons/Icon-Paperplane.svg') }}" alt="icon" class="mr-2">
                                            Kirim Sekarang
                                        </div>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('blockfoot')
    <script src="{{ asset('vendor/autoNumeric/autoNumeric.min.js') }}"></script>
    <script src="{{ asset('assets/js/default-ajax.js') }}"></script>
    <script>
        var datePicker = $('.input-datepicker').datepicker({
            format: "dd/mm/yyyy",
            autoclose: true,
            todayHighlight: true,
            endDate: '+0d'
        });

        $(function() {
            $("#payment_attachment").change(function() {
                var fileName = $(this).val().split("\\").pop();
                const maxString = 30;
                fileName = fileName.length > maxString ? fileName.substr(0, maxString) + '...' : fileName;
                $(this).siblings(".tbr_filename").addClass("selected").html(fileName);
            });

            $(".tbr_main_form").on("submit", function(e) {
                e.preventDefault();
                defaultAjaxWithFile($(this));
            });

            new AutoNumeric.multiple('.number-separator', {
                allowDecimalPadding: false,
                minimumValue: 0,
                decimalCharacter: ",",
                digitGroupSeparator: ".",
                defaultValueOverride: "",
                modifyValueOnWheel: false,
            });
        })
    </script>
@endsection
