@if ($ewallet->ewalletable_type == 'App\Models\Merchant')
    <span class='tbr_label tbr_label-warning'>Merchant</span>
@elseif($ewallet->ewalletable_type == 'App\Models\Student')
    <span class='tbr_label tbr_label-danger'>Santri</span>
@endif
