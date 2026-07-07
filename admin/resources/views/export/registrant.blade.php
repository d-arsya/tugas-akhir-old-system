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
                    <b>{{ $title }}</b>
                </th>
            </tr>
            <tr>
                <th colspan="8" style="text-align: center">
                    <b>PENDAFTARAN SANTRI BARU TAHUN {{ $academic_year->year }}</b>
                </th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td style="width: 5px"><b>NO</b></td>
                <td style="width: 20px"><b>NO. PENDAFTAR</b></td>
                @if (getInputStatus($setting_forms, 1))
                    <td style="width: 30px"><b>{{ Str::upper(getInputLabel($setting_forms, 1)) }}</b></td>
                @endif
                @if (getInputStatus($setting_forms, 19))
                    <td style="width: 30px"><b>{{ Str::upper(getInputLabel($setting_forms, 19)) }}</b></td>
                @endif
                <td style="width: 20px"><b>JENJANG</b></td>
                <td style="width: 20px"><b>TANGGAL DAFTAR</b></td>
                <td style="width: 20px"><b>JALUR</b></td>
                <td style="width: 20px"><b>STATUS PENERIMAAN</b></td>
            </tr>
            @foreach ($registrants as $index => $registrant)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $registrant->registrant_id }}</td>
                    @if (getInputStatus($setting_forms, 1))
                        <td>{{ $registrant->fullname }}</td>
                    @endif
                    @if (getInputStatus($setting_forms, 19))
                        <td>{{ $registrant->school_name }}</td>
                    @endif
                    <td>{{ $registrant->level->name }}</td>
                    <td>{{ formatDate($registrant->created_at, 'd-m-Y, H:i') }}</td>
                    <td>{{ Str::title($registrant->registration_path) }}</td>
                    <td>{{ approvalStatusExport($registrant->approval_status) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>