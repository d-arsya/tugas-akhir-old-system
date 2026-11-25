@extends('errors::layout')
@section('title', __('Unauthorized'))
@section('message')
    <h1 class="tbr_weight-bold tbr_error_title">401</h1>
    <h2 class="tbr_error_subtitle">Unauthorized</h2>
    <p class="tbr_lead">This page is not publically available. To access it please login first.</p>
    <a href="{{ url('/') }}" anim="ripple" class="btn tbr_btn tbr_btn-warning tbr_btn-lg d-inline-flex mb-4 me-2">Go to homepage</a>
@endsection