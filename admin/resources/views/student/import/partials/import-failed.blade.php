@php
    $session_failed_import = $academic_year->id . request()->route('grade') . request()->route('level_id') . '-student-import-failed-data';
@endphp
@if (session()->has($session_failed_import) && is_array(session($session_failed_import)))
    <div class="tbr_import_block alert tbr_alert-grey alert-dismissible fade show" role="alert" id="student-alert-failed" data-url="{{ route('student.deleteSessionFailedData', ['academic_year' => request()->route('academic_year'), 'grade' => request()->route('grade'), 'level_id' => request()->route('level_id')]) }}">
        <div class="tbr_scroll_area">
            <div class="d-flex align-items-start tbr_ib_intro">
                <svg xmlns="http://www.w3.org/2000/svg" width="57" height="49.692" viewBox="0 0 57 49.692">
                    <g id="Group_6444" data-name="Group 6444" transform="translate(-347.699 -379.985)">
                        <path id="Path_954" data-name="Path 954" d="M27.429,5.487,3.067,49.338A2.92,2.92,0,0,0,5.62,53.676H56.779a2.921,2.921,0,0,0,2.492-4.443l-26.8-43.85a2.92,2.92,0,0,0-5.045.1Z" transform="translate(345 376)" fill="#f8374b" fill-rule="evenodd" opacity="0.3"/>
                        <rect id="Rectangle_2766" data-name="Rectangle 2766" width="5.841" height="20.443" rx="1" transform="translate(371.941 394.631)" fill="#f8374b"/>
                        <rect id="Rectangle_2767" data-name="Rectangle 2767" width="5.841" height="5.841" rx="1" transform="translate(371.941 417.995)" fill="#f8374b"/>
                    </g>
                </svg>
                <span>
                    Beberapa santri gagal diimport disebabkan karena adanya duplikasi email atau hal lainnya.
                    Silakan cek kembali data setiap pendaftar di bawah pada excel Anda.
                </span>
            </div>
            <div class="tbr_data_fail">
                <ol>
                    @foreach (session($session_failed_import) as $data)
                        <li>
                            @if (getInputStatus($setting_forms, 1))
                                <span>{{ $data[Str::slug(getInputLabel($setting_forms, 1), '_')] }}</span>
                            @endif
                            <span class="tbr_weight-medium-italic tbr_text-grey"> - {{ $data['email'] }}</span>
                        </li>
                    @endforeach
                </ol>
            </div>
        </div>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <svg xmlns="http://www.w3.org/2000/svg" id="Layer_2" data-name="Layer 2" width="24" height="24" viewBox="0 0 24 24">
                <g id="close">
                    <rect id="Rectangle_61" data-name="Rectangle 61" width="24" height="24" transform="translate(24 24) rotate(180)" fill="#abb4be" opacity="0"/>
                    <path id="Path_5" data-name="Path 5" d="M13.41,12l4.3-4.29a1,1,0,1,0-1.42-1.42L12,10.59,7.71,6.29A1,1,0,0,0,6.29,7.71L10.59,12l-4.3,4.29a1,1,0,1,0,1.42,1.42L12,13.41l4.29,4.3a1,1,0,1,0,1.42-1.42Z" fill="#abb4be"/>
                </g>
            </svg>
        </button>
    </div>
@endif