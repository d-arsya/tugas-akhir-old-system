@component('mail::layout')

@slot('header')
@component('mail::header', ['url' => config('app.url')])
@if ($setting_school->logo == null)
    {{ config('app.name') }}
@else
    <img src="{{ config('app.url') . Storage::url($setting_school->logo) }}" alt="{{ config('app.name') }}">
@endif
@endcomponent
@endslot

# Hallo, {{ $user->name }}

Akun anda telah didaftarkan sebagai merchant. Silahkan masukkan nomor merchant dan password di bawah ini untuk login.

<p style="text-align: center">
    <span style="font-weight: 700; font-size: 24px;">{{ $user->unique_number }}</span>
</p>

<p style="text-align: center">
    <span style="font-weight: 700; font-size: 24px;">{{ $generatedPassword }}</span>
</p>

Salam Kami,<br>
{{ $setting_school->name ?? config('app.name') }}

@slot('footer')
@component('mail::footer')
&copy; {{ date('Y') }} {{ $setting_school->name ?? config('app.name') }}. All Rights Reserved.
@endcomponent
@endslot

@endcomponent