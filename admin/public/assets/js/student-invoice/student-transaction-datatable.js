// silahkan variablenya di deklarasikan di halaman masing", bukan di sini.
// 1. @string url = url list data datatable
// 2. @array orderFalse = column datatable yang ingin ordernya dihilangkan
// 3. @function callback = selengkapnya https://www.w3schools.com/js/js_callback.asp
// 4. @selector = id atau class table

function initCustomDatatables(
    url,
    orderFalse,
    selector = ".table",
    callback = ""
) {
    return $(selector).DataTable({
        sDom:
            '<"text-right mb-md"T><"row"<"col-lg-6"l><"col-lg-6"f>><"table-responsive"t>pr',
        language: {
            searchPlaceholder: "Search",
            sLengthMenu: "_MENU_",
            processing:
                '<div class="d-flex justify-content-center align-items-center tbr_dt_spinner"><div class="spinner-border text-light" role="status"></div> Sedang memproses</div>',
            loadingRecords: "",
            paginate: {
                previous: '<i class="icon-arrow-left icons"></i>',
                next: '<i class="icon-arrow-right icons"></i>'
            }
        },
        processing: true,
        columnDefs: [
            {
                type: 'any-number',
                targets: [2],
            },
            {
                orderable: false,
                targets: orderFalse
            }
        ],
        ajax: {
            url: url,
            type: "GET",
            error: function(res) {
                let errorList = "";
                if (typeof res.responseJSON.errors === "object") {
                    $.each(res.responseJSON.errors, function(key, value) {
                        if (value.length > 1) {
                            $.each(value, function(key, value) {
                                errorList += value + "<br/>";
                            });
                        } else {
                            errorList += value + "<br/>";
                        }
                    });
                } else {
                    errorList +=
                        "Terjadi kesalahan pada sistem. Silahkan reload ulang halaman ini.";
                }
                new PNotify({
                    title: "<strong>Gagal!</strong>",
                    text: errorList,
                    icon: false,
                    width: "340px",
                    type: "error",
                    animate_speed: "fast"
                });
                if (res.responseJSON?.status === "session_expired") {
                    setTimeout(function() {
                        window.location.reload();
                    }, 1000);
                }
            }
        },
        drawCallback: function() {
            typeof callback == "function" && callback();
        }
    });
}