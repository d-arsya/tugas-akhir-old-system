<div class="row justify-content-end mb-3">
    <div class="col-xl-5 col-lg-6 col-md-12">
        <div class="form-group mb-2">
            <div class="input-daterange input-group tbr_fix_ig">
                <span class="input-group-prepend p-0">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
                        <g id="Layer_2" data-name="Layer 2" opacity="0.5">
                            <g id="calendar">
                                <rect id="Rectangle_543" data-name="Rectangle 543" width="24" height="24" fill="#abb4be" opacity="0"/>
                                <path id="Path_101" data-name="Path 101" d="M18,4H17V3a1,1,0,0,0-2,0V4H9V3A1,1,0,0,0,7,3V4H6A3,3,0,0,0,3,7V19a3,3,0,0,0,3,3H18a3,3,0,0,0,3-3V7a3,3,0,0,0-3-3ZM6,6H7V7A1,1,0,0,0,9,7V6h6V7a1,1,0,0,0,2,0V6h1a1,1,0,0,1,1,1v4H5V7A1,1,0,0,1,6,6ZM18,20H6a1,1,0,0,1-1-1V13H19v6A1,1,0,0,1,18,20Z" fill="#abb4be"/>
                                <circle id="Ellipse_41" data-name="Ellipse 41" cx="1" cy="1" r="1" transform="translate(7 15)" fill="#abb4be"/>
                                <path id="Path_102" data-name="Path 102" d="M16,15H12a1,1,0,0,0,0,2h4a1,1,0,0,0,0-2Z" fill="#abb4be"/>
                            </g>
                        </g>
                    </svg>
                </span>
                <input
                    type="text"
                    name="date_start_rejected_data"
                    id="date_start_rejected_data"
                    class="form-control"
                    autocomplete="off"
                >
                <span class="tbr_ig_center">
                    Sampai
                </span>
                <input
                    type="text"
                    name="date_end_rejected_data"
                    id="date_end_rejected_data"
                    class="form-control tbr_last_input"
                    autocomplete="off"
                >
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-3">
        <div class="form-group mb-2">
            <select class="form-control" name="level_rejected_data" id="level_rejected_data" data-plugin-selectTwo>
                <option value="" title="Select" selected>Semua Jenjang</option>
                @foreach ($levels as $level)
                    <option value="{{ strtolower($level->name) }}">{{ $level->name }}</option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="col-xl-3 col-md-3">
        <div class="form-group mb-2">
            <select class="form-control" name="registration_path_rejected_data" id="registration_path_rejected_data" data-plugin-selectTwo>
                <option value="" title="Select" selected>Semua Jalur</option>
                <option value="reguler">Regular</option>
                <option value="indent">Indent</option>
            </select>
        </div>
    </div>
</div>

<table class="table tbr_table table-hover" data-plugin-options='{"searchPlaceholder": "Search"}' style="min-width: 1300px;" id="reject-registrant-table">
    <thead>
        <tr>
            <th>No</th>
            <th>No. Pendaftar</th>
            <th>{{ Str::limit(getInputLabel($setting_forms, 1), 20, ' ...') }}</th>
            <th>{{ getInputLabel($setting_forms, 19) }}</th>
            <th>Jenjang</th>
            <th>Tanggal Daftar</th>
            <th>Jalur</th>
            <th>Diubah Pada</th>
            <th>Actions</th>
        </tr>
    </thead>
</table>