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

$(document).on("change", 'select[name="regency_id"]', function () {
    if (!$(this).val()) {
        return InitDatatable
            .columns(5)
            .search('')
            .draw();
    }

    InitDatatable
        .columns(5)
        .search($(this).val())
        .draw();
});

/* ======================================
* Kolom table yang dinamik
====================================== */
function columnVisible() {
    const nameVisibility = $("#invisible-column").data("name");

    if (typeof(InitDatatable) != 'object') {
        return false;
    }

    if (nameVisibility == 0) {
        InitDatatable.columns(2).visible(false);
    }
}