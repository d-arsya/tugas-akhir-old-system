function specificForm(e, formId, submitButtonId) {
    e.preventDefault();
    const submitButton = $(submitButtonId);
    const invisibleText = $(submitButtonId).find('.tbr_btn_text');
    const buttonText = $(submitButton).html();

    submitButton.prop("disabled", true);
    submitButton.append(
        `<div class="spinner-grow text-light" role="status"></div>`
    );
    invisibleText.addClass("tbr_invisible");

    $.ajax({
        url: $(formId).attr('action'),
        type: $(formId).attr('method'),
        data: $(formId).serialize(),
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

        if (formId.includes('sub-grade')) {
            subGradeDatatable.ajax.reload();
        }

        else if (formId.includes('grade')) {
            gradeDatatable.ajax.reload();
        }

        $.magnificPopup.close();

        submitButton.prop("disabled", false);
        submitButton.html(buttonText);

        $(formId).trigger('reset');
        $(formId).find('select').select2({
            'theme': 'bootstrap'
        });
    })
    .fail(function (res) {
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