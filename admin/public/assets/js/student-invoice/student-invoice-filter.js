$("#show_entry").on("change", function () {
    const tableId = $('table').attr("id");
    const selectedValue = $(this).val();

    $(`select[name^='${tableId}']`).val(selectedValue);
    $(`select[name^='${tableId}']`).trigger('change');
});

$("#search_filter").on("keyup", function () {
    const tableId = $('table').attr("id");
    const inputValue = $(this).val();
    const searchInput = $(`#${tableId}_filter`).find("input");

    searchInput.val(inputValue);
    searchInput.trigger("keyup");
});

$("#grade").on("select2:select", function (e) {
    const data = e.params.data;
    if(data) {
        InitDatatable.draw();
    }
});

$("#subgrade").on("select2:select", function (e) {
    const data = e.params.data;
    if(data) {
        InitDatatable.draw();
    }
});