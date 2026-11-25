<div class="row justify-content-center mb-1">
    <div class="col-md-3">
        <div class="form-group tbr_results_per_page mx-auto ml-md-0 mb-2">
            <select
                name="Show"
                id="Show"
                class="form-control"
                data-plugin-selectTwo
            >
                <option value="10">10</option>
                <option value="25">25</option>
                <option value="50">50</option>
                <option value="100">100</option>
            </select>
        </div>
    </div>
    <div class="col-md-3"></div>
    <div class="col-md-3">
        <div class="form-group mb-2">
            <select
                name="filter_sub_grade"
                id="filter_sub_grade"
                class="form-control results-per-page"
                data-plugin-selectTwo
            >
                <option value="" selected title="Select">Semua Subkelas</option>
                <option value="undefined">Undefined</option>
                @foreach ($sub_grades as $sub_grade)
                    <option value="{{ $sub_grade->label }}">{{ $sub_grade->label }}</option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group tbr_search_term mb-2">
            <input
                type="text"
                name="search"
                id="search"
                class="form-control"
                placeholder="Search"
                spellcheck="false"
            >
        </div>
    </div>
</div>