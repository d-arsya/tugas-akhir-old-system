var DateTime = luxon.DateTime;
var date_start = document.getElementById("date_start_once")

if(date_start && date_start.value) {
    CalcDiffDay();
}

$('.daterange-once').on("change", function(e) {
    console.log('once');
    CalcDiffDay()
});

function CalcDiffDay(){
    var date1 = DateTime.fromFormat($("#date_start_once").val(), 'dd/mm/yyyy');
    var date2 = DateTime.fromFormat($("#date_end_once").val(), 'dd/mm/yyyy');

    var dt1 = date1.toFormat('mm/dd/yyyy');
    var dt2 = date2.toFormat('mm/dd/yyyy');

    var dte1 = new Date(dt1);
    var dte2 = new Date(dt2);


    var a = Math.floor((Date.UTC(dte2.getFullYear(), dte2.getMonth(), dte2.getDate()) - Date.UTC(dte1.getFullYear(), dte1.getMonth(), dte1.getDate()) ) /(1000 * 60 * 60 * 24));
    var bulan = Math.round(a / 30.4167) ;
    var tahun = Math.round(a / 365) ;
    document.getElementById("month-count-once").innerHTML = bulan + " Bulan"; 
    document.getElementById("year-count-once").innerHTML = tahun + " Tahun";
}