@if($ewalletTransaction->type == 'income')
    Isi Saldo
@elseif($ewalletTransaction->type == 'expense')
    Tarik Saldo
@else
    Jual Beli
@endif