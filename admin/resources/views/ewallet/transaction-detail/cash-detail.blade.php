<div class="tbr_custom_row justify-content-center">
    <div class="tbr_col_info w-50 mx-0">
        <div class="card tbr_card">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between">
                    <div>
                        <h5 class="mt-0">Info transaksi</h5>
                        <p>Dibuat oleh {{ $ewalletTransaction->payment_on_behalf_of }}</p>
                    </div>
                    <div>
                        <div class="d-flex justify-content-between align-items-center">
                            <h6 class="my-auto mr-2">Status</h6>
                            {!! $ewalletStatus !!}
                        </div>
                    </div>
                </div>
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
                        @if($ewalletTransaction->type == 'income')
                            <div class="tbr_striped_label">
                                <span>Penerima</span>
                            </div>
                            <div class="tbr_striped_value">
                                <span>{{ $ewalletTransaction->payment_on_behalf_of }}</span>
                            </div>
                        @elseif($ewalletTransaction->type == 'expense')
                            <div class="tbr_striped_label">
                                <span>Penerima</span>
                            </div>
                            <div class="tbr_striped_value">
                                <span>{{ $ewalletTransaction->ewallet->ewalletable_type == 'App\Models\Student' ? 
                                ($ewalletTransaction->ewallet->ewalletable->studentGrades()->firstwhere('grade_status', 'active')->fullname
                                ?? $ewalletTransaction->ewallet->ewallet_user_name)
                                : $ewalletTransaction->ewallet->ewalletable->name }}</span>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
            <a href="{{ route('ewallet.detail', $ewalletTransaction->ewallet->id) }}" anim="ripple" class="btn tbr_btn tbr_btn-light-info w-100 mt-4" data-dismiss="modal">Kembali</a>
        </div>
    </div>
</div>
