@extends('auth.layouts.app')
@push('style')
    <style>
        html .strength {
            height: 20px;
            width: 100%;
            background: #ccc;
            margin-top: 10px;
            margin-bottom: 10px;
            border-radius: 4px;
            overflow: hidden;
            transition: height 0.3s;
        }

        html .strength span {
            width: 0px;
            height: 20px;
            display: block;
            transition: width 0.3s;
            text-align: center;
            color: white;
        }
    </style>
@endpush

@section('title')
	Buat password baru
@endsection
@section('content')
	<div class="tbr_auth_title mb-2">
		Buat password baru
	</div>
	<p>Anda telah didaftarkan sebagai admin pada sistem kami. Silakan atur password untuk masuk ke aplikasi.</p>

	@if(session()->has('status'))
		<div class="alert tbr_alert tbr_alert-success mb-4">
			{{ session('status') }}
		</div>
	@endif

	@error('weak_password')
		@if ($errors->count() == 1)
			<div class="alert tbr_alert tbr_alert-danger mb-4">
				{{ $message }}
			</div>
		@endif
	@enderror

	<form action="{{ route('password.create') }}" method="post">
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
		<div id="password-strength" class="strength d-none"><span></span></div>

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
		<div class="fv-row mb-10" id="week-password-checkbox">
        </div>

		<button type="submit" class="btn tbr_btn tbr_btn-secondary w-100 px-4" anim="ripple">
			Simpan dan masuk ke aplikasi
		</button>
	</form>
@endsection
@push('script')
    <script src="{{ asset('porto/vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('assets/js/auth-password-meter.js') }}"></script>
@endpush