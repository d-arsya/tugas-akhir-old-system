$(".modal-basic").magnificPopup({
    type: "inline",
    preloader: false,
    modal: true,
});

$(document).on("click", ".modal-dismiss", function (e) {
    e.preventDefault();
    $.magnificPopup.close();
});

function editData(e, modalId, url, id) {
    e.preventDefault();
    $.magnificPopup.open({
        type: "inline",
        fixedContentPos: false,
        fixedBgPos: true,
        overflowY: "auto",
        closeBtnInside: true,
        preloader: false,
        midClick: true,
        removalDelay: 300,
        mainClass: "my-mfp-zoom-in",
        modal: true,

        items: {
            src: $(modalId),
            type: "inline",
        },

        callbacks: {
            open: function () {
                $(`${modalId} .tbr_modal_content`).empty();
                $(`${modalId} .tbr_modal_content`).append(
                    `<header class="card-header">
                        <h2 class="card-title">Edit keterangan</h2>
                    </header>
                    <div class="card-body text-center">
                        <div class="spinner-grow tbr_spinner-primary" role="status">
                            <span class="sr-only">Loading...</span>
                        </div>
                    </div>
                    <footer class="card-footer">
                        <div class="text-right">
                            <button type="button" anim="ripple" class="btn tbr_btn tbr_btn-light modal-dismiss d-inline-flex mr-2">
                                Batal
                            </button>
                            <button type="submit" anim="ripple" class="btn tbr_btn tbr_btn-primary d-inline-flex">
                                <span class="tbr_btn_text">Simpan</span>
                            </button>
                        </div>
                    </footer>`
                );
                $.ajax({
                    url: url,
                    method: "GET",
                }).done(function (res) {
                    $(`${modalId} .tbr_modal_content`).replaceWith(
                        $(res).find(".tbr_modal_content")
                    );
                    $(`${modalId}`).find('select').select2({
                        theme: "bootstrap",
                        dropdownParent: $(
                            "#edit-modal-accountancy .tbr_modal_content"
                        ),
                    });
                });
            },
        },
    });
}
