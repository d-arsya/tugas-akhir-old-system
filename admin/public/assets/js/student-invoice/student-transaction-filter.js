$("#show_entry_transaction").on("change", function () {
    const tableId = 'student-transaction-table';
    const selectedValue = $(this).val();

    $(`select[name^='${tableId}']`).val(selectedValue);
    $(`select[name^='${tableId}']`).trigger('change');
});

$("#search_filter_transaction").on("keyup", function () {
    const tableId = 'student-transaction-table';
    const inputValue = $(this).val();
    const searchInput = $(`#${tableId}_filter`).find("input");

    searchInput.val(inputValue);
    searchInput.trigger("keyup");
});