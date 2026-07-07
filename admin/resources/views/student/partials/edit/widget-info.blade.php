<div class="card tbr_card mb-3 mb-lg-0">
    <div class="card-body">
        <div class="tbr_user_image">
            <img src="{{ $student_grade->attach_photo ? Storage::url($student_grade->attach_photo) : asset('assets/svg/etc/No-Photo.svg') }}" alt="{{ $student_grade->fullname }}">
            @if ($student_grade->registration_path == "reguler")
                <span class="tbr_label tbr_label-solid-secondary">{{ $student_grade->registration_path }}</span>
            @elseif ($student_grade->registration_path == "indent")
                <span class="tbr_label tbr_label-solid-primary">{{ $student_grade->registration_path }}</span>
            @endif
        </div>

        <div class="form-group">
            <label for="nis">NISP</label>
            <input
                type="number"
                name="nis"
                id="nis"
                class="form-control"
                autocomplete="off"
                spellcheck="false"
                min="1000000"
                max="9999999"
                value="{{ $student_grade->student->nis }}"
            >
        </div>
        <div class="tbr_block_info">
            <div>Email</div>
            <div class="tbr_weight-italic">{{ $student_grade->student->email ?? '-' }}</div>
        </div>
        <div class="tbr_block_info">
            <div>Mendaftar Pada</div>
            <div class="tbr_weight-italic">{{ formatDate($student_grade->created_at, 'd F Y \j\a\m H:i') }}</div>
        </div>
        <div class="tbr_block_info">
            <div>Sumber</div>
            <div class="tbr_weight-italic">{{ $student_grade->student->source ?? '-' }}</div>
        </div>
    </div>
</div>