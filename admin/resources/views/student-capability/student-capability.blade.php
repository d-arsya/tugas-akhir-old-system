@extends('layouts.app')
@section('title', 'Kesanggupan')
@section('blockhead')
    <link rel="stylesheet" href="{{ asset('porto/vendor/datatables/media/css/dataTables.bootstrap4.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/datatable.css') }}">
    <link rel="stylesheet" href="{{ asset('porto/vendor/select2/css/select2.min.css') }}">
@endsection
@section('content')
    @include('student-capability.partials.student-capability-page-header')
    <div class="row">
        <div class="col-lg-3">
            <div class="card tbr_card mb-3 mb-lg-0">
                <div class="card-body">
                    <div class="tbr_user_image">
                        <img src="{{ $student_grade->attach_photo ? Storage::url($student_grade->attach_photo) : asset('assets/svg/etc/No-Photo.svg') }}" alt="{{ $student_grade->fullname }}">
                        <span class="tbr_label tbr_label-solid-primary">{{ $student_grade->current_academic_year }}</span>
                    </div>

                    <div class="tbr_block_info">
                        <div>NISP</div>
                        <div class="tbr_weight-italic">{{ $student_grade->student->nis }}</div>
                    </div>
                    <div class="tbr_block_info">
                        <div>Nama</div>
                        <div class="tbr_weight-italic">{{ $student_grade->fullname ?? '-' }}</div>
                    </div>
                    <div class="tbr_block_info">
                        <div>Jenjang & Kelas</div>
                        <div class="tbr_weight-italic">{{ $student_grade->level->name .', Kelas '. $student_grade->grade .' '. $student_grade->sub_grade }}</div>
                    </div>
                    <div class="tbr_block_info">
                        <div>Nama Orang Tua atau Wali</div>
                        <div class="tbr_weight-italic">{{ $student_grade->father_fullname ?? '-' }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-9">
            <div class="card tbr_card mb-3 mb-lg-0">
                <div class="card-body">
                    @if ($student_grade->studentCapabilities->count() < 1)
                        <form action="{{ route('studentCapability.store', $student_grade->id) }}" class="create-main-form" method="POST">
                            @csrf
                            @method('POST')
                            <div class="alert tbr_alert-danger p-3">
                                <div class="row no-gutters align-items-center justify-content-between">
                                    <div class="col-md-6">
                                        <div class="d-flex align-items-center mb-3 mb-md-0">
                                            <svg class="tbr_except mr-2" id="Group_7209" data-name="Group 7209" xmlns="http://www.w3.org/2000/svg" width="37" height="37" viewBox="0 0 37 37">
                                                <rect id="Rectangle_3191" data-name="Rectangle 3191" width="37" height="37" fill="none"/>
                                                <path id="Path_1032" data-name="Path 1032" d="M15.593,4.768,2.891,27.632a1.523,1.523,0,0,0,1.331,2.262H30.9a1.523,1.523,0,0,0,1.3-2.317L18.223,4.714a1.523,1.523,0,0,0-2.63.055Z" transform="translate(1.411 2.083)" fill="#f8374b" fill-rule="evenodd" opacity="0.3"/>
                                                <rect id="Rectangle_3192" data-name="Rectangle 3192" width="3" height="10" rx="1" transform="translate(17 14)" fill="#f8374b"/>
                                                <rect id="Rectangle_3193" data-name="Rectangle 3193" width="3" height="3" rx="1" transform="translate(17 26)" fill="#f8374b"/>
                                            </svg>
                                            <span>Belum ada kesanggupan biaya santri baru</span>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <button type="submit" anim="ripple" class="btn tbr_btn tbr_btn-danger tbr_btn_create btn-block d-inline-flex" onclick="specificForm(event, '.create-main-form', '.tbr_btn_create')">
                                            <span class="tbr_btn_text">Buat kesanggupan</span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    @elseif ($student_grade->studentCapabilities()->latest()->first()->status == 'disapprove')
                        <div class="alert tbr_alert-danger p-3">
                            <div class="d-flex align-items-center">
                                <svg class="tbr_except mr-2" id="Group_7208" data-name="Group 7208" xmlns="http://www.w3.org/2000/svg" width="36" height="36" viewBox="0 0 36 36">
                                    <rect id="Rectangle_3190" data-name="Rectangle 3190" width="36" height="36" fill="none"/>
                                    <path id="Path_1029" data-name="Path 1029" d="M10,3v.75A2.25,2.25,0,0,0,12.25,6h7.5A2.25,2.25,0,0,0,22,3.75V3h3a3,3,0,0,1,3,3V30a3,3,0,0,1-3,3H7a3,3,0,0,1-3-3V6A3,3,0,0,1,7,3Z" transform="translate(2 1.5)" fill="#f8374b" fill-rule="evenodd" opacity="0.3"/>
                                    <path id="Path_1030" data-name="Path 1030" d="M12.312,18.625a1.419,1.419,0,0,1-1.006-.431L8.431,15.319a1.423,1.423,0,0,1,2.013-2.012l1.869,1.869,4.744-4.744a1.423,1.423,0,0,1,2.013,2.013l-5.75,5.75A1.419,1.419,0,0,1,12.312,18.625Z" transform="translate(4 5)" fill="#f8374b" fill-rule="evenodd"/>
                                    <path id="Path_1031" data-name="Path 1031" d="M12,2.5a1.5,1.5,0,0,1,3,0h2.25a.75.75,0,0,1,.75.75v1.5a.75.75,0,0,1-.75.75H9.75A.75.75,0,0,1,9,4.75V3.25a.75.75,0,0,1,.75-.75Z" transform="translate(4.5 0.5)" fill="#f8374b" fill-rule="evenodd"/>
                                </svg>
                                <span>Sudah dibuat kesanggupan tapi belum disepakati oleh kedua belah pihak.</span>
                            </div>
                        </div>
                    @elseif ($student_grade->studentCapabilities()->latest()->first()->status == 'approve')
                        <div class="alert tbr_alert-success p-3">
                            <div class="row no-gutters align-items-center justify-content-between">
                                <div class="col-md-7">
                                    <div class="d-flex mb-3 mb-md-0 align-items-center">
                                        <svg class="tbr_except mr-2" id="Group_7208" data-name="Group 7208" xmlns="http://www.w3.org/2000/svg" width="36" height="36" viewBox="0 0 36 36">
                                            <rect id="Rectangle_3190" data-name="Rectangle 3190" width="36" height="36" fill="none"/>
                                            <path id="Path_1029" data-name="Path 1029" d="M10,3v.75A2.25,2.25,0,0,0,12.25,6h7.5A2.25,2.25,0,0,0,22,3.75V3h3a3,3,0,0,1,3,3V30a3,3,0,0,1-3,3H7a3,3,0,0,1-3-3V6A3,3,0,0,1,7,3Z" transform="translate(2 1.5)" fill="#28af52" fill-rule="evenodd" opacity="0.3"/>
                                            <path id="Path_1030" data-name="Path 1030" d="M12.312,18.625a1.419,1.419,0,0,1-1.006-.431L8.431,15.319a1.423,1.423,0,0,1,2.013-2.012l1.869,1.869,4.744-4.744a1.423,1.423,0,0,1,2.013,2.013l-5.75,5.75A1.419,1.419,0,0,1,12.312,18.625Z" transform="translate(4 5)" fill="#28af52" fill-rule="evenodd"/>
                                            <path id="Path_1031" data-name="Path 1031" d="M12,2.5a1.5,1.5,0,0,1,3,0h2.25a.75.75,0,0,1,.75.75v1.5a.75.75,0,0,1-.75.75H9.75A.75.75,0,0,1,9,4.75V3.25a.75.75,0,0,1,.75-.75Z" transform="translate(4.5 0.5)" fill="#28af52" fill-rule="evenodd"/>
                                        </svg>
                                        <span>Sudah memiliki kesanggupan yang telah disepakati.</span>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <a onclick="showModalHelp('#modalChange')" class="btn tbr_btn tbr_btn-success btn-block d-inline-flex">
                                        Ubah kesepakatan
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endif
                    <div class="row mb-2">
                        <div class="col-md-4 mb-3 mb-md-0">
                            <div class="d-inline-flex mr-2">
                                <a
                                    anim="ripple"
                                    class="btn tbr_btn mr-2 p-2 tbr_btn-light-warning d-inline-flex"
                                    onclick="showModalHelp('#modalHelp')"
                                >
                                    <svg
                                        xmlns="http://www.w3.org/2000/svg" id="Group_6183" data-name="Group 6183" width="24" height="24" viewBox="0 0 24 24">
                                        <rect id="Rectangle_2749" data-name="Rectangle 2749" width="24" height="24" fill="none"/>
                                        <circle class="tbr_white" id="Ellipse_343" data-name="Ellipse 343" cx="10" cy="10" r="10" transform="translate(2 2)" fill="#ffa800" opacity="0.3"/>
                                        <path id="Path_897" data-name="Path 897" d="M12,16a1,1,0,1,1-1,1A1,1,0,0,1,12,16Zm-1.409-1.132V13.209h1.26A2.71,2.71,0,0,0,14.6,10.4a2.71,2.71,0,0,0-2.751-2.814A2.681,2.681,0,0,0,9.121,10.4H7.336a4.433,4.433,0,0,1,4.515-4.473,4.473,4.473,0,1,1,0,8.946Z" fill="#ffa800" fill-rule="evenodd"/>
                                    </svg>
                                </a>
                            </div>
                            <div class="d-inline-flex">
                                <a
                                    href="{{ route('studentCapability.capability', [
                                        'academic_year' => getAcademicYearId($student_grade->current_academic_year),
                                        'grade'         => getGradeId($student_grade->grade)
                                    ]) }}"
                                    anim="ripple"
                                    class="btn tbr_btn mr-2 p-2 tbr_btn-light d-inline-flex"
                                    data-toggle="tooltip"
                                    data-placement="left"
                                    title="Kembali"
                                >
                                    <svg xmlns="http://www.w3.org/2000/svg" id="Group_2494" data-name="Group 2494" width="24" height="24" viewBox="0 0 24 24">
                                        <path id="Path_294" data-name="Path 294" d="M0,0H24V24H0Z" fill="none" fill-rule="evenodd"/>
                                        <rect id="Rectangle_1086" data-name="Rectangle 1086" width="2" height="14" rx="1" transform="translate(5 13) rotate(-90)" fill="#6866e9" opacity="0.3"/>
                                        <path id="Path_295" data-name="Path 295" d="M3.707,15.707a1,1,0,0,1-1.414-1.414l6-6a1,1,0,0,1,1.383-.03l6,5.5a1,1,0,1,1-1.351,1.474L9.03,10.384Z" transform="translate(-3 21) rotate(-90)" fill="#6866e9"/>
                                    </svg>
                                </a>
                            </div>
                        </div>
                        <div class="col-md-5">
                        </div>
                        <div class="col-md-3">
                            <input class="form-control" type="text" name="search_filter" id="search_filter" placeholder="Search">
                        </div>
                    </div>
                    <table id="student-capability-table" class="table tbr_table table-hover" data-plugin-options='{"searchPlaceholder": "Search"}' style="min-width: 725px;">
                        <thead>
                            <tr>
                                <th width="5%">Ke</th>
                                <th>Disepakati</th>
                                <th>Item</th>
                                <th>Status</th>
                                <th>Catatan</th>
                                <th width="7%">Actions</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    @include('student-capability.partials.modal-help')
    @include('student-capability.partials.modal-change')

@endsection
@section('blockfoot')
    <script src="{{ asset('porto/vendor/datatables/media/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('porto/vendor/datatables/media/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('porto/vendor/datatables/extras/TableTools/anyNumber/anyNumber.js') }}"></script>
    <script src="{{ asset('porto/vendor/select2/js/select2.full.min.js') }}"></script>
    <script src="{{ asset('assets/js/student-capability/student-capability-datatable.js') }}"></script>
    <script src="{{ asset('assets/js/student-capability/student-capability-filter.js') }}"></script>
    <script src="{{ asset('assets/js/default-delete.js') }}"></script>
    <script src="{{ asset('assets/js/student-capability/create-capability.js') }}"></script>
    <script src="{{ asset('assets/js/student-capability/modal.js') }}"></script>
    <script>
        const url = "{{ route('studentCapability.studentCapabilityList', $student_grade->id) }}";
        let InitDatatable;
        $(function() {
            InitDatatable = initDatatable(url, [5]);
        })

        $('.tbr_finance').addClass('nav-expanded');
        $('.tbr_finance__student_capability').addClass('nav-active');
    </script>
@endsection