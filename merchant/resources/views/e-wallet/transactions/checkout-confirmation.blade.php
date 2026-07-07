@extends('layouts.app')
@section('title')
    Konfirmasi Transaksi
@endsection
@section('blockhead')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/pincode-input@0.4.2/dist/pincode-input.min.css" />
@endsection
@section('workspace', 'tbr_workspace_bg')
@section('page-title')
    <div class="tbr_page_title">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center">
                <h2 class="tbr_title">Konfirmasi Transaksi</h2>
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
                        <span class="ms-2">Konfirmasi Transaksi</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
@endsection
@section('content')
    <div class="container">
        <div class="row">
            <div class="col-lg-3">
                @include('layouts.sidebar-left')
            </div>
            <div class="col-lg-9">
                <div class="card tbr_card_dashboard mt-4">
                    <div class="card-body p-4">
                        <div class="tbr_card_intro">
                            <h5 class="alert tbr_alert-warning text-center">
                                Konfirmasi Transaksi
                            </h5>
                        </div>
                        <div class="w-100 mt-4 pt-3 px-lg-4">
                            <div class="tbr_weight-bold fw-bold h6 mb-4" style="color: #4B4B4B;">Data Santri</div>
                            <div class="ps-0 px-lg-5">
                                <table class="table">
                                    <tr>
                                        <td class="tbr_text-grey ">Nomor Induk Santri</td>
                                        <td class="tbr_text-default text-weight-600 ">
                                            {{ $ewalletTransaction->ewallet->unique_id }}</td>
                                    </tr>
                                    <tr>
                                        <td class="tbr_text-grey">Nama Lengkap</td>
                                        <td class="tbr_text-default text-weight-600">
                                            {{ $ewalletTransaction->ewallet_belongs_name }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="tbr_text-grey border-0">Jenjang & Kelas</td>
                                        <td class="tbr_text-default text-weight-600 border-0">
                                            {{ $ewalletTransaction->ewalletTransactionDetail->ewallet->ewalletable->studentGrades()->firstwhere('grade_status', 'active')->level->name }},
                                            Kelas
                                            {{ $ewalletTransaction->ewalletTransactionDetail->ewallet->ewalletable->studentGrades()->firstwhere('grade_status', 'active')->grade }}
                                        </td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                        <div class="w-100 mt-4 px-lg-4">
                            <div class="tbr_weight-bold fw-bold h6 mb-4" style="color: #4B4B4B;">Data Transaksi</div>
                            @foreach ($ewalletTransaction->ewalletTransactionItems as $ewalletTransactionItem)
                                <div class="d-flex flex-column flex-md-row align-items-end ps-lg-5" id="contentItem">
                                    <span class="align-self-start me-lg-4 pt-1">{{ $loop->iteration }}.</span>
                                    <div class="row flex-grow-1">
                                        <div class="col-12 col-md-6">
                                            <label class="col-form-label" for="desc[]">Deskripsi <span
                                                    class="tbr_text-grey text-small"> required</span></label>
                                            <input type="text" class="form-control" name="desc[]"
                                                value="{{ $ewalletTransactionItem->description }}" disabled
                                                data-index='{{ $ewalletTransactionItem->id }}'>
                                        </div>
                                        <div class="col-12 col-md-6">
                                            <label class="col-form-label" for="amount[]">Nominal <span
                                                    class="tbr_text-grey text-small"> required</span></label>
                                            <div class="form-group">
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        Rp
                                                    </div>
                                                    <input type="text" class="form-control number-separator"
                                                        name="amount[]" disabled
                                                        value="{{ rupiah($ewalletTransactionItem->price, false) }}"
                                                        data-index="{{ $ewalletTransactionItem->id }}">
                                                </div>
                                            </div>
                                        </div>
                                        <input type="hidden" name="update-url[]"
                                            data-url="{{ route('transactions.update', ['transaction' => $ewalletTransactionItem->id]) }}"
                                            data-index="{{ $ewalletTransactionItem->id }}">
                                    </div>
                                    <div class="ms-4 mb-3 d-flex">
                                        <button type="button" class="btn tbr_btn tbr_btn-light-warning p-2"
                                            style="width:40px;" id="editButton"
                                            data-index="{{ $ewalletTransactionItem->id }}">
                                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path opacity="0.3"
                                                    d="M17.8334 6.95845L16.0417 8.75845L11.2417 3.95845L13.0417 2.16678C13.1972 2.00548 13.3836 1.87717 13.5898 1.78954C13.7959 1.70191 14.0177 1.65674 14.2417 1.65674C14.4657 1.65674 14.6875 1.70191 14.8937 1.78954C15.0998 1.87717 15.2862 2.00548 15.4417 2.16678L17.8334 4.55845C17.9947 4.71392 18.123 4.90032 18.2106 5.1065C18.2983 5.31268 18.3434 5.53442 18.3434 5.75845C18.3434 5.98248 18.2983 6.20421 18.2106 6.4104C18.123 6.61658 17.9947 6.80298 17.8334 6.95845ZM3.07504 18.2751L8.24171 16.5584L3.44171 11.7584L1.72504 16.9251C1.66212 17.1132 1.65287 17.315 1.69832 17.5081C1.74377 17.7011 1.84212 17.8776 1.98234 18.0178C2.12256 18.158 2.29909 18.2564 2.49211 18.3018C2.68512 18.3473 2.88699 18.338 3.07504 18.2751Z"
                                                    fill="#F7C000" />
                                                <path
                                                    d="M4.64171 17.7502L3.07504 18.2752C2.88699 18.3381 2.68512 18.3473 2.49211 18.3019C2.29909 18.2564 2.12256 18.1581 1.98234 18.0179C1.84212 17.8776 1.74377 17.7011 1.69832 17.5081C1.65287 17.3151 1.66212 17.1132 1.72504 16.9252L2.25004 15.3585L4.64171 17.7502ZM3.44171 11.7585L8.24171 16.5585L16.0417 8.7585L11.2417 3.9585L3.44171 11.7585Z"
                                                    fill="#F7C000" />
                                            </svg>
                                        </button>
                                        <button type="button" class="btn tbr_btn tbr_btn-success d-none p-2 submit-button"
                                            style="width:40px;" id="doneButton"
                                            data-index='{{ $ewalletTransactionItem->id }}'>
                                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path
                                                    d="M7.88599 17.0912C7.72545 17.0909 7.56669 17.0575 7.41959 16.9931C7.2725 16.9288 7.14022 16.8349 7.031 16.7172L1.347 10.6692C1.23511 10.5584 1.14672 10.4262 1.08712 10.2804C1.02752 10.1346 0.997925 9.97837 1.00011 9.82091C1.0023 9.66346 1.03623 9.50806 1.09986 9.36402C1.16349 9.21997 1.25551 9.09024 1.37044 8.98259C1.48536 8.87493 1.62082 8.79156 1.7687 8.73746C1.91659 8.68336 2.07387 8.65964 2.23113 8.66773C2.3884 8.67582 2.54241 8.71554 2.68397 8.78452C2.82553 8.85351 2.95172 8.95033 3.055 9.06921L7.875 14.2042L17.712 3.43921C17.8117 3.3145 17.936 3.21153 18.077 3.13664C18.218 3.06175 18.3729 3.01652 18.5321 3.00375C18.6913 2.99098 18.8514 3.01093 19.0026 3.06237C19.1538 3.11381 19.2928 3.19566 19.4112 3.30287C19.5295 3.41008 19.6247 3.54038 19.6908 3.68575C19.7569 3.83113 19.7925 3.98849 19.7955 4.14816C19.7985 4.30782 19.7687 4.46641 19.7081 4.61415C19.6475 4.76189 19.5573 4.89565 19.443 5.00721L8.751 16.7072C8.64294 16.8269 8.5113 16.923 8.36433 16.9894C8.21737 17.0559 8.05826 17.0912 7.897 17.0932L7.88599 17.0912Z"
                                                    fill="white" />
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <div class="d-flex justify-content-between mt-5 py-4 px-lg-4 transaction-shadow">
                            <div class="tbr_weight-bold fw-bold h6 mb-0" style="color: #4B4B4B;">Total Transaksi</div>
                            <div class="tbr_weight-bold h6 fw-bold mb-0 tbr_currentTotal-transaction--ewallet" style="color: #4B4B4B;">
                                {{ rupiah($ewalletTransaction->total_items_price) }}</div>
                        </div>
                        <div class="d-flex justify-content-between mt-5 px-lg-4">
                            <button type="button" class="btn tbr_btn tbr_btn-light-grey me-2" data-bs-toggle='modal'
                                data-bs-target='#modalCancel'>Batal</button>
                            <button type="button" class="btn tbr_btn tbr_btn-info" id="confirmButton" data-bs-toggle="modal"
                                @if ($ewalletTransaction->ewalletTransactionDetail->ewallet->is_active) data-bs-target="#modalPin" @else data-bs-target="#modalBlockedPin" @endif>
                                <div class="tbr_btn_text">Bayar</div>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @include('e-wallet.partials.modal-cancel-confirmation')
    @include('e-wallet.partials.modal-pin')
    @include('e-wallet.partials.modal-blocked-pin')
    @include('e-wallet.partials.modal-balance-low')
@endsection
@section('blockfoot')
    <script src="https://cdn.jsdelivr.net/npm/pincode-input@0.4.2/dist/pincode-input.min.js"></script>
    <script src="{{ asset('assets/js/e-wallet/store-pin.js') }}"></script>
    <script src="{{ asset('vendor/autoNumeric/autoNumeric.min.js') }}"></script>
    <script>
        const token = '{{ csrf_token() }}';
        const payUrl = "{{ route('transactions.validate_pin', $ewalletTransaction->id) }}";
    </script>
    <script src="{{ asset('assets/js/transaction/checkout.js') }}"></script>
@endsection
