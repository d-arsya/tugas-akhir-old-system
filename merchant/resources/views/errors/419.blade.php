@extends('errors::layout')
@section('title', __('Page Expired'))
@section('message')
    <h1 class="tbr_weight-bold tbr_error_title">419</h1>
    <h2 class="tbr_error_subtitle">Page Expired</h2>
    <p class="tbr_lead">Sorry, your session has expired. Please refresh and try again.</p>
    <a href="{{ url('/') }}" anim="ripple" class="btn tbr_btn tbr_btn-warning tbr_btn-lg d-inline-flex mb-4 me-2">Go to homepage</a>
@endsection