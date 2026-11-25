@extends('errors::new-layout')
@section('title', __('Not Found'))
@section('message')
    <h1 class="fw-bolder fs-4x text-gray-700 mb-10">Not Found</h1>
    <div class="row justify-content-center">
        <div class="col-xl-5 col-lg-6 col-md-8 col-sm-9 col-xs-12">
            <div class="fw-bold fs-3 text-gray-400 mb-15">
                Sorry, but the page you are looking for is not found.
                Please, make sure you have typed the current URL.
            </div>
        </div>
    </div>
    <div class="text-center">
        <a href="{{ url('/' )}}" class="btn btn-lg btn-primary fw-bolder">Go to homepage</a>
    </div>
@endsection