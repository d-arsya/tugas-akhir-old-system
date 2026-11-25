<div class="d-flex flex-column align-items-center">
    @if ($ewalletTransaction->status != 'waiting')
        <h5 class="text-center tbr_weight-bold mt-4 mb-2 tbr_text-info">{{ rupiah($ewalletTransaction->total_amount) }}</h5>
        <p class="text-center mb-3">ke pengguna {{ auth()->user()->studentGrades()->firstWhere('grade_status', 'active')->fullname }}</p>
        <div class="alert tbr_alert tbr_alert-info mb-4">
            <div class="text-center">Kode Unik Rp. {{ $ewalletTransaction->transfer_news_number }} akan didonasikan sebagai infaq </div>
        </div>
        <table class="table tbr_table-transaction">
            <tr>
                <th>Total pembayaran</th>
                <th class="text-right tbr_weight-bold">{{ rupiah($ewalletTransaction->total_amount) }}</th>
            </tr>
            <tr>
                <td>Payment method</td>
                <td class="text-right tbr_weight-bold">{{ $ewalletTransaction->payment_method }}</td>
            </tr>
        </table>
    @else
        <h5 class="text-center tbr_weight-bold mt-4 mb-2 tbr_text-info">{{ rupiah($ewalletTransaction->total_amount) }}</h5>
        <p class="text-center mb-3">
            Transfer sejumlah nominal di atas ke nomor rekening di bawah ini ya.<br>
        </p>
        {{-- <div class="alert tbr_alert tbr_alert-warning mb-4">
            <div class="text-center tbr_weight-bold">Penting!</div>
            <div class="text-center">
                Pastikan nominal transfer tepat sampai 2 digit terakhir.<br>
            </div>
        </div> --}}
        <div class="alert tbr_alert tbr_alert-info mb-4">
            <div class="text-center">Kode Unik Rp. {{ $ewalletTransaction->transfer_news_number }} akan didonasikan sebagai infaq </div>
        </div>
        <div class="d-flex justify-content-center align-items-center mb-4">
            <img class="mr-4" src="{{ asset('assets/svg/icons/BSI-Bank.svg') }}" alt="image">
            <div>
                <div class="d-flex mb-2">
                    <input type="text" value="7192852646" class="tbr_copy_code">
                    <h5 class="tbr_weight-bold mb-0 mr-3">7192852646</h5>
                    <a
                        href="#"
                        class="tbr_copy_button tbr_weight-bold tbr_text-info"
                        data-toggle="tooltip"
                        data-placement="top"
                        data-trigger="manual"
                        title="Nomor rekening berhasil disalin."
                    >
                        <img src="{{ asset('assets/svg/icons/eWallet-Copy.svg') }}" alt="icon">
                        Salin
                    </a>
                </div>
                <p class="mb-0">A.n. Tabungan Pondok ROJA</p>
            </div>
        </div>
        <hr class="w-100 mb-2">
        <div class="d-flex w-100 justify-content-between align-items-center">
            <p class="mb-0">Apakah kamu sudah transfer? Bila sudah klik tombol berikut: </p>
            <a href="{{ route('ewallet.showConfirmationForm', $ewalletTransaction->id) }}" class="btn tbr_btn tbr_btn-info">
                <img class="mr-2" src="{{ asset('assets/svg/icons/Icon-Check-Light.svg') }}" alt="icon">
                Konfirmasi
            </a>
        </div>
        <hr class="w-100 mt-2 mb-4">
    @endif
    <p class="text-center tbr_weight-italic mb-2">Informasi Penerima</p>
    <table class="table tbr_table-transaction">
        <tr>
            <th>Nama penerima</th>
            <th class="text-right tbr_weight-bold">{{ $ewalletTransaction->payment_on_behalf_of }}</th>
        </tr>
        <tr>
            <td>Bank Account</td>
            {{-- <td class="text-right tbr_weight-bold">{{ $ewalletTransaction->payment_account }}</td> --}}
            <td class="text-right tbr_weight-bold">7192852646</td>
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
