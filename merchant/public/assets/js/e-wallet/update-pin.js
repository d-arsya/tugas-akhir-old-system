var pincodeInputValue = ""
var pincodeInputConfirmValue = ""

/** ANCHOR ajax validate previous pin */
$("#tbr_prev_pin")
    .find(".tbr_next")
    .on("click", function (e) {
        e.preventDefault()

        const ajaxData = {
            _token: $('meta[name="csrf-token"]').attr("content"),
            pin: prevPincodeInputValue
        }

        const submitButton = $(this)
        const submitButtonText = submitButton.html()
        const validateUrl = submitButton.data("url")
        const invisibleText = submitButton.find(".tbr_btn_text")

        submitButton.prop("disabled", true)
        submitButton.append(
            `<div class="spinner-grow text-light" role="status"></div>`
        )
        invisibleText.addClass("tbr_invisible")

        $.ajax({
            url: validateUrl,
            type: "POST",
            data: ajaxData
        })
            .done(function (res) {
                setTimeout(() => {
                    $("#tbr_prev_pin").addClass("d-none")
                    initPincodeInput("pincodeInput")
                    $("#tbr_validate_pin").removeClass("d-none")

                    submitButton.prop("disabled", false)
                    submitButton.html(submitButtonText)
                    invisibleText.removeClass("tbr_invisible")
                }, 500)
            })
            .fail(function (res) {
                let errorList = ""
                if (typeof res.responseJSON?.errors === "object") {
                    $.each(res.responseJSON?.errors, function (key, value) {
                        if (value.length > 1) {
                            $.each(value, function (key, value) {
                                errorList += value + "<br/>"
                            })
                        } else {
                            errorList += value + "<br/>"
                        }
                    })
                } else {
                    errorList += res.responseJSON?.message
                }

                submitButton.prop("disabled", false)
                submitButton.html(submitButtonText)
                invisibleText.removeClass("tbr_invisible")

                resetPincodeInput(
                    "prevPincodeInputValue",
                    "#tbr_ewallet_prev_pin"
                )

                // show alert error
                const alert = `<div class="alert tbr_alert-danger tbr_weight-bold text-center tbr_w-lg-290px mt-2 mb-0" role="alert">${errorList}</div>`
                $("#tbr_prev_pin").find(".tbr_alert_wrapper").html(alert)
            })
    })

/** ANCHOR ajax validate pin */
$("#tbr_validate_pin")
    .find(".tbr_next")
    .on("click", function (e) {
        e.preventDefault()

        const ajaxData = {
            _token: $('meta[name="csrf-token"]').attr("content"),
            pin: pincodeInputValue
        }

        const validatePinUrl = $(this).data("url")
        const submitButton = $(this)
        const submitButtonText = submitButton.html()
        const invisibleText = $(this).find(".tbr_btn_text")

        submitButton.prop("disabled", true)
        submitButton.append(
            `<div class="spinner-grow text-light" role="status"></div>`
        )
        invisibleText.addClass("tbr_invisible")

        $.ajax({
            url: validatePinUrl,
            type: "POST",
            data: ajaxData
        })
            .done(function (res) {
                setTimeout(() => {
                    $("#tbr_validate_pin").addClass("d-none")
                    initPincodeInput(
                        "pincodeInputConfirm",
                        "#tbr_ewallet_pin_confirm"
                    )
                    $("#tbr_confirm_pin").removeClass("d-none")
                    $("#tbr_confirm_pin").find(".tbr_alert_wrapper").html("")

                    submitButton.prop("disabled", false)
                    submitButton.html(submitButtonText)
                    invisibleText.removeClass("tbr_invisible")
                }, 500)
            })
            .fail(function (res) {
                let errorList = ""
                if (typeof res.responseJSON?.errors === "object") {
                    $.each(res.responseJSON?.errors, function (key, value) {
                        if (value.length > 1) {
                            $.each(value, function (key, value) {
                                errorList += value + "<br/>"
                            })
                        } else {
                            errorList += value + "<br/>"
                        }
                    })
                } else {
                    errorList += res.responseJSON?.message
                }

                submitButton.prop("disabled", false)
                submitButton.html(submitButtonText)
                invisibleText.removeClass("tbr_invisible")

                resetPincodeInput("pincodeInput")

                // show alert error
                const alert = `<div class="alert tbr_alert-danger tbr_weight-bold text-center tbr_w-lg-290px mt-2 mb-0" role="alert">${errorList}</div>`
                $("#tbr_validate_pin").find(".tbr_alert_wrapper").html(alert)

                if (res.responseJSON?.status === "session_expired") {
                    setTimeout(function () {
                        window.location.reload()
                    }, 1000)
                }
            })
    })

/** ANCHOR ajax confirm pin */
$("#tbr_confirm_pin")
    .find(".tbr_next")
    .on("click", function (e) {
        e.preventDefault()

        const ajaxData = {
            _token: $('meta[name="csrf-token"]').attr("content"),
            _method: "PATCH",
            pin: pincodeInputValue,
            pin_confirmation: pincodeInputConfirmValue
        }

        const submitButton = $(this)
        const confirmPinUrl = submitButton.data("url")
        const submitButtonText = submitButton.html()
        const invisibleText = submitButton.find(".tbr_btn_text")

        submitButton.prop("disabled", true)
        submitButton.append(
            `<div class="spinner-grow text-light" role="status"></div>`
        )
        invisibleText.addClass("tbr_invisible")

        $.ajax({
            url: confirmPinUrl,
            type: "POST",
            data: ajaxData
        })
            .done(function (res) {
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
            })
            .fail(function (res) {
                let errorList = ""
                if (typeof res.responseJSON?.errors === "object") {
                    $.each(res.responseJSON?.errors, function (key, value) {
                        if (value.length > 1) {
                            $.each(value, function (key, value) {
                                errorList += value + "<br/>"
                            })
                        } else {
                            errorList += value + "<br/>"
                        }
                    })
                } else {
                    errorList += res.responseJSON?.message
                }

                submitButton.prop("disabled", false)
                submitButton.html(submitButtonText)
                invisibleText.removeClass("tbr_invisible")

                resetPincodeInput(
                    pincodeInputConfirm,
                    "#tbr_ewallet_pin_confirm"
                )

                // show alert error
                const alert = `<div class="alert tbr_alert-danger tbr_weight-bold text-center tbr_w-lg-290px mt-2 mb-0" role="alert">${errorList}</div>`
                $("#tbr_confirm_pin").find(".tbr_alert_wrapper").html(alert)

                if (res.responseJSON?.status === "session_expired") {
                    setTimeout(function () {
                        window.location.reload()
                    }, 1000)
                }
            })
    })

/** ANCHOR pincode initialization */
function initPincodeInput(variableName, selector = "#tbr_ewallet_pin") {
    if (typeof window[variableName] === "undefined") {
        window[variableName] = new PincodeInput(`${selector}`, {
            count: 6,
            secure: true,
            previewDuration: 200,
            onInput: (value) => {
                window[variableName + "Value"] = value

                if (value.length == 6) {
                    $(`${selector} .pincode-input:last-child`).trigger("blur")
                }
            }
        })
    }

    setTimeout(() => {
        $(`${selector} .pincode-input:first-child`).trigger("focus")
    }, 500)
}

/** ANCHOR reset pincode value */
function resetPincodeInput(variableName, selector = "#tbr_ewallet_pin") {
    $(`${selector} .pincode-input`).each(function (index, el) {
        $(el).val(null)
    })

    window[variableName + "Value"] = ""

    $(`${selector} .pincode-input:first-child`).trigger("focus")
}

/** ANCHOR Mengirim email reset pin */
$("#tbr_email_reset_pin").on("click", function (e) {
    e.preventDefault()
    $(".tbr_alert_wrapper").html("")

    $.ajax({
        url: $(this).attr("href"),
        method: "POST",
        data: {
            _token: $('meta[name="csrf-token"]').attr("content")
        }
    })
        .done(function (res) {
            $(".tbr_alert_wrapper").html(
                `<div class="alert tbr_alert-success tbr_weight-bold text-center mt-2 mb-0" role="alert">${res.message}</div>`
            )
        })
        .fail(function (res) {
            if (res.responseJSON.status === "throttle") {
                window.location.reload()
            } else {
                $(".tbr_alert_wrapper").html(
                    `<div class="alert tbr_alert-danger tbr_weight-bold text-center mt-2 mb-0" role="alert">${res.responseJSON.message}</div>`
                )
            }
        })
})