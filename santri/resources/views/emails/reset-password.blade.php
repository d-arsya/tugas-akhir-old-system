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

Anda menerima email ini karena kami menerima permintaan
pengaturan ulang kata sandi untuk akun Anda.

@component('mail::button', ['url' => route('password.reset', ['token' => $token, 'email' => $user->email])])
Reset Password
@endcomponent

Tautan pengaturan ulang kata sandi ini akan kedaluwarsa kurang dari
{{ config('auth.passwords.students.expire') }} menit. Apabila kamu tidak jadi atau membatalkan pengaturan
ulang kata sandi, tidak ada tindakan lebih lanjut yang diperlukan.

Salam Kami,<br>
{{ $setting_school->name ?? config('app.name') }}

@slot('footer')
@component('mail::footer')
&copy; {{ date('Y') }} {{ $setting_school->name ?? config('app.name') }}. All Rights Reserved.
@endcomponent
@endslot

@endcomponent