@extends('layouts.app')
@section('title', 'Dashboard')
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
                </ul>
            </div>
        </div>
    </div>
@endsection
@section('content')
    <div class="container">
        @if ($registrant_status == "wait")
            <div class="tbr_workspace">
                <div class="row mb-3">
                    <div class="col-md-8">
                        <h4 class="mb-3">
                            <span class="tbr_weight-light">Hallo,</span>
                            <span class="tbr_weight-bold">{{ auth()->user()->fullname }}</span>
                        </h4>
                        <p class="mb-0">Nomor Pendaftaran : {{ auth()->user()->registrant_id }}</p>
                        <p>Jenjang yang kamu pilih : {{ auth()->user()->level->name }}</p>
                    </div>
                    <div class="col-md-4">
                        <div class="text-left text-md-right">
                            <a href="{{ route('register.showRegistrationProof', auth()->user()->id) }}" target="_blank" anim="ripple" class="btn tbr_btn tbr_btn-primary d-inline-flex tbr_icon-left mb-4">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="20" viewBox="0 0 18 20">
                                    <g id="Group_6519" data-name="Group 6519" transform="translate(-3 -2)">
                                        <path id="Path_403" data-name="Path 403" d="M16,17v4a1,1,0,0,1-1,1H9a1,1,0,0,1-1-1V17H5a2,2,0,0,1-2-2V8A2,2,0,0,1,5,6H19a2,2,0,0,1,2,2v7a2,2,0,0,1-2,2Zm1.5-6A1.5,1.5,0,1,0,16,9.5,1.5,1.5,0,0,0,17.5,11ZM10,14v6h4V14Z" fill="#fff" fill-rule="evenodd"/>
                                        <rect id="Rectangle_1224" data-name="Rectangle 1224" width="8" height="2" rx="1" transform="translate(8 2)" fill="#fff" opacity="0.3"/>
                                    </g>
                                </svg>
                                Cetak Bukti PSB
                            </a>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <p>
                            Data kamu sedang kami proses, mohon menunggu. 
                            Informasi penerimaan dan jika ada kelengkapan data 
                            akan kami tampilkan pada halaman ini.
                        </p>
                    </div>
                    <div class="col-md-6">
                        <div class="tbr_illustration">
                            <img src="{{ asset('assets/svg/illustration/No-Activity.svg') }}" alt="{{ config('app.name', 'App') }}">
                        </div>
                    </div>
                </div>
            </div>
        @endif

        {{-- Dynamic Content : Pendaftar diterima sebagai santri baru. --}}
        @if ($registrant_status == "approve")
            <div class="tbr_workspace">
                <div class="row mb-3">
                    <div class="col-md-8">
                        <h4 class="mb-3">
                            <span class="tbr_weight-light">Hallo,</span>
                            <span class="tbr_weight-bold">{{ auth()->user()->fullname }}</span>
                        </h4>
                        <p class="mb-0">Nomor Pendaftaran : {{ auth()->user()->registrant_id }}</p>
                        <p>Jenjang yang kamu pilih : {{ auth()->user()->level->name }}</p>
                    </div>
                    <div class="col-md-4">
                        <div class="text-left text-md-right">
                            <a href="{{ route('print.registration.accepted', auth()->user()->id) }}" target="_blank" anim="ripple" class="btn tbr_btn tbr_btn-primary d-inline-flex tbr_icon-left mb-4">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="20" viewBox="0 0 18 20">
                                    <g id="Group_6519" data-name="Group 6519" transform="translate(-3 -2)">
                                        <path id="Path_403" data-name="Path 403" d="M16,17v4a1,1,0,0,1-1,1H9a1,1,0,0,1-1-1V17H5a2,2,0,0,1-2-2V8A2,2,0,0,1,5,6H19a2,2,0,0,1,2,2v7a2,2,0,0,1-2,2Zm1.5-6A1.5,1.5,0,1,0,16,9.5,1.5,1.5,0,0,0,17.5,11ZM10,14v6h4V14Z" fill="#fff" fill-rule="evenodd"/>
                                        <rect id="Rectangle_1224" data-name="Rectangle 1224" width="8" height="2" rx="1" transform="translate(8 2)" fill="#fff" opacity="0.3"/>
                                    </g>
                                </svg>
                                Cetak Bukti PSB
                            </a>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <p>
                            Berikut kami umumkan hasil penerimaan santri baru tahun ajaran {{ auth()->user()->academicYear->year }}
                        </p>
                        <div class="pl-0 pl-md-5">
                            <dl class="row mb-0 tbr_desc_list">
                                <dt class="col-sm-3">Keterangan</dt>
                                <dd class="col-sm-9">
                                    {!! $setting_annc->success_desc !!}
                                </dd>
                                <dt class="col-sm-3">Daftar Ulang</dt>
                                <dd class="col-sm-9">{{ formatDate($setting_annc->date_start, 'd F Y') }} sd. {{ formatDate($setting_annc->date_end, 'd F Y') }}</dd>
                                <dt class="col-sm-3">Berkas Untuk Daftar Ulang</dt>
                                <dd class="col-sm-9">
                                    {!! $setting_annc->information !!}
                                </dd>
                                <dt class="col-sm-3">Pengumuman Lainnya</dt>
                                <dd class="col-sm-9 mb-0">
                                    {!! $setting_annc->additional_information !!}
                                </dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        {{-- Dynamic Content : Pendaftar tidak diterima sebagai santri baru. --}}
        @if ($registrant_status == "failed")
            <div class="tbr_workspace">
                <div class="row mb-3">
                    <div class="col-md-8">
                        <h4 class="mb-3">
                            <span class="tbr_weight-light">Hallo,</span>
                            <span class="tbr_weight-bold">{{ auth()->user()->fullname }}</span>
                        </h4>
                        <p class="mb-0">Nomor Pendaftaran : {{ auth()->user()->registrant_id }}</p>
                        <p>Jenjang yang kamu pilih : {{ auth()->user()->level->name }}</p>
                    </div>
                    <div class="col-md-4">
                        <div class="text-left text-md-right">
                            <a href="{{ route('print.registration.rejected', auth()->user()->id) }}" target="_blank" anim="ripple" class="btn tbr_btn tbr_btn-primary d-inline-flex tbr_icon-left mb-4">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="20" viewBox="0 0 18 20">
                                    <g id="Group_6519" data-name="Group 6519" transform="translate(-3 -2)">
                                        <path id="Path_403" data-name="Path 403" d="M16,17v4a1,1,0,0,1-1,1H9a1,1,0,0,1-1-1V17H5a2,2,0,0,1-2-2V8A2,2,0,0,1,5,6H19a2,2,0,0,1,2,2v7a2,2,0,0,1-2,2Zm1.5-6A1.5,1.5,0,1,0,16,9.5,1.5,1.5,0,0,0,17.5,11ZM10,14v6h4V14Z" fill="#fff" fill-rule="evenodd"/>
                                        <rect id="Rectangle_1224" data-name="Rectangle 1224" width="8" height="2" rx="1" transform="translate(8 2)" fill="#fff" opacity="0.3"/>
                                    </g>
                                </svg>
                                Cetak Bukti PSB
                            </a>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <p>
                            Berikut kami umumkan hasil penerimaan santri baru tahun ajaran {{ auth()->user()->academicYear->year }}
                        </p>
                        <div class="pl-0 pl-md-5">
                            <dl class="row mb-0 tbr_desc_list">
                                <dt class="col-sm-3">Keterangan</dt>
                                <dd class="col-sm-9 mb-0">
                                    {!! $setting_annc->failed_desc !!}
                                </dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        {{-- Dynamic Content : Pendaftar tidak lolos pada tahap tes indent. --}}
        @if ($registrant_status == "indent failed")
            <div class="tbr_workspace">
                <div class="row mb-3">
                    <div class="col-md-8">
                        <h4 class="mb-3">
                            <span class="tbr_weight-light">Hallo,</span>
                            <span class="tbr_weight-bold">{{ auth()->user()->fullname }}</span>
                        </h4>
                        <p class="mb-0">Nomor Pendaftaran : {{ auth()->user()->registrant_id }}</p>
                        <p>Jenjang yang kamu pilih : {{ auth()->user()->level->name }}</p>
                    </div>
                    <div class="col-md-4">
                        <div class="text-left text-md-right">
                            <a href="{{ route('print.registration.indent.failed', auth()->user()->id) }}" target="_blank" anim="ripple" class="btn tbr_btn tbr_btn-primary d-inline-flex tbr_icon-left mb-4">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="20" viewBox="0 0 18 20">
                                    <g id="Group_6519" data-name="Group 6519" transform="translate(-3 -2)">
                                        <path id="Path_403" data-name="Path 403" d="M16,17v4a1,1,0,0,1-1,1H9a1,1,0,0,1-1-1V17H5a2,2,0,0,1-2-2V8A2,2,0,0,1,5,6H19a2,2,0,0,1,2,2v7a2,2,0,0,1-2,2Zm1.5-6A1.5,1.5,0,1,0,16,9.5,1.5,1.5,0,0,0,17.5,11ZM10,14v6h4V14Z" fill="#fff" fill-rule="evenodd"/>
                                        <rect id="Rectangle_1224" data-name="Rectangle 1224" width="8" height="2" rx="1" transform="translate(8 2)" fill="#fff" opacity="0.3"/>
                                    </g>
                                </svg>
                                Cetak Bukti PSB
                            </a>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <p>
                            Berikut kami umumkan hasil penerimaan santri baru tahun ajaran {{ auth()->user()->academicYear->year }}
                        </p>
                        <div class="pl-0 pl-md-5">
                            <dl class="row mb-0 tbr_desc_list">
                                <dt class="col-sm-3">Keterangan</dt>
                                <dd class="col-sm-9 mb-0">
                                    {!! $setting_annc->failed_indent_test_desc !!}
                                </dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        {{-- Dynamic Content : Data yang inputkan pendaftar tidak valid. --}}
        @if ($registrant_status == "fixed")
            <div class="tbr_workspace">
                <div class="row mb-3">
                    <div class="col-md-8">
                        <h4 class="mb-3">
                            <span class="tbr_weight-light">Hallo,</span>
                            <span class="tbr_weight-bold">{{ auth()->user()->fullname }}</span>
                        </h4>
                        <p class="mb-0">Nomor Pendaftaran : {{ auth()->user()->registrant_id }}</p>
                        <p>Jenjang yang kamu pilih : {{ auth()->user()->level->name }}</p>
                    </div>
                    <div class="col-md-4">
                        <div class="text-left text-md-right">
                            <a href="{{ route('register.showRegistrationProof', auth()->user()->id) }}" target="_blank" anim="ripple" class="btn tbr_btn tbr_btn-primary d-inline-flex tbr_icon-left mb-4">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="20" viewBox="0 0 18 20">
                                    <g id="Group_6519" data-name="Group 6519" transform="translate(-3 -2)">
                                        <path id="Path_403" data-name="Path 403" d="M16,17v4a1,1,0,0,1-1,1H9a1,1,0,0,1-1-1V17H5a2,2,0,0,1-2-2V8A2,2,0,0,1,5,6H19a2,2,0,0,1,2,2v7a2,2,0,0,1-2,2Zm1.5-6A1.5,1.5,0,1,0,16,9.5,1.5,1.5,0,0,0,17.5,11ZM10,14v6h4V14Z" fill="#fff" fill-rule="evenodd"/>
                                        <rect id="Rectangle_1224" data-name="Rectangle 1224" width="8" height="2" rx="1" transform="translate(8 2)" fill="#fff" opacity="0.3"/>
                                    </g>
                                </svg>
                                Cetak Bukti PSB
                            </a>
                        </div>
                    </div>
                </div>
                <div class="alert tbr_alert-warning" role="alert">
                    Kamu berhasil melakukan update data. Silakan tunggu keputusan selanjutnya
                    dari admin kami. Semoga proses pendaftaran kamu berjalan lancar ya.
                </div>
            </div>
        @endif

        @if ($registrant_status == "invalid")
            <div class="tbr_workspace">
                <div class="row mb-3">
                    <div class="col-md-8">
                        <h4 class="mb-3">
                            <span class="tbr_weight-light">Hallo,</span>
                            <span class="tbr_weight-bold">{{ auth()->user()->fullname }}</span>
                        </h4>
                        <p class="mb-0">Nomor Pendaftaran : {{ auth()->user()->registrant_id }}</p>
                        <p>Jenjang yang kamu pilih : {{ auth()->user()->level->name }}</p>
                    </div>
                    <div class="col-md-4">
                        <div class="text-left text-md-right">
                            <a href="{{ route('register.showRegistrationProof', auth()->user()->id) }}" target="_blank" anim="ripple" class="btn tbr_btn tbr_btn-primary d-inline-flex tbr_icon-left mb-4">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="20" viewBox="0 0 18 20">
                                    <g id="Group_6519" data-name="Group 6519" transform="translate(-3 -2)">
                                        <path id="Path_403" data-name="Path 403" d="M16,17v4a1,1,0,0,1-1,1H9a1,1,0,0,1-1-1V17H5a2,2,0,0,1-2-2V8A2,2,0,0,1,5,6H19a2,2,0,0,1,2,2v7a2,2,0,0,1-2,2Zm1.5-6A1.5,1.5,0,1,0,16,9.5,1.5,1.5,0,0,0,17.5,11ZM10,14v6h4V14Z" fill="#fff" fill-rule="evenodd"/>
                                        <rect id="Rectangle_1224" data-name="Rectangle 1224" width="8" height="2" rx="1" transform="translate(8 2)" fill="#fff" opacity="0.3"/>
                                    </g>
                                </svg>
                                Cetak Bukti PSB
                            </a>
                        </div>
                    </div>
                </div>
                <div class="tbr_invalid_wrap">
                    <svg xmlns="http://www.w3.org/2000/svg" width="52" height="52" viewBox="0 0 52 52">
                        <g id="Group_6516" data-name="Group 6516" transform="translate(-5 -5)">
                            <circle id="Ellipse_293" data-name="Ellipse 293" cx="26" cy="26" r="26" transform="translate(5 5)" fill="#ffa800" opacity="0.3"/>
                            <rect id="Rectangle_2340" data-name="Rectangle 2340" width="4" height="20" rx="1" transform="translate(29 25)" fill="#ffa800"/>
                            <rect id="Rectangle_2341" data-name="Rectangle 2341" width="4" height="5" rx="1" transform="translate(29 19)" fill="#ffa800"/>
                        </g>
                    </svg>
                    <div class="tbr_invalid_content">
                        <h5 class="tbr_text-warning tbr_title tbr_weight-bold">Data tidak valid!</h5>
                        <div class="tbr_invalid_desc">
                            {!! auth()->user()->data_validation_note !!}
                        </div>
                    </div>
                </div>
                <div class="text-center mt-4 pt-2">
                    <a href="{{ route('invalid.data.personal') }}" anim="ripple" class="btn tbr_btn tbr_btn-warning tbr_btn-lg d-inline-flex tbr_icon-left">
                        <svg xmlns="http://www.w3.org/2000/svg" width="17.971" height="20.278" viewBox="0 0 17.971 20.278">
                            <g id="Group_6517" data-name="Group 6517" transform="translate(-3.015 -1.722)">
                                <path id="Path_843" data-name="Path 843" d="M8,17.915V5.967A1.5,1.5,0,0,1,8.45,4.9l2.516-2.467a1.5,1.5,0,0,1,2.084-.016l2.484,2.363A1.5,1.5,0,0,1,16,5.863V17.915a1.5,1.5,0,0,1-1.5,1.5h-5A1.5,1.5,0,0,1,8,17.915Z" transform="translate(12.914 26.764) rotate(-135)" fill="#fff"/>
                                <rect id="Rectangle_2467" data-name="Rectangle 2467" width="15" height="2" rx="1" transform="translate(5 20)" fill="#fff" opacity="0.3"/>
                            </g>
                        </svg>
                        Perbaiki Data Saya
                    </a>
                </div>
            </div>
        @endif
    </div>
@endsection
@section('blockfoot')
    <script>
        $('.tbr-dashboard').addClass('active');
    </script>
@endsection