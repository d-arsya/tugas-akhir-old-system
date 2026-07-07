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
// $(".datepicker").datepicker({
//     format: "dd-mm-yyyy",
//     autoclose: true,
//     todayHighlight: true,
//     language: "id",
//     endDate: "0d"
// });