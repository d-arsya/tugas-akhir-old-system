<!doctype html>
<html>
    <head>
        <title>{{ $setting_school->name }} - {{ $registrant->fullname }}</title>
        <meta charset="UTF-8">
        <meta name="keywords" content="" />
        <meta name="description" content="" />
        <meta name="google-site-verification" content="" />
        <meta name="msvalidate.01" content="" />
        <meta name="robots" content="">
        <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />
        <link rel="shortcut icon" href="{{ $setting_school->favicon ? config('app.admin_url') . Storage::url($setting_school->favicon) : '' }}" type="image/x-icon" />
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin><link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="{{ asset('/vendor/bootstrap/css/bootstrap-3.4.1.min.css') }}" />
        <style rel="stylesheet">
            @page                       { size: auto; margin: 0mm 0mm 0mm 0mm; }
            @media print                { .invoice-body { background-color: #FFFFFF !important; } }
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
            .invoice-watermark          { position: absolute; top: 0; bottom: 0; right: auto; left: -2px; width: 100px; height: 100%; min-height: 100%; background-color: #E4007E; }
            .invoice-watermark img      { width: 100px; height: 100%; min-height: auto; z-index: 1001; margin-left: -2px; }
            .invoice-header             { padding: 10px 5px 20px 100px; margin-bottom: 16px; }
            .invoice-header img         { margin-right: 20px; }
            .invoice-wrap               { max-width: 800px; background-color: #FFFFFF; padding: 40px 40px 80px 40px; position: relative; overflow: hidden; }
            .title {
                font-size: 18px;
                text-transform: uppercase;
                letter-spacing: 4px;
                color: #E4007E !important;
                font-weight: 700;
                text-align: center;
            }
            table tr td {
                padding: 6px 16px;
                font-size: 13px !important;
                vertical-align: top !important;
                letter-spacing: .3px !important;
            }
            ul, ol {
                margin: 15px 0 15px 20px;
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
            table tr td:first-child { min-width: 180px !important; }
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
            .tbr_brand_heading {
                color: #E4007E !important;
                font-weight: 500 !important;
                display: inline-block;
            }
            .tbr_brand_heading {
                margin-top: -5px;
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
                                <img class="mb-1" style="margin-top: -10px; margin-bottom: 5px;" src="{{ config('app.admin_url') . Storage::url($setting_school->logo) }}" alt="{{ config('app.name', 'App') }}">
                            @else
                                <h2 class="tbr_brand_heading">{{ config('app.name') }}</h2>
                            @endif
                            <p class="p-0 mb-0 text-default text-weight-600" style="font-size: 14px !important; letter-spacing: 1px !important;">{{ $setting_school->name }}</p>
                            <p class="p-0 mb-0 text-grey">Telepon : +62 {{ $setting_school->phone }}</p>
                        </div>
                    </div>
                    <div class="col-xs-6">
                        <p class="p-0 m-0 text-right text-grey">
                            {{ $setting_school->full_address }}
                            {{ getDistrictName($setting_school->district_id) }}, {{ getRegencyName($setting_school->regency_id) }}
                            {{ getProvinceName($setting_school->province_id) }}
                        </p>
                    </div>
                </div>
            </div>

            <div class="invoice-body" style="width: 100%; height: 500px; padding: 0 0 20px 100px;">
                <h1 class="title mb-25">Bukti Pengumuman Santri Baru</h1>
                <p class="mb-20">Dengan ini menyatakan bahwa :</p>
                <div style="padding-left: 30px;">
                    <table class="mt-0 mb-25">
                        <tr>
                            <td class="text-weight-600 text-default">No. Pendaftaran</td>
                            <td class="text-default text-italic">{{ $registrant->registrant_id }}</td>
                        </tr>
                        <tr>
                            <td class="text-weight-600 text-default">Nama</td>
                            <td class="text-default text-italic">{{ $registrant->fullname }}</td>
                        </tr>
                        <tr>
                            <td class="text-weight-600 text-default">Keterangan</td>
                            <td class="text-default text-italic">
                                {!! $setting_annc->success_desc !!}
                            </td>
                        </tr>
                        <tr>
                            <td class="text-weight-600 text-default">Tanggal Daftar Ulang</td>
                            <td class="text-default text-italic">{{ formatDate($setting_annc->date_start, 'd F Y') }} sd. {{ formatDate($setting_annc->date_end, 'd F Y') }}</td>
                        </tr>
                        <tr>
                            <td class="text-weight-600 text-default">Berkas Daftar Ulang</td>
                            <td class="text-default text-italic">
                                {!! $setting_annc->information !!}
                            </td>
                        </tr>
                        <tr>
                            <td class="text-weight-600 text-default">Pengumuman Lainnya</td>
                            <td class="text-default text-italic">
                                {!! $setting_annc->additional_information !!}
                            </td>
                        </tr>
                    </table>
                </div>
                <p class="mb-40">Ini adalah bukti pendaftaran yang sah, dan dapat diberikan kepada yang bersangkutan untuk dipergunakan sebagaimana mestinya.</p>
                <div>
                    <div style="width: 280px; float: right;">
                        <div class="text-center">
                            <p class="mb-0 text-weight-600">Mengetahui Orang Tua atau Wali</p>
                            <p class="mb-0">Tanggal &nbsp; . . . . / . . . . . . . . . . . . . . . / . . . . . .</p>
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