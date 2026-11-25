var DateTime = luxon.DateTime;

$(".input-daterange").datepicker({
    format: "dd/mm/yyyy",
    language: "id",
});

var newMinDate = "";
var newMaxDate = "";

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

// $("#date_start")
//     .datepicker()
//     .change(function () {
//         newMinDate = DateTime.fromFormat(this.value, "dd/MM/yyyy")
//             .startOf("day")
//             .toMillis();
//         InitDatatable.draw();
//     });

// $("#date_end")
//     .datepicker()
//     .change(function () {
//         newMaxDate = DateTime.fromFormat(this.value, "dd/MM/yyyy")
//             .endOf("day")
//             .toMillis();
//         InitDatatable.draw();
//     });

// $.fn.dataTableExt.afnFiltering.push(function (oSettings, aData, iDataIndex) {
//     if (oSettings.nTable.id !== "transaction-table") {
//         return true;
//     }

//     console.log( aData['id_pembayaran']);
//     if (typeof aData._date == "undefined") {
//         aData._date = aData['id_pembayaran'].substring(0, 10) * 1000
//     }

//     if (newMinDate && !isNaN(newMinDate)) {
//         if (aData._date < newMinDate) {
//             return false;
//         }
//     }

//     if (newMaxDate && !isNaN(newMaxDate)) {
//         if (aData._date > newMaxDate) {
//             return false;
//         }
//     }

//     if (!aData._date) {
//         return false;
//     }

//     return true;
// });