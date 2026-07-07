@extends('layouts.app')
@section('title', 'Detail Santri')
@section('blockhead')
    <link rel="stylesheet" href="{{ asset('porto/vendor/datatables/media/css/dataTables.bootstrap4.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/datatable.css') }}">
    <link rel="stylesheet" href="{{ asset('porto/vendor/summernote/summernote-bs4.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/dynamic-form.css') }}" />
@endsection
@section('content')
    @include('student.partials.edit.page-header')
    @include('student.partials.edit.alert')

    <form action="{{ route('student.update', $student_grade->id) }}" method="POST" id="main-form">
        @csrf
        @method('PATCH')
        @include('student.partials.edit.summary')
        <div class="row">
            <div class="col-lg-3">
                @include('student.partials.edit.widget-info')
            </div>
            <div class="col-lg-6">
                @include('student.partials.edit.nav-tabs')
                <div class="tab-content tbr_tab_content mb-3 mb-lg-0" id="myTabContent">
                    <div class="tab-pane fade show active" id="personal" role="tabpanel" aria-labelledby="personal-tab">
                        @include('student.partials.edit.data.personal')
                    </div>
                    <div class="tab-pane fade" id="identity" role="tabpanel" aria-labelledby="identity-tab">
                        @include('student.partials.edit.data.identity')
                    </div>
                    <div class="tab-pane fade" id="familiy" role="tabpanel" aria-labelledby="familiy-tab">
                        @include('student.partials.edit.data.family')
                    </div>
                    <div class="tab-pane fade" id="guardianTab" role="tabpanel" aria-labelledby="guardianTab-tab">
                        @include('student.partials.edit.data.guardian')
                    </div>
                    <div class="tab-pane fade tbr_inline_attachment" id="attachment" role="tabpanel" aria-labelledby="attachment-tab">
                        @include('student.partials.edit.data.attachment')
                    </div>
                    <div class="tab-pane fade" id="account" role="tabpanel" aria-labelledby="account-tab">
                        @include('student.partials.edit.data.account')
                    </div>
                </div>
            </div>
            <div class="col-lg-3">
                @include('student.partials.edit.widget-note')
                @include('student.partials.edit.widget-status')
            </div>
        </div>
    </form>

    @include('include.modal-delete')
    @include('student.partials.modals.edit-confirm-keluar')
    @include('student.partials.modals.edit-confirm-lulus')
    @include('student.partials.modals.edit-confirm-naik-kelas')
    @include('student.partials.modals.edit-confirm-tinggal-kelas')
    @include('student.partials.modals.listing-confirm-change-major')
    @include('student.partials.modals.listing-confirm-change-status')
    @include('student.partials.modals.listing-confirm-lulus')
    @include('student.partials.modals.listing-confirm-naik-kelas')
    @include('student.partials.modals.listing-confirm-tinggal-kelas')
@endsection
@section('blockfoot')
    <script src="{{ asset('assets/js/registrant/province.js') }}"></script>
    <script src="{{ asset('assets/js/registrant/regency.js') }}"></script>
    <script src="{{ asset('porto/vendor/summernote/summernote.min.js') }}"></script>
    <script src="{{ asset('porto/vendor/summernote/lang/summernote-id-ID.min.js') }}"></script>
    <script src="{{ asset('assets/js/modals.js') }}"></script>
    <script src="{{ asset('assets/js/student/summernote.js') }}"></script>
    <script src="{{ asset('assets/js/student/edit-general.js?v=').time() }}"></script>
    <script src="{{ asset('assets/js/student/edit-disease-history.js') }}"></script>
    <script src="{{ asset('assets/js/student/update.js') }}"></script>
    <script src="{{ asset('assets/js/student/level.js') }}"></script>
    <script src="{{ asset('assets/js/max-file-size.js') }}"></script>
    <script>
        $('.tbr_academic, .tbr_academic__student').addClass('nav-expanded');
        $('.tbr_academic__student_all').addClass('nav-active');
    </script>
@endsection