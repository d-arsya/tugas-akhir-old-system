<div class="d-flex flex-column align-items-center">

    <h5 class="text-center tbr_weight-bold mt-4 mb-2 tbr_text-info">{{ rupiah($ewalletTransaction->total_items_price) }}
    </h5>
    <p class="text-center">
        Dibuat oleh {{ $ewalletTransaction->merchant_name }}
    </p>

    <table class="table tbr_table-transaction mt-4">
        <tr>
            <th>Merchant</th>
            <th class="tbr_weight-bold text-right">{{ $ewalletTransaction->merchant_name }}</th>
        </tr>
        <tr>
            <td>ID E-Wallet Merchant</td>
            <td class="tbr_weight-bold text-right">{{ $ewalletTransaction->merchant_ewallet_unique_id }}</td>
        </tr>
        <tr>
            <th>Jenis Transaksi</th>
            <th class="tbr_weight-bold text-right">Pembelian</th>
        </tr>

    </table>

    <p class="text-center tbr_weight-italic mb-3">Detail Transaksi</p>


    <table class="table tbr_table-transaction">
        <tr>
            <th>ID Transaksi</th>
            <th class="tbr_weight-bold text-right">{{ $ewalletTransaction->code }}</th>
        </tr>
        <tr>
            <td>Tanggal Transaksi</td>
            <td class="tbr_weight-bold text-right">{{ $ewalletTransaction->formatted_created_at }}</td>
        </tr>
        <tr>
            <th>Total Pembayaran</th>
            <th class="tbr_weight-bold text-right">{{ rupiah($ewalletTransaction->total_items_price) }}</th>
        </tr>
        <tr>
            <td colspan="2">Detail Transaksi</td>
        </tr>
        @foreach ($ewalletTransaction->ewalletTransactionItems as $ewalletTransactionItem)
            <tr>
                <td class="pt-0 tbr_weight-bold">{{ $loop->iteration }}. {{ $ewalletTransactionItem->description }}</td>
                <td class="tbr_weight-bold text-right pt-0 ">{{ rupiah($ewalletTransactionItem->price) }}</td>
            </tr>
        @endforeach
    </table>

</div>
