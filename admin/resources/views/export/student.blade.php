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
                <th colspan="{{ $column_count }}" style="text-align: center">
                    <b>HASIL EXPORT DATA SANTRI</b>
                </th>
            </tr>
            <tr>
                <th colspan="{{ $column_count }}" style="text-align: center">
                    <b>KELAS {{ $grade }} JENJANG {{ Str::upper($student_grades->first()->level->name) }}</b>
                </th>
            </tr>
            <tr>
                <th colspan="{{ $column_count }}" style="text-align: center">
                    <b>TAHUN AJARAN {{ $academic_year }}</b>
                </th>
            </tr>
            <tr>
                <th colspan="{{ $column_count }}"></th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td style="width: 5px"><b>NO</b></td>
                <td style="width: 20px"><b>NISP</b></td>
                @if (getInputStatus($setting_forms, 14))
                    <td style="width: 30px"><b>{{ Str::upper(getInputLabel($setting_forms, 14)) }}</b></td>
                @endif
                @if (getInputStatus($setting_forms, 1))
                    <td style="width: 30px"><b>{{ Str::upper(getInputLabel($setting_forms, 1)) }}</b></td>
                @endif
                @if (getInputStatus($setting_forms, 5) || getInputStatus($setting_forms, 6))
                    <td style="width: 30px">
                        @if (getInputStatus($setting_forms, 5))
                            <b>{{ Str::upper(getInputLabel($setting_forms, 5)) }}</b>
                        @endif
                        <b>{{ getInputStatus($setting_forms, 5) && getInputStatus($setting_forms, 6) ? '&' : '' }}</b>
                        @if (getInputStatus($setting_forms, 6))
                            <b>{{ Str::upper(getInputLabel($setting_forms, 6)) }}</b>
                        @endif
                    </td>
                @endif
                @if (getInputStatus($setting_forms, 13))
                    <td style="width: 30px"><b>{{ Str::upper(getInputLabel($setting_forms, 13)) }}</b></td>
                @endif
                @if (getInputStatus($setting_forms, 9))
                    <td style="width: 30px"><b>{{ Str::upper(getInputLabel($setting_forms, 9)) }}</b></td>
                @endif
                @if (getInputStatus($setting_forms, 10))
                    <td style="width: 30px"><b>{{ Str::upper(getInputLabel($setting_forms, 10)) }}</b></td>
                @endif
                @if (getInputStatus($setting_forms, 24))
                    <td style="width: 30px"><b>{{ Str::upper(getInputLabel($setting_forms, 24)) }}</b></td>
                @endif
                @if (getInputStatus($setting_forms, 19))
                    <td style="width: 30px"><b>{{ Str::upper(getInputLabel($setting_forms, 19)) }}</b></td>
                @endif
                @if (getInputStatus($setting_forms, 37))
                    <td style="width: 30px"><b>{{ Str::upper(getInputLabel($setting_forms, 37)) }}</b></td>
                @endif
                @if (getInputStatus($setting_forms, 41))
                    <td style="width: 30px"><b>{{ Str::upper(getInputLabel($setting_forms, 41)) }}</b></td>
                @endif
                @if (getInputStatus($setting_forms, 40))
                    <td style="width: 30px"><b>{{ Str::upper(getInputLabel($setting_forms, 40)) }}</b></td>
                @endif
                @if (getInputStatus($setting_forms, 43))
                    <td style="width: 30px"><b>{{ Str::upper(getInputLabel($setting_forms, 43)) }}</b></td>
                @endif
                @if (getInputStatus($setting_forms, 44))
                    <td style="width: 30px"><b>{{ Str::upper(getInputLabel($setting_forms, 44)) }}</b></td>
                @endif
                @if (getInputStatus($setting_forms, 48))
                    <td style="width: 30px"><b>{{ Str::upper(getInputLabel($setting_forms, 48)) }}</b></td>
                @endif
                @if (getInputStatus($setting_forms, 47))
                    <td style="width: 30px"><b>{{ Str::upper(getInputLabel($setting_forms, 47)) }}</b></td>
                @endif
                @if (getInputStatus($setting_forms, 50))
                    <td style="width: 30px"><b>{{ Str::upper(getInputLabel($setting_forms, 50)) }}</b></td>
                @endif
                @if (getInputStatus($setting_forms, 54))
                    <td style="width: 30px"><b>{{ Str::upper(getInputLabel($setting_forms, 54)) }}</b></td>
                @endif
                @if (getInputStatus($setting_forms, 58))
                    <td style="width: 30px"><b>{{ Str::upper(getInputLabel($setting_forms, 58)) }}</b></td>
                @endif
                <td style="width: 30px"><b>EMAIL</b></td>
            </tr>
            @foreach ($student_grades as $index => $student_grade)
                <tr>
                    <td style="vertical-align: middle; text-align: left">{{ $index + 1 }}</td>
                    <td style="vertical-align: middle; height: 100px; text-align: left">{{ $student_grade->student->nis }}</td>
                    @if (getInputStatus($setting_forms, 14))
                        <td style="vertical-align: middle; height: 100px">{{ $student_grade->nisn }}</td>
                    @endif
                    @if (getInputStatus($setting_forms, 1))
                        <td>{{ $student_grade->fullname }}</td>
                    @endif
                    @if (getInputStatus($setting_forms, 5) || getInputStatus($setting_forms, 6))
                        <td style="vertical-align: middle; height: 100px">
                            @if (getInputStatus($setting_forms, 5))
                                {{ $student_grade->place_of_birth }}
                            @endif
                            {{ getInputStatus($setting_forms, 5) && getInputStatus($setting_forms, 6) ? ', ' : '' }}
                            @if (getInputStatus($setting_forms, 6))
                                {{ formatDate($student_grade->date_of_birth, 'd F Y') }}
                            @endif
                        </td>
                    @endif
                    @if (getInputStatus($setting_forms, 13))
                        <td style="vertical-align: middle; height: 100px">{!! $student_grade->getFullAddress() !!}</td>
                    @endif
                    @if (getInputStatus($setting_forms, 9))
                        <td style="vertical-align: middle; height: 100px">Anak ke {{ $student_grade->sibling_order }} dari {{ $student_grade->number_of_sibling }} bersaudara</td>
                    @endif
                    @if (getInputStatus($setting_forms, 10))
                        <td style="vertical-align: middle; height: 100px">{{ $student_grade->translate_parent_status }}</td>
                    @endif
                    @if (getInputStatus($setting_forms, 24))
                        <td style="vertical-align: middle; height: 100px">{{ strtoupper( $student_grade->blood_type ) }}</td>
                    @endif
                    @if (getInputStatus($setting_forms, 19))
                        <td style="vertical-align: middle; height: 100px">{{ $student_grade->school_name }}</td>
                    @endif
                    @if (getInputStatus($setting_forms, 37))
                        <td style="vertical-align: middle; height: 100px">{{ $student_grade->father_fullname }}</td>
                    @endif
                    @if (getInputStatus($setting_forms, 41))
                        <td style="vertical-align: middle; height: 100px">{{ $student_grade->father_phone }}</td>
                    @endif
                    @if (getInputStatus($setting_forms, 40))
                        <td style="vertical-align: middle; height: 100px;">{{ strtoupper( $student_grade->father_last_education ) }}</td>
                    @endif
                    @if (getInputStatus($setting_forms, 43))
                        <td style="vertical-align: middle; height: 100px">{{ $student_grade->father_job }}</td>
                    @endif
                    @if (getInputStatus($setting_forms, 44))
                        <td style="vertical-align: middle; height: 100px">{{ $student_grade->mother_fullname }}</td>
                    @endif
                    @if (getInputStatus($setting_forms, 48))
                        <td style="vertical-align: middle; height: 100px">{{ $student_grade->mother_phone }}</td>
                    @endif
                    @if (getInputStatus($setting_forms, 47))
                        <td style="vertical-align: middle; height: 100px;">{{ strtoupper( $student_grade->mother_last_education ) }}</td>
                    @endif
                    @if (getInputStatus($setting_forms, 50))
                        <td style="vertical-align: middle; height: 100px">{{ $student_grade->mother_job }}</td>
                    @endif
                    @if (getInputStatus($setting_forms, 54))
                        <td style="vertical-align: middle; height: 100px">{{ $student_grade->guardian_fullname }}</td>
                    @endif
                    @if (getInputStatus($setting_forms, 58))
                        <td style="vertical-align: middle; height: 100px">{{ $student_grade->guardian_phone }}</td>
                    @endif
                    <td style="vertical-align: middle; height: 100px">{{ $student_grade->student->email }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
