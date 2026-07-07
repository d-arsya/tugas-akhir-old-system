$(".modal-basic").magnificPopup({
    type: "inline",
    preloader: false,
    modal: true,
});

$(document).on("click", ".modal-dismiss", function (e) {
    e.preventDefault();
    $.magnificPopup.close();
});

function deleteData(event, id, url) {
    event.preventDefault();

    $.magnificPopup.open({
        type: "inline",
        fixedContentPos: false,
        fixedBgPos: true,
        overflowY: "auto",
        closeBtnInside: true,
        preloader: false,
        midClick: true,
        removalDelay: 300,
        mainClass: "my-mfp-zoom-in",
        modal: true,

        items: {
            src: $("#modalDelete"),
            type: "inline",
        },
        callbacks: {
            open: function () {
                
                $('#cancel-transaction').attr('action', "/student-invoice/student-grade/detail-transaction/"+id+"/cancel");
                $("#cancel-transaction").off().on("submit", function (e) {
                    const submitButton = $(this).find("button:submit");
                    const invisibleText = $(this).find('button:submit .tbr_btn_text');
                    const buttonText = submitButton.html();
                    const redirect = $(this).attr('data-redirect');
                
                    e.preventDefault();
                    submitButton.prop("disabled", true);
                    submitButton.append(
                        `<div class="spinner-grow text-light" role="status"></div>`
                    );
                    invisibleText.addClass("tbr_invisible");
                
                    $.ajax({
                        url: this.action,
                        type: this.method,
                        data: $(this).serialize(),
                    })
                        .done(function (res) {
                            $('#history-tab').removeClass('active');
                            $('#history').removeClass('show active');
                            $('#cancel-tab').addClass('active');
                            $('#cancel').addClass('show active');
                            new PNotify({
                                title: "Berhasil!",
                                text: res.message,
                                type: "success",
                                addclass: "icon-nb",
                                width: "340px",
                                animate_speed: "fast",
                                icon: false,
                            });
                            setTimeout(() => {
                                submitButton.prop("disabled", false);
                                submitButton.html(
                                    "<span class='tbr_btn_text'>Ya, batalkan</span>"
                                );

                                $.magnificPopup.close();
                            }, 1000);
                            window.location = redirect;
                        })
                        .fail(function (res) {
                            let errorList = "";
                            if (typeof res.responseJSON?.errors === "object") {
                                $.each(
                                    res.responseJSON?.errors,
                                    function (key, value) {
                                        if (value.length > 1) {
                                            $.each(
                                                value,
                                                function (key, value) {
                                                    errorList +=
                                                        value + "<br/>";
                                                }
                                            );
                                        } else {
                                            errorList += value + "<br/>";
                                        }
                                    }
                                );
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

                            setTimeout(() => {
                                submitButton.prop("disabled", false);
                                submitButton.html(
                                    "<span class='tbr_btn_text'>Ya, batalkan</span>"
                                );
                                $.magnificPopup.close();
                            }, 1000);

                            if (
                                res.responseJSON?.status === "session_expired"
                            ) {
                                setTimeout(function () {
                                    window.location.reload();
                                }, 1000);
                            }
                        });
                });
            },
        },
    });
}
