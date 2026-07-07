@component('mail::layout')

<style>
    .header {
        background-image: url("{{ asset('assets/images/ewallet-mail-bg.png') }}");
        background-position: center;
        background-repeat: no-repeat;
    }

    @media (max-width: 640px) {
        .header {
            background-image: url("{{ asset('assets/images/ewallet-mail-bg.png') }}");
            background-size: cover;
            background-repeat: no-repeat;
        }
    }
</style>

@slot('header')
    @component('mail::header', ['url' => config('app.url')])
        @if ($setting_school->logo)
            <img class="tbr_logo" src="{{ config('app.url') . Storage::url($setting_school->logo) }}" alt="{{ $setting_school->name }}">
        @else
            <p>{{ config('app.name') }}</p>
        @endif
    @endcomponent
@endslot

<div class="tbr_header_container">
    <h1 style="align-items: center; margin-right: 10px;">{{ $transaction->type == 'income' ? 'Isi Saldo' : 'Tarik Saldo' }} Berhasil</h1>
    {{-- <img src="https://admin.roja.tbrdev.my.id/assets/images/ewallet-check-mail.png" /> --}}
</div>

<span class="tbr_header_text">Halo {{ $transaction->ewallet->ewalletable_type == 'App\Models\Student' ?
    ($transaction->ewallet->ewalletable->studentGrades()->firstwhere('grade_status', 'active')->fullname
    ?? $transaction->ewallet->ewallet_user_name) :
    $transaction->ewallet->ewalletable->name }},</span><br>
<span class="tbr_header_text">Berikut kami informasikan detail akun beserta pembayarannya:</span>

<br>

<div class="tbr_custom_container">
    <table class="tbr_table">
        <tr>
            <td>Total pembayaran</td>
            <td>{{ rupiah($transaction->total_amount) ?? '-' }}</td>
        </tr>
        <tr>
            <td>Payment method</td>
            <td>{{ $transaction->payment_method ?? '-' }}</td>
        </tr>
        <tr>
            <td>{{ $transaction->type == 'income' ? 'Nama penerima' : 'Nama Kasir E-Wallet' }}</td>
            <td>{{ $transaction->payment_on_behalf_of ?? '-' }}</td>
        </tr>
    </table>
</div>

<p class="tbr_separator_text">Detail Transaksi</p>

<div class="tbr_custom_container">
    <table class="tbr_table">
        <tr>
            <td>Transaksi ID</td>
            <td>{{ $transaction->code ?? '-' }}</td>
        </tr>
        <tr>
            <td>Nama transaksi</td>
            <td>{{ $transaction->name ?? '-' }}</td>
        </tr>
        <tr>
            <td>Tanggal transaksi</td>
            <td>{{ formatFromTo($transaction->created_at, 'Y-m-d H:i:s', 'd M Y \j\a\m H:i') ?? '-' }}</td>
        </tr>
    </table>
</div>

<p class="tbr_disclaimer_text">Jika ada pertanyaan terkait transaksi ini, silakan langsung<br> menghubungi bagian
    pembayaran Pondok ROJA.</p>

@slot('footer')
@component('mail::footer')
&copy; {{ date('Y') }} {{ $setting_school->name ?? config('app.name') }}. All Rights Reserved.
@endcomponent
@endslot

@endcomponent
