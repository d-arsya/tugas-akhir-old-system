$(".summernote").each(function (index, element) {
    initSummernote(element);

    if (element.hasAttribute("disabled")) {
        $(element).summernote("disable");
    }
});

function initSummernote(element) {
    $(element).summernote({
        height: 120,
        toolbar: [
            ["style", ["style"]],
            ["font", ["bold", "underline", "clear"]],
            // ["color", ["color"]],
            ["para", ["ul", "ol", "paragraph"]],
            ["table", ["table"]],
            ["insert", ["link"]],
            ["view", ["fullscreen", "codeview", "help"]],
        ],
        spellCheck: false,
        lang: "id-ID",
    });
}

$("[name='data_validation']").on("change", function() {
    const element = "[name='data_validation_note']";

    if ($(this).val() === 'invalid') {
        $(element).summernote("destroy");
        $(element).prop('disabled', false);
        initSummernote(element);
    } else {
        $(element).summernote("disable");
    }
})