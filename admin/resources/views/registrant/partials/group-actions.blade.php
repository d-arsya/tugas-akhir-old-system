<div class="tbr_gorup_actions">
    <a 
        href="{{ route('registrant.index') }}" 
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
    <a 
        href="{{ route('registrant.showImportPage', request()->route('academic_year')) }}" 
        anim="ripple"
        class="btn tbr_btn tbr_btn-warning d-inline-flex p-2"
        data-toggle="tooltip" 
        data-placement="bottom"
        title="Import"
    >
        <svg xmlns="http://www.w3.org/2000/svg" id="Group_6494" data-name="Group 6494" width="24" height="24" viewBox="0 0 24 24">
            <rect id="Rectangle_2813" data-name="Rectangle 2813" width="24" height="24" fill="none"/>
            <rect id="Rectangle_2814" data-name="Rectangle 2814" width="2" height="12" rx="1" transform="translate(13 13) rotate(180)" fill="#fff" opacity="0.3"/>
            <path id="Path_957" data-name="Path 957" d="M17,8a1,1,0,0,1,0-2h1a4,4,0,0,1,4,4v8a4,4,0,0,1-4,4H6a4,4,0,0,1-4-4V9.993a4,4,0,0,1,4-4H7a1,1,0,0,1,0,2H6a2,2,0,0,0-2,2V18a2,2,0,0,0,2,2H18a2,2,0,0,0,2-2V10a2,2,0,0,0-2-2Z" fill="#fff" opacity="0.3"/>
            <path id="Path_958" data-name="Path 958" d="M14.293,10.293a1,1,0,0,1,1.414,1.414l-3,3a1,1,0,0,1-1.414,0l-3-3a1,1,0,1,1,1.414-1.414L12,12.586Z" fill="#fff"/>
        </svg>
    </a>
    <div 
        class="dropdown tbr_dropdown-success tbr_dropdown-bullet"
        data-toggle="tooltip" 
        data-placement="top"
        title="Export"
    >
        <button
            type="button"
            anim="ripple"
            class="btn tbr_btn tbr_btn-success dropdown-toggle p-2"
            role="button"
            id="primaryDropdown"
            data-toggle="dropdown"
            aria-haspopup="true"
            aria-expanded="false"
        >
            <span class="mr-4 pr-2">
                <svg xmlns="http://www.w3.org/2000/svg" id="Group_2400" data-name="Group 2400" width="24" height="24" viewBox="0 0 24 24">
                    <rect id="Rectangle_1001" data-name="Rectangle 1001" width="24" height="24" fill="none"/>
                    <path id="Path_281" data-name="Path 281" d="M17,8a1,1,0,0,1,0-2h1a4,4,0,0,1,4,4v8a4,4,0,0,1-4,4H6a4,4,0,0,1-4-4V9.993a4,4,0,0,1,4-4H7a1,1,0,0,1,0,2H6a2,2,0,0,0-2,2V18a2,2,0,0,0,2,2H18a2,2,0,0,0,2-2V10a2,2,0,0,0-2-2Z" fill="#fff" opacity="0.3"/>
                    <rect id="Rectangle_1002" data-name="Rectangle 1002" width="2" height="12" rx="1" transform="translate(13 14) rotate(180)" fill="#fff" opacity="0.3"/>
                    <path id="Path_282" data-name="Path 282" d="M12-2.586,14.293-.293a1,1,0,0,0,1.414,0,1,1,0,0,0,0-1.414l-3-3a1,1,0,0,0-1.414,0l-3,3a1,1,0,0,0,0,1.414,1,1,0,0,0,1.414,0Z" transform="translate(0 5)" fill="#fff"/>
                </svg>
            </span>
            <span class="tbr_btn_dropdown_arrow">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 18 18">
                    <g id="Layer_2" data-name="Layer 2" transform="translate(0.318 18) rotate(-90)">
                        <g id="arrow-ios-back">
                            <rect id="Rectangle_31" data-name="Rectangle 31" width="18" height="18" transform="translate(18 -0.319) rotate(90)" fill="#fff" opacity="0"/>
                            <path id="Path_3" data-name="Path 3" d="M12.256,15.225a.73.73,0,0,1-.57-.27L8.159,10.573a.73.73,0,0,1,0-.928l3.652-4.382a.731.731,0,1,1,1.125.935L9.671,10.112l3.155,3.915a.73.73,0,0,1-.57,1.2Z" transform="translate(-2.155 -1.348)" fill="#fff"/>
                        </g>
                    </g>
                </svg>
            </span>
        </button>
        <div class="dropdown-menu dropdown-menu-right" aria-labelledby="primaryDropdown">
            <a class="dropdown-item" href="{{ route('registrant.download', ['academic_year' => request()->route('academic_year'), 'approval_status' => null]) }}">Semua</a>
            <a class="dropdown-item" href="{{ route('registrant.download', ['academic_year' => request()->route('academic_year'), 'approval_status' => "wait"]) }}">Baru</a>
            <a class="dropdown-item" href="{{ route('registrant.download', ['academic_year' => request()->route('academic_year'), 'approval_status' => "approve"]) }}">Diterima</a>
            <a class="dropdown-item" href="{{ route('registrant.download', ['academic_year' => request()->route('academic_year'), 'approval_status' => "reject"]) }}">Tidak Diterima</a>
        </div>
    </div>
    <a 
        href="{{ route('registrant.create.data.personal') }}" anim="ripple" class="btn tbr_btn tbr_btn-primary d-inline-flex p-2"
        data-toggle="tooltip" 
        data-placement="bottom"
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