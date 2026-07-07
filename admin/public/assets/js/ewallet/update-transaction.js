// Memunculkan modal ketika klik radio pengumuman hasil
$("[name='status']").on("click", function (e) {
    e.preventDefault();

    let modalId = "";

    if ($(this).val() === "invalid") {
        modalId = "#tbr_update_invalid_status_modal";
    } else {
        modalId = "#tbr_update_status_modal";
        changeStatusLabel($(this).val());
    }

    $.magnificPopup.open({
        type: 'inline',
		fixedContentPos: false,
		fixedBgPos: true,
		overflowY: 'auto',
		closeBtnInside: true,
		preloader: false,
		midClick: true,
		removalDelay: 300,
		mainClass: 'my-mfp-zoom-in',
		modal: true,

        items: {
            src: modalId,
        },
        type: "inline",
    });
});

function changeStatusLabel(status) {
    const modal        = $("#tbr_update_status_modal");
    const dynamicLabel = $("#tbr_update_status_modal #tbr_dynamic_label");
    const dynamicText  = $("#tbr_update_status_modal #tbr_dynamic_text");

    switch (status) {
        case "waiting":
            dynamicLabel.removeClass();
            dynamicLabel.addClass("tbr_label tbr_label-warning");
            dynamicLabel.text("Menunggu");
            dynamicText.text("Menunggu");
            modal.find("[name='status']").val("waiting");
            break;

        case "process":
            dynamicLabel.removeClass();
            dynamicLabel.addClass("tbr_label tbr_label-primary");
            dynamicLabel.text("Diproses");
            dynamicText.text("Diproses");
            modal.find("[name='status']").val("process");
            break;

        case "valid":
            dynamicLabel.removeClass();
            dynamicLabel.addClass("tbr_label tbr_label-success");
            dynamicLabel.text("Berhasil");
            dynamicText.text("Berhasil");
            modal.find("[name='status']").val("valid");
            break;

        default:
            break;
    }
}