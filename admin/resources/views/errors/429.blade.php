@extends('errors::layout')
@section('title', __('Too Many Requests'))
@section('message')
    <h1 class="tbr_weight-bold tbr_error_title">429</h1>
    <h2 class="tbr_error_subtitle">Too Many Requests</h2>
    <p class="tbr_lead">You have sent too mant requests in a given amount of time.</p>
@endsection