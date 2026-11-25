<div class="row">
    <div class="col">
        <div class="card tbr_card mb-4">
            <div class="card-body py-2">
                <div class="d-flex justify-content-between align-items-center flex-wrap">
                    <div class="tbr_summary_info d-flex justify-content-start align-items-center my-2 mr-4">
                        <div class="tbr_summary_icon">
                            <svg xmlns="http://www.w3.org/2000/svg" id="Group_5648" data-name="Group 5648" width="40"
                                height="40" viewBox="0 0 40 40">
                                <path id="Path_828" data-name="Path 828" d="M0,0H40V40H0Z" fill="none"
                                    fill-rule="evenodd" />
                                <path id="Path_829" data-name="Path 829"
                                    d="M14.667,16.333a6.667,6.667,0,1,1,6.667-6.667A6.667,6.667,0,0,1,14.667,16.333Z"
                                    transform="translate(5.333 2)" fill="#e4007e" opacity="0.3" />
                                <path id="Path_830" data-name="Path 830"
                                    d="M3,25c.646-7.955,7.1-12,14.971-12C25.952,13,32.508,16.822,33,25a1.145,1.145,0,0,1-1.252,1.333H4.213A1.845,1.845,0,0,1,3,25Z"
                                    transform="translate(2 8.667)" fill="#e4007e" />
                            </svg>
                        </div>
                        <div class="tbr_summary_content">
                            <h4 class="tbr_summary_title mt-0 mb-1">{{ $student_grade->fullname }}</h4>
                            <p class="tbr_text-grey mb-0">
                                <span>Jenjang {{ $student_grade->level->name }}, Kelas
                                    {{ $student_grade->grade }}</span>
                                <span>
                                    @if ($student_grade->grade_status == 'inactive')
                                        <span
                                            class="tbr_weight-medium-italic tbr_text-danger tbr_indicator tbr_indicator-danger">Deactive</span>
                                    @else
                                        <span
                                            class="tbr_weight-medium-italic tbr_text-success tbr_indicator tbr_indicator-success">Active</span>
                                    @endif
                                    <span
                                        class="tbr_weight-medium-italic">&nbsp;({{ ucwords($student_grade->grade_note) }})</span>
                                </span>
                            </p>
                        </div>
                    </div>

                    <div class="tbr_summary_action d-flex flex-wrap my-2">
                        @if ($student_grade->grade_status == 'active')
                            @if ($max_grade == $student_grade->grade)
                                @if ($student_grade->grade_note != 'lulus')
                                    <a href="#modalEditLulus" anim="ripple"
                                        class="btn tbr_btn tbr_btn-secondary modal-with-zoom-anim ws-normal my-1 mr-2 mb-0">Lulus</a>
                                @endif
                            @else
                                @if ($student_grade->grade_note != 'naik kelas' && $student_grade->grade_note != 'keluar')
                                    <a href="#modalEditNaikKelas" anim="ripple"
                                        class="btn tbr_btn tbr_btn-success modal-with-zoom-anim ws-normal my-1 mr-2">Naik
                                        Kelas</a>
                                @endif
                            @endif
                            @if ($student_grade->grade_note != 'tinggal kelas' && $student_grade->grade_note != 'keluar')
                                <a href="#modalEditTinggalKelas" anim="ripple"
                                    class="btn tbr_btn tbr_btn-warning modal-with-zoom-anim ws-normal my-1 mr-2">Tinggal
                                    Kelas</a>
                            @endif
                            <a href="#modalEditKeluar" anim="ripple"
                                class="btn tbr_btn tbr_btn-danger modal-with-zoom-anim ws-normal my-1 mr-0">Keluar</a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
