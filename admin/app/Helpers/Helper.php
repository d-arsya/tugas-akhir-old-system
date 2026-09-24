<?php

use Carbon\Carbon;
use App\Models\Regency;
use App\Models\District;
use App\Models\Province;
use App\Models\SettingForm;
use Illuminate\Support\Str;
use App\Models\AcademicYear;
use App\Models\Grade;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

if (!function_exists('formatDate')) {
    /**
     * Custom format date
     *
     * @param string $date
     * @param string $format
     *
     * @return string
     */
    function formatDate($date, $format)
    {
        if (!$date) {
            return null;
        }

        try {
            return Carbon::parse($date)->translatedFormat($format);
        } catch (\Throwable $th) {
            return "";
        }
    }
}

if (!function_exists('formatFromTo')) {
    /**
     * Format date to time stamp
     *
     * @param string $date
     * @param string $format_from
     * @param string $format_to
     *
     * @return string
     */
    function formatFromTo($date, $format_from, $format_to)
    {
        if (!$date) {
            return null;
        }

        try {
            $date = Carbon::createFromLocaleFormat($format_from, config('app.locale'), $date)->translatedFormat($format_to);

            return $date;
        } catch (\Throwable $th) {
            return "";
        }
    }
}

if (!function_exists('getSettingForm')) {
    /**
     * Mengambil setting form berdasarkan id
     *
     * @param  mixed $setting_forms
     * @param  mixed $id
     *
     * @return object
     */
    function getSettingForm($setting_forms, $id)
    {
        return $setting_forms->where('id', $id)->first();
    }
}

if (!function_exists('approvalStatusExport')) {
    /**
     * Menerjemahkan status penerimaan di export pendaftar
     *
     * @param  string $status
     *
     * @return string
     */
    function approvalStatusExport($status)
    {
        if ($status == "reject") {
            return "Tidak Diterima";
        }

        if ($status == "approve") {
            return "Diterima";
        }

        return "Baru";
    }
}

if (!function_exists('sanitizeFileName')) {
    /**
     * Menghapus karakter yang menyebabkan error nama file
     *
     * @param  string $name
     *
     * @return string
     */
    function sanitizeFileName($name, $replacement = " ")
    {
        return preg_replace("/[^a-zA-Z0-9\_\-\.]/", $replacement, $name);
    }
}

if (!function_exists('getInputLabel')) {
    /**
     * Mengambil nama label input berdasarkan id
     *
     * @param  mixed $setting_forms
     * @param  mixed $id
     *
     * @return mixed
     */
    function getInputLabel($setting_forms, $id)
    {
        if (!$setting_forms->where('id', $id)->first()) {
            return false;
        }

        return $setting_forms->where('id', $id)->first()->custom_name ?? $setting_forms->where('id', $id)->first()->default;
    }
}

if (!function_exists('getInputStatus')) {
    /**
     * Mengambil status input berdasarkan id
     *
     * @param  mixed $setting_forms
     * @param  mixed $id
     *
     * @return mixed
     */
    function getInputStatus($setting_forms, $id)
    {
        if (!$setting_forms->where('id', $id)->first()) {
            return false;
        }

        return $setting_forms->where('id', $id)->first()->status;
    }
}

if (!function_exists('getGroupAllDisable')) {
    /**
     * Cek apakah semua input di hidden
     *
     * @param  mixed $setting_forms
     * @param  string $group
     * @param  array $except [id form yang di kecualikan]
     *
     * @return mixed
     */
    function getGroupAllDisable($setting_forms, string $group, array $except = [])
    {
        $settings = $setting_forms->where('group', $group)->whereNotIn('id', $except);

        foreach ($settings as $key => $setting) {
            if ($setting->status) {
                return false;
            }
        }

        return true;
    }
}

if (!function_exists('getSubGroupAllInvisible')) {
    /**
     * Cek apakah semua input di hidden
     *
     * @param  mixed $setting_forms
     * @param  string $sub_group
     * @param  array $except [id form yang di kecualikan]
     *
     * @return mixed
     */
    function getSubGroupAllInvisible($setting_forms, string $sub_group, array $except = [])
    {
        $settings = $setting_forms->where('sub_group', $sub_group)->whereNotIn('id', $except);

        foreach ($settings as $key => $setting) {
            if ($setting->status && $setting->visibility) {
                return false;
            }
        }

        return true;
    }
}

if (!function_exists('getProvinceName')) {
    /**
     * Mengambil nama provinsi
     *
     * @param  string $id
     *
     * @return string
     */
    function getProvinceName($id, $prefix = "Provinsi")
    {
        try {
            $province = Province::find($id);

            return $prefix . " " . $province->name;
        } catch (\Throwable $th) {
            return "";
        }
    }
}

if (!function_exists('getProvinceInvoiceName')) {
    /**
     * Mengambil nama provinsi
     *
     * @param  string $id
     *
     * @return string
     */
    function getProvinceInvoiceName($id, $prefix = "")
    {
        try {
            $province = Province::find($id);

            return $prefix . " " . $province->name;
        } catch (\Throwable $th) {
            return "";
        }
    }
}

if (!function_exists('getRegencyName')) {
    /**
     * Mengambil nama kabupaten
     *
     * @param  string $id
     *
     * @return string
     */
    function getRegencyName($id)
    {
        try {
            $regency = Regency::find($id);

            return $regency->name;
        } catch (\Throwable $th) {
            return "";
        }
    }
}

if (!function_exists('getDistrictName')) {
    /**
     * Mengambil nama kecamatan
     *
     * @param  string $id
     *
     * @return string
     */
    function getDistrictName($id, $prefix = "Kecamatan")
    {
        try {
            $district = District::find($id);

            return $prefix . " " . $district->name;
        } catch (\Throwable $th) {
            return "";
        }
    }
}

if (!function_exists('getDistrictInvoiceName')) {
    /**
     * Mengambil nama kecamatan
     *
     * @param  string $id
     *
     * @return string
     */
    function getDistrictInvoiceName($id, $prefix = "")
    {
        try {
            $district = District::find($id);

            return $prefix . " " . $district->name;
        } catch (\Throwable $th) {
            return "";
        }
    }
}

if (!function_exists('lineVisible')) {
    /**
     * Method lineVisible
     *
     * @param  mixed $setting_forms
     * @param  int $min_id
     * @param  int $max_id
     *
     * @return boolean
     */
    function lineVisible($setting_forms, int $min_id, int $max_id)
    {
        $data = [];
        for ($i = $min_id; $i <= $max_id; $i++) {
            $data[] = getInputStatus($setting_forms, $i);
        }

        if (in_array(1, $data)) {
            return true;
        }

        return false;
    }
}

if (!function_exists('formInfoText')) {
    /**
     * Menampilkan text required atau optional
     *
     * @param  mixed $setting_forms
     * @param  string $id
     *
     * @return string
     */
    function formInfoText($setting_forms, $id)
    {
        return getSettingForm($setting_forms, $id)->admin_required ? "required" : "optional";
    }
}

if (!function_exists('collapseRegistrantStatus')) {
    /**
     * Kondisional kolaps atau tidak di status pendaftar
     *
     * @param  mixed $registrant
     * @return bool
     */
    function collapseRegistrantStatus($registrant)
    {
        if ($registrant->registration_path == 'indent') {
            if ($registrant->indent_test == 'success') {
                return true;
            }

            if ($registrant->regular_test != null) {
                return true;
            }

            return false;
        }

        if ($registrant->regular_test != null) {
            return true;
        }

        return false;
    }
}

if (!function_exists('exportTitleRegistrant')) {
    /**
     * Kondisional judul untuk excel export pendaftar
     *
     * @param  mixed $approval_status
     * @return bool
     */
    function exportTitleRegistrant($approval_status)
    {
        if ($approval_status == 'wait') {
            return "HASIL EXPORT PENDAFTAR BARU";
        }

        if ($approval_status == 'approve') {
            return "HASIL EXPORT PENDAFTAR DITERIMA";
        }

        if ($approval_status == 'reject') {
            return "HASIL EXPORT PENDAFTAR TIDAK DITERIMA";
        }

        return "HASIL EXPORT SEMUA PENDAFTAR";
    }
}

if (!function_exists('templateLabel')) {
    /**
     * Fungsi pembantu untuk menampilkan label template import
     *
     * @param  mixed $setting_forms
     * @param  mixed $id
     * @return string
     */
    function templateLabel($setting_forms, $id, $limit = 15, $end = '...')
    {
        if (in_array($id, [30, 35, 52, 62])) { // Jika form memiliki label dan required yang terpisah
            $id = intval($id) - 1;
        }

        return Str::upper(getInputLabel($setting_forms, $id));
    }
}

if (!function_exists('templateColspan')) {
    /**
     * Menghitung panjang colspan pada template import
     *
     * @param  mixed $setting_forms
     * @param  string $group
     * @param  array $except
     * @return mixed
     */
    function templateColspan($setting_forms, string $group)
    {
        $colspan = 0;

        foreach ($setting_forms->where('status', 1)->where('group', $group)->whereNotIn('id', [22, 29, 31, 34, 36, 51, 53, 61]) as $index => $setting_form) {
            if (in_array($setting_form->id, [9, 23, 32])) {
                $colspan = $colspan + 2;
                continue;
            }

            if (in_array($setting_form->id, [21])) {
                $colspan = $colspan + 5;
                continue;
            }

            if (in_array($setting_form->id, [13, 52, 62])) {
                $colspan = $colspan + 8;
                continue;
            }

            $colspan++;
        }

        return $colspan;
    }
}

if (!function_exists('getReligionName')) {
    /**
     * Mengambil nama agama berdasarkan ID
     *
     * @param  mixed $religion_id
     * @return string
     */
    function getReligionName($religion_id)
    {
        switch ($religion_id) {
            case 1:
                return 'islam';
                break;

            case 2:
                return 'kristen';
                break;

            case 3:
                return 'katolik';
                break;

            case 4:
                return 'hindu';
                break;

            case 5:
                return 'buddha';
                break;

            case 6:
                return 'konghucu';
                break;

            default:
                return "";
                break;
        }
    }
}

if (!function_exists('getGenderName')) {
    /**
     * Mengambil nama gender berdasarkan ID
     *
     * @param  mixed $gender_id
     * @return string
     */
    function getGenderName($gender_id)
    {
        switch ($gender_id) {
            case 1:
                return 'male';
                break;

            case 2:
                return 'female';
                break;

            default:
                return "";
                break;
        }
    }
}

if (!function_exists('getNatioanlityName')) {
    /**
     * Mengambil kewarganergaraan berdasarkan ID
     *
     * @param  mixed $nationality_id
     * @return string
     */
    function getNatioanlityName($nationality_id)
    {
        switch ($nationality_id) {
            case 1:
                return 'wni';
                break;

            case 2:
                return 'wna';
                break;

            default:
                return "";
                break;
        }
    }
}

if (!function_exists('getLiveWithStatus')) {
    /**
     * Mengambil status tinggal bersama berdasarkan ID
     *
     * @param  mixed $live_with_id
     * @return string
     */
    function getLiveWithStatus($live_with_id)
    {
        switch ($live_with_id) {
            case 1:
                return 'parent';
                break;

            case 2:
                return 'guardian';
                break;

            default:
                return "";
                break;
        }
    }
}

if (!function_exists('getParentCondition')) {
    /**
     * Mengambil kondisi orang tua bersama berdasarkan ID
     *
     * @param  mixed $parent_condition_id
     * @return string
     */
    function getParentCondition($parent_condition_id)
    {
        switch ($parent_condition_id) {
            case 1:
                return 'father&mother';
                break;

            case 2:
                return 'fatherless';
                break;

            case 3:
                return 'motherless';
                break;

            case 4:
                return 'orphan';
                break;

            default:
                return "";
                break;
        }
    }
}

if (!function_exists('getChildStatus')) {
    /**
     * Mengambil status anak berdasarkan ID
     *
     * @param  mixed $child_status_id
     * @return string
     */
    function getChildStatus($child_status_id)
    {
        switch ($child_status_id) {
            case 1:
                return 'biological_child';
                break;

            case 2:
                return 'step_child';
                break;

            case 3:
                return 'adopted_child';
                break;

            default:
                return "";
                break;
        }
    }
}

if (!function_exists('getBloodType')) {
    /**
     * Mengambil golongan darah berdasarkan ID
     *
     * @param  mixed $blood_type_id
     * @return string
     */
    function getBloodType($blood_type_id)
    {
        switch ($blood_type_id) {
            case 1:
                return 'a';
                break;

            case 2:
                return 'ab';
                break;

            case 3:
                return 'b';
                break;

            case 4:
                return 'o';
                break;

            default:
                return "";
                break;
        }
    }
}

if (!function_exists('getVisualCondition')) {
    /**
     * Mengambil status penglihatan berdasarkan ID
     *
     * @param  mixed $visual_condition
     * @return string
     */
    function getVisualCondition($visual_condition)
    {
        switch ($visual_condition) {
            case 1:
                return 'normal';
                break;

            case 2:
                return 'abnormal';
                break;

            default:
                return "";
                break;
        }
    }
}

if (!function_exists('getImunizationStatus')) {
    /**
     * Mengambil status imunisasi berdasarkan ID
     *
     * @param  mixed $imunization_id
     * @return string
     */
    function getImunizationStatus($imunization_id)
    {
        switch ($imunization_id) {
            case 1:
                return 'complete';
                break;

            case 2:
                return 'incomplete';
                break;

            case 3:
                return 'not_at_all';
                break;

            default:
                return "";
                break;
        }
    }
}

if (!function_exists('getDiseaseStatus')) {
    /**
     * Mengambil status penyakit berdasarkan ID
     *
     * @param  mixed $disease_id
     * @return string
     */
    function getDiseaseStatus($disease_id)
    {
        switch ($disease_id) {
            case 1:
                return 'sembuh';
                break;

            case 2:
                return 'masa perawatan';
                break;

            case 3:
                return 'belum sembuh';
                break;

            default:
                return "";
                break;
        }
    }
}

if (!function_exists('getReadingStatus')) {
    /**
     * Mengambil status membaca berdasarkan ID
     *
     * @param  mixed $reading_id
     * @return string
     */
    function getReadingStatus($reading_id)
    {
        switch ($reading_id) {
            case 1:
                return 'jilid';
                break;

            case 2:
                return 'quran';
                break;

            default:
                return "";
                break;
        }
    }
}

if (!function_exists('getLastEducation')) {
    /**
     * Mengambil pendidikan berdasarkan ID
     *
     * @param  mixed $education_id
     * @return string
     */
    function getLastEducation($education_id)
    {
        switch ($education_id) {
            case 1:
                return 'tidak sekolah';
                break;

            case 2:
                return 'sd';
                break;

            case 3:
                return 'smp';
                break;

            case 4:
                return 'sma';
                break;

            case 5:
                return 'diploma';
                break;

            case 6:
                return 's1';
                break;

            case 7:
                return 's2';
                break;

            case 8:
                return 's3';
                break;

            default:
                return "";
                break;
        }
    }
}

if (!function_exists('getKbmStatus')) {
    /**
     * Mengambil status pembelajaran berdasarkan ID
     *
     * @param  mixed $kbm_id
     * @return string
     */
    function getKbmStatus($kbm_id)
    {
        switch ($kbm_id) {
            case 1:
                return 'pendaftaran';
                break;

            case 2:
                return 'santri lama';
                break;

            case 3:
                return 'mutasi';
                break;

            case 4:
                return 'naik kelas';
                break;

            case 5:
                return 'kenaikan kelas';
                break;

            case 6:
                return 'tinggal kelas';
                break;

            case 7:
                return 'keluar';
                break;

            case 8:
                return 'lulus';
                break;

            default:
                return "";
                break;
        }
    }

    /**
     * Memformat angka koma dua.
     *
     * @param  string $price
     * @return void
     */
    function formatNumberTwoComas($price)
    {
        if (!$price) {
            return 0;
        }

        return number_format($price, 0, ',', '.');
    }
}

if (!function_exists('getStudentAmount')) {
    /**
     * @param  object $account
     * @param  object $student
     * @return object
     */
    function getStudentAmount($student, $account)
    {
        try {
            $id = $account->academicYears()->where('academic_year_id', $student->academicYear->id)->first()->pivot->id;
            return \App\Models\StudentCost::where('stuco_term_id', $id)->get();
        } catch (\Throwable $th) {
            return new \App\Models\StudentCost();
        }
    }
}

if (!function_exists('getStudentPeriod')) {
    /**
     * @param  object $account
     * @param  object $student
     * @return object
     */
    function getStudentPeriod($student, $account)
    {
        $period = $account->academicYears()->where('academic_year_id', $student->academicYear->id)->first()->pivot->period;

        if ($period == 'once') {
            return "Sekali";
        } else if ($period == 'monthly') {
            return "Bulan";
        } else {
            return "Tahun";
        }
    }
}

if (!function_exists('rupiah')) {
    /**
     * @param  float $angka
     * @param  bool $prefix
     * @return string
     */
    function rupiah($angka, $prefix = true)
    {
        if (is_null($angka)) {
            return null;
        }

        if ($prefix) {
            $hasil_rupiah = "Rp " . number_format($angka, 0, ',', '.');
            return $hasil_rupiah;
        }

        $hasil_rupiah = number_format($angka, 0, ',', '.');
        return $hasil_rupiah;
    }
}

if (!function_exists('getPeriode')) {
    /**
     * @param  mixed $costTerm
     * @return string
     */
    function getPeriode($student, $account)
    {
        $costTerm = $account->academicYears()->where('academic_year_id', $student->academicYear->id)->first()->pivot;
        if ($costTerm->period == 'once') {
            return "Sekali";
        } else if ($costTerm->period == 'monthly') {
            $period = round($costTerm->time_span / 30.4167);
            return "$period bulan sekali";
        } else if ($costTerm->period == 'yearly') {
            $period = round($costTerm->time_span / 365);
            return "$period tahun sekali";
        }
        return "-";
    }
}

if (!function_exists('getAfterMonth')) {
    /**
     * @param  mixed $costTerm
     * @return string
     */
    function getAfterMonth($invoice)
    {
        return substr(substr($invoice, strpos($invoice, 'Bulan')), 5);
    }
}

if (!function_exists('getAcademicYearId')) {
    /**
     * Mengambil id tahun ajaran
     */
    function getAcademicYearId($year)
    {
        return AcademicYear::where('year', $year)->first()->id;
    }
}

if (!function_exists('getGradeId')) {
    /**
     * Mengambil id jenjang
     */
    function getGradeId($grade)
    {
        return Grade::where('label', $grade)->first()->id;
    }
}

if (!function_exists('storage_url')) {
    /**
     * Dynamically resolve file path to full public URL (supports local storage and S3 URLs)
     *
     * @param string|null $path
     * @param string|null $baseUrl Optional base URL prefix for cross-domain local storage
     * @return string
     */
    function storage_url(?string $path, ?string $baseUrl = null): string
    {
        if (empty($path)) {
            return '';
        }

        // If path is already a full S3 or HTTP/HTTPS URL, return as-is
        if (Str::startsWith($path, ['http://', 'https://'])) {
            return $path;
        }

        // Clean any leading 'storage/' or '/storage/' prefix
        $cleanPath = preg_replace('/^\/?storage\//', '', $path);
        $url = Storage::url($cleanPath);

        // Prepend cross-domain base URL if specified and URL is relative
        if ($baseUrl && !Str::startsWith($url, ['http://', 'https://'])) {
            return rtrim($baseUrl, '/') . '/' . ltrim($url, '/');
        }

        return $url;
    }
}

if (!function_exists('storage_file_path')) {
    /**
     * Dynamically resolve file path for PDF generation / local filesystem reads
     *
     * @param string|null $path
     * @return string
     */
    function storage_file_path(?string $path): string
    {
        if (empty($path)) {
            return '';
        }

        if (Str::startsWith($path, ['http://', 'https://'])) {
            return $path;
        }

        $cleanPath = preg_replace('/^\/?storage\//', '', $path);
        return storage_path('app/public/' . $cleanPath);
    }
}

if (!function_exists('admin_menu_url')) {
    /**
     * Resolve URL for sidebar menu item based on version condition (new vs legacy).
     *
     * @param string $key
     * @param array $extraParams
     * @return string
     */
    function admin_menu_url(string $key, array $extraParams = []): string
    {
        $item = config("admin_menu.items.{$key}");
        if (!$item) {
            return '#';
        }

        $condition = $item['condition'] ?? 'legacy';
        $newAppUrl = config('services.new_admin.app_url');

        if ($condition === 'new' && !empty($newAppUrl)) {
            $newPath = $item['new_path'] ?? '';
            return rtrim($newAppUrl, '/') . '/' . ltrim($newPath, '/');
        }

        $legacyRoute = $item['legacy_route'] ?? null;
        if ($legacyRoute) {
            $params = array_merge($item['legacy_params'] ?? [], $extraParams);
            return route($legacyRoute, $params);
        }

        return '#';
    }
}