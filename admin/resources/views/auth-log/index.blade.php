@extends('layouts.app')
@push('style')
    <link rel="stylesheet" href="{{ asset('porto/vendor/datatables/media/css/dataTables.bootstrap4.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/datatable.css') }}">
@endpush
@section('title', 'Authentication Log')
@section('content')
    @include('auth-log.partials.page-header')
    <div class="row">
        <div class="col">
            <div class="card tbr_card">
                <div class="card-body overflow-hidden">
                    <table class="table tbr_table table-hover" data-url="{{ route('auth-log.list') }}" data-plugin-options='{"searchPlaceholder": "Search"}' style="min-width: 1650px;">
                        <thead>
                            <tr>
                                <th width="4%">No</th>
                                <th width="16%">Email</th>
                                <th width="10%">User Agent</th>
                                <th width="8%">OS</th>
                                <th width="12%">Duration</th>
                                <th width="12%">Last Seen</th>
                                <th width="15%">Last Login</th>
                                <th width="15%">Last Logout</th>
                                <th width="8%">Login Status</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
@push('script')
    <script src="{{ asset('porto/vendor/select2/js/select2.js') }}"></script>
    <script src="{{ asset('porto/vendor/datatables/media/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('porto/vendor/datatables/media/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('assets/js/default-datatable.js') }}"></script>
    <script>
        const url = $(".table").data("url");
        $(function() {
            initDatatable(url, []);
        });
    </script>
    <script>
        $('.tbr_auth_log .nav-link').addClass('nav-active');
    </script>
    <script>
        $('.tbr_other').addClass('nav-expanded');
        $('.tbr_other__authentication_log').addClass('nav-active');
    </script>
@endpush