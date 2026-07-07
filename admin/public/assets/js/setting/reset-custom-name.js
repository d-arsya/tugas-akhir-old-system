$(document).on("click", "#reset-custom-name", function() {
    const textarea = $(this).closest(".row").find("#custom_name");
    const defaultValue = textarea.data("default");

    textarea.val(defaultValue);
});