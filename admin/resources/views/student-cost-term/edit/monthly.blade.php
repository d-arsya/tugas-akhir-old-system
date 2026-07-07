
<div
    id="monthly-option"
    {{ $student_cost_term->period == 'monthly' ? '' : 'hidden' }}
>
    <div class="row">
        <div class="col">
            <div class="card tbr_cost_card mt-3">
                <div class="card-body">
                    <div class="form-group">
                        <label
                            class="control-label"
                            for="month"
                        >
                            <span class="help-block">Ditagihkan setiap</span>
                        </label>
                        <div class="row">
                            <div class="col-md-8">
                                <div class="input-group tbr_fix_period">
                                    <input type="hidden" id="hidden_month_month" value="{{ $student_cost_term->period == 'monthly' ? round($student_cost_term->time_span / 30.4167) : '' }}">
                                    <input
                                        type="number"
                                        min="1"
                                        max="99"
                                        name="month_bill"
                                        id="month_bill"
                                        class="form-control"
                                        spellcheck="false"
                                        value="{{ $student_cost_term->period == 'monthly' ? round($student_cost_term->time_span / 30.4167) : '' }}"
                                    >
                                    <div class="input-group-append tbr_text-grey">Bulan sekali</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="control-label">
                            <span class="help-block">Tentukan tanggal jatuh tempo</span>
                        </label>
                        <div class="row">
                            <div class="col-5 col-lg-4 form-group mb-lg-0">
                                <input type="hidden" id="hidden_month_month" value="{{ $student_cost_term->period == 'monthly' ? $student_cost_term->month_of : '' }}">
                                <select
                                    name="month_of_month"
                                    id="month_of_month"
                                    class="form-control"
                                    data-plugin-selectTwo
                                >
                                    <option
                                        value=""
                                        selected
                                    >Bulan ke</option>
                                    @if ($student_cost_term->period == 'monthly')
                                        @for ($i = 1; $i <= round($student_cost_term->time_span / 30.4167); $i++)
                                            <option
                                                value="{{ $i }}"
                                                {{ $student_cost_term->month_of == $i ? 'selected' : '' }}
                                            >{{ $i }}</option>
                                        @endfor
                                    @endif
                                </select>
                            </div>
                            <div class="col-5 col-lg-4 form-group mb-0">
                                <input type="hidden" id="hidden_day_month" value="{{ $student_cost_term->period == 'monthly' ? $student_cost_term->day_of : '' }}">
                                <select
                                    name="day_of_month"
                                    id="day_of_month"
                                    class="form-control"
                                    data-plugin-selectTwo
                                >
                                    <option
                                        value=""
                                        selected
                                    >Tanggal</option>
                                    @if ($student_cost_term->period == 'monthly')
                                        @for ($i = 1; $i <= 31; $i++)
                                            <option
                                                value="{{ $i }}"
                                                {{ $student_cost_term->day_of == $i ? 'selected' : '' }}
                                            >{{ $i }}</option>
                                        @endfor
                                    @else
                                        @for ($i = 1; $i <= 31; $i++)
                                            <option value="{{ $i }}">{{ $i }}</option>
                                        @endfor
                                    @endif
                                </select>
                            </div>
                            <div class="col-1">
                                <svg
                                    class="mt-2"
                                    data-toggle="tooltip"
                                    data-placement="top"
                                    title="Jika melewati tanggal ini dan tagihan belum dibayar maka, item tagihan akan diberikan indikator merah.<br> Bulan yang diambil adalah bulan akhir pada setiap periodenya."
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
                            for="reminder_monthly"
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
                                            name="reminder_monthly"
                                            id="reminder_monthly"
                                            class="form-control"
                                            spellcheck="false"
                                            value="{{ $student_cost_term->period == 'monthly' ? $student_cost_term->reminder : '' }}"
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
            </div>
        </div>
    </div>
</div>
@section('subblockfootmonth')
    <script src="{{ asset('porto/vendor/moment/luxon.min.js') }}"></script>
    <script src="{{ asset('assets/js/student-cost/general-monthly.js') }}"></script>
@endsection
