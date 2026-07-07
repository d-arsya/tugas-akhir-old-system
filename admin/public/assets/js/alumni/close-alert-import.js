const alumniFailedUrl = $("#alumni-alert-failed").data("url");

$("#alumni-alert-failed").on("closed.bs.alert", function () {
    $.ajax({
        url: alumniFailedUrl,
        type: "POST",
        data: {
            _token: $('meta[name="csrf-token"]').attr("content"),
        },
    })
        .done(function () {})
        .fail(function () {});
});
