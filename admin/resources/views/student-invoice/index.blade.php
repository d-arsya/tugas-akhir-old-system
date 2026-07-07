@extends('layouts.app')
@section('title', 'Pembayaran Santri - Pilih Santri')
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
                            <div class="w-md-75 mb-2">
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
                                        <select name="grade" id="grade" data-plugin-SelectTwo>
                                            <option value="" selected>Kelas</option>
                                            @foreach ($grades as $grade)
                                                <option value="{{ $grade->label }}">{{ $grade->label }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-5">
                                    <div class="mb-2">
                                        <select name="subgrade" id="subgrade" data-plugin-SelectTwo>
                                            <option value="" selected>Subkelas</option>
                                            <option value="undefined">Undefined</option>
                                            @foreach ($subgrades as $subgrade)
                                                <option value="{{ $subgrade->label }}">{{ $subgrade->label }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <input class="form-control" type="text" name="search_filter" id="search_filter" placeholder="Search">
                        </div>
                    </div>
                    <table id="student-table" class="table tbr_table table-hover" data-plugin-options='{"searchPlaceholder": "Search"}' style="min-width: 950px;">
                        <thead>
                            <tr>
                                <th width="7">No</th>
                                <th width="15%">NISP</th>
                                <th>Nama Lengkap</th>
                                <th width="15%">Ortu atau Wali</th>
                                <th width="7%">Kls</th>
                                <th width="13%">SubKelas</th>
                                <th width="10%">Tagihan</th>
                                <th width="13%">Blm. Lunas</th>
                                <th width="5%"></th>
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
    {{-- <script src="{{ asset('assets/js/student-invoice/student-invoice-datatable.js') }}"></script> --}}
    <script src="{{ asset('assets/js/student-invoice/student-invoice-serverside.js') }}"></script>
    <script src="{{ asset('assets/js/student-invoice/student-invoice-filter.js') }}"></script>
    <script src="{{ asset('assets/js/default-delete.js') }}"></script>
    <script>
        const url = "{{ route('studentInvoice.studentListServer') }}";
        let InitDatatable;
        var sekali = 0;
        $(function() {
            InitDatatable = initDatatables(url, [8]);
        })
    </script>
     <script>
        $('.tbr_finance').addClass('nav-expanded');
        $('.tbr_finance__student_bill').addClass('nav-active');
    </script>
@endsection