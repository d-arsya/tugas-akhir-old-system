function addTransactionAjax(event, form) {
    event.preventDefault();

    const data = form.serialize()
    const url = form.attr("action")
    const submitButton = form.find("button[type=submit]")
    const submitButtonText = submitButton.text()
    const invisibleText = submitButton.find(".tbr_btn_text")

    submitButton.prop("disabled", true)
    submitButton.append(
        `<div class="spinner-grow text-light" role="status"></div>`
    )
    invisibleText.addClass("tbr_invisible")

    $.ajax({
        url: url,
        type: "POST",
        data: data,
        success: function (res) {
            var stack_topleft = {
                dir1: "down",
                dir2: "left",
                push: "bottom",
                spacing1: 50,
                spacing2: 100
            }
            new PNotify({
                title: "Berhasil",
                text: res.message,
                addclass: "notification-primary",
                icon: "tbr_icon_success",
                type: "success",
                stack: stack_topleft,
                width: "348px",
                buttons: {
                    sticker: false
                }
            })
            if (res.redirect) {
                setTimeout(function () {
                    window.location = res.redirect
                }, 1000)
            } else {
                setTimeout(function () {
                    window.location.reload()
                }, 1000)
            }
        },
        error: function (res) {
            let errorList = ""
            if (typeof res.responseJSON.errors === "object") {
                $.each(res.responseJSON.errors, function (key, value) {
                    if (value.length > 1) {
                        $.each(value, function (key, value) {
                            errorList += value + "<br/>"
                        })
                    } else {
                        errorList += value + "<br/>"
                    }
                })
            } else {
                errorList +=
                    "Terjadi kesalahan pada sistem. Silakan reload ulang halaman ini."
            }
            var stack_topleft = {
                dir1: "down",
                dir2: "left",
                push: "bottom",
                spacing1: 50,
                spacing2: 100
            }
            new PNotify({
                title: "Gagal!",
                text: errorList,
                addclass: "notification-error",
                icon: "tbr_icon_error",
                type: "error",
                stack: stack_topleft,
                width: "348px",
                buttons: {
                    sticker: false
                }
            })

            submitButton.prop("disabled", false)
            submitButton.html(submitButtonText)
            invisibleText.removeClass("tbr_invisible")

            if (res.responseJSON?.status === "session_expired") {
                setTimeout(function () {
                    window.location.reload()
                }, 1000)
            }
        }
    })
}

function defaultAjaxWithFile(form) {
    const data = new FormData(form[0])
    const url = form.attr("action")
    const submitButton = form.find("button[type=submit]")
    const submitButtonText = submitButton.text()
    const invisibleText = submitButton.find(".tbr_btn_text")

    submitButton.prop("disabled", true)
    submitButton.append(
        `<div class="spinner-grow text-light" role="status"></div>`
    )
    invisibleText.addClass("tbr_invisible")

    $.ajax({
        url: url,
        type: "POST",
        data: data,
        processData: false,
        contentType: false,
        success: function (res) {
            var stack_topleft = {
                dir1: "down",
                dir2: "left",
                push: "bottom",
                spacing1: 50,
                spacing2: 100
            }
            new PNotify({
                title: "Berhasil",
                text: res.message,
                addclass: "notification-primary",
                icon: "tbr_icon_success",
                type: "success",
                stack: stack_topleft,
                width: "348px",
                buttons: {
                    sticker: false
                }
            })
            if (res.redirect) {
                setTimeout(function () {
                    window.location = res.redirect
                }, 1000)
            } else {
                setTimeout(function () {
                    window.location.reload()
                }, 1000)
            }
        },
        error: function (res) {
            let errorList = ""
            if (typeof res.responseJSON.errors === "object") {
                $.each(res.responseJSON.errors, function (key, value) {
                    if (value.length > 1) {
                        $.each(value, function (key, value) {
                            errorList += value + "<br/>"
                        })
                    } else {
                        errorList += value + "<br/>"
                    }
                })
            } else {
                errorList +=
                    "Terjadi kesalahan pada sistem. Silakan reload ulang halaman ini."
            }
            var stack_topleft = {
                dir1: "down",
                dir2: "left",
                push: "bottom",
                spacing1: 50,
                spacing2: 100
            }
            new PNotify({
                title: "Gagal!",
                text: errorList,
                addclass: "notification-error",
                icon: "tbr_icon_error",
                type: "error",
                stack: stack_topleft,
                width: "348px",
                buttons: {
                    sticker: false
                }
            })

            submitButton.prop("disabled", false)
            submitButton.html(submitButtonText)
            invisibleText.removeClass("tbr_invisible")

            if (res.responseJSON?.status === "session_expired") {
                setTimeout(function () {
                    window.location.reload()
                }, 1000)
            }
        }
    })
}
