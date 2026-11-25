var DateTime = luxon.DateTime;
var date_start = document.getElementById("date_start_monthly")

if(date_start && date_start.value) {
    CalcDiffMonth();
}

$('.daterange-monthly').on("change", function(e) {
    console.log('month');
    CalcDiffMonth()
});

function CalcDiffMonth(){
    var date1 = DateTime.fromFormat($("#date_start_monthly").val(), 'dd/mm/yyyy');
    var date2 = DateTime.fromFormat($("#date_end_monthly").val(), 'dd/mm/yyyy');

    var dt1 = date1.toFormat('mm/dd/yyyy');
    var dt2 = date2.toFormat('mm/dd/yyyy');

    var dte1 = new Date(dt1);
    var dte2 = new Date(dt2);


    var a = Math.floor((Date.UTC(dte2.getFullYear(), dte2.getMonth(), dte2.getDate()) - Date.UTC(dte1.getFullYear(), dte1.getMonth(), dte1.getDate()) ) /(1000 * 60 * 60 * 24));
    var bulan = Math.round(a / 30.4167) ;
    var tahun = Math.round(a / 365) ;
    document.getElementById("month-count-monthly").innerHTML = bulan + " Bulan"; 
    document.getElementById("year-count-monthly").innerHTML = tahun + " Tahun";
}

$('#month_bill').on('input', function(e) {
    console.log('jalan')
    callMonth()
});

function callMonth() {
    var valMonth = $('#month_bill').val();

    $('#month_of_month').children().not(':first').remove();
    for(let i = 1; i <= valMonth; i++) {
        $('#month_of_month').append('<option value="'+i+'">'+i+'</option>');
    }
}