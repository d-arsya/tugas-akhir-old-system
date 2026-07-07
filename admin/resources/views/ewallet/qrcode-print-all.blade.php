<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Print QR Code</title>
    <style>
        @media print {
            @page{
                size: A4;
                margin-top: 2.5cm;
            }
        }
    </style>
    <link rel="stylesheet" href="{{ asset('porto/vendor/bootstrap/css/bootstrap.min.css') }}">
</head>
<body>
    <div class="container-fluid d-flex justify-content-center">
        <div style="max-width: 990px;">
        <div class="d-flex flex-wrap justify-content-start align-items-center" id="tbr_qrcode">
            @foreach($students as $student)
                <div class="flex-column d-flex justify-content-start align-items-center" style="margin-bottom: 1cm; margin-left: 40px; margin-right:40px">
                    {!! QrCode::size(250)->errorCorrection("Q")->generate($student->nis); !!}
                    <p class="mt-3 mb-0">{{ optional($student->studentGrades()->firstWhere('grade_status', 'active'))->fullname ?? '-' }}</p>
                    <p class="text-center mb-0">{{ $student->nis }}</p>
                </div>
            @endforeach
        </div>
    </div>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function(){
            window.print();
        }, false);
    </script>
</body>
</html>
