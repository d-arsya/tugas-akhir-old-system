$("#show_entry_ewallet").on("change", function () {
    const tableId = 'ewallet-table';
    const selectedValue = $(this).val();

    $(`select[name^='${tableId}']`).val(selectedValue);
    $(`select[name^='${tableId}']`).trigger('change');
});

$("#search_filter_ewallet").on("keyup", function () {
    const tableId = 'ewallet-table';
    const inputValue = $(this).val();
    const searchInput = $(`#${tableId}_filter`).find("input");

    searchInput.val(inputValue);
    searchInput.trigger("keyup");
});