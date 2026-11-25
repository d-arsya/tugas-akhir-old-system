$("#show_entry_bill").on("change", function () {
    const tableId = 'student-bill-table';
    const selectedValue = $(this).val();

    $(`select[name^='${tableId}']`).val(selectedValue);
    $(`select[name^='${tableId}']`).trigger('change');
});

$("#search_filter_bill").on("keyup", function () {
    const tableId = 'student-bill-table';
    const inputValue = $(this).val();
    const searchInput = $(`#${tableId}_filter`).find("input");

    searchInput.val(inputValue);
    searchInput.trigger("keyup");
});

$("#cost").on("select2:select", function (e) {
    const data = e.params.data;
    if(data) {
        billDatatable.draw();
    }
});

$(".tbr_unpaid").on("select2:select", function (e) {
    const data = e.params.data;
    if(data) {
        billDatatable.draw();
    }
});

$(".tbr_paid").on("select2:select", function (e) {
    const data = e.params.data;
    if(data) {
        billDatatable.draw();
    }
});

const DateTime = luxon.DateTime;

function datatableRowCallback(row, data, nColumn) {
    var date = data['jatuh_tempo'];
    var date1 = date.substring(
        date.indexOf(">") + 1,
        date.lastIndexOf("</")
    );
    var date2 = Math.round(DateTime.now().toMillis() / 1000);
    var status = data['status']?.substring(
        data['status'].indexOf(">") + 1,
        data['status'].lastIndexOf("</")
    );

    if (date1 < date2 && status != 'Dibayar') {
        $("td", row).css("background-color", "#FDEDEF");
    }
}