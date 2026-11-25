var pincodeInputValue = "";
var pincodeInput = new PincodeInput('#tbr_ewallet_pin', {
    count: 6,
    secure: true,
    previewDuration: 200,
    onInput: (value) => {
        pincodeInputValue = value;

        if (value.length == 6) {
            $("#tbr_ewallet_pin .pincode-input:last-child").trigger('blur');
        }
    }
});

$("#tbr_ewallet_pin .pincode-input:first-child").trigger('focus');

$("#tbr_reset_pin").on("click", function () {
    $("#tbr_validate_pin").removeClass("d-none");
    $("#tbr_confirm_pin").addClass("d-none");

    $(".pincode-input").each(function (index, el) {
        $(el).val(null);
    });

    $("#tbr_validate_pin").find(".tbr_alert_wrapper").html("")

    $(".pincode-input:first-child").trigger('focus');
});

$(".tbr_withdraw_validate_pin_btn").on("click", function (e) {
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
            resetPincodeInput("pincodeInput")
            defaultAjax($('#withdraw_form'));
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

            if (res.responseJSON?.message === "Terlalu banyak percobaan. Silahkan coba lagi nanti.") {
                window.location.href = res.responseJSON?.redirect;
            } else {
                // show alert error
                const alert = `<div class="alert tbr_alert-danger tbr_weight-bold text-center tbr_w-lg-290px mt-2 mb-0" role="alert">${errorList}</div>`
                $(".tbr_alert_wrapper").html(alert)
            }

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
