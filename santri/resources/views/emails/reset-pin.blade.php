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
pengaturan ulang pin untuk akun Anda.

@component('mail::button', ['url' => route('ewallet.showResetPinForm', ['token' => $token])])
Reset Pin
@endcomponent

Tautan pengaturan ulang pin ini akan kedaluwarsa kurang dari
60 menit. Apabila kamu tidak jadi atau membatalkan pengaturan
ulang pin, tidak ada tindakan lebih lanjut yang diperlukan.

Salam Kami,<br>
{{ $setting_school->name ?? config('app.name') }}

@slot('footer')
@component('mail::footer')
&copy; {{ date('Y') }} {{ $setting_school->name ?? config('app.name') }}. All Rights Reserved.
@endcomponent
@endslot

@endcomponent