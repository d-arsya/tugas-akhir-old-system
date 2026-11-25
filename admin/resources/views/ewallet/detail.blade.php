@extends('layouts.app')
@section('title', 'Transaksi')
@section('blockhead')
    <link rel="stylesheet" href="{{ asset('assets/css/datatable.css') }}">
    <link rel="stylesheet" href="{{ asset('porto/vendor/datatables/media/css/dataTables.bootstrap4.css') }}">
    <link rel="stylesheet" href="{{ asset('porto/vendor/datatables/fixedColumns.dataTables.min.css') }}">
@endsection
@section('content')
    <header class="page-header">
        <h2>Transaksi</h2>
        <div class="right-wrapper text-right">
            <ol class="breadcrumbs">
                <li>
                    <a href="{{ url('/') }}">
                        <i class="bx bx-home-alt" aria-hidden="true"></i>
                    </a>
                </li>
                <li>
                    <a href="{{ route('ewallet') }}">Dompet</a>
                </li>
                <li>
                    <span>Transaksi</span>
                </li>
            </ol>
        </div>
    </header>

    @if($ewallet->ewalletable_type == 'App\Models\Student')
        @include('ewallet._partials.student-detail')
    @elseif($ewallet->ewalletable_type == 'App\Models\Merchant')
        @include('ewallet._partials.merchant-detail')
    @endif
    @include('ewallet.top-up-modal')
    @include('ewallet.withdraw-modal')
    @include('ewallet.top-up-confirmation-modal')
    @include('ewallet.withdraw-confirmation-modal')
@endsection
@section('blockfoot')
    <script src="https://cdn.jsdelivr.net/npm/pincode-input@0.4.2/dist/pincode-input.min.js"></script>
    <script src="{{ asset('porto/vendor/datatables/media/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('porto/vendor/datatables/media/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('porto/vendor/datatables/extras/TableTools/anyNumber/anyNumber.js') }}"></script>
    <script src="{{ asset('porto/vendor/autoNumeric/autoNumeric.min.js') }}"></script>
    <script src="{{ asset('assets/js/custom-default-ajax.js') }}"></script>
    <script src="{{ asset('assets/js/ewallet/transaction-datatable.js') }}"></script>
    <script src="{{ asset('assets/js/ewallet/validate-pin.js') }}"></script>
    <script>
        var url = "{{ route('ewallet.transactionList', ['ewallet' => $ewallet->id]) }}";
        var orderFalse = [6];
        var table = "";
        
        $(function() {
            table = initDatatable(url, orderFalse);
        });

        $("#tbr_top_up_modal").find("form").on("submit", function(e) {
            e.preventDefault();

            // Show confirmation modal
            $('#tbr_top_up_confirmation_modal').modal('show');

            // Handling confirmation
            $('#tbr_top_up_confirmation_modal').on('shown.bs.modal', function (e){
                e.preventDefault();
                var amountValue = $("#tbr_top_up_modal").find("#amount").val();
                var topUpAmount = "Rp " + (amountValue !== '' && amountValue !== 0 ? amountValue : 0);
                $(this).find('#top-up-amount').text(topUpAmount);

                $('#tbr_top_up_confirmation_modal button[type="submit"]').off('click').on('click', function(e) {
                    e.preventDefault();
                    $('#tbr_top_up_confirmation_modal').modal('hide');
                    
                    setTimeout(function() {
                        defaultAjax($("#tbr_top_up_modal").find("form"));
                    }, 500);
                });
            });
        });

        $("#tbr_withdraw_modal").find("form").off('submit').on("submit", function(e) {
            e.preventDefault();

            // Show confirmation modal
            $('#tbr_withdraw_confirmation_modal').modal('show');

            // Handling confirmation
            $('#tbr_withdraw_confirmation_modal').on('shown.bs.modal', function (e){
                e.preventDefault();
                var amountValue = $("#tbr_withdraw_modal").find("#amount").val();
                var topUpAmount = "Rp " + (amountValue !== '' && amountValue !== 0 ? amountValue : 0);
                $(this).find('#withdraw-amount').text(topUpAmount);

                $('#tbr_withdraw_confirmation_modal button[type="submit"]').off('click').on('click', function(e) {
                    e.preventDefault();
                    $('#tbr_withdraw_confirmation_modal').modal('hide');
                    
                    defaultAjax($("#tbr_withdraw_modal").find("form"));
                    // setTimeout(function() {
                    //     defaultAjax($("#tbr_top_up_modal").find("form"));
                    // }, 500);
                });
            });
        });

        new AutoNumeric.multiple('.number-separator', {
            allowDecimalPadding: false,
            minimumValue: 0,
            decimalCharacter: ",",
            digitGroupSeparator: ".",
            defaultValueOverride: "",
            modifyValueOnWheel: false,
        });

        $('.tbr_ewallet').addClass('nav-expanded');
        $('.tbr_ewallet .tbr_ewallet__account').addClass('nav-active');
        $('.tbr_ewallet .tbr_circle').removeClass('tbr_bg-primary').addClass('tbr_bg-warning');
    </script>
@endsection