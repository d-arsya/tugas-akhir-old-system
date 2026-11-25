<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
	<head>
        <title>{{ $setting_school->name }} - @yield('title')</title>
		<meta charset="UTF-8">
        <meta name="keywords" content="" />
        <meta name="description" content="" />
        <meta name="google-site-verification" content="" />
        <meta name="msvalidate.01" content="" />
        <meta name="robots" content="">
        <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <link rel="shortcut icon" href="{{ $setting_school->favicon ? config('app.admin_url') . Storage::url($setting_school->favicon) : '' }}" type="image/x-icon" />

        <link rel="stylesheet" href="{{ asset('vendor/simple-line-icons/css/simple-line-icons.css') }}">
        <link rel="stylesheet" href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}" />
        <link rel="stylesheet" href="{{ asset('vendor/animate/animate.css') }}">
        <link rel="stylesheet" href="{{ asset('assets/css/app.css') }}">
        <link rel="stylesheet" href="{{ asset('assets/css/error.css') }}">

		<script src="{{ asset('vendor/modernizr/modernizr.js') }}"></script>
    </head>
    <body>

        <main>
            <section class="tbr_section_error">
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-xl-7 col-lg-8 col-md-10 col-12">
                            <div class="text-center">
                                @if ($setting_school->logo)
                                    <a href="{{ url('/') }}">
                                        <img class="img-fluid" src="{{ config('app.admin_url') . Storage::url($setting_school->logo) }}" alt="{{ $setting_school->name }}">
                                    </a>
                                @else
                                    <h1>{{ config('app.name', 'App') }}</h1>
                                @endif
                                @yield('message')
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </main>

        <script src="{{ asset('vendor/jquery/jquery.js') }}"></script>
        <script src="{{ asset('assets/js/app.js') }}"></script>
    </body>
</html>