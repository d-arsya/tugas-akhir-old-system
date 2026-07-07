@extends('layouts.app')
@section('blockhead')
    <link rel="stylesheet" href="{{ asset('porto/vendor/datatables/media/css/dataTables.bootstrap4.css') }}" />
@endsection
@section('title', 'Semua pengelola')
@section('content')
    <header class="page-header">
        <h2>Semua Pengelola</h2>
        <div class="right-wrapper text-right">
            <ol class="breadcrumbs">
                <li>
                    <a href="{{ url('/') }}">
                        <i class="bx bx-home-alt" aria-hidden="true"></i>
                    </a>
                </li>
                <li>
                    <a href="{{ route('user.index') }}">
                        Pengelola
                    </a>
                </li>
                <li>
                    <span>{{ __('Semua') }}</span>
                </li>
            </ol>
        </div>
    </header>

    <div class="row">
        <div class="col">
            <div class="card tbr_card">
                <div class="card-body">
                    <table class="table tbr_table table-hover" data-plugin-options='{"searchPlaceholder": "Search"}'>
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Email</th>
                                <th>User Agent</th>
                                <th>OS</th>
                                <th>Duration</th>
                                <th>Last Seen</th>
                                <th>Last Login</th>
                                <th>Last Logout</th>
                                <th>Login Status</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col">
            <div class="card card-modern">
                <div class="card-body">
                    <div class="datatables-header-footer-wrapper">
                        <div class="datatable-header">
                            <div class="row align-items-center mb-3">
                                <div class="col-12 col-lg-auto mb-3 mb-lg-0">
                                    <a href="{{ route('user.create') }}" class="btn btn-primary btn-md font-weight-semibold btn-py-2 px-4">+ Tambah</a>
                                    <a href="#modalDelete" class="btn btn-danger btn-md font-weight-semibold btn-py-2 px-4 modal-basic invisible">Delete</a>
                                </div>
                                <div class="col-8 col-lg-auto ml-auto mb-3 mb-lg-0">
                                    <div class="d-flex align-items-lg-center flex-column flex-lg-row invisible">
                                        <label class="ws-nowrap mr-3 mb-0">Filter By:</label>
                                        <select class="form-control select-style-1 filter-by" name="filter-by">
                                            <option value="all" selected>All</option>
                                            <option value="1">ID</option>
                                            <option value="2">Company Name</option>
                                            <option value="3">Slug</option>
                                            <option value="4">Parent Category</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-4 col-lg-auto pl-lg-1 mb-3 mb-lg-0">
                                    <div class="d-flex align-items-lg-center flex-column flex-lg-row invisible">
                                        <label class="ws-nowrap mr-3 mb-0">Show:</label>
                                        <select class="form-control select-style-1 results-per-page" name="results-per-page">
                                            <option value="12" selected>12</option>
                                            <option value="24">24</option>
                                            <option value="36">36</option>
                                            <option value="100">100</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-12 col-lg-auto pl-lg-1">
                                    <div class="search search-style-1 search-style-1-lg mx-lg-auto invisible">
                                        <div class="input-group">
                                            <input type="text" class="search-term form-control" name="search-term" id="search-term" placeholder="Search Category">
                                            <span class="input-group-append">
                                                <button class="btn btn-default" type="submit"><i class="bx bx-search"></i></button>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <table class="table table-ecommerce-simple table-striped mb-0" id="datatable-ecommerce-list" style="min-width: 550px;">
                            <thead>
                                <tr>
                                    <th width="7%">No</th>
                                    <th width="">Nama</th>
                                    <th width="">Email</th>
                                    <th width="15%">Tanggal Dibuat</th>
                                    <th width="15%">Status</th>
                                    <th width="15%">Actions</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                        <div class="datatable-footer">
                            <div class="row align-items-center justify-content-between mt-4">
                                <div class="col-lg-auto text-center order-3 order-lg-2">
                                    <div class="results-info-wrapper"></div>
                                </div>
                                <div class="col-lg-auto order-2 order-lg-3 mb-3 mb-lg-0">
                                    <div class="pagination-wrapper"></div>
                                </div>
                            </div>
                        </div>
                    </table>
                </div>
            </div>
        </div>
    </div>
    @include('include.modal-delete')
@endsection
@section('blockfoot')
    <script src="{{ asset('porto/vendor/datatables/media/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('porto/vendor/datatables/media/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('assets/js/user-datatable.js') }}"></script>
    <script src="{{ asset('assets/js/default-delete.js') }}"></script>
    <script src="{{ asset('assets/js/modals.js') }}"></script>
    <script>
        const url = "{{ route('user.list') }}";
        let InitDatatable;
        $(function() {
            InitDatatable = initDatatable(url, [5]);
        })
    </script>
    <script>
        $('.tbr_user').addClass('nav-expanded nav-active');
        $('.tbr_user_all').addClass('nav-active');
    </script>
@endsection