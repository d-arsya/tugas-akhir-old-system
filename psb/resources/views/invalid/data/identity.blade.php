@extends('layouts.app')
@section('title', 'Invalid Data')
@section('blockhead')
    <link rel="stylesheet" href="{{ asset('vendor/summernote/summernote-bs4.css') }}" />
@endsection
@section('workspace', 'tbr_workspace_bg')
@section('page-title')
    <div class="tbr_page_title">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center">
                <h2 class="tbr_title">Beranda</h2>
                <ul class="tbr_breadcrumbs">
                    <li>
                        <a href="{{ route('dashboard') }}">
                            <div class="d-flex align-items-center">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="17.328" viewBox="0 0 18 17.328">
                                    <path id="Path_113" data-name="Path 113" d="M3.957,8.415l7.521-4.6a1,1,0,0,1,1.043,0l7.521,4.6A2,2,0,0,1,21,10.122V19a2,2,0,0,1-2,2H5a2,2,0,0,1-2-2V10.122A2,2,0,0,1,3.957,8.415ZM10,13a1,1,0,0,0-1,1v3a1,1,0,0,0,1,1h4a1,1,0,0,0,1-1V14a1,1,0,0,0-1-1Z" transform="translate(-3 -3.672)" fill="#e4007e" fill-rule="evenodd"/>
                                </svg>
                                <span class="ml-2">Beranda</span>
                            </div>
                        </a>
                    </li>
                    <li>Invalid Data</li>
                </ul>
            </div>
        </div>
    </div>
@endsection
@section('content')
    <div class="container">
        <div class="tbr_workspace">
            @include('invalid.data.partials.wizard')

            <form
                action="{{ route('invalid.data.validateIdentityData') }}"
                method="POST"
                class="main-form"
                data-session-url="{{ route('invalid.data.saveIdentityDataToSession') }}"
                data-redirect="{{ route('invalid.data.family') }}"
                autocomplete="off"
            >
                @csrf
                <div class="row no-gutters justify-content-center">
                    <div class="col-xl-9 col-lg-9 col-md-10 col-sm-12 col-12">
                        <div class="accordion tbr_adv_accordion" id="accordionDisease">
                            @if (!in_array('A', $alphabet))
                                <div class="alert tbr_alert-danger mb-0 text-center" role="alert">
                                    Kami belum membutuhkan data dibagian atau bidang ini. Silakan abaikan dan klik tombol selanjutnya.
                                </div>
                            @endif
                            {{-- Indentity A --}}
                            @if (isset($healtyDataError) && $healtyDataError)
                                <div class="alert tbr_alert-danger" role="alert">
                                    Ada beberapa form yang belum kamu isi. Silakan cek kembali dan pastikan data yang diinputkan sudah benar.
                                </div>
                            @endif
                            @if (!getSubGroupAllInvisible($settings, 'data kesehatan kamu', [22]))
                                <div class="card">
                                    <div class="card-header" id="heading-A">
                                        <button class="btn btn-link btn-block text-left" type="button" data-toggle="collapse" data-target="#collapse-A" aria-expanded="true" aria-controls="collapse-A">
                                            <div class="tbr_label">
                                                <span>{{ $alphabet[0] }}</span>
                                            </div>
                                            <div class="tbr_title">Data Kesehatan Kamu</div>
                                            <div class="tbr_accordion_icon"></div>
                                        </button>
                                    </div>
                                    <div id="collapse-A" class="collapse show" aria-labelledby="heading-A" data-parent="#accordionDisease">
                                        <div class="card-body">
                                            @include('invalid.data.partials.identity-A')
                                            {{-- <div class="alert tbr_alert-danger mb-0" role="alert">
                                                Kami belum membutuhkan data dibagian atau bidang ini. Silakan abaikan dan klik tombol selanjutnya.
                                            </div> --}}
                                        </div>
                                    </div>
                                </div>
                            @endif

                            {{-- Indentity B --}}
                            @error('learning_achievment')
                                <div class="alert tbr_alert-danger" role="alert">
                                    Ada beberapa form yang belum kamu isi. Silakan cek kembali dan pastikan data yang diinputkan sudah benar.
                                </div>
                            @enderror
                            @if (getInputVisibility($settings, 30))
                                <div class="card">
                                    <div class="card-header" id="heading-B">
                                        <button class="btn btn-link btn-block text-left" type="button" data-toggle="collapse" data-target="#collapse-B" aria-expanded="{{ $alphabet[1] == 'A' ? 'true' : 'false' }}" aria-controls="collapse-B">
                                            <div class="tbr_label">
                                                <span>{{ $alphabet[1] }}</span>
                                            </div>
                                            <div class="tbr_title">Prestasi Belajar yang Pernah Kamu Raih</div>
                                            <div class="tbr_accordion_icon"></div>
                                        </button>
                                    </div>
                                    <div id="collapse-B" class="{{ $alphabet[1] == 'A' ? 'collapse show' : 'collapse' }}" aria-labelledby="heading-B" data-parent="#accordionDisease">
                                        <div class="card-body">
                                            @include('invalid.data.partials.identity-B')
                                            {{-- <div class="alert tbr_alert-danger mb-0" role="alert">
                                                Kami belum membutuhkan data dibagian atau bidang ini. Silakan abaikan dan klik tombol selanjutnya.
                                            </div> --}}
                                        </div>
                                    </div>
                                </div>
                            @endif

                            {{-- Indentity C --}}
                            @if (isset($religiousDataError) && $religiousDataError)
                                <div class="alert tbr_alert-danger" role="alert">
                                    Ada beberapa form yang belum kamu isi. Silakan cek kembali dan pastikan data yang diinputkan sudah benar.
                                </div>
                            @endif
                            @if (!getSubGroupAllInvisible($settings, 'prestasi dinniyah', [31]))
                                <div class="card">
                                    <div class="card-header" id="heading-C">
                                        <button class="btn btn-link btn-block text-left" type="button" data-toggle="collapse" data-target="#collapse-C" aria-expanded="{{ $alphabet[2] == 'A' ? 'true' : 'false' }}" aria-controls="collapse-C">
                                            <div class="tbr_label">
                                                <span>{{ $alphabet[2] }}</span>
                                            </div>
                                            <div class="tbr_title">Prestasi Dinniyah</div>
                                            <div class="tbr_accordion_icon"></div>
                                        </button>
                                    </div>
                                    <div id="collapse-C" class="{{ $alphabet[2] == 'A' ? 'collapse show' : 'collapse' }}" aria-labelledby="heading-C" data-parent="#accordionDisease">
                                        <div class="card-body">
                                            @include('invalid.data.partials.identity-C')
                                            {{-- <div class="alert tbr_alert-danger mb-0" role="alert">
                                                Kami belum membutuhkan data dibagian atau bidang ini. Silakan abaikan dan klik tombol selanjutnya.
                                            </div> --}}
                                        </div>
                                    </div>
                                </div>
                            @endif

                            {{-- Indentity D --}}
                            @error('gift')
                                <div class="alert tbr_alert-danger" role="alert">
                                    Ada beberapa form yang belum kamu isi. Silakan cek kembali dan pastikan data yang diinputkan sudah benar.
                                </div>
                            @enderror
                            @if (getInputVisibility($settings, 35))
                                <div class="card">
                                    <div class="card-header" id="heading-D">
                                        <button class="btn btn-link btn-block text-left" type="button" data-toggle="collapse" data-target="#collapse-D" aria-expanded="{{ $alphabet[3] == 'A' ? 'true' : 'false' }}" aria-controls="collapse-D">
                                            <div class="tbr_label">
                                                <span>{{ $alphabet[3] }}</span>
                                            </div>
                                            <div class="tbr_title">
                                                {{ getInputLabel($settings, 34) }}
                                            </div>
                                            <div class="tbr_accordion_icon"></div>
                                        </button>
                                    </div>
                                    <div id="collapse-D" class="{{ $alphabet[3] == 'A' ? 'collapse show' : 'collapse' }}" aria-labelledby="heading-B" data-parent="#accordionDisease">
                                        <div class="card-body pb-1">
                                            @include('invalid.data.partials.identity-D')
                                            {{-- <div class="alert tbr_alert-danger mb-3" role="alert">
                                                Kami belum membutuhkan data dibagian atau bidang ini. Silakan abaikan dan klik tombol selanjutnya.
                                            </div> --}}
                                        </div>
                                    </div>
                                </div>
                            @enderror
                        </div>

                        <div class="tbr_wizard_action d-flex justify-content-between pt-4">
                            <a href="{{ route('invalid.data.personal') }}" anim="ripple" class="btn tbr_btn tbr_btn-light-warning tbr_btn-lg tbr_icon-left d-inline-flex">
                                <svg class="mr-0 mr-md-2" xmlns="http://www.w3.org/2000/svg" width="8" height="14.018" viewBox="0 0 8 14.018">
                                    <path id="Path_350" data-name="Path 350" d="M1.707.293A1,1,0,1,0,.293,1.707l6,6a1,1,0,0,0,1.383.03l6-5.5A1,1,0,1,0,12.325.763L7.03,5.616Z" transform="translate(8) rotate(90)" fill="#ffa800"/>
                                </svg>
                                <span class="d-none d-md-block">Sebelumnya</span>
                            </a>
                            <button anim="ripple" class="btn tbr_btn tbr_btn-warning tbr_btn-lg tbr_icon-right d-inline-flex" type="submit">
                                <div class="tbr_btn_text">
                                    Selanjutnya
                                    <svg xmlns="http://www.w3.org/2000/svg" width="8" height="14" viewBox="0 0 8 14">
                                        <path id="Path_350" data-name="Path 350" d="M6.707,15.707a1,1,0,0,1-1.414-1.414l6-6a1,1,0,0,1,1.383-.03l6,5.5a1,1,0,1,1-1.351,1.474L12.03,10.384Z" transform="translate(16 -5) rotate(90)" fill="#fff"/>
                                    </svg>
                                </div>
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
@section('blockfoot')
    <script src="{{ asset('vendor/summernote/summernote-bs4.js') }}"></script>
    <script src="{{ asset('assets/js/register/initSummernote.js') }}"></script>
    <script src="{{ asset('assets/js/disease-history.js') }}"></script>
    <script src="{{ asset('assets/js/register/save-data-to-session.js') }}"></script>
    <script src="{{ asset('assets/js/register/submit-data.js') }}"></script>
    <script>
        $(function() {
            $(document).on("click", "[name=reading]", function(){
                if ($(this).val() == "jilid") {
                    $('.toHide').removeClass('d-none');
                } else {
                    $('.toHide').addClass('d-none');
                }
            });
        });
    </script>
    <script>
        $(".tbr_personal, .tbr_identity").addClass('tbr_active');
    </script>
@endsection