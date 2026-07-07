<div class="tbr_custom_row">
    <div class="tbr_col_info">
        <div class="card tbr_card">
            <div class="card-body p-4">
                <h5 class="mt-0">Info transaksi</h5>
                <p>Dibuat oleh {{ $latestStudentGrade->fullname }}</p>
                <div class="tbr_striped">
                    <div class="tbr_striped_item">
                        <div class="tbr_striped_label">
                            <span>ID E-Wallet</span>
                        </div>
                        <div class="tbr_striped_value">
                            <span>{{ $ewallet->unique_id }}</span>
                        </div>
                    </div>
                    <div class="tbr_striped_item">
                        <div class="tbr_striped_label">
                            <span>ID Transaksi</span>
                        </div>
                        <div class="tbr_striped_value">
                            <span>{{ $ewalletTransaction->code }}</span>
                        </div>
                    </div>
                    <div class="tbr_striped_item">
                        <div class="tbr_striped_label">
                            <span>Tgl Transaksi</span>
                        </div>
                        <div class="tbr_striped_value">
                            <span>{{ formatFromTo($ewalletTransaction->created_at, 'Y-m-d H:i:s', 'd M Y \j\a\m H:i') }}</span>
                        </div>
                    </div>
                    <div class="tbr_striped_item">
                        <div class="tbr_striped_label">
                            <span>Total Pembayaran</span>
                        </div>
                        <div class="tbr_striped_value">
                            <span>{{ rupiah($ewalletTransaction->total_amount) }}</span>
                        </div>
                    </div>
                    <div class="tbr_striped_item">
                        <div class="tbr_striped_label">
                            <span>Jenis Transaksi</span>
                        </div>
                        <div class="tbr_striped_value">
                            <span>{{ $ewalletTransaction->name }}</span>
                        </div>
                    </div>
                    <div class="tbr_striped_item">
                        <div class="tbr_striped_label">
                            <span>Metode</span>
                        </div>
                        <div class="tbr_striped_value">
                            <span>{{ $ewalletTransaction->payment_method }}</span>
                        </div>
                    </div>
                    <div class="tbr_striped_item">
                        <div class="tbr_striped_label">
                            <span>Penerima</span>
                        </div>
                        <div class="tbr_striped_value">
                            {{-- <span>{{ $ewalletTransaction->destination_bank }}</span> --}}
                            <span>BSI 7192852646 a.n Tabungan Pondok ROJA</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="tbr_col_info">
        <div class="card tbr_card">
            <div class="card-body p-4">
                <h5 class="mt-0">Info konfirmasi</h5>
                <p>Dikonfirmasi oleh {{ $latestStudentGrade->fullname }}</p>
                <div class="tbr_striped">
                    <div class="tbr_striped_item">
                        <div class="tbr_striped_label">
                            <span>ID E-Wallet</span>
                        </div>
                        <div class="tbr_striped_value">
                            <span>{{ $ewallet->unique_id }}</span>
                        </div>
                    </div>
                    <div class="tbr_striped_item">
                        <div class="tbr_striped_label">
                            <span>ID Transaksi</span>
                        </div>
                        <div class="tbr_striped_value">
                            <span>{{ $ewalletTransaction->code }}</span>
                        </div>
                    </div>
                    <div class="tbr_striped_item">
                        <div class="tbr_striped_label">
                            <span>Tgl Transfer</span>
                        </div>
                        <div class="tbr_striped_value">
                            <span>{{ formatFromTo($ewalletTransaction->payment_date, 'Y-m-d H:i:s', 'd M Y \j\a\m H:i') }}</span>
                        </div>
                    </div>
                    <div class="tbr_striped_item">
                        <div class="tbr_striped_label">
                            <span>Nominal</span>
                        </div>
                        <div class="tbr_striped_value">
                            <span>{{ rupiah($ewalletTransaction->total_amount) }}</span>
                        </div>
                    </div>
                    <div class="tbr_striped_item">
                        <div class="tbr_striped_label">
                            <span>Bank Tujuan</span>
                        </div>
                        <div class="tbr_striped_value">
                            {{-- <span>{{ $ewalletTransaction->destination_bank }}</span> --}}
                            <span>BSI 7192852646 a.n Tabungan Pondok ROJA</span>
                        </div>
                    </div>
                    <div class="tbr_striped_item">
                        <div class="tbr_striped_label">
                            <span>Keterangan</span>
                        </div>
                        <div class="tbr_striped_value">
                            <span>{{ $ewalletTransaction->payment_note }}</span>
                        </div>
                    </div>
                    @if ($ewalletTransaction->payment_attachment)
                        <div class="d-flex flex-column">
                            <img class="img-fluid shadow-sm m-4" src="{{ Storage::url($ewalletTransaction->payment_attachment) }}" alt="">
                            <div class="d-flex justify-content-center">
                                <div class="tbr_attachment_preview d-flex justify-content-center align-items-center ">
                                    <a href="{{ Storage::url($ewalletTransaction->payment_attachment) }}" target="_self" download="" data-toggle="tooltip" data-placement="top" title="" data-html="true" class="mr-2" data-original-title="Lihat bukti transfer dengan cara mendownload.">
                                        <img src="{{ asset('assets/svg/icons/preview_download.svg') }}" alt="Download">
                                    </a>
                                    <a href="{{ Storage::url($ewalletTransaction->payment_attachment) }}" target="_blank" data-toggle="tooltip" data-placement="top" title="" data-html="true" data-original-title="Lihat bukti transfer pada tab baru.">
                                        <img src="{{ asset('assets/svg/icons/preview_new_tab.svg') }}" alt="New Tab">
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    <div class="tbr_col_status">
        <div class="card tbr_card mb-4">
            <div class="card-body">
                <h5 class="mt-0">Status</h5>
                <p>Tentukan status transaksi</p>
                <form class="form-group" autocomplete="off">
                    <div class="custom-control custom-radio tbr_cr_status mb-2">
                        <input
                            type="radio"
                            name="status"
                            id="waiting"
                            class="custom-control-input"
                            value="waiting"
                            {{ $ewalletTransaction->status == 'waiting' ? 'checked disabled' : '' }}
                        >
                        <label
                            class="custom-control-label tbr_cr_label"
                            for="waiting"
                        >Menunggu</label>
                    </div>
                    <div class="custom-control custom-radio tbr_cr_status mb-2">
                        <input
                            type="radio"
                            name="status"
                            id="process"
                            class="custom-control-input"
                            value="process"
                            {{ $ewalletTransaction->status == 'process' ? 'checked disabled' : '' }}
                        >
                        <label
                            class="custom-control-label tbr_cr_label"
                            for="process"
                        >Diproses</label>
                    </div>
                    <div class="custom-control custom-radio tbr_cr_status mb-2">
                        <input
                            type="radio"
                            name="status"
                            id="valid"
                            class="custom-control-input"
                            value="valid"
                            {{ $ewalletTransaction->status == 'valid' ? 'checked disabled' : '' }}
                        >
                        <label
                            class="custom-control-label tbr_cr_label"
                            for="valid"
                        >Berhasil</label>
                    </div>
                    <div class="custom-control custom-radio tbr_cr_status mb-2">
                        <input
                            type="radio"
                            name="status"
                            id="invalid"
                            class="custom-control-input"
                            value="invalid"
                            {{ $ewalletTransaction->status == 'invalid' ? 'checked disabled' : '' }}
                        >
                        <label
                            class="custom-control-label tbr_cr_label"
                            for="invalid"
                        >Gagal</label>
                    </div>
                </form>
            </div>
        </div>
        <a class="btn tbr_btn tbr_btn-light-info" href="{{ route('ewallet.detail', ['ewallet' => $ewallet->id]) }}">Kembali</a>
    </div>
</div>
