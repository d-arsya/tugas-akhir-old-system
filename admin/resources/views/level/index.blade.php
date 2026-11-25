@extends('layouts.app')
@section('title', 'Jenjang')
@section('blockhead')
    <link rel="stylesheet" href="{{ asset('porto/vendor/datatables/media/css/dataTables.bootstrap4.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/datatable.css') }}">
@endsection
@section('content')
    @include('level.partials.page-header')

    <div class="row justify-content-center">
        <div class="col-xl-4 col-lg-4 col-md-12 col-sm-12 col-12">
            <div class="card tbr_card mb-3 mb-lg-0">
                <div class="card-body p-4">
                    <h4 class="tbr_card_title">Tambah jenjang</h4>
                    <p class="tbr_text-grey">
                        Silakan tambahkan jenjang baru pada form di bawah ini.
                    </p>
                    <form action="{{ route('level.store') }}" method="POST" class="tbr-level-form">
                        @csrf
                        @method('POST')

                        <div class="form-group mb-3">
                            <input
                                type="text"
                                name="name"
                                id="name"
                                class="form-control"
                                placeholder="Nama Jenjang"
                                autocomplete="off"
                                spellcheck="false"
                            >
                        </div>

                        <div class="form-group">
                            <label class="control-label d-block tbr_weight-semi-bold mb-3">
                                <div class="d-flex align-items-center flex-wrap">
                                    <span class="mr-2">PSB (Pendaftaran Santri Baru)</span>
                                    <svg
                                        data-toggle="tooltip"
                                        data-placement="top"
                                        title="Silakan pilih ingin ditampilkan pada halaman PSB atau tidak."
                                        data-html="true"
                                        xmlns="http://www.w3.org/2000/svg" id="Group_6183" data-name="Group 6183" width="24" height="24" viewBox="0 0 24 24">
                                        <rect id="Rectangle_2749" data-name="Rectangle 2749" width="24" height="24" fill="none"/>
                                        <circle id="Ellipse_343" data-name="Ellipse 343" cx="10" cy="10" r="10" transform="translate(2 2)" fill="#ffa800" opacity="0.3"/>
                                        <path id="Path_897" data-name="Path 897" d="M12,16a1,1,0,1,1-1,1A1,1,0,0,1,12,16Zm-1.409-1.132V13.209h1.26A2.71,2.71,0,0,0,14.6,10.4a2.71,2.71,0,0,0-2.751-2.814A2.681,2.681,0,0,0,9.121,10.4H7.336a4.433,4.433,0,0,1,4.515-4.473,4.473,4.473,0,1,1,0,8.946Z" fill="#ffa800" fill-rule="evenodd"/>
                                    </svg>
                                </div>
                            </label>
                            <div class="custom-control custom-radio mb-2">
                                <input
                                    type="radio"
                                    name="status"
                                    id="show"
                                    class="custom-control-input"
                                    value="show"
                                >
                                <label class="custom-control-label" for="show">Ditampilkan</label>
                            </div>
                            <div class="custom-control custom-radio">
                                <input
                                    type="radio"
                                    name="status"
                                    id="hide"
                                    class="custom-control-input"
                                    value="hide"
                                >
                                <label class="custom-control-label" for="hide">Tidak ditampilkan</label>
                            </div>
                        </div>

                        <div class="text-right pt-3">
                            <a href="" anim="ripple" class="btn tbr_btn tbr_btn-light d-inline-flex mr-2">
                                Kembali
                            </a>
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
                <div class="card-body p-4">
                    <table class="table tbr_table level mb-0" data-plugin-options='{"searchPlaceholder": "Search"}' style="min-width: 750px;">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama</th>
                                <th>Halaman PSB</th>
                                <th>Dibuat Pada</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </div>

    @include('level.edit-level')
    @include('include.modal-delete')
@endsection
@section('blockfoot')
    <script src="{{ asset('porto/vendor/datatables/media/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('porto/vendor/datatables/media/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('assets/js/default-datatable2.js') }}"></script>
    <script src="{{ asset('assets/js/default-ajax2.js') }}"></script>
    <script src="{{ asset('assets/js/level/delete.js') }}"></script>
    <script src="{{ asset('assets/js/edit-data-default.js') }}"></script>
    <script>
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

        let urlLevel = "{{ route('level.list') }}";
        let orderFalseLevel = [4];
        let selectorLevel = ".level"
        var levelDatatable = "";

        $(function() {
            levelDatatable = initCustomDatatables(urlLevel, orderFalseLevel, selectorLevel);
        })
    </script>
    <script>
        $('.tbr_master, .tbr_master__academic').addClass('nav-expanded');
        $('.tbr_master__level').addClass('nav-active');
    </script>
@endsection