/* ======================================
* Callback ketika datatable ada aksi draw
====================================== */
function datatableCallback() {
    invisibleButton();
    resetAllcheckbox();
    drawMakeAllTransaction();
    drawMakeSomeTransaction();
}

/* ======================================
* Inisialisasi invisible
====================================== */
function invisibleButton() {
    var sekali = 0;
    if (typeof(billDatatable) != "undefined" && sekali == 0) {
        sekali = 1;
        $('.tbr_paid').on('click',function() {
            console.log($('.tbr_paid').hasClass('tbr_active'));
            if($('.tbr_paid').hasClass('tbr_active')) {
                paid = 'active'
            } else {
                paid = 'deactive'
            }
            billDatatable.draw();
        });
        $('.tbr_unpaid').on('click',function() {
            if($('.tbr_unpaid').hasClass('tbr_active')) {
                unpaid = 'active'
            } else {
                unpaid = 'deactive'
            }
            billDatatable.draw();
        });
    }
}

/* ======================================
* Uncheck semua checkbox
====================================== */
function resetAllcheckbox() {
    $("[name='checkbox-datatable']").each(function (index, value) {
        $(this).prop("checked", false);
    });

    $("#tbr_check_all_header").prop("checked", false);

    $("#tbr_bulk_action").removeClass("tbr_active");
}

/* ======================================
* Menampilkan siswa yang terchecklit di modal naik kelas
====================================== */
function drawMakeSomeTransaction() {
    $('.tbr_data_check').on(
        "click",
        function (e) {
            getData().then(function (res) {
                $("#ids").empty();
                res.forEach((element) => {
                    $("#ids").append(`
                        <input type="hidden" name="id[]" value="${element.id}" />
                    `);
                });
            });
        }
    );
}

/* ======================================
* Menampilkan siswa yang terchecklit di modal naik kelas
====================================== */
function drawMakeAllTransaction() {
    $('#tbr_check_all_header').on(
        "click",
        function (e) {
            getData().then(function (res) {
                $("#ids").empty();
                res.forEach((element) => {
                    $("#ids").append(`
                        <input type="hidden" name="id[]" value="${element.id}" />
                    `);
                });
            });
        }
    );
}

/* ======================================
* Mengambil data yang terchecklist dari datatable
====================================== */
async function getData() {
    let data = [];

    $("[name='checkbox-datatable']:checked").each(function (index, value) {
        data.push({
            id: $(this).data("id"),
        });
        console.log(data);
    });

    if (data.length == $("[name='checkbox-datatable']:checked").length) {
        return data;
    }
}