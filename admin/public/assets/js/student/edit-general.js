/* ======================================
* Memunculkan status dari checkbox "Pengumuman Hasil"
====================================== */
$(function () {
    $(".tbr_progress_set_status").click(function () {
        if ($(this).is(":checked")) {
            $(".tbr_registrant_status").show("fast");
        } else {
            $(".tbr_registrant_status").hide("fast");
        }
    });
});

/* ======================================
* Muncul form jilid ketika yang dipilih adalah "Jilid"
====================================== */
$(function () {
    $("[name=reading]").on("change", function () {
        if ($(this).val() == 'quran') {
            return $('.toHide').hide('fast');
        }

        $('.toHide').show('fast');
    });
});

/* ======================================
* Callback ketika datatable ada aksi draw
====================================== */
function datatableCallback() {
    resetAllcheckbox();
    drawStudentDataNaikKelas();
    drawStudentDataTinggalKelas();
    drawStudentDataChangeMajor();
    drawStudentDataChangeStatus();
    drawStudentDataChangeSubGrade();
    drawStudentDataLulus();
    initTooltip();
    showStudentCount();
    columnVisible();
}

/* ======================================
* Inisialisasi tooltip
====================================== */
function initTooltip() {
    $('[data-toggle="tooltip"]').tooltip();
}

/* ======================================
* Menampilkan siswa yang terchecklit di modal naik kelas
====================================== */
function drawStudentDataNaikKelas() {
    $("[href='#modalLitingNaikKelas'].modal-with-zoom-anim").on(
        "click",
        function (e) {
            getData().then(function (res) {
                $("#modalLitingNaikKelas").find("ol").empty();
                res.forEach((element) => {
                    $("#modalLitingNaikKelas").find("ol").append(`
                        <li>
                            <span>${element?.name}</span>
                            <span class="tbr_weight-medium-italic">(${element?.masterId})</span>
                            <span class="tbr_weight-medium-italic">${element?.status}</span>
                            <input type="hidden" name="id[]" value="${element.id}" />
                        </li>
                    `);
                });
            });
        }
    );
}

/* ======================================
* Menampilkan siswa yang terchecklit di modal tinggal kelas
====================================== */
function drawStudentDataTinggalKelas() {
    $("[href='#modalLitingTinggalKelas'].modal-with-zoom-anim").on(
        "click",
        function (e) {
            getData().then(function (res) {
                $("#modalLitingTinggalKelas").find("ol").empty();
                res.forEach((element) => {
                    $("#modalLitingTinggalKelas").find("ol").append(`
                        <li>
                            <span>${element?.name}</span>
                            <span class="tbr_weight-medium-italic">(${element?.masterId})</span>
                            <span class="tbr_weight-medium-italic">${element?.status}</span>
                            <input type="hidden" name="id[]" value="${element.id}" />
                        </li>
                    `);
                });
            });
        }
    );
}

/* ======================================
* Menampilkan siswa yang terchecklit di modal ganti status akun
====================================== */
function drawStudentDataChangeStatus() {
    $("[href='#modalLitingChangeStatus'].modal-with-zoom-anim").on(
        "click",
        function (e) {
            getData().then(function (res) {
                const blocked = $("#account-blocked").val();

                console.log(blocked);

                if (!blocked) {
                    $("#modalLitingChangeStatus").find("ol").empty().append(`
                        <center>Silakan pilih status terlebih dahulu.</center>
                    `);

                    return false;
                }

                $("#modalLitingChangeStatus").find("button:submit").removeClass("tbr_disabled");
                $("#modalLitingChangeStatus").find("[name='is_blocked']").replaceWith(`
                    <input type="hidden" name="is_blocked" value="${blocked}" />
                `);
                $("#modalLitingChangeStatus").find("ol").empty();
                res.forEach((element) => {
                    $("#modalLitingChangeStatus").find("ol").append(`
                        <li>
                            <span>${element?.name}</span>
                            <span class="tbr_weight-medium-italic">(${element?.masterId})</span>
                            <input type="hidden" name="id[]" value="${element.id}" />
                        </li>
                    `);
                });
            });
        }
    );
}

/* ======================================
* Menampilkan siswa yang terchecklit di modal ganti jurusan
====================================== */
function drawStudentDataChangeMajor() {
    $("[href='#modalLitingChangeMajor'].modal-with-zoom-anim").on(
        "click",
        function (e) {
            getData().then(function (res) {
                const major = $("#major").val();

                if (!major) {
                    $("#modalLitingChangeMajor").find("ol").empty().append(`
                        <center>Silakan pilih jurusan terlebih dahulu.</center>
                    `);

                    return false;
                }

                $("#modalLitingChangeMajor").find("button:submit").removeClass("tbr_disabled");
                $("#modalLitingChangeMajor").find("[name='major']").replaceWith(`
                    <input type="hidden" name="major" value="${major}" />
                `);
                $("#modalLitingChangeMajor").find("ol").empty();
                res.forEach((element) => {
                    $("#modalLitingChangeMajor").find("ol").append(`
                        <li>
                            <span>${element?.name}</span>
                            <span class="tbr_weight-medium-italic">(${element?.masterId})</span>
                            <input type="hidden" name="id[]" value="${element.id}" />
                        </li>
                    `);
                });
            });
        }
    );
}

/* ======================================
* Menampilkan siswa yang terchecklit di modal ganti sub kelas
====================================== */
function drawStudentDataChangeSubGrade() {
    const confirm_text = $("#modalLitingChangeSubGrade").find(".tbr_confirm_contents").html();

    $("[href='#modalLitingChangeSubGrade'].modal-with-zoom-anim").on(
        "click",
        function (e) {
            getData().then(function (res) {
                const subGrade = $("#sub_grade").val();

                if (!subGrade) {
                    $("#modalLitingChangeSubGrade").find("ol").empty();

                    $("#modalLitingChangeSubGrade").find(".tbr_confirm_contents").empty().append(`
                        <center>Silakan pilih sub kelas terlebih dahulu.</center>
                    `);

                    return false;
                }

                $("#modalLitingChangeSubGrade").find(".tbr_confirm_contents").empty().append(confirm_text);
                $("#modalLitingChangeSubGrade").find("button:submit").removeClass("tbr_disabled");
                $("#modalLitingChangeSubGrade").find("[name='sub_grade']").replaceWith(`
                    <input type="hidden" name="sub_grade" value="${subGrade}" />
                `);
                $("#modalLitingChangeSubGrade").find("ol").empty();
                res.forEach((element) => {
                    $("#modalLitingChangeSubGrade").find("ol").append(`
                        <li>
                            <span>${element?.name}</span>
                            <span class="tbr_weight-medium-italic">(${element?.masterId})</span>
                            <input type="hidden" name="id[]" value="${element.id}" />
                        </li>
                    `);
                });

                $("#dynamic-sub-grade-text").html(`subkelas ${$("#sub_grade").val()}`);
            });
        }
    );
}

/* ======================================
* Menampilkan siswa yang terchecklit di modal lulus
====================================== */
function drawStudentDataLulus() {
    $("[href='#modalLitingLulus'].modal-with-zoom-anim").on(
        "click",
        function (e) {
            getData().then(function (res) {
                $("#modalLitingLulus").find("ol").empty();
                res.forEach((element) => {
                    $("#modalLitingLulus").find("ol").append(`
                        <li>
                            <span>${element?.name}</span>
                            <span class="tbr_weight-medium-italic">(${element?.masterId})</span>
                            <span class="tbr_weight-medium-italic">${element?.status}</span>
                            <input type="hidden" name="id[]" value="${element.id}" />
                        </li>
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
            masterId: InitDatatable.cell($(this).data("row"), 3).data(),
            name: InitDatatable.cell($(this).data("row"), 4).data(),
            status: parseStatusData(InitDatatable.cell($(this).data("row"), 9).data()),
        });
    });

    if (data.length == $("[name='checkbox-datatable']:checked").length) {
        return data;
    }
}

/* ======================================
* Memparsing data status
====================================== */
function parseStatusData(data) {
    let status = $(data).find('.tbr_label').text();
    console.log(status);
    if (status === 'Naik Kelas' || status === 'Keluar') {
        return `<strong class="text-danger">${status}</strong>`;
    }

    return "";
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
* Menampilkan jumlah siswa
====================================== */
function showStudentCount() {
    if (typeof InitDatatable !== 'undefined') {
        $("#student-count").html(
            InitDatatable.rows().count()
        );
    }
}

/* ======================================
* Kolom table yang dinamik
====================================== */
function columnVisible() {
    const nameVisibility = $("#invisible-column").data("name");
    const dateofbirthVisibility = $("#invisible-column").data("dateofbirth");
    const fatherVisibility = $("#invisible-column").data("father");
    const motherVisibility = $("#invisible-column").data("mother");

    if (typeof (InitDatatable) != 'object') {
        return false;
    }

    if (nameVisibility == 0) {
        InitDatatable.columns(4).visible(false);
    }

    if (dateofbirthVisibility == 0) {
        InitDatatable.columns(5).visible(false);
    }

    if (fatherVisibility == 0 && motherVisibility == 0) {
        InitDatatable.columns(6).visible(false);
    }
}

/*
======================================
    Memfilter berdasarkan subkelas
======================================
*/
$("#filter_sub_grade").on("change", function () {
    let selectedValue = $(this).val();

    InitDatatable.column(8).search(selectedValue).draw();
});