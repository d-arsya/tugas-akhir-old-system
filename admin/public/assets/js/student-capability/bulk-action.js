/* ======================================
* Uncheck semua checkbox
====================================== */
function resetAllcheckbox() {
    $("[name='checkbox-datatable']").each(function (index, value) {
        $(this).prop("checked", false);
    });

    $("#tbr_check_all_header").prop("checked", false);

    $("#tbr_bulk_action").removeClass("tbr_active");
}

// Jika checkbox pada header ter "checked", maka checkbox pada row akan ter "checked" semua.
// Jika checkbox pada header ter "uncheck", maka checkbox pada row akan ter "uncheck" semua.
// Jika semua row ter "checklist" maka bulk action ditambahkan class "tbr_active".
$("#tbr_check_all_header").on("click", function () {
    if ($(this).is(":checked")) {
        if (!$(".tbr_data_check").parent().hasClass("d-none")) {
            $(".tbr_data_check").prop("checked", true);
        }

        $("#tbr_bulk_action").addClass("tbr_active");

        if (getTotalChecked() != 0) {
            $("#tbr_btn_create_capability").removeClass("tbr_disabled");
        }
    } else {
        if (!$(".tbr_data_check").parent().hasClass("d-none")) {
            $(".tbr_data_check").prop("checked", false);
        }

        $("#tbr_bulk_action").removeClass("tbr_active");

        $("#tbr_btn_create_capability").addClass("tbr_disabled");
    }
});

function getTotalChecked() {
    var totalchecked = 0;

    $(".tbr_data_check").each(function () {
        if ($(this).is(":checked")) {
            totalchecked += 1;
        }
    });

    return totalchecked;
}

// Ketika semua row ter "checked" dalam hal ini manual satu persatu, maka checkbox pada header ter "checked".
// Ketika semua row ter "uncheck" dalam hal ini manual satu persatu, maka checkbox pada header yer "uncheck".
// Jika ada salah satu atau beberapa row ter "checklist" maka bulk action ditambahkan class "tbr_active".
function checkCheckbox(e) {
    var length = $(".tbr_data_check").length;

    if (getTotalChecked() == length) {
        $("#tbr_check_all_header").prop("checked", true);
    } else {
        $("#tbr_check_all_header").prop("checked", false);
        $("#tbr_btn_create_capability").addClass("tbr_disabled");
    }

    if (getTotalChecked() > 0) {
        $("#tbr_bulk_action").addClass("tbr_active");
        $("#tbr_btn_create_capability").removeClass("tbr_disabled");
    } else {
        $("#tbr_bulk_action").removeClass("tbr_active");
    }
}

/* ======================================
* Mengambil data yang terchecklist dari datatable
====================================== */
async function getData() {
    let data = [];

    $("[name='checkbox-datatable']:checked").each(function (index, value) {
        data.push({
            id: $(this).data("id"),
        });
    });

    if (data.length == $("[name='checkbox-datatable']:checked").length) {
        return data;
    }
}