function initRegency(regencySelector, districtSelector) {
    $(document).on("change", regencySelector, function () {
        const regencyId = $(this).val();
        $.ajax({
            url: "/district/" + regencyId,
            type: "GET",
        }).done(function (res) {
            $(districtSelector).children().not(":first").remove();
            $.each(res, function (key, value) {
                $(districtSelector)
                    .append('<option value="' + value['id'] + '">' + value['name'] + '</option>');
            });
        }).fail(function () {
            $(districtSelector).children().not(":first").remove();
        });
    });
}
