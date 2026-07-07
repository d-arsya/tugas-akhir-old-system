<style>
	.tbr_block_code {
		background-color: #eeeeee;
		width: 200px;
		padding: 14px 20px;
		font-weight: 500;
		letter-spacing: 4px;
		color: #3d4852;
		margin-top: 30px;
		margin-right: auto;
		margin-bottom: 30px;
		margin-left: auto;
		border-radius: 8px;
		text-align: center;
		font-size: 130%;
	}
</style>

@component('mail::layout')

@slot('header')
@component('mail::header', ['url' => config('app.url')])
@if ($setting_school->logo)
<img src="{{ config('app.admin_url') . Storage::url($setting_school->logo) }}" alt="{{ $setting_school->name }}">
@else
{{ config('app.name') }}
@endif
@endcomponent
@endslot

# Hallo, {{ $user->studentGrades()->firstWhere('grade_status', 'active')->fullname }}

Demi keamanan pada akun kamu, kami menyediakan fasilitas two factor
authentication. Untuk melanjutkan masuk ke aplikasi, silakan salin
dan inputkan kode di bawah ini.

<div class="tbr_block_code">
	{{ $code }}
</div>

Tautan two factor authentication ini akan kedaluwarsa kurang dari
{{ config('auth.two_factor_expired') }} menit. Apabila kamu tidak ingin atau membatalkan masuk ke
aplikasi, maka tidak ada tindakan lebih lanjut yang diperlukan.

Salam Kami,<br>
{{ $setting_school->name ?? config('app.name') }}

@slot('footer')
@component('mail::footer')
&copy; {{ date('Y') }} {{ $setting_school->name ?? config('app.name') }}. All Rights Reserved.
@endcomponent
@endslot

@endcomponent