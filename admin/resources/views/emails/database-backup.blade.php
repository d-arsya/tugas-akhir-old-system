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

# Hallo, Superadmin

Database sistem {{ $setting_school->name ?? config('app.name') }}
telah dibackup pada tanggal {{ formatDate(now(), 'd F Y \j\a\m H:i') }}.
Silakan download file berekstensi sql yang tersedia.

Apabila Anda tidak ingin membackup database maka tidak ada tindakan
lebih lanjut yang diperlukan.

Salam Kami,<br>
{{ $setting_school->name ?? config('app.name') }}

@slot('footer')
@component('mail::footer')
&copy; {{ date('Y') }} {{ $setting_school->name ?? config('app.name') }}. All Rights Reserved.
@endcomponent
@endslot

@endcomponent