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
$(function() {
    $("[name=reading]").on("change", function(){
        if ($(this).val() == 'quran') {
            return $('.toHide').hide('fast');
        }

        $('.toHide').show('fast');
    });
 });

/* ======================================
* Datepicker
====================================== */
// if ($(".datepicker").length) {
//     $(".datepicker").datepicker({
//         format: "dd-mm-yyyy",
//         autoclose: true,
//         todayHighlight: true,
//         language: "id",
//         endDate: "0d",
//     });
// }

// Memunculkan modal ketika klik radio pengumuman hasil
$("[name='approval_status']").on("click", function (e) {
    e.preventDefault();
    let thisRadio = $(this);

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
            src: `#modal-${thisRadio.val()}`,
        },
        type: "inline",
    });
});