let accountData = [];

$.ajax({
    url: url
}).then(function (res) {
    accountData = res.data;
});

$(".tbr_save_amount").on("click", function () {
    let modal = $(this).closest(".tbr_custom_modal");
    let index = modal.data("index");

    let amount = 0;
    if (modal.data("modal-type") == "maximum") {
        amount = modal.find('input[name="amount[]"]').val();
    } else {
        amount = modal.find('input:checked').val();
    }

    const rowIndex = $(this).closest(".tbr_edit_modal").data("index");
    table.cell({row: rowIndex, column: 3}).data('Rp ' + rupiah(amount));

    if (isCapabilityContainEmptyValue()) {
        $("#tbr_btn_create_capability").addClass("tbr_disabled");
    } else  {
        $("#tbr_btn_create_capability").removeClass("tbr_disabled");
    }

    $.magnificPopup.close();
});

$(".tbr_dismiss_amount").on("click", function () {
    let modal = $(this).closest(".tbr_custom_modal");
    let index = modal.data("index");

    let amount = 0;
    let $max;
    if (modal.data("modal-type") == "maximum") {
        $max = modal.find('input[name="amount[]"]').attr('max');
        amount = modal.find('input[name="amount[]"]').val($max);
    } else {
        amount = modal.find('input:checked').prop('checked', false);
    }
    $.magnificPopup.close();
});

$(".form-control-range").on("input", function() {
    const value = 'Rp ' + rupiah($(this).val());
    $(this).closest(".form-group").find(".rangeval").html(value);
});

function openEditAmountModal(id) {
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
            src: $(`#add-amount-${id}`),
            type: "inline",
        },
    });
}

function updateDatatable(accountData) {
    let currentPage = table.page.info().page;
    table.clear().draw();
    table.rows.add(accountData);
    table.draw();
    table.page(currentPage).draw('page');
}

function rupiah(bilangan) {
    var number_string = bilangan.toString(),
        sisa = number_string.length % 3,
        rupiah = number_string.substr(0, sisa),
        ribuan = number_string.substr(sisa).match(/\d{3}/g);

    if (ribuan) {
        separator = sisa ? '.' : '';
        rupiah += separator + ribuan.join('.');
    }

    return rupiah;
}