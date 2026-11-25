const studentFailedUrl = $("#student-alert-failed").data("url");

$("#student-alert-failed").on("closed.bs.alert", function () {
    $.ajax({
        url: studentFailedUrl,
        type: "POST",
        data: {
            _token: $('meta[name="csrf-token"]').attr("content"),
        },
    })
        .done(function () {})
        .fail(function () {});
});
