<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
	<head>
        <title>{{ $setting_school->name ?? config('app.name') }} - @yield('title')</title>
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
        <link rel="stylesheet" href="{{ asset('vendor/select2/css/select2.css') }}" />
        <link rel="stylesheet" href="{{ asset('vendor/select2-bootstrap-theme/select2-bootstrap.min.css') }}" />
        <link rel="stylesheet" href="{{ asset('vendor/bootstrap-datepicker/css/bootstrap-datepicker3.css') }}" />
        <link rel="stylesheet" href="{{ asset('vendor/nprogress/nprogress.css') }}">
        <link rel="stylesheet" href="{{ asset('vendor/pnotify/pnotify.custom.css') }}" />
        @yield('blockhead')
        <link rel="stylesheet" href="{{ asset('assets/css/app.css') }}">
        <link rel="stylesheet" href="{{ asset('assets/css/form.css') }}">
        <link rel="stylesheet" href="{{ asset('assets/css/select2.css') }}">
        <link rel="stylesheet" href="{{ asset('assets/css/wizard.css') }}">
        <link rel="stylesheet" href="{{ asset('assets/css/datepicker.css') }}">
        <link rel="stylesheet" href="{{ asset('assets/css/summernote.css') }}">

		<script src="{{ asset('vendor/modernizr/modernizr.js') }}"></script>
    </head>
    <body>

        @include('layouts.header')
        <main class="tbr_main @yield('workspace')">
            @yield('content')
        </main>
        @include('layouts.footer')
        @include('partials.back-to-top')
        {{-- <div class="tbr_page_loader">
            <div class="tbr_loader_wrap">
                <img src="{{ asset('assets/svg/etc/Logo.svg') }}" alt="{{ config('app.name', 'App') }}">
                <div class="tbr_prograss_track"></div>
                <div class="tbr_progress_bar"></div>
            </div>
        </div> --}}

        <script src="{{ asset('vendor/jquery/jquery.js') }}"></script>
        <script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
        <script src="{{ asset('vendor/popper/umd/popper.min.js') }}"></script>
        <script src="{{ asset('vendor/jquery-browser-mobile/jquery.browser.mobile.js') }}"></script>
        <script src="{{ asset('vendor/common/common.js') }}"></script>
        <script src="{{ asset('vendor/select2/js/select2.js') }}"></script>
        <script src="{{ asset('vendor/bootstrap-datepicker/js/bootstrap-datepicker.js') }}"></script>
        <script src="{{ asset('vendor/bootstrap-datepicker/locales/bootstrap-datepicker.id.min.js') }}"></script>
        <script src="{{ asset('vendor/nprogress/nprogress.js') }}"></script>
        <script src="{{ asset('vendor/pnotify/pnotify.custom.js') }}"></script>
        <script src="{{ asset('assets/js/input-number-strict.js') }}"></script>
        @yield('blockfoot')
        <script src="{{ asset('assets/js/app.js') }}"></script>
        <script src="{{ asset('assets/js/setting-ajax.js') }}"></script>
        <script src="{{ asset('assets/js/responsive-sidebar.js') }}"></script>
        {{-- <script>
            $(function(){
                NProgress.configure({
                    parent: '.tbr_progress_bar',
                    showSpinner: false
                });
                NProgress.start();
                window.onload = function () {
                    NProgress.done();
                    $(".tbr_page_loader").fadeOut("slow")
                }
            });
		</script> --}}
        <script>
            /**
             * Inisiasi dropdown dompet digital
            */
            var isEwalletOpen = $(".parent-ewallet").hasClass('active');
            $(".parent-ewallet").on('click', function(e){
                e.preventDefault();
                $('.item-ewallet').each(function(i,value){
                       isEwalletOpen ? $(value).addClass('d-none') : $(value).removeClass('d-none');
                
                });
                isEwalletOpen = !isEwalletOpen;
                isEwalletOpen ? $(this).addClass('active') : $(this).removeClass('active') 
            });
        </script>
    </body>
</html>