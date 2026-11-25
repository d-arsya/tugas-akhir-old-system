<div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
    <div class="card tbr_card mb-3 mb-lg-0">
        <div class="card-body p-4">
            <h4 class="tbr_card_title">Tambah kelas</h4>
            <p class="tbr_text-grey">
                Saat akan menambahkan kelas, pilih jenjang terlebih dahulu.
            </p>
            <form action="{{ route('grade.store') }}" method="POST" class="tbr-grade-form">
                @csrf
                @method('POST')
                <div class="d-flex align-items-center justify-content-start">
                    <div class="tbr_form_wrap">
                        <div class="row">
                            <div class="col-xl-6 col-lg-12 col-md-6 col-sm-6 col-12">
                                <div class="form-group mb-2">
                                    <select
                                        name="level_id"
                                        id="level_id"
                                        class="form-control"
                                        data-plugin-selectTwo
                                    >
                                        <option value="" selected title="Select">Pilih Jenjang</option>
                                        @foreach ($levels as $level)
                                            <option value="{{ $level->id }}">
                                                {{ $level->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-xl-6 col-lg-12 col-md-6 col-sm-6 col-12">
                                <div class="form-group mb-2">
                                    <input
                                        type="number"
                                        name="label"
                                        id="label"
                                        class="form-control"
                                        placeholder="0"
                                        autocomplete="off"
                                        spellcheck="false"
                                        onkeypress="return isNumberKey(event)"
                                        min="1"
                                    >
                                </div>
                            </div>
                        </div>
                    </div>
                    <button
                        type="submit"
                        anim="ripple"
                        class="btn tbr_btn tbr_btn-light-primary d-inline-flex p-2 mb-2 tbr_btn_grade"
                        onclick="specificForm(event, '.tbr-grade-form', '.tbr_btn_grade')"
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
            </form>

            <hr class="tbr_divider_solid mt-3">

            <table class="table tbr_table grade mb-0" data-plugin-options='{"searchPlaceholder": "Search"}' style="min-width: 700px;">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Jenjang</th>
                        <th>Dibuat Pada</th>
                        <th>Actions</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</div>