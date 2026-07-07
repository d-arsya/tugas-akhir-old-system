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
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,400;0,600;1,400;1,600&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="{{ asset('/porto/vendor/bootstrap/css/bootstrap-3.4.1.min.css') }}" />
        <style rel="stylesheet">
            @page { size: A5 landscape; margin-bottom: 20mm; }
            @media print {
                .invoice-body { background-color: #FFFFFF !important; }
                .tbr_wrap_contents { background-color: #FFFFFF !important; }
                .tbr_label .tbr_label_block { background-color: #E4007E !important; }
                .tbr_label .tbr_label_bullet { background-color: #8DC31E !important; }
                table { page-break-after:auto }
                tr    { page-break-inside:avoid; page-break-after:auto }
                td    { page-break-inside:avoid; page-break-after:auto }
            }
            body {
                -webkit-print-color-adjust: exact !important;
                -moz-box-shadow: exact !important;
                color-adjust: exact !important;
                background-color: #EEEEEE;
                margin: 0 !important;
            }
            body, p, span, b, i {
                color: #000000 !important;
                font-family: 'Poppins SemiBold', sans-serif !important;
                line-height: 21px !important;
                font-size: 13px !important;
                font-weight: 400 !important;
                letter-spacing: .3px !important;
            }
            .invoice-watermark          { position: fixed; top: 0; bottom: 0; right: auto; left: -2px; width: 100px; height: 100%; min-height: 100%; background-color: #E4007E; z-index: 1000; }
            .invoice-watermark img      { width: 100px; height: 100%; min-height: auto; z-index: 1001; margin-left: -2px; }
            /* .invoice-header          { padding: 10px 5px 0px 40px;} */
            .invoice-header img         { margin-right: 20px; }
            .invoice-wrap               { background-color: #FFFFFF; padding: 40px 40px 40px 40px; position: relative; overflow: hidden; }
            .title-table {
                font-size: 12px;
                text-transform: uppercase;
                letter-spacing: 4px;
                color: #000000 !important;
                font-weight: 600;
            }
            .title {
                font-size: 24px;
                text-transform: uppercase;
                letter-spacing: 4px;
                color: #000000 !important;
                font-weight: 600;
                text-align: right;
            }
            .table-style                { margin-bottom: 20px; border-radius: 10px; overflow: hidden; border: 1px solid #000000; background-color: #ffffff; }
            table                       { width: 100%; margin-bottom: 0; page-break-after:auto}
            table tbody tr              { background-color: #FFFFFF !important; page-break-inside:avoid; page-break-after:auto}
            .cost-table                 { margin: 1rem 0 1rem 0 }
            .cost-table tbody tr:not(:last-child) td     { border-bottom: 1px solid #000000}
            /* table tr:first-child, */
            /* table tr:first-child th     { border-bottom: none; } */
            table tr th                 { background-color: #ffffff !important; color: #000000; font-weight: normal; -webkit-print-color-adjust: exact; padding: 5px 20px; }
            .cost-table tr td           { padding: 5px 20px; }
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
            .parent-table tr td:first-child, .student-table tr td:first-child { min-width: 20px !important; }
            .cost-table tr td:first-child { min-width: 50px !important; padding: 5px 20px; }
            .text-default    { color: #000000 !important; }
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
                color: #000000 !important;
                font-weight: 500 !important;
                display: inline-block;
            }
            .tbr_brand_heading {
                margin-top: 40px;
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
            img {
                filter: brightness(0%);
            }
            #content {
                position: relative;
            }
            #content img {
                position: absolute;
                top: 0;
                right: 0;
                z-index: 1;
            }
            #content div {
                position: absolute;
                top: 8px;
                right: 14px;
                color: #ffffff !important;
                z-index: 1;
            }

            .company-info {
                display: flex;
                margin-top: 25px;
            }
        </style>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/paper-css/0.3.0/paper.css">
    </head>
    <body class="A5 landscape">
        <div id="content">
            <img src="{{ asset('assets/images/Watermark.png') }}" class="ribbon"/>
            <div>{{ $transaction->student_transaction_code }}</div>
        </div>
        <div class="invoice-wrap">
            <div class="invoice-header">
                <div class="row clearfix">
                    <div class="col-xs-3">
                        <div class="company-info">
                            @if ($setting_school->logo)
                                <img class="mb-1" src="{{ Storage::url($setting_school->logo) }}" alt="{{ $setting_school->name }}">
                            @else
                                <h2 class="tbr_brand_heading">{{ config('app.name') }}</h2>
                            @endif
                        </div>
                    </div>
                    <div class="col-xs-4">
                        <p class="p-0 m-0">
                            {{ $setting_school->name ?? config('app.name', 'App') }} <br>
                            Telepon : +62 {{ $setting_school->phone }} <br>
                            {{ $setting_school->school_invoice_address }}
                        </p>
                    </div>
                    <div class="col-xs-5">
                        <table class="student-table mt-0 mb-25">
                            <tr>
                                <td class="text-weight-600 text-default">Nama</td>
                                <td class="text-default text-italic">{{ $studentGrade->fullname }}</td>
                            </tr>
                            <tr>
                                <td class="text-weight-600 text-default">NISP</td>
                                <td class="text-default text-italic">{{ $studentGrade->student->nis }}</td>
                            </tr>
                            <tr>
                                <td class="text-weight-600 text-default">Kelas</td>
                                <td class="text-default text-italic">{{ $studentGrade->grade }} {{ $studentGrade->sub_grade }}</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>

            <div class="invoice-body">
                <p class="title text-weight-600">BUKTI PEMBAYARAN</p>
            </div>
            <div class="invoice-body">
                <div class="table-style">
                    <table class="cost-table" cellspacing="0">
                        <tbody>
                            <tr>
                                <td>No</td>
                                <td>Uraian Biaya</td>
                                <td>Biaya</td>
                            </tr>
                            @foreach ($invoices as $key => $invoice)
                            <tr>
                                <td>{{ $key + 1 }}</td>
                                <td>{{ $invoice->name }}</td>
                                <td>{{ 'Rp ' . number_format($amount[$key], 0, ",", ".") }}</td>
                            </tr>
                            {{-- @if ($total_amount > $transaction->amount)
                                <tr>
                                    <td>{{ $key + 1 }}</td>
                                    <td>{{ $invoice->name }}</td>
                                    <td>{{ 'Rp ' . number_format($transaction->amount, 0, ",", ".") }}</td>
                                </tr>
                            @else
                                <tr>
                                    <td>{{ $key + 1 }}</td>
                                    <td>{{ $invoice->name }}</td>
                                    <td>{{ 'Rp ' . number_format($invoice->payment_metdod == 'installment' ? $total[$key] : $invoice->amount, 0, ",", ".") }}</td>
                                </tr>
                            @endif --}}
                            @endforeach
                            <tr>
                                <td></td>
                                <td>Total Biaya</td>
                                <td>{{ 'Rp ' . number_format($total_amount, 0, ",", ".") }}</td>
                                {{-- @if ($total_amount > $transaction->amount)
                                    <td>{{ 'Rp ' . number_format($transaction->amount, 0, ",", ".") }}</td>
                                @else
                                @endif --}}
                            </tr>
                        </tbody>
                    </table>
                </div>
                <br>
                <div>
                    <div class="row">
                        <div class="col-xs-4" >
                            <div class="text-center">
                                <p>Dibayar Tanggal</p>
                                {{ formatDate($transaction->paid_at, 'l \,\ d F Y') }}
                            </div>
                        </div>
                        <div class="col-xs-8">
                            <div style="width: 186px; float: right; display: inline-flex;">
                                <div class="text-center">
                                    <p class="mb-0">Petugas</p>
                                    <br /><br />
                                    <p class="mb-0">( . . . . . . . . . . . . . . . . . . . . . .  ) </p>
                                </div>
                            </div>
                            <div style="width: 186px; float: right; display: inline-flex;">
                                <div class="text-center">
                                    <p class="mb-0">Penyetor</p>
                                    <br /><br />
                                    <p class="mb-0">( . . . . . . . . . . . . . . . . . . . . . .  ) </p>
                                </div>
                            </div>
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
