<div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
    <div class="card tbr_card mb-0">
        <div class="card-body p-4">
            <h4 class="tbr_card_title">Tambah subkelas</h4>
            <p class="tbr_text-grey">
                Silakan tambahkan subkelas baru pada form di bawah ini.
            </p>
            <form action="{{ route('sub-grade.store') }}" method="POST" class="tbr-sub-grade-form">
                @csrf
                @method('POST')
                <div class="row">
                    <div class="col-xl-6 col-lg-9 col-md-6 col-sm-6 col-8">
                        @method('POST')
                        <div class="form-group mb-2">
                            <input
                                type="text"
                                name="label"
                                id="label"
                                class="form-control"
                                placeholder="Label"
                                autocomplete="off"
                                spellcheck="false"
                            >
                        </div>
                    </div>
                    <div class="col-xl-6 col-lg-3 col-md-6 col-sm-6 col-4">
                        <button
                            type="submit"
                            anim="ripple"
                            class="btn tbr_btn tbr_btn-light-primary d-inline-flex p-2 mb-2 tbr-btn-sub-grade"
                            onclick="specificForm(event, '.tbr-sub-grade-form', '.tbr-btn-sub-grade')"
                        >
                            <span class="tbr_btn_text">
                                <svg xmlns="http://www.w3.org/2000/svg" id="Layer_2" data-name="Layer 2" width="24" height="24" viewBox="0 0 24 24">
                                    <g id="save">
                                        <rect id="Rectangle_2362" data-name="Rectangle 2362" width="24" height="24" fill="#e4007e" opacity="0"/>
                                        <path id="Path_814" data-name="Path 814" d="M20.12,8.71,15.29,3.88A3,3,0,0,0,13.17,3H6A3,3,0,0,0,3,6V18a3,3,0,0,0,3,3H18a3,3,0,0,0,3-3V10.83a3,3,0,0,0-.88-2.12ZM10,19V17h4v2Zm9-1a1,1,0,0,1-1,1H16V16a1,1,0,0,0-1-1H9a1,1,0,0,0-1,1v3H6a1,1,0,0,1-1-1V6A1,1,0,0,1,6,5H8v5a1,1,0,0,0,1,1h4a1,1,0,0,0,0-2H10V5h3.17a1.05,1.05,0,0,1,.71.29l4.83,4.83a1,1,0,0,1,.29.71Z" fill="#e4007e"/>
                                    </g>
                                </svg>
                            </span>
                        </button>
                    </div>
                </div>
            </form>

            <hr class="tbr_divider_solid mt-3">

            <table class="table tbr_table level mb-0 sub-grade" data-plugin-options='{"searchPlaceholder": "Search"}' style="min-width: 510px;">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Label</th>
                        <th>Dibuat pada</th>
                        <th>Actions</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</div>