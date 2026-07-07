@if ($ewalletTransaction->status == 'waiting')
    <span class='tbr_label tbr_label-warning'>Menunggu</span>
@elseif($ewalletTransaction->status == 'valid')
    <span class='tbr_label tbr_label-success'>Berhasil</span>
@elseif($ewalletTransaction->status == 'invalid')
    <span class="tbr_label tbr_label-danger">Gagal</span>
@elseif($ewalletTransaction->status == 'process')
    <span class="tbr_label tbr_label-primary">Diproses</span>
@endif
