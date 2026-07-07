@extends('layouts.app')
@section('title', 'Detail Pembayaran')
@section('blockhead')
    <link rel="stylesheet" href="{{ asset('porto/vendor/datatables/media/css/dataTables.bootstrap4.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/student-invoice/custom-detail.css') }}">
@endsection
@section('content')
    @include('student-invoice.partials.detail-history-page-header')

    <div class="row">
        <div class="col-lg-3">
            <div class="card tbr_card mb-4">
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
                        <div class="tbr_weight-italic">{{ $transaction->studentGradeWithTrashed->fullname ?? '-' }}</div>
                    </div>
                    <div class="tbr_block_info">
                        <div>Jenjang & Kelas</div>
                        <div class="tbr_weight-italic">{{ $transaction->studentGradeWithTrashed()->with('level')->first()->level->name .', Kelas '. $transaction->studentGradeWithTrashed->grade .' '. $transaction->studentGradeWithTrashed->sub_grade }}</div>
                    </div>
                    <div class="tbr_block_info">
                        <div>Nama Orang Tua atau Wali</div>
                        <div class="tbr_weight-italic">{{ $transaction->studentGradeWithTrashed->father_fullname ?? '-' }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-9">
            <div class="card tbr_card mb-4">
                <div class="card-body p-4">
                    <div class="row mb-3">
                        <div class="tbr_card_intro col-md-6">
                            <div class="tbr_title">
                                Detail Pembayaran
                            </div>
                            <span class='alert tbr_alert-primary rounded font-weight-bold p-1'>{{ $transaction->student_transaction_code }}</span>
                            @if ($transaction->status == 'invalid')
                                <span class='alert tbr_alert-danger rounded font-weight-bold p-1'>Dibatalkan</span>
                            @endif
                            <p class="tbr_text-grey m-0">Dibayar pada tanggal {{ formatDate($transaction->created_at, 'd F Y \j\a\m H:i') }}</p>
                        </div>
                        <div class="col-md-6 text-right">
                            <div class="d-flex align-items-center justify-content-start justify-content-lg-end mt-3 mt-lg-0 mb-1 mb-lg-0">
                                <a
                                    href="{{ route('studentInvoice.edit', $studentGrade->id) }}"
                                    anim="ripple"
                                    class="btn tbr_btn mr-3 p-2 tbr_btn-light-info d-inline-flex"
                                    data-toggle="tooltip"
                                    data-placement="left"
                                    title="Kembali"
                                >
                                    <svg xmlns="http://www.w3.org/2000/svg" id="Group_2494" data-name="Group 2494" width="24" height="24" viewBox="0 0 24 24">
                                        <path class="tbr_except" id="Path_294" data-name="Path 294" d="M0,0H24V24H0Z" fill="none" fill-rule="evenodd"/>
                                        <rect class="tbr_white" id="Rectangle_1086" data-name="Rectangle 1086" width="2" height="14" rx="1" transform="translate(5 13) rotate(-90)" fill="#6866e9" opacity="0.3"/>
                                        <path id="Path_295" data-name="Path 295" d="M3.707,15.707a1,1,0,0,1-1.414-1.414l6-6a1,1,0,0,1,1.383-.03l6,5.5a1,1,0,1,1-1.351,1.474L9.03,10.384Z" transform="translate(-3 21) rotate(-90)" fill="#6866e9"/>
                                    </svg>
                                </a>
                                <a href="{{ route('studentInvoice.printTransaction', $transaction->id) }}" anim="ripple" class="btn tbr_btn tbr_btn-secondary d-inline-flex mr-3 p-2" target="_blank">
                                    <svg id="Group_6797" data-name="Group 6797" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
                                        <rect id="Rectangle_2968" data-name="Rectangle 2968" width="24" height="24" fill="none"/>
                                        <path id="Path_983" data-name="Path 983" d="M16,17v4a1,1,0,0,1-1,1H9a1,1,0,0,1-1-1V17H5a2,2,0,0,1-2-2V8A2,2,0,0,1,5,6H19a2,2,0,0,1,2,2v7a2,2,0,0,1-2,2Zm1.5-6A1.5,1.5,0,1,0,16,9.5,1.5,1.5,0,0,0,17.5,11ZM10,14v6h4V14Z" fill="#fff" fill-rule="evenodd"/>
                                        <rect id="Rectangle_2969" data-name="Rectangle 2969" width="8" height="2" rx="1" transform="translate(8 2)" fill="#fff" opacity="0.3"/>
                                    </svg>
                                </a>
                                <a href="{{ route('studentInvoice.downloadTransaction', $transaction->id) }}" anim="ripple" class="btn tbr_btn tbr_btn-danger d-inline-flex mr-3 p-2">
                                    <svg id="Group_6798" data-name="Group 6798" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
                                        <path class="tbr_except" id="Path_984" data-name="Path 984" d="M0,0H24V24H0Z" fill="none" fill-rule="evenodd"/>
                                        <path id="Path_985" data-name="Path 985" d="M5.747,13.043A6,6,0,1,1,14.811,6.5H17.25a3.75,3.75,0,0,1,0,7.5h-9A3.736,3.736,0,0,1,5.747,13.043Z" fill="#fff" fill-rule="evenodd" opacity="0.3"/>
                                        <path id="Path_986" data-name="Path 986" d="M11.129,15.734V17.69H9.121a.5.5,0,0,0-.5.5v1.023a.5.5,0,0,0,.5.5h2.008V21.67a.5.5,0,0,0,.823.382l3.506-2.968a.5.5,0,0,0,0-.763l-3.506-2.968a.5.5,0,0,0-.823.382Z" transform="translate(30.621 6.702) rotate(90)" fill="#fff"/>
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </div>
                    <span class="tbr_text-grey font-italic">Item tagihan yang dipilih</span>
                    <div class="table-style mt-2">
                        <table class="cost-table">
                            <thead>
                                <tr>
                                    <th class="text-weight-600 tbr_text-grey">No</th>
                                    <th class="text-weight-600 tbr_text-grey">Nama Biaya</th>
                                    <th class="text-weight-600 tbr_text-grey">Jatuh Tempo</th>
                                    <th class="text-weight-600 tbr_text-grey">Biaya</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($invoices as $key => $invoice)
                                {{-- {{ dd($tot) }} --}}
                                <tr>
                                    <td>{{ $key + 1 }}</td>
                                    <td>{{ $invoice->name }}</td>
                                    <td>{{ formatDate($invoice->due_date, 'd F Y') }}</td>
                                    <td>{{ rupiah($amount[$key]) }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th colspan="2" class="text-weight-600 tbr_text-grey">Sisa yang harus dibayar</th>
                                    <th></th>
                                    <th class="text-weight-600 tbr_text-primary">{{ 'Rp ' . number_format($total_amount, 0, ",", ".") }}</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    <span class="tbr_text-grey font-italic">Item transaksi</span>
                    <div class="table-style mt-2">
                        <table class="cost-table">
                            <thead>
                                <tr>
                                    <th class="text-weight-600 tbr_text-grey">No</th>
                                    <th class="text-weight-600 tbr_text-grey">Keterangan</th>
                                    <th class="text-weight-600 tbr_text-grey">Tanggal</th>
                                    <th class="text-weight-600 tbr_text-grey">Total Biaya</th>
                                    <th class="text-weight-600 tbr_text-grey">Dibayar</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>{{ 1 }}</td>
                                    <td>{{ $transaction->desc }}</td>
                                    <td>{{ formatDate($transaction->paid_at, 'd F Y \j\a\m\ H:i') }}</td>
                                    <td>{{ 'Rp ' . number_format($total_amount, 0, ",", ".") }}</td>
                                    <td>{{ 'Rp ' . number_format($transaction->amount, 0, ",", ".") }}</td>
                                </tr>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th colspan="2" class="text-weight-600 tbr_text-grey">Balance</th>
                                    <th></th>
                                    <th></th>
                                    <th class="text-weight-600 tbr_text-primary">{{ 'Rp ' . number_format($total_balance, 0, ",", ".") }}</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
            <form action="{{ route('studentInvoice.updateTransaction', $transaction->id) }}" method="POST" id="main-form">
                @csrf
                @method('PATCH')
                <div class="card tbr_card">
                    <div class="card-body p-4">
                        <div class="row mb-4">
                            <div class="col-md-3 text-right">
                                <label for="note">Catatan bila diperlukan</label>
                            </div>
                            <div class="col-md-9">
                                <textarea class="form-control"  name="note" id="note" rows="5">{{ $transaction->note }}</textarea>
                            </div>
                        </div>
                        @if ($transaction->status == 'invalid')
                        <div class="row mb-4">
                            <div class="col-md-3 text-right">
                                <label for="note">Alasan pembayaran ini dibatalkan</label>
                            </div>
                            <div class="col-md-9">
                                <textarea class="form-control" name="cancel_note" id="cancel_note" rows="5">{{ $transaction->cancel_note }}</textarea>
                            </div>
                        </div>
                        @endif
                        <div class="d-flex justify-content-end">
                            <div>
                                <a href="{{ route('studentInvoice.edit', $studentGrade->id) }}" anim="ripple" class="btn tbr_btn tbr_btn-light d-inline-flex mr-2">
                                    Kembali
                                </a>
                                <button type="submit" anim="ripple" class="btn tbr_btn tbr_btn-primary d-inline-flex">
                                    <span class="tbr_btn_text">Simpan</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

@endsection
@section('blockfoot')
    <script src="{{ asset('porto/vendor/datatables/media/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('porto/vendor/datatables/media/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('assets/js/default-ajax.js') }}"></script>
    <script src="{{ asset('assets/js/default-delete.js') }}"></script>

    <script>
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
        var download = getUrlParameter('download');
        console.log(download);
        if(download == 'yes'){
            setTimeout(() => {
                location.href = "{{ route('studentInvoice.downloadTransaction', $transaction->id) }}";
            }, 700);
        }
    </script>

    <script>
        $('.tbr_finance').addClass('nav-expanded');
        $('.tbr_finance__student_bill').addClass('nav-active');
    </script>
@endsection
