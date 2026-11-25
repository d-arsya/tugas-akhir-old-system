<div class="card tbr_card">
	<div class="card-body">
        <h4 class="tbr_card_title">Actions</h4>
        <p class="tbr_text-grey">
            Anda dapat mencetak data
            per alumni pada tombol print
            di bawah.
        </p>

        <div class="d-flex align-items-center justify-content-between mt-4 pt-1">
            <div class="tbr_more_actions d-flex">
                <a href="{{ route('alumni', formatDate($alumni->graduate_year, 'Y')) }}" anim="ripple" class="btn tbr_btn tbr_btn-light-info p-2 mr-2">
                    <svg xmlns="http://www.w3.org/2000/svg" id="Group_2494" data-name="Group 2494" width="24" height="24" viewBox="0 0 24 24">
                        <path class="tbr_except" id="Path_294" data-name="Path 294" d="M0,0H24V24H0Z" fill="none" fill-rule="evenodd"/>
                        <rect class="tbr_white" id="Rectangle_1086" data-name="Rectangle 1086" width="2" height="14" rx="1" transform="translate(5 13) rotate(-90)" fill="#6866e9" opacity="0.3"/>
                        <path id="Path_295" data-name="Path 295" d="M3.707,15.707a1,1,0,0,1-1.414-1.414l6-6a1,1,0,0,1,1.383-.03l6,5.5a1,1,0,1,1-1.351,1.474L9.03,10.384Z" transform="translate(-3 21) rotate(-90)" fill="#6866e9"/>
                    </svg>
                </a>
                <a href="{{ route('alumni.print', $alumni->id) }}" anim="ripple" class="btn tbr_btn tbr_btn-light-danger p-2" target="_blank">
                    <svg xmlns="http://www.w3.org/2000/svg" id="Group_2762" data-name="Group 2762" width="24" height="24" viewBox="0 0 24 24">
                        <rect id="Rectangle_1223" data-name="Rectangle 1223" width="24" height="24" fill="none"/>
                        <path id="Path_403" data-name="Path 403" d="M16,17v4a1,1,0,0,1-1,1H9a1,1,0,0,1-1-1V17H5a2,2,0,0,1-2-2V8A2,2,0,0,1,5,6H19a2,2,0,0,1,2,2v7a2,2,0,0,1-2,2Zm1.5-6A1.5,1.5,0,1,0,16,9.5,1.5,1.5,0,0,0,17.5,11ZM10,14v6h4V14Z" fill="#f8374b" fill-rule="evenodd"/>
                        <rect class="tbr_white" id="Rectangle_1224" data-name="Rectangle 1224" width="8" height="2" rx="1" transform="translate(8 2)" fill="#f8374b" opacity="0.3"/>
                    </svg>
                </a>
            </div>
            <button type="submit" anim="ripple" class="btn tbr_btn tbr_btn-primary">
                <span class="tbr_btn_text">Simpan</span>
            </button>
        </div>
	</div>
</div>