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

@if($user instanceof \App\Models\Student)
# Hallo, {{ $user->studentGrades()?->firstWhere('grade_status', 'active')?->fullname ?? $user->ewallet->student_name }}
@elseif ($user instanceof \App\Models\Merchant)
# Hallo, {{ $user->name }}
@endif

Anda menerima email ini karena kami menerima permintaan
pengaturan ulang pin untuk akun Anda.

@if($user instanceof \App\Models\Student)
@component('mail::button', ['url' => config('app.student_url') . '/e-wallet/pin/email/reset/' . $token])
Reset Pin
@endcomponent
@elseif ($user instanceof \App\Models\Merchant)
@component('mail::button', ['url' => config('app.merchant_url') . '/e-wallet/pin/email/reset/' . $token])
Reset Pin
@endcomponent
@endif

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