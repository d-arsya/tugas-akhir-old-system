@extends('layouts.app')
@section('title')
    Register
@endsection
@section('content')
    <div class="container">
        <div class="row">
            <div class="col">
                <div class="tbr_bg_glass tbr_rounded-30 px-4 pt-4 pt-md-5 pb-0">
                    <div class="row justify-content-center">
                        <div class="col-xl-9 col-lg-10 col-md-10 col-sm-12 col-12">
                            <div class="alert tbr_alert-warning d-flex justify-content-start align-items-center mb-4" role="alert">
                                Maaf, kami belum membuka pendaftaran santri baru jalur regular maupun jalur indent. Stay Tuned!
                            </div>
                        </div>
                    </div>
                    <div class="row justify-content-center">
                        <div class="col-xl-6 col-lg-6 col-md-8 col-sm-12 col-12">
                            <div class="text-center">
                                <img src="{{ asset('assets/svg/illustration/No-Activity.svg') }}" class="m-auto w-100" alt="No Activity">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('blockfoot')
    <script src="{{ asset('assets/js/register/save-data-to-session.js') }}"></script>
    <script src="{{ asset('assets/js/register/submit-data.js') }}"></script>
    <script>
        $("select").select2();
    </script>
@endsection