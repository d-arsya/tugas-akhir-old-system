@extends('errors::new-layout')
@section('title', __('Service Unavailable'))
@section('message')
    <h1 class="fw-bolder fs-4x text-gray-700 mb-10">Service Unavailable</h1>
    <div class="row justify-content-center">
        <div class="col-xl-5 col-lg-6 col-md-8 col-sm-9 col-xs-12">
            <div class="fw-bold fs-3 text-gray-400 mb-15">
                The server is temporarily unable to service your request due to maintenance 
                downtime or capacity problems. Please try again leter.
            </div>
        </div>
    </div>
@endsection