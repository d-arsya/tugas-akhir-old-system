$("#start_year").on("keyup change", function () {
    const currentValue = $(this).val();
    $("#end_year").val(parseInt(currentValue) + 1);
});

$("#start_year").on("paste", function () {
    setTimeout(() => {
        const currentValue = $(this).val();
        $("#end_year").val(parseInt(currentValue) + 1);
    }, 500);
});