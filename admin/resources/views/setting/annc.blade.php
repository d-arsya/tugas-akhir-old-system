@extends('layouts.app')
@section('title', 'Pengumuman PSB')
@section('blockhead')
    <link rel="stylesheet" href="{{ asset('/porto/vendor/summernote/summernote-bs4.css') }}" />
@endsection
@section('content')
    <header class="page-header">
        <h2>Pengumuman PSB</h2>
        <div class="right-wrapper text-right">
            <ol class="breadcrumbs">
                <li>
                    <a href="{{ url('/') }}">
                        <i class="bx bx-home-alt" aria-hidden="true"></i>
                    </a>
                </li>
                <li>
                    <a href="{{ route('setting.announcement.index') }}">Lainnya</a>
                </li>
                <li>
                    <a href="{{ route('setting.announcement.index') }}">Pengaturan</a>
                </li>
                <li>
                    <span>Pengumuman PSB</span>
                </li>
            </ol>
        </div>
    </header>

    <div class="row justify-content-center">
        <div class="col-xl-10 col-lg-10 col-md-12 col-sm-12 col-12">
            <div class="card tbr_card">
                <div class="card-body p-4">
                    <h4 class="tbr_card_title">Keterangan</h4>
                    <p class="tbr_text-grey">
                        Berikan informasi dengan singkat dan jelas untuk menginformasikan bahwa pendaftar diterima atau tidak diterima.
                    </p>
                    <form action="{{ route('setting.announcement.update', 1) }}" method="post" id="main-form">
                        @csrf
                        @method('PATCH')

                        <div class="form-group row">
                            <label class="col-lg-3 control-label text-lg-right m-0" for="success_desc">
                                Teks diterima
                                <span class="help-block">required</span>
                                <span class="tbr_text-grey tbr_weight-italic tbr_d-block mt-2 mb-1">
                                    Contoh : Selamat kamu DITERIMA sebagai santri di pondok kami.
                                </span>
                            </label>
                            <div class="col-lg-9">
                                <textarea
                                    name="success_desc"
                                    id="success_desc"
                                    class="form-control tbr_disables_resizing summernote d-none"
                                    rows="2"
                                >{{ $annc->success_desc }}</textarea>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-lg-3 control-label text-lg-right m-0" for="failed_desc">
                                Teks tidak diterima
                                <span class="help-block">required</span>
                                <span class="tbr_text-grey tbr_weight-italic tbr_d-block mt-2 mb-1">
                                    Contoh : Maaf kamu TIDAK DITERIMA sebagai santri di pondok kami.
                                </span>
                            </label>
                            <div class="col-lg-9">
                                <textarea
                                    name="failed_desc"
                                    id="failed_desc"
                                    class="form-control tbr_disables_resizing summernote d-none"
                                    rows="2"
                                >{{ $annc->failed_desc }}</textarea>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-lg-3 control-label text-lg-right m-0" for="failed_indent_test_desc">
                                Tes indent tidak lolos
                                <span class="help-block">required</span>
                                <span class="tbr_text-grey tbr_weight-italic tbr_d-block mt-2 mb-1">
                                    Contoh : Kamu tidak lolos tes indent. Kamu masih punya kesempatan dengan mengikuti tes regular.
                                </span>
                            </label>
                            <div class="col-lg-9">
                                <textarea
                                    name="failed_indent_test_desc"
                                    id="failed_indent_test_desc"
                                    class="form-control tbr_disables_resizing summernote d-none"
                                    rows="2"
                                >{{ $annc->failed_indent_test_desc }}</textarea>
                            </div>
                        </div>

                        <hr class="tbr_divider">

                        <h4 class="tbr_card_title">Informasi daftar ulang</h4>
                        <p class="tbr_text-grey">
                            Berikan informasi untuk keperluan daftar ulang bagi pendaftar yang DITERIMA.
                        </p>

                        <div class="form-group row">
                            <label class="col-lg-3 control-label text-lg-right m-0" for="date_start">
                                Tanggal daftar ulang
                                <span class="help-block">required</span>
                            </label>
                            <div class="col-lg-6">
                                <div class="input-daterange input-group tbr_fix_ig" data-plugin-datepicker>
                                    <span class="input-group-prepend p-0">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
                                            <g id="Layer_2" data-name="Layer 2" opacity="0.5">
                                                <g id="calendar">
                                                    <rect id="Rectangle_543" data-name="Rectangle 543" width="24" height="24" fill="#abb4be" opacity="0"/>
                                                    <path id="Path_101" data-name="Path 101" d="M18,4H17V3a1,1,0,0,0-2,0V4H9V3A1,1,0,0,0,7,3V4H6A3,3,0,0,0,3,7V19a3,3,0,0,0,3,3H18a3,3,0,0,0,3-3V7a3,3,0,0,0-3-3ZM6,6H7V7A1,1,0,0,0,9,7V6h6V7a1,1,0,0,0,2,0V6h1a1,1,0,0,1,1,1v4H5V7A1,1,0,0,1,6,6ZM18,20H6a1,1,0,0,1-1-1V13H19v6A1,1,0,0,1,18,20Z" fill="#abb4be"/>
                                                    <circle id="Ellipse_41" data-name="Ellipse 41" cx="1" cy="1" r="1" transform="translate(7 15)" fill="#abb4be"/>
                                                    <path id="Path_102" data-name="Path 102" d="M16,15H12a1,1,0,0,0,0,2h4a1,1,0,0,0,0-2Z" fill="#abb4be"/>
                                                </g>
                                            </g>
                                        </svg>
                                    </span>
                                    <input
                                        type="text"
                                        name="date_start"
                                        id="date_start"
                                        class="form-control"
                                        autocomplete="off"
                                        value="{{ $annc->date_start }}"
                                    >
                                    <span class="tbr_ig_center">
                                        Sampai
                                    </span>
                                    <input
                                        type="text"
                                        name="date_end"
                                        id="date_end"
                                        class="form-control tbr_last_input"
                                        autocomplete="off"
                                        value="{{ $annc->date_end }}"
                                    >
                                </div>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-lg-3 control-label text-lg-right m-0" for="information">
                                Berkas untuk daftar ulang
                                <span class="help-block">required</span>
                            </label>
                            <div class="col-lg-9">
                                <textarea
                                    name="information"
                                    id="information"
                                    class="form-control tbr_disables_resizing summernote d-none"
                                    rows="2"
                                >{{ $annc->information }}</textarea>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-lg-3 control-label text-lg-right m-0" for="additional_information">
                                Pengumuman lainnya
                                <span class="help-block">optional</span>
                            </label>
                            <div class="col-lg-9">
                                <textarea
                                    name="additional_information"
                                    id="additional_information"
                                    class="form-control tbr_disables_resizing summernote d-none"
                                    rows="2"
                                >{{ $annc->additional_information }}</textarea>
                            </div>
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
    </div>
@endsection
@push('script')
    <script src="{{ asset('porto/vendor/summernote/summernote.min.js') }}"></script>
    <script src="{{ asset('porto/vendor/summernote/lang/summernote-id-ID.min.js') }}"></script>
    <script src="{{ asset('porto/vendor/bootstrap-datepicker/js/bootstrap-datepicker.min.js') }}"></script>
    <script src="{{ asset('porto/vendor/bootstrap-datepicker/locales/bootstrap-datepicker.id.min.js') }}"></script>
    <script src="{{ asset('assets/js/input-daterangepicker.js') }}"></script>
    <script src="{{ asset('assets/js/default-summernote.js') }}"></script>
    <script src="{{ asset('assets/js/setting/annc-ajax.js') }}"></script>
    <script>
        $('.tbr_other, .tbr_other__setting').addClass('nav-expanded');
        $('.tbr_other__setting_announcement').addClass('nav-active');
    </script>
@endpush