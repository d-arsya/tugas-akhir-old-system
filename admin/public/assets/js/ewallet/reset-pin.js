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
var pincodeInputValue2 = "";
var pincodeInput2 = new PincodeInput('#tbr_ewallet_pin2', {
    count: 6,
    secure: true,
    previewDuration: 200,
    onInput: (value) => {
        pincodeInputValue2 = value;
        if (value.length == 6) {
            $("#tbr_ewallet_pin2 .pincode-input:last-child").trigger('blur');
        }
    }
});

$("#tbr_ewallet_pin .pincode-input:first-child").trigger('focus');

$("#buttonBackReset").on('click', function(e){
    e.preventDefault();
    if($("#title").text() === "Konfirmasi Pin"){
       resetForm()
    }
    else{
       $("#modalResetPin").modal("hide");
       resetForm(true);
    }
});

$(".tbr_withdraw_validate_pin_btn").on("click", function (e) {
    e.preventDefault();
    if($("#title").text() === "Konfirmasi Pin"){
        if(pincodeInputValue == pincodeInputValue2){
            ajaxResetPin($(this));
        }
        else{
            showError("Pin tidak cocok!");
            resetPincodeInput("pincodeInput2","#tbr_ewallet_pin2");
        }
    }
    else{
        if(pincodeInputValue.length <6){
            showError('Kolom pin harus 6 digit');
        }
        else{
            resetPincodeInput("pincodeInput2", "#tbr_ewallet_pin2");
            $(".tbr_alert_wrapper").html('');
            $("#title").text("Konfirmasi Pin");
            $("#subtitle").text("Untuk memastikan kamu ingat, masukkan ulang pin di bawah ini ya.");
            $("#tbr_ewallet_pin").addClass('d-none');
            $("#tbr_ewallet_pin2").removeClass('d-none');
        }
    }
})

/** ANCHOR reset pincode value */
function resetPincodeInput(variableName, selector = "#tbr_ewallet_pin") {
    $(`${selector} .pincode-input`).each(function (index, el) {
        $(el).val(null);
    });

    window[variableName + "Value"] = ""

    $(`${selector} .pincode-input:first-child`).trigger("focus")
}

/** Function to show alert error with parameter msg */
function showError(msg){
    const alert = `<div class="alert tbr_alert-danger tbr_weight-bold text-center tbr_w-lg-290px mt-2 mb-0" role="alert">${msg}</div>`
    $(".tbr_alert_wrapper").html(alert)
}

/** Reset all form to back in step 1 reset pin */
function resetForm(isClearPincode = false){
    $("#title").text("Reset Pin");
    $("#subtitle").text("Ubah pin dompet untuk menarik saldo santri.");
    $("#tbr_ewallet_pin2").addClass('d-none');
    $("#tbr_ewallet_pin").removeClass('d-none');
    $(".tbr_alert_wrapper").html('');
    if(isClearPincode){
        setTimeout(() => {
            resetPincodeInput("pincodeInput");
            resetPincodeInput("pincodeInput2", "#tbr_ewallet_pin2");
       }, 500);
    }
}

function ajaxResetPin(submitButton){
    const ajaxData = {
        _token: $('meta[name="csrf-token"]').attr("content"),
        pin: pincodeInputValue,
    }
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
            $("#modalResetPin").modal('hide');
            $("#modalDoneReset").modal("show");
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
}