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
                    <b>HASIL EXPORT DATA ALUMNI</b>
                </th>
            </tr>
            <tr>
                <th colspan="8" style="text-align: center">
                    <b>TAHUN KELULUSAN  {{ $graduation_year }}</b>
                </th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td style="width: 5px"><b>NO</b></td>
                @if (getInputStatus($setting_forms, 1))
                    <td style="width: 30px"><b>{{ Str::upper(getInputLabel($setting_forms, 1)) }}</b></td>
                @endif
                <td style="width: 20px"><b>TELEPON</b></td>
                <td style="width: 20px"><b>PROVINSI</b></td>
                <td style="width: 20px"><b>KABUPATEN</b></td>
                <td style="width: 20px"><b>MINAT BAKAT</b></td>
            </tr>
            @foreach ($alumnis as $index => $alumni)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    @if (getInputStatus($setting_forms, 1))
                        <td>{{ $alumni->fullname }}</td>
                    @endif
                    <td>{{ $alumni->alumni_phone }}</td>
                    <td>{{ getProvinceName($alumni->alumni_province_id) }}</td>
                    <td>{{ getRegencyName($alumni->alumni_regency_id) }}</td>
                    <td>{{ strip_tags($alumni->alumni_talent) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>