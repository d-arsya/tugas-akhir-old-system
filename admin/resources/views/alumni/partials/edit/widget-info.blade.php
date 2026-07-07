<div class="card tbr_card mb-3 mb-lg-0">
    <div class="card-body">
        <div class="tbr_user_image">
            <img src="{{ $alumni->attach_photo ? Storage::url($alumni->attach_photo) : asset('assets/svg/etc/No-Photo.svg') }}" alt="{{ $alumni->fullname }}">
            @if ($alumni->registration_path == "reguler")
                <span class="tbr_label tbr_label-solid-secondary">{{ $alumni->registration_path }}</span>
            @elseif ($alumni->registration_path == "indent")
                <span class="tbr_label tbr_label-solid-primary">{{ $alumni->registration_path }}</span>
            @endif
        </div>

        <div class="tbr_block_info">
            <div>Nama</div>
            <div class="tbr_weight-italic">{{ $alumni->fullname }}</div>
        </div>
        <div class="tbr_block_info">
            <div>Awal Masuk</div>
            <div class="tbr_weight-italic">Tahun ajaran {{ $alumni->academicYear->year == "Archive" ? "dihapus" : $alumni->academicYear->year }}</div>
        </div>
        <div class="tbr_block_info">
            <div>Lulus Pada</div>
            <div class="tbr_weight-italic">{{ formatDate($alumni->graduate_year, 'd F Y \j\a\m H:i') }}</div>
        </div>
    </div>
</div>