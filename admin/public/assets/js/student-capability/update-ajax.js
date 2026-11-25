$("#main-form").on("submit", function (e) {
    const submitButton = $("#tbr_btn_create_capability");
    const invisibleText = $("#tbr_btn_create_capability").find('.tbr_btn_text');
    const buttonText = submitButton.html();
    const redirect = $(this).attr('data-redirect');

    e.preventDefault();
    submitButton.prop("disabled", true);
    submitButton.append(
        `<div class="spinner-grow text-light" role="status"></div>`
    );
    invisibleText.addClass("tbr_invisible");

    let rowIndexs = [];
    $(".tbr_data_check:checked").each(function (index, element) {
        rowIndexs.push($(element).data("row"));
    });

    if (rowIndexs.length == $(".tbr_data_check:checked").length) {
        let accountIds = $(this).serializeArray().filter(function (value, index) {
            return value.name.includes("account_id");
        });
        accountIds = accountIds.filter(function (value, index) {
            return rowIndexs.includes(index)
        });
        let positions = $(this).serializeArray().filter(function (value, index) {
            return value.name.includes("position");
        });
        positions = positions.filter(function (value, index) {
            return rowIndexs.includes(index)
        });

        let amounts = $(this).serializeArray().filter(function (value, index) {
            return value.name.includes("amount");
        });

        showProgressBar();

        $.ajax({
            url: this.action,
            type: this.method,
            data: [...amounts, ...accountIds, ...positions, ...[{
                'name': '_token',
                'value': $("meta[name=csrf-token]").attr("content"),
            }, {
                'name': '_method',
                'value': 'PATCH',
            }, {
                'name': 'note',
                'value': $('#note').val(),
            }]],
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
            });
            if (typeof redirect !== typeof undefined && redirect !== false) {
                setTimeout(function () {
                    window.location = redirect;
                }, 1000);
            } else {
                setTimeout(function () {
                    window.location.reload();
                }, 1000);
            }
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
    }
});