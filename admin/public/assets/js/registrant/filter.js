var DateTime = luxon.DateTime;

$(".input-daterange").datepicker({
    format: "dd/mm/yyyy",
    language: "id",
});

var newMinDate = "";
var newMaxDate = "";

$("#level_new_data").on("select2:select", function (e) {
    const data = e.params.data;
    newRegistrantDatatable.column(4).search(data.id, true, false).draw();
});

$("#registration_path_new_data").on("select2:select", function (e) {
    const data = e.params.data;
    newRegistrantDatatable.column(6).search(data.id, true, false).draw();
});

$("#date_start_new_data")
    .datepicker()
    .change(function () {
        newMinDate = DateTime.fromFormat(this.value, "dd/MM/yyyy")
            .startOf("day")
            .toMillis();
        newRegistrantDatatable.draw();
    });

$("#date_end_new_data")
    .datepicker()
    .change(function () {
        newMaxDate = DateTime.fromFormat(this.value, "dd/MM/yyyy")
            .endOf("day")
            .toMillis();
        newRegistrantDatatable.draw();
    });

$("#level_accepted_data").on("select2:select", function (e) {
    const data = e.params.data;
    approveRegistrantDatatable.column(5).search(data.id, true, false).draw();
});

$("#registration_path_accepted_data").on("select2:select", function (e) {
    const data = e.params.data;
    approveRegistrantDatatable.column(7).search(data.id, true, false).draw();
});

let approveMinDate = "";
let approveMaxDate = "";

$("#date_start_accepted_data")
    .datepicker()
    .change(function () {
        approveMinDate = DateTime.fromFormat(this.value, "dd/MM/yyyy")
            .startOf("day")
            .toMillis();
        approveRegistrantDatatable.draw();
    });

$("#date_end_accepted_data")
    .datepicker()
    .change(function () {
        approveMaxDate = DateTime.fromFormat(this.value, "dd/MM/yyyy")
            .endOf("day")
            .toMillis();
        approveRegistrantDatatable.draw();
    });

let rejectMinDate = "";
let rejectMaxDate = "";

$("#level_rejected_data").on("select2:select", function (e) {
    const data = e.params.data;
    rejectRegistrantDatatable.column(4).search(data.id, true, false).draw();
});

$("#registration_path_rejected_data").on("select2:select", function (e) {
    const data = e.params.data;
    rejectRegistrantDatatable.column(5).search(data.id, true, false).draw();
});

$("#date_start_rejected_data")
    .datepicker()
    .change(function () {
        rejectMinDate = DateTime.fromFormat(this.value, "dd/MM/yyyy")
            .startOf("day")
            .toMillis();
        rejectRegistrantDatatable.draw();
    });

$("#date_end_rejected_data")
    .datepicker()
    .change(function () {
        rejectMaxDate = DateTime.fromFormat(this.value, "dd/MM/yyyy")
            .endOf("day")
            .toMillis();
        rejectRegistrantDatatable.draw();
    });

$.fn.dataTableExt.afnFiltering.push(function (oSettings, aData, iDataIndex) {
    if (oSettings.nTable.id !== "new-registrant-table") {
        return true;
    }

    if (typeof aData._date == "undefined") {
        aData._date = DateTime.fromFormat(aData[5].substring(11, 28), "dd-MM-yyyy, hh:mm").toMillis()
        console.log(aData._date);
    }

    if (newMinDate && !isNaN(newMinDate)) {
        if (aData._date < newMinDate) {
            return false;
        }
    }

    if (newMaxDate && !isNaN(newMaxDate)) {
        if (aData._date > newMaxDate) {
            return false;
        }
    }

    if (!aData._date) {
        return false;
    }

    return true;
});

$.fn.dataTableExt.afnFiltering.push(function (oSettings, aData, iDataIndex) {
    if (oSettings.nTable.id !== "approve-registrant-table") {
        return true;
    }

    if (typeof aData._date == "undefined") {
        aData._date = DateTime.fromFormat(aData[6].substring(11, 28), "dd-MM-yyyy, hh:mm").toMillis();
    }

    if (approveMinDate && !isNaN(approveMinDate)) {
        if (aData._date < approveMinDate) {
            return false;
        }
    }

    if (approveMaxDate && !isNaN(approveMaxDate)) {
        if (aData._date > approveMaxDate) {
            return false;
        }
    }

    if (!aData._date) {
        return false;
    }

    return true;
});

$.fn.dataTableExt.afnFiltering.push(function (oSettings, aData, iDataIndex) {
    if (oSettings.nTable.id !== "reject-registrant-table") {
        return true;
    }

    if (typeof aData._date == "undefined") {
        aData._date = DateTime.fromFormat(aData[5].substring(11, 28), "dd-MM-yyyy, hh:mm").toMillis();
        aData._date2 = DateTime.fromFormat(aData[7].substring(11, 28), "dd-MM-yyyy, hh:mm").toMillis();
    }

    if (rejectMinDate && !isNaN(rejectMinDate)) {
        if ((aData._date < rejectMinDate) && (aData._date2 < rejectMinDate)) {
            return false;
        }
    }

    if (rejectMaxDate && !isNaN(rejectMaxDate)) {
        if ((aData._date > rejectMaxDate) && (aData._date2 > rejectMaxDate)) {
            return false;
        }
    }

    if (!aData._date) {
        return false;
    }

    return true;
});