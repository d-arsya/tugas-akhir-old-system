<div id="tbr_bulk_action" class="tbr_bulk_action mb-2">
    <div class="row">
        <div class="col-12 d-flex flex-wrap">
            @if ($max_grade == $student->grade)
                <a href="#modalLitingLulus" anim="ripple" class="btn tbr_btn tbr_btn-secondary modal-with-zoom-anim ws-normal mr-2 mb-3">Lulus</a>
            @else
                <a href="#modalLitingNaikKelas" anim="ripple" class="btn tbr_btn tbr_btn-success modal-with-zoom-anim ws-normal mr-2 mb-3">Naik Kelas</a>
            @endif
            <a href="#modalLitingTinggalKelas" anim="ripple" class="btn tbr_btn tbr_btn-warning modal-with-zoom-anim ws-normal mr-4 mb-3">Tinggal Kelas</a>
            <div class="form-group tbr_select2_with_btn mr-4 mb-3">
                <div class="input-group">
                    <select
                        name="major"
                        id="major"
                        class="form-control form-control"
                        data-plugin-selectTwo
                    >
                        <option value="" title="Select" selected disabled>Jurusan</option>
                        @foreach ($majors as $major)
                            <option value="{{ $major->name }}">{{ $major->name }}</option>
                        @endforeach
                    </select>
                    <a href="#modalLitingChangeMajor" anim="ripple" class="input-group-append modal-with-zoom-anim ws-normal">
                        <svg xmlns="http://www.w3.org/2000/svg" id="Group_5428" data-name="Group 5428" width="24" height="24" viewBox="0 0 24 24">
                            <path id="Path_818" data-name="Path 818" d="M0,0H24V24H0Z" fill="none" fill-rule="evenodd"/>
                            <path id="Path_819" data-name="Path 819" d="M6.262,17.648a1,1,0,1,1-1.524-1.3l8.5-10a1,1,0,0,1,1.426-.1l4.5,4a1,1,0,1,1-1.329,1.495L14.1,8.427Z" transform="translate(24 24) rotate(180)" fill="#fff"/>
                        </svg>
                    </a>
                </div>
            </div>
            <div class="form-group tbr_select2_with_btn mr-4 mb-3">
                <div class="input-group">
                    <select
                        name="sub_grade"
                        id="sub_grade"
                        class="form-control form-control"
                        data-plugin-selectTwo
                    >
                        <option value="" title="Select" disabled selected>Subkelas</option>
                        <option value="undefined">Undefined</option>
                        @foreach ($sub_grades as $sub_grade)
                            <option value="{{ $sub_grade->label }}">{{ $sub_grade->label }}</option>
                        @endforeach
                    </select>
                    <a href="#modalLitingChangeSubGrade" anim="ripple" class="input-group-append modal-with-zoom-anim ws-normal">
                        <svg xmlns="http://www.w3.org/2000/svg" id="Group_5428" data-name="Group 5428" width="24" height="24" viewBox="0 0 24 24">
                            <path id="Path_818" data-name="Path 818" d="M0,0H24V24H0Z" fill="none" fill-rule="evenodd"/>
                            <path id="Path_819" data-name="Path 819" d="M6.262,17.648a1,1,0,1,1-1.524-1.3l8.5-10a1,1,0,0,1,1.426-.1l4.5,4a1,1,0,1,1-1.329,1.495L14.1,8.427Z" transform="translate(24 24) rotate(180)" fill="#fff"/>
                        </svg>
                    </a>
                </div>
            </div>
            <div class="form-group tbr_select2_with_btn mb-3">
                <div class="input-group">
                    <select
                        name="is_blocked"
                        id="account-blocked"
                        class="form-control form-control"
                        data-plugin-selectTwo
                    >
                        <option value="" title="Select" disabled selected>Status Akun</option>
                        <option value="0">Active</option>
                        <option value="1">Deactive</option>
                    </select>
                    <a href="#modalLitingChangeStatus" anim="ripple" class="input-group-append modal-with-zoom-anim ws-normal">
                        <svg xmlns="http://www.w3.org/2000/svg" id="Group_5428" data-name="Group 5428" width="24" height="24" viewBox="0 0 24 24">
                            <path id="Path_818" data-name="Path 818" d="M0,0H24V24H0Z" fill="none" fill-rule="evenodd"/>
                            <path id="Path_819" data-name="Path 819" d="M6.262,17.648a1,1,0,1,1-1.524-1.3l8.5-10a1,1,0,0,1,1.426-.1l4.5,4a1,1,0,1,1-1.329,1.495L14.1,8.427Z" transform="translate(24 24) rotate(180)" fill="#fff"/>
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>