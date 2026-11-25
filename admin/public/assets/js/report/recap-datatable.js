function initRecapDatatable(url, orderFalse, callback = "") {
    return $(".tbr_recap_table").DataTable({
        sDom: '<"text-right mb-md"T><"row"<"col-lg-6"l><"col-lg-6"f>><"table-responsive"t>pr',
        language: {
            searchPlaceholder: "Search",
            sLengthMenu: "_MENU_",
            processing:
                '<div class="d-flex justify-content-center align-items-center tbr_dt_spinner"><div class="spinner-border text-light" role="status"></div> Sedang memproses</div>',
            loadingRecords: "",
            paginate: {
                next: nextIcon,
                previous: previousIcon,
            },
        },
        serverSide: true,
        processing: true,
        columnDefs: [
            {
                orderable: false,
                targets: orderFalse,
            },
        ],
        order: [],
        ajax: {
            url: url,
            type: "GET",
            data: function (query) {
                query.from = $('#recap_date_start').val();
                query.to = $('#recap_date_end').val();
                query.academic_year = $('#recap_academic_year_filter').val();
                query.grade = $("#recap_grade_filter").val();
                query.sub_grade = $("#recap_sub_grade_filter").val();
            },
            complete: function (res) {
                $("#tbr_export_recap").attr("href", function () {
                    return '/report/income/export-recap' + '?' + convertJsonToQuery(res.responseJSON.input).replace(/null/g, "");
                });

                if (res.responseJSON.data.length) {
                    $("#tbr_total_recap_income").html(rupiah(res.responseJSON.total_amount));
                    $("#tbr_total_recap_data").html(res.responseJSON.total_data);
                } else {
                    $("#tbr_total_recap_income").html(0);
                    $("#tbr_total_recap_data").html(0);
                }
            },
            error: function (res) {
                let errorList = "";

                errorList += "Terjadi kesalahan pada sistem. Silakan reload ulang halaman ini.";

                new PNotify({
                    title: "Gagal!",
                    text: errorList,
                    icon: false,
                    width: "340px",
                    type: "error",
                    animate_speed: "fast",
                });
                if (res.responseJSON?.status === "session_expired") {
                    setTimeout(function () {
                        window.location.reload();
                    }, 1000);
                }
            },
        },
        drawCallback: function () {
            typeof callback == "function" && callback();
        },
        columns: [
            { data: "DT_RowIndex", orderable: false, searchable: false },
            { data: "acc_name", name: "acc_name" },
            { data: "total_amount", name: "total_amount" },
        ],
    });
}