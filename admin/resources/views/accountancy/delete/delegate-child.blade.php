@extends('layouts.app')
@section('title', 'Hapus Akun')
@section('blockhead')
    <link rel="stylesheet" href="{{ asset('porto/vendor/datatables/media/css/dataTables.bootstrap4.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/datatable.css') }}">
@endsection
@section('content')
    @include('accountancy.delete.partials.page-header')

    <div class="row justify-content-center">
        <div class="col-xl-9 col-lg-11 col-md-12 col-sm-12 col-12">
            <div class="card tbr_card tbr_delete">
				<a href="{{ route('accountancy.index') }}" anim="ripple" class="btn tbr_btn tbr_btn-back d-inline-flex">
                    <svg xmlns="http://www.w3.org/2000/svg" id="Group_2494" data-name="Group 2494" width="24" height="24" viewBox="0 0 24 24">
                        <path id="Path_294" data-name="Path 294" d="M0,0H24V24H0Z" fill="none" fill-rule="evenodd"/>
                        <rect id="Rectangle_1086" data-name="Rectangle 1086" width="2" height="14" rx="1" transform="translate(5 13) rotate(-90)" fill="#6866e9" opacity="0.3"/>
                        <path id="Path_295" data-name="Path 295" d="M3.707,15.707a1,1,0,0,1-1.414-1.414l6-6a1,1,0,0,1,1.383-.03l6,5.5a1,1,0,1,1-1.351,1.474L9.03,10.384Z" transform="translate(-3 21) rotate(-90)" fill="#6866e9"/>
                    </svg>
                </a>

                <div class="card-body p-4">
                    <form
                        action="{{ route('accountancy.delegateChild', request()->route('accountancy')) }}"
                        method="post"
                        id="main-form"
                    >
                        @csrf
                        @method('PATCH')
                        <div class="text-center mb-3">
                            <svg xmlns="http://www.w3.org/2000/svg" id="Group_76" data-name="Group 76" width="69" height="69" viewBox="0 0 69 69">
                                <rect id="Rectangle_64" data-name="Rectangle 64" width="69" height="69" fill="none"></rect>
                                <circle id="Ellipse_5" data-name="Ellipse 5" cx="28.5" cy="28.5" r="28.5" transform="translate(6 6)" fill="#f8374b" opacity="0.2"></circle>
                                <path id="Path_6" data-name="Path 6" d="M20.745,34.9a2.875,2.875,0,1,1-2.875,2.875A2.875,2.875,0,0,1,20.745,34.9Zm-4.051-3.254v-4.77h3.623a7.792,7.792,0,0,0,7.909-8.09,7.792,7.792,0,0,0-7.909-8.09c-4.649,0-7.849,3.5-7.849,8.09H7.336A12.746,12.746,0,0,1,20.317,5.922a12.861,12.861,0,1,1,0,25.72Z" transform="translate(13.755 11.104)" fill="#f8374b" fill-rule="evenodd"></path>
                            </svg>
                        </div>
                        <div class="text-center">
                            <h4 class="tbr_card_title tbr_weight-bold">
                                Pindahkan data anak akun ke induk akun lain :
                            </h4>
                            <div class="row justify-content-center mt-4 mb-3">
                                <div class="col-xl-7 col-lg-7 col-md-12 col-sm-12 col-12">
                                    <div class="form-group">
                                        <select
                                            name="parent_id"
                                            id="parent_id"
                                            class="form-control form-control"
                                            data-plugin-selectTwo
                                        >
                                            <option value="" title="Select" selected disabled>Select</option>
                                            @foreach ($accountancies as $select_parent)
                                                <option value="{{ $select_parent->id }}">{{ $select_parent->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="d-block d-sm-none">
                                        <p class="mt-2 mb-0 tbr_text-grey">
                                            Tidak tersedia? Buat jenjang terlebih dahulu.
                                            Atau hapus data kelas ke menu terkait.
                                        </p>
                                    </div>
                                    <div class="d-none d-sm-block">
                                        <p class="mt-2 mb-0 tbr_text-grey">Tidak tersedia? Buat jenjang terlebih dahulu.</p>
                                        <p class="mb-0 tbr_text-grey">Atau hapus data kelas ke menu terkait.</p>
                                    </div>
                                </div>
                            </div>
                            <p class="mb-4">
                                Jenjang
                                <span class="tbr_text-danger tbr_weight-bold">{{ $accountancy->name }}</span>
                                akan dihapus secara permanen. Anda tidak akan bisa mengembalikannya lagi.
                            </p>
                            <div class="tbr_confirm_actions text-center mb-2">
                                <a href="{{ route('accountancy.index') }}" anim="ripple" class="btn tbr_btn tbr_btn-light d-inline-flex mr-2">
                                    Batal
                                </a>
                                <button type="submit" anim="ripple" class="btn tbr_btn tbr_btn-danger d-inline-flex">
                                    <span class="tbr_btn_text">Ya, hapus</span>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('blockfoot')
    <script src="{{ asset('assets/js/academic-year/delegate-ajax.js') }}"></script>
    <script>
        $('.tbr_master, .tbr_master__academic').addClass('nav-expanded');
        $('.tbr_master__level').addClass('nav-active');
    </script>
@endsection
