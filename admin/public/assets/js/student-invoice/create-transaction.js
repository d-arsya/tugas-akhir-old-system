// /* Dengan Rupiah */
// var dengan_rupiah = document.getElementById('paid_amount');
// dengan_rupiah.addEventListener('keyup', function(e)
// {
//     dengan_rupiah.value = formatRupiah(this.value);
// });

// /* Fungsi */
// function formatRupiah(angka, prefix)
// {
//     var number_string = angka.replace(/[^,\d]/g, '').toString(),
//         split    = number_string.split(','),
//         sisa     = split[0].length % 3,
//         rupiah     = split[0].substr(0, sisa),
//         ribuan     = split[0].substr(sisa).match(/\d{3}/gi);
        
//     if (ribuan) {
//         separator = sisa ? '.' : '';
//         rupiah += separator + ribuan.join('.');
//     }
    
//     rupiah = split[1] != undefined ? rupiah + ',' + split[1] : rupiah;
//     return prefix == undefined ? rupiah : (rupiah ? 'Rp. ' + rupiah : '');
// }

function removeSaparator(num) {
    return num.replace(/\./g, '');
};

function addSaparator(num) {
    return num.toFixed(0).replace(/(\d)(?=(\d{3})+(?!\d))/g, '$1.')
}

$('input[type="text"]').bind('keyup keypress blur', function () {

    var firstValue  = $('#total_amount').val();
    var secondValue = $('#paid_amount').val();

    var x = removeSaparator(firstValue)
    var y = removeSaparator(secondValue)
    var total = (y-x)

    if(total > 0) {
        document.getElementById('cashback_amount').value = addSaparator(y - x);
    } else {
        document.getElementById('cashback_amount').value = 0;
    }

});