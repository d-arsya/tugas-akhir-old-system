$(document).on("click", ".modal-dismiss", function (e) {
    e.preventDefault();
    $.magnificPopup.close();
});

// open modal add quota
function openAddQuotaModal(id) {
    // $(`#add-quota-${id}`).modal("show");
    $.magnificPopup.open({
        type: 'inline',
        fixedContentPos: false,
        fixedBgPos: true,
        overflowY: 'auto',
        closeBtnInside: true,
        preloader: false,
        midClick: true,
        removalDelay: 300,
        mainClass: 'my-mfp-zoom-in',
        modal: true,

        items: {
            src: $(`#add-quota-${id}`),
            type: "inline",
        },
    });
}

let majorData = [];
$.ajax({
    url: url
}).then(function (res) {
    majorData = res.data;
})

$(".saveQuota").on("click", function () {
    let modal = $(this).closest(".tbr_custom_modal");
    let index = modal.data("index");
    let quota = modal.find('input[name="quota[]"]').val();
    let minus = majorData[index][3] + majorData[index][4];
    if (!quota) {
        showDangerAlert("Kolom kuota wajib untuk diisi.");
        return false;
    }

    if ((quota - minus) < 0) {
        showDangerAlert("Kuota terlalu sedikit.");
        return false;
    }

    majorData[index][2] = quota;
    majorData[index][5] = (quota - minus) <= 0
        ? `<span class="tbr_label tbr_label-danger">Penuh</span>`
        : (quota - minus);

    updateDatatable(majorData);
    // modal.modal("hide");
    $.magnificPopup.close();
});

function updateDatatable(majorData) {
    let currentPage = table.page.info().page;
    table.clear().draw();
    table.rows.add(majorData);
    table.draw();
    table.page(currentPage).draw( 'page' );
}

function showDangerAlert($message) {
    new PNotify({
        title: "Gagal!",
        text: $message,
        icon: false,
        width: "340px",
        type: "error",
        animate_speed: "fast",
    });
}