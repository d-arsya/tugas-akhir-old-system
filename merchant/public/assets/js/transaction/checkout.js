/**
 * inisiasi autonumeric
 */
new AutoNumeric.multiple('.number-separator', {
    allowDecimalPadding: false,
    minimumValue: 0,
    decimalCharacter: ",",
    digitGroupSeparator: ".",
    defaultValueOverride: "",
    modifyValueOnWheel: false,
});

/**
 * inisiasi pin input
 */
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

$(function () {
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
});

/**
 * saat button bayar dimodal diklik
 */
$('#buttonPay').on('click', function (e) {
    e.preventDefault();

    const button = $(this);
    const buttonHtml = $(this).html();

    // Ajax
    $.ajax({
        url: payUrl,
        type: "POST",
        data: {
            "_token": token,
            "pin": pincodeInputValue,
        },
        beforeSend: function (d) {
            button.prop('disabled', true);
            button.html(
                `<div class="spinner-grow text-light" role="status"></div>`
            );
        },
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
            });

            if (res.redirect) {
                setTimeout(function () {
                    window.location = res.redirect;
                }, 1000);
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
                errorList += res.responseJSON.message;
            }

            if (!res.responseJSON.is_blocked && !res.responseJSON.is_balance_insufficient) {
                $('.tbr_alert--wrapper').removeClass('d-none');
                $('.tbr_alert--wrapper').html(res.responseJSON.message);
            } else if (res.responseJSON.is_blocked) {
                $("#modalPin").modal('hide');
                $("#modalBlockedPin").modal('show');
            } else if (res.responseJSON.is_balance_insufficient) {
                $("#modalPin").modal('hide');
                $('#modalBalanceLow').modal('show');
            }

            if (res.responseJSON?.redirect) {
                setTimeout(function () {
                    window.location = res.responseJSON?.redirect;
                }, 1000);
            }

            if (res.responseJSON?.status === "session_expired") {
                setTimeout(function () {
                    window.location.reload()
                }, 1000)
            }

            button.prop('disabled', false);
            button.html(buttonHtml);

            // Clear pincode value
            $(".pincode-input").val("");
        }
    });
});

/**
 * fungsi button edit button diklik
 */
$(document).on('click', '#editButton', function () {
    var index = $(this).attr('data-index');
    var doneButton = $(`button[id='doneButton'][data-index='${index}']`);
    var descInput = $(`input[name='desc[]'][data-index='${index}']`);
    var amountInput = $(`input[name='amount[]'][data-index='${index}']`);
    doneButton.removeClass('d-none');
    $(this).addClass('d-none');
    descInput.prop('disabled', false);
    amountInput.prop('disabled', false);

    //Disable confirm pay button
    $("#confirmButton").prop('disabled', true);
});

/**
 * fungsi button done button diklik
 */
$(document).on('click', '#doneButton', function () {
    var index = $(this).attr('data-index');
    var editButton = $(`button[data-index='${index}']`);
    var descInput = $(`input[name='desc[]'][data-index='${index}']`);
    var amountInput = $(`input[name='amount[]'][data-index='${index}']`);
    var updateUrl = $(`input[name='update-url[]'][data-index='${index}']`).attr('data-url');

    descInput.prop('disabled', true);
    amountInput.prop('disabled', true);

    // storing some value as variable in case of ajax failed
    var descInputOld = descInput.val();
    var amountInputOld = amountInput.val();
    var button = $(this);
    var buttonHtml = $(this).html();

    // Disabling the buttons and giving spinner
    button.prop("disabled", true);
    button.html(
        `<div class="spinner-grow text-light" role="status"></div>`
    );

    // Ajax
    $.ajax({
        url: updateUrl,
        type: "PUT",
        data: {
            "_token": token,
            'description': descInput.val(),
            'amount': amountInput.val(),
        },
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
            });

            descInput.prop('disabled', true);
            amountInput.prop('disabled', true);
            editButton.removeClass('d-none');
            button.addClass('d-none');
            button.prop("disabled", false);
            button.html(buttonHtml);
            $('.tbr_currentTotal-transaction--ewallet').text(res.currentTotal);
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
                errorList += res.responseJSON.message;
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
        },
        complete: function () {
            var hasEditable = false;
            $("button[id='doneButton'").each(function (i, value) {
                if (!$(value).hasClass('d-none')) {
                    hasEditable = true;
                    return;
                }
            });
            $("#confirmButton").prop('disabled', hasEditable);
        }
    });
});

$('#cancelButton').off().on('click', function (e) {
    e.preventDefault();

    const button = $(this);
    const buttonHtml = button.html();
    const cancelUrl = button.attr('data-url');

    // Ajax
    $.ajax({
        url: cancelUrl,
        type: "DELETE",
        beforeSend: function (e) {
            button.prop("disabled", true);
            button.html(
                `<div class="spinner-grow text-dark" role="status"></div>`
            );
        },
        data: {
            "_token": token,
        },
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
            });
            if (res.redirect) {
                setTimeout(function () {
                    window.location = res.redirect;
                }, 1000);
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
                errorList += res.responseJSON.message;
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

            button.prop("disabled", false);
            button.html(buttonHtml);

            if (res.responseJSON?.status === "session_expired") {
                setTimeout(function () {
                    window.location.reload()
                }, 1000)
            }
        }
    });
});
