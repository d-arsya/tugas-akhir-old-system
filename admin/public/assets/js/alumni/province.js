$(document).on("change", 'select[name="province_id"]', function () {
    let provinceId = $(this).val();
    $.ajax({
        url: "/regency-with-selected-province/" + provinceId,
        type: "GET",
    }).done(function (res) {
            InitDatatable.columns(4).search(res.province.name).columns(5).search('').draw();

            $('select[name="regency_id"]').empty();
            $('select[name="regency_id"]').append('<option value="" selected>Kabupaten</option>');
            $.each(res.regencies, function (key, value) {
                $('select[name="regency_id"]')
                    .append('<option value="' + value['name'] + '">' + value['name'] + '</option>');
            });
    }).fail(function () {
        InitDatatable.columns(4).search('').columns(5).search('').draw();
        $('select[name="regency_id"]').empty();
        $('select[name="regency_id"]').append('<option value="" selected disabled>Kabupaten</option>');
    });
});
