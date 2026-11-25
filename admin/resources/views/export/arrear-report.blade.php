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
                <th colspan="8" style="text-align: center">
                    <b>LAPORAN TUNGGAKAN PEMBAYARAN SANTRI</b>
                </th>
            </tr>
            <tr>
                @if (isset($filters['from']) && isset($filters['to']))
                    <th colspan="8" style="text-align: center">
                        <b>PERIODE {{ $filters['from'] }} s.d {{ $filters['to'] }}</b>
                    </th>
                @elseif($arrear_reports->first())
                    <th colspan="8" style="text-align: center">
                        <b>PERIODE {{ formatDate($arrear_reports->first()->due_date, 'd/m/Y') }} s.d
                            {{ formatDate($arrear_reports->last()->due_date, 'd/m/Y') }}</b>
                    </th>
                @else
                    <th colspan="8" style="text-align: center">
                    </th>
                @endif
            </tr>
            @if (isset($filters['academic_year']) || isset($filters['grade']) || isset($filters['sub_grade']))
                <tr>
                    <th colspan="8" style="text-align: center">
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
                <th colspan="8"></th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <th style="text-align: center; width: 5px"><b>NO</b></th>
                <th style="text-align: center; width: 10px"><b>NISP</b></th>
                <th style="text-align: center; width: 20px"><b>ATAS NAMA</b></th>
                <th style="text-align: center; width: 20px"><b>NAMA TAGIHAN</b></th>
                <th style="text-align: center; width: 15px"><b>JATUH TEMPO</b></th>
                <th style="text-align: center; width: 15px"><b>KELAS</b></th>
                <th style="text-align: center; width: 20px"><b>SUBKELAS</b></th>
                <th style="text-align: center; width: 20px"><b>NOMINAL</b></th>
            </tr>
            @forelse($arrear_reports as $index => $arrear_report)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $arrear_report->nis }}</td>
                    <td>{{ $arrear_report->fullname }}</td>
                    <td>{{ $arrear_report->name }}</td>
                    <td>{{ formatDate($arrear_report->due_date, 'd/m/Y') }}</td>
                    <td style="text-align: center">{{ $arrear_report->due_date_grade }}</td>
                    <td style="text-align: center">{{ $arrear_report->due_date_sub_grade }}</td>
                    <td data-format='_("Rp"* #,##0_);_("Rp"* (#,##0);_("Rp"* "0"??_);_(@_)'>
                        {{ $arrear_report->final_amount }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" style="text-align: center">Tidak ada data</td>
                </tr>
            @endforelse
            <tr>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td style="text-align: right"><b>TOTAL</b></td>
                <td style="text-align: right" data-format='_("Rp"* #,##0_);_("Rp"* (#,##0);_("Rp"* "0"??_);_(@_)'>
                    <b>{{ $arrear_reports->sum('amount') }}</b>
                </td>
            </tr>
        </tbody>
    </table>
</body>

</html>
