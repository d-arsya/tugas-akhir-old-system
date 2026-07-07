$("#main-form").on("submit", function (e) {
    const submitButton = $(this).find("button:submit");
    const invisibleText = $(this).find('.tbr_btn_text');
    const buttonText = submitButton.html();
    const formData = new FormData(this);

    e.preventDefault();
    submitButton.prop("disabled", true);
    submitButton.append(
        `<div class="spinner-grow text-light" role="status"></div>`
    );
    invisibleText.addClass("tbr_invisible");

    $.ajax({
        url: this.action,
        type: this.method,
        processData: false,
        contentType: false,
        data: formData
    })
        .done(function (res) {
            if (res?.partial != 1) {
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
            setTimeout(function () {
                window.location.href = res?.redirect;
            }, 1000);
        })
        .fail(function (res) {
            let errorList = "";
            if (typeof (res.responseJSON?.errors) === 'object') {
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

            if (res.responseJSON?.empty === 1) {
                new PNotify({
                    title: "<strong>Oops!</strong>",
                    text: errorList,
                    icon: false,
                    width: "340px",
                    type: "warning",
                    animate_speed: "fast",
                });
            } else {
                new PNotify({
                    title: "<strong>Gagal!</strong>",
                    text: errorList,
                    icon: false,
                    width: "340px",
                    type: "error",
                    animate_speed: "fast",
                });
            }

            setTimeout(() => {
                window.location.reload();
            }, 1000);

            submitButton.prop("disabled", false);
            submitButton.html(buttonText);
            if (res.responseJSON?.status === "session_expired") {
                setTimeout(function () {
                    window.location.reload();
                }, 1000);
            }
        });
});
