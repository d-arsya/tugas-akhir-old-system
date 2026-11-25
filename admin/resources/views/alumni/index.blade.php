@extends('layouts.app')
@section('title', 'Data Alumni - Pilih Tahun Kelulusan')
@section('blockhead')
    <link rel="stylesheet" href="{{ asset('porto/vendor/datatables/media/css/dataTables.bootstrap4.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/datatable.css') }}">
@endsection
@section('content')
    @include('alumni.partials.index-page-header')

    <div class="row">
        <div class="col">
            <ul class="nav nav-tabs tbr_tabs" id="myTab" role="tablist">
                <li class="nav-item" role="presentation">
                    <a class="nav-link active" id="alumni-tab" data-toggle="tab" href="#alumni" role="tab" aria-controls="alumni" aria-selected="true">
                        <div class="d-flex align-items-center">
                            <span class="mx-2 tbr_weight-bold">Alumni</span>
                        </div>
                    </a>
                </li>
                <li class="nav-item" role="presentation">
                    <a class="nav-link" id="archive-tab" data-toggle="tab" href="#archive" role="tab" aria-controls="archive" aria-selected="false">
                        <div class="d-flex align-items-center">
                            <span class="mx-2 tbr_weight-bold">Archive</span>
                        </div>
                    </a>
                </li>
            </ul>
            <div class="tab-content tbr_tab_content" id="myTabContent">
                <div class="tab-pane fade show active" id="alumni" role="tabpanel" aria-labelledby="alumni-tab">
                    <table class="table tbr_table table-hover tbr_year" data-plugin-options='{"searchPlaceholder": "Search"}' style="min-width: 750px;">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Tahun Kelulusan</th>
                                <th>Jumlah Lulusan</th>
                                <th>Laki - Laki</th>
                                <th>Perempuan</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
                <div class="tab-pane fade" id="archive" role="tabpanel" aria-labelledby="archive-tab">
                    <table class="table tbr_table table-hover tbr_archive" data-plugin-options='{"searchPlaceholder": "Search"}' style="min-width: 1100px;">
                        <thead>
                            <tr>
                                <th width="6%">No</th>
                                <th width="8%">Foto</th>
                                <th width="20%">{{ Str::limit(getInputLabel($setting_forms, 1), 20, '...') }}</th>
                                <th width="10%">Telepon</th>
                                <th width="12%">Provinsi</th>
                                <th width="12%">Kabupaten</th>
                                <th width="23%">Minat Bakat</th>
                                <th width="9%">Actions</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </div>

    @include('include.modal-delete')

    <div
        class="d-none"
        id="invisible-column"
        data-name="{{ getInputStatus($setting_forms, 1) }}"
    >
@endsection
@section('blockfoot')
    <script src="{{ asset('porto/vendor/datatables/media/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('porto/vendor/datatables/media/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('assets/js/default-datatable2.js') }}"></script>
    <script src="{{ asset('assets/js/default-delete.js') }}"></script>
    <script>
        const urlYear = "{{ route('alumni.list') }}";
        const urlArchive = "{{ route('list.archive') }}";
        selectorYear = ".tbr_year"
        selectorArchive = ".tbr_archive"
        let alumniDatatable;
        let archiveDatatable;
        $(function() {
            alumniDatatable = initCustomDatatables(urlYear, [5], selectorYear);
        });

        $('a[data-toggle="tab"]#archive-tab').on('shown.bs.tab', function (e) {
            if (!archiveDatatable) {
                archiveDatatable = initCustomDatatables(urlArchive, [1, 7], selectorArchive);
            }
        });
    </script>
    <script>
        $('.tbr_academic, .tbr_academic__alumni').addClass('nav-expanded');
        $('.tbr_academic__alumni_all').addClass('nav-active');
    </script>
@endsection