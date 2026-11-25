let nextIcon = `<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20">
    <g id="Layer_2" data-name="Layer 2" transform="translate(0 -0.378)">
        <g id="arrow-ios-forward">
            <rect id="Rectangle_1173" data-name="Rectangle 1173" width="20" height="20" transform="translate(0 20.378) rotate(-90)" fill="#c4c6c8" opacity="0"/>
            <path id="Path_345" data-name="Path 345" d="M9.849,16.883A.849.849,0,0,1,9.2,15.49L13,10.939,9.331,6.38A.868.868,0,1,1,10.7,5.31L14.8,10.4a.849.849,0,0,1,0,1.078l-4.245,5.094A.849.849,0,0,1,9.849,16.883Z" transform="translate(-1.358 -0.75)" fill="#c4c6c8"/>
        </g>
    </g>
</svg>`;

let previousIcon = `<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20">
    <g id="Layer_2" data-name="Layer 2" transform="translate(20 20.378) rotate(180)">
        <g id="arrow-ios-forward">
            <rect id="Rectangle_1173" data-name="Rectangle 1173" width="20" height="20" transform="translate(0 20.378) rotate(-90)" fill="#c4c6c8" opacity="0"/>
            <path id="Path_345" data-name="Path 345" d="M9.849,16.883A.849.849,0,0,1,9.2,15.49L13,10.939,9.331,6.38A.868.868,0,1,1,10.7,5.31L14.8,10.4a.849.849,0,0,1,0,1.078l-4.245,5.094A.849.849,0,0,1,9.849,16.883Z" transform="translate(-1.358 -0.75)" fill="#c4c6c8"/>
        </g>
    </g>
</svg>`;

function initDatatable(url, orderFalse, callback = "", rowcallback = "") {
    return $(".table").DataTable({
        sDom: '<"text-right mb-md"T><"d-none"lf><"table-responsive"t>pr',
        language: {
            search: "",
            searchPlaceholder: "Search",
            sLengthMenu: "_MENU_",
            processing:
                '<div class="d-flex justify-content-center align-items-center tbr_text-white tbr_dt_spinner"><div class="spinner-border text-light" role="status"></div> Sedang memproses</div>',
            loadingRecords: "",
            paginate: {
                next: nextIcon,
                previous: previousIcon,
            },
            emptyTable: "Kamu belum memiliki transaksi",
            zeroRecords: "Transaksi yang kamu cari tidak ada"
        },
        processing: true,
        order: [[4, "desc"]],
        columns: [
            { 'data': 'DT_RowIndex', 'name': 'DT_RowIndex', 'searchable': false, 'orderable': false },
            { 'data': 'ewallet_belongs_unique_id', 'name': 'ewallet_belongs_unique_id' },
            { 'data': 'ewallet_belongs_name', 'name': 'ewallet_belongs_name' },
            { 'data': 'total_items_price', 'name': 'total_items_price' },
            { 'data': 'created_at', 'name': 'created_at' },
            { 'data': 'status', 'name': 'status' },
            { 'data': 'action', 'name': 'action', 'searchable': false, 'orderable': false }
        ],

        serverSide: true,
        ajax: {
            url: url,
            type: "GET",
            data: function (d) {
                d.dateStart = $("#dateStart").val();
                d.dateEnd = $("#dateEnd").val();
                d.status = $("#tbr_filter_status").val();
            },
            dataSrc: function (json) {
                $("#tbr_filtered_count").text(json.recordsFiltered);
                return json.data;
            },
            error: function (res) {
                let errorList = "";
                if (typeof res.responseJSON.errors === "object") {
                    $.each(res.responseJSON.errors, function (key, value) {
                        if (value.length > 1) {
                            $.each(value, function (key, value) {
                                errorList += value + "<br/>";
                            });
                        } else {
                            errorList += value + "<br/>";
                        }
                    });
                } else {
                    errorList +=
                        "Terjadi kesalahan pada sistem. Silakan reload ulang halaman ini.";
                }
                var stack_topleft = {
                    dir1: "down",
                    dir2: "left",
                    push: "bottom",
                    spacing1: 50,
                    spacing2: 100
                }
                new PNotify({
                    title: "Gagal!",
                    text: errorList,
                    addclass: "notification-error",
                    icon: "tbr_icon_error",
                    type: "error",
                    stack: stack_topleft,
                    width: "348px",
                    buttons: {
                        sticker: false
                    }
                })
                if (res.responseJSON?.status === "session_expired") {
                    setTimeout(function () {
                        window.location.reload();
                    }, 1000);
                }
            },
        },
        rowCallback: function (row, data, nColumn) {
            typeof rowcallback == "function" && rowcallback(row, data, nColumn);
        },
        drawCallback: function () {
            typeof callback == "function" && callback();
        },
    });
}

$("#tbr_filter_status").on("change", function () {
    table.ajax.reload();
});

// trigger hidden input search default datatable
$("#tbr_search_input input").on("keyup", function () {
    $("#merchant-transaction-table_filter input").val($(this).val()).trigger("keyup");
});

// init datpicker
var daterange = $('.input-daterange').datepicker({
    format: "dd/mm/yyyy",
    autoclose: true,
    todayHighlight: true,
    endDate: '+0d'
});

daterange.on('changeDate', function (e) {
    table.ajax.reload();
});
