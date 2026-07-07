@extends('layouts.app')
@section('title', 'Jurusan')
@section('blockhead')
    <link rel="stylesheet" href="{{ asset('porto/vendor/datatables/media/css/dataTables.bootstrap4.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/datatable.css') }}">
@endsection
@section('content')
    <header class="page-header">
        <h2>Jurusan</h2>
        <div class="right-wrapper text-right">
            <ol class="breadcrumbs">
                <li>
                    <a href="{{ url('/') }}">
                        <i class="bx bx-home-alt" aria-hidden="true"></i>
                    </a>
                </li>
                <li>
                    <a href="{{ route('major.index') }}">Data Master</a>
                </li>
                <li>
                    <a href="{{ route('major.index') }}">Akademik</a>
                </li>
                <li>
                    <span>Jurusan</span>
                </li>
            </ol>
        </div>
    </header>

    <div class="row justify-content-center">
        <div class="col-xl-4 col-lg-4 col-md-12 col-sm-12 col-12">
            <div class="card tbr_card mb-3 mb-lg-0">
                <div class="card-body p-4">
                    <h4 class="tbr_card_title">Tambah jurusan baru</h4>
                    <p class="tbr_text-grey">
                        Silakan tambahkan jurusan baru pada form di bawah ini.
                    </p>

                    <form action="{{ route('major.store') }}" method="POST" id="main-form">
                        @csrf
                        @method('POST')

                        <div class="form-group">
                            <label class="control-label text-lg-right d-flex m-0" for="name">
                                Nama
                                <span class="help-block ml-2">required</span>
                            </label>
                            <input
                                type="text"
                                name="name"
                                id="name"
                                class="form-control"
                                autocomplete="off"
                                spellcheck="false"
                            >
                        </div>

                        <div class="form-group">
                            <label class="control-label text-lg-right d-flex m-0" for="level">
                                Jenjang
                                <span class="help-block ml-2">required</span>
                            </label>
                            <select
                                name="level"
                                id="level"
                                class="form-control"
                                data-plugin-selectTwo
                            >
                                <option value="" title="Select" selected>Pilih Jenjang</option>
                                @foreach ($levels as $level)
                                    <option value="{{ $level->id }}">
                                        {{ $level->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label class="control-label text-lg-right d-flex m-0" for="desc">
                                Keterangan
                                <span class="help-block ml-2">optional</span>
                            </label>
                            <textarea
                                name="desc"
                                id="desc"
                                class="form-control tbr_disables_resizing"
                                rows="3"
                                spellcheck="false"
                            ></textarea>
                        </div>

                        <div class="text-right pt-3">
                            <a href="" anim="ripple" class="btn tbr_btn tbr_btn-light d-inline-flex mr-2">
                                Kembali
                            </a>
                            <button type="submit" anim="ripple" class="btn tbr_btn tbr_btn-primary d-inline-flex">
                                <span class="tbr_btn_text">Simpan</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-xl-8 col-lg-8 col-md-12 col-sm-12 col-12">
            <div class="card tbr_card">
                <div class="card-body p-4">
                    <table class="table tbr_table" data-plugin-options='{"searchPlaceholder": "Search"}' style="min-width: 750px;">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama</th>
                                <th>Jenjang</th>
                                <th>Keterangan</th>
                                <th>Dibuat Pada</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </div>
    @include('major.edit')
    @include('include.modal-delete')
@endsection
@section('blockfoot')
    <script src="{{ asset('porto/vendor/datatables/media/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('porto/vendor/datatables/media/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('assets/js/default-datatable.js') }}"></script>
    <script src="{{ asset('assets/js/edit-data-default.js') }}"></script>
    <script src="{{ asset('assets/js/default-ajax.js') }}"></script>
    <script src="{{ asset('assets/js/default-ajax2.js') }}"></script>
    <script src="{{ asset('assets/js/default-delete.js') }}"></script>
    <script>
        let url = "{{ route('major.list') }}";
        let InitDatatable;
        $(function() {
            InitDatatable = initDatatable(url, [5]);
        })
    </script>
    <script>
        $('.tbr_master, .tbr_master__academic').addClass('nav-expanded');
        $('.tbr_master__major').addClass('nav-active');
    </script>
@endsection