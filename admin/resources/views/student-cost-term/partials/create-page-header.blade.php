<header class="page-header">
    <h2>Detail Biaya Santri</h2>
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
                    <li><a href="{{ route('studentCost.index') }}">Data Master</a></li>
                    <li><a href="{{ route('studentCost.index') }}">Keuangan</a></li>
                    <li><a href="{{ route('studentCost.index') }}">Biaya Santri</a></li>
                </ol>
            </li>
            <li>
                <a href="{{ route('studentCost.grade', [
                    'academic_year' => $academic_year->id,
                ]) }}">{{ $academic_year->year }}</a>
            </li>
            <li>
                <a href="{{ route('studentCost.accounts', [
                    'academic_year' => $academic_year->id,
                    'grade' => $grade->id
                ]) }}">Kelas {{ $grade->label }}</a>
            </li>
            <li>
                <span>Detail</span>
            </li>
        </ol>
    </div>
</header>