@extends('errors::new-layout')
@section('title', __('Too Many Requests'))
@section('message')
    <h1 class="fw-bolder fs-4x text-gray-700 mb-10">Too Many Requests</h1>
    <div class="fw-bold fs-3 text-gray-400 mb-15">
        You have sent too mant requests in a given amount of time.
    </div>
@endsection