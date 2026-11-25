<div class="d-flex justify-content-between align-items-center">
    <span>
        {{ $ewallet->unique_id }}
    </span>
    @if($ewallet->processed_transactions_count > 0)
        <div class="tbr_circle tbr_bg-primary tbr_weight-bold" style="height: 16px; width: 16px">
            {{ $ewallet->processed_transactions_count }}
        </div>
    @endif
</div>