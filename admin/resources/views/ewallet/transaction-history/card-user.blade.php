<div class="card tbr_card">
    <div class="card-body px-4 pt-4 pb-0">
        <h5 class="mt-0 mb-4">Info pengguna</h5>
        <div class="tbr_striped">
            <div class="tbr_striped_item">
                <div class="tbr_striped_label">
                    <span>Jenis Transaksi</span>
                </div>
                <div class="tbr_striped_value flex-grow-1 text-left">
                    {{ $ewalletTransaction->type ?? '-' }}
                </div>
            </div>
            <div class="tbr_striped_item">
                <div class="tbr_striped_label">
                    <span>ID E-Wallet Merchant</span>
                </div>
                <div class="tbr_striped_value flex-grow-1 text-left">
                    <span>{{ $ewalletTransaction->ewallet->unique_id ?? '-' }}</span>
                </div>
            </div>
            <div class="tbr_striped_item">
                <div class="tbr_striped_label">
                    <span>Nama Merchant</span>
                </div>
                <div class="tbr_striped_value flex-grow-1 text-left">
                    <span>{{ $ewalletTransaction->ewallet->ewalletable->merchant_name ?? '-' }}</span>
                </div>
            </div>
            <div class="tbr_striped_item" style="border-radius: 0 0 12px 12px;">
                <div class="tbr_striped_label">
                    <span>ID E-Wallet Santri</span>
                </div>
                <div class="tbr_striped_value flex-grow-1 text-left">
                    <span>{{ $ewalletTransaction->ewalletTransactionDetail->ewallet->unique_id ?? '-' }}</span>
                </div>
            </div>
            <div class="tbr_striped_item" style="border-radius: 0 0 12px 12px;">
                <div class="tbr_striped_label">
                    <span>Nama Santri</span>
                </div>
                <div class="tbr_striped_value flex-grow-1 text-left">
                    <span>{{ $ewalletTransaction->ewalletTransactionDetail->ewallet->student_name ?? '-' }}</span>
                </div>
            </div>
            {{-- <div class="tbr_striped_item">
                <div class="tbr_striped_label">
                    <span>Tanggal Transaksi</span>
                </div>
                <div class="tbr_striped_value flex-grow-1 text-left">
                    <span>{{ $ewalletTransaction->created_at->translatedFormat('d F Y, H:i') }}</span>
                </div>
            </div> --}}
        </div>
    </div>
</div>
