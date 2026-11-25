@extends('auth.layouts.app')
@section('title')
	Two Factor Verification
@endsection
@section('content')
	<div class="tbr_auth_title mb-2">
		Two factor verification
	</div>
	<p>Masukkan kode verifikasi yang Anda terima.</p>

	@if(session()->has('message'))
		<div class="alert tbr_alert tbr_alert-success mb-4">
			{{ session()->get('message') }}
		</div>
	@endif

	@if (isset($_COOKIE['two-factor-throttle-end']))
		<div class="alert tbr_alert tbr_alert-danger mb-4" id="throttle-alert" data-throttle-end="{{ $_COOKIE['two-factor-throttle-end'] }}">
			Mohon menunggu setelah <span id="seconds">00</span> detik, sebelum mengirim email lagi.
		</div>
	@endif

	<form method="POST" action="{{ route('verify.store') }}" class="mb-10">
		{{ csrf_field() }}
		<div class="form-group">
			<label class="form-label mb-2">Masukkan 6 digit kode verifikasi</label>
			<input
				class="form-control {{ $errors->has('two_factor_code') ? ' is-invalid' : '' }}"
				type="text"
				placeholder=""
				name="two_factor_code"
				autocomplete="off"
				autofocus
			/>
			@if($errors->has('two_factor_code'))
				<div class="invalid-feedback">
					{{ $errors->first('two_factor_code') }}
				</div>
			@endif
		</div>

		<button type="submit" class="btn tbr_btn tbr_btn-secondary w-100 px-4" anim="ripple">
			Submit
		</button>

		<div class="text-left">
			<p class="mt-4 mb-0">
				Tidak menerima kode verifikasi?&nbsp;
				<a href="{{ route('verify.resend') }}">
					Kirim ulang
				</a>
			</p>
		</div>
	</form>

	<form action="{{ route('logout') }}" method="POST" class="d-none" id="logout-form">
		@csrf
	</form>

	<a href="#" onclick="$('#logout-form').submit()" style="position: absolute; right: 40px; bottom: 21px">
		Log out
	</a>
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
