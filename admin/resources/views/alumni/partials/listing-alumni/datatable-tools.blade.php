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
    <div class="col-md-3">
        <div class="form-group mb-2">
            <select
                name="province_id"
                id="province_id"
                class="form-control results-per-page"
                data-plugin-selectTwo
            >
                <option value="" selected title="Select">Provinsi</option>
                @foreach ($provinces as $province)
                    <option value="{{ $province->id }}">{{ $province->name }}</option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group mb-2">
            <select
                name="regency_id"
                id="regency_id"
                class="form-control results-per-page"
                data-plugin-selectTwo
            >
                <option value="" selected title="Select">Kabupaten</option>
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