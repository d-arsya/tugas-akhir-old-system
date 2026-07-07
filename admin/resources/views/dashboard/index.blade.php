@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
    @include('dashboard.partials.page-header')
    {{-- <div class="tbr_dark_intro mb-3">
        <div class="row tbr_dashboard">
            <div class="col">
                <div class="card tbr_card mb-3">
                    <div class="card-body p-4">
                        <div class="tbr_text-default">
                            <h2 class="tbr_weight-light mb-3 mb-lg-4">
                                The dark UI available in here. That's so
                                <span class="tbr_weight-semi-bold">cool!</span>
                            </h2>
                            Jadikan diri Anda lebih optimal (terfokus) dalam mengelola data dengan fitur mode gelap.
                        </div>
                        <blockquote class="tbr_text-grey tbr_weight-italic mt-3 mb-1">
                            We need good taste to make good things. Instead of treating beauty as an airy abstraction, to be either blathered about or avoided depending on how one feels about airy abstractions, let’s try considering it as a practical question: how do you make good stuff?
                        </blockquote>
                        <div class="d-flex justify-content-md-end mt-3">
                            <button type="button" class="btn tbr_btn tbr_btn-light tbr_btn_close_intro mr-3 mb-2">Saya tidak suka</button>
                            <button type="button" class="btn tbr_btn tbr_btn-success tbr_btn_dark_intro mr-2 mb-2">😍 Ya, saya ingin coba</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div> --}}

    @include('dashboard.partials.summary-widgets')
    <div class="row py-0 mt-3 mb-3 mb-lg-2 tbr_dashboard">
        <div class="col">
            <div class="tbr_chart_heading d-flex align-items-center justify-content-start">
                <img class="mr-2" src="{{ asset('assets/svg/icons/heading_secondary_chart.svg') }}" alt="Secondary Chart">
                <div class="tbr_title">
                    <h3 class="tbr_card_title my-0">Statistik Data Santri</h3>
                </div>
            </div>
        </div>
    </div>
    <div class="row py-0 tbr_dashboard">
        <div class="col-lg-6">
            @include('dashboard.partials.line-chart')
        </div>
        <div class="col-lg-6">
            @include('dashboard.partials.pie-chart')
        </div>
    </div>
@endsection
@section('blockfoot')
    <script src="https://cdn.amcharts.com/lib/4/core.js"></script>
    <script src="https://cdn.amcharts.com/lib/4/charts.js"></script>
    <script src="https://cdn.amcharts.com/lib/4/themes/animated.js"></script>
    <script src="{{ asset('assets/js/modals.js') }}"></script>
    <script src="{{ asset('assets/js/dashboard/line-chart.js?v=').time() }}"></script>
    <script src="{{ asset('assets/js/dashboard/pie-chart.js?v=').time() }}"></script>
    <script src="{{ asset('assets/js/dashboard/intro-dark-ui.js') }}"></script>
    <script>
        $('.tbr_dashboard .nav-link').addClass('nav-active');
    </script>
@endsection