@extends('layouts.app')
@section('title', 'Detail Pembayaran')
@section('blockhead')
    <link rel="stylesheet" href="{{ asset('porto/vendor/datatables/media/css/dataTables.bootstrap4.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/student-invoice/custom.css') }}">
@endsection
@section('content')
    @include('student-invoice.partials.detail-page-header')

    <div class="row">
        <div class="col-lg-3">
            <div class="card tbr_card">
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
            <div class="card tbr_card">
                <div class="card-body p-4">
                    <div class="tbr_card_intro mb-4">
                        <div class="tbr_title">
                            Buat Pembayaran
                        </div>
                        <p class="tbr_text-grey m-0">Pastikan item tagihan sesuai dengan yang Anda pilih.</p>
                    </div>
                    <span class="tbr_text-grey font-italic">Item tagihan yang dipilih</span>
                    <div class="table-style mt-2">
                        <table>
                            <thead>
                                <tr>
                                    <th class="text-weight-600">No</th>
                                    <th class="text-weight-600">Nama Biaya</th>
                                    <th class="text-weight-600">Jatuh Tempo</th>
                                    <th class="text-weight-600">Biaya</th>
                                    <th class="text-weight-600">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if (count($invoices) > 0)
                                    @foreach ($invoices as $key => $invoice)
                                    {{-- @php
                                        $installment = [];
                                        if ($invoice->status == 'unpaid' && $invoice->payment_method == 'installment' ) {
                                            foreach ($invoice->studentTransactions->where('status', 'valid') as $index => $value) {
                                                if ($invoice->status == 'unpaid' && $invoice->payment_method == 'installment' ) {
                                                    $installment[] = $invoice->studentTransactions[$index]->amount;
                                                }
                                            }

                                            if (\App\Models\StudentInvoice::where([
                                                    'unique_id' => $invoice->unique_id - 1,
                                                    'status' => 'unpaid'
                                                ])->where('payment_method', '!=', 'installment')->exists()) {
                                                $total_installment = $invoice->amount - \App\Models\StudentInvoice::where([
                                                    'unique_id' => $invoice->unique_id - 1,
                                                    'status' => 'unpaid'
                                                ])->where('payment_method', '!=', 'installment')->first()->amount;
                                            } else {
                                                $installments = array_sum($installment);
                                                $total_installment = $invoice->amount - $installments;
                                            }
                                        }
                                    @endphp --}}
                                    <tr>
                                        <td>{{ $key + 1 }}</td>
                                        <td>{{ $invoice->name }}</td>
                                        <td>{{ formatDate($invoice->due_date, 'd F Y') }}</td>
                                        <td>{{ 'Rp ' . number_format($installment[$key], 0, ",", ".") }}</td>
                                        <td><div class="action ml-3">
                                            <a
                                            href="javascript:void(0)"
                                            class="tbr_btn_remove modal-with-zoom-anim ws-normal"
                                            onclick="deleteData(event, {{$invoice->id}}, '{{ route('studentInvoice.createTransaction', $studentGrade->student->id) }}', 'new')"
                                            >
                                                <img src="{{ asset('/assets/svg/icons/data_destroy.svg') }}" alt="Detail" >
                                            </a>
                                        </div></td>
                                    </tr>
                                    @endforeach
                                @else
                                    <tr>
                                        <td colspan="5" align="center">Tidak ada biaya yang anda pilih.</td>
                                    </tr>
                                @endif
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th colspan="2" class="text-weight-600">Total yang harus dibayar</th>
                                    <th></th>
                                    <th colspan="2" class="text-weight-600 tbr_text-primary">{{ 'Rp ' . number_format($total, 0, ",", ".") }}</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                    <form action="{{ route('studentInvoice.storeTransaction') }}" method="POST" id="main-form">
                        @csrf
                        <div class="card tbr_cost_card mb-4">
                            <div class="card-body p-4">
                                <input type="hidden" id="total_amount" name="total_amount" value="{{ $total }}">
                                <input type="hidden" id="student_grade_id" name="student_grade_id" value="{{ $studentGrade->id }}">
                                @foreach ($invoices as $key => $invoice)
                                    <input type="hidden" id="invoice_id" name="invoice_id[]" value="{{ $invoice->id }}">
                                    <input type="hidden" id="amounts" name="amounts[]" value="{{ $installment[$key] }}">
                                @endforeach
                                <div class="form-input mb-2">
                                    <label class="tbr_text-grey font-weight-bold" for="desc">Keterangan</label>
                                    <input
                                        class="form-control"
                                        type="text"
                                        name="desc"
                                        id="desc"
                                    >
                                </div>
                                <div class="form-input row">
                                    <div class="col-md-7">
                                        <label class="tbr_text-grey font-weight-bold" for="paid_amount">Dibayar</label>
                                        <div class="input-group tbr_fix_ig">
                                            <div class="input-group-prepend tbr_text-grey">Rp</div>
                                            <input type="text" class="form-control number-separator" id="paid_amount" name="amount" autocomplete="off">
                                        </div>
                                    </div>
                                    <div class="col-md-5">
                                        <label class="tbr_text-grey" for="cashback_amount">Kembali</label>
                                        <div class="input-group tbr_fix_ig">
                                            <div class="input-group-prepend tbr_text-grey">Rp</div>
                                            <input type="text" class="form-control" id="cashback_amount" name="cashback" disabled>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <textarea class="form-control mb-4" name="note" id="note" rows="5" placeholder="Catatan jika diperlukan"></textarea>
                        <div class="d-flex justify-content-end">
                            <div>
                                <a href="{{ route('studentInvoice.edit', $studentGrade->student->id) }}" anim="ripple" class="btn tbr_btn tbr_btn-light d-inline-flex mr-2">
                                    Kembali
                                </a>
                                <button type="submit" anim="ripple" class="btn tbr_btn tbr_btn-primary d-inline-flex" {{ count($invoices) > 0 ? '':'disabled' }}>
                                    <span class="tbr_btn_text">Simpan</span>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @include('student-invoice.partials.modal-delete')

@endsection
@section('blockfoot')
    <script src="{{ asset('porto/vendor/datatables/media/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('porto/vendor/datatables/media/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('porto/vendor/moment/luxon.min.js') }}"></script>
    <script src="{{ asset('porto/vendor/autoNumeric/autoNumeric.min.js') }}"></script>
    <script src="{{ asset('assets/js/student-invoice/create-transaction.js') }}"></script>
    <script src="{{ asset('assets/js/student-invoice/student-invoice-filter.js') }}"></script>
    <script src="{{ asset('assets/js/student-invoice/make-transaction.js') }}"></script>
    <script src="{{ asset('assets/js/student-invoice/delete-invoice.js') }}"></script>
    <script src="{{ asset('assets/js/student-invoice/ajax-create-transaction.js') }}"></script>
    <script>
        if ($(".number-separator")[0]) {
            var ab = new AutoNumeric('.number-separator', {
                allowDecimalPadding: false,
                minimumValue: 0,
                decimalCharacter: ",",
                digitGroupSeparator: ".",
                defaultValueOverride: "",
                modifyValueOnWheel: false,
            });
		}
    </script>
    <script>
        $('.tbr_finance').addClass('nav-expanded');
        $('.tbr_finance__student_bill').addClass('nav-active');
    </script>
@endsection
