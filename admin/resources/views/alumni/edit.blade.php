@extends('layouts.app')
@section('title', 'Detail Alumni')
@section('blockhead')
    <link rel="stylesheet" href="{{ asset('porto/vendor/datatables/media/css/dataTables.bootstrap4.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/datatable.css') }}">
    <link rel="stylesheet" href="{{ asset('porto/vendor/summernote/summernote-bs4.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/dynamic-form.css') }}" />
@endsection
@section('content')
    @include('alumni.partials.edit.page-header')

    <form action="{{ route('alumni.update', $alumni->id) }}" method="POST" id="main-form">
        @csrf
        @method('PATCH')
        <div class="row">
            <div class="col-lg-3">
                @include('alumni.partials.edit.widget-info')
            </div>
            <div class="col-lg-6">
                @include('alumni.partials.edit.nav-tabs')
                <div class="tab-content tbr_tab_content mb-3 mb-lg-0" id="myTabContent">
                    <div class="tab-pane fade show active" id="alumni" role="tabpanel" aria-labelledby="alumni-tab">
                        @include('alumni.partials.edit.data.alumni')
                    </div>
                    <div class="tab-pane fade" id="personal" role="tabpanel" aria-labelledby="personal-tab">
                        @include('alumni.partials.edit.data.personal')
                    </div>
                    <div class="tab-pane fade" id="identity" role="tabpanel" aria-labelledby="identity-tab">
                        @include('alumni.partials.edit.data.identity')
                    </div>
                    <div class="tab-pane fade" id="familiy" role="tabpanel" aria-labelledby="familiy-tab">
                        @include('alumni.partials.edit.data.family')
                    </div>
                    <div class="tab-pane fade" id="guardianTab" role="tabpanel" aria-labelledby="guardianTab-tab">
                        @include('alumni.partials.edit.data.guardian')
                    </div>
                    <div class="tab-pane fade tbr_inline_attachment" id="attachment" role="tabpanel" aria-labelledby="attachment-tab">
                        @include('alumni.partials.edit.data.attachment')
                    </div>
                </div>
            </div>
            <div class="col-lg-3">
                @include('alumni.partials.edit.widget-status')
            </div>
        </div>
    </form>
@endsection
@section('blockfoot')
    <script src="{{ asset('assets/js/registrant/province.js') }}"></script>
    <script src="{{ asset('assets/js/registrant/regency.js') }}"></script>
    <script src="{{ asset('porto/vendor/summernote/summernote.min.js') }}"></script>
    <script src="{{ asset('porto/vendor/summernote/lang/summernote-id-ID.min.js') }}"></script>
    <script src="{{ asset('assets/js/modals.js') }}"></script>
    <script src="{{ asset('assets/js/registrant/summernote.js') }}"></script>
    <script src="{{ asset('assets/js/alumni/edit-general.js') }}"></script>
    <script src="{{ asset('assets/js/alumni/edit-disease-history.js') }}"></script>
    <script src="{{ asset('assets/js/alumni/update.js') }}"></script>
    <script src="{{ asset('assets/js/input-number-strict.js') }}"></script>
    <script src="{{ asset('assets/js/max-file-size.js') }}"></script>
    <script>
        $('.tbr_academic, .tbr_academic__alumni').addClass('nav-expanded');
        $('.tbr_academic__alumni_all').addClass('nav-active');
    </script>
@endsection