<div id="modalImport" class="zoom-anim-dialog modal-block mfp-hide tbr_custom_modal tbr_modal_zoom_anim tbr_modal_confirm tbr_modal_import">
    <form action="{{ route('student.selectGrade', request()->route('academic_year')) }}" method="POST" id="select-grade-form">
        @csrf
        <section class="card">
            <div class="card-body">
                <form action="" method="">
                    <div class="tbr_confirm_contents text-center">
                        <div class="tbr_confirm_title pt-2">
                            Import Santri
                        </div>
                        Silakan pilih kelas dan subkelas terlebih dahulu.
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group mb-2">
                                {{--
                                    Inisiasi select2 tidak pakai bawaan theme (porto).
                                    Di inisiasi sendiri pada file grade.
                                    Ada masalah z-index ketika pakai bawaan theme (porto).
                                --}}
                                <select
                                    name="grade"
                                    id="grade"
                                    class="form-control form-control tbr_select2_on_modal"
                                >
                                    <option value="" title="Select" disabled selected>Kelas</option>
                                    @foreach ($grades as $grade)
                                        <option value="{{ $grade->label }}">{{ $grade->label }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-2">
                                <select
                                    name="sub_grade"
                                    id="sub_grade"
                                    class="form-control form-control tbr_select2_on_modal"
                                >
                                    <option value="" title="Select" disabled selected>Subkelas</option>
                                    <option value="undefined">Undefined</option>
                                    @foreach ($sub_grades as $sub_grade)
                                        <option value="{{ $sub_grade->label }}">{{ $sub_grade->label }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="tbr_confirm_actions text-center mt-3 pb-2">
                        <button type="button" anim="ripple" class="btn tbr_btn tbr_btn-light modal-dismiss d-inline-flex mr-2">
                            Batal
                        </button>
                        <button type="submit" anim="ripple" class="btn tbr_btn tbr_btn-primary d-inline-flex">
                            <span class="tbr_btn_text">Selanjutnya</span>
                        </button>
                    </div>
                </form>
            </div>
        </section>
    </form>
</div>