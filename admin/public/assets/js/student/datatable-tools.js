$(document).on("keyup", ".tbr_search_term input", function () {
    var $this = $(this),
        $dataTable = $this
            .closest(".tbr_table_container")
            .find(".tbr_table")
            .DataTable();
    $dataTable.search($this.val()).draw();
});

$(document).on("change", ".tbr_results_per_page select", function () {
    var $this = $(this),
        $dataTable = $this
            .closest(".tbr_table_container")
            .find(".tbr_table")
            .DataTable();
    $dataTable.page.len($this.val()).draw();
});

$(document).on("change", 'select[name="filter_sub_grade"]', function () {
    if (!$(this).val()) {
        return InitDatatable
            .columns(8)
            .search('')
            .draw();
    }

    InitDatatable
        .columns(8)
        .search($(this).val())
        .draw();
});