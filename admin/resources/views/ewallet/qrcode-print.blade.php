<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Print QR Code</title>
    <link rel="stylesheet" href="{{ asset('porto/vendor/bootstrap/css/bootstrap.min.css') }}">
</head>
<body>
    <div class="container">
        <div class="d-flex justify-content-center my-5" id="tbr_qrcode">
            {!! QrCode::size(500)->errorCorrection("Q")->generate($ewallet->unique_id); !!}
        </div>
        <p class="mt-3 mb-0 text-center">{{ $ewallet->ewalletable_type == 'App\Models\Student' ? 'NISP ' . $ewallet->ewalletable->nis : 'No Merchant ' . $ewallet->unique_id }}</p>
    </div>
    <script>
        window.print();
    </script>
</body>
</html>