<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>

<body>
    <table>
        <thead>
            <tr>
                <th colspan="6" height="60"
                    style="background-color: #FF2D73; text-align: center; vertical-align: center; font-size: 11px; color: #FFFFFF;">
                    <b>LAPORAN SALDO AKHIR</b>
                    <br />
                    <b>{{ strtoupper($memberSuffix) }} - {{ strtoupper($statusSuffix) }}</b>
                    <br />
                    <b>JUMLAH DATA : {{ $ewallets->count() }} DOMPET, TOTAL SALDO :
                        {{ rupiah($ewalletsTotalSaldo) }}</b>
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
                    style="color: white; text-align: center; vertical-align: center; background-color: #548235;"><b>ID
                        E-WALLET</b></td>
                <td height='30' width='32'
                    style="color: white; text-align: center; vertical-align: center; background-color: #548235;"><b>NAMA
                        LENGKAP</b></td>
                <td height='30' width='16'
                    style="color: white; text-align: center; vertical-align: center; background-color: #548235;">
                    <b>PENGGUNA</b>
                </td>
                <td height='30' width='16'
                    style="color: white; text-align: center; vertical-align: center; background-color: #548235;">
                    <b>STATUS</b>
                </td>
                <td height='30' width='40'
                    style="color: white; text-align: center; vertical-align: center; background-color: #548235;">
                    <b>SALDO</b>
                </td>
            </tr>
            @forelse ($ewallets as $ewallet)
                <tr>
                    <td style="text-align: left; vertical-align: center;">{{ $loop->iteration }}</td>
                    <td style="text-align: left; vertical-align: center;">{{ $ewallet->unique_id }}</td>
                    <td style="text-align: left; vertical-align: center;">{{ $ewallet->ewallet_user_name }}</td>
                    <td style="text-align: left; vertical-align: center;">{{ $ewallet->ewallet_user_type }}</td>
                    <td style="text-align: left; vertical-align: center;">
                        {{ $ewallet->is_active ? 'Aktif' : 'Nonaktif' }}</td>
                    <td style="text-align: right; vertical-align: center;"
                        data-format='_(* #,##0_);_(* (#,##0);_(* "0"??_);_(@_)'>{{ $ewallet->total_balance }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align: center">Data tidak ditemukan</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>

</html>
