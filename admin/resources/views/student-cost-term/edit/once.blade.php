<div
    id="once-option"
    {{ $student_cost_term->period == 'once' ? '' : 'hidden' }}
>
    <div class="row">
        <div class="col-lg-10">
            <div class="card tbr_cost_card mt-3">
                <div class="card-body">
                    <div class="form-group">
                        <label class="control-label">
                            <span class="help-block">Tentukan tanggal jatuh tempo</span>
                        </label>
                        <div class="row no-gutters align-items-center">
                            <div class="col-10 pr-3">
                                <div class="input-group tbr_fix_ig mr-2">
                                    <input
                                        type="text"
                                        name="once_bill"
                                        id="once_bill"
                                        class="form-control time-span"
                                        data-plugin-datepicker
                                        value="{{ $student_cost_term->period == 'once' ? formatDate(\Carbon\Carbon::createFromFormat('d/m/Y', $academic_year->cost_date_start)->addDays($student_cost_term->time_span), 'd/m/Y') : '' }}"
                                    >
                                    <span class="input-group-append p-0">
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
                                </div>
                            </div>
                            <div class="col-2">
                                <svg
                                    data-toggle="tooltip"
                                    data-placement="right"
                                    title="Jika melewati tanggal ini dan tagihan belum dibayar maka, item tagihan akan diberikan indikator merah."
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
                            for="reminder_once"
                        >
                            <span class="help-block">Ingatkan sebelum jatuh tempo (hari)</span>
                        </label>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="d-flex align-items-center">
                                    <div class="input-group mr-2">
                                        <input
                                            type="number"
                                            min="1"
                                            name="reminder_once"
                                            id="reminder_once"
                                            class="form-control"
                                            spellcheck="false"
                                            value="{{ $student_cost_term->period == 'once' ? $student_cost_term->reminder : '' }}"
                                        >
                                    </div>
                                    <svg
                                        data-toggle="tooltip"
                                        data-placement="top"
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

@section('subblockfootonce')
    <script src="{{ asset('porto/vendor/moment/luxon.min.js') }}"></script>
    <script src="{{ asset('assets/js/student-cost/general-once.js') }}"></script>
@endsection