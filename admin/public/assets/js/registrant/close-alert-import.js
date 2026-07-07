const registrantFailedUrl = $("#registrant-alert-failed").data("url");

$("#registrant-alert-failed").on("closed.bs.alert", function () {
    $.ajax({
        url: registrantFailedUrl,
        type: "POST",
        data: {
            _token: $('meta[name="csrf-token"]').attr("content"),
        },
    })
        .done(function () {})
        .fail(function () {});
});
