@extends('layouts.app')
@section('title', 'Detail Pembayaran')
@section('blockhead')
    <link rel="stylesheet" href="{{ asset('porto/vendor/datatables/media/css/dataTables.bootstrap4.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/student-invoice/custom-detail.css') }}">
@endsection
@section('content')
    @include('student-invoice.partials.detail-bill-page-header')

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
            <div class="card tbr_card mb-4">
                <div class="card-body p-4">
                    <div class="row align-items-center">
                        <div class="col-md-10">
                            <div class="tbr_card_intro">
                                @if (strpos($invoice->name, 'Bulan') == true)
                                <div class="tbr_title mr-2">
                                    @php
                                       $name = explode(" Bulan", $invoice->name, 2)
                                    @endphp
                                    {{ $name[0] }}
                                </div>
                                    <span class='alert tbr_alert-primary rounded font-weight-bold p-1'>{{ getAfterMonth($invoice->name) }}</span>
                                @else
                                <div class="tbr_title mr-3">
                                    @php
                                       $name = explode(" ke", $invoice->name, 3)
                                    @endphp
                                    {{ $name[0] }}
                                </div>
                                    <span class='alert tbr_alert-primary rounded font-weight-bold p-1'>{{ substr($invoice->name, strpos($invoice->name, 'ke')) }}</span>
                                @endif
                                <p class="tbr_text-grey m-0">Dibuat pada tanggal {{ formatDate($invoice->created_at, 'd F Y \j\a\m H:i') }}</p>
                            </div>
                        </div>
                        <div class="col-md-2">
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
                            </div>
                        </div>
                    </div>
                    <div class="row  mb-4">
                        <div class="col-md-7">
                            <p class="tbr_text-grey text-weight-600 m-0 mt-4">Detail Tagihan</p>
                            <table class="mt-0 mb-25 invoice-table">
                                <tr>
                                    <td class="tbr_text-grey text-default">Nama Tagihan</td>
                                    <td class="text-default text-weight-600">{{ $name[0] }}</td>
                                </tr>
                                <tr>
                                    <td class="tbr_text-grey text-default">Biaya Tagihan</td>
                                    <td class="text-default text-weight-600">{{ 'Rp ' . number_format($invoice->amount, 0, ",", ".") }}</td>
                                </tr>
                                <tr>
                                    <td class="tbr_text-grey text-default">Tanggal Jatuh Tempo</td>
                                    <td class="text-default text-weight-600">{{ formatDate($invoice->due_date, 'd F Y') }}</td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-5">
                            <p class="tbr_text-grey text-weight-600 m-0 mt-4 mr-3">Ditagihkan kepada</p>
                            <table class="mt-0 mb-25 invoice-table">
                                <tr>
                                    <td class="text-default text-weight-600">{{ $studentGrade->fullname }}</td>
                                </tr>
                                <tr>
                                    <td class="text-default text-weight-600">{{ $studentGrade->student->nis }}</td>
                                </tr>
                                <tr>
                                    <td class="text-default text-weight-600">{{ 'Kelas '. $studentGrade->grade }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                    <span class="tbr_text-grey font-italic">Item transaksi</span>
                    <div class="table-style mt-2">
                        <table class="cost-table">
                            <thead>
                                <tr>
                                    <th class="text-weight-600 tbr_text-grey">No</th>
                                    <th class="text-weight-600 tbr_text-grey">ID Pembayaran</th>
                                    <th class="text-weight-600 tbr_text-grey">Keterangan</th>
                                    <th class="text-weight-600 tbr_text-grey">Dibayar tanggal</th>
                                    <th class="text-weight-600 tbr_text-grey">Dibayar</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if(count($transactions->studentTransactions->where('status', 'valid')) > 0)
                                    @foreach ($transactions->studentTransactions->where('status', 'valid') as $key => $transaction)
                                    <tr>
                                        <td>{{ $key + 1 }}</td>
                                        <td class="text-weight-600 tbr_text-secondary">{{ $transaction->student_transaction_code }}</td>
                                        <td>{{ $transaction->note }}</td>
                                        <td>{{ formatDate($transaction->paid_at, 'd F Y \j\a\m H:i') }}</td>
                                        {{-- @if ($invoice->status == 'paid' && $loop->last)
                                            @php
                                                $sisa = $invoice->amount;
                                                for ($i = 0; $i < $key; $i++) {
                                                    $sisa = $sisa - $invoice->studentTransactions[$i]->amount;
                                                }
                                            @endphp
                                        @else
                                        <td>{{ rupiah($transaction->studentTransaction->amount > $invoice->amount ? optional(\App\Models\StudentInvoice::where('unique_id', $transaction->studentInvoice->unique_id - 1)->first())->amount : $invoice->studentTransactions[$key]->amount) }}</td>
                                        @endif --}}
                                        <td>{{ rupiah($amount[$key]) }}</td>
                                    </tr>
                                    @endforeach
                                @else
                                    <tr>
                                        <td colspan="5" align="center">Belum ada transaksi untuk tagihan ini.</td>
                                    </tr>
                                @endif
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th colspan="2" class="text-weight-600 tbr_text-grey">Sisa yang harus dibayar</th>
                                    <th></th>
                                    <th></th>
                                    <th colspan="1" class="text-weight-600 tbr_text-primary">{{ 'Rp ' . number_format($cost_remain, 0, ",", ".") }}</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
            <form action="{{ route('studentInvoice.update', $invoice->id) }}" method="POST" id="main-form">
                @csrf
                @method('PATCH')
                <div class="card tbr_card">
                    <div class="card-body p-4">
                        <div class="row mb-4">
                            <div class="col-md-3">
                                <label for="note">Catatan bila diperlukan</label>
                            </div>
                            <div class="col-md-9">
                                <textarea class="form-control"  name="note" id="note" rows="5">{{ $invoice->note }}</textarea>
                            </div>
                        </div>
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
        $('.tbr_finance').addClass('nav-expanded');
        $('.tbr_finance__student_bill').addClass('nav-active');
    </script>
@endsection
