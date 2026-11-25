$(".modal-basic").magnificPopup({
    type: "inline",
    preloader: false,
    modal: true,
});

$(document).on("click", ".modal-dismiss", function (e) {
    e.preventDefault();
    $.magnificPopup.close();
});

function deleteData(event, id, url) {
    event.preventDefault();

    $.magnificPopup.open({
        type: "inline",
        fixedContentPos: false,
        fixedBgPos: true,
        overflowY: "auto",
        closeBtnInside: true,
        preloader: false,
        midClick: true,
        removalDelay: 300,
        mainClass: "my-mfp-zoom-in",
        modal: true,

        items: {
            src: $("#modalDelete"),
            type: "inline",
        },
        callbacks: {
            open: function () {
                const delete_button = $(".delete");
                const invisibleText = $(".delete").find(".tbr_btn_text");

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
                            const reload = async () => {
                                await Promise.all([
                                    levelDatatable.ajax.reload(function () {
                                        return true;
                                    }, null),
                                    gradeDatatable.ajax.reload(function () {
                                        return true;
                                    }, null),
                                ]);
                            };

                            reload().then(function () {
                                new PNotify({
                                    title: "Berhasil!",
                                    text: res.message,
                                    type: "success",
                                    addclass: "icon-nb",
                                    width: "340px",
                                    animate_speed: "fast",
                                    icon: false,
                                });
                                setTimeout(() => {
                                    delete_button.prop("disabled", false);
                                    delete_button.html(
                                        "<span class='tbr_btn_text'>Ya, hapus</span>"
                                    );

                                    $.magnificPopup.close();
                                }, 1000);
                            });
                        })
                        .fail(function (res) {
                            let errorList = "";
                            if (typeof res.responseJSON?.errors === "object") {
                                $.each(
                                    res.responseJSON?.errors,
                                    function (key, value) {
                                        if (value.length > 1) {
                                            $.each(
                                                value,
                                                function (key, value) {
                                                    errorList +=
                                                        value + "<br/>";
                                                }
                                            );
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
                                delete_button.html(
                                    "<span class='tbr_btn_text'>Ya, hapus</span>"
                                );
                                $.magnificPopup.close();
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
