@extends('layouts.app')
@section('title', 'Semua Tahun Ajaran')
@section('blockhead')
    <link rel="stylesheet" href="{{ asset('porto/vendor/datatables/media/css/dataTables.bootstrap4.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/datatable.css') }}">
@endsection
@section('content')
    @include('academic-year.partials.index-page-header')

    <div class="row justify-content-center">
        <div class="col">
            <div class="text-right">
                <a href="{{ route('academic-year.create') }}" anim="ripple" class="btn tbr_btn tbr_btn-primary d-inline-flex mb-3">Tambah Tahun Ajaran</a>
            </div>
            <div class="card tbr_card">
                <div class="card-body">
                    <div class="pt-1">
                        <table class="table tbr_table table-hover mb-0" data-plugin-options='{"searchPlaceholder": "Search"}'>
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Tahun Ajaran</th>
                                    <th>Periode</th>
                                    <th>Status PSB</th>
                                    <th>S. Akademik</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    @include('include.modal-delete')
@endsection
@section('blockfoot')
    <script src="{{ asset('porto/vendor/datatables/media/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('porto/vendor/datatables/media/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('porto/vendor/select2/js/select2.js') }}"></script>
    <script src="{{ asset('assets/js/default-datatable.js') }}"></script>
    <script src="{{ asset('assets/js/default-delete.js') }}"></script>
    <script>
        const deleteSuccess = "{{ session()->has('delete') }}";
        const deleteMessage = "{{ Lang::get('admin.delete-success') }}";
        const url = "{{ route('academic-year.list') }}";
        let InitDatatable = "";
        $(function() {
            InitDatatable = initDatatable(url, [5]);
        });

        // Menampilkan pnotify setelah berhasil menghapus tahun ajaran
        // Dengan proses delegasi data maupun tanpa delegasi data
        // Tambahkan delay:100000 agar proses customize lebih mudah (dalam masa development)
        // Perlu menambahkan addClass: '...' agar tampilan (success) sama dengan yang lain
        if (deleteSuccess) {
            new PNotify({
                title: "Berhasil!",
                text: deleteMessage,
                addclass: "icon-nb",
                width: "340px",
                icon: false,
                type: "success",
                addclass: 'notification-success',
            });
        }
    </script>
    <script>
        $('.tbr_master, .tbr_master__academic_year').addClass('nav-expanded');
        $('.tbr_master__academic_year_all').addClass('nav-active');
    </script>
@endsection