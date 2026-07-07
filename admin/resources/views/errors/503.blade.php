@extends('errors::layout')
@section('title', __('Internal Server Error'))
@section('message')
    <h1 class="tbr_weight-bold tbr_error_title">503</h1>
    <h2 class="tbr_error_subtitle">Service Unavailable</h2>
    <p class="tbr_lead">The server is temporarily unable to service your request due to maintenance downtime or capacity problems. Please try again leter.</p>
@endsection