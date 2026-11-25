@extends('errors::layout')
@section('title', __('Internal Server Error'))
@section('message')
    <h1 class="tbr_weight-bold tbr_error_title">500</h1>
    <h2 class="tbr_error_subtitle">Internal Server Error</h2>
    <p class="tbr_lead">Try to refresh this page or feel free to contact us if the problem persists.</p>
@endsection