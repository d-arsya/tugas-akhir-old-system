$(".modal-basic").magnificPopup({
    type: "inline",
    preloader: false,
    modal: true,
});

$(document).on("click", ".modal-dismiss", function (e) {
    e.preventDefault();
    $.magnificPopup.close();
});

function deleteData(event, id, url, datatableName = null) {
    event.preventDefault();

    $.magnificPopup.open({
        type: 'inline',
        fixedContentPos: false,
        fixedBgPos: true,
        overflowY: 'auto',
        closeBtnInside: true,
        preloader: false,
        midClick: true,
        removalDelay: 300,
        mainClass: 'my-mfp-zoom-in',
        modal: true,

        items: {
            src: $("#modalDelete"),
            type: "inline",
        },
        callbacks: {
            open: function () {
                const delete_button = $(".delete");
                const invisibleText = $(".delete").find('.tbr_btn_text');

                delete_button.off().on("click", function () {
                    $.ajax({
                        url: url,
                        type: "POST",
                        data: {
                            _method: "DELETE",
                            _token: $("meta[name=csrf-token]").attr("content"),
                        },
                        beforeSend: function () {
                            delete_button.prop("disabled", true);
                            delete_button.append(
                                `<div class="spinner-grow text-light" role="status"></div>`
                            );
                            invisibleText.addClass("tbr_invisible");
                        },
                    })
                        .done(function (res) {
                            new PNotify({
                                title: "Berhasil!",
                                text: res.message,
                                type: "success",
                                addclass: "icon-nb",
                                width: "340px",
                                animate_speed: "fast",
                                icon: false,
                            });

                            reloadDT(datatableName);

                            setTimeout(() => {
                                delete_button.prop("disabled", false);
                                delete_button.html("<span class='tbr_btn_text'>Ya, hapus</span>");

                                $.magnificPopup.close();
                            }, 500);
                        })
                        .fail(function (res) {
                            let errorList = "";
                            if (typeof (res.responseJSON?.errors) === 'object') {
                                $.each(
                                    res.responseJSON?.errors,
                                    function (key, value) {
                                        if (value.length > 1) {
                                            $.each(value, function (key, value) {
                                                errorList += value + "<br/>";
                                            });
                                        } else {
                                            errorList += value + "<br/>";
                                        }
                                    }
                                );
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

                            setTimeout(() => {
                                delete_button.prop("disabled", false);
                                delete_button.html("<span class='tbr_btn_text'>Ya, hapus</span>");
                            }, 1000);

                            if (
                                res.responseJSON?.status === "session_expired"
                            ) {
                                setTimeout(function () {
                                    window.location.reload();
                                }, 1000);
                            }
                        });
                });
            },
        },
    });
}

async function reloadDT($dtName) {
    if ($dtName === "new") {
        newRegistrantDatatable.ajax.reload(function () {
            $("#new-registrant-count").html(newRegistrantDatatable.rows().count());
            updateRegistrantCount({
                new: newRegistrantDatatable.rows().count(),
                approve: approveRegistrantDatatable.rows().count(),
                reject: rejectRegistrantDatatable.rows().count()
            });
        });
    }

    if ($dtName === "approve") {
        approveRegistrantDatatable.ajax.reload(function () {
            $("#approve-registrant-count").html(approveRegistrantDatatable.rows().count());
            updateRegistrantCount({
                new: newRegistrantDatatable.rows().count(),
                approve: approveRegistrantDatatable.rows().count(),
                reject: rejectRegistrantDatatable.rows().count()
            });
        });
    }

    if ($dtName === "reject") {
        rejectRegistrantDatatable.ajax.reload(function () {
            $("#reject-registrant-count").html(rejectRegistrantDatatable.rows().count());
            updateRegistrantCount({
                new: newRegistrantDatatable.rows().count(),
                approve: approveRegistrantDatatable.rows().count(),
                reject: rejectRegistrantDatatable.rows().count()
            });
        });
    }
}

function updateRegistrantCount(registrantCountObject) {
    $("#registrant-count-label").html(
        registrantCountObject.new + registrantCountObject.approve + registrantCountObject.reject
    );
}