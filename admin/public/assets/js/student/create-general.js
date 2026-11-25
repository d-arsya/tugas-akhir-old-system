/* ======================================
* Muncul form jilid ketika yang dipilih adalah "Jilid"
====================================== */
$(function() {
    $("[name=reading]").click(function(){
        $('.toHide').hide('fast');
        $('#toHide-'+$(this).val()).show('fast');
    });
 });

/* ======================================
* Datepicker
====================================== */
$(".datepicker").datepicker({
    format: "dd-mm-yyyy",
    autoclose: true,
    todayHighlight: true,
    language: "id",
    endDate: "0d"
});