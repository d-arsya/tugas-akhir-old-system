<!doctype html>
<html>
    <head>
        <title>{{ $setting_school->name ? $setting_school->name : config('app.name') }} - {{ $student->fullname ?? 'Roja' }}</title>
        <meta charset="UTF-8">
        <meta name="keywords" content="" />
        <meta name="description" content="" />
        <meta name="google-site-verification" content="" />
        <meta name="msvalidate.01" content="" />
        <meta name="robots" content="">
        <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />
        <link rel="shortcut icon" href="{{ $setting_school->favicon ? Storage::url($setting_school->favicon) : null }}" type="image/x-icon" />
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin><link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="{{ asset('/porto/vendor/bootstrap/css/bootstrap-3.4.1.min.css') }}" />
        <style rel="stylesheet">
            @page { size: auto; margin: 0mm 0mm 0mm 0mm; }
            @media print {
                .invoice-body { background-color: #FFFFFF !important; }
                .tbr_wrap_contents { background-color: #FFFFFF !important; }
                .tbr_label .tbr_label_block { background-color: #E4007E !important; }
                .tbr_label .tbr_label_bullet { background-color: #8DC31E !important; }
            }
            body {
                -webkit-print-color-adjust: exact !important;
                -moz-box-shadow: exact !important;
                color-adjust: exact !important;
                background-color: #EEEEEE;
                margin: 0 !important;
            }
            body, p, span, b, i {
                color: #777777 !important;
                font-family: 'Poppins', sans-serif !important;
                line-height: 21px !important;
                font-size: 13px !important;
                font-weight: 400 !important;
                letter-spacing: .3px !important;
            }
            .invoice-watermark          { position: fixed; top: 0; bottom: 0; right: auto; left: -2px; width: 100px; height: 100%; min-height: 100%; background-color: #E4007E; z-index: 1000; }
            .invoice-watermark img      { width: 100px; height: 100%; min-height: auto; z-index: 1001; margin-left: -2px; }
            .invoice-header             { padding: 10px 5px 20px 100px; margin-bottom: 16px; }
            .invoice-header img         { margin-right: 20px; }
            .invoice-wrap               { max-width: 800px; background-color: #FFFFFF; padding: 40px 40px 80px 40px; position: relative; overflow: hidden; }
            .title {
                font-size: 18px;
                text-transform: uppercase;
                letter-spacing: 4px;
                color: #444444 !important;
                font-weight: 600;
                text-align: left;
                margin-bottom: 5px;
                padding-bottom: 0;
            }
            table tr td {
                padding: 6px 16px;
                font-size: 13px !important;
                vertical-align: top !important;
                letter-spacing: .3px !important;
            }
            ul, ol {
                margin: 0 0 0 20px;
                padding: 0;
            }
            ul li,
            ol li {
                color: #777777 !important;
                font-family: 'Poppins', sans-serif !important;
                line-height: 21px !important;
                font-size: 13px !important;
                letter-spacing: .2px;
            }
            table tr td:first-child { min-width: 240px !important; }
            .text-default    { color: #777777 !important; }
            .text-primary    { color: #E4007E !important; }
            .text-secondary  { color: #8DC31E !important; }
            .text-danger     { color: #F8374B !important; }
            .text-warning    { color: #FFA800 !important; }
            .text-success    { color: #28AF52 !important; }
            .text-grey       { color: #ABB4BE !important; }
            .text-weight-400 { font-weight: 400 !important; }
            .text-weight-500 { font-weight: 500 !important; }
            .text-weight-600 { font-weight: 600 !important; }
            .text-weight-700 { font-weight: 700 !important; }
            .text-italic     { font-style: italic !important; }
            .text-uppercase  { text-transform: uppercase !important; }
            .pt-0  { padding-top: 0px !Important;  }
            .pb-0  { padding-bottom: 0px !Important;  }
            .mt-0  { margin-top: 0px !important; }
            .mt-5  { margin-top: 5px !important; }
            .mt-10 { margin-top: 10px !important; }
            .mt-15 { margin-top: 15px !important; }
            .mt-20 { margin-top: 20px !important; }
            .mt-25 { margin-top: 25px !important; }
            .mt-30 { margin-top: 30px !important; }
            .mt-35 { margin-top: 35px !important; }
            .mt-40 { margin-top: 40px !important; }
            .mb-0  { margin-bottom: 0px !important; }
            .mb-5  { margin-bottom: 5px !important; }
            .mb-10 { margin-bottom: 10px !important; }
            .mb-15 { margin-bottom: 15px !important; }
            .mb-20 { margin-bottom: 20px !important; }
            .mb-25 { margin-bottom: 25px !important; }
            .mb-30 { margin-bottom: 30px !important; }
            .mb-35 { margin-bottom: 35px !important; }
            .mb-40 { margin-bottom: 40px !important; }

            /* START */
            .invoice-body {
                position: relative;
            }
            .tbr_person_wrap {
                position: absolute;
                top: 0;
                left: 0;
                width: 140px;
                height: auto;
                z-index: 1002;
            }
            .tbr_person_wrap img {
                width: 100%;
                height: auto;
                border-radius: 12px;
            }
            .tbr_wrap_contents {
                width: 100%;
                min-height: 300px;
                padding-left: 90px;
            }
            .tbr_wrap_title {
                position: relative;
            }
            .tbr_wrap_title .title {
                display: inline-block;
                margin-right: 10px;
            }
            .tbr_brand_heading,
            .tbr_wrap_title span {
                color: #E4007E !important;
                font-weight: 500 !important;
                display: inline-block;
            }
            .tbr_brand_heading {
                margin-top: -5px;
            }
            .tbr_label {
                position: relative;
                margin: 0 0 30px 0;
            }
            .tbr_label .tbr_label_bullet {
                width: 37px;
                height: 37px;
                border-radius: 50%;
                background-color: #8DC31E;
                color: #FFFFFF !important;
                position: absolute;
                top: 0;
                left: 0;
                font-weight: 700;
                display: flex;
                align-items: center;
                justify-content: center;
            }
            .tbr_label .tbr_label_block {
                position: relative;
                display: block;
                width: 100%;
                height: 37px;
                border-radius: 37px 0 0 37px;
                background-color: #E4007E;
                color: #FFFFFF !important;
                font-weight: 600;
                padding: 7px 24px;
                right: -50px;
            }
            .tbr_data {
                padding-left: 36px;
            }
            .tbr_data_desc {
                padding-left: 0;
                border-top: 2px solid #EEEEEE;
                padding: 30px 0;
                margin-left: 16px;
                margin-right: -40px;
                padding-right: 40px;
                color: #777777 !important;
            }
        </style>
    </head>
    <body>
        <div class="container invoice-wrap" style="min-width: 816px; min-height: 1056px;">
            <div class="invoice-watermark">
                <img src="{{ asset('/assets/svg/etc/Invoice-Bg.svg') }}" alt="Invoice">
            </div>

            <div class="invoice-header">
                <div class="row clearfix">
                    <div class="col-xs-6">
                        <div class="company-info">
                            @if ($setting_school->logo)
                                <img class="mb-1" style="margin-top: -10px; margin-bottom: 5px;" src="{{ Storage::url($setting_school->logo) }}" alt="{{ $setting_school->name }}">
                            @else
                                <h2 class="tbr_brand_heading">{{ config('app.name') }}</h2>
                            @endif
                            <p class="p-0 mb-0 text-default text-weight-600" style="font-size: 14px !important; letter-spacing: 1px !important;">{{ $setting_school->name ?? config('app.name', 'App') }}</p>
                            <p class="p-0 mb-0 text-grey">Telepon : +62 {{ $setting_school->phone }}</p>
                        </div>
                    </div>
                    <div class="col-xs-6">
                        <p class="p-0 m-0 text-right text-grey">
                            {{ $setting_school->school_full_address }}
                        </p>
                    </div>
                </div>
            </div>

            <div class="invoice-body" style="width: 100%; padding: 0 0 20px 100px;">
                <div class="tbr_person_wrap">
                    @if ($student->attach_photo)
                        <img src="{{ Storage::url($student->attach_photo) }}" alt="{{ $student->fullname }}">
                        @else
                        <img src="{{ asset('/assets/svg/etc/No-Photo.svg') }}" alt="{{ $student->fullname }}">
                    @endif
                </div>
                <div class="tbr_wrap_contents">
                    <div class="tbr_wrap_title">
                        <h1 class="title">Detail Santri</h1> <span>NISP : {{ $student->student->nis }}</span>
                        <p class="text-grey mb-20">Berikut detail santri dengan atas nama {{ $student->fullname }} :</p>
                    </div>

                    {{-- Data A --}}
                    @if (!getGroupAllDisable($setting_forms, 'personal data', [12, 13, 15, 16, 17]))
                        <div class="tbr_label mt-0">
                            <div class="tbr_label_bullet">{{ $alphabet[0] }}</div>
                            <div class="tbr_label_block">Data Diri Santri</div>
                        </div>
                        <div class="tbr_data">
                            <table class="mt-0 mb-25">
                                @if (getInputStatus($setting_forms, 1))
                                    <tr>
                                        <td class="text-weight-600 text-default">{{ getInputLabel($setting_forms, 1) }}</td>
                                        <td class="text-default text-italic">{{ $student->fullname ?? '-'}}</td>
                                    </tr>
                                @endif
                                @if (getInputStatus($setting_forms, 2))
                                    <tr>
                                        <td class="text-weight-600 text-default">{{ getInputLabel($setting_forms, 2) }}</td>
                                        <td class="text-default text-italic">{{ $student->shortname ?? '-' }}</td>
                                    </tr>
                                @endif
                                @if (getInputStatus($setting_forms, 3))
                                    <tr>
                                        <td class="text-weight-600 text-default">{{ getInputLabel($setting_forms, 3) }}</td>
                                        <td class="text-default text-italic">{{ $student->religion ? ucwords($student->religion) : '-' }}</td>
                                    </tr>
                                @endif
                                @if (getInputStatus($setting_forms, 5))
                                    <tr>
                                        <td class="text-weight-600 text-default">{{ getInputLabel($setting_forms, 5) }}</td>
                                        <td class="text-default text-italic">{{ $student->place_of_birth ?? '-' }}</td>
                                    </tr>
                                @endif
                                @if (getInputStatus($setting_forms, 6))
                                    <tr>
                                        <td class="text-weight-600 text-default">{{ getInputLabel($setting_forms, 6) }}</td>
                                        <td class="text-default text-italic">{{ formatDate($student->date_of_birth, 'd-m-Y') ?? '-' }}</td>
                                    </tr>
                                @endif
                                @if (getInputStatus($setting_forms, 7))
                                    <tr>
                                        <td class="text-weight-600 text-default">{{ getInputLabel($setting_forms, 7) }}</td>
                                        <td class="text-default text-italic">{{ $student->nationality ? strtoupper($student->nationality) : '-' }}</td>
                                    </tr>
                                @endif
                                @if (getInputStatus($setting_forms, 8))
                                    <tr>
                                        <td class="text-weight-600 text-default">{{ getInputLabel($setting_forms, 8) }}</td>
                                        <td class="text-default text-italic">{{ $student->formated_live_with ?? '-' }}</td>
                                    </tr>
                                @endif
                                @if (getInputStatus($setting_forms, 9))
                                    <tr>
                                        <td class="text-weight-600 text-default">{{ getInputLabel($setting_forms, 9) }}</td>
                                        <td class="text-default text-italic">{{ $student->sibling_order }} dari {{ $student->number_of_sibling }} bersaudara</td>
                                    </tr>
                                @endif
                                @if (getInputStatus($setting_forms, 10))
                                    <tr>
                                        <td class="text-weight-600 text-default">{{ getInputLabel($setting_forms, 10) }}</td>
                                        <td class="text-default text-italic">{{ $student->formated_parent_status ?? '-' }}</td>
                                    </tr>
                                @endif
                                @if (getInputStatus($setting_forms, 11))
                                    <tr>
                                        <td class="text-weight-600 text-default">{{ getInputLabel($setting_forms, 11) }}</td>
                                        <td class="text-default text-italic">{{ $student->formated_child_status ?? '-' }}</td>
                                    </tr>
                                @endif
                                @if (getInputStatus($setting_forms, 14))
                                    <tr>
                                        <td class="text-weight-600 text-default">{{ getInputLabel($setting_forms, 14) }}</td>
                                        <td class="text-default text-italic">{{ $student->nisn ?? '-' }}</td>
                                    </tr>
                                @endif
                                @if (getInputStatus($setting_forms, 18))
                                    <tr>
                                        <td class="text-weight-600 text-default">{{ getInputLabel($setting_forms, 18) }}</td>
                                        <td class="text-default text-italic">{{ $student->certificate_number ?? '-' }}</td>
                                    </tr>
                                @endif
                                @if (getInputStatus($setting_forms, 19))
                                    <tr>
                                        <td class="text-weight-600 text-default">{{ getInputLabel($setting_forms, 19) }}</td>
                                        <td class="text-default text-italic">{{ $student->school_name ?? '-' }}</td>
                                    </tr>
                                @endif
                                @if (getInputStatus($setting_forms, 20))
                                    <tr>
                                        <td class="text-weight-600 text-default">{{ getInputLabel($setting_forms, 20) }}</td>
                                        <td class="text-default text-italic">{{ $student->getPhoneNumber($student->school_phone) }}</td>
                                    </tr>
                                @endif
                                @if (getInputStatus($setting_forms, 21))
                                    <tr>
                                        <td class="text-weight-600 text-default">{{ getInputLabel($setting_forms, 21) }}</td>
                                        <td class="text-default text-italic">{{ $student->school_full_address ?? '-' }}</td>
                                    </tr>
                                @endif
                            </table>
                        </div>
                    @endif

                    {{-- Data B --}}
                    @if (!getGroupAllDisable($setting_forms, 'identity data', [22, 29, 31, 34]))
                        <div class="tbr_label">
                            <div class="tbr_label_bullet">{{ $alphabet[1] }}</div>
                            <div class="tbr_label_block">Identitas</div>
                        </div>
                        <div class="tbr_data">
                            @if (lineVisible($setting_forms, 23, 27))

                                <table class="mt-0 mb-25">
                                    @if (getInputStatus($setting_forms, 23))
                                        <tr>
                                            <td class="text-weight-600 text-default">{{ getInputLabel($setting_forms, 23) }}</td>
                                            <td class="text-default text-italic">{{ $student->weight }} Kg, {{ $student->height }} Cm</td>
                                        </tr>
                                    @endif
                                    @if (getInputStatus($setting_forms, 24))
                                        <tr>
                                            <td class="text-weight-600 text-default">{{ getInputLabel($setting_forms, 24) }}</td>
                                            <td class="text-default text-italic">{{ $student->blood_type ? strtoupper($student->blood_type) : '-' }}</td>
                                        </tr>
                                    @endif
                                    @if (getInputStatus($setting_forms, 25))
                                        <tr>
                                            <td class="text-weight-600 text-default">{{ getInputLabel($setting_forms, 25) }}</td>
                                            <td class="text-default text-italic">{{ $student->formated_visual_condition ?? '-' }}</td>
                                        </tr>
                                    @endif
                                    @if (getInputStatus($setting_forms, 26))
                                        <tr>
                                            <td class="text-weight-600 text-default">{{ getInputLabel($setting_forms, 26) }}</td>
                                            <td class="text-default text-italic">{{ $student->formated_hearing_condition ?? '-' }}</td>
                                        </tr>
                                    @endif
                                    @if (getInputStatus($setting_forms, 27))
                                        <tr>
                                            <td class="text-weight-600 text-default">{{ getInputLabel($setting_forms, 27) }}</td>
                                            <td class="text-default text-italic">{{ $student->formated_immunization_given ?? '-' }}</td>
                                        </tr>
                                    @endif
                                </table>
                            @endif

                            @if (getInputStatus($setting_forms, 28))
                                <div class="tbr_data_desc">
                                    <div class="text-weight-600 text-default mb-5">Riwayat Penyakit yang Pernah Diderita</div>
                                    <ol>
                                    @forelse ($student->diseaseHistories() as $disease_history)
                                        <li>{{ $disease_history->disease_name }} ({{ $disease_history->disease_status }})</li>
                                    @empty
                                        <li>Tidak ada</li>
                                    @endforelse
                                    </ol>
                                </div>
                            @endif

                            @if (getInputStatus($setting_forms, 30))
                                <div class="tbr_data_desc">
                                    <div class="text-weight-600 text-default mb-5">{{ getInputLabel($setting_forms, 29) }}</div>
                                    {!! $student->learning_achievment !!}
                                </div>
                            @endif

                            @if (getInputStatus($setting_forms, 32) || getInputStatus($setting_forms, 33))
                                <div class="tbr_data_desc pb-0">
                                    <div class="text-weight-600 text-default mb-5">Prestasi Dinniyah</div>
                                </div>
                            @endif
                            @if (lineVisible($setting_forms, 32, 33))
                                <table class="mt-0 mb-25">
                                    @if (getInputStatus($setting_forms, 32))
                                        <tr>
                                            <td class="text-weight-600 text-default">{{ getInputLabel($setting_forms, 32) }}</td>
                                            @if ($student->reading == 'jilid')
                                                <td class="text-default text-italic">{{ ucwords($student->reading) . ' ' . $student->jilid_chapter }}</td>
                                            @else
                                                <td class="text-default text-italic">{{ $student->reading ? ucwords($student->reading) : '-' }}</td>
                                            @endif
                                        </tr>
                                    @endif
                                    @if (getInputStatus($setting_forms, 33))
                                        <tr>
                                            <td class="text-weight-600 text-default">{{ getInputLabel($setting_forms, 33) }}</td>
                                            <td class="text-default text-italic">{{ $student->quran_memorizing ?? '-' }}</td>
                                        </tr>
                                    @endif
                                </table>
                            @endif

                            @if (getInputStatus($setting_forms, 35))
                                <div class="tbr_data_desc">
                                    <div class="text-weight-600 text-default mb-5">{{ getInputLabel($setting_forms, 34) }}</div>
                                    {!! $student->gift !!}
                                </div>
                            @endif
                        </div>
                    @endif

                    {{-- Data C --}}
                    @if (!getGroupAllDisable($setting_forms, 'family data', [36, 51]))
                        <div class="tbr_label">
                            <div class="tbr_label_bullet">{{ $alphabet[2] }}</div>
                            <div class="tbr_label_block">Data Keluarga</div>
                        </div>
                        <div class="tbr_data">
                            @if (lineVisible($setting_forms, 37, 50))
                                <table class="mt-0 mb-25">
                                    @if (getInputStatus($setting_forms, 37))
                                        <tr>
                                            <td class="text-weight-600 text-default">{{ getInputLabel($setting_forms, 37) }}</td>
                                            <td class="text-default text-italic">{{ $student->father_fullname }}</td>
                                        </tr>
                                    @endif
                                    @if (getInputStatus($setting_forms, 38))
                                        <tr>
                                            <td class="text-weight-600 text-default">{{ getInputLabel($setting_forms, 38) }}</td>
                                            <td class="text-default text-italic">{{ $student->father_religion ? ucwords($student->father_religion) : '-'}}</td>
                                        </tr>
                                    @endif
                                    @if (getInputStatus($setting_forms, 39))
                                        <tr>
                                            <td class="text-weight-600 text-default">{{ getInputLabel($setting_forms, 39) }}</td>
                                            <td class="text-default text-italic">{{ $student->father_nationality ? strtoupper($student->father_nationality) : '-'}}</td>
                                        </tr>
                                    @endif
                                    @if (getInputStatus($setting_forms, 40))
                                        <tr>
                                            <td class="text-weight-600 text-default">{{ getInputLabel($setting_forms, 40) }}</td>
                                            <td class="text-default text-italic">{{ $student->father_last_education ? strtoupper($student->father_last_education) : '-'}}</td>
                                        </tr>
                                    @endif
                                    @if (getInputStatus($setting_forms, 41))
                                        <tr>
                                            <td class="text-weight-600 text-default">{{ getInputLabel($setting_forms, 41) }}</td>
                                            <td class="text-default text-italic">{{ $student->getPhoneNumber($student->father_phone) }}</td>
                                        </tr>
                                    @endif
                                    @if (getInputStatus($setting_forms, 42))
                                        <tr>
                                            <td class="text-weight-600 text-default">{{ getInputLabel($setting_forms, 42) }}</td>
                                            <td class="text-default text-italic">{{ $student->getPhoneNumber($student->father_whatsapp) }}</td>
                                        </tr>
                                    @endif
                                    @if (getInputStatus($setting_forms, 43))
                                        <tr>
                                            <td class="text-weight-600 text-default">{{ getInputLabel($setting_forms, 43) }}</td>
                                            <td class="text-default text-italic">{{ $student->father_job }}</td>
                                        </tr>
                                    @endif
                                    @if (getInputStatus($setting_forms, 44))
                                        <tr>
                                            <td class="text-weight-600 text-default">{{ getInputLabel($setting_forms, 44) }}</td>
                                            <td class="text-default text-italic">{{ $student->mother_fullname }}</td>
                                        </tr>
                                    @endif
                                    @if (getInputStatus($setting_forms, 45))
                                        <tr>
                                            <td class="text-weight-600 text-default">{{ getInputLabel($setting_forms, 45) }}</td>
                                            <td class="text-default text-italic">{{ $student->mother_religion ? ucwords($student->mother_religion) : '-'}}</td>
                                        </tr>
                                    @endif
                                    @if (getInputStatus($setting_forms, 46))
                                        <tr>
                                            <td class="text-weight-600 text-default">{{ getInputLabel($setting_forms, 46) }}</td>
                                            <td class="text-default text-italic">{{ $student->mother_nationality ? strtoupper($student->mother_nationality) : '-'}}</td>
                                        </tr>
                                    @endif
                                    @if (getInputStatus($setting_forms, 47))
                                        <tr>
                                            <td class="text-weight-600 text-default">{{ getInputLabel($setting_forms, 47) }}</td>
                                            <td class="text-default text-italic">{{ $student->mother_last_education ? strtoupper($student->mother_last_education) : '-'}}</td>
                                        </tr>
                                    @endif
                                    @if (getInputStatus($setting_forms, 48))
                                        <tr>
                                            <td class="text-weight-600 text-default">{{ getInputLabel($setting_forms, 48) }}</td>
                                            <td class="text-default text-italic">{{ $student->getPhoneNumber($student->mother_phone) }}</td>
                                        </tr>
                                    @endif
                                    @if (getInputStatus($setting_forms, 49))
                                        <tr>
                                            <td class="text-weight-600 text-default">{{ getInputLabel($setting_forms, 49) }}</td>
                                            <td class="text-default text-italic">{{ $student->getPhoneNumber($student->mother_whatsapp) }}</td>
                                        </tr>
                                    @endif
                                    @if (getInputStatus($setting_forms, 50))
                                        <tr>
                                            <td class="text-weight-600 text-default">{{ getInputLabel($setting_forms, 50) }}</td>
                                            <td class="text-default text-italic">{{ $student->mother_job }}</td>
                                        </tr>
                                    @endif
                                </table>
                            @endif

                            @if (getInputStatus($setting_forms, 52))
                                <div class="tbr_data_desc">
                                    <div class="text-weight-600 text-default mb-5">{{ getInputLabel($setting_forms, 51) }}</div>
                                    {{ $student->getFullAddress('family') }}
                                </div>
                            @endif
                        </div>
                    @endif

                    {{-- Data D --}}
                    @if (!getGroupAllDisable($setting_forms, 'guardian data', [53, 61]))
                        <div class="tbr_label">
                            <div class="tbr_label_bullet">{{ $alphabet[3] }}</div>
                            <div class="tbr_label_block">Data Wali</div>
                        </div>
                        <div class="tbr_data">
                            @if (lineVisible($setting_forms, 54, 60))
                                <table class="mt-0 mb-25">
                                    @if (getInputStatus($setting_forms, 54))
                                        <tr>
                                            <td class="text-weight-600 text-default">{{ getInputLabel($setting_forms, 54) }}</td>
                                            <td class="text-default text-italic">{{ $student->guardian_fullname ?? '-' }}</td>
                                        </tr>
                                    @endif
                                    @if (getInputStatus($setting_forms, 55))
                                        <tr>
                                            <td class="text-weight-600 text-default">{{ getInputLabel($setting_forms, 55) }}</td>
                                            <td class="text-default text-italic">{{ $student->guardian_religion ? ucwords($student->guardian_religion) : '-' }}</td>
                                        </tr>
                                    @endif
                                    @if (getInputStatus($setting_forms, 56))
                                        <tr>
                                            <td class="text-weight-600 text-default">{{ getInputLabel($setting_forms, 56) }}</td>
                                            <td class="text-default text-italic">{{ $student->guardian_nationality ? strtoupper($student->guardian_nationality) : '-' }}</td>
                                        </tr>
                                    @endif
                                    @if (getInputStatus($setting_forms, 57))
                                        <tr>
                                            <td class="text-weight-600 text-default">{{ getInputLabel($setting_forms, 57) }}</td>
                                            <td class="text-default text-italic">{{ $student->guardian_last_education ? strtoupper($student->guardian_last_education) : '-' }}</td>
                                        </tr>
                                    @endif
                                    @if (getInputStatus($setting_forms, 58))
                                        <tr>
                                            <td class="text-weight-600 text-default">{{ getInputLabel($setting_forms, 58) }}</td>
                                            <td class="text-default text-italic">{{ $student->getPhoneNumber($student->guardian_phone) }}</td>
                                        </tr>
                                    @endif
                                    @if (getInputStatus($setting_forms, 59))
                                        <tr>
                                            <td class="text-weight-600 text-default">{{ getInputLabel($setting_forms, 59) }}</td>
                                            <td class="text-default text-italic">{{ $student->getPhoneNumber($student->guardian_whatsapp) }}</td>
                                        </tr>
                                    @endif
                                    @if (getInputStatus($setting_forms, 60))
                                        <tr>
                                            <td class="text-weight-600 text-default">{{ getInputLabel($setting_forms, 60) }}</td>
                                            <td class="text-default text-italic">{{ $student->guardian_job ?? '-' }}</td>
                                        </tr>
                                    @endif
                                </table>
                            @endif

                            @if (getInputStatus($setting_forms, 62))
                                <div class="tbr_data_desc">
                                    <div class="text-weight-600 text-default mb-5">{{ getInputLabel($setting_forms, 61) }}</div>
                                    {{ $student->getFullAddress('guardian') }}
                                </div>
                            @endif
                        </div>
                    @endif

                    {{-- Data E --}}
                    <div class="tbr_label">
                        <div class="tbr_label_bullet">E</div>
                        <div class="tbr_label_block">Lainnya</div>
                    </div>
                    <div class="tbr_data">
                        <table class="mt-0 mb-25">
                            <tr>
                                <td class="text-weight-600 text-default">Tahun Ajaran</td>
                                <td class="text-default text-italic">{{ $student->student->academicYear->year ?? '-'}}</td>
                            </tr>
                            <tr>
                                <td class="text-weight-600 text-default">Jenjang</td>
                                <td class="text-default text-italic">{{ $student->level->name ?? '-'}}</td>
                            </tr>
                            <tr>
                                <td class="text-weight-600 text-default">Kelas</td>
                                <td class="text-default text-italic">Kelas {{ $student->grade ?? 'tidak diketahui'}}</td>
                            </tr>
                            <tr>
                                <td class="text-weight-600 text-default">Jurusan</td>
                                <td class="text-default text-italic">{{ $student->major_name ?? '-'}}</td>
                            </tr>
                            <tr>
                                <td class="text-weight-600 text-default">Email</td>
                                <td class="text-default text-italic">{{ $student->student->email ?? '-'}}</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <script>
            window.print();
        </script>
    </body>
</html>
