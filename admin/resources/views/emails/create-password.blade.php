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

Anda telah didaftarkan sebagai {{ Str::lower($user->role) }} pada sistem {{ $setting_school->name ?? config('app.name') }}.
Agar dapat login untuk pertama kalinya, silakan buat password terlebih
dahulu melalui tombol di bawah ini.

@component('mail::button', ['url' => $url])
Buat Password
@endcomponent

Apabila tidak menginginkan menjadi {{ Str::lower($user->role) }} pada sistem kami,
tidak ada tindakan lebih lanjut yang diperlukan.

Salam Kami,<br>
{{ $setting_school->name ?? config('app.name') }}

@slot('footer')
@component('mail::footer')
&copy; {{ date('Y') }} {{ $setting_school->name ?? config('app.name') }}. All Rights Reserved.
@endcomponent
@endslot

@endcomponent