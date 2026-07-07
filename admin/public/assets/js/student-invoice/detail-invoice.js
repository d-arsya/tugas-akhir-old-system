function changePaid() {
    if ($(".tbr_paid").hasClass("tbr_deactive")) {
        $(".tbr_paid").removeClass("tbr_deactive");
        $(".tbr_paid").addClass("tbr_active");
        $(".tbr_paid").removeClass("tbr_btn-light-success");
        $(".tbr_paid").addClass("tbr_btn-success");
        $(".tbr_paid").find(".invisible-icon").addClass("d-none");
        $(".tbr_paid").find(".visible-icon").removeClass("d-none");
    } else if ($(".tbr_paid").hasClass("tbr_active")) {
        $(".tbr_paid").removeClass("tbr_active");
        $(".tbr_paid").addClass("tbr_deactive");
        $(".tbr_paid").removeClass("tbr_btn-success");
        $(".tbr_paid").addClass("tbr_btn-light-success");
        $(".tbr_paid").find(".invisible-icon").removeClass("d-none");
        $(".tbr_paid").find(".visible-icon").addClass("d-none");
    }

    // if (
    //     $(".tbr_paid").hasClass("tbr_active") &&
    //     $(".tbr_unpaid").hasClass("tbr_deactive")
    // ) {
    //     billDatatable.destroy();
    //     billDatatable = initStudentBillDT(
    //         urlPaidBill,
    //         orderFalseBill,
    //         selectorBill,
    //         datatableCallback,
    //         function (row, data, column) {
    //             datatableRowCallback(row, data, column);
    //         }
    //     );
    // } else if (
    //     $(".tbr_paid").hasClass("tbr_deactive") &&
    //     $(".tbr_unpaid").hasClass("tbr_deactive")
    // ) {
    //     billDatatable.destroy();
    //     billDatatable = initStudentBillDT(
    //         urlBill,
    //         orderFalseBill,
    //         selectorBill,
    //         datatableCallback,
    //         function (row, data, column) {
    //             datatableRowCallback(row, data, column);
    //         }
    //     );
    // } else if (
    //     $(".tbr_unpaid").hasClass("tbr_active") &&
    //     $(".tbr_paid").hasClass("tbr_active")
    // ) {
    //     billDatatable.destroy();
    //     billDatatable = initStudentBillDT(
    //         urlAllBill,
    //         orderFalseBill,
    //         selectorBill,
    //         datatableCallback,
    //         function (row, data, column) {
    //             datatableRowCallback(row, data, column);
    //         }
    //     );
    // } else if (
    //     $(".tbr_unpaid").hasClass("tbr_active") &&
    //     $(".tbr_paid").hasClass("tbr_deactive")
    // ) {
    //     billDatatable.destroy();
    //     billDatatable = initStudentBillDT(
    //         urlUnPaidBill,
    //         orderFalseBill,
    //         selectorBill,
    //         datatableCallback,
    //         function (row, data, column) {
    //             datatableRowCallback(row, data, column);
    //         }
    //     );
    // }
}

function changeUnPaid() {
    if ($(".tbr_unpaid").hasClass("tbr_deactive")) {
        $(".tbr_unpaid").removeClass("tbr_deactive");
        $(".tbr_unpaid").addClass("tbr_active");
        $(".tbr_unpaid").removeClass("tbr_btn-light-primary");
        $(".tbr_unpaid").addClass("tbr_btn-primary");
        $(".tbr_unpaid").find(".invisible-icon").addClass("d-none");
        $(".tbr_unpaid").find(".visible-icon").removeClass("d-none");
    } else if ($(".tbr_unpaid").hasClass("tbr_active")) {
        $(".tbr_unpaid").removeClass("tbr_active");
        $(".tbr_unpaid").addClass("tbr_deactive");
        $(".tbr_unpaid").removeClass("tbr_btn-primary");
        $(".tbr_unpaid").addClass("tbr_btn-light-primary");
        $(".tbr_unpaid").find(".visible-icon").addClass("d-none");
        $(".tbr_unpaid").find(".invisible-icon").removeClass("d-none");
    }
    // if (
    //     $(".tbr_unpaid").hasClass("tbr_active") &&
    //     $(".tbr_paid").hasClass("tbr_deactive")
    // ) {
    //     billDatatable.destroy();
    //     billDatatable = initStudentBillDT(
    //         urlUnPaidBill,
    //         orderFalseBill,
    //         selectorBill,
    //         datatableCallback,
    //         function (row, data, column) {
    //             datatableRowCallback(row, data, column);
    //         }
    //     );
    // } else if (
    //     $(".tbr_unpaid").hasClass("tbr_deactive") &&
    //     $(".tbr_paid").hasClass("tbr_deactive")
    // ) {
    //     billDatatable.destroy();
    //     billDatatable = initStudentBillDT(
    //         urlBill,
    //         orderFalseBill,
    //         selectorBill,
    //         datatableCallback,
    //         function (row, data, column) {
    //             datatableRowCallback(row, data, column);
    //         }
    //     );
    // } else if (
    //     $(".tbr_unpaid").hasClass("tbr_active") &&
    //     $(".tbr_paid").hasClass("tbr_active")
    // ) {
    //     billDatatable.destroy();
    //     billDatatable = initStudentBillDT(
    //         urlAllBill,
    //         orderFalseBill,
    //         selectorBill,
    //         datatableCallback,
    //         function (row, data, column) {
    //             datatableRowCallback(row, data, column);
    //         }
    //     );
    // } else if (
    //     $(".tbr_paid").hasClass("tbr_active") &&
    //     $(".tbr_unpaid").hasClass("tbr_deactive")
    // ) {
    //     billDatatable.destroy();
    //     billDatatable = initStudentBillDT(
    //         urlPaidBill,
    //         orderFalseBill,
    //         selectorBill,
    //         datatableCallback,
    //         function (row, data, column) {
    //             datatableRowCallback(row, data, column);
    //         }
    //     );
    // }
}
