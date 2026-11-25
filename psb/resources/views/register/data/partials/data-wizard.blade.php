@extends('layouts.app')
@section('content')
    <div class="container">
        <div class="row">
            <div class="col">
                <div class="card tbr_card">
                    <div class="card-header">
                        <div class="row">
                            <div class="col">
                                <ul class="tbr_wizard_label">
                                    <li class="tbr_active"><span>1</span></li>
                                    <li class="tbr_active"><span>2</span></li>
                                    <li><span>3</span></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="card-body pt-0">
                        <div class="tbr_wizard_title">
                            <h2 class="tbr_title">Formulir Pendaftaran Santri Baru Tahun Ajaran {{ session('academic_year')->year }}</h2>
                            <p class="m-0 tbr_text-grey tbr_weight-italic">
                                Jalur Pendaftaran : {{ session('academic_year')->type }}
                            </p>
                        </div>
                        <div class="tbr_wizard_content">
                            <ul class="tbr_subwizard_label @yield('improve-attachment')">
                                <li class="tbr_personal">
                                    <svg
                                        xmlns="http://www.w3.org/2000/svg"
                                        id="Layer_2"
                                        data-name="Layer 2"
                                        width="24"
                                        height="24"
                                        viewBox="0 0 24 24"
                                    >
                                        <g id="person">
                                            <rect
                                                id="Rectangle_2020"
                                                data-name="Rectangle 2020"
                                                width="24"
                                                height="24"
                                                fill="#abb4be"
                                                opacity="0"
                                            />
                                            <path
                                                id="Path_759"
                                                data-name="Path 759"
                                                d="M12,11A4,4,0,1,0,8,7,4,4,0,0,0,12,11Zm0-6a2,2,0,1,1-2,2A2,2,0,0,1,12,5Z"
                                                fill="#abb4be"
                                            />
                                            <path
                                                id="Path_760"
                                                data-name="Path 760"
                                                d="M12,13a7,7,0,0,0-7,7,1,1,0,0,0,2,0,5,5,0,0,1,10,0,1,1,0,0,0,2,0,7,7,0,0,0-7-7Z"
                                                fill="#abb4be"
                                            />
                                        </g>
                                    </svg>
                                    <span>Data Diri</span>
                                </li>
                                <li class="tbr_identity">
                                    <svg
                                        xmlns="http://www.w3.org/2000/svg"
                                        id="Layer_2"
                                        data-name="Layer 2"
                                        width="24"
                                        height="24"
                                        viewBox="0 0 24 24"
                                    >
                                        <g id="clipboard">
                                            <rect
                                                id="Rectangle_2021"
                                                data-name="Rectangle 2021"
                                                width="24"
                                                height="24"
                                                fill="#abb4be"
                                                opacity="0"
                                            />
                                            <path
                                                id="Path_761"
                                                data-name="Path 761"
                                                d="M18,5V4a2,2,0,0,0-2-2H8A2,2,0,0,0,6,4V5A3,3,0,0,0,3,8V19a3,3,0,0,0,3,3H18a3,3,0,0,0,3-3V8A3,3,0,0,0,18,5ZM8,4h8V8H8ZM19,19a1,1,0,0,1-1,1H6a1,1,0,0,1-1-1V8A1,1,0,0,1,6,7V8a2,2,0,0,0,2,2h8a2,2,0,0,0,2-2V7a1,1,0,0,1,1,1Z"
                                                fill="#abb4be"
                                            />
                                        </g>
                                    </svg>
                                    <span>Identitas</span>
                                </li>
                                <li class="tbr_family">
                                    <svg
                                        xmlns="http://www.w3.org/2000/svg"
                                        id="Layer_2"
                                        data-name="Layer 2"
                                        width="24"
                                        height="24"
                                        viewBox="0 0 24 24"
                                    >
                                        <g id="people">
                                            <rect
                                                id="Rectangle_2022"
                                                data-name="Rectangle 2022"
                                                width="24"
                                                height="24"
                                                fill="#abb4be"
                                                opacity="0"
                                            />
                                            <path
                                                id="Path_762"
                                                data-name="Path 762"
                                                d="M9,11A4,4,0,1,0,5,7,4,4,0,0,0,9,11ZM9,5A2,2,0,1,1,7,7,2,2,0,0,1,9,5Z"
                                                fill="#abb4be"
                                            />
                                            <path
                                                id="Path_763"
                                                data-name="Path 763"
                                                d="M17,13a3,3,0,1,0-3-3A3,3,0,0,0,17,13Zm0-4a1,1,0,1,1-1,1A1,1,0,0,1,17,9Z"
                                                fill="#abb4be"
                                            />
                                            <path
                                                id="Path_764"
                                                data-name="Path 764"
                                                d="M17,14a5,5,0,0,0-3.06,1.05A7,7,0,0,0,2,20a1,1,0,1,0,2,0,5,5,0,0,1,10,0,1,1,0,0,0,2,0,6.9,6.9,0,0,0-.86-3.35A3,3,0,0,1,20,19a1,1,0,1,0,2,0A5,5,0,0,0,17,14Z"
                                                fill="#abb4be"
                                            />
                                        </g>
                                    </svg>
                                    <span>Data Keluarga</span>
                                </li>
                                <li class="tbr_guardian">
                                    <svg
                                        xmlns="http://www.w3.org/2000/svg"
                                        id="Layer_2"
                                        data-name="Layer 2"
                                        width="24"
                                        height="24"
                                        viewBox="0 0 24 24"
                                    >
                                        <g id="edit">
                                            <rect
                                                id="Rectangle_2023"
                                                data-name="Rectangle 2023"
                                                width="24"
                                                height="24"
                                                fill="#abb4be"
                                                opacity="0"
                                            />
                                            <path
                                                id="Path_765"
                                                data-name="Path 765"
                                                d="M19.4,7.34,16.66,4.6A2,2,0,0,0,14,4.53l-9,9a2,2,0,0,0-.57,1.21L4,18.91A1,1,0,0,0,5,20h.09l4.17-.38a2,2,0,0,0,1.21-.57l9-9a1.92,1.92,0,0,0-.07-2.71ZM9.08,17.62l-3,.28.27-3L12,9.32l2.7,2.7ZM16,10.68,13.32,8l1.95-2L18,8.73Z"
                                                fill="#abb4be"
                                            />
                                        </g>
                                    </svg>
                                    <span>Data Wali</span>
                                </li>
                                <li class="tbr_attachment">
                                    <svg
                                        xmlns="http://www.w3.org/2000/svg"
                                        id="Layer_2"
                                        data-name="Layer 2"
                                        width="24"
                                        height="24"
                                        viewBox="0 0 24 24"
                                    >
                                        <g id="attach">
                                            <rect
                                                id="Rectangle_2055"
                                                data-name="Rectangle 2055"
                                                width="24"
                                                height="24"
                                                fill="#abb4be"
                                                opacity="0"
                                            />
                                            <path
                                                id="Path_767"
                                                data-name="Path 767"
                                                d="M9.29,21a6.23,6.23,0,0,1-4.43-1.88,6,6,0,0,1-.22-8.49L12,3.2A4.11,4.11,0,0,1,15,2a4.48,4.48,0,0,1,3.19,1.35,4.36,4.36,0,0,1,.15,6.13l-7.4,7.43a2.54,2.54,0,0,1-1.81.75,2.72,2.72,0,0,1-1.95-.82,2.68,2.68,0,0,1-.08-3.77l6.83-6.86A1,1,0,0,1,15.3,7.62L8.47,14.48a.68.68,0,0,0,.08.95.78.78,0,0,0,.53.23.56.56,0,0,0,.4-.16l7.39-7.43a2.36,2.36,0,0,0-.15-3.31,2.38,2.38,0,0,0-3.27-.15L6.06,12a4,4,0,0,0,.22,5.67,4.22,4.22,0,0,0,3,1.29,3.67,3.67,0,0,0,2.61-1.06l7.39-7.43a1,1,0,1,1,1.42,1.41l-7.39,7.43A5.65,5.65,0,0,1,9.29,21Z"
                                                fill="#abb4be"
                                            />
                                        </g>
                                    </svg>
                                    <span>Lampiran</span>
                                </li>
                            </ul>

                            {{-- Dynamic Form --}}
                            @yield('wizard-content')
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('blockfoot')
    <script>
        $("select").select2();
    </script>

    {{-- Subwizard Navigation Active --}}
    @yield('subwizard-nav')
@endsection
