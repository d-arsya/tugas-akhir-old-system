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
                <th colspan="9" style="text-align: center">
                    <b>LAPORAN PEMBAYARAN SANTRI</b>
                </th>
            </tr>
            <tr>
                @php(info($filters))
                @if (isset($filters['from']) && isset($filters['to']))
                    <th colspan="9" style="text-align: center">
                        <b>PERIODE {{ $filters['from'] }} s.d {{ $filters['to'] }}</b>
                    </th>
                @elseif($detail_reports->first())
                    <th colspan="9" style="text-align: center">
                        <b>PERIODE {{ formatDate($detail_reports->first()->created_at, 'd/m/Y') }} s.d
                            {{ formatDate($detail_reports->last()->created_at, 'd/m/Y') }}</b>
                    </th>
                @else
                    <th colspan="9" style="text-align: center">
                    </th>
                @endif
            </tr>
            @if (isset($filters['academic_year']) || isset($filters['grade']) || isset($filters['sub_grade']))
                <tr>
                    <th colspan="9" style="text-align: center">
                        @if (isset($filters['academic_year']))
                            <b>{{ $filters['academic_year'] }} &nbsp;</b>
                        @endif
                        @if (isset($filters['grade']) || isset($filters['sub_grade']))
                            <b>KELAS &nbsp;</b>
                        @endif
                        @if (isset($filters['grade']))
                            <b>{{ $filters['grade'] }} &nbsp;</b>
                        @endif
                        @if (isset($filters['sub_grade']))
                            <b>{{ $filters['sub_grade'] }} &nbsp;</b>
                        @endif
                    </th>
                </tr>
            @endif
            <tr>
                <th colspan="9"></th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <th style="text-align: center; width: 5px"><b>NO</b></th>
                <th style="text-align: center; width: 20px"><b>ID TRANSAKSI</b></th>
                <th style="text-align: center; width: 12px"><b>TANGGAL</b></th>
                <th style="text-align: center; width: 10px"><b>NISP</b></th>
                <th style="text-align: center; width: 20px"><b>ATAS NAMA</b></th>
                <th style="text-align: center; width: 20px"><b>KETERANGAN</b></th>
                <th style="text-align: center; width: 15px"><b>KELAS</b></th>
                <th style="text-align: center; width: 20px"><b>SUBKELAS</b></th>
                <th style="text-align: center; width: 20px"><b>NOMINAL</b></th>
            </tr>
            @forelse($detail_reports as $index => $detail_report)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $detail_report->student_transaction_code }}</td>
                    <td>{{ formatDate($detail_report->created_at, 'd/m/Y') }}</td>
                    <td>{{ $detail_report->nis }}</td>
                    <td>{{ $detail_report->fullname }}</td>
                    <td>{{ $detail_report->description }}</td>
                    <td style="text-align: center">{{ $detail_report->grade }}</td>
                    <td style="text-align: center">{{ $detail_report->sub_grade }}</td>
                    <td data-format='_("Rp"* #,##0_);_("Rp"* (#,##0);_("Rp"* "0"??_);_(@_)'>
                        {{ $detail_report->amount }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" style="text-align: center">Tidak ada data</td>
                </tr>
            @endforelse
            <tr>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td style="text-align: right"><b>TOTAL</b></td>
                <td style="text-align: justify" data-format='_("Rp"* #,##0_);_("Rp"* (#,##0);_("Rp"* "0"??_);_(@_)'>
                    <b>{{ $detail_reports->sum('amount') }}</b>
                </td>
            </tr>
        </tbody>
    </table>
</body>

</html>
