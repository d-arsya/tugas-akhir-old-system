@extends('layouts.app')
@section('title', 'Biaya Santri - Pilih Tahun Ajaran')
@section('blockhead')
    <link rel="stylesheet" href="{{ asset('porto/vendor/datatables/media/css/dataTables.bootstrap4.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/datatable.css') }}">
@endsection
@section('content')
    @include('student-cost-term.partials.index-page-header')

    <div class="row">
        <div class="col">
            <div class="card tbr_card">
                <div class="card-body p-4">
                    <table class="table tbr_table table-hover" data-plugin-options='{"searchPlaceholder": "Search"}' style="min-width: 950px;">
                        <thead>
                            <tr>
                                <th width="10%">No</th>
                                <th width="30%">Tahun Ajaran</th>
                                <th width="25%">Periode</th>
                                <th width="30%">Status tahun ajaran</th>
                                <th witdh="5%"></th>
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
    <script src="{{ asset('assets/js/default-datatable.js') }}"></script>
    <script src="{{ asset('assets/js/default-delete.js') }}"></script>
    <script>
        const url = "{{ route('studentCost.academicYearList') }}";
        let InitDatatable;
        $(function() {
            InitDatatable = initDatatable(url, [4]);
        })
    </script>
    <script>
        $('.tbr_master, .tbr_master__finance').addClass('nav-expanded');
        $('.tbr_master__student_cost').addClass('nav-active');
    </script>
@endsection