<div class="d-flex justify-content-center">
    <a
    @if($ewalletTransaction->status == 'valid')
        @php($route = route('transaction.history.detail', $ewalletTransaction->id))
        @if($ewalletTransaction->type != 'purchase')
            @php($route = route('ewallet.transactionDetail', $ewalletTransaction->id))
        @endif
        href="{{ $route }}"
    @endif
    class="modal-with-zoom-anim ws-normal">
        <img src="{{ asset('assets/svg/icons/data_detail.svg') }}" alt="Detail">
    </a>
</div>
