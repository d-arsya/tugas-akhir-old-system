@extends('layouts.app')
@section('title')
Isi Saldo
@endsection
@section('blockhead')
@endsection
@section('workspace', 'tbr_workspace_bg')
@section('page-title')
    <div class="tbr_page_title">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center">
                <h2 class="tbr_title">Isi Saldo</h2>
                <ul class="tbr_breadcrumbs">
                    <li>
                        <a href="{{ route('profile') }}">
                            <div class="d-flex align-items-center">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="17.328" viewBox="0 0 18 17.328">
                                    <path id="Path_113" data-name="Path 113" d="M3.957,8.415l7.521-4.6a1,1,0,0,1,1.043,0l7.521,4.6A2,2,0,0,1,21,10.122V19a2,2,0,0,1-2,2H5a2,2,0,0,1-2-2V10.122A2,2,0,0,1,3.957,8.415ZM10,13a1,1,0,0,0-1,1v3a1,1,0,0,0,1,1h4a1,1,0,0,0,1-1V14a1,1,0,0,0-1-1Z" transform="translate(-3 -3.672)" fill="#e4007e" fill-rule="evenodd"/>
                                </svg>
                            </div>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('ewallet.index') }}" class="ml-2">Dompet Digital</a>
                    </li>
                    <li>
                        <span class="ml-2">Tarik saldo</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
@endsection
@section('content')
    <div class="container tbr_ewallet">
        <div class="row">
            <div class="col-lg-3">
                @include('layouts.sidebar-left')
            </div>
            <div class="col-lg-9">
                <div class="card mt-lg-5 tbr_card_dashboard">
                    <div class="card-body p-4">
                        <div class="alert tbr_alert-info mb-3">
                            <h5 class="tbr_weight-bold tbr_text-info text-center tbr_fs-20px my-1">Tarik saldo via loket kasir</h5>
                        </div>
                        <div class="alert tbr_alert-warning py-2 mb-5">
                            <p class="tbr_weight-bold tbr_text-warning my-1">
                                <img class="mr-2" src="{{ asset('assets/svg/icons/Icon-Withdrawal-Info.svg') }}" alt="icon">
                                Tarik saldo hanya bisa dilakukan pada saat perpulangan ya.
                            </p>
                        </div>
                        <div class="d-flex flex-column flex-md-row mb-5">
                            <img class="mr-5" src="{{ asset('assets/svg/illustration/cash/Cashier.svg') }}" alt="illustration">
                            <div class="d-flex mt-4">
                                <div class="mr-4 mx-lg-4">
                                    <div class="tbr_circle tbr_circle-info tbr_fs-20px tbr_weight-bold">1</div>
                                </div>
                                <div>
                                    <h5 class="tbr_weight-bold">Datang ke kasir kami</h5>
                                    <p>Ada beberapa hal yang kamu perhatikan saat akan datang ke kasir kami.</p>
                                    <ul class="tbr_list tbr_list-info">
                                        <li><p>Rencanakan terlebih dahulu. Kamu ingin mengambil uang berapa.</p></li>
                                        <li><p>Membawa kartu dompet digital atau bila belum punya, pastikan kamu ingat dengan NISP kamu.</p></li>
                                        <li><p>Dan pastikan juga ingat dengan PIN kamu.</p></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="d-flex flex-column flex-md-row mb-5">
                            <img class="mr-5" src="{{ asset('assets/svg/illustration/cash/Money.svg') }}" alt="illustration">
                            <div class="d-flex mt-4">
                                <div class="mr-4 mx-lg-4">
                                    <div class="tbr_circle tbr_circle-info tbr_fs-20px tbr_weight-bold">2</div>
                                </div>
                                <div>
                                    <h5 class="tbr_weight-bold">Cek jumlah uang tunai</h5>
                                    <p>Pastikan uang yang kamu terima dari petugas kasir, jumlah atau nominalnya sudah sesuai.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('blockfoot')
@endsection