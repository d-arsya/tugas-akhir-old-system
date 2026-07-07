$("input:file").on("change", function () {
    const file = this.files[0];
    const fileSize = file.size / 1024 / 1024;
    const invalid = $(this).attr("name");
    const maxSize = 4;

    if (fileSize > maxSize) {
        $(this).val("");
        $(this).addClass("is-invalid");

        $(`[data-name=${invalid}]`)
            .removeClass("d-none")
            .html(`File maksimal berukuran ${maxSize} MB.`);

        setTimeout(() => {
            $(this).next("label").text("Choose File");
        }, 500);
    } else {
        $(`[data-name=${invalid}]`)
            .addClass("d-none")
            .html(`File maksimal berukuran ${maxSize} MB.`);
    }
});