<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
	<head>
        <title>{{ config('app.name', 'App') }} - @yield('title')</title>
		<meta charset="UTF-8">
        <meta name="keywords" content="" />
        <meta name="description" content="" />
        <meta name="google-site-verification" content="" />
        <meta name="msvalidate.01" content="" />
        <meta name="robots" content="">
        <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <link rel="shortcut icon" href="{{ $setting_school->favicon ? Storage::url($setting_school->favicon) : null }}" type="image/x-icon" />

        <link rel="stylesheet" href="{{ asset('porto/vendor/simple-line-icons/css/simple-line-icons.css') }}">
        <link rel="stylesheet" href="{{ asset('porto/vendor/bootstrap/css/bootstrap.min.css') }}" />
        <link rel="stylesheet" href="{{ asset('porto/vendor/animate/animate.css') }}">
        <link rel="stylesheet" href="{{ asset('assets/css/app.css') }}">
        <link rel="stylesheet" href="{{ asset('assets/css/error.css') }}">

		<script src="{{ asset('vendor/modernizr/modernizr.js') }}"></script>
    </head>
    <body>
        <script src="{{ asset('assets/js/theme.js') }}"></script>

        <main>
            <section class="tbr_section_error">
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-xl-7 col-lg-8 col-md-10 col-12">
                            <div class="text-center">
                                <a href="{{ url('/') }}">
                                    <img src="{{ asset('assets/svg/etc/Logo.svg') }}" alt="{{ config('app.name', 'App') }}">
                                </a>
                                @yield('message')
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </main>

        <script src="{{ asset('porto/vendor/jquery/jquery.js') }}"></script>
        <script src="{{ asset('assets/js/app.js') }}"></script>
    </body>
</html>