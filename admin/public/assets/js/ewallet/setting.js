$(function () {
    if ($("#throttle-alert").length) {
        const DateTime = luxon.DateTime;
        const throttle_end = $("#throttle-alert").data("throttle-end");
        let countDownDate = DateTime.fromSQL(throttle_end).toMillis();

        setInterval(() => {
            let now = DateTime.now().toMillis();
            let distance = countDownDate - now;

            let minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
            let seconds = Math.floor((distance % (1000 * 60)) / 1000);

            minutes < 10
                ? $("#minutes").html(`0${minutes}`)
                : $("#minutes").html(minutes);
            seconds < 10
                ? $("#seconds").html(`0${seconds}`)
                : $("#seconds").html(seconds);

            if (distance < 0) {
                $("#throttle-alert").remove();
            }
        }, 1000);
    }

    $("#tbr_email_form").on("submit", function (e) {
        e.preventDefault();
        submitAjax($(this));
    });

    $("#tbr_status_form").on("submit", function (e) {
        e.preventDefault();
        submitAjax($(this));
    });
});

function submitAjax(formSelector, submitButtonSelector = "") {
    const form          = formSelector instanceof jQuery ? formSelector : $(formSelector);
    const submitButton  = submitButtonSelector ? $(submitButtonSelector): form.find('button[type = "submit"]');
    const invisibleText = $(submitButton).find(".tbr_btn_text");
    const buttonText    = $(submitButton).html();

    submitButton.prop("disabled", true);
    submitButton.append(
        `<div class="spinner-grow text-light" role="status"></div>`
    );
    invisibleText.addClass("tbr_invisible");

    $.ajax({
        url: form.attr("action"),
        type: form.attr("method"),
        data: form.serialize(),
    })
        .done(function (res) {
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

            if (res.redirect) {
                setTimeout(function () {
                    window.location.href = res.redirect;
                }, 1000);
            } else {
                setTimeout(function () {
                    window.location.reload();
                }, 1000);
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

            if (res.responseJSON.redirect) {
                setTimeout(function () {
                    window.location.href = res.responseJSON.redirect;
                }, 1000);
            }

            if (res.responseJSON?.status === "session_expired") {
                setTimeout(function () {
                    window.location.reload();
                }, 1000);
            }
        });
}
