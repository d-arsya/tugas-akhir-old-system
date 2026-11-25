<div class="card tbr_card">
    <div class="card-body px-4 pt-4 pb-0">
        <div class="d-flex justify-content-between">
            <div>
                <h5 class="mt-0 mb-4">Info transaksi</h5>
            </div>
            <div>
                <div class="d-flex justify-content-between align-items-center">
                    <h6 class="my-auto mr-2">{!! $ewalletTransaction->status !!}</h6>
                </div>
            </div>
        </div>
        <div class="tbr_striped">
            <div class="tbr_striped_item">
                <div class="tbr_striped_label">
                    <span>ID Transaksi</span>
                </div>
                <div class="tbr_striped_value flex-grow-1 text-left">
                    <span>{{ $ewalletTransaction->code }}</span>
                </div>
            </div>
            <div class="tbr_striped_item">
                <div class="tbr_striped_label">
                    <span>Tanggal Transaksi</span>
                </div>
                <div class="tbr_striped_value flex-grow-1 text-left">
                    {{ $ewalletTransaction->created_at->translatedFormat('d F Y, H:i') }}
                </div>
            </div>
            <div class="tbr_striped_item">
                <div class="w-100">
                    <span>Detail Transaksi</span>
                    @foreach ($ewalletTransaction->ewalletTransactionItems as $i => $item)
                        <div class="item-transaction-ewallet">
                            <span>{{ $i + 1 }}. {{ $item->description }}</span>
                            <span class="tbr_item_user ">Rp {{ number_format($item->price, 0, ',', '.') }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="tbr_striped_item">
                <div class="tbr_striped_label">
                    <span>Metode</span>
                </div>
                <div class="tbr_striped_value flex-grow-1 text-left">
                    <span>{{ $ewalletTransaction->payment_method }}</span>
                </div>
            </div>
            <div class="tbr_striped_item" style="border-radius: 0 0 12px 12px;">
                <div class="tbr_striped_label">
                    <span>Total Pembayaran</span>
                </div>
                <div class="tbr_striped_value flex-grow-1 text-left">
                    <span>{{ rupiah($ewalletTransaction->total_items_price) }}</span>
                </div>
            </div>
        </div>
    </div>
</div>
