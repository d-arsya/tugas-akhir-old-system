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

// /* ======================================
// * Datepicker
// ====================================== */
// $(".datepicker").datepicker({
//     format: "dd-mm-yyyy",
//     autoclose: true,
//     todayHighlight: true,
//     language: "id",
//     endDate: "0d",
// });