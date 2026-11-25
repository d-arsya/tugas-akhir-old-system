@extends('errors::new-layout')
@section('title', __('Forbidden'))
@section('message')
    <h1 class="fw-bolder fs-4x text-gray-700 mb-10">Forbidden</h1>
    <div class="fw-bold fs-3 text-gray-400 mb-15">
        Access to this resource on the server is denied!
    </div>
    <div class="text-center">
        <a href="{{ url('/' )}}" class="btn btn-lg btn-primary fw-bolder">Go to homepage</a>
    </div>
@endsection