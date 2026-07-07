@component('mail::layout')

@slot('header')
@component('mail::header', ['url' => config('app.url')])
@if ($setting_school->logo)
<img src="{{ config('app.url') . Storage::url($setting_school->logo) }}" alt="{{ $setting_school->name }}">
@else
<p>{{ config('app.name') }}</p>
@endif
@endcomponent
@endslot

# Hallo

Database Anda telah dibackup pada tanggal {{ formatDate(now(), 'd F Y \j\a\m H:i') }}.
Silakan download file sql yang tersedia!

Salam Kami,<br>
{{ $setting_school->name ?? config('app.name') }}

@slot('footer')
@component('mail::footer')
&copy; {{ date('Y') }} {{ $setting_school->name ?? config('app.name') }}. All Rights Reserved.
@endcomponent
@endslot

@endcomponent