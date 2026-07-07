<div class="card tbr_card mb-3 mb-lg-0">
    <div class="card-body px-0">
        <form action="{{ route('dashboard.index') }}" id="student_grade" method="GET">
            <div class="tbr_chart_filter d-flex justify-content-end align-items-center">
                <div class="form-group">
                    <select
                        class="form-control"
                        name="grade"
                        id="grade"
                        autocomplete="off"
                        data-plugin-selectTwo
                        onchange="document.getElementById('student_grade').submit();"
                    >
                        @foreach ($grades as $grade)
                        <option value="{{ $grade->label }}" {{ $grade->label == $grade_id ? 'selected' : '' }}>Kelas {{ $grade->label }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </form>
        <div class="reload" id="lineChart" style="min-height: 380px;"></div>
        <div class="text-center">
            <h4 class="tbr_card_xs_title mt-2 mb-0">5 Tahun Ajaran Terakhir</h4>
            <p class="tbr_text-grey mb-0">Hover pada bullet untuk melihat jumlah per tahun.</p>
        </div>
    </div>
</div>