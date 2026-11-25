<div class="card-header px-4">
    <div class="row align-items-center">
        <div class="col-xl-7 col-lg-6 col-md-12 col-sm-12 col-12">
            <div class="tbr_card_intro">
                <div class="tbr_title">
                    Santri
                    <span class="tbr_text-primary pl-1">Kelas {{ $student->grade }}</span>
                    <div class="tbr_label tbr_label-primary" id="student-count">50</div>
                </div>
                <p class="tbr_text-grey m-0">Data santri Kelas {{ $student->grade }} jenjang {{ $student->level->name }} pada tahun ajaran {{ $academic_year->year }}</p>
            </div>
        </div>
        <div class="col-xl-5 col-lg-6 col-md-12 col-sm-12 col-12">
            <div class="d-flex align-items-center justify-content-start justify-content-lg-end mt-3 mt-lg-0 mb-1 mb-lg-0">
                <a
                    href="{{ route('student.grades', request()->route('academic_year')) }}"
                    anim="ripple"
                    class="btn tbr_btn tbr_btn-back d-inline-flex"
                    data-toggle="tooltip"
                    data-placement="left"
                    title="Kembali"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" id="Group_2494" data-name="Group 2494" width="24" height="24" viewBox="0 0 24 24">
                        <path id="Path_294" data-name="Path 294" d="M0,0H24V24H0Z" fill="none" fill-rule="evenodd"/>
                        <rect id="Rectangle_1086" data-name="Rectangle 1086" width="2" height="14" rx="1" transform="translate(5 13) rotate(-90)" fill="#6866e9" opacity="0.3"/>
                        <path id="Path_295" data-name="Path 295" d="M3.707,15.707a1,1,0,0,1-1.414-1.414l6-6a1,1,0,0,1,1.383-.03l6,5.5a1,1,0,1,1-1.351,1.474L9.03,10.384Z" transform="translate(-3 21) rotate(-90)" fill="#6866e9"/>
                    </svg>
                </a>
                {{-- <a
                    href="{{ route('student.import') }}"
                    anim="ripple"
                    class="btn tbr_btn tbr_btn-warning d-inline-flex p-2 ml-0 ml-md-3"
                    data-toggle="tooltip"
                    data-placement="top"
                    title="Import"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" id="Group_6494" data-name="Group 6494" width="24" height="24" viewBox="0 0 24 24">
                        <rect id="Rectangle_2813" data-name="Rectangle 2813" width="24" height="24" fill="none"/>
                        <rect id="Rectangle_2814" data-name="Rectangle 2814" width="2" height="12" rx="1" transform="translate(13 13) rotate(180)" fill="#fff" opacity="0.3"/>
                        <path id="Path_957" data-name="Path 957" d="M17,8a1,1,0,0,1,0-2h1a4,4,0,0,1,4,4v8a4,4,0,0,1-4,4H6a4,4,0,0,1-4-4V9.993a4,4,0,0,1,4-4H7a1,1,0,0,1,0,2H6a2,2,0,0,0-2,2V18a2,2,0,0,0,2,2H18a2,2,0,0,0,2-2V10a2,2,0,0,0-2-2Z" fill="#fff" opacity="0.3"/>
                        <path id="Path_958" data-name="Path 958" d="M14.293,10.293a1,1,0,0,1,1.414,1.414l-3,3a1,1,0,0,1-1.414,0l-3-3a1,1,0,1,1,1.414-1.414L12,12.586Z" fill="#fff"/>
                    </svg>
                </a> --}}
                <a
                    anim="ripple"
                    class="btn tbr_btn tbr_btn-success d-inline-flex p-2 ml-3"
                    href="{{ route('student.download', ['academic_year' => request()->route('academic_year'), 'grade' => request()->route('grade'), 'level_id' => request()->route('level_id')]) }}"
                    data-toggle="tooltip"
                    data-placement="top"
                    title="Export"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" id="Group_2400" data-name="Group 2400" width="24" height="24" viewBox="0 0 24 24">
                        <rect id="Rectangle_1001" data-name="Rectangle 1001" width="24" height="24" fill="none"/>
                        <path id="Path_281" data-name="Path 281" d="M17,8a1,1,0,0,1,0-2h1a4,4,0,0,1,4,4v8a4,4,0,0,1-4,4H6a4,4,0,0,1-4-4V9.993a4,4,0,0,1,4-4H7a1,1,0,0,1,0,2H6a2,2,0,0,0-2,2V18a2,2,0,0,0,2,2H18a2,2,0,0,0,2-2V10a2,2,0,0,0-2-2Z" fill="#fff" opacity="0.3"/>
                        <rect id="Rectangle_1002" data-name="Rectangle 1002" width="2" height="12" rx="1" transform="translate(13 14) rotate(180)" fill="#fff" opacity="0.3"/>
                        <path id="Path_282" data-name="Path 282" d="M12-2.586,14.293-.293a1,1,0,0,0,1.414,0,1,1,0,0,0,0-1.414l-3-3a1,1,0,0,0-1.414,0l-3,3a1,1,0,0,0,0,1.414,1,1,0,0,0,1.414,0Z" transform="translate(0 5)" fill="#fff"/>
                    </svg>
                </a>
                <a
                    href="{{ route('student.create', ['academic_year' => request()->route('academic_year'), 'grade' => request()->route('grade'), 'level_id' => request()->route('level_id')]) }}"
                    anim="ripple"
                    class="btn tbr_btn tbr_btn-primary d-inline-flex ml-3 p-2"
                    data-toggle="tooltip"
                    data-placement="top"
                    title="Tambah"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
                        <g id="Group_6496" data-name="Group 6496" transform="translate(16328 3344)">
                            <circle id="Ellipse_373" data-name="Ellipse 373" cx="12" cy="12" r="12" transform="translate(-16328 -3344)" fill="#fff" opacity="0"/>
                            <g id="Group_6495" data-name="Group 6495" transform="translate(-16328 -3344)">
                                <rect id="Rectangle_2815" data-name="Rectangle 2815" width="16" height="2" rx="1" transform="translate(4 11)" fill="#fff"/>
                                <rect id="Rectangle_2816" data-name="Rectangle 2816" width="16" height="2" rx="1" transform="translate(13 4) rotate(90)" fill="#fff" opacity="0.4"/>
                            </g>
                        </g>
                    </svg>
                </a>
            </div>
        </div>
    </div>
</div>