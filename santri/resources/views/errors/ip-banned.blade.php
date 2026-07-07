@extends('errors.layout')
@section('title', __('IP Banned'))
@section('message')
    <h1 class="tbr_weight-bold tbr_error_title tbr_error_title_banned">Oh no...</h1>
    <h2 class="tbr_error_subtitle">Your IP has been banned!</h2>
    <p class="tbr_lead">
        Your IP address has been flagged and is currently banned from viewing this site.
        Your IP address : <span class="tbr_weight-semi-bold tbr_text-danger">{{ request()->ip() }}</span>
    </p>
@endsection