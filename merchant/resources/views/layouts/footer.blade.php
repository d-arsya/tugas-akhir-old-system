<footer class="tbr_footer py-4">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-xl-8 col-lg-8">
                <div class="tbr_company_info text-center text-lg-start p-0">
                    &copy; Copyright {{ date('Y') }} {{ $setting_school->name ? $setting_school->name
                    :config('app.name', 'App') }}. All Rights Reserved.
                </div>
            </div>
            <div class="col-xl-4 col-lg-4">
                <div class="tbr_build_info text-center text-lg-end">
                    Version
                    {{-- <a href="{{ route('changelog') }}" target="_blank">1.1.1</a> --}}
                    <a href="" target="_blank">1.1.1</a>
                </div>
            </div>
        </div>
    </div>
</footer>