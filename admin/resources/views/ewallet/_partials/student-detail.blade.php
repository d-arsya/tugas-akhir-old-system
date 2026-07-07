<div class="row tbr_ewallet">
    <div class="col-lg-3">
        <div class="card tbr_card mb-4">
            <div class="card-body p-4">
                <div class="tbr_user_image">
                    <img src="{{ optional($student->studentGrades()->firstwhere('grade_status', 'active'))->attach_photo ? Storage::url($student->studentGrades()->firstwhere('grade_status', 'active')->attach_photo) : asset('assets/svg/etc/No-Photo.svg') }}"
                        alt="{{ optional($student->studentGrades()->firstwhere('grade_status', 'active'))->fullname }}">
                    <span class="tbr_label tbr_label_center tbr_label-solid-primary">Santri</span>
                    @if ($ewallet->is_active)
                        <span class="tbr_label tbr_label-solid-success">Aktif</span>
                    @else
                        <span class="tbr_label tbr_label-solid-danger">Nonaktif</span>
                    @endif
                </div>

                <div class="d-flex justify-content-between align-items-center">
                    <p class="mb-0">Lihat detail santri</p>
                    <a data-toggle="collapse" href="#tbr_student_detail" role="button" aria-expanded="false"
                        aria-controls="tbr_student_detail" class="tbr_student_collapse_btn">
                        <img src="{{ asset('assets/svg/icons/wizard_arrow_active_down.svg') }}" alt="icon">
                    </a>
                </div>

                <div class="collapse" id="tbr_student_detail">
                    <div class="tbr_block_info">
                        <div>Nama</div>
                        <div class="tbr_weight-italic">
                            {{ optional($student->studentGrades()->firstWhere('grade_status', 'active'))->fullname ?? $ewallet->student_name }}
                        </div>
                    </div>

                    <div class="tbr_block_info">
                        <div>Jenjang & Kelas</div>
                        <div class="tbr_weight-italic">
                            {{ empty(
                                $student->studentGrades()->where('grade_status', 'active')->get()->toArray()
                            )
                                ? $ewallet->student_grade_level . ', Kelas ' . $ewallet->student_grade_number
                                : $student->studentGrades()->firstWhere('grade_status', 'active')->level->name .
                                    ', Kelas ' .
                                    $student->studentGrades()->firstWhere('grade_status', 'active')->grade }}
                        </div>
                    </div>

                    <div class="tbr_block_info">
                        <div>Nama Orang Tua atau Wali</div>
                        <div class="tbr_weight-italic">
                            {{ optional($student->studentGrades()->firstWhere('grade_status', 'active'))->father_fullname ?? $ewallet->student_father_fullname }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="card tbr_card tbr_qrcode_card mt-0 mb-4">
            <a href="{{ route('ewallet.qrCodePrint', ['ewallet' => $ewallet->id]) }}" anim="ripple"
                class="btn tbr_btn tbr_btn-light-danger tbr_btn_print p-2" target="_blank">
                <svg xmlns="http://www.w3.org/2000/svg" id="Group_2762" data-name="Group 2762" width="24"
                    height="24" viewBox="0 0 24 24">
                    <rect id="Rectangle_1223" data-name="Rectangle 1223" width="24" height="24" fill="none">
                    </rect>
                    <path id="Path_403" data-name="Path 403"
                        d="M16,17v4a1,1,0,0,1-1,1H9a1,1,0,0,1-1-1V17H5a2,2,0,0,1-2-2V8A2,2,0,0,1,5,6H19a2,2,0,0,1,2,2v7a2,2,0,0,1-2,2Zm1.5-6A1.5,1.5,0,1,0,16,9.5,1.5,1.5,0,0,0,17.5,11ZM10,14v6h4V14Z"
                        fill="#f8374b" fill-rule="evenodd"></path>
                    <rect class="tbr_white" id="Rectangle_1224" data-name="Rectangle 1224" width="8" height="2"
                        rx="1" transform="translate(8 2)" fill="#f8374b" opacity="0.3"></rect>
                </svg>
            </a>
            <div class="card-body p-4">
                <div class="d-flex justify-content-center">
                    {!! QrCode::size(100)->errorCorrection('Q')->generate($ewallet->unique_id) !!}
                </div>
                <p class="mt-3 mb-0 text-center">NISP {{ $ewallet->ewalletable->nis }}</p>
            </div>
        </div>
    </div>
    <div class="col-lg-9">
        <div class="row justify-content-between align-items-center mb-4">
            <div class="col-xl-5">
                <span class="tbr_widget  tbr_widget-info mb-3 mb-xl-0 p-3" id="tbr_total_saldo" anim="ripple">
                    <div class="tbr_widget_icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="31.842" height="31.842"
                            viewBox="0 0 31.842 31.842">
                            <g id="rupiah-money" transform="translate(-0.064)">
                                <rect id="Rectangle_5002" data-name="Rectangle 5002" width="31.842" height="31.842"
                                    transform="translate(0.064)" fill="rgba(0,0,0,0)" />
                                <path id="Subtraction_6" data-name="Subtraction 6"
                                    d="M16984.521,12777.234a1.317,1.317,0,0,1-.664-.179l-21.826-12.605a1.329,1.329,0,0,1-.621-.807,1.3,1.3,0,0,1,.131-1.006l6.635-11.489a1.326,1.326,0,0,1,1.813-.486l21.832,12.606a1.33,1.33,0,0,1,.486,1.813l-6.637,11.489A1.323,1.323,0,0,1,16984.521,12777.234Zm-7.705-19.3a6,6,0,1,0,6,6A6.007,6.007,0,0,0,16976.816,12757.938Z"
                                    transform="translate(-16960.939 -12747.939)" fill="#fff" opacity="0.3" />
                                <path id="Subtraction_5" data-name="Subtraction 5"
                                    d="M16987.416,12765.923h-25.211a1.33,1.33,0,0,1-1.326-1.331v-13.264a1.33,1.33,0,0,1,1.326-1.33h25.211a1.33,1.33,0,0,1,1.326,1.33v13.264A1.33,1.33,0,0,1,16987.416,12765.923ZM16974.7,12752a6,6,0,1,0,6,6A6,6,0,0,0,16974.7,12752Z"
                                    transform="translate(-16958.824 -12742)" fill="#fff" />
                                <path id="Path_1989" data-name="Path 1989"
                                    d="M4.5-9.545l-.859-1.241H2.691v1.241H1.66V-14H3.588a2.475,2.475,0,0,1,1.028.2,1.527,1.527,0,0,1,.671.56,1.543,1.543,0,0,1,.235.859,1.512,1.512,0,0,1-.239.856,1.513,1.513,0,0,1-.678.551l1,1.432Zm-.019-2.838a.706.706,0,0,0-.242-.576,1.083,1.083,0,0,0-.706-.2h-.84v1.553h.84a1.071,1.071,0,0,0,.706-.2A.708.708,0,0,0,4.479-12.383ZM7.776-14a2.475,2.475,0,0,1,1.028.2,1.527,1.527,0,0,1,.671.56,1.543,1.543,0,0,1,.235.859,1.547,1.547,0,0,1-.235.856,1.5,1.5,0,0,1-.671.56,2.51,2.51,0,0,1-1.028.194h-.9v1.228H5.848V-14Zm-.057,2.387a1.083,1.083,0,0,0,.706-.2.7.7,0,0,0,.242-.57.706.706,0,0,0-.242-.576,1.083,1.083,0,0,0-.706-.2h-.84v1.547Z"
                                    transform="translate(10.576 28)" fill="#fff" />
                            </g>
                        </svg>
                    </div>
                    <div class="tbr_widget_content">
                        <div class="tbr_widget_invoice tbr_weight-bold">{{ substr(rupiah($ewallet->total_saldo), 3) }}
                        </div>
                        <div class="tbr_widget_desc">Total saldo</div>
                    </div>
                </span>
            </div>
            <div class="col-xl-6">
                <div class="d-flex justify-content-center justify-content-xl-end">
                    <a href="{{ route('ewallet.setting', $ewallet->id) }}" anim="ripple"
                        class="btn tbr_btn tbr_btn-info p-2 mr-3">
                        <img src="{{ asset('assets/svg/icons/eWallet-Setting.svg') }}" alt="icon">
                    </a>
                    @if ($ewallet->is_active == 1)
                        <a href="#" anim="ripple" class="btn tbr_btn tbr_btn-info mr-3" data-toggle="modal"
                            data-target="#tbr_top_up_modal">
                            <img class="mr-1" src="{{ asset('assets/svg/icons/eWallet-TopUp.svg') }}"
                                alt="icon">
                            Isi Saldo
                        </a>
                        @if (!$ewallet->total_saldo == 0)
                            <a href="#" anim="ripple" class="btn tbr_btn tbr_btn-info mr-3"
                                data-toggle="modal" data-target="#tbr_withdraw_modal">
                                <img class="mr-1" src="{{ asset('assets/svg/icons/eWallet-Withdraw.svg') }}"
                                    alt="icon">
                                Tarik Saldo
                            </a>
                        @else
                            <a class="btn tbr_btn tbr_btn-info mr-3 disabled">
                                <img class="mr-1" src="{{ asset('assets/svg/icons/eWallet-Withdraw.svg') }}"
                                    alt="icon">
                                Tarik Saldo
                            </a>
                        @endif
                    @else
                        <a class="btn tbr_btn tbr_btn-info mr-3 disabled">
                            <img class="mr-1" src="{{ asset('assets/svg/icons/eWallet-TopUp.svg') }}"
                                alt="icon">
                            Isi Saldo
                        </a>
                        @if ($ewallet->ewalletable->student_status == 'inactive')
                            @if (!$ewallet->total_saldo == 0)
                                <a href="#" anim="ripple" class="btn tbr_btn tbr_btn-info mr-3"
                                    data-toggle="modal" data-target="#tbr_withdraw_modal">
                                    <img class="mr-1" src="{{ asset('assets/svg/icons/eWallet-Withdraw.svg') }}"
                                        alt="icon">
                                    Tarik Saldo
                                </a>
                            @else
                                <a class="btn tbr_btn tbr_btn-info mr-3 disabled">
                                    <img class="mr-1" src="{{ asset('assets/svg/icons/eWallet-Withdraw.svg') }}"
                                        alt="icon">
                                    Tarik Saldo
                                </a>
                            @endif
                        @else
                            <a class="btn tbr_btn tbr_btn-info mr-3 disabled">
                                <img class="mr-1" src="{{ asset('assets/svg/icons/eWallet-Withdraw.svg') }}"
                                    alt="icon">
                                Tarik Saldo
                            </a>
                        @endif
                        <a anim="ripple" class="btn tbr_btn mr-2 p-2 tbr_btn-light-warning d-inline-flex"
                            data-toggle="tooltip" data-placement="left"
                            title="Akun ini tidak dapat melakukan
                            transaksi karena layanan eWallet
                            saat ini dinonaktifkan."
                            data-html="true">
                            <svg xmlns="http://www.w3.org/2000/svg" id="Group_6183" data-name="Group 6183"
                                width="24" height="24" viewBox="0 0 24 24">
                                <rect id="Rectangle_2749" data-name="Rectangle 2749" width="24" height="24"
                                    fill="none" />
                                <circle class="tbr_white" id="Ellipse_343" data-name="Ellipse 343" cx="10"
                                    cy="10" r="10" transform="translate(2 2)" fill="#ffa800"
                                    opacity="0.3" />
                                <path id="Path_897" data-name="Path 897"
                                    d="M12,16a1,1,0,1,1-1,1A1,1,0,0,1,12,16Zm-1.409-1.132V13.209h1.26A2.71,2.71,0,0,0,14.6,10.4a2.71,2.71,0,0,0-2.751-2.814A2.681,2.681,0,0,0,9.121,10.4H7.336a4.433,4.433,0,0,1,4.515-4.473,4.473,4.473,0,1,1,0,8.946Z"
                                    fill="#ffa800" fill-rule="evenodd" />
                            </svg>
                        </a>
                    @endif
                </div>
            </div>
        </div>
        <div class="card tbr_card">
            <div class="card-body p-4">
                <div class="table-responsive">
                    <table class="table tbr_table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>ID Transaksi</th>
                                <th>Jenis</th>
                                <th>Metode</th>
                                <th>Nominal</th>
                                <th>Tanggal</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
