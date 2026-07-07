@if ($student_grade->kbm_note == 'keluar')
    <div class="card tbr_card">
        <div class="card-body">
            <div class="form-group">
                <label class="control-label text-lg-right d-flex m-0" for="dropout_note">
                    Catatan Keluar
                    <span class="help-block ml-2">optional</span>
                </label>
                <textarea
                    name="dropout_note"
                    id="dropout_note"
                    class="form-control"
                    spellcheck="false"
                    autocomplete="off"
                    placeholder="Silakan tulis alasan kenapa dia dikeluarkan"
                    rows="6"
                >{{ $student_grade->dropout_note }}</textarea>
            </div>
        </div>
    </div>
@endif