@extends('layouts.app')
@section('title', 'Pengaturan')
@section('blockhead')
    <link rel="stylesheet" href="{{ asset('assets/css/datatable.css') }}">
    <link rel="stylesheet" href="{{ asset('porto/vendor/datatables/media/css/dataTables.bootstrap4.css') }}">
    <link rel="stylesheet" href="{{ asset('porto/vendor/datatables/fixedColumns.dataTables.min.css') }}">
@endsection
@section('content')
    <header class="page-header">
        <h2>Pengaturan</h2>
        <div class="right-wrapper text-right">
            <ol class="breadcrumbs">
                <li>
                    <a href="{{ url('/') }}">
                        <i class="bx bx-home-alt" aria-hidden="true"></i>
                    </a>
                </li>
                <li>
                    <a href="{{ route('ewallet') }}">Dompet</a>
                </li>
                <li>
                    <a href="{{ route('ewallet.detail', $ewallet->id) }}">Transaksi</a>
                </li>
                <li>
                    <span>Pengaturan</span>
                </li>
            </ol>
        </div>
    </header>

    <div class="row tbr_ewallet">
        <div class="col-lg-3">
            <div class="card tbr_card mb-4">
                <div class="card-body p-4">
                    <div class="tbr_user_image">
                        @if($ewallet->ewalletable_type == 'App\Models\Merchant')
                            <img
                            src="{{ $student->photo ? env('MERCHANT_URL'). "/storage/" .$student->photo : asset('assets/svg/etc/No-Photo.svg') }}"
                            alt="{{ $student->name }}">
                            <span class="tbr_label tbr_label_center tbr_label-solid-warning">Merchant</span>
                        @elseif($ewallet->ewalletable_type == 'App\Models\Student')
                            <img
                            src="{{ optional($student->studentGrades()->firstwhere('grade_status', 'active'))->attach_photo ? Storage::url($student->studentGrades()->firstwhere('grade_status', 'active')->attach_photo) : asset('assets/svg/etc/No-Photo.svg') }}"
                            alt="{{ optional($student->studentGrades()->firstwhere('grade_status', 'active'))->fullname }}">
                            <span class="tbr_label tbr_label_center tbr_label-solid-primary">Santri</span>
                        @endif
                        @if ($ewallet->is_active)
                            <span class="tbr_label tbr_label-solid-success">Aktif</span>
                        @else
                            <span class="tbr_label tbr_label-solid-danger">Nonaktif</span>
                        @endif
                    </div>

                    <div class="d-flex justify-content-between align-items-center">
                        <p class="mb-0">Lihat
                            detail {{ $ewallet->ewalletable_type == 'App\Models\Student' ? 'santri' : ($ewallet->ewalletable_type == 'App\Models\Merchant' ? 'merchant' : '-') }}</p>
                        <a
                            data-toggle="collapse"
                            href="#tbr_student_detail"
                            role="button"
                            aria-expanded="false"
                            aria-controls="tbr_student_detail"
                            class="tbr_student_collapse_btn"
                        >
                            <img src="{{ asset('assets/svg/icons/wizard_arrow_active_down.svg') }}" alt="icon">
                        </a>
                    </div>

                    <div class="collapse" id="tbr_student_detail">
                        @if($ewallet->ewalletable_type == 'App\Models\Student')
                            <div class="tbr_block_info">
                                <div>Nama</div>
                                <div class="tbr_weight-italic">{{ optional($student->studentGrades()->firstWhere('grade_status', 'active'))->fullname ?? $ewallet->student_name }}</div>
                            </div>

                            <div class="tbr_block_info">
                                <div>Jenjang & Kelas</div>
                                <div class="tbr_weight-italic">
                                    {{
                                        empty($student->studentGrades()->where('grade_status', 'active')->get()->toArray()) ?
                                        $ewallet->student_grade_level .', Kelas '. $ewallet->student_grade_number :
                                        $student->studentGrades()->firstWhere('grade_status', 'active')->level->name . ', Kelas ' . $student->studentGrades()->firstWhere('grade_status', 'active')->grade
                                    }}
                                </div>
                            </div>

                            <div class="tbr_block_info">
                                <div>Nama Orang Tua atau Wali</div>
                                <div class="tbr_weight-italic">{{ optional($student->studentGrades()->firstWhere('grade_status', 'active'))->father_fullname ?? $ewallet->student_father_fullname }}</div>
                            </div>
                        @elseif($ewallet->ewalletable_type == 'App\Models\Merchant')
                            <div class="tbr_block_info">
                                <div>Nama</div>
                                <div class="tbr_weight-italic">{{ $student->name }}</div>
                            </div>
                            <div class="tbr_block_info">
                                <div>Nama Merchant</div>
                                <div class="tbr_weight-italic">{{ $student->merchant_name ?? '-' }}</div>
                            </div>
                            <div class="tbr_block_info">
                                <div>Alamat</div>
                                <div class="tbr_weight-italic">{{ $student->address ?? '-' }}</div>
                            </div>
                            <div class="tbr_block_info">
                                <div>Nomor Telepon</div>
                                <div class="tbr_weight-italic">{{ $student->phone ?? '-' }}</div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
            <div class="card tbr_card tbr_qrcode_card mt-0 mb-4">
                <a href="{{ route('ewallet.qrCodePrint', ['ewallet' => $ewallet->id]) }}" anim="ripple"
                   class="btn tbr_btn tbr_btn-light-danger tbr_btn_print p-2" target="_blank">
                    <svg xmlns="http://www.w3.org/2000/svg" id="Group_2762" data-name="Group 2762" width="24"
                         height="24" viewBox="0 0 24 24">
                        <rect id="Rectangle_1223" data-name="Rectangle 1223" width="24" height="24" fill="none"></rect>
                        <path id="Path_403" data-name="Path 403"
                              d="M16,17v4a1,1,0,0,1-1,1H9a1,1,0,0,1-1-1V17H5a2,2,0,0,1-2-2V8A2,2,0,0,1,5,6H19a2,2,0,0,1,2,2v7a2,2,0,0,1-2,2Zm1.5-6A1.5,1.5,0,1,0,16,9.5,1.5,1.5,0,0,0,17.5,11ZM10,14v6h4V14Z"
                              fill="#f8374b" fill-rule="evenodd"></path>
                        <rect class="tbr_white" id="Rectangle_1224" data-name="Rectangle 1224" width="8" height="2"
                              rx="1" transform="translate(8 2)" fill="#f8374b" opacity="0.3"></rect>
                    </svg>
                </a>
                <div class="card-body p-4">
                    <div class="d-flex justify-content-center">
                        {!! QrCode::size(100)->errorCorrection("Q")->generate($ewallet->unique_id); !!}
                    </div>
                    <p class="mt-3 mb-0 text-center">{{ $ewallet->ewalletable_type == 'App\Models\Student' ? 'NISP ' . $ewallet->ewalletable->nis : 'No Merchant ' . $ewallet->unique_id }}</p>
                </div>
            </div>
        </div>
        <div class="col-lg-9">
            @if($student->is_blocked)
                <div class="card tbr_card mt-0 mb-4">
                    <div class="card-body p-4">
                        <div class="row">
                            <div class="col-lg-1 col-sm-1">
                                <div class="d-flex w-100 justify-content-center align-items-center">
                                    <svg width="67" height="67" viewBox="0 0 67 67" fill="none"
                                         xmlns="http://www.w3.org/2000/svg">
                                        <g clip-path="url(#clip0_174_2026)">
                                            <path opacity="0.3"
                                                  d="M33.5002 61.4167C48.9181 61.4167 61.4168 48.918 61.4168 33.5C61.4168 18.0821 48.9181 5.58337 33.5002 5.58337C18.0822 5.58337 5.5835 18.0821 5.5835 33.5C5.5835 48.918 18.0822 61.4167 33.5002 61.4167Z"
                                                  fill="#F8374B"/>
                                            <path
                                                d="M36.2918 22.3333C36.2918 20.7915 35.042 19.5416 33.5002 19.5416C31.9584 19.5416 30.7085 20.7915 30.7085 22.3333V39.0833C30.7085 40.6251 31.9584 41.875 33.5002 41.875C35.042 41.875 36.2918 40.6251 36.2918 39.0833V22.3333Z"
                                                fill="#F8374B"/>
                                            <path
                                                d="M36.2918 47.4583C36.2918 45.9165 35.042 44.6666 33.5002 44.6666C31.9584 44.6666 30.7085 45.9165 30.7085 47.4583C30.7085 49.0001 31.9584 50.25 33.5002 50.25C35.042 50.25 36.2918 49.0001 36.2918 47.4583Z"
                                                fill="#F8374B"/>
                                        </g>
                                        <defs>
                                            <clipPath id="clip0_174_2026">
                                                <rect width="67" height="67" fill="white"/>
                                            </clipPath>
                                        </defs>
                                    </svg>
                                </div>
                            </div>
                            <div class="col-lg-11 col-sm-11 mt-lg-2 mt-md-0 mt-3">
                                <h5 class="mt-0">Dompet ini sedang di <span class="tbr_text-danger">nonaktifkan</span>
                                </h5>
                                <p>{{ $ewallet->ewalletable_type == 'App\Models\Merchant' ? 'Merchant' : ($ewallet->ewalletable_type == 'App\Models\Student' ? 'Santri' : '-') }} pemilik dompet ini sedang dalam status Deactive. Cek pada bagian data {{ $ewallet->ewalletable_type == 'App\Models\Merchant' ? 'Merchant' : ($ewallet->ewalletable_type == 'App\Models\Student' ? 'Santri' : '-') }}
                                    untuk mengaktifkan kembali agar dompet ini dapat digunakan.</p>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
            <div class="card tbr_card mt-0">
                <div class="card-body p-4">
                    <h5 class="mt-0">Reset pin</h5>
                    <p>
                        Bantu {{ $ewallet->ewalletable_type == 'App\Models\Student' ? 'santri' : ($ewallet->ewalletable_type == 'App\Models\Merchant' ? 'merchant' : '-') }}
                        untuk mereset pinnya.</p>
                    @if (isset($_COOKIE['reset-pin-throttle-end-' . $student->id]))
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="alert tbr_alert-danger border-0" id="throttle-alert"
                                     data-throttle-end="{{ $_COOKIE['reset-pin-throttle-end-' . $student->id] }}">
                                    <span>
                                        Anda sudah mengirim email 5 kali. <br>
                                        Silahkan tunggu setelah <span id="minutes">00</span> menit <span
                                            id="seconds">00</span> detik.
                                    </span>
                                </div>
                            </div>
                        </div>
                    @endif
                    @if(!$student->is_blocked)
                    <form action="{{ route('ewallet.sendEmailResetPin', $ewallet->id) }}" method="post"
                          id="tbr_email_form">
                        @csrf
                        <div class="form-group row">
                            <div class="col-md-6">
                                <input type="email" class="form-control" id="email" value="{{ $student->email }}"
                                       readonly>
                            </div>
                            <div class="col-md-2">
                                <button type="submit" anim="ripple"
                                        class="btn tbr_btn tbr_btn-info">
                                    <div class="tbr_btn_text">Kirim</div>
                                </button>
                            </div>
                        </div>
                    </form>
                    @else
                    <button anim="ripple"
                        class="btn tbr_btn tbr_btn-info mt-4" data-toggle='modal' data-target="#modalResetPin">
                        <div class="tbr_btn_text">Reset Pin</div>
                    </button>
                    @endif


                </div>
            </div>
            @if(!$student->is_blocked)
                <div class="card tbr_card mt-4">
                    <div class="card-body p-4">
                        <form action="{{ route('ewallet.updateSetting', $ewallet->id) }}" method="post"
                              id="tbr_status_form">
                            @csrf
                            @method('PATCH')
                            <h5 class="mt-0">Status eWallet</h5>
                            <hr class="solid">
                            <div>
                                <div class="custom-control custom-radio mb-2">
                                    <input type="radio" name="is_active" id="active" class="custom-control-input"
                                           value="1" {{ $ewallet->is_active ? 'checked' : '' }}>
                                    <label class="custom-control-label tbr_weight-semi-bold pl-3"
                                           for="active">Aktif</label>
                                    <p class="pl-3">{{ $ewallet->ewalletable_type == 'App\Models\Student' ? 'Santri' : 'Merchant' }}
                                        dapat melakukan berbagai aktivitas dari fitur yang dimiliki aplikasi dompet
                                        digital.</p>
                                </div>
                            </div>
                            <hr class="solid">
                            <div class="custom-control custom-radio mb-2">
                                <input type="radio" name="is_active" id="inactive" class="custom-control-input"
                                       value="0" {{ !$ewallet->is_active ? 'checked' : '' }}>
                                <label class="custom-control-label tbr_weight-semi-bold pl-3"
                                       for="inactive">Nonaktif</label>
                                <p class="pl-3">{{ $ewallet->ewalletable_type == 'App\Models\Student' ? 'Santri' : 'Merchant' }}
                                    tidak dapat melakukan aktivitas apapun pada dompet digitalnya. Pilih opsi bila
                                    terjadi suatu hal
                                    pada {{ $ewallet->ewalletable_type == 'App\Models\Student' ? 'santri' : 'merchant' }}
                                    ini.</p>
                            </div>
                            <div class="d-flex justify-content-end">
                                <button type="submit" anim="ripple" class="btn tbr_btn tbr_btn-info">
                                    <div class="tbr_btn_text">Simpan</div>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            @endif
        </div>
    </div>
    @include('ewallet._partials.modal-reset-pin')
    @include('ewallet._partials.modal-done-reset')
@endsection
@section('blockfoot')
    <script src="{{ asset('porto/vendor/datatables/media/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('porto/vendor/datatables/media/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('porto/vendor/datatables/extras/TableTools/anyNumber/anyNumber.js') }}"></script>
    <script src="{{ asset('assets/js/ewallet/transaction-datatable.js') }}"></script>
    <script src="https://moment.github.io/luxon/global/luxon.min.js"></script>
    <script src="{{ asset('assets/js/ewallet/setting.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/pincode-input@0.4.2/dist/pincode-input.min.js"></script>
    <script src="{{ asset('assets/js/ewallet/reset-pin.js') }}"></script>
    <script>
        $('.tbr_ewallet .nav-link').addClass('nav-active');
        $('.tbr_ewallet .tbr_circle').removeClass('tbr_bg-primary').addClass('tbr_bg-warning');

    </script>
@endsection
