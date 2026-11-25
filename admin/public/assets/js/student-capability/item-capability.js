function specificForm(e, formId, submitButtonId) {
    e.preventDefault();
    const redirect = $(formId).attr('data-redirect');
    const submitButton = $(submitButtonId);
    const invisibleText = $(submitButtonId).find('.tbr_btn_text');
    const buttonText = $(submitButton).html();

    e.preventDefault();
    submitButton.prop("disabled", true);
    submitButton.append(
        `<div class="spinner-grow text-light" role="status"></div>`
    );
    invisibleText.addClass("tbr_invisible");

    showProgressBar();

    $.ajax({
        url: $(formId).attr('action'),
        type: $(formId).attr('method'),
        data: $(formId).serialize(),
        xhr: function () {
            var xhr = new window.XMLHttpRequest();
            xhr.upload.addEventListener(
                "progress",
                function (evt) {
                    if (evt.lengthComputable) {
                        var percentComplete = evt.loaded / evt.total;
                        percentComplete = parseInt(percentComplete * 100);

                        progressBar(percentComplete);
                    }
                },
                false
            );

            return xhr;
        },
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
        if (typeof redirect !== typeof undefined && redirect !== false) {
            setTimeout(function () {
                window.location = redirect;
            }, 1000);
        } else {
            setTimeout(function () {
                window.location.reload();
            }, 1000);
        }
        hideProgressBar();
    })
    .fail(function (res) {
        hideProgressBar();
        let errorList = "";
        if (typeof(res.responseJSON?.errors) === 'object') {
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
        if (res.responseJSON?.status === "session_expired") {
            setTimeout(function () {
                window.location.reload();
            }, 1000);
        }
    });
}

function showProgressBar() {
    $(".progress-wrapper").removeClass("d-none");
}

function progressBar(percent) {
    $(".progress-bar").css("width", `${percent}%`);
}

function hideProgressBar() {
    $(".progress-wrapper").addClass("d-none");
}