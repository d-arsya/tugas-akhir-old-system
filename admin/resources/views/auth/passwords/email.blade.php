@extends('auth.layouts.app')
@section('title')
	Forgot password
@endsection
@section('content')
	<div class="tbr_auth_title">
		Masukkan email Anda!
	</div>

	@if(session()->has('status'))
		<div class="alert tbr_alert tbr_alert-success mb-4">
			{{ session('status') }}
		</div>
	@endif

	@if (isset($_COOKIE['reset-password-throttle-end']))
		<div class="alert tbr_alert tbr_alert-danger mb-4" id="throttle-alert" data-throttle-end="{{ $_COOKIE['reset-password-throttle-end'] }}">
			Mohon menunggu setelah <span id="seconds">00</span> detik, sebelum mengirim email lagi.
		</div>
	@endif

	<form action="{{ route('password.email') }}" method="post">
		@csrf
		<div class="form-group">
			<label class="form-label mb-2">Alamat Email</label>
			<input
				class="form-control @error('email') is-invalid @enderror"
				type="email"
				placeholder=""
				name="email"
				autocomplete="on"
				value="{{ old('email') }}"
				autofocus
			/>
			@error('email')
				<span class="invalid-feedback" role="alert">
					{{ $message }}
				</span>
			@enderror
		</div>

		<button type="submit" class="btn tbr_btn tbr_btn-secondary w-100 px-4" anim="ripple">
			Kirimkan saya link reset password
		</button>

		<div class="text-left">
			<p class="mt-4 mb-0">
				Anda sudah ingat?&nbsp;
				@if (Route::has('password.request'))
					<a href="{{ route('login.form') }}">
						Login Sekarang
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

				let seconds = Math.floor((distance % (1000 * 60)) / 1000);

				seconds < 10 ? $("#seconds").html(`0${seconds}`) : $("#seconds").html(seconds);

				if (distance < 0) {
					$("#throttle-alert").remove();
				}
			}, 1000);
		}
	</script>
@endpush