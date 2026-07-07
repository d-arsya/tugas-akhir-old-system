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
<img src="{{ config('app.url') . Storage::url($setting_school->logo) }}" alt="{{ $setting_school->name }}">
@else
{{ config('app.name') }}
@endif
@endcomponent
@endslot

# Hallo, {{ $user->fullname }}

Kamu berhasil melakukan pendaftaran santri baru. Barikut kami
lampirkan password untuk masuk aplikasi guna mendapatkan
informasi penerimaan.

<div class="tbr_block_code">
	{{ $password }}
</div>

@component('mail::button', ['url' => config('app.registrant_url') . '/login'])
Login Sekarang
@endcomponent

Pastikan password di atas yang mengetahui hanya kamu saja.
Apabila kamu tidak jadi atau membatalkan pendaftaran di {{ $setting_school->name ?? config('app.name') }},
maka tidak ada tindakan lebih lanjut yang diperlukan.

Salam Kami,<br>
{{ $setting_school->name ?? config('app.name') }}

@slot('footer')
@component('mail::footer')
&copy; {{ date('Y') }} {{ $setting_school->name ?? config('app.name') }}. All Rights Reserved.
@endcomponent
@endslot

@endcomponent