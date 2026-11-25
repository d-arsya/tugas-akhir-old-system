$(".summernote").each(function (index, element) {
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
        lang: "id-ID"
    });

    if (element.hasAttribute('disabled')) {
        $(element).summernote('disable');
    }
})