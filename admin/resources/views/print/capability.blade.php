<!doctype html>
<html>
    <head>
        <title>{{ $setting_school->name ? $setting_school->name : config('app.name') }} - {{ $registrant->fullname ?? 'Roja' }}</title>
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
                font-size: 24px;
                text-transform: uppercase;
                letter-spacing: 4px;
                color: #E4007E !important;
                font-weight: 600;
                text-align: center;
            }
            .table-style                      { margin-bottom: 20px; border-radius: 10px; overflow: hidden; border: 2px solid #F4F7F0; background-color: #E4007E !important; }
            .cost-table                       { width: 100%; margin-bottom: 0; }
            .cost-table thead tr              { background-color: #F4F7F0 !important; color: #FFFFFF; }
            .cost-table tbody tr              { background-color: #FFFFFF !important; }
            .cost-table tr:first-child,
            .cost-table tr:first-child th     { border-bottom: none; border-top: none; }
            .cost-table tr th                 { background-color: #E4007E !important; color: #FFFFFF !important; font-weight: normal; -webkit-print-color-adjust: exact; padding: 12px 20px; border-bottom: none !important; }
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
            .parent-table tr td:first-child, .student-table tr td:first-child { min-width: 240px !important; }
            .cost-table tr td:first-child { min-width: 50px !important; padding: 12px 20px; }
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
                <h1 class="title mb-25">LEMBAR KESANGGUPAN BIAYA <br> PENDIDIKAN SANTRI</h1>
                <p class="text-center">Bismillahirrahmanirrahim</p>
                <br>
                <p>Yang bertanda tangan dibawah ini:</p>
                <div style="padding-left: 30px;">
                    <table class="parent-table mt-0 mb-25">
                        <tr>
                            <td class="text-weight-600 text-default">Nama</td>
                            <td class="text-default text-italic">{{ $student_grade->father_fullname }}</td>
                        </tr>
                        <tr>
                            <td class="text-weight-600 text-default">Alamat</td>
                            <td class="text-default text-italic">
                                {{ $student_grade->family_street }}, RT {{ $student_grade->family_rt }}, RW {{ $student_grade->family_rw }}, Dusun {{ $student_grade->family_sub_village }}, Kelurahan {{ $student_grade->family_village }},
                            {{ getDistrictName($student_grade->family_district_id) }}, {{ getRegencyName($student_grade->family_regency_id) }}
                            {{ getProvinceName($student_grade->family_province_id) }}
                            </td>
                        </tr>
                        <tr>
                            <td class="text-weight-600 text-default">Pekerjaan</td>
                            <td class="text-default text-italic">
                                {{ $student_grade->father_job }}
                            </td>
                        </tr>
                        <tr>
                            <td class="text-weight-600 text-default">Nomor Telepon</td>
                            <td class="text-default text-italic">+62 {{ $student_grade->father_phone }}</td>
                        </tr>
                    </table>
                </div>
                <p>Orang Tua atau Wali dari:</p>
                <div style="padding-left: 30px;">
                    <table class="student-table mt-0 mb-25">
                        <tr>
                            <td class="text-weight-600 text-default">Nama Santri</td>
                            <td class="text-default text-italic">{{ $student_grade->fullname }}</td>
                        </tr>
                        <tr>
                            <td class="text-weight-600 text-default">Sekolah Asal</td>
                            <td class="text-default text-italic">{{ $student_grade->school_name }}</td>
                        </tr>
                    </table>
                </div>
                <p>Menyatakan bersedia dan sanggup membayar biaya administrasi pendidikan anak kami di {{ $setting_school->name ? $setting_school->name : config('app.name') }} tahun pembelajaran {{ $student_grade->current_academic_year }} dengan rincian sebagai berikut:</p>
            </div>
            <div class="invoice-body" style="width: 100%; padding: 0 0 20px 100px;">
                <div class="table-style">
                    <table class="table tbr_table table-hover cost-table" style="width: 100%; margin-top: 10px;">
                        <tbody>
                            <tr>
                                <th>No</th>
                                <th>Uraian Biaya</th>
                                <th>Kesanggupan</th>
                                <th>Periode</th>
                            </tr>
                            @foreach ($accountancies as $key => $accountancy)
                                <tr>
                                    <td>{{ $key + 1 }}</td>
                                    <td>{{ $accountancy->name }}</td>
                                    <td>{{ 'Rp ' . number_format($accountancy->pivot->amount, 0, ",", ".") }}</td>
                                    <td>{{ $accountancy->getStudentCostTerm($academic_year->id, 'translate_period') }}</td>
                                </tr>
                            @endforeach
                            <tr>
                                <th></th>
                                <th>Total Biaya</th>
                                <th>{{ 'Rp ' . number_format($total, 0, ",", ".") }}</th>
                                <th></th>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <br>
                <div>
                    <div style="margin-top: 20px; width: 280px; display: inline-flex;">
                        <div class="text-center">
                            <p class="mb-0 text-weight-600">Mengetahui</p>
                            <p class="mb-0">Mudir Pondok</p>
                            <br /><br /><br /><br />
                            <p class="mb-0">( . . . . . . . . . . . . . . . . . . . . . . . . . . . . . ) </p>
                            <p class="mb-0">Nama Mudir Pondok</p>
                        </div>
                    </div>
                    <div style="width: 280px; float: right; display: inline-flex;">
                        <div class="text-center">
                            <p class="mb-0">Sukoharjo &nbsp; . . . . / . . . . . . . . . . . . . . . / . . . . . .</p>
                            <p class="mb-0 text-weight-600">Mengetahui</p>
                            <p class="mb-0">Orang Tua atau Wali</p>
                            <br /><br /><br /><br />
                            <p class="mb-0">( . . . . . . . . . . . . . . . . . . . . . . . . . . . . . ) </p>
                            <p class="mb-0">Nama Orang Tua atau Wali</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <script>
            window.print();
        </script>
    </body>
</html>
