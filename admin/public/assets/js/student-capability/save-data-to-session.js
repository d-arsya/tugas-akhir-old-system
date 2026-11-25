$("#tbr_btn_create_capability").on("click", function (e) {
    const submitButton = $(this);
    const invisibleText = $(this).find('.tbr_btn_text');
    const buttonText = submitButton.html();

    e.preventDefault();
    submitButton.prop("disabled", true);
    submitButton.append(
        `<div class="spinner-grow text-light" role="status"></div>`
    );
    invisibleText.addClass("tbr_invisible");

    let id = [];

    $("[name='checkbox-datatable']:checked").each(function(index, element) {
        id.push($(element).data("id"));
    })

    $.ajax({
        url: $(this).data("url"),
        type: 'POST',
        data: {
            _token: $("meta[name=csrf-token]").attr("content"),
            id: id,
            action: $("#capability_filter").val() != 'Sudah memiliki kesanggupan' ? 'create' : 'update'
        },
    })
    .done(function (res) {
        setTimeout(function () {
            window.location = res.redirect;
        }, 1000);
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
            title: "Gagal!",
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
});