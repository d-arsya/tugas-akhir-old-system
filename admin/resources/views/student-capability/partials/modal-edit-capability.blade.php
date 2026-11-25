{{-- Modal --}}
@foreach ($student_cost_terms as $index => $student_cost_term)
<div
    id="add-amount-{{ $index }}"
    data-index="{{ $index }}"
    abindex="-1"
    role="dialog"
    @if($student_cost_term->type == 'maximum')
    class="zoom-anim-dialog modal-block modal-block-lg mfp-hide tbr_custom_modal tbr_modal_zoom_anim tbr_edit_modal"
    @else
    class="zoom-anim-dialog modal-block modal-block-sm mfp-hide tbr_custom_modal tbr_modal_zoom_anim tbr_edit_modal"
    @endif
    data-modal-type="{{ $student_cost_term->type }}"
>
    <input
        type="hidden"
        name="account_id[]"
        value="{{ $student_cost_term->accountancy->id }}"
    >
    <input type="hidden" name="position[]" id="position" value="{{ $index }}">
    <div class="tbr_modal_content">
        <section class="card">
            <header class="card-header">
                <h2 class="card-title">Edit item kesanggupan</h2>
                <span class="text-right">{{ $student_cost_term->accountancy->name }}</span>
            </header>
            <div class="card-body">
                @if ($student_cost_term->type == 'maximum')
                <div class="form-group mb-1">
                    <label class="control-label text-lg-right d-flex m-0" for="amount_{{ $index }}">
                        <span class="font-weight-bold mr-2">{{ $student_cost_term->accountancy->name }}</span> ({{ $student_cost_term->translate_period }})
                    </label>
                    <div class="d-flex justify-content-between my-2">
                        <span>Rp 0</span>
                        <span>{{ rupiah($student_cost_term->studentCosts()->first()->amount) }}</span>
                    </div>
                    <div class="tbr_max_amount_range">
                        <input
                            type="range"
                            class="range form-control-range"
                            min="0"
                            name="amount[]"
                            step="{{ $student_cost_term->studentCosts()->first()->amount > 5000 ? 5000 : $student_cost_term->studentCosts()->first()->amount }}"
                            id="amount_{{ $index }}"
                            max="{{ $student_cost_term->studentCosts()->first()->amount }}"
                            value="{{ $student_cost_term->studentCosts()->first()->amount }}"
                        >
                        <div class="track">
                            <div class="track-inner"></div>
                        </div>
                        <div class="thumb"></div>
                    </div>
                    <div class="mt-3">
                        <span>Nilai yang disanggupi: </span>
                        <span class="rangeval font-weight-bold">{{ rupiah($student_cost_term->studentCosts()->first()->amount) }}</span>
                    </div>
                </div>
                @elseif ($student_cost_term->type == 'option')
                <div class="form-group">
                    <label class="control-label text-lg-right font-weight-bold m-0" for="amount_{{ $index }}">
                        {{ $student_cost_term->accountancy->name }} ({{ $student_cost_term->translate_period }})
                    </label>
                    <p class="tbr_text-grey">Pilih salah satu opsi biaya sesuai dengan kesanggupan santri dalam membayar</p>
                    <input
                        type="hidden"
                        name="amount[{{ $index }}]"
                        value=""
                    >
                    @foreach ($student_cost_term->studentCosts as $jindex => $student_cost)
                    <hr class="solid my-2">
                    <div class="custom-control custom-radio mt-2">
                        <input
                            type="radio"
                            name="amount[{{ $index }}]"
                            id="amount_{{ $index }}_{{ $jindex }}"
                            class="custom-control-input"
                            value="{{ $student_cost->amount }}"
                        >
                        <label class="custom-control-label" for="amount_{{ $index }}_{{ $jindex }}">{{ rupiah($student_cost->amount) }}</label>
                    </div>
                    @if ($loop->last)
                    <hr class="solid my-2">
                    @endif
                    @endforeach
                </div>
                @endif
            </div>
            <footer class="card-footer">
                <div class="text-right">
                    <button type="button" anim="ripple" class="btn tbr_btn tbr_btn-light d-inline-flex tbr_dismiss_amount mr-2">
                        Batal
                    </button>
                    <button type="button" anim="ripple" class="btn tbr_btn tbr_btn-primary d-inline-flex tbr_save_amount">
                        <span class="tbr_btn_text">Simpan</span>
                    </button>
                </div>
            </footer>
        </section>
    </div>
</div>
@endforeach