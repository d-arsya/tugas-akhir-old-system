var DateTime = luxon.DateTime;

$(".input-daterange").datepicker({
    format: "dd/mm/yyyy",
    language: "id",
});

$("#tbr_filter_data").on("click", function () {
    queryString = $.param({
        from: $('#date_start').val(),
        to: $('#date_end').val(),
        academic_year: $("#academic_year_filter").val(),
        accountancy: $("#accountancy_filter").val(),
        grade: $("#grade_filter").val(),
        sub_grade: $("#sub_grade_filter").val(),
    });

    if (validateFilter(queryString)) {
        arrearDatatable.ajax.url(url + "?" + queryString).load();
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

    $("#academic_year_filter, #grade_filter, #sub_grade_filter").val(null).trigger("change");
    $('#date_start').datepicker('setDate', "");
    $('#date_end').datepicker('setDate', "");

    $("#DataTables_Table_0_filter").find("input").val("");
    $("#DataTables_Table_0_filter").find("input").trigger("keyup");

    queryString = $.param({
        from: $('#date_start').val(),
        to: $('#date_end').val(),
        academic_year: $("#academic_year_filter").val(),
        accountancy: $("#accountancy_filter").val(),
        grade: $("#grade_filter").val(),
        sub_grade: $("#sub_grade_filter").val(),
    });

    arrearDatatable.ajax.url(url + "?" + queryString).load();
});