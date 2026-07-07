<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >
    <meta
        http-equiv="X-UA-Compatible"
        content="ie=edge"
    >
    <title>Document</title>
    <style>
        th, td {border: solid 1px}
    </style>
</head>

<body>
    <table>
        <thead>
            <tr>
                <th colspan="20"></th>
                <th
                    colspan="{{ templateColspan($setting_forms, 'personal data') }}"
                    style="text-align: center"
                >
                    <b>DATA DIRI</b>
                </th>
                <th
                    colspan="{{ templateColspan($setting_forms, 'identity data') }}"
                    style="text-align: center"
                >
                    <b>IDENTITAS</b>
                </th>
                <th
                    colspan="{{ templateColspan($setting_forms, 'family data') }}"
                    style="text-align: center"
                >
                    <b>KELUARGA</b>
                </th>
                <th
                    colspan="{{ templateColspan($setting_forms, 'guardian data') }}"
                    style="text-align: center"
                >
                    <b>WALI</b>
                </th>
                <th
                    colspan="2"
                    style="text-align: center"
                >
                    <b>AKUN</b>
                </th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                @foreach ($setting_forms->whereNotIn('group', ['attachment data'])->whereNotIn('id', [22, 29, 31, 34, 36, 51, 53, 61]) as $setting_form)
                    @if (getInputStatus($setting_forms, $setting_form->id))
                        @if (in_array($setting_form->id, [9, 23, 32]))
                            <td colspan="2"><b>{{ templateLabel($setting_forms, $setting_form->id) }}</b></td>
                        @elseif (in_array($setting_form->id, [13, 52, 62]))
                            <td colspan="8"><b>{{ templateLabel($setting_forms, $setting_form->id) }}</b></td>
                        @elseif (in_array($setting_form->id, [21]))
                            <td colspan="5"><b>{{ templateLabel($setting_forms, $setting_form->id) }}</b></td>
                        @else
                            <td></td>
                        @endif
                    @endif
                @endforeach
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td><b>NO</b></td>
                <td><b>NOMOR INDUK PONDOK</b></td>
                <td><b>JENJANG</b></td>
                <td><b>JURUSAN</b></td>
                <td><b>TAHUN AJARAN</b></td>
                <td><b>TANGGAL LULUS</b></td>
                <td><b>MINAT BAKAT YANG DIMILIKI</b></td>
                <td><b>STUDI LANJUTAN ATAU JURUSAN</b></td>
                <td><b>PROFESI ATAU AKTIVITAS KEGIATAN</b></td>
                <td><b>STATUS MENIKAH</b></td>
                <td><b>NOMOR TELEPON ALUMNI</b></td>
                <td><b>EMAIL ALUMNI</b></td>
                <td><b>PROVINSI ALUMNI</b></td>
                <td><b>KABUPATEN ALUMNI</b></td>
                <td><b>KECAMATAN ALUMNI</b></td>
                <td><b>KELURAHAN ALUMNI</b></td>
                <td><b>JALAN ALUMNI</b></td>
                <td><b>RT ALUMNI</b></td>
                <td><b>RW ALUMNI</b></td>
                <td><b>DUSUN ALUMNI</b></td>
                @foreach ($setting_forms->whereNotIn('group', ['attachment data'])->whereNotIn('id', [22, 29, 31, 34, 36, 51, 53, 61]) as $setting_form)
                    @if (in_array($setting_form->id, [9, 13, 23, 21, 32, 52, 62]))
                        @if (getInputStatus($setting_forms, 9) && $setting_form->id == 9)
                            <td><b>KE</b></td>
                            <td><b>DARI</b></td>
                        @endif
                        @if (getInputStatus($setting_forms, 13 && $setting_form->id == 13))
                            <td><b>PROVINSI</b></td>
                            <td><b>KABUPATEN</b></td>
                            <td><b>KECAMATAN</b></td>
                            <td><b>KELURAHAN</b></td>
                            <td><b>JALAN</b></td>
                            <td><b>DUSUN</b></td>
                            <td><b>RT</b></td>
                            <td><b>RW</b></td>
                        @endif
                        @if (getInputStatus($setting_forms, 21 && $setting_form->id == 21))
                            <td><b>PROVINSI SEKOLAH</b></td>
                            <td><b>KABUPATEN SEKOLAH</b></td>
                            <td><b>KECAMATAN SEKOLAH</b></td>
                            <td><b>ALAMAT LENGKAP SEKOLAH</b></td>
                            <td><b>KODE POS SEKOLAH</b></td>
                        @endif
                        @if (getInputStatus($setting_forms, 23 && $setting_form->id == 23))
                            <td><b>BERAT</b></td>
                            <td><b>TINGGI</b></td>
                        @endif
                        @if (getInputStatus($setting_forms, 32 && $setting_form->id == 32))
                            <td><b>JILID ATAU AL-QURAN</b></td>
                            <td><b>JILID KE</b></td>
                        @endif
                        @if (getInputStatus($setting_forms, 52 && $setting_form->id == 52))
                            <td><b>PROVINSI ORANG TUA</b></td>
                            <td><b>KABUPATEN ORANG TUA</b></td>
                            <td><b>KECAMATAN ORANG TUA</b></td>
                            <td><b>KELURAHAN ORANG TUA</b></td>
                            <td><b>JALAN ORANG TUA</b></td>
                            <td><b>DUSUN ORANG TUA</b></td>
                            <td><b>RT ORANG TUA</b></td>
                            <td><b>RW ORANG TUA</b></td>
                        @endif
                        @if (getInputStatus($setting_forms, 62 && $setting_form->id == 62))
                            <td><b>PROVINSI WALI</b></td>
                            <td><b>KABUPATEN WALI</b></td>
                            <td><b>KECAMATAN WALI</b></td>
                            <td><b>KELURAHAN WALI</b></td>
                            <td><b>JALAN WALI</b></td>
                            <td><b>DUSUN WALI</b></td>
                            <td><b>RT WALI</b></td>
                            <td><b>RW WALI</b></td>
                        @endif
                    @else
                        <td><b>{{ templateLabel($setting_forms, $setting_form->id) }}</b></td>
                    @endif
                @endforeach
                <td><b>EMAIL</b></td>
                <td><b>PASSWORD</b></td>
            </tr>
        </tbody>
    </table>
</body>

</html>
