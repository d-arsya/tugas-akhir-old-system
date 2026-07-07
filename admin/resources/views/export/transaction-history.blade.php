<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ $transactionType }}</title>
</head>

@if ($type == 'purchase')

    <body>
        <table>
            <thead>
                <tr>
                    <th colspan="10" height="60"
                        style="background-color: #FF2D73; text-align: center; vertical-align: center; font-size: 11px; color: #FFFFFF;">
                        <b>LAPORAN RIWAYAT TRANSAKSI</b>
                        <br />
                        <b>{{ strtoupper($dateSuffix) }}, JENIS TRANSAKSI : {{ strtoupper($typeSuffix) }},
                            {{ strtoupper($statusSuffix) }}</b>
                        <br />
                        <b>JUMLAH DATA : {{ $transactions->count() }} TRANSAKSI, TOTAL TRANSAKSI :
                            {{ rupiah($transactionsTotal) }}</b>
                    </th>
                </tr>
            </thead>
            <tbody>
                <tr></tr>
                <tr>
                    <td height='30' width='8'
                        style="color: white; text-align: center; vertical-align: center; background-color: #548235;">
                        <b>NO</b>
                    </td>
                    <td height='30' width='16'
                        style="color: white; text-align: center; vertical-align: center; background-color: #548235;">
                        <b>ID
                            TRANSAKSI</b>
                    </td>
                    <td height='30' width='24'
                        style="color: white; text-align: center; vertical-align: center; background-color: #548235;">
                        <b>TANGGAL TRANSAKSI</b>
                    </td>
                    <td height='30' width='20'
                        style="color: white; text-align: center; vertical-align: center; background-color: #548235;">
                        <b>ID
                            E-WALLET SANTRI</b>
                    </td>
                    <td height='30' width='24'
                        style="color: white; text-align: center; vertical-align: center; background-color: #548235;">
                        <b>NAMA
                            SANTRI</b>
                    </td>
                    <td height='30' width='24'
                        style="color: white; text-align: center; vertical-align: center; background-color: #548235;">
                        <b>ID
                            E-WALLET MERCHANT</b>
                    </td>
                    <td height='30' width='20'
                        style="color: white; text-align: center; vertical-align: center; background-color: #548235;">
                        <b>NAMA
                            MERCHANT</b>
                    </td>
                    <td height='30' width='24'
                        style="color: white; text-align: center; vertical-align: center; background-color: #548235;">
                        <b>DESKRIPSI</b>
                    </td>
                    <td height='30' width='24'
                        style="color: white; text-align: center; vertical-align: center; background-color: #548235;">
                        <b>NOMINAL</b>
                    </td>
                    <td height='30' width='16'
                        style="color: white; text-align: center; vertical-align: center; background-color: #548235;">
                        <b>STATUS</b>
                    </td>
                </tr>
                @forelse ($transactions as $ewalletTransaction)
                    @php($items = $ewalletTransaction->ewalletTransactionItems)
                    @php($itemsCount = $items->count())
                    @php($rowSpan = $itemsCount < 1 ? 1 : $itemsCount)
                    <tr>
                        <td rowspan="{{ $rowSpan }}" style="text-align: left; vertical-align: center;">
                            {{ $loop->iteration }}</td>
                        <td rowspan="{{ $rowSpan }}" style="text-align: left; vertical-align: center;">
                            {{ $ewalletTransaction->code }}</td>
                        <td rowspan="{{ $rowSpan }}" style="text-align: left; vertical-align: center;">
                            {{ $ewalletTransaction->created_at->translatedFormat('d F Y, H:i') }}</td>
                        <td rowspan="{{ $rowSpan }}" style="text-align: left; vertical-align: center;">
                            {{ $ewalletTransaction->ewalletTransactionDetail->ewallet->unique_id ?? 'Belum Ditentukan' }}
                        </td>
                        <td rowspan="{{ $rowSpan }}" style="text-align: left; vertical-align: center;">
                            {{ $ewalletTransaction->ewalletTransactionDetail->ewallet->student_name ?? 'Belum Ditentukan' }}
                        </td>
                        <td rowspan="{{ $rowSpan }}" style="text-align: left; vertical-align: center;">
                            {{ $ewalletTransaction->ewallet->unique_id }}</td>
                        <td rowspan="{{ $rowSpan }}" style="text-align: left; vertical-align: center;">
                            {{ $ewalletTransaction->ewallet->ewalletable->merchant_name }}</td>
                        @if ($itemsCount === 1)
                            <td rowspan="{{ $rowSpan }}" style="text-align: left; vertical-align: center;">
                                {{ $items[0]->description }}</td>
                            <td rowspan="{{ $rowSpan }}" style="text-align: right; vertical-align: center;"
                                data-format='_(* #,##0_);_(* (#,##0);_(* "0"??_);_(@_)'>
                                {{ $items[0]->price }}
                            </td>
                        @elseif($itemsCount < 1)
                            <td rowspan="{{ $rowSpan }}" style="text-align: left; vertical-align: center;">-</td>
                            <td rowspan="{{ $rowSpan }}" style="text-align: left; vertical-align: center;">-</td>
                        @endif
                        @if ($itemsCount < 2)
                            <td rowspan="{{ $rowSpan }}" style="text-align: left; vertical-align: center;">
                                {{ $ewalletTransaction->transaction_status }}</td>
                        @endif
                    </tr>
                    @if ($itemsCount > 1)
                        {{-- <tr> --}}
                        <table>
                            @foreach ($items as $i => $item)
                                <tr style="text-align: left; vertical-align: center;">
                                    <td style="text-align: left; vertical-align: center;">{{ $item->description }}</td>
                                    <td style="text-align: right; vertical-align: center;"
                                        data-format='_(* #,##0_);_(* (#,##0);_(* "0"??_);_(@_)'>
                                        {{ $item->price }}
                                    </td>
                                    @if ($i === 0)
                                        <td rowspan="{{ $rowSpan }}"
                                            style="text-align: left; vertical-align: center;">
                                            {{ $ewalletTransaction->transaction_status }}</td>
                                    @endif
                                </tr>
                            @endforeach
                        </table>
                        {{-- </tr>  --}}
                    @endif
                @empty
                    <tr>
                        <td colspan="10" style="text-align: center">Data tidak ditemukan</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </body>
@else

    <body>
        <table>
            <thead>
                <tr>
                    <th colspan="9" height="60"
                        style="background-color: #FF2D73; text-align: center; vertical-align: center; font-size: 11px; color: #FFFFFF;">
                        <b>LAPORAN RIWAYAT TRANSAKSI</b>
                        <br />
                        <b>{{ strtoupper($dateSuffix) }}, JENIS TRANSAKSI : {{ strtoupper($typeSuffix) }},
                            {{ strtoupper($statusSuffix) }}</b>
                        <br />
                        <b>JUMLAH DATA : {{ $transactions->count() }} TRANSAKSI, TOTAL TRANSAKSI :
                            {{ rupiah($transactionsTotal) }}</b>
                    </th>
                </tr>
            </thead>
            <tbody>
                <tr></tr>
                <tr>
                    <td height='30' width='8'
                        style="color: white; text-align: center; vertical-align: center; background-color: #548235;">
                        <b>NO</b>
                    </td>
                    <td height='30' width='24'
                        style="color: white; text-align: center; vertical-align: center; background-color: #548235;">
                        <b>ID TRANSAKSI</b>
                    </td>
                    <td height='30' width='24'
                        style="color: white; text-align: center; vertical-align: center; background-color: #548235;">
                        <b>TANGGAL</b>
                    </td>
                    <td height='30' width='24'
                        style="color: white; text-align: center; vertical-align: center; background-color: #548235;">
                        <b>ID E-WALLET</b>
                    </td>
                    <td height='30' width='24'
                        style="color: white; text-align: center; vertical-align: center; background-color: #548235;">
                        <b>PENGGUNA </b>
                    </td>
                    <td height='30' width='24'
                        style="color: white; text-align: center; vertical-align: center; background-color: #548235;">
                        <b>NAMA LENGKAP </b>
                    </td>
                    <td height='30' width='24'
                        style="color: white; text-align: center; vertical-align: center; background-color: #548235;">
                        <b>METODE </b>
                    </td>
                    <td height='30' width='24'
                        style="color: white; text-align: center; vertical-align: center; background-color: #548235;">
                        <b>NOMINAL </b>
                    </td>
                    <td height='30' width='24'
                        style="color: white; text-align: center; vertical-align: center; background-color: #548235;">
                        <b>STATUS </b>
                    </td>
                </tr>
                @forelse ($transactions as $ewalletTransaction)
                    <tr>
                        <td style="text-align: left; vertical-align: center;">
                            {{ $loop->iteration }}</td>
                        <td style="text-align: left; vertical-align: center;">
                            {{ $ewalletTransaction->code }}</td>
                        <td style="text-align: left; vertical-align: center;">
                            {{ $ewalletTransaction->created_at->translatedFormat('d F Y, H:i') }}
                        </td>
                        <td style="text-align: left; vertical-align: center;">
                            {{ $ewalletTransaction->ewallet_unique_id }}
                        </td>
                        <td style="text-align: left; vertical-align: center;">
                            {{ $ewalletTransaction->ewallet->ewallet_user_type }}
                        </td>
                        <td style="text-align: left; vertical-align: center;">
                            {{ $ewalletTransaction->ewallet->ewallet_user_name }}
                        </td>
                        <td style="text-align: left; vertical-align: center;">
                            {{ $ewalletTransaction->payment_method }}
                        </td>
                        <td style="text-align: right; vertical-align: center;"
                            data-format='_(* #,##0_);_(* (#,##0);_(* "0"??_);_(@_)'>
                            {{ $ewalletTransaction->total_items_price }}
                        </td>
                        <td style="text-align: left; vertical-align: center;">
                            {{ $ewalletTransaction->transaction_status }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="10" style="text-align: center">Data tidak ditemukan</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </body>
@endif

</html>
