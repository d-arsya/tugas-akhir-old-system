<div class="d-flex flex-column align-items-center">
    <h5 class="text-center tbr_weight-bold mt-4 mb-2 tbr_text-info">{{ rupiah($ewalletTransaction->total_items_price) }}
    </h5>
    <p class="text-center">
        Dibuat oleh {{ $ewalletTransaction->ewallet->ewalletable->merchant_name }}
    </p>
    @if (!$ewalletTransaction->ewalletTransactionDetail()->exists() && $ewalletTransaction->status == 'waiting')
        <div class="alert tbr_alert tbr_alert-warning mt-3">
            <p class="text-center tbr_weight-bold m-0">
                Transaksi belum diproses, silahkan melakukan scan barcode santri untuk melanjutkan
            </p>
        </div>
    @elseif($ewalletTransaction->ewalletTransactionDetail()->exists() && $ewalletTransaction->status == 'waiting')
        <div class="alert tbr_alert tbr_alert-warning mt-3">
            <p class="text-center tbr_weight-bold m-0">
                Transaksi belum diproses, silakan melanjutkan proses transaksi
            </p>
        </div>
    @endif
    @if ($ewalletTransaction->status == 'valid')
        <table class="table tbr_table-transaction mt-4">
            <tr>
                <th>ID E-Wallet Merchant</th>
                <th class="tbr_weight-bold text-end">{{ $ewalletTransaction->ewallet->unique_id }}</th>
            </tr>
            <tr>
                <td>Jenis Transaksi</td>
                <td class="tbr_weight-bold text-end">Penjualan</td>
            </tr>
            <tr>
                <th>Nama Santri</th>
                <th class="tbr_weight-bold text-end">
                    {{ $ewalletTransaction->ewallet_belongs_name }}
                </th>
            </tr>
            <tr>
                <td>ID E-Wallet Santri</td>
                <td class="tbr_weight-bold text-end">{{ $ewalletTransaction->ewallet_belongs_unique_id }}</td>
            </tr>
        </table>
    @endif

    <p class="text-center tbr_weight-italic mb-3">Detail Transaksi</p>


    <table class="table tbr_table-transaction">
        <tr>
            <th>ID Transaksi</th>
            <th class="tbr_weight-bold text-end">{{ $ewalletTransaction->code }}</th>
        </tr>
        <tr>
            <td>Tanggal Transaksi</td>
            <td class="tbr_weight-bold text-end">{{ $ewalletTransaction->formatted_created_at }}</td>
        </tr>
        <tr>
            <th>Total Pembayaran</th>
            <th class="tbr_weight-bold text-end">{{ rupiah($ewalletTransaction->total_items_price) }}</th>
        </tr>
        <tr>
            <td colspan="2">Detail Transaksi</td>
        </tr>
        @foreach ($ewalletTransaction->ewalletTransactionItems as $ewalletTransactionItem)
            <tr>
                <td class="pt-0 tbr_weight-bold">{{ $loop->iteration }}. {{ $ewalletTransactionItem->description }}</td>
                <td class="tbr_weight-bold text-end pt-0 ">{{ rupiah($ewalletTransactionItem->price) }}</td>
            </tr>
        @endforeach
    </table>
    @if (!$ewalletTransaction->ewalletTransactionDetail()->exists() && $ewalletTransaction->status == 'waiting')
        <a href="{{ route('transactions.scan_qr_code', $ewalletTransaction->id) }}"
            class="btn tbr_btn tbr_btn-warning my-2">Scan Barcode Santri</a>
    @endif
    @if ($ewalletTransaction->ewalletTransactionDetail()->exists() && $ewalletTransaction->status == 'waiting')
        <a href="{{ route('transactions.show', $ewalletTransaction->id) }}"
            class="btn tbr_btn tbr_btn-warning my-2">Lanjutkan Transaksi</a>
    @endif
</div>
