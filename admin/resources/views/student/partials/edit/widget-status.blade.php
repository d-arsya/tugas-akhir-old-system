<div class="card tbr_card">
	<div class="card-body">
        <p class="tbr_text-grey">
            Anda dapat merubah subkelas dan jurusan jika diperlukan.
        </p>

        <div class="form-group">
            <select
                class="form-control"
                name="current_academic_year"
                id="current_academic_year"
                autocomplete="off"
                data-plugin-selectTwo
                disabled
            >
                <option value="" title="Select" disabled selected>Tahun ajaran</option>
                @foreach ($academic_years as $academic_year)
                    <option value="{{ $academic_year->year }}" {{ $student_grade->current_academic_year == $academic_year->year ? 'selected' : '' }}>{{ $academic_year->year }}</option>
                @endforeach
            </select>
        </div>

        <input type="hidden" name="level_id" value="{{ $student_grade->level_id }}">
        <div class="form-group">
            <select
                class="form-control"
                name="level_id"
                id="level_id"
                autocomplete="off"
                data-plugin-selectTwo
                {{ in_array($student_grade->kbm_note, ['pendaftaran', 'mutasi', 'santri lama']) ? '' : 'disabled' }}
            >
                <option value="" title="Select" disabled selected>Jenjang</option>
                @foreach ($levels as $level)
                    <option value="{{ $level->id }}" {{ $student_grade->level_id == $level->id ? 'selected' : '' }}>{{ $level->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <select
                class="form-control"
                name="grade"
                id="grade"
                autocomplete="off"
                data-plugin-selectTwo
                disabled
            >
                <option value="" title="Select" disabled selected>Kelas</option>
                @foreach ($grades as $grade)
                    <option value="{{ $grade->label }}" {{ $student_grade->grade == $grade->label ? 'selected' : '' }}>{{ $grade->label }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <select
                class="form-control"
                name="sub_grade"
                id="sub_grade"
                autocomplete="off"
                data-plugin-selectTwo
            >
                <option value="" title="Select" disabled selected>Subkelas</option>
                <option value="undefined" {{ $student_grade->sub_grade == 'undefined' ? 'selected' : '' }}>Undefined</option>
                @foreach ($sub_grades as $sub_grade)
                    <option value="{{ $sub_grade->label }}" {{ $student_grade->sub_grade == $sub_grade->label ? 'selected' : '' }}>{{ $sub_grade->label }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group mb-4 pb-1">
            <select
                class="form-control"
                name="major_name"
                id="major"
                autocomplete="off"
                data-plugin-selectTwo
            >
                <option value="" title="Select" disabled selected>Jurusan</option>
                @foreach ($majors as $major)
                    <option value="{{ $major->name }}" {{ $student_grade->major_name == $major->name ? 'selected' : '' }}>{{ $major->name }}</option>
                @endforeach
            </select>
        </div>

        <hr class="tbr_divider_solid">

        <div class="d-flex align-items-center justify-content-between mt-4 pt-1">
            <div class="tbr_more_actions d-flex">
                <a href="{{ route('student.students', ['academic_year' => getAcademicYearId($student_grade->current_academic_year), 'grade' => $student_grade->grade, 'level_id' => $student_grade->level_id]) }}" anim="ripple" class="btn tbr_btn tbr_btn-light-info p-2 mr-2">
                    <svg xmlns="http://www.w3.org/2000/svg" id="Group_2494" data-name="Group 2494" width="24" height="24" viewBox="0 0 24 24">
                        <path class="tbr_except" id="Path_294" data-name="Path 294" d="M0,0H24V24H0Z" fill="none" fill-rule="evenodd"/>
                        <rect class="tbr_white" id="Rectangle_1086" data-name="Rectangle 1086" width="2" height="14" rx="1" transform="translate(5 13) rotate(-90)" fill="#6866e9" opacity="0.3"/>
                        <path id="Path_295" data-name="Path 295" d="M3.707,15.707a1,1,0,0,1-1.414-1.414l6-6a1,1,0,0,1,1.383-.03l6,5.5a1,1,0,1,1-1.351,1.474L9.03,10.384Z" transform="translate(-3 21) rotate(-90)" fill="#6866e9"/>
                    </svg>
                </a>
                <a href="{{ route('student.print', $student_grade->id) }}" anim="ripple" class="btn tbr_btn tbr_btn-light-danger p-2" target="_blank">
                    <svg xmlns="http://www.w3.org/2000/svg" id="Group_2762" data-name="Group 2762" width="24" height="24" viewBox="0 0 24 24">
                        <rect id="Rectangle_1223" data-name="Rectangle 1223" width="24" height="24" fill="none"/>
                        <path id="Path_403" data-name="Path 403" d="M16,17v4a1,1,0,0,1-1,1H9a1,1,0,0,1-1-1V17H5a2,2,0,0,1-2-2V8A2,2,0,0,1,5,6H19a2,2,0,0,1,2,2v7a2,2,0,0,1-2,2Zm1.5-6A1.5,1.5,0,1,0,16,9.5,1.5,1.5,0,0,0,17.5,11ZM10,14v6h4V14Z" fill="#f8374b" fill-rule="evenodd"/>
                        <rect class="tbr_white" id="Rectangle_1224" data-name="Rectangle 1224" width="8" height="2" rx="1" transform="translate(8 2)" fill="#f8374b" opacity="0.3"/>
                    </svg>
                </a>
            </div>
            <button type="submit" anim="ripple" class="btn tbr_btn tbr_btn-primary" onclick="specificFormWithFile(event, '#main-form', $(this))">
                <span class="tbr_btn_text">Simpan</span>
            </button>
        </div>
	</div>
</div>