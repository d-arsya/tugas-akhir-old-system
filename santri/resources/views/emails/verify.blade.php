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

Kami perlu memastikan bahwa email yang kamu inputkan adalah benar.
Untuk melanjutkan pendaftaran, silakan klik tombol di bawah ini
agar akun kamu aktif.

@component('mail::button', ['url' => $url])
Verifikasi Email
@endcomponent

Tautan email verifikasi ini akan kedaluwarsa kurang dari {{ config('auth.verification.expire') }} menit.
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