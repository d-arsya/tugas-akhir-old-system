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

# Hallo, {{ $data->fullname }}

Kami menginformasikan bahwa data yang kamu inputkan tidak valid
atau tidak benar. Silakan cek data apa saja yang perlu diperbaiki
melalui tombol di bawah ini.

@component('mail::button', ['url' => env('REGISTRANT_URL') . '/dashboard'])
Lihat data yang perlu diperbaiki
@endcomponent

Kalau kamu tidak jadi atau belum berminat mendaftar,
maka tidak ada tindakan lebih lanjut yang diperlukan.
Silakan abaikan pesan ini.

Salam Kami,<br>
{{ $setting_school->name ?? config('app.name') }}

@slot('footer')
@component('mail::footer')
&copy; {{ date('Y') }} {{ $setting_school->name ?? config('app.name') }}. All Rights Reserved.
@endcomponent
@endslot

@endcomponent