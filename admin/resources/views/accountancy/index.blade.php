@extends('layouts.app')
@section('title', 'Akun')
@section('blockhead')
    <link rel="stylesheet" href="{{ asset('porto/vendor/datatables/media/css/dataTables.bootstrap4.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/datatable.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/accountancy/custom.css') }}">
@endsection
@section('content')
    @include('accountancy.partials.index-page-header')

    <div class="row justify-content-center">
        <div class="col-xl-4 col-lg-4 col-md-12 col-sm-12 col-12">
            <div class="card tbr_card mb-3 mb-lg-0">
                <div class="card-body p-4">
                    <h4 class="tbr_card_title">Tambah akun</h4>
                    <p class="tbr_text-grey">
                        Silakan tambahkan akun baru pada form di bawah ini.
                    </p>
                    <form action="{{ route('accountancy.store') }}" method="POST" class="tbr-level-form">
                        @csrf
                        @method('POST')

                        <div class="form-group mb-3">
                            <label
                                class="control-label text-lg-right d-flex"
                                for="name"
                            >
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
                            <label class="control-label d-block mb-3">
                                <div class="d-flex align-items-center flex-wrap">
                                    <span class="mr-2">Terapkan sebagai</span>
                                    <svg
                                        onclick="modalHelp()"
                                        xmlns="http://www.w3.org/2000/svg" id="Group_6183" data-name="Group 6183" width="24" height="24" viewBox="0 0 24 24">
                                        <rect id="Rectangle_2749" data-name="Rectangle 2749" width="24" height="24" fill="none"/>
                                        <circle id="Ellipse_343" data-name="Ellipse 343" cx="10" cy="10" r="10" transform="translate(2 2)" fill="#ffa800" opacity="0.3"/>
                                        <path id="Path_897" data-name="Path 897" d="M12,16a1,1,0,1,1-1,1A1,1,0,0,1,12,16Zm-1.409-1.132V13.209h1.26A2.71,2.71,0,0,0,14.6,10.4a2.71,2.71,0,0,0-2.751-2.814A2.681,2.681,0,0,0,9.121,10.4H7.336a4.433,4.433,0,0,1,4.515-4.473,4.473,4.473,0,1,1,0,8.946Z" fill="#ffa800" fill-rule="evenodd"/>
                                    </svg>
                                </div>
                            </label>
                            <div class="form-check form-check-inline">
                                <div class="custom-control custom-radio mr-4">
                                    <input
                                        type="radio"
                                        name="is_parent"
                                        id="parent"
                                        class="custom-control-input"
                                        value="1"
                                        onclick="javascript:showChildData()"
                                        checked
                                    >
                                    <label class="custom-control-label" for="parent">Induk akun</label>
                                </div>
                                <div class="custom-control custom-radio">
                                    <input
                                        type="radio"
                                        name="is_parent"
                                        id="child"
                                        class="custom-control-input"
                                        value="0"
                                        onclick="javascript:showChildData()"
                                    >
                                    <label class="custom-control-label" for="child">Anak akun</label>
                                </div>
                            </div>
                        </div>

                        <div class="justify-content-center mb-4" id="childData" hidden>
                            <div class="card tbr_card">
                                <div class="card-body p-3">
                                    <div class="form-group">
                                        <label
                                            class="control-label text-lg-right d-flex"
                                            for="parent_id"
                                        >
                                            Pilih induk akun
                                            <span class="help-block ml-2">required</span>
                                        </label>
                                        <select
                                            name="parent_id"
                                            id="parent_id"
                                            class="form-control"
                                            data-plugin-selectTwo
                                        >
                                            <option
                                                value=""
                                                title="Select"
                                                selected
                                            >Select</option>
                                                @foreach ($accounts as $account)
                                                <option value="{{ $account->id }}">{{ $account->name }}</option>
                                                @endforeach
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label class="control-label d-block mb-3">
                                            <div class="d-flex align-items-center flex-wrap">
                                                <span>Pengelompokan</span>
                                            </div>
                                        </label>
                                        <div class="form-check form-check-inline">
                                            <div class="custom-control custom-radio mr-2">
                                                <input
                                                    type="radio"
                                                    name="group"
                                                    id="income"
                                                    class="custom-control-input"
                                                    value="income"
                                                    checked
                                                >
                                                <label class="custom-control-label" for="income">Pemasukan</label>
                                            </div>
                                            <div class="custom-control custom-radio">
                                                <input
                                                    type="radio"
                                                    name="group"
                                                    id="expense"
                                                    class="custom-control-input"
                                                    value="expense"
                                                >
                                                <label class="custom-control-label" for="expense">Pengeluaran</label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card tbr_card mb-2">
                                        <div class="card-body p-3">
                                            <div class="custom-control custom-checkbox">
                                                <input type="hidden" name="is_student_cost" value="0"/>
                                                <input type="checkbox" class="custom-control-input" name="is_student_cost" id="is_student_cost" value="1">
                                                <label class="custom-control-label" for="is_student_cost">Tetapkan sebagai biaya santri</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label
                                class="control-label text-lg-right d-flex"
                                for="note"
                            >
                                Keterangan
                                <span class="help-block ml-2">optional</span>
                            </label>
                            <textarea
                                name="note"
                                id="note"
                                class="form-control"
                                autocomplete="off"
                                spellcheck="false"
                            ></textarea>
                        </div>

                        <div class="text-right pt-3">
                            <button type="submit"
                                    anim="ripple"
                                    onclick="specificForm(event, '.tbr-level-form', '.tbr_btn_level')"
                                    class="btn tbr_btn tbr_btn-primary d-inline-flex tbr_btn_level">
                                <span class="tbr_btn_text">Simpan</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-xl-8 col-lg-8 col-md-12 col-sm-12 col-12">
            <div class="card tbr_card">
                <div class="card-body overflow-hidden p-4">
                    <table class="table tbr_table table-hover" data-plugin-options='{"searchPlaceholder": "Search"}' style="min-width: 625px;">
                        <thead>
                            <tr>
                                <th width="5%">No</th>
                                <th>Nama</th>
                                <th width="20%">Pengelompokan</th>
                                <th width="15%">Actions</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </div>

    @include('accountancy.edit')
    @include('accountancy.partials.modal-help')
    @include('include.modal-delete')
@endsection
@section('blockfoot')
    <script src="{{ asset('porto/vendor/datatables/media/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('porto/vendor/datatables/media/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('assets/js/account/datatable.js') }}"></script>
    <script src="{{ asset('assets/js/default-ajax2.js') }}"></script>
    <script src="{{ asset('assets/js/default-delete.js') }}"></script>
    <script src="{{ asset('assets/js/account/edit-data.js') }}"></script>
    <script src="{{ asset('assets/js/account/general.js') }}"></script>
    <script>
        let url = "{{ route('accountancy.list') }}";
        let InitDatatable;
        $(function() {
            InitDatatable = initDatatable(url, [0,1,2,3]);
        })

        const deleteSuccess = "{{ session()->has('delete') }}";
        const deleteMessage = "{{ Lang::get('admin.delete-success') }}";

        // Menampilkan pnotify setelah berhasil menghapus tahun ajaran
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
        $('.tbr_master, .tbr_master__finance').addClass('nav-expanded');
        $('.tbr_master__finance_category').addClass('nav-active');
    </script>
@endsection