/** datatable external entry */
$("#show_entry").on("change", function () {
    const tableId = $("table").attr("id");
    const selectedValue = $(this).val();

    $(`select[name^='${tableId}']`).val(selectedValue);
    $(`select[name^='${tableId}']`).trigger("change");
});

/** datatable external search */
$("#search_filter").on("keyup", function () {
    const tableId = $("table").attr("id");
    const inputValue = $(this).val();
    const searchInput = $(`#${tableId}_filter`).find("input");

    searchInput.val(inputValue);
    searchInput.trigger("keyup");
});

/** Filter kelas santri */
$("#grade").on("select2:select", function (e) {
    const data = e.params.data;
    InitDatatable.column(4).search(data.id, true, false).draw();
});

/** Filter sub kelas santri */
$("#subgrade").on("select2:select", function (e) {
    const data = e.params.data;
    InitDatatable.column(5).search(data.id, true, false).draw();
});

/** Filter kesanggupan santri */
$("#capability_filter").on("select2:select", function (e) {
    const data = e.params.data;
    InitDatatable.column(6).search(data.id, true, false).draw();

    resetAll();

    if (data.id != "") {
        $(".tbr_data_check")
            .parent()
            .each(function (index, element) {
                $(element).removeClass("d-none");
            });
        return;
    }

    $(".tbr_data_check")
        .parent()
        .each(function (index, element) {
            $(element).addClass("d-none");
        });
});

/** Update url tombol buat kesanggupan */
function setUrlButtonCreateCapability(value) {
    const btn = $("#tbr_btn_create_capability");

    if (value == 'Sudah memiliki kesanggupan') {
        btn.attr("data-action", "update");
        return
    }

    btn.attr("data-action", "create");
}

/** Mereset semua logic bulk action */
function resetAll() {
    $("#tbr_check_all_header").prop("checked", false);
    $(".tbr_data_check").prop("checked", false);

    $("#tbr_btn_create_capability").addClass("tbr_disabled");

    $(".tbr_data_check").each(function (index, element) {
        $(element).closest("tr").removeClass("tbr_selected");
    });
}
