@extends('auth.layouts.app')
@section('title')
	Reset password
@endsection
@section('content')
	<div class="tbr_auth_title">
		Reset password
	</div>

	@if(session()->has('status'))
		<div class="alert tbr_alert tbr_alert-danger mb-4">
			<span>{{ session('status') }}</span>
		</div>
	@endif

	<form action="{{ route('password.update') }}" method="post">
		@csrf
		<input
			type="hidden"
			name="token"
			value="{{ request()->token }}"
		/>

		<div class="form-group mb-3">
			<label class="form-label" for="email">Alamat Email</label>
			<input
				class="form-control @error('email') is-invalid @enderror"
				type="email"
				placeholder=""
				name="email"
				autocomplete="off"
				value="{{ request()->query('email') }}"
				readonly
			/>
		</div>

		<div class="form-group mb-3">
			<label class="form-label" for="password">Password</label>
			<input
				class="form-control @error('password') is-invalid @enderror"
				type="password"
				placeholder=""
				name="password"
				autocomplete="off"
				autofocus
			/>
			@error('password')
				<span class="invalid-feedback" role="alert">
					{{ $message }}
				</span>
			@enderror
		</div>

		<div class="form-group mb-4">
			<label class="form-label" for="password_confirmation">Konfirmasi Password</label>
			<input
				class="form-control @error('password_confirmation') is-invalid @enderror"
				type="password"
				placeholder=""
				name="password_confirmation"
				autocomplete="off"
			/>
			@error('password')
				<span class="invalid-feedback" role="alert">
					{{ $message }}
				</span>
			@enderror
		</div>

		<button type="submit" class="btn tbr_btn tbr_btn-secondary w-100 px-4" anim="ripple">
			Simpan dan masuk ke aplikasi
		</button>
	</form>
@endsection