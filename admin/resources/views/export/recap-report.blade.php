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
                <th colspan="3" style="text-align: center">
                    <b>LAPORAN PEMBAYARAN SANTRI</b>
                </th>
            </tr>
            <tr>
                @if ($filters['from'] && $filters['to'])
                    <th colspan="3" style="text-align: center">
                        <b>PERIODE {{ $filters['from'] }} s.d {{ $filters['to'] }}</b>
                    </th>
                @elseif($first_reports)
                    <th colspan="3" style="text-align: center">
                        <b>PERIODE {{ $first_reports->format('d/m/Y') }} s.d {{ $last_reports->format('d/m/Y') }}</b>
                    </th>
                @else 
                    <th colspan="3" style="text-align: center">
                    </th>
                @endif
            </tr>
            @if (
                $filters['academic_year'] ||
                $filters['grade'] ||
                $filters['sub_grade']
            )
                <tr>
                    <th colspan="3" style="text-align: center">
                        @if ($filters['academic_year'])
                            <b>{{ $filters['academic_year'] }} &nbsp;</b>
                        @endif
                        @if ($filters['grade'] || $filters['sub_grade'])
                            <b>KELAS &nbsp;</b>
                        @endif
                        @if ($filters['grade'])
                            <b>{{ $filters['grade'] }} &nbsp;</b>
                        @endif
                        @if ($filters['sub_grade'])
                            <b>{{ $filters['sub_grade'] }} &nbsp;</b>
                        @endif
                    </th>
                </tr>
            @endif
            <tr><th colspan="3"></th></tr>
        </thead>
        <tbody>
            <tr>
                <th style="text-align: center; width: 5px"><b>NO</b></th>
                <th style="text-align: center; width: 30px"><b>NAMA BIAYA</b></th>
                <th style="text-align: center; width: 20px"><b>NOMINAL</b></th>
            </tr>
            @forelse($recap_reports as $index => $recap_report)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $recap_report['acc_name'] }}</td>
                <td data-format='_("Rp"* #,##0_);_("Rp"* (#,##0);_("Rp"* "0"??_);_(@_)'>{{ $recap_report['total_amount'] }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="3" style="text-align: center">Tidak ada data</td>
            </tr>
            @endforelse
            <tr>
                <td></td>
                <td style="text-align: right"><b>TOTAL</b></td>
                <td data-format='_("Rp"* #,##0_);_("Rp"* (#,##0);_("Rp"* "0"??_);_(@_)'><b>{{ $recap_reports->sum('total_amount') }}</b></td>
            </tr>
        </tbody>
    </table>
</body>

</html>