<div class="card tbr_card mb-3 mb-lg-0">
    <div class="card-body">
        <div class="tbr_user_image">
            <img src="{{ $registrant->attach_photo ? Storage::url($registrant->attach_photo) : asset('assets/svg/etc/No-Photo.svg') }}" alt="{{ $registrant->fullname }}">
            @if ($registrant->registration_path == "reguler")
                <span class="tbr_label tbr_label-solid-secondary">{{ $registrant->registration_path }}</span>
            @elseif ($registrant->registration_path == "indent")
                <span class="tbr_label tbr_label-solid-primary">{{ $registrant->registration_path }}</span>
            @endif
        </div>

        <div class="tbr_block_info">
            <div>Nomor Pendaftar</div>
            <div class="tbr_weight-italic">{{ $registrant->registrant_id }}</div>
        </div>
        <div class="tbr_block_info">
            <div>Email</div>
            <div class="tbr_weight-italic">{{ $registrant->email ?? '-' }}</div>
        </div>
        <div class="tbr_block_info">
            <div>Mendaftar Pada</div>
            <div class="tbr_weight-italic">{{ formatDate($registrant->created_at, 'd F Y \j\a\m H:i') }}</div>
        </div>
        <div class="tbr_block_info">
            <div>Jalur Pendaftaran</div>
            <div class="tbr_weight-italic">{{ $registrant->registration_path }}</div>
        </div>
    </div>
</div>