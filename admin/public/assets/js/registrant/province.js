function initProvince(provinceSelector, regencySelector, districtSelector) {
    $(document).on("change", provinceSelector, function () {
        const provinceId = $(this).val();
        $.ajax({
            url: "/regency/" + provinceId,
            type: "GET",
        }).done(function (res) {
            $(regencySelector).children().not(":first").remove();
            $(districtSelector).children().not(":first").remove();
            $.each(res, function (key, value) {
                $(regencySelector)
                    .append('<option value="' + value['id'] + '">' + value['name'] + '</option>');
            });
        }).fail(function () {
            $(regencySelector).children().not(":first").remove();
            $(districtSelector).children().not(":first").remove();
        });
    });
}
