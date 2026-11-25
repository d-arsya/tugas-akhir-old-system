@extends('errors::layout')
@section('title', __('Forbidden'))
@section('message')
    <h1 class="tbr_weight-bold tbr_error_title">403</h1>
    <h2 class="tbr_error_subtitle">Forbidden</h2>
    <p class="tbr_lead">Access to this resource on the server is denied!</p>
    <a href="{{ url('/') }}" anim="ripple" class="btn tbr_btn tbr_btn-warning tbr_btn-lg d-inline-flex mb-4 mr-2">Go to homepage</a>
@endsection