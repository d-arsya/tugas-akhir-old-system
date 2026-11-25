$('#cost_date_start').datepicker({
    autoclose: true,
    format: "dd/mm/yyyy"
});

$('#cost_date_start').on("change", function(){
    var date_start = $('#cost_date_start').val();
    var chunks = date_start.split('/');
    var formattedDate = chunks[1]+'/'+chunks[0]+'/'+chunks[2];
    var someDate = new Date(formattedDate);
    someDate.setDate(someDate.getDate() + 365); //number  of days to add, e.x. 15 days
    var date = ((someDate.getDate() > 9) ? someDate.getDate() : ('0' + someDate.getDate())) + '/' + ((someDate.getMonth() > 8) ? (someDate.getMonth() + 1) : ('0' + (someDate.getMonth() + 1))) + '/' + someDate.getFullYear();
    document.getElementById("cost_date_end").value = date;
});