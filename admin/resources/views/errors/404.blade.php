@extends('errors::layout')
@section('title', __('Not Found'))
@section('message')
    <h1 class="tbr_weight-bold tbr_error_title">404</h1>
    <h2 class="tbr_error_subtitle">Not Found</h2>
    <p class="tbr_lead">Sorry, but the page you are looking for is not found. Please, make sure you have typed the current URL.</p>
    <a href="{{ url('/') }}" anim="ripple" class="btn tbr_btn tbr_btn-warning tbr_btn-lg d-inline-flex mb-4 mr-2">Go to homepage</a>
@endsection