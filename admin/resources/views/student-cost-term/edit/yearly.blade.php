<div
    id="yearly-option"
    {{ $studentCostTerm->period == 'yearly' ? '' : 'hidden' }}
>
    <div class="row no-gutters align-items-center mb-4">
        <div class="col-md-5">
            <div class="control-label mb-3 mb-md-0 mr-3" for="cost">
                <span class="help-block font-weight-bold m-0">Tagihan dibuat dalam siklus</span>
            </div>
        </div>
        <div class="col-md-7">
            <div class="label-date">
                <div class="tbr_label tbr_label-primary" id="month-count-yearly">0</div>
                <div class="tbr_label tbr_label-primary">/</div>
                <div class="tbr_label tbr_label-primary" id="year-count-yearly">0</div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-10">
            <div
                class="input-daterange daterange-yearly input-group tbr_fix_ig mb-3"
                data-plugin-datepicker
            >
                <span class="input-group-prepend p-0">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
                        <g id="Layer_2" data-name="Layer 2" opacity="0.5">
                            <g id="calendar">
                                <rect id="Rectangle_543" data-name="Rectangle 543" width="24" height="24" fill="#abb4be" opacity="0"/>
                                <path id="Path_101" data-name="Path 101" d="M18,4H17V3a1,1,0,0,0-2,0V4H9V3A1,1,0,0,0,7,3V4H6A3,3,0,0,0,3,7V19a3,3,0,0,0,3,3H18a3,3,0,0,0,3-3V7a3,3,0,0,0-3-3ZM6,6H7V7A1,1,0,0,0,9,7V6h6V7a1,1,0,0,0,2,0V6h1a1,1,0,0,1,1,1v4H5V7A1,1,0,0,1,6,6ZM18,20H6a1,1,0,0,1-1-1V13H19v6A1,1,0,0,1,18,20Z" fill="#abb4be"/>
                                <circle id="Ellipse_41" data-name="Ellipse 41" cx="1" cy="1" r="1" transform="translate(7 15)" fill="#abb4be"/>
                                <path id="Path_102" data-name="Path 102" d="M16,15H12a1,1,0,0,0,0,2h4a1,1,0,0,0,0-2Z" fill="#abb4be"/>
                            </g>
                        </g>
                    </svg>
                </span>
                <input
                    type="text"
                    name="date_start_yearly"
                    id="date_start_yearly"
                    class="form-control"
                    autocomplete="off"
                    value="{{ $studentCostTerm->period == 'yearly' ? $studentCostTerm->date_start : '' }}"
                >
                <span class="tbr_ig_center">
                    Sampai
                </span>
                <input
                    type="text"
                    name="date_end_yearly"
                    id="date_end_yearly"
                    class="form-control tbr_last_input"
                    autocomplete="off"
                    value="{{ $studentCostTerm->period == 'yearly' ? $studentCostTerm->date_end : '' }}"
                >
            </div>
        </div>
    </div>
    <div class="form-group">
        <label
            class="control-label"
            for="year_bill"
        >
            <span class="help-block">Ditagihkan setiap</span>
        </label>
        <div class="row">
            <div class="col-md-8">
                <div class="input-group tbr_fix_period">
                    <input
                        type="number"
                        min="1"
                        max="99"
                        name="year_bill"
                        id="year_bill"
                        class="form-control"
                        spellcheck="false"
                        value="{{ $studentCostTerm->period == 'yearly' ? round($studentCostTerm->time_span / 365) : '' }}"
                    >
                    <div class="input-group-append tbr_text-grey">Tahun sekali</div>
                </div>
            </div>
        </div>
    </div>
    <div class="form-group">
        <label class="control-label">
            <span class="help-block">Tentukan tanggal jatuh tempo</span>
        </label>
        <div class="row no-gutters">
            <div class="col-10 mr-2">
                <div class="row">
                    <div class="col-md-4 pr-md-2 mb-2 mb-md-0">
                        <div class="form-group">
                            <select
                                name="year_of_year"
                                id="year_of_year"
                                class="form-control"
                                data-plugin-selectTwo
                            >
                                <option
                                    value=""
                                    selected
                                >Tahun ke</option>
                                @if ($studentCostTerm->period == 'yearly')
                                    @for ($i = 1; $i <= round($studentCostTerm->time_span / 365); $i++)
                                        <option
                                            value="{{ $i }}"
                                            {{ $studentCostTerm->year_of == $i ? 'selected' : '' }}
                                        >{{ $i }}</option>
                                    @endfor
                                @endif
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4 px-md-2 mb-2 mb-md-0">
                        <div class="form-group">
                            <select
                                name="month_of_year"
                                id="month_of_year"
                                class="form-control"
                                data-plugin-selectTwo
                            >
                                <option
                                    value=""
                                    selected
                                >Bulan ke</option>
                                @if ($studentCostTerm->period == 'yearly')
                                    @for ($i = 1; $i <= 12; $i++)
                                        <option
                                            value="{{ $i }}"
                                            {{ $studentCostTerm->month_of == $i ? 'selected' : '' }}
                                        >{{ $i }}</option>
                                    @endfor
                                @else
                                    @for ($i = 1; $i <= 12; $i++)
                                        <option value="{{ $i }}">{{ $i }}</option>
                                    @endfor
                                @endif
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4 pl-md-2">
                        <div class="form-group">
                            <select
                                name="day_of_year"
                                id="day_of_year"
                                class="form-control"
                                data-plugin-selectTwo
                            >
                                <option
                                    value=""
                                    selected
                                >Tanggal</option>
                                @if ($studentCostTerm->period == 'yearly')
                                    @for ($i = 1; $i <= 31; $i++)
                                        <option
                                            value="{{ $i }}"
                                            {{ $studentCostTerm->day_of == $i ? 'selected' : '' }}
                                        >{{ $i }}</option>
                                    @endfor
                                @else
                                    @for ($i = 1; $i <= 31; $i++)
                                        <option value="{{ $i }}">{{ $i }}</option>
                                    @endfor
                                @endif
                            </select>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-1">
                <svg
                    class="mt-2"
                    data-toggle="tooltip"
                    data-placement="top"
                    title="Jika melewati tanggal ini dan tagihan belum dibayar maka, item tagihan akan diberikan indikator merah.<br> Bulan & tahun yang diambil adalah bulan akhir pada setiap periodenya."
                    data-html="true"
                    xmlns="http://www.w3.org/2000/svg" id="Group_6183" data-name="Group 6183" width="24" height="24" viewBox="0 0 24 24">
                    <rect id="Rectangle_2749" data-name="Rectangle 2749" width="24" height="24" fill="none"/>
                    <circle id="Ellipse_343" data-name="Ellipse 343" cx="10" cy="10" r="10" transform="translate(2 2)" fill="#ffa800" opacity="0.3"/>
                    <path id="Path_897" data-name="Path 897" d="M12,16a1,1,0,1,1-1,1A1,1,0,0,1,12,16Zm-1.409-1.132V13.209h1.26A2.71,2.71,0,0,0,14.6,10.4a2.71,2.71,0,0,0-2.751-2.814A2.681,2.681,0,0,0,9.121,10.4H7.336a4.433,4.433,0,0,1,4.515-4.473,4.473,4.473,0,1,1,0,8.946Z" fill="#ffa800" fill-rule="evenodd"/>
                </svg>
            </div>
        </div>
    </div>
    <div class="form-group">
        <label
            class="control-label"
            for="reminder_yearly"
        >
            <span class="help-block">Ingatkan sebelum jatuh tempo (hari)</span>
        </label>
        <div class="row">
            <div class="col-md-5">
                <div class="d-flex align-items-center">
                    <div class="input-group mr-2">
                        <input
                        type="number"
                        min="1"
                        name="reminder_yearly"
                        id="reminder_yearly"
                        class="form-control"
                        spellcheck="false"
                        value="{{ $studentCostTerm->period == 'yearly' ? $studentCostTerm->reminder : '' }}"
                        >
                    </div>
                    <svg
                        data-toggle="tooltip"
                        data-placement="right"
                        title="Tagihan akan muncul sesuai dengan hitungan hari yang sudah Anda tentukan."
                        data-html="true"
                        xmlns="http://www.w3.org/2000/svg" id="Group_6183" data-name="Group 6183" width="24" height="24" viewBox="0 0 24 24">
                        <rect id="Rectangle_2749" data-name="Rectangle 2749" width="24" height="24" fill="none"/>
                        <circle id="Ellipse_343" data-name="Ellipse 343" cx="10" cy="10" r="10" transform="translate(2 2)" fill="#ffa800" opacity="0.3"/>
                        <path id="Path_897" data-name="Path 897" d="M12,16a1,1,0,1,1-1,1A1,1,0,0,1,12,16Zm-1.409-1.132V13.209h1.26A2.71,2.71,0,0,0,14.6,10.4a2.71,2.71,0,0,0-2.751-2.814A2.681,2.681,0,0,0,9.121,10.4H7.336a4.433,4.433,0,0,1,4.515-4.473,4.473,4.473,0,1,1,0,8.946Z" fill="#ffa800" fill-rule="evenodd"/>
                    </svg>
                </div>
            </div>
        </div>
    </div>
</div>

@section('subblockfootyear')
    <script src="{{ asset('porto/vendor/bootstrap-datepicker/js/bootstrap-datepicker.min.js') }}"></script>
    <script src="{{ asset('porto/vendor/bootstrap-datepicker/locales/bootstrap-datepicker.id.min.js') }}"></script>
    <script src="{{ asset('assets/js/input-daterangepicker.js') }}"></script>
    <script src="{{ asset('porto/vendor/moment/luxon.min.js') }}"></script>
    <script src="{{ asset('assets/js/student-cost/general-yearly.js') }}"></script>
@endsection
