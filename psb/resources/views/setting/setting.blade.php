@extends('layouts.app')
@section('title')
    Pengaturan
@endsection
@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-8 col-lg-8 col-md-10 col-sm-12 col-12">
                <ul class="nav nav-tabs tbr_tabs" id="myTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <a class="nav-link active" id="profile-tab" data-toggle="tab" href="#profile" role="tab" aria-controls="profile" aria-selected="true">
                            <div class="d-flex align-items-center">
                                <svg xmlns="http://www.w3.org/2000/svg" id="Group_6517" data-name="Group 6517" width="24" height="24" viewBox="0 0 24 24">
                                    <rect id="Rectangle_2835" data-name="Rectangle 2835" width="24" height="24" fill="none"/>
                                    <path id="Path_988" data-name="Path 988" d="M8,3v.5A1.5,1.5,0,0,0,9.5,5h5A1.5,1.5,0,0,0,16,3.5V3h2a2,2,0,0,1,2,2V21a2,2,0,0,1-2,2H6a2,2,0,0,1-2-2V5A2,2,0,0,1,6,3Z" fill="#e4007e" fill-rule="evenodd" opacity="0.3"/>
                                    <path id="Path_989" data-name="Path 989" d="M11,2a1,1,0,0,1,2,0h1.5a.5.5,0,0,1,.5.5v1a.5.5,0,0,1-.5.5h-5A.5.5,0,0,1,9,3.5v-1A.5.5,0,0,1,9.5,2Z" fill="#e4007e" fill-rule="evenodd"/>
                                    <rect id="Rectangle_2836" data-name="Rectangle 2836" width="5" height="2" rx="1" transform="translate(7 10)" fill="#e4007e" opacity="0.3"/>
                                    <rect id="Rectangle_2837" data-name="Rectangle 2837" width="9" height="2" rx="1" transform="translate(7 14)" fill="#e4007e" opacity="0.3"/>
                                </svg>
                                <span class="mt-1 mx-2 tbr_weight-semi-bold">Profil</span>
                            </div>
                        </a>
                    </li>
                    <li class="nav-item" role="presentation">
                        <a class="nav-link" id="account-tab" data-toggle="tab" href="#account" role="tab" aria-controls="account" aria-selected="false">
                            <div class="d-flex align-items-center">
                                <svg xmlns="http://www.w3.org/2000/svg" id="Group_6516" data-name="Group 6516" width="24" height="24" viewBox="0 0 24 24">
                                    <path id="Path_985" data-name="Path 985" d="M0,0H24V24H0Z" fill="none" fill-rule="evenodd"/>
                                    <path id="Path_986" data-name="Path 986" d="M12,11a4,4,0,1,1,4-4A4,4,0,0,1,12,11Z" fill="#8dc31e" opacity="0.3"/>
                                    <path id="Path_987" data-name="Path 987" d="M3,20.2c.388-4.773,4.261-7.2,8.983-7.2C16.771,13,20.7,15.293,21,20.2a.687.687,0,0,1-.751.8H3.727A1.107,1.107,0,0,1,3,20.2Z" fill="#8dc31e"/>
                                </svg>
                                <span class="mt-1 mx-2 tbr_weight-semi-bold">Akun</span>
                            </div>
                        </a>
                    </li>
                    <li class="nav-item" role="presentation">
                        <a class="nav-link" id="security-tab" data-toggle="tab" href="#security" role="tab" aria-controls="security" aria-selected="false">
                            <div class="d-flex align-items-center">
                                <svg xmlns="http://www.w3.org/2000/svg" id="Group_6518" data-name="Group 6518" width="24" height="24" viewBox="0 0 24 24">
                                    <rect id="Rectangle_2838" data-name="Rectangle 2838" width="24" height="24" fill="none"/>
                                    <path id="Path_990" data-name="Path 990" d="M4,4l7.631-1.431a2,2,0,0,1,.737,0L20,4v9.283A8.511,8.511,0,0,1,16,20.5l-3.47,2.169a1,1,0,0,1-1.06,0L8,20.5a8.511,8.511,0,0,1-4-7.217Z" fill="#ffa800" fill-rule="evenodd" opacity="0.3"/>
                                    <path id="Path_991" data-name="Path 991" d="M14.5,11a1,1,0,0,1,1,1v3a1,1,0,0,1-1,1h-5a1,1,0,0,1-1-1V12a1,1,0,0,1,1-1v-.5a2.5,2.5,0,0,1,5,0ZM12,9a1.5,1.5,0,0,0-1.5,1.5V11h3v-.5A1.5,1.5,0,0,0,12,9Z" fill="#ffa800" fill-rule="evenodd"/>
                                </svg>
                                <span class="mt-1 mx-2 tbr_weight-semi-bold">Keamanan</span>
                            </div>
                        </a>
                    </li>
                </ul>
                <div class="tab-content tbr_tab_content" id="myTabContent">
                    <div class="tab-pane fade show active" id="profile" role="tabpanel" aria-labelledby="profile-tab">
                        @include('setting.my-profile')
                    </div>
                    <div class="tab-pane fade" id="account" role="tabpanel" aria-labelledby="account-tab">
                        @include('setting.setting-account')
                    </div>
                    <div class="tab-pane fade" id="security" role="tabpanel" aria-labelledby="security-tab">
                        @include('setting.twofactor-enable')
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('blockfoot')
    <script src="{{ asset('assets/js/setting-ajax.js') }}"></script>
    <script>
        $('.tbr_setting').addClass('active');

        initAjax('main_form');
        initAjax('secondary_form');
        initAjax('tertiary_form');
    </script>
    <script>
        $(document).on("click", ".browse", function() {
        var file = $(this).parents().find(".foto_profil");
        file.trigger("click");
        });
        $('input[type="file"]').change(function(e) {
        var fileName = e.target.files[0].name;
        $("#foto_profil").val(fileName);

        var reader = new FileReader();
        reader.onload = function(e) {
            // get loaded data and render thumbnail.
            document.getElementById("preview").src = e.target.result;
        };
        // read the image file as a data URL.
        reader.readAsDataURL(this.files[0]);
        });
    </script>
@endsection