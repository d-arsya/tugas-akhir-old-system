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

/* ======================================
* Mengambil data yang terchecklist dari datatable
====================================== */
async function getData() {
    let data = [];

    $("[name='checkbox-datatable']:checked").each(function (index, value) {
        data.push({
            id: $(this).data("id"),
            masterId: InitDatatable.cell($(this).data("row"), 3).data(),
            name: InitDatatable.cell($(this).data("row"), 4).data(),
            status: parseStatusData(
                InitDatatable.cell($(this).data("row"), 9).data()
            ),
        });
    });

    if (data.length == $("[name='checkbox-datatable']:checked").length) {
        return data;
    }
}

// Jika checkbox pada header ter "checked", maka checkbox pada row akan ter "checked" semua.
// Jika checkbox pada header ter "uncheck", maka checkbox pada row akan ter "uncheck" semua.
// Jika semua row ter "checklist" maka bulk action ditambahkan class "tbr_active".
$("#tbr_check_all_header").on("click", function () {
    if ($(this).is(":checked")) {
        $(".tbr_data_check").prop("checked", true);
        $("#tbr_bulk_action").addClass("tbr_active");

        $(".tbr_data_check").each(function (index, element) {
            $(element).closest("tr").addClass("tbr_selected");
        })

        if (getTotalChecked() != 0) {
            $("#tbr_applied_item").removeClass("tbr_disabled");
        }
    } else {
        $(".tbr_data_check").prop("checked", false);
        $("#tbr_bulk_action").removeClass("tbr_active");

        $(".tbr_data_check").each(function (index, element) {
            $(element).closest("tr").removeClass("tbr_selected");
        })

        $("#tbr_applied_item").addClass("tbr_disabled");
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

    if ($(e.target).is(":checked")) {
        $(e.target).closest("tr").addClass("tbr_selected");
    } else {
        $(e.target).closest("tr").removeClass("tbr_selected")
    }

    if (getTotalChecked() == length) {
        $("#tbr_check_all_header").prop("checked", true);
    } else {
        $("#tbr_check_all_header").prop("checked", false);
        $("#tbr_applied_item").addClass("tbr_disabled");
    }

    if (getTotalChecked() > 0) {
        $("#tbr_bulk_action").addClass("tbr_active");
        $("#tbr_applied_item").removeClass("tbr_disabled");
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
            id: $(this).data("id")
        });
    });

    if (data.length == $("[name='checkbox-datatable']:checked").length) {
        return data;
    }
}

$("#tbr_applied_item").on("click", function (e) {
    const submitButton = $(this);
    const invisibleText = $(this).find('.tbr_btn_text');
    const buttonText = submitButton.html();

    e.preventDefault();
    submitButton.prop("disabled", true);
    submitButton.append(
        `<div class="spinner-grow text-light" role="status"></div>`
    );
    invisibleText.addClass("tbr_invisible");

    getData().then(function (data) {
        $.ajax({
            url: submitButton.data('url'),
            type: submitButton.data('method'),
            data: {
                _token: $("meta[name=csrf-token]").attr("content"),
                _method: 'PATCH',
                id: data.map((value) => value.id),
            },
        })
        .done(function (res) {
            new PNotify({
                title: "Berhasil!",
                text: res?.message,
                addclass: "icon-nb",
                width: "340px",
                icon: false,
                type: "success",
                animate_speed: "fast",
            });
            if (typeof redirect !== typeof undefined && redirect !== false) {
                setTimeout(function () {
                    window.location = redirect;
                }, 1000);
            } else {
                setTimeout(function () {
                    window.location.reload();
                }, 1000);
            }
        })
        .fail(function (res) {
            let errorList = "";
            if (typeof(res.responseJSON?.errors) === 'object') {
                $.each(res.responseJSON?.errors, function (key, value) {
                    if (value.length > 1) {
                        $.each(value, function (key, value) {
                            errorList += value + "<br/>";
                        });
                    } else {
                        errorList += value + "<br/>";
                    }
                });
            } else {
                errorList += res.responseJSON?.message;
            }
            new PNotify({
                title: "Gagal!",
                text: errorList,
                icon: false,
                width: "340px",
                type: "error",
                animate_speed: "fast",
            });
            submitButton.prop("disabled", false);
            submitButton.html(buttonText);
            if (res.responseJSON?.status === "session_expired") {
                setTimeout(function () {
                    window.location.reload();
                }, 1000);
            }
        });
    })

});