$("[name='status']").on("change", function () {
    if ($(this).is(":checked")) {
        return $("#academic-year-type").slideDown();
        // return $("#academic-year-type").removeClass("d-none");
    }

    return $("#academic-year-type").slideUp();
    // return $("#academic-year-type").addClass("d-none");
});

$(document).on("click", ".modal-dismiss", function (e) {
    e.preventDefault();

    $.magnificPopup.close();
});

$("#main-form")
    .find("button:submit")
    .on("click", function (e) {
        const thisForm = $(this);
        e.preventDefault();
        var status = 0;

        if($("#is_current-1").is(":checked")) {
            status = 1
        } else {
            status = 0
        }

        if ($("#status-1").is(":checked")) {
            initMagnifyPopUp($("#confirmation-modal"), thisForm, status);
        } else {
            initMagnifyPopUp($("#confirmation-modal-closed"), thisForm, status);
        }

    });

function initMagnifyPopUp(selector, thisForm, status) {
    return $.magnificPopup.open({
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
            src: selector,
            type: "inline",
        },

        callbacks: {
            open: function () {
                $("#dynamic-text-confirm").html(
                    $("[name='type']:checked").val()
                );
                console.log(status);
                if (status) {
                    $('.status-akademik').html('Akademik - Tahun ajaran ini dinyatakan <span class="tbr_weight-semi-bold tbr_text-primary">sedang berjalan</span>. Sehingga memungkinkan terdapat tahun ajaran lain dinyatakan berakhir')
                } else {
                    $('.status-akademik').html('Akademik - Tahun ajaran ini dinyatakan <span class="tbr_weight-semi-bold tbr_text-primary">tidak sedang berjalan</span>. Sehingga memungkinkan terdapat tahun ajaran lain yang sedang berjalan')
                }

                const confirm = $(".confirm-button");
                confirm.off().on("click", function () {
                    thisForm.submit();
                    $.magnificPopup.close();
                });
            },
        },
    });
}
