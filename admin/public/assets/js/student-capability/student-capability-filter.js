$("#search_filter").on("keyup", function () {
    const tableId = $('table').attr("id");
    const inputValue = $(this).val();
    const searchInput = $(`#${tableId}_filter`).find("input");

    searchInput.val(inputValue);
    searchInput.trigger("keyup");
});