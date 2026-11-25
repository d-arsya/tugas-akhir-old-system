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

function initStudentBillDT(url, orderFalse, selector = ".table", callback = "", rowcallback = "") {
    return $(selector).DataTable({
        sDom: '<"text-right mb-md"T><"d-none"lf><"table-responsive"t>pr',
		serverSide: true,
        language: {
            search: '',
            searchPlaceholder: "Search",
            processing:
                '<div class="d-flex justify-content-center align-items-center tbr_dt_spinner"><div class="spinner-border text-light" role="status"></div> Sedang memproses</div>',
            loadingRecords: "",
            paginate: {
                next: nextIcon,
                previous: previousIcon,
            },
        },
        order: [[7,"asc"]],
        processing: true,
        columnDefs: [
            {
                orderable: false,
                targets: orderFalse,
            },
        ],
        ajax: {
            url: url,
            type: "GET",
            data: function (d) {
                d.cost = $('#cost').val();
                if($('.tbr_unpaid').hasClass('tbr_active')) {
                    d.unpaid = 'active'
                } else {
                    d.unpaid = 'deactive'
                }
                if($('.tbr_paid').hasClass('tbr_active')) {
                    d.paid = 'active'
                } else {
                    d.paid = 'deactive'
                }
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
        columns: [
            { "data": "checkBox", "name": "checkBox" },
            { "data": "DT_RowIndex", orderable: false, searchable: false},
            { "data": "nama_biaya", "name": "nama_biaya" },
            { "data": "biaya", "name": "biaya" },
            { "data": "dibayar", "name": "dibayar" },
            { "data": "balance", "name": "balance" },
            { "data": "status", "name": "status" },
            { "data": "jatuh_tempo", "name": "jatuh_tempo" },
            { "data": "action" },
        ],
        rowCallback: function (row, data, nColumn) {
            typeof rowcallback == "function" && rowcallback(row, data, nColumn);
        },
        drawCallback: function (data) {
            typeof callback == "function" && callback();
            $("#count").text(data.json.recordsFiltered)
            console.log(data.json);
        },
    });
}
