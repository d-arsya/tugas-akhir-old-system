$("#main-form").on("submit", function (e) {
    const submitButton = $(".tbr_btn_modal_confirm");
    const invisibleText = $(".tbr_btn_modal_confirm").find('.tbr_btn_text');
    const buttonText = submitButton.html();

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

        let showedIds = $(this).serializeArray().filter(function (value, index) {
            return value.name.includes("showed_id");
        });

        showProgressBar();

        $.ajax({
            url: this.action,
            type: this.method,
            data: [...amounts, ...accountIds, ...positions, ...showedIds,...[{
                'name': '_token',
                'value': $("meta[name=csrf-token]").attr("content")
            }, {
                'name': 'note',
                'value': $("#note").val()
            }]],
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
            new PNotify({
                title: "Berhasil!",
                text: res?.message,
                addclass: "icon-nb",
                width: "340px",
                icon: false,
                type: "success",
                animate_speed: "fast",
            });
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
    }
});

$(".tbr_btn_modal_confirm").on("click", function () {
    $("#main-form").trigger("submit");
});

function showProgressBar() {
    $(".progress-wrapper").removeClass("d-none");
}

function progressBar(percent) {
    $(".progress-bar").css("width", `${percent}%`);
}

function hideProgressBar() {
    $(".progress-wrapper").addClass("d-none");
}