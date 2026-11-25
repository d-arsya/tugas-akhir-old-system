<div class="d-flex flex-column align-items-center">
    <h5 class="text-center tbr_weight-bold mt-4 mb-2 tbr_text-info">{{ rupiah($ewalletTransaction->total_amount) }}</h5>
    <p class="text-center mb-4">ke pengguna {{ auth()->user()->name }}</p>
    <table class="table tbr_table-transaction">
        <tr>
            <th>Nama merchant</th>
            <th class="text-right tbr_weight-bold">{{ auth()->user()->merchant_name }}</th>
        </tr>
        <tr>
            <td>Total pembayaran</td>
            <td class="text-right tbr_weight-bold">{{ rupiah($ewalletTransaction->total_amount) }}</td>
        </tr>
        <tr>
            <th>Payment method</th>
            <th class="text-right tbr_weight-bold">{{ $ewalletTransaction->payment_method }}</th>
        </tr>
    </table>
    <p class="text-center tbr_weight-italic mb-2">Informasi Kasir</p>
    <table class="table tbr_table-transaction">
        <tr>
            <th>Nama kasir</th>
            <th class="text-right tbr_weight-bold">{{ $ewalletTransaction->payment_on_behalf_of }}</th>
        </tr>
    </table>
    <p class="text-center tbr_weight-italic mb-2">Detail Transaksi</p>
    <table class="table tbr_table-transaction">
        <tr>
            <th>Transaksi ID</th>
            <th class="text-right tbr_weight-bold">{{ $ewalletTransaction->code }}</th>
        </tr>
        <tr>
            <td>Nama Transaksi</td>
            <td class="text-right tbr_weight-bold">{{ $ewalletTransaction->name }}</td>
        </tr>
    </table>
</div>