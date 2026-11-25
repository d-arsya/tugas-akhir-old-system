(function($) {
    'use strict';
    var datatableInit = function() {
        $('.tbr_district').dataTable({
            dom: '<"row"<"col-lg-4"l><"col-lg-8"f>><"table-responsive"t>p',
            ordering: false,
            lengthChange: false,
            pagingType: "simple_numbers_no_ellipses",
            language: {
                search: "_INPUT_",
                searchPlaceholder: "Search",
                paginate: {
                    next: nextIcon,
                    previous: previousIcon,
                },
            },
            // processing: true,
            // ajax: {
            //     url: "",
            //     type: "GET",
            //     error: function (res) {
            //         let errorList = "";
            //         if (typeof res.responseJSON.errors === "object") {
            //             $.each(res.responseJSON.errors, function (key, value) {
            //                 if (value.length > 1) {
            //                     $.each(value, function (key, value) {
            //                         errorList += value + "<br/>";
            //                     });
            //                 } else {
            //                     errorList += value + "<br/>";
            //                 }
            //             });
            //         } else {
            //             errorList +=
            //                 "Terjadi kesalahan pada sistem. Silakan reload ulang halaman ini.";
            //         }
            //         new PNotify({
            //             title: "Gagal!",
            //             text: errorList,
            //             icon: false,
            //             width: "340px",
            //             type: "error",
            //             animate_speed: "fast",
            //         });
            //         if (res.responseJSON?.status === "session_expired") {
            //             setTimeout(function () {
            //                 window.location.reload();
            //             }, 1000);
            //         }
            //     },
            // },
            // drawCallback: function () {
            //     typeof callback == "function" && callback();
            // },
        });
    };
    $(function() {
        datatableInit();
    });
}).apply(this, [jQuery]);