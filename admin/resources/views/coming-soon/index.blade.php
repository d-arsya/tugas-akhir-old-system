@extends('layouts.app')
@section('title', 'Coming Soon')
@section('content')
    @include('coming-soon.partials.page-header')
    <div class="row">
        <div class="col">
            <div class="text-center mb-4">
                <div class="tbr_text-default">
                    <h2 class="tbr_weight-light mb-3 mb-lg-4">Coming Soon</h2>
                </div>
                Halaman ini sedang dalam masa pengembangan. Mohon maaf atas ketidaknyamanannya.
            </div>
            <div class="row justify-content-center">
                <div class="col-xl-7 col-lg-7 col-md-10 col-sm-12 col-12">
                    <div class="text-center">
                        <div id="coming-soon"></div>
                        <script>
                            const comingSoon = localStorage.getItem('theme');

                            if (comingSoon ==  "dark") {
                                document.getElementById("coming-soon").innerHTML = '<img class="w-100" src="{{ asset("assets/svg/illustration/Coming-Soon-Night.svg") }}" alt="Coming Soon">';
                            } else {
                                document.getElementById("coming-soon").innerHTML = '<img class="w-100" src="{{ asset("assets/svg/illustration/Coming-Soon-Light.svg") }}" alt="Coming Soon">';
                            }
                        </script>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection