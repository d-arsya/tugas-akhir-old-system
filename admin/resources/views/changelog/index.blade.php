<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="UTF-8">
        <meta name="keywords" content="" />
        <meta name="description" content="" />
        <meta name="google-site-verification" content="" />
        <meta name="msvalidate.01" content="" />
        <meta name="robots" content="">
        <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />
        <link rel="shortcut icon" href="" type="image/x-icon" />
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <link rel="stylesheet" href="{{ asset('porto/vendor/simple-line-icons/css/simple-line-icons.css') }}">
        <link rel="stylesheet" href="{{ asset('porto/vendor/bootstrap/css/bootstrap.min.css') }}" />
        <link rel="stylesheet" href="{{ asset('assets/css/changelog.css') }}" />

        <script src="{{ asset('porto/vendor/modernizr/modernizr.js') }}"></script>
    </head>
    <body>

        <div class="tbr_version_container">
            <div class="tbr_version_wrap">
                <div class="accordion" id="accVersion">
                    @include('changelog.versions.1-6-1')
                    @include('changelog.versions.1-6-0')
                    @include('changelog.versions.1-5-0')
                    @include('changelog.versions.1-4-0')
                    @include('changelog.versions.1-3-6')
                    @include('changelog.versions.1-3-5')
                    @include('changelog.versions.1-3-4')
                    @include('changelog.versions.1-3-3')
                    @include('changelog.versions.1-3-2')
                    @include('changelog.versions.1-3-1')
                    @include('changelog.versions.1-3-0')
                    @include('changelog.versions.1-2-5')
                    @include('changelog.versions.1-2-4')
                    @include('changelog.versions.1-2-3')
                    @include('changelog.versions.1-2-2')
                    @include('changelog.versions.1-2-1')
                    @include('changelog.versions.1-2-0')
                    @include('changelog.versions.1-1-5')
                    @include('changelog.versions.1-1-4')
                    @include('changelog.versions.1-1-3')
                    @include('changelog.versions.1-1-2')
                    @include('changelog.versions.1-1-1')
                    @include('changelog.versions.1-1-0')
                    @include('changelog.versions.1-0-0')

                </div>
            </div>
            <div class="tbr_version_widget">
                <div class="tbr_version_widget__title tbr_weight-bold">
                    Color Informations
                </div>
                <ul>
                    <li class="tbr_success">Menambahkan fitur atau module baru.</li>
                    <li class="tbr_warning">Menambahkan atau merubah fungsi.</li>
                    <li class="tbr_primary">Perubahan atau peningkatan user interface.</li>
                    <li class="tbr_danger">Penambahan atau perubahan tabel di dalam database.</li>
                    <li class="tbr_chocolate">Bersifat private dari pihak developer.</li>
                </ul>
            </div>
        </div>

        <script src="{{ asset('porto/vendor/jquery/jquery.js') }}"></script>
        <script src="{{ asset('porto/vendor/popper/umd/popper.min.js') }}"></script>
        <script src="{{ asset('porto/vendor/bootstrap/js/bootstrap.min.js') }}"></script>
    </body>
</html>