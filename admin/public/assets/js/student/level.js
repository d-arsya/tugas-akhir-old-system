$(document).on("change", 'select[name="level_id"]', function () {
    let levelId = $(this).val();
    $.ajax({
        url: "/get-major-by-level/" + levelId,
        type: "GET",
    }).done(function (res) {
        if (res) {
            $('select[name="major_name"]').empty();
            $('select[name="major_name"]').append('<option value="" title="Select" selected disabled>Jurusan</option>');
            $.each(res, function (key, value) {
                $('select[name="major_name"]')
                    .append('<option value="' + value['name'] + '">' + value['name'] + '</option>');
            });
        } else {
            $('select[name="major_name"]').empty();
        }
    }).fail(function () {
        $('select[name="major_name"]').empty();
    });
});