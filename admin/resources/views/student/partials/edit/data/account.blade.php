<div class="form-group">
    <label class="control-label text-lg-right d-flex m-0" for="email">
        Email
        <span class="help-block ml-2">required</span>
    </label>
    <input
        type="text"
        name="email"
        id="email"
        class="form-control @error('email') is-invalid @enderror"
        autocomplete="off"
        spellcheck="false"
        value="{{ $student_grade->student->email }}"
    >
    @error('email')
        <span class="invalid-feedback" role="alert">
            {{ $message }}
        </span>
    @enderror
</div>

<div class="form-group">
    <label class="control-label text-lg-right d-flex m-0" for="password">
        Password
        <span class="help-block ml-2">optional</span>
    </label>
    <input
        type="password"
        name="password"
        id="password"
        class="form-control @error('password') is-invalid @enderror"
        autocomplete="off"
        spellcheck="false"
    >
    @error('password')
        <span class="invalid-feedback" role="alert">
            {{ $message }}
        </span>
    @enderror
    <span class="help-block tbr_text-grey">
        Kosongkan jika tidak ingin mengganti password santri.
        Password harus mengandung minimal 8 karakter yang unik.
    </span>
</div>

<div class="form-group">
    <label class="control-label text-lg-right d-flex m-0" for="password_confirmation">
        Konfirmasi Password
        <span class="help-block ml-2">optional</span>
    </label>
    <input
        type="password"
        name="password_confirmation"
        id="password_confirmation"
        class="form-control @error('password_confirmation') is-invalid @enderror"
        autocomplete="off"
        spellcheck="false"
    >
    @error('password_confirmation')
        <span class="invalid-feedback" role="alert">
            {{ $message }}
        </span>
    @enderror
    <span class="help-block tbr_text-grey">
        Kosongkan jika tidak ingin mengganti password santri.
    </span>
</div>

<h4 class="tbr_card_title mt-4">Status</h4>
<p class="tbr_text-grey">
    Jika terjadi masalah pada santri. Misalnya dipulangkan dari pondok atau  mengundurkan diri.
</p>

<div class="custom-control custom-radio custom-control-inline mb-2">
    <input
        type="radio"
        name="is_blocked"
        id="active"
        class="custom-control-input"
        value="0"
        {{ $student_grade->student->is_blocked == 0 ? 'checked' : '' }}
    >
    <label class="custom-control-label" for="active">Active</label>
</div>
<div class="custom-control custom-radio custom-control-inline">
    <input
        type="radio"
        name="is_blocked"
        id="deactive"
        class="custom-control-input"
        value="1"
        {{ $student_grade->student->is_blocked == 1 ? 'checked' : '' }}
    >
    <label class="custom-control-label" for="deactive">Deactive</label>
</div>
@error('blocked')
    <span class="invalid-feedback" role="alert">
        {{ $message }}
    </span>
@enderror