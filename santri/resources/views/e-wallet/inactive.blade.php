@extends('layouts.app')
@section('title')
Dompet Digital
@endsection
@section('blockhead')
@endsection
@section('workspace', 'tbr_workspace_bg')
@section('page-title')
    <div class="tbr_page_title">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center">
                <h2 class="tbr_title">Dompet Digital</h2>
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
                        <span class="ml-2">Opss..</span>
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
                    <div class="card-body tbr_inactive">
                        <div class="d-flex flex-column align-items-center">
                            <img class="tbr_w-150px" src="{{ asset('assets/svg/icons/Deactive-Illustration.svg') }}" alt="image">
                            <h5 class="mt-5 mb-3 tbr_weight-bold">Sementara, dompet kamu sedang di <span class="tbr_text-danger">nonaktifkan</span></h5>
                            <div class="w-75 mb-3">
                                <p class="text-center px-n5">
                                    Ada beberapa hal yang menyebabkan akun dompetmu kami nonaktifkan.
                                    Bisa diaktifkan kembali bila ada kesepakatan antara Pondok ROJA dengan kamu.
                                    Segera hubungi pihak Pondok ROJA ya.
                                </p>
                            </div>
                            <a href="{{ route('paymentHistory') }}" class="btn tbr_btn tbr_btn-info">Kembali</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('blockfoot')
@endsection