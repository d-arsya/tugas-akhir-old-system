function bulkActionSubmit(e, formId, submitButtonId) {
    e.preventDefault();
    const submitButton = $(submitButtonId);
    const invisibleText = $(submitButtonId).find(".tbr_btn_text");
    const buttonText = $(submitButton).html();

    submitButton.prop("disabled", true);
    submitButton.append(
        `<div class="spinner-grow text-light" role="status"></div>`
    );
    invisibleText.addClass("tbr_invisible");

    $.ajax({
        url: $(formId).attr("action"),
        type: $(formId).attr("method"),
        data: $(formId).serialize(),
    })
        .done(function (res) {
            setTimeout(() => {
                InitDatatable.ajax.reload(function () {
                    if (res?.message) {
                        new PNotify({
                            title: "Berhasil!",
                            text: res?.message,
                            addclass: "icon-nb",
                            width: "340px",
                            icon: false,
                            type: "success",
                            animate_speed: "fast",
                        });
                    }

                    submitButtonId.prop("disabled", false);
                    submitButtonId.html(buttonText);

                    $.magnificPopup.close();
                }, false);

            }, 1000);
        })
        .fail(function (res) {
            let errorList = "";
            if (typeof res.responseJSON?.errors === "object") {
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
            $.magnificPopup.close();
            new PNotify({
                title: "<strong>Gagal!</strong>",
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
}

function bulkActionSelect(e, formId, submitButtonId) {
    e.preventDefault();
    const submitButton = $(submitButtonId);
    const invisibleText = $(submitButtonId).find(".tbr_btn_text");
    const buttonText = $(submitButton).html();

    submitButton.prop("disabled", true);
    submitButton
        .empty()
        .append(`<div class="spinner-grow text-light" role="status"></div>`);
    invisibleText.addClass("tbr_invisible");

    getData().then(function (res) {
        $.ajax({
            url: $(formId).attr("action"),
            type: $(formId).attr("method"),
            data: {
                _token: $("meta[name=csrf-token]").attr("content"),
                id: res.map((value) => value.id),
                major: $("#major").val(),
                blocked: $("#account-blocked").val()
            },
        })
            .done(function (res) {
                try {
                    setTimeout(() => {
                        InitDatatable.ajax.reload(function () {
                            if (res?.message) {
                                new PNotify({
                                    title: "Berhasil!",
                                    text: res?.message,
                                    addclass: "icon-nb",
                                    width: "340px",
                                    icon: false,
                                    type: "success",
                                    animate_speed: "fast",
                                });
                            }

                            submitButtonId.prop("disabled", false);
                            submitButtonId.html(buttonText);

                            $.magnificPopup.close();
                        }, false);
                    }, 1000);
                } catch (error) {
                    window.location.reload();
                }
            })
            .fail(function (res) {
                let errorList = "";
                if (typeof res.responseJSON?.errors === "object") {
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
                $.magnificPopup.close();
                new PNotify({
                    title: "<strong>Gagal!</strong>",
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
    });
}
