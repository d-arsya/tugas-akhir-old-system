<!doctype html>
<html>
	<head>
		<title>Kuitansi</title>
		<meta charset="UTF-8">
        <meta name="keywords" content="" />
        <meta name="description" content="" />
        <meta name="google-site-verification" content="" />
        <meta name="msvalidate.01" content="" />
        <meta name="robots" content="">
        <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />
        <link rel="shortcut icon" href="{{ asset('Favicon.png') }}" type="image/x-icon" />
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="{{ public_path('/porto/vendor/bootstrap/css/bootstrap-3.4.1.min.css') }}" />
        <style rel="stylesheet">
            @page                       { size: auto; margin: 30px 50px 50px 50px; }
            body                        { font-family: 'Poppins', sans-serif; line-height: 12px; font-size: 11.5px; color: #1D2127;}
            .p-0                        { padding: 0 !important; }
            .pt-10                      { padding-top: 10px !important; }
            .pt-15                      { padding-top: 15px !important; }
            .pr-10                      { padding-right: 10px !important; }
            .pr-15                      { padding-right: 15px !important; }
            .pb-10                      { padding-bottom: 10px !important; }
            .pb-15                      { padding-bottom: 15px !important; }
            .pl-10                      { padding-left: 10px !important; }
            .pl-15                      { padding-left: 15px !important; }
            .text-center                { text-align: center }
            .fw-300                     { font-weight: 300; }
            .fw-400                     { font-weight: 400; }
            .fw-500                     { font-weight: 500; }
            .fw-600                     { font-weight: 600; }
            .fw-700                     { font-weight: 700; }
            .text-small                 { font-size: 11px; line-height: 11px; }
            .title                      { font-weight: 600; letter-spacing: 3px; text-align: right; font-size: 13px; text-transform: uppercase; }
            .table-title                { font-weight: 600; letter-spacing: 2px; font-size: 13px; text-transform: uppercase; }
            .table-summary              { width: 100%; }
            .table-summary thead tr th  { border-bottom: 1px solid #1D2127 !important; }
            .table-summary tbody tr td  { border-bottom: 1px solid #1D2127 !important; }
            .table-summary tr th,
            .table-summary tr td        { padding: 3px 20px 5px; color: #1D2127; letter-spacing: .3px; }
            .watermark                  { position: absolute; top: -25px; right: -38px; }
            .trx-number                 { position: absolute; top: -20px; right: -20px; color: #FFFFFF; font-weight: 600; }
            .table-border               { border-radius: 8px; border: 1px solid #1D2127; }
            .p-logo-wrap img            { display: block; position: relative; }

            .p-logo-wrap                { padding: 15px 0 6px 0; }
            .p-identity                 { padding: 6px 0 9px 20px; }
            .p-trx-date                 { padding: 0 90px 0 0; }
            .p-trx-date-inner           { padding: 10px 0 14px 0; }
            .p-person-1                 { padding: 0 0 0 55px; }
            .p-person-2                 { padding: 0 0 0 55px; }
            
            .col-bg-watermark           { background-color: rgba(0, 255, 255, 0); }
            .col-bg-logo                { background-color: rgba(0, 255, 255, 0); }
            .col-bg-note                { background-color: rgba(0, 255, 255, 0); }
            .col-bg-identity            { background-color: rgba(0, 255, 255, 0); }
            .col-bg-trx-table           { background-color: rgba(0, 255, 255, 0); }
            .col-bg-trx-date            { background-color: rgba(0, 255, 255, 0); }
            .col-bg-trx-person-1        { background-color: rgba(0, 255, 255, 0); }
            .col-bg-trx-person-2        { background-color: rgba(0, 255, 255, 0); }
        </style>
	</head>
	<body>
        <div class="row">
            <div class="col-xs-12 p-0">
                <div class="watermark">
                    <img class="mb-1" src="{{ public_path('/assets/images/Watermark.png') }}" alt="">
                </div>
                <div class="trx-number">20210202002</div>
            </div>
        </div>

        <div class="row">
            <div class="col-xs-3 p-0">
                <div class="p-logo-wrap">
                    <img class="mb-1" src="{{ public_path('/assets/images/Dark-Logo.png') }}" alt="">
                </div>
            </div>
            <div class="col-xs-4 p-0">
                <div>
                    <div class="fw-700">PONDOK ROJA</div>
                    <div class="text-small">
                        Telpon : +6281390990019
                        <br />
                        Brumbung, Dukuh, Kec. Sukoharjo, Kabupaten Sukoharjo, Jawa Tengah 57524
                    </div>
                </div>
            </div>
            <div class="col-xs-5 p-0">
                <div class="p-identity">
                    <table>
                        <tbody>
                            <tr>
                                <td class="pr-15 fw-600">Nama</td>
                                <td>Ayana Jihye Moon</td>
                            </tr>
                            <tr>
                                <td class="pr-15 fw-600">NISP</td>
                                <td>20200100</td>
                            </tr>
                            <tr>
                                <td class="pr-15 fw-600">Kelas</td>
                                <td>1A</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-xs-12 p-0">
                <div class="title">Bukti Pembayaran</div>
            </div>
        </div>

        <div class="row">
            <div class="col-xs-12 p-0">
                <div class="pb-15">
                    <div class="table-border">
                        <table class="table-summary">
                            <thead>
                                <tr>
                                    <th style="width: 5%;" class="table-title">No</th>
                                    <th style="width: 50%;" class="table-title">Uraian Biaya</th>
                                    <th style="width: 5%;" class="table-title"></th>
                                    <th style="width: 40%;" class="table-title">Biaya</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>1</td>
                                    <td>Pendaftaran ke 1</td>
                                    <td>Rp</td>
                                    <td>200.000</td>
                                </tr>
                                <tr>
                                    <td>2</td>
                                    <td>Almari dan Bantal Guling ke 1</td>
                                    <td>Rp</td>
                                    <td>300.000</td>
                                </tr>
                                <tr>
                                    <td>3</td>
                                    <td>Kasur ke 1</td>
                                    <td>Rp</td>
                                    <td>300.000</td>
                                </tr>
                                <tr>
                                    <td>4</td>
                                    <td>Kitab ke 1</td>
                                    <td>Rp</td>
                                    <td>400.000</td>
                                </tr>
                                <tr>
                                    <td>5</td>
                                    <td>Seragam ke 1</td>
                                    <td>Rp</td>
                                    <td>800.000</td>
                                </tr>
                                <tr>
                                    <td>6</td>
                                    <td>Buku LKS ke 1</td>
                                    <td>Rp</td>
                                    <td>100.000</td>
                                </tr>
                                <tr>
                                    <td>7</td>
                                    <td>Kesantrian ke 1</td>
                                    <td>Rp</td>
                                    <td>200.000</td>
                                </tr>
                                <tr>
                                    <td>8</td>
                                    <td>Syahriyah Bulan Januari 2021</td>
                                    <td>Rp</td>
                                    <td>200.000</td>
                                </tr>
                                <tr>
                                    <td>9</td>
                                    <td>Wakaf Produktif ke 1</td>
                                    <td>Rp</td>
                                    <td>2.000.000</td>
                                </tr>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th class="table-title"></th>
                                    <th class="table-title">Total Biaya</th>
                                    <th class="table-title">Rp</th>
                                    <th class="table-title">4.500.000</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-xs-4 p-0">
                <div class="p-trx-date">
                    <div class="p-trx-date-inner">
                        <div class="text-center">Dibayar tanggal</div>
                        <div class="text-center fw-600">Selasa, 02 Januari 2020</div>
                    </div>
                </div>
            </div>
            <div class="col-xs-4 p-0">
                <div class="p-person-1">
                    <div class="text-center">Petugas</div>
                    <br />
                    <br />
                    <div class="text-center">( . . . . . . . . . . . . . . . . . . . . . . . . . . . . . . )</div>
                </div>
            </div>
            <div class="col-xs-4 p-0">
                <div class="p-person-2">
                    <div class="text-center">Penyetor</div>
                    <br />
                    <br />
                    <div class="text-center">( . . . . . . . . . . . . . . . . . . . . . . . . . . . . . . )</div>
                </div>
            </div>
        </div>
    </body>
</html>