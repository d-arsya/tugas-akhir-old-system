@extends('layouts.app')
@section('title', 'Data Santri - Pilih Kelas')
@section('blockhead')
    <link rel="stylesheet" href="{{ asset('porto/vendor/datatables/media/css/dataTables.bootstrap4.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/datatable.css') }}">
    <link rel="stylesheet" href="{{ asset('porto/vendor/datatables/fixedColumns.dataTables.min.css') }}">
    <style>

    </style>
@endsection
@section('content')
    @include('student-capability.partials.mass-create-page-header')
    <div class="card tbr_card tbr_cost_cycle">
        <div class="card-body">
            <div class="tbr_card_intro">
                <div class="tbr_title mb-2">
                    Santri yang dipilih
                    <span class="tbr_text-primary pl-1">({{ count(session()->get('student_grade_id', [])) }})</span>
                </div>
                <p class="mb-0">Lihat santri yang sudah dipilih
                    <a
                        class="tbr_dropdown_arrow"
                        role="button"
                        data-toggle="collapse"
                        href="#tbr_period_date_range"
                    ><img src="{{ asset('assets/svg/icons/Dropdown-Arrow.svg') }}" alt="icon"></a>
                </p>
            </div>
            <div class="collapse" id="tbr_period_date_range">
                <div class="tbr_card">
                    <div class="tbr_card-body">
                    @foreach ($student_grades as $index => $student_grade)
                        <div class="d-flex ml-2">
                            <div class="mr-4">{{ $index + 1 }}</div>
                            <div class="mr-2">{{ $student_grade->fullname }}</div>
                            <div class="mr-2">({{ $student_grade->student->nis }})</div>
                        </div>
                    @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
    @if ($special_condition)
        <div class="card tbr_card special-condition mt-4">
            <img src="{{ asset('assets/svg/icons/Exclamation-Bg.svg') }}" alt="">
            <div class="card-body">
                <div class="left-round"></div>
                <div class="d-flex">
                    <img src="{{ asset('assets/svg/icons/Exclamation.svg') }}" alt="">
                    <ul class="m-0">
                        <li>Terdeteksi item yang berbeda antara satu santri dengan santri lainya.</li>
                        <li>Sistem hanya menampilkan item yang sama-sama dimiliki oleh santri (dipilih) dan,</li>
                        <li>Menampilkan item yang sama-sama belum dimiliki santri (dipilih)</li>
                        <li>Bila item sama tapi nominal berbeda, secara default diambilkan nominal dari master.</li>
                    </ul>
                </div>
            </div>
        </div>
    @endif
    <div class="row">
        <div class="col">
            <div class="card tbr_card mt-4">
                <div class="card-body p-4">
                    <table class="table tbr_table table-hover" data-plugin-options='{"searchPlaceholder": "Search"}'>
                        <thead>
                            <tr>
                                <th width="1%">
                                    <div class="custom-control custom-checkbox">
                                        <input
                                            type="checkbox"
                                            id="tbr_check_all_header"
                                            class="custom-control-input tbr_check_all_header"
                                        >
                                        <label class="custom-control-label" for="tbr_check_all_header"></label>
                                    </div>
                                </th>
                                <th width="4%">No</th>
                                <th width="20%">Nama</th>
                                <th width="20%">Kesanggupan</th>
                                <th width="5%">Actions</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                    <form
                        @if (count(session()->get('student_grade_id', [])) > 1)
                        action="{{ route('studentCapability.massUpdate', [
                            'academic_year' => $academic_year->id,
                            'grade'         => $grade->id
                        ]) }}"
                        @else
                        action="{{ route('studentCapability.store', [
                            'student_grade' => session()->get('student_grade_id', [])[0]
                        ]) }}"
                        @endif
                        method="post"
                        class="mt-5"
                        id="main-form"
                    >
                        @csrf
                        @include('student-capability.partials.modal-edit-capability-mass-edit')
                        <textarea name="note" id="note" class="form-control mb-3" rows="3" placeholder="Tambahkan catatan jika diperlukan"></textarea>
                        <div>
                            <div class="text-right">
                                <a href="{{ route('studentCapability.capability', [
                                    'academic_year' => $academic_year->id,
                                    'grade'         => $grade->id
                                ]) }}" anim="ripple" class="btn tbr_btn tbr_btn-light d-inline-flex mr-2">
                                    Batal
                                </a>
                                <button
                                    type="button"
                                    anim="ripple"
                                    id="tbr_btn_create_capability"
                                    class="btn tbr_btn tbr_btn-primary d-inline-flex"
                                >
                                    <span class="tbr_btn_text">Simpan</span>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @include('student-capability.partials.modal-student-cost')
    @include('student-capability.partials.modal-publish-mass-create')
@endsection
@section('blockfoot')
    <script src="{{ asset('porto/vendor/datatables/media/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('porto/vendor/datatables/media/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('porto/vendor/datatables/dataTables.fixedColumns.min.js') }}"></script>
    <script src="{{ asset('assets/js/student-capability/modal.js') }}"></script>
    <script src="{{ asset('assets/js/student-capability/mass-create-datatable.js') }}"></script>
    <script src="{{ asset('assets/js/student-capability/mass-create-bulk-action.js') }}"></script>
    <script src="{{ asset('assets/js/student-capability/range.js') }}"></script>
    <script src="{{ asset('assets/js/student-capability/mass-create-ajax.js') }}"></script>
    <script>
        const url = "{{ route('studentCapability.massEditAccountList', ['academic_year' => $academic_year->id, 'grade' => $grade->label]) }}";
        let table;
        $(function() {
            table = initDatatable(url, [0, 3], callbackDt);

            $("#tbr_btn_create_capability").on("click", function () {
                showModalHelp('#modalPublish');
            });

            function callbackDt() {
                const checkboxLength = $(".tbr_data_check").length;
                const checkedCheckboxLength = $(".tbr_data_check:checked").length;

                if (checkboxLength == checkedCheckboxLength && checkboxLength != 0) {
                    $(".tbr_check_all_header").prop("checked", true);
                }
            }
        });

        $('.tbr_finance').addClass('nav-expanded');
        $('.tbr_finance__student_capability').addClass('nav-active');
    </script>
    <script src="{{ asset('assets/js/student-capability/edit-amount.js') }}"></script>
@endsection
