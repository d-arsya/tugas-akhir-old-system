<div class="row tbr_dashboard align-items-center justify-content-between py-0 mb-2">
    <div class="col-lg-8">
        <div class="tbr_chart_heading d-flex align-items-center justify-content-start">
            <img class="mr-2" src="{{ asset('assets/svg/icons/heading_primary_chart.svg') }}" alt="Secondary Chart">
            <div class="tbr_title">
                <h3 class="tbr_card_title my-0">Statistik Pendaftaran Santri Baru</h3>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
            <form action="{{ route('dashboard.index') }}" id="student_filter" method="GET">
            <div class="d-block d-lg-flex justify-content-lg-end">
                <div class="form-group tbr_summary_widget_filter my-3 my-lg-0">
                    <select
                        class="form-control"
                        name="summary_academic_year"
                        id="summary_academic_year"
                        autocomplete="off"
                        data-plugin-selectTwo
                        data-plugin-options='{"width": "resolve"}'
                        onchange="document.getElementById('student_filter').submit();"
                    >
                        <option value="" selected title="Select" id="academic_year">Semua Tahun Ajaran</option>
                        @foreach ($academic_years as $academic_year)
                            <option value="{{ $academic_year->id }}" {{ $academic_year_id == $academic_year->id ? 'selected' : '' }} title="Select">{{ $academic_year->year }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="row tbr_dashboard py-0">
    <div class="col-xl-4 col-lg-4 col-md-6 col-sm-6 col-12">
        <a href="{{ route('registrant.index') }}" class="tbr_widget tbr_widget-primary mb-3" anim="ripple">
            <div class="tbr_widget_icon">
                <svg xmlns="http://www.w3.org/2000/svg" id="Group_2976" data-name="Group 2976" width="32.265" height="32.265" viewBox="0 0 32.265 32.265">
                    <path id="Path_83" data-name="Path 83" d="M0,0H32.265V32.265H0Z" fill="none" fill-rule="evenodd"/>
                    <path id="Path_84" data-name="Path 84" d="M22.477,17.788a4.033,4.033,0,1,1,4.033-4.033A4.033,4.033,0,0,1,22.477,17.788Zm-12.1-4.033a5.378,5.378,0,1,1,5.378-5.378A5.378,5.378,0,0,1,10.378,13.755Z" transform="translate(1.722 1.033)" fill="#fff" opacity="0.3"/>
                    <path id="Path_85" data-name="Path 85" d="M23.663,15.69c4.58.05,8.319,2.365,8.6,7.259a.685.685,0,0,1-.729.807H26.35A13.384,13.384,0,0,0,23.663,15.69ZM0,22.678C.522,16.262,5.73,13,12.077,13,18.514,13,23.8,16.083,24.2,22.68a.923.923,0,0,1-1.01,1.076H.978A1.488,1.488,0,0,1,0,22.678Z" transform="translate(0 4.477)" fill="#fff"/>
                </svg>
            </div>
            <div class="tbr_widget_content">
                <div class="tbr_widget_info tbr_weight-bold">{{ $countPSB[0] }}</div>
                <div class="tbr_widget_desc">Total pendaftar</div>
            </div>
        </a>
    </div>
    <div class="col-xl-4 col-lg-4 col-md-6 col-sm-6 col-12">
        <a href="{{ route('registrant.index') }}" class="tbr_widget tbr_widget-secondary mb-3" anim="ripple">
            <div class="tbr_widget_icon">
                <svg xmlns="http://www.w3.org/2000/svg" id="Group_2976" data-name="Group 2976" width="32.265" height="32.265" viewBox="0 0 32.265 32.265">
                    <path id="Path_83" data-name="Path 83" d="M0,0H32.265V32.265H0Z" fill="none" fill-rule="evenodd"/>
                    <path id="Path_84" data-name="Path 84" d="M22.477,17.788a4.033,4.033,0,1,1,4.033-4.033A4.033,4.033,0,0,1,22.477,17.788Zm-12.1-4.033a5.378,5.378,0,1,1,5.378-5.378A5.378,5.378,0,0,1,10.378,13.755Z" transform="translate(1.722 1.033)" fill="#fff" opacity="0.3"/>
                    <path id="Path_85" data-name="Path 85" d="M23.663,15.69c4.58.05,8.319,2.365,8.6,7.259a.685.685,0,0,1-.729.807H26.35A13.384,13.384,0,0,0,23.663,15.69ZM0,22.678C.522,16.262,5.73,13,12.077,13,18.514,13,23.8,16.083,24.2,22.68a.923.923,0,0,1-1.01,1.076H.978A1.488,1.488,0,0,1,0,22.678Z" transform="translate(0 4.477)" fill="#fff"/>
                </svg>
            </div>
            <div class="tbr_widget_content">
                <div class="tbr_widget_info tbr_weight-bold">{{ $countPSB[1] }}</div>
                <div class="tbr_widget_desc">Total diterima</div>
            </div>
        </a>
    </div>
    <div class="col-xl-4 col-lg-4 col-md-6 col-sm-6 col-12">
        <a href="{{ route('registrant.index') }}" class="tbr_widget tbr_widget-danger mb-3" anim="ripple">
            <div class="tbr_widget_icon">
                <svg xmlns="http://www.w3.org/2000/svg" id="Group_2976" data-name="Group 2976" width="32.265" height="32.265" viewBox="0 0 32.265 32.265">
                    <path id="Path_83" data-name="Path 83" d="M0,0H32.265V32.265H0Z" fill="none" fill-rule="evenodd"/>
                    <path id="Path_84" data-name="Path 84" d="M22.477,17.788a4.033,4.033,0,1,1,4.033-4.033A4.033,4.033,0,0,1,22.477,17.788Zm-12.1-4.033a5.378,5.378,0,1,1,5.378-5.378A5.378,5.378,0,0,1,10.378,13.755Z" transform="translate(1.722 1.033)" fill="#fff" opacity="0.3"/>
                    <path id="Path_85" data-name="Path 85" d="M23.663,15.69c4.58.05,8.319,2.365,8.6,7.259a.685.685,0,0,1-.729.807H26.35A13.384,13.384,0,0,0,23.663,15.69ZM0,22.678C.522,16.262,5.73,13,12.077,13,18.514,13,23.8,16.083,24.2,22.68a.923.923,0,0,1-1.01,1.076H.978A1.488,1.488,0,0,1,0,22.678Z" transform="translate(0 4.477)" fill="#fff"/>
                </svg>
            </div>
            <div class="tbr_widget_content">
                <div class="tbr_widget_info tbr_weight-bold">{{ $countPSB[2] }}</div>
                <div class="tbr_widget_desc">Total tidak diterima</div>
            </div>
        </a>
    </div>
</div>