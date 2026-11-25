<header class="page-header tbr_capability_item_page-header">
    <h2>Item Kesanggupan</h2>
    <span class='tbr_label tbr_label-info mr-2'>#{{ request()->query('no') }}</span>
    @if ($student_capability->status  == 'approve')
        <span class='tbr_label tbr_label-success'>Disepakati</span>
    @elseif ($student_capability->status  == 'disapprove')
        <span class='tbr_label tbr_label-warning'>Belum Disepakati</span>
    @else
        <span class='tbr_label tbr_label-danger'>Dirubah</span>
    @endif
    <div class="right-wrapper text-right">
        <ol class="breadcrumbs">
            <li>
                <a href="{{ url('/') }}">
                    <i class="bx bx-home-alt" aria-hidden="true"></i>
                </a>
            </li>
            <li class="tbr_breadcrumbs_parent">
                <svg xmlns="http://www.w3.org/2000/svg" width="13" height="3" viewBox="0 0 13 3">
                    <g id="Group_6958" data-name="Group 6958" transform="translate(-549 -226)">
                        <circle id="Ellipse_384" data-name="Ellipse 384" cx="1.5" cy="1.5" r="1.5" transform="translate(549 226)" fill="#fff"/>
                        <circle id="Ellipse_385" data-name="Ellipse 385" cx="1.5" cy="1.5" r="1.5" transform="translate(554 226)" fill="#fff"/>
                        <circle id="Ellipse_386" data-name="Ellipse 386" cx="1.5" cy="1.5" r="1.5" transform="translate(559 226)" fill="#fff"/>
                    </g>
                </svg>
                <ol>
                    <li><a href="{{ route('studentCapability.academicYear') }}">Pembayaran Santri</a></li>
                    <li><a href="{{ route('studentCapability.academicYear') }}">Kesanggupan</a></li>
                    <li>
                        <a href="{{ route('studentCapability.grade', [
                            'academic_year' => getAcademicYearId($student_grade->current_academic_year),
                        ]) }}">{{ $student_grade->current_academic_year }}</a>
                    </li>
                </ol>
            </li>
            <li>
                <a href="{{ route('studentCapability.capability', [
                    'academic_year' => getAcademicYearId($student_grade->current_academic_year),
                    'grade'         => getGradeId($student_grade->grade)
                ]) }}">Kelas {{ $student_grade->grade }}</a>
            </li>
            <li>
                <a href="{{ route('studentCapability.studentCapability', $student_grade->id) }}">Detail</a>
            </li>
            <li>
                <span>Item Kesanggupan</span>
            </li>
        </ol>
    </div>
</header>