$(document).on("select2:select", "#grade", function () {
    $.ajax({
        url: '/get-level-by-grade/' + $(this).val(),
        type: 'POST',
        data: {
            _token: $("meta[name=csrf-token]").attr("content")
        },
    })
        .done(function (res) {
            $("[type='hidden'][name='level_id']").val(res.level.id);
            $("#level_id").val(res.level.id);
            $("#level_id").trigger("change");
        })
        .fail();
});
