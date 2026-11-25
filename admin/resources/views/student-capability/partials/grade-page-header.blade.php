<header class="page-header">
    <h2>Kesanggupan</h2>
    <div class="right-wrapper text-right">
        <ol class="breadcrumbs">
            <li>
                <a href="{{ url('/') }}">
                    <i class="bx bx-home-alt" aria-hidden="true"></i>
                </a>
            </li>
            <li>
                <a href="{{ route('studentCapability.academicYear') }}">Pembayaran Santri</a>
            </li>
            <li>
                <a href="{{ route('studentCapability.academicYear') }}">Kesanggupan</a>
            </li>
            <li>
                <span>{{ $academic_year->year }}</span>
            </li>
        </ol>
    </div>
</header>