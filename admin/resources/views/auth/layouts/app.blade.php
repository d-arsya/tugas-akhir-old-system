<!doctype html>
<html class="tbr_auth_backgound" lang="{{ str_replace('_', '-', app()->getLocale()) }}">
	<head>
		<title>{{ $setting_school->name ? $setting_school->name : config('app.name') }} - @yield('title')</title>
		<meta charset="UTF-8">
        <meta name="keywords" content="" />
        <meta name="description" content="" />
        <meta name="google-site-verification" content="" />
        <meta name="msvalidate.01" content="" />
        <meta name="robots" content="">
        <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <link rel="shortcut icon" href="{{ $setting_school->favicon ? Storage::url($setting_school->favicon) : null }}" type="image/x-icon" />

		<link rel="preconnect" href="https://fonts.gstatic.com">
		<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;500;700&display=swap" rel="stylesheet">

        <link rel="stylesheet" href="{{ asset('porto/vendor/font-awesome/css/all.min.css') }}">
		<link rel="stylesheet" href="{{ asset('porto/vendor/bootstrap/css/bootstrap.min.css') }}" />
		<link rel="stylesheet" href="{{ asset('porto/vendor/animate/animate.css') }}">
		<link rel="stylesheet" href="{{ asset('porto/css/theme.css') }}" />

		<link rel="stylesheet" href="{{ asset('assets/css/app.css') }}">
		<link rel="stylesheet" href="{{ asset('assets/css/form.css') }}">
		<link rel="stylesheet" href="{{ asset('assets/css/auth.css') }}">

		@stack('style')

		<script src="{{ asset('porto/vendor/modernizr/modernizr.js') }}"></script>
	</head>
	<body>
        <script src="{{ asset('assets/js/theme.js') }}"></script>

		<section class="body-sign">
			<div class="center-sign">
				<div class="panel card-sign">
					<div class="card-body">
						<div class="row no-gutters">
							<div class="col-md-6 d-flex">
								<div class="tbr_login_aside">
									<div class="text-left">
										<h2 class="tbr_weight-medium">Administrator</h2>
									</div>
									<p>CMS ini bertujuan sebagai pengelolaan Sistem Pondok Pesantren pada pondok ROJA.</p>
								</div>
							</div>
							<div class="col-md-6 d-flex">
								<div class="tbr_login_form">
									<div class="tbr_login_form_auto">
										@yield('content')
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</section>

		<script src="{{ asset('porto/vendor/jquery/jquery.js') }}"></script>
		<script src="{{ asset('porto/vendor/jquery-browser-mobile/jquery.browser.mobile.js') }}"></script>
		<script src="{{ asset('porto/vendor/popper/umd/popper.min.js') }}"></script>
		<script src="{{ asset('porto/vendor/bootstrap/js/bootstrap.min.js') }}"></script>
		<script src="{{ asset('porto/vendor/nprogress/nprogress.js') }}"></script>

		@stack('script')

		<script src="{{ asset('porto/js/theme.js') }}"></script>
		<script src="{{ asset('porto/js/theme.init.js') }}"></script>

		<script src="{{ asset('assets/js/app.js') }}"></script>
		<script>
			NProgress.start();
			window.onload = function () { NProgress.done(); }
		</script>
	</body>
</html>