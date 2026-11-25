@extends('layouts.app')
@section('title')
Profil Saya
@endsection
@section('blockhead')
    <link rel="stylesheet" href="{{ asset('vendor/datatables/media/css/dataTables.bootstrap4.css') }}">
@endsection
@section('workspace', 'tbr_workspace_bg')
@section('page-title')
    <div class="tbr_page_title">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center">
                <h2 class="tbr_title">Profil Saya</h2>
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
                        <span class="ms-2">Profil Saya</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
@endsection
@section('content')
    <div class="container">
        <div class="row">
            <div class="col-lg-3">
                @include('layouts.sidebar-left')
            </div>
            <div class="col-lg-9">
                @if (auth()->user()->email != null)
                    <div class="card tbr_card_dashboard mt-0 mt-lg-5 mb-4">
                @else
                    @include('layouts.alert')
                    <div class="card tbr_card_dashboard mt-0 mb-4">
                @endif
                    <div class="card-body p-4">
                        <div class="tbr_card_intro col-lg-9">
                            <h5 class="tbr_weight-bold">Profil Saya</h5>
                            <p class="tbr_text-grey m-0">Hubungi admin jika ada kesalahan data.</p>
                        </div>
                        <div class="row mt-3">
                            <div class="col-lg-8">
                                <table class="ms-0 ms-lg-5 table">
                                    <tr>
                                        <td class="tbr_text-grey ">Nomor Merchant</td>
                                        <td class="tbr_text-default text-weight-600 ">{{ auth()->user()->unique_number }}</td>
                                    </tr>
                                    <tr>
                                        <td class="tbr_text-grey border-0">Nama Pemilik Merchant</td>
                                        <td class="tbr_text-default text-weight-600 border-0">{{ auth()->user()->name }}</td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card tbr_card_dashboard mt-4">
                    <div class="card-body p-4">
                        <div class="tbr_card_intro col-lg-9">
                            <h5 class="tbr_weight-bold">Profil Merchant</h5>
                            <p class="tbr_text-grey m-0">Hubungi admin jika ada kesalahan data.</p>
                        </div>
                        <div class="row mt-3">
                            <div class="col-lg-8">
                                <div class="d-flex d-lg-none align-items-center">
                                    @if(auth()->user()->photo)
                                    <img id="preview-merchant-photo" src="{{ asset('storage/'.auth()->user()->photo)}}" width="93px"
                                    @else
                                    <img id="preview-merchant-photo" src="{{ asset('assets/svg/etc/ic_no-photo.svg')}}" width="93px"
                                    @endif
                                    height="93px" class="rounded-circle object-fit-cover mb-3 me-4">
                                    <span class="tbr_text-default text-weight-600">{{ auth()->user()->merchant_name }}</span>
                                </div>
                                <table class="ms-0 ms-lg-5 table">
                                    <tr class="d-none d-lg-table-row">
                                        <td class="tbr_text-grey ">Nama Merchant</td>
                                        <td class="tbr_text-default text-weight-600 align-middle ">{{ auth()->user()->merchant_name ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <td class="tbr_text-grey">Alamat</td>
                                        <td class="tbr_text-default text-weight-600 ">{{ auth()->user()->address ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <td class="tbr_text-grey border-0">Nomor Telepon</td>
                                        <td class="tbr_text-default text-weight-600 border-0">{{ auth()->user()->phone ?? '-' }}</td>
                                    </tr>
                                </table>
                            </div>
                            <div class="d-none d-lg-flex col-4 align-items-center justify-content-center">
                                @if(auth()->user()->photo)
                                <img id="preview-merchant-photo" src="{{ asset('storage/'.auth()->user()->photo)}}" width="93px"
                                @else
                                <img id="preview-merchant-photo" src="{{ asset('assets/svg/etc/ic_no-photo.svg')}}" width="93px"
                                @endif
                                height="93px" class="rounded-circle object-fit-cover ms-5 ">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection