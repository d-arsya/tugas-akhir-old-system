$(".tbr_next").on("click", function (e) {
    e.preventDefault()

    const ajaxData = {
        _token: $('meta[name="csrf-token"]').attr("content"),
        pin: pincodeInputValue,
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

            resetPincodeInput(pincodeInput)

            // show alert error
            const alert = `<div class="alert tbr_alert-danger tbr_weight-bold text-center tbr_w-lg-290px mt-2 mb-0" role="alert">${errorList}</div>`
            $(".tbr_alert_wrapper").html(alert)

            if (res.responseJSON?.status === "session_expired") {
                setTimeout(function () {
                    window.location.reload()
                }, 1000)
            }
        })
})

/** ANCHOR reset pincode value */
function resetPincodeInput(variableName, selector = "#tbr_ewallet_pin") {
    $(`${selector} .pincode-input`).each(function (index, el) {
        $(el).val(null);
    });

    window[variableName + "Value"] = ""

    $(`${selector} .pincode-input:first-child`).trigger("focus")
}