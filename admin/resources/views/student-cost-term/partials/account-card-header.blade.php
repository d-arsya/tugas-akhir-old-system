<div class="card-header px-4">
    <div class="row align-items-center">
        <div class="col-xl-7 col-lg-6 col-md-12 col-sm-12 col-12">
            <div class="tbr_card_intro">
                <div class="tbr_title">
                    Kelas
                    <span class="tbr_text-primary pl-1">{{ $grade->label }}</span>
                </div>
                <p class="tbr_text-grey m-0">Tahun ajaran {{ $academic_year->year }} (Periode : {{ $academic_year->cost_period }})</p>
            </div>
        </div>
        <div class="col-xl-5 col-lg-6 col-md-12 col-sm-12 col-12">
            <div class="d-flex align-items-center justify-content-start justify-content-lg-end mt-3 mt-lg-0 mb-1 mb-lg-0">
                <a
                    href="{{ route('studentCost.grade', $academic_year->id) }}"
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
            </div>
        </div>
    </div>
</div>