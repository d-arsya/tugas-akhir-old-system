@extends('layouts.app')
@section('title', 'Item Kesanggupan')
@section('blockhead')
    <link rel="stylesheet" href="{{ asset('porto/vendor/datatables/media/css/dataTables.bootstrap4.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/datatable.css') }}">
    <link rel="stylesheet" href="{{ asset('porto/vendor/select2/css/select2.min.css') }}">
@endsection
@section('content')
    @include('student-capability.partials.capability-item-page-header')
    <div class="row">
        <div class="col-lg-3">
            <div class="card tbr_card mb-3 mb-lg-0">
                <div class="card-body">
                    <div class="tbr_user_image">
                        <img src="{{ $student_grade->attach_photo? Storage::url($student_grade->attach_photo): asset('assets/svg/etc/No-Photo.svg') }}" alt="{{ $student_grade->fullname }}">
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
                        <div class="tbr_weight-italic">{{ $student_grade->level->name . ', Kelas ' . $student_grade->grade . ' ' . $student_grade->sub_grade }}</div>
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
                    <div class="row justify-content-between align-items-center flex-wrap mb-4">
                        <div class="col-xl-6">
                            <div class="tbr_summary_info my-2 mr-4">
                                <div class="tbr_summary_content">
                                    <h4 class="tbr_summary_title mt-0 mb-1">Item Kesanggupan</h4>
                                    <p class="tbr_text-grey mb-0">
                                        <span>Sesuaikan dengan kesanggupan santri.</span>
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-6">
                            <div class="tbr_summary_action d-md-flex justify-content-end mt-3 mt-xl-0">
                                <a href="{{ route('studentCapability.studentCapability', $student_grade->id) }}" anim="ripple" class="btn tbr_btn mr-3 p-2 tbr_btn-light d-inline-flex" data-toggle="tooltip" data-placement="left" title="Kembali">
                                    <svg xmlns="http://www.w3.org/2000/svg" id="Group_2494" data-name="Group 2494" width="24" height="24" viewBox="0 0 24 24">
                                        <path id="Path_294" data-name="Path 294" d="M0,0H24V24H0Z" fill="none" fill-rule="evenodd" />
                                        <rect id="Rectangle_1086" data-name="Rectangle 1086" width="2" height="14" rx="1" transform="translate(5 13) rotate(-90)" fill="#6866e9" opacity="0.3" />
                                        <path id="Path_295" data-name="Path 295" d="M3.707,15.707a1,1,0,0,1-1.414-1.414l6-6a1,1,0,0,1,1.383-.03l6,5.5a1,1,0,1,1-1.351,1.474L9.03,10.384Z" transform="translate(-3 21) rotate(-90)" fill="#6866e9" />
                                    </svg>
                                </a>
                                <a href="{{ route('studentCapability.print', [
                                    'student_capability' => $student_capability->id,
                                    'student_grade' => $student_grade->id,
                                ]) }}" anim="ripple" class="btn tbr_btn tbr_btn-secondary {{ $student_capability->status == 'changed' ? 'tbr_print_action' : 'tbr_print_action tbr_active' }} d-inline-flex mr-3 p-2" target="_blank">
                                    <svg id="Group_6797" data-name="Group 6797" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
                                        <rect id="Rectangle_2968" data-name="Rectangle 2968" width="24" height="24" fill="none" />
                                        <path id="Path_983" data-name="Path 983" d="M16,17v4a1,1,0,0,1-1,1H9a1,1,0,0,1-1-1V17H5a2,2,0,0,1-2-2V8A2,2,0,0,1,5,6H19a2,2,0,0,1,2,2v7a2,2,0,0,1-2,2Zm1.5-6A1.5,1.5,0,1,0,16,9.5,1.5,1.5,0,0,0,17.5,11ZM10,14v6h4V14Z" fill="#fff" fill-rule="evenodd" />
                                        <rect id="Rectangle_2969" data-name="Rectangle 2969" width="8" height="2" rx="1" transform="translate(8 2)" fill="#fff" opacity="0.3" />
                                    </svg>
                                </a>
                                <a href="{{ route('studentCapability.download', [
                                    'student_capability' => $student_capability->id,
                                    'student_grade' => $student_grade->id,
                                ]) }}" anim="ripple" class="btn tbr_btn tbr_btn-danger {{ $student_capability->status == 'changed' ? 'tbr_print_action' : 'tbr_print_action tbr_active' }} d-inline-flex mr-3 p-2" target="_blank">
                                    <svg id="Group_6798" data-name="Group 6798" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
                                        <path class="tbr_except" id="Path_984" data-name="Path 984" d="M0,0H24V24H0Z" fill="none" fill-rule="evenodd" />
                                        <path id="Path_985" data-name="Path 985" d="M5.747,13.043A6,6,0,1,1,14.811,6.5H17.25a3.75,3.75,0,0,1,0,7.5h-9A3.736,3.736,0,0,1,5.747,13.043Z" fill="#fff" fill-rule="evenodd" opacity="0.3" />
                                        <path id="Path_986" data-name="Path 986" d="M11.129,15.734V17.69H9.121a.5.5,0,0,0-.5.5v1.023a.5.5,0,0,0,.5.5h2.008V21.67a.5.5,0,0,0,.823.382l3.506-2.968a.5.5,0,0,0,0-.763l-3.506-2.968a.5.5,0,0,0-.823.382Z" transform="translate(30.621 6.702) rotate(90)" fill="#fff" />
                                    </svg>
                                </a>
                                @if ($student_capability->status == 'disapprove')
                                    <a id="tbr_btn_approve" onclick="showModalHelp('#modalPublish')" anim="ripple" class="btn tbr_btn tbr_btn-success tbr_disabled d-inline-flex py-2 px-3">
                                        <svg id="Group_7221" data-name="Group 7221" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
                                            <path class="tbr_except" id="Path_1033" data-name="Path 1033" d="M0,0H24V24H0Z" fill="none" fill-rule="evenodd" />
                                            <path id="Path_1034" data-name="Path 1034" d="M9.262,16.648a1,1,0,1,1-1.524-1.3l8.5-10a1,1,0,0,1,1.426-.1l4.5,4a1,1,0,0,1-1.329,1.495L17.1,7.427Z" transform="translate(30 22) rotate(180)" fill="#fff" opacity="0.3" />
                                            <path id="Path_1035" data-name="Path 1035" d="M4.262,17.648a1,1,0,1,1-1.524-1.3l8.5-10a1,1,0,0,1,1.426-.1l4.5,4a1,1,0,1,1-1.329,1.495L12.1,8.427Z" transform="translate(20 24) rotate(180)" fill="#fff" />
                                        </svg>
                                        Telah Disepakati
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                    <table id="student-capability-table" class="table tbr_table table-hover" data-plugin-options='{"searchPlaceholder": "Search"}' style="min-width: 725px;">
                        <thead>
                            <tr>
                                <th width="1%">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" id="tbr_check_all_header" class="custom-control-input tbr_check_all_header" checked>
                                        <label class="custom-control-label" for="tbr_check_all_header"></label>
                                    </div>
                                </th>
                                <th width="4%">No</th>
                                <th>Nama</th>
                                <th>Kesanggupan</th>
                                <th width="7%">Actions</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                    <form action="{{ route('studentCapability.update', [
                        'student_capability' => $student_capability->id,
                        'student_grade'      => $student_grade->id,
                        'status'             => $student_capability->status
                    ]) }}" method="POST" id="main-form">
                        @csrf
                        @method('PATCH')
                        <div class="form-group mt-4">
                            <textarea class="form-control" name="note" id="note" placeholder="Tambahkan catatan jika diperlukan" rows="4">{{ $student_capability->note }}</textarea>
                        </div>
                        @include('student-capability.partials.modal-edit-capability-item')
                        <div class="text-right mt-2">
                            <button
                                type="submit"
                                anim="ripple"
                                id="tbr_btn_create_capability"
                                class="btn tbr_btn tbr_btn-primary d-inline-flex tbr_disabled"
                            >
                                <span class="tbr_btn_text">Simpan</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @include('student-capability.partials.modal-publish')
@endsection
@section('blockfoot')
    <script src="{{ asset('porto/vendor/datatables/media/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('porto/vendor/datatables/media/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('porto/vendor/select2/js/select2.full.min.js') }}"></script>
    <script src="{{ asset('assets/js/student-capability/item-capability.js') }}"></script>
    <script src="{{ asset('assets/js/student-capability/capability-item-datatable.js') }}"></script>
    <script src="{{ asset('assets/js/student-capability/mass-create-bulk-action.js') }}"></script>
    <script src="{{ asset('assets/js/student-capability/update-ajax.js') }}"></script>
    <script src="{{ asset('assets/js/student-capability/modal.js') }}"></script>
    {{-- <script src="{{ asset('assets/js/student-capability/range.js') }}"></script> --}}
    <script>
        var url = "{{ route('studentCapability.studentCapabilityItemList', ['student_capability' => $student_capability->id,'student_grade' => $student_grade->id]) }}";
        let table = "";
        $(function() {
            table = initDatatable(url, [0, 4], callbackDT);
        });

        function callbackDT() {
            if ($(".tbr_data_check").length == 0) {
                $("table").find(".tbr_action").addClass("tbr_disabled");
                $("#tbr_btn_create_capability").removeClass("tbr_disabled");
                $("#tbr_check_all_header").prop("checked", false);
            } else {
                if ($(".tbr_data_check:checked").length != 0) {
                    $("#tbr_btn_create_capability").removeClass("tbr_disabled");
                    $("#tbr_btn_approve").removeClass("tbr_disabled");
                } else {
                    $("#tbr_btn_create_capability").addClass("tbr_disabled");
                }

                if ($(".tbr_data_check").length != $(".tbr_data_check:checked").length) {
                    $("#tbr_check_all_header").prop("checked", false);
                }

                $("table").find(".tbr_action").removeClass("tbr_disabled");
            }
        }

        const addSuccess = "{{ session()->has('add') }}";
        const addMessage = "kesanggupan berhasil dibuat";

        // Menampilkan pnotify setelah berhasil menghapus tahun ajaran
        if (addSuccess) {
            new PNotify({
                title: "Berhasil!",
                text: addMessage,
                addclass: "icon-nb",
                width: "340px",
                icon: false,
                type: "success",
                addclass: 'notification-success',
            });
        }
    </script>
    <script src="{{ asset('assets/js/student-capability/modal.js') }}"></script>
    <script src="{{ asset('assets/js/student-capability/edit-amount.js') }}"></script>
    <script src="{{ asset('assets/js/student-capability/range.js') }}"></script>
    <script src="{{ asset('assets/js/student-capability/mass-create-bulk-action.js') }}"></script>
    <script>
        $('.tbr_finance').addClass('nav-expanded');
        $('.tbr_finance__student_capability').addClass('nav-active');
    </script>
@endsection
