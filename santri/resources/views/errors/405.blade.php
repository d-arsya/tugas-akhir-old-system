@extends('errors::layout')
@section('title', __('Not Not Allowed'))
@section('message')
    <h1 class="tbr_weight-bold tbr_error_title">405</h1>
    <h2 class="tbr_error_subtitle">Not Not Allowed</h2>
    <p class="tbr_lead">Please return our homepage.</p>
    <a href="{{ url('/') }}" anim="ripple" class="btn tbr_btn tbr_btn-warning tbr_btn-lg d-inline-flex mb-4 mr-2">Go to homepage</a>
@endsection