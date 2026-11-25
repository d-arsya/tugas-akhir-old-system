function defaultEwalletWidget(url, is_active, ewalletable) {
    $.ajax({
        type: 'GET',
        url: url,
        data: {
            is_active: is_active,
            ewalletable: ewalletable,
        },
        success: function (res) {
            $('#totalBalances').html(res.totalBalances);
            $('#merchantBalances').html(res.merchantBalances);
            $('#studentBalances').html(res.studentBalances);
        },
        failed: function (res) {
            let errorList = "";
            if (typeof (res.responseJSON?.errors) === 'object') {
                $.each(res.responseJSON?.errors, function (key, value) {
                    if (value.length > 1) {
                        $.each(value, function (key, value) {
                            errorList += value + "<br/>";
                        });
                    } else {
                        errorList += value + "<br/>";
                    }
                });
            } else {
                errorList += res.responseJSON?.message;
            }
            new PNotify({
                title: "Gagal!",
                text: errorList,
                icon: false,
                width: "340px",
                type: "error",
                animate_speed: "fast",
            });
        }
    });
}