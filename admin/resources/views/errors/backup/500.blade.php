@extends('errors::new-layout')
@section('title', __('Internal Server Error'))
@section('message')
    <h1 class="fw-bolder fs-4x text-gray-700 mb-10">Internal Server Error</h1>
    <div class="fw-bold fs-3 text-gray-400 mb-15">
        Try to refresh this page or feel free to contact us if the problem persists.
    </div>
@endsection