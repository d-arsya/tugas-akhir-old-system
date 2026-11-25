<header class="page-header pr-3">
    <h2 class="pr-2">Import Santri</h2>
    <span class="tbr_label tbr_label-secondary mr-2">{{ $academic_year->year }}</span>
    <span class="tbr_label tbr_label-warning mr-2 d-none d-md-inline-block">Kelas {{ $grade }}</span>
    <span class="tbr_label tbr_label-warning mr-2 d-md-none">{{ $grade }}</span>
    <span class="tbr_label tbr_label-info">{{ $sub_grade }}</span>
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
                    <li><a href="{{ route('student.index') }}">Santri</a></li>
                    <li><a href="{{ route('student.index') }}">Akademik</a></li>
                </ol>
            </li>
            <li>
                {{-- Dynamic Bradcrumb --}}
                <a href="{{ route('student.index') }}">Data Santri</a>
            </li>
            <li>
                {{-- Dynamic Bradcrumb --}}
                <a href="{{ route('student.grades', $academic_year->id) }}">{{ $academic_year->year }}</a>
            </li>
            <li>
                <span>Import</span>
            </li>
        </ol>
    </div>
</header>