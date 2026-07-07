var DateTime = luxon.DateTime;

$(".input-daterange").datepicker({
    format: "dd/mm/yyyy",
    language: "id",
});

$(function () {
    var date = DateTime.now().toFormat("dd/LL/yyyy");
    $('#date_start').datepicker('setDate', date);
    $('#date_end').datepicker('setDate', date);

    var queryString = $.param({
        from: date,
        to: date,
        academic_year: $("#academic_year_filter").val(),
        grade: $("#grade_filter").val(),
        sub_grade: $("#sub_grade_filter").val(),
    });

    detailDatatable.ajax.url(url + '?' + queryString).load()
})

$("#tbr_filter_data").on("click", function () {
    queryString = $.param({
        from: $('#date_start').val(),
        to: $('#date_end').val(),
        academic_year: $("#academic_year_filter").val(),
        grade: $("#grade_filter").val(),
        sub_grade: $("#sub_grade_filter").val(),
    });

    if (validateFilter(queryString)) {
        detailDatatable.ajax.url(url + '?' + queryString).load()
    }
});

$("#tbr_filter_recap_data").on("click", function () {
    queryString = $.param({
        from: $('#recap_date_start').val(),
        to: $('#recap_date_end').val(),
        academic_year: $("#recap_academic_year_filter").val(),
        grade: $("#recap_grade_filter").val(),
        sub_grade: $("#recap_sub_grade_filter").val(),
    });

    if (validateFilter(queryString)) {
        recapDatatable.ajax.url(recapUrl + '?' + queryString).load()
    }
});

function validateFilter(data) {
    data = Object.fromEntries(new URLSearchParams(data));

    if (
        (data.sub_grade && !data.academic_year) &&
        (data.sub_grade && !data.grade)
    ) {
        new PNotify({
            title: "Gagal!",
            text: "Tahun ajaran wajib untuk dipilih. <br /> Kelas wajib untuk dipilih.",
            icon: false,
            width: "340px",
            type: "error",
            animate_speed: "fast",
        });
        return false;
    }

    if (
        data.grade && !data.academic_year
    ) {
        new PNotify({
            title: "Gagal!",
            text: "Tahun ajaran wajib untuk dipilih.",
            icon: false,
            width: "340px",
            type: "error",
            animate_speed: "fast",
        });
        return false;
    }

    return true;
}

$("#tbr_filter_reset").on("click", function (event) {
    event.preventDefault();
    var date = DateTime.now().toFormat("dd/LL/yyyy");

    $("#academic_year_filter, #grade_filter, #sub_grade_filter").val(null).trigger("change");
    $("#recap_academic_year_filter, #recap_grade_filter, #recap_sub_grade_filter").val(null).trigger("change");

    $('#date_start').datepicker('setDate', date);
    $('#date_end').datepicker('setDate', date);

    $('#recap_date_start').datepicker('setDate', date);
    $('#recap_date_end').datepicker('setDate', date);

    queryString = $.param({
        from: date,
        to: date,
        academic_year: $("#academic_year_filter").val(),
        grade: $("#grade_filter").val(),
        sub_grade: $("#sub_grade_filter").val(),
     });

    $("#DataTables_Table_0_filter").find("input").val("");
    $("#DataTables_Table_0_filter").find("input").trigger("keypress");
    detailDatatable.ajax.url(url + '?' + queryString).load()

    if (!recapDatatable == "") {
        $("#DataTables_Table_1_filter").find("input").val("");
        $("#DataTables_Table_1_filter").find("input").trigger("keypress");
        recapDatatable.ajax.url(recapUrl + '?' + queryString).load()
    }
});