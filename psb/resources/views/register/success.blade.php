@extends('layouts.app')
@section('title')
    Register
@endsection
@section('content')
    <div class="container">
        <div class="row">
            <div class="col">
                <div class="card tbr_card">
                    <div class="card-header">
                        <div class="row">
                            <div class="col">
                                <ul class="tbr_wizard_label">
                                    <li class="tbr_active"><span>1</span></li>
                                    <li class="tbr_active"><span>2</span></li>
                                    <li class="tbr_active"><span>3</span></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="card-body pt-0">
                        <div class="tbr_wizard_title">
                            <h2 class="tbr_title tbr_weight-bold">Formulir Pendaftaran Santri Baru Tahun Ajaran {{ session('academic_year')->year }}</h2>
                            <p class="m-0 tbr_text-grey tbr_weight-italic">
                                Jalur Pendaftaran : {{ session('academic_year')->type }}
                            </p>
                        </div>
                        <div class="tbr_wizard_content">
                            <div class="row no-gutters justify-content-center">
                                <div class="col-xl-7 col-lg-7 col-md-9 col-sm-12 col-12">
                                    <p>
                                        Bukti pendaftaran santri baru wajib untuk dibawa saat melakukan pendaftaran ulang!
                                    </p>
                                    <a href="{{ route('register.showRegistrationProof', request()->route('id')) }}" target="_blank" anim="ripple" class="btn tbr_btn tbr_btn-primary d-inline-flex tbr_icon-left mb-4">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="20" viewBox="0 0 18 20">
                                            <g id="Group_6519" data-name="Group 6519" transform="translate(-3 -2)">
                                                <path id="Path_403" data-name="Path 403" d="M16,17v4a1,1,0,0,1-1,1H9a1,1,0,0,1-1-1V17H5a2,2,0,0,1-2-2V8A2,2,0,0,1,5,6H19a2,2,0,0,1,2,2v7a2,2,0,0,1-2,2Zm1.5-6A1.5,1.5,0,1,0,16,9.5,1.5,1.5,0,0,0,17.5,11ZM10,14v6h4V14Z" fill="#fff" fill-rule="evenodd"/>
                                                <rect id="Rectangle_1224" data-name="Rectangle 1224" width="8" height="2" rx="1" transform="translate(8 2)" fill="#fff" opacity="0.3"/>
                                            </g>
                                        </svg>
                                        Cetak Bukti PSB
                                    </a>
                                    <p>
                                        Silahkan masuk ke aplikasi dengan akun kamu di bawah.
                                        Agar kamu mendapatkan informasi penerimaan pada waktu yang telah ditentukan.
                                    </p>

                                    <dl class="row tbr_desc_list pl-4 mt-4 mb-3">
                                        <dt class="col-sm-3 tbr_text-grey tbr_weight-regular">Email</dt>
                                        <dd class="col-sm-9">{{ $registrant->email }}</dd>
                                        <dt class="col-sm-3 tbr_text-grey tbr_weight-regular">Password</dt>
                                        <dd class="col-sm-9">{{ request()->cookie('registrant-password') ?? 'Silakan cek email Anda.' }}</dd>
                                    </dl>

                                    <p>
                                        Pastikan akun di atas yang mengetahui hanya kamu saja!
                                    </p>
                                    <a href="{{ route('login.form') }}" anim="ripple" class="btn tbr_btn tbr_btn-warning tbr_icon-left d-inline-flex">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="19" height="20" viewBox="0 0 19 20">
                                            <g id="Group_5660" data-name="Group 5660" transform="translate(19351 14022)">
                                                <rect id="Rectangle_671" data-name="Rectangle 671" width="2" height="12" rx="1" transform="translate(-19339 -14013) rotate(90)" fill="#fff" opacity="0.3"/>
                                                <path id="Path_111" data-name="Path 111" d="M20,7.006a1,1,0,1,1,0-2h1a4,4,0,0,1,4,4v6a4,4,0,0,1-4,4H9a4,4,0,0,1-4-4V9A4,4,0,0,1,9,5h1a1,1,0,1,1,0,2H9A2,2,0,0,0,7,9v6a2,2,0,0,0,2,2H21a2,2,0,0,0,2-2v-6a2,2,0,0,0-2-2Z" transform="translate(-19351 -13997) rotate(-90)" fill="#fff" opacity="0.3"/>
                                                <path id="Path_112" data-name="Path 112" d="M16.793,9.793a1,1,0,0,1,1.414,1.414l-3,3a1,1,0,0,1-1.414,0l-3-3a1,1,0,0,1,1.414-1.414L14.5,12.086Z" transform="translate(-19351.5 -13997.5) rotate(-90)" fill="#fff"/>
                                            </g>
                                        </svg>
                                        Login Sekarang
                                    </a>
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
    <script>
        $("select").select2();
    </script>
@endsection