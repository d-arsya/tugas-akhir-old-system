<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="UTF-8">
        <title>{{ config('app.name', 'App') }} - @yield('title')</title>
        <meta name="keywords" content="" />
        <meta name="description" content="" />
        <meta name="google-site-verification" content="" />
        <meta name="msvalidate.01" content="" />
        <meta name="robots" content="">
        <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />
        <link rel="shortcut icon" href="{{ $setting_school->favicon ? Storage::url($setting_school->favicon) : null }}" type="image/x-icon" />
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700" />
		<link rel="stylesheet" href="{{ asset('metronic/dist/assets/plugins/global/plugins.bundle.css') }}" type="text/css" />
		<link rel="stylesheet" href="{{ asset('metronic/dist/assets/css/style.bundle.css') }}" type="text/css" />
    </head>
    <body id="kt_body" class="bg-white">

        <div class="d-flex flex-column flex-root">
            <div
                class="d-flex flex-column flex-column-fluid bgi-position-y-bottom position-x-center bgi-no-repeat bgi-size-contain bgi-attachment-fixed"
                style="background-image: url({{ asset('metronic/dist/assets/media/illustrations/progress-hd.png') }})"
            >
                <div class="d-flex flex-column flex-column-fluid text-center p-10 py-lg-20">
                    <a href="{{ url('/' )}}" class="py-9">
                        <img alt="Logo" src="https://adam.tebardigital.com/media/svg/logos/splash-logo.svg" class="h-100px" />
                    </a>
                    <div class="pt-lg-10">
                        @yield('message')
                    </div>
                </div>
                <div class="d-flex flex-center flex-column-auto p-10">
                    <div class="d-flex align-items-center fw-bold fs-6">
                        <a href="http://tebar.co.id/" class="text-muted text-hover-primary px-2" target="_blank">PT. Tebar Digital Kreasi</a>
                    </div>
                </div>
			</div>
		</div>

        <script src="{{ asset('metronic/dist/assets/plugins/global/plugins.bundle.js') }}"></script>
		<script src="{{ asset('metronic/dist/assets/js/scripts.bundle.js') }}"></script>
    </body>
</html>