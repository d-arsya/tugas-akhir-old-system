<!doctype html>
<html>
	<head>
		<title>Kesanggupan</title>
		<meta charset="UTF-8">
        <meta name="keywords" content="" />
        <meta name="description" content="" />
        <meta name="google-site-verification" content="" />
        <meta name="msvalidate.01" content="" />
        <meta name="robots" content="">
        <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />
        <link rel="shortcut icon" href="{{ asset('Favicon.png') }}" type="image/x-icon" />
        <link rel="preconnect" href="https://fonts.gstatic.com">
        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="{{ public_path('/porto/vendor/bootstrap/css/bootstrap-3.4.1.min.css') }}" />
        <style rel="stylesheet">
            @page                       { size: auto; margin: 0mm 0mm 0mm 0mm; }
            body                        { font-family: 'Poppins', sans-serif; line-height: 15px; font-size: 14px; color: #444444; margin-top: 1cm; }
            .h1                         { font-size: 36px; font-weight: 700; }
            .h2                         { font-size: 32px; font-weight: 700; }
            .h3                         { font-size: 28px; font-weight: 700; }
            .h4                         { font-size: 24px; font-weight: 700; }
            .h5                         { font-size: 20px; font-weight: 700; }
            .h6                         { font-size: 16px; font-weight: 700; }
            p, span, b, i               {
                                            color: #777777 !important;
                                            line-height: 21px !important;
                                            font-size: 13px !important;
                                            font-weight: 400 !important;
                                            letter-spacing: .3px !important;
                                        }
            .p-0                        { padding: 0 !important; }
            .pr-1                       { padding-right: 10px !important; }
            .pr-2                       { padding-right: 20px !important; }
            .m-0                        { margin: 0 !important; }
            .mb-0                       { margin-bottom: 0px !important; }
            .mb-1                       { margin-bottom: 10px !important; }
            .mb-2                       { margin-bottom: 20px !important; }
            .mb-3                       { margin-bottom: 30px !important; }
            .mb-4                       { margin-bottom: 40px !important; }
            .title                      {
                                            font-size: 20px;
                                            text-transform: uppercase;
                                            letter-spacing: 4px;
                                            color: #E4007E !important;
                                            font-weight: 600;
                                            text-align: center;
                                        }
            .float-left                 { float: left !important; }
            .float-right                { float: right !important; }
            .clearfix                   { display: block; clear: both; content: ""; }
            .text-default               { color: #777777 !important; }
            .text-danger                { color: #E91D62 !important; }
            .text-orange                { color: #FF6A00 !important; }
            .text-primary               { color: #2970FA !important; }
            .text-purple                { color: #7A69E6 !important; }
            .text-success               { color: #47A447 !important; }
            .help-block                 { color: #777777 !important; }
            .text-grey                  { color: #ABB4BE !important; }
            .text-center                { text-align: center; }
            .text-right                 { text-align: right; }
            .text-left                  { text-align: left; }
            .text-italic                { font-style: italic !important; }
            .text-weight-600            { font-weight: 600 !important; }
            .invoice-watermark          { position: fixed; top: 0; left: 0; bottom: 0; width: 100px; height: 100%; min-height: 1050px; }
            .invoice-header             { padding: 0 70px 20px 100px; margin-top: -10px ;margin-bottom: 10px; }
            .invoice-body               { padding: 0 0 20px 100px; }
            .invoice-summary            { margin: -15px 0 10px 0; }
            .invoice-summary-content    { max-width: 250px; }
            .invoice-item               { padding: 20px 0 0 0; }
            .invoice-item .help-block   { margin: 4px 0 4px 0; }
            .invoice-title              { margin: 0 0 -10px 0; font-size: 18px; letter-spacing: 2px; }
            .invoice-code               { margin: 0 0 14px 0; }
            .invoice-to                 { padding-left: 40px; padding-right: 10px; }
            .invoice-id                 { margin-bottom: 4px; }
            .invoice-address            { padding-right: 8px; }
            .invoice-brand              { font-size: 16px; }
            .invoice-wrap               { min-width: 730px; min-height: 987px; padding: 0 40px 60px; }
            .company-info .h6           { margin: 6px 0 6px 0; }
            .tbr_brand_heading          { margin-top: -5px;}
            .table-style                { margin-bottom: 20px; border-radius: 10px; overflow: hidden; border:0px solid #FFFFFF; background-color: #E4007E; }
            table                       { width: 100%; margin-bottom: 0; }
            table thead tr              { background-color: #E4007E !important; }
            table tbody tr              { background-color: #FFFFFF !important; }
            table tr:first-child,
            table tr:first-child th     { border-bottom: none !important;}
            table tr:nth-child(2),
            table tr:nth-child(2) th    {border-top: none !important;}
            table tr th                 { background-color: #E4007E !important; color: #FFFFFF; font-weight: normal; -webkit-print-color-adjust: exact; padding: 12px 20px; border-bottom: none !important; }
            .cost-table tr td           { padding: 12px 20px; border-bottom: 1px #ddd solid; border-right: none !important; border-top: none !important; border-left: none !important; }
            .student-table tr td        { padding: 6px 16px; font-size: 13px !important; vertical-align: top !important; letter-spacing: .3px !important; }
            .student-table tr td:first-child { width: 240px !important; }
            #watermark                  { position: fixed; top: 0; bottom: 0; left: 0; width: 100px; height: 1130px; z-index: -1000; }
        </style>
	</head>
	<body>
        <div id="watermark">
            <img src="{{ public_path('/assets/images/capability-bg.png') }}" height="100%" width="100%" />
        </div>
        <div class="invoice-wrap">
            <div class="invoice-header">
                <div class="row clearfix">
                    <div class="col-xs-6">
                        @if ($setting_school->logo)
                            <img class="mb-1" src="{{ storage_path('app/public/'.$setting_school->logo) }}" alt="{{ $setting_school->name }}">
                        @else
                            <h2 class="tbr_brand_heading">{{ config('app.name') }}</h2>
                        @endif
                        <p class="p-0 mb-0 text-default text-weight-600" style="font-size: 14px !important; letter-spacing: 1px !important;">{{ $setting_school->name ?? config('app.name', 'App') }}</p>
                        <p class="p-0 mb-0 text-grey">Telepon : +62 {{ $setting_school->phone }}</p>
                    </div>
                    <div class="col-xs-6">
                        <p class="p-0 m-0 text-right text-grey">
                            {{ $setting_school->school_full_address }}
                        </p>
                    </div>
                </div>
            </div>

            <div class="invoice-body">
                <div class="row clearfix">
                    <h1 class="title mb-25">LEMBAR KESANGGUPAN BIAYA <br> PENDIDIKAN SANTRI</h1>
                    <p class="text-center">Bismillahirrahmanirrahim</p>
                    <br>
                    <p>Yang bertanda tangan dibawah ini:</p>
                    <div style="padding-left: 30px;">
                        <table class="student-table mt-0 mb-25">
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
            </div>

            <div class="invoice-body" style="padding-right: 18px !important;">
                <div class="table-style">
                    <table class="cost-table" cellspacing="0">
                        <thead>
                        </thead>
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
                        </tbody>
                        <tfoot>
                            <tr>
                                <th></th>
                                <th>Total Biaya</th>
                                <th>{{ 'Rp ' . number_format($total, 0, ",", ".") }}</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
                <br>
                <div class="row">
                    <div class="col-xs-6" style="width: 280px;">
                        <div class="text-center" style="margin-top: 35px;">
                            <p class="mb-0 text-weight-600">Mengetahui</p>
                            <p class="mb-0">Mudir Pondok</p>
                            <br /><br /><br /><br />
                            <p class="mb-0">( . . . . . . . . . . . . . . . . . . . . . . . . . . . . . ) </p>
                            <p class="mb-0">Nama Mudir Pondok</p>
                        </div>
                    </div>
                    <div class="col-xs-6" style="width: 280px; float: right;">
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
    </body>
</html>
