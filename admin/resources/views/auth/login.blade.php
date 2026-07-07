@extends('auth.layouts.app')
@section('title')
	Login
@endsection
@section('content')
	<div class="tbr_auth_title">
		Login
	</div>

	@if (session()->has('error'))
		<div class="alert tbr_alert tbr_alert-danger mb-4">
			{{ session('error') }}
		</div>
	@endif

	@if (isset($_COOKIE['login-status']))
		<div class="alert tbr_alert tbr_alert-danger mb-4" id="throttle-alert" data-throttle-end="{{ $_COOKIE['throttle-end'] }}">
			<span>
				Anda sudah melakukan 5 kali percobaan gagal. Silakan tunggu setelah <span id="seconds">00</span>
				detik. Jika Anda mencoba login pada waktu tersebut, maka IP Anda akan di Banned.
			</span>
		</div>
	@endif

	<form action="{{ route('login') }}" method="post">
		@csrf
		<div class="form-group mb-3">
			<label class="form-label mb-2" for="email">Email</label>
			<input class="form-control @error('email') is-invalid @enderror" type="text" name="email" autocomplete="on" autofocus value="{{ old('email') }}" />
			@error('email')
				<span class="invalid-feedback" role="alert">
					{{ $message }}
				</span>
			@enderror
		</div>

		<div class="form-group mb-0">
			<label class="form-label mb-2" for="password">Password</label>
			<input class="form-control @error('password') is-invalid @enderror" type="password" name="password" autocomplete="on" />
			@error('password')
				<span class="invalid-feedback" role="alert">
					{{ $message }}
				</span>
			@enderror
		</div>

		<div class="row no-gutters align-items-center my-4">
			<div class="col-6">
				<div class="custom-control custom-checkbox">
					<input type="checkbox" class="custom-control-input" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
					<label class="custom-control-label" for="remember">Selalu ingat saya</label>
				</div>
			</div>

			<div class="col-6 text-right">
				<button type="submit" class="btn tbr_btn tbr_btn-secondary d-inline-flex px-4" anim="ripple">
					Login
				</button>
			</div>
		</div>

		<div class="text-left">
			<p class="mt-4 mb-4">
				Anda belum mempunyai akun untuk masuk? Silahkan langsung menghubungi admin.
			</p>
			<p class="mb-0">
				Anda lupa kata sandi?&nbsp;
				@if (Route::has('password.request'))
					<a href="{{ route('password.request') }}">
						Forgot Password
					</a>
				@endif
			</p>
		</div>
	</form>
@endsection
@push('script')
	<script src="https://moment.github.io/luxon/global/luxon.min.js"></script>
	<script>
		if ($("#throttle-alert").length) {
			const DateTime = luxon.DateTime;
			const throttle_end = $("#throttle-alert").data('throttle-end');
			let countDownDate = DateTime.fromSQL(throttle_end).toMillis();

			setInterval(() => {
				let now = DateTime.now().toMillis();
				let distance = countDownDate - now;

				console.log(distance);

				let minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
				let seconds = Math.floor((distance % (1000 * 60)) / 1000);

				minutes < 10 ? $("#minutes").html(`0${minutes}`) : $("#minutes").html(minutes);
				seconds < 10 ? $("#seconds").html(`0${seconds}`) : $("#seconds").html(seconds);

				if (distance < 0) {
					$("#throttle-alert").remove();
				}
			}, 1000);
		}
	</script>
@endpush