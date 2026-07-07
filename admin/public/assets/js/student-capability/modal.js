/* Menampilkan modal ketika master biaya belum ditentukan */
function showModalStudentCostTerm(grade = 0, accountUrl = "#") {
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
            src: $("#modalStudentCost"),
            type: "inline",
        },
        callbacks: {
            open: function () {
                $("#modalStudentCost")
                    .find("#tbr_grade")
                    .text(`Kelas ${grade}`);

                $("#modalStudentCost")
                    .find(".tbr_btn_change")
                    .attr("href", accountUrl);
            },
        },
    });
}

function showModalHelp(selector) {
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
            src: $(selector),
            type: "inline",
        },
        callbacks: {},
    });
}

/* Menutup semua modal magnific popup */
$(function () {
    $(document).on("click", ".modal-dismiss", function (e) {
        e.preventDefault();
        $.magnificPopup.close();
    });
});
