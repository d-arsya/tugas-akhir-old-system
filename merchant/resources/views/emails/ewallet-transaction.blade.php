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
    <h1 style="align-items: center; margin-right: 10px;">{{ $transaction_name }}</h1>
</div>

<span class="tbr_header_text">Halo {{ $subject == 'merchant' ? $transaction->ewallet->ewalletable->merchant_name : $transaction->ewallet_belongs_name }},</span><br>
<span class="tbr_header_text">Berikut kami informasikan detail akun beserta pembayaran yang dilakukan:</span>

<br>

<div class="tbr_custom_container">
    <table class="tbr_table">
        <tr>
            <td>Total pembayaran</td>
            <td>{{ rupiah($transaction->total_items_price) ?? '-' }}</td>
        </tr>
        <tr>
            <td>Metode Pembayaran</td>
            <td>E-Wallet</td>
        </tr>
        <tr>
            <td>{{ $subject == 'merchant' ? 'Santri' : ($subject == 'student' ? 'Merchant' : 'Tidak diketahui') }}</td>
            <td>{{ $subject == 'merchant' ? $transaction->ewallet_belongs_name : ($subject == 'student' ? $transaction->ewallet->ewalletable->merchant_name : 'Tidak diketahui')  }}</td>
        </tr>
    </table>
</div>

<p class="tbr_separator_text">Detail Transaksi</p>

<div class="tbr_custom_container">
    <table class="tbr_table">
        <tr>
            <td>ID Transaksi</td>
            <td>{{ $transaction->code ?? '-' }}</td>
        </tr>
        <tr>
            <td>Tanggal Transaksi</td>
            <td>{{ $transaction->created_at->translatedFormat('d M Y \j\a\m H:i') ?? '-' }}</td>
        </tr>
        <tr>
            <td>Jenis Transaksi</td>
            <td>{{ $subject == 'merchant' ? 'Penjualan' : ($subject == 'student' ? 'Pembelian' : 'Tidak ditemukan') }}</td>
        </tr>
        <tr>
            <td>Detail Transaksi</td>
            <td></td>
            @foreach($transaction->ewalletTransactionItems as $ewalletTransactionItem)
            <tr style="background-color: #F4F4FD;">
                <td style="font-weight: 700; padding-top: 0">{{ $loop->iteration }}. {{ $ewalletTransactionItem->description }}</td>
                <td>{{ rupiah($ewalletTransactionItem->price) }}</td>
            </tr>
            @endforeach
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
