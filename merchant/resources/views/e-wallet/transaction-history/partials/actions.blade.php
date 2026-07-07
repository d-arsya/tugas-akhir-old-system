@if ($ewalletTransaction->ewalletTransactionDetail()->exists() && $ewalletTransaction->status == 'waiting')
    @if ($ewalletTransaction->ewalletTransactionDetail->ewallet->ewalletable->studentGrades()->where('grade_status', 'active')->exists())
        <div class="d-flex justify-content-center">
            <a href="{{ route('transaction-history.show', ['transaction_history' => $ewalletTransaction->id]) }}"
                class="mr-2">
                <img src="{{ asset('assets/svg/icons/Icon-Merchant-Document.svg') }}" alt="Detail">
            </a>
        </div>
    @else
        <div class="d-flex justify-content-center">
            <a type="button" data-bs-toggle="modal" data-bs-target="#modalStudentNotFound" class="mr-2">
                <img src="{{ asset('assets/svg/icons/Student-Out.svg') }}" alt="Santri Keluar">
            </a>
        </div>
    @endif
@elseif(!$ewalletTransaction->ewalletTransactionDetail()->exists() && $ewalletTransaction->status == 'waiting')
    <div class="d-flex justify-content-center">
        <a href="{{ route('transactions.scan_qr_code', $ewalletTransaction->id) }}" class="mr-2">
            <img src="{{ asset('assets/svg/icons/Icon-Merchant-Add-User.svg') }}" alt="Detail">
        </a>
    </div>
@elseif($ewalletTransaction->ewalletTransactionDetail()->exists() && $ewalletTransaction->status == 'valid')
    <div class="d-flex justify-content-center">
        <a href="{{ route('transaction-history.show', $ewalletTransaction->id) }}" class="mr-2">
            <img src="{{ asset('assets/svg/icons/data_detail.svg') }}" alt="Detail">
        </a>
    </div>
@else
    <div class="d-flex justify-content-center">
        <a href="{{ route('ewallet.transactionDetail', $ewalletTransaction->id) }}" class="mr-2">
            <img src="{{ asset('assets/svg/icons/data_detail.svg') }}" alt="Detail">
        </a>
    </div>
@endif
