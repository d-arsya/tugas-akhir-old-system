@extends('layouts.app')
@section('title', 'Detail PSB')
@section('blockhead')
    <link rel="stylesheet" href="{{ asset('porto/vendor/datatables/media/css/dataTables.bootstrap4.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/datatable.css') }}">
    <link rel="stylesheet" href="{{ asset('porto/vendor/summernote/summernote-bs4.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/dynamic-form.css') }}" />
@endsection
@section('content')
    @include('registrant.partials.edit.page-header')
    @include('registrant.partials.edit.alert', ['data' => $registrant])

    <form action="{{ route('registrant.update', $registrant->id) }}" method="POST" autocomplete="off" id="main-form">
        @csrf
        @method('PATCH')
        <div class="row">
            <div class="col-lg-3">
                @include('registrant.partials.edit.widget-info')
            </div>
            <div class="col-lg-6">
                @include('registrant.partials.edit.nav-tabs')
                <div class="tab-content tbr_tab_content mb-3 mb-lg-0" id="myTabContent">
                    <div class="tab-pane fade show active" id="personal" role="tabpanel" aria-labelledby="personal-tab">
                        @include('registrant.partials.edit.data.personal')
                    </div>
                    <div class="tab-pane fade" id="identity" role="tabpanel" aria-labelledby="identity-tab">
                        @include('registrant.partials.edit.data.identity')
                    </div>
                    <div class="tab-pane fade" id="familiy" role="tabpanel" aria-labelledby="familiy-tab">
                        @include('registrant.partials.edit.data.family')
                    </div>
                    <div class="tab-pane fade" id="guardianTab" role="tabpanel" aria-labelledby="guardianTab-tab">
                        @include('registrant.partials.edit.data.guardian')
                    </div>
                    <div class="tab-pane fade tbr_inline_attachment" id="attachment" role="tabpanel" aria-labelledby="attachment-tab">
                        @include('registrant.partials.edit.data.attachment')
                    </div>
                    <div class="tab-pane fade" id="account" role="tabpanel" aria-labelledby="account-tab">
                        @include('registrant.partials.edit.data.account')
                    </div>
                </div>
            </div>
            <div class="col-lg-3">
                @include('registrant.partials.edit.widget-status')
            </div>
        </div>
    </form>

    @include('registrant.partials.edit.modals.accepted')
    @include('registrant.partials.edit.modals.rejected')
    @include('registrant.partials.edit.modals.reserved')
    @include('registrant.partials.edit.modals.waiting')
    @include('registrant.partials.edit.modals.test-regular')
    @include('registrant.partials.edit.modals.test-indent')
    @include('registrant.partials.edit.modals.data-validation')
@endsection
@section('blockfoot')
    <script src="{{ asset('assets/js/registrant/province.js') }}"></script>
    <script src="{{ asset('assets/js/registrant/regency.js') }}"></script>
    <script src="{{ asset('porto/vendor/summernote/summernote.min.js') }}"></script>
    <script src="{{ asset('porto/vendor/summernote/lang/summernote-id-ID.min.js') }}"></script>
    <script src="{{ asset('assets/js/modals.js') }}"></script>
    <script src="{{ asset('assets/js/registrant/summernote.js') }}"></script>
    <script src="{{ asset('assets/js/registrant/edit-general.js') }}"></script>
    <script src="{{ asset('assets/js/registrant/edit-disease-history.js') }}"></script>
    <script src="{{ asset('assets/js/registrant/custom-ajax.js') }}"></script>
    <script src="{{ asset('assets/js/registrant/update.js') }}"></script>
    <script src="{{ asset('assets/js/max-file-size.js') }}"></script>
    <script>
        $('.tbr_academic, .tbr_academic__registrant').addClass('nav-expanded');
        $('.tbr_academic__registrant_all').addClass('nav-active');
    </script>
@endsection
