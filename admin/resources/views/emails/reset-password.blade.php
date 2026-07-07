@component('mail::layout')

@slot('header')
@component('mail::header', ['url' => config('app.url')])
@if ($setting->logo == null)
    {{ config('app.name') }}
@else
    <img src="{{ config('app.url') . Storage::url($setting->logo) }}" alt="{{ config('app.name') }}">
@endif
@endcomponent
@endslot

# Hallo, {{ $user->name }}

Anda menerima email ini karena kami menerima permintaan
pengaturan ulang kata sandi untuk akun Anda.

@component('mail::button', ['url' => route('password.reset', ['token' => $token, 'email' => $email])])
Reset Password
@endcomponent

Tautan pengaturan ulang kata sandi ini akan kedaluwarsa kurang dari
{{ config('auth.passwords.users.expire') }} menit. Apabila Anda tidak jadi atau membatalkan pengaturan
ulang kata sandi, tidak ada tindakan lebih lanjut yang diperlukan.

Salam Kami,<br>
{{ $setting_school->name ?? config('app.name') }}

@slot('footer')
@component('mail::footer')
&copy; {{ date('Y') }} {{ $setting_school->name ?? config('app.name') }}. All Rights Reserved.
@endcomponent
@endslot

@endcomponent