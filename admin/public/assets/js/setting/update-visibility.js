$("[name='visibility']").on("change", function () {
    const updateUrl = $(this).closest(".tbr_form_panel").data("url");
    let visibilityValue = $(this).is(":checked") ? 1 : 0;

    $.ajax({
        url: updateUrl,
        type: "POST",
        data: {
            _token: $('meta[name="csrf-token"]').attr("content"),
            _method: "PATCH",
            visibility: visibilityValue,
        },
    })
        .done(function (res) {
            new PNotify({
                title: "Berhasil!",
                text: res?.message,
                addclass: "icon-nb",
                width: "340px",
                icon: false,
                type: "success",
                animate_speed: "fast",
                delay: 2000,
            });

            $panelArray = $(res.view).find(".alphabet-icon").toArray();

            $(".alphabet-icon").each(function ($index, $value) {
                $(this).replaceWith($panelArray[$index]);
            });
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
                title: "Gagal!",
                text: errorList,
                icon: false,
                width: "340px",
                type: "error",
                animate_speed: "fast",
                delay: 2000,
            });
            if (res.responseJSON?.status === "session_expired") {
                setTimeout(function () {
                    window.location.reload();
                }, 1000);
            }
        });
});