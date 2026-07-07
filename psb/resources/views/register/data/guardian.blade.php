@extends('register.data.partials.data-wizard')
@section('title')
    Wali
@endsection
@section('wizard-content')
    <form
        action="{{ route('register.data.validateGuardianData') }}"
        method="POST"
        class="main-form"
        data-session-url="{{ route('register.data.saveGuardianDataToSession') }}"
        data-redirect="{{ route('register.data.attachment') }}"
        autocomplete="off"
    >
        @csrf
        <div class="row no-gutters justify-content-center">
            <div class="col-xl-9 col-lg-9 col-md-10 col-sm-12 col-12">
                <div class="accordion tbr_adv_accordion" id="accordionDisease">
                    @if (!in_array('A', $alphabet))
                        <div class="alert tbr_alert-danger text-center mb-0" role="alert">
                            Kami belum membutuhkan data dibagian atau bidang ini. Silakan abaikan dan klik tombol selanjutnya.
                        </div>
                    @endif
                    {{-- Guardian A --}}
                    @if (isset($guardianDataError) && $guardianDataError)
                        <div class="alert tbr_alert-danger" role="alert">
                            Ada beberapa form yang belum kamu isi. Silakan cek kembali dan pastikan data yang diinputkan sudah benar.
                        </div>
                    @endif
                    @if (!getSubGroupAllInvisible($settings, 'identitas wali', [53]))
                        <div class="card">
                            <div class="card-header" id="heading-A">
                                <button class="btn btn-link btn-block text-left" type="button" data-toggle="collapse" data-target="#collapse-A" aria-expanded="true" aria-controls="collapse-A">
                                    <div class="tbr_label">
                                        <span>{{ $alphabet[0] }}</span>
                                    </div>
                                    <div class="tbr_title">
                                        {{ getInputLabel($settings, 53) }}
                                    </div>
                                    <div class="tbr_accordion_icon"></div>
                                </button>
                            </div>
                            <div id="collapse-A" class="collapse show" aria-labelledby="heading-A" data-parent="#accordionDisease">
                                <div class="card-body pb-4">
                                    @include('register.data.partials.guardian-A')
                                    {{-- <div class="alert tbr_alert-danger mb-1" role="alert">
                                        Kami belum membutuhkan data dibagian atau bidang ini. Silakan abaikan dan klik tombol selanjutnya.
                                    </div> --}}
                                </div>
                            </div>
                        </div>
                    @endif

                    {{-- Guardian B --}}
                    @if (isset($guardianAddressError) && $guardianAddressError)
                        <div class="alert tbr_alert-danger" role="alert">
                            Ada beberapa form yang belum kamu isi. Silakan cek kembali dan pastikan data yang diinputkan sudah benar.
                        </div>
                    @endif
                    @if (getInputVisibility($settings, 62))
                        <div class="card">
                            <div class="card-header" id="heading-B">
                                <button class="btn btn-link btn-block text-left" type="button" data-toggle="collapse" data-target="#collapse-B" aria-expanded="{{ $alphabet[1] == 'A' ? 'true' : 'false' }}" aria-controls="collapse-B">
                                    <div class="tbr_label">
                                        <span>{{ $alphabet[1] }}</span>
                                    </div>
                                    <div class="tbr_title">
                                        {{ getInputLabel($settings, 61) }}
                                    </div>
                                    <div class="tbr_accordion_icon"></div>
                                </button>
                            </div>
                            <div id="collapse-B" class="{{ $alphabet[1] == 'A' ? 'collapse show' : 'collapse' }}" aria-labelledby="heading-B" data-parent="#accordionDisease">
                                <div class="card-body pb-1">
                                    @include('register.data.partials.guardian-B')
                                    {{-- <div class="alert tbr_alert-danger mb-3" role="alert">
                                        Kami belum membutuhkan data dibagian atau bidang ini. Silakan abaikan dan klik tombol selanjutnya.
                                    </div> --}}
                                </div>
                            </div>
                        </div>
                    @endif
                </div>

                <div class="tbr_wizard_action d-flex justify-content-between pt-4">
                    <a href="{{ route('register.data.family') }}" anim="ripple" class="btn tbr_btn tbr_btn-light-warning tbr_btn-lg tbr_icon-left d-inline-flex">
                        <svg class="mr-0 mr-md-2" xmlns="http://www.w3.org/2000/svg" width="8" height="14.018" viewBox="0 0 8 14.018">
                            <path id="Path_350" data-name="Path 350" d="M1.707.293A1,1,0,1,0,.293,1.707l6,6a1,1,0,0,0,1.383.03l6-5.5A1,1,0,1,0,12.325.763L7.03,5.616Z" transform="translate(8) rotate(90)" fill="#ffa800"/>
                        </svg>
                        <span class="d-none d-md-block">Sebelumnya</span>
                    </a>
                    <button type="submit" anim="ripple" class="btn tbr_btn tbr_btn-warning tbr_btn-lg tbr_icon-right d-inline-flex">
                        <div class="tbr_btn_text">
                            Selanjutnya
                            <svg xmlns="http://www.w3.org/2000/svg" width="8" height="14" viewBox="0 0 8 14">
                                <path id="Path_350" data-name="Path 350" d="M6.707,15.707a1,1,0,0,1-1.414-1.414l6-6a1,1,0,0,1,1.383-.03l6,5.5a1,1,0,1,1-1.351,1.474L12.03,10.384Z" transform="translate(16 -5) rotate(90)" fill="#fff"/>
                            </svg>
                        </div>
                    </button>
                </div>
            </div>
        </div>
    </form>
@endsection
@section('subwizard-nav')
    <script src="{{ asset('assets/js/register/save-data-to-session.js') }}"></script>
    <script src="{{ asset('assets/js/register/submit-data.js') }}"></script>
    <script src="{{ asset('assets/js/dynamic-province.js') }}"></script>
    <script src="{{ asset('assets/js/dynamic-regency.js') }}"></script>
    <script>
        initProvince('#guardian_province_id', '#guardian_regency_id', '#guardian_district_id');
        initRegency('#guardian_regency_id', '#guardian_district_id');

        $(".tbr_personal, .tbr_identity, .tbr_family, .tbr_guardian").addClass('tbr_active');
    </script>
@endsection