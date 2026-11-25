<?php

namespace App\Imports;

use App\Models\Alumni;
use Maatwebsite\Excel\Row;
use App\Models\SettingForm;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use App\Models\DiseaseHistory;
use App\Rules\ImportGraduationYear;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\OnEachRow;
use Maatwebsite\Excel\Events\AfterImport;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use App\Traits\Imports\ReusableColumnData;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\BeforeImport;
use App\Http\Traits\Requests\PersonalRequest;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\SkipsFailures;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\WithBatchInserts;

class AlumniImport implements ToModel, WithValidation, WithHeadingRow, WithEvents, SkipsOnFailure, WithBatchInserts
{
    use PersonalRequest, ReusableColumnData, SkipsFailures;

    /**
     * Jumlah baris
     *
     * @var int
     */
    public $rows = 0;

    /**
     * Tahun kelulusan
     *
     * @var mixed
     */
    protected $graduation_year;

    /**
     * Setting form data
     *
     * @var mixed
     */
    protected $setting_forms;

    /**
     * ID Alumni
     *
     * @var int
     */
    protected $alumni_id = 0;

    /**
     * Data riwayat penyakit
     *
     * @var array
     */
    protected $disease_historeis = [];

    /**
     * __construct
     *
     * @param  mixed $graduation_year
     * @return void
     */
    public function __construct($graduation_year)
    {
        $this->graduation_year = $graduation_year;
        $this->setting_forms = SettingForm::all();
    }

    /**
     * @param array $row
     *
     * @return Model|Model[]|null
     */
    public function model(array $row)
    {
        if ($this->alumni_id == 0) {
            $this->alumni_id = Alumni::latest()->first()->id + 1;
        }

        $this->alumni_id++;

        $diseases = explode('.', $row[Str::slug(getinputlabel($this->setting_forms, 28), '_')]);

        foreach (Arr::wrap($diseases) as $index => $disease) {
            if (empty($disease)) {
                continue;
            }

            $disease = explode(',', $disease);

            $this->disease_historeis[] = [
                'society' => 'alumni',
                'society_id' => $this->alumni_id,
                'disease_name' => array_key_exists(0, $disease) ? $disease[0] : null,
                'disease_status' => array_key_exists(1, $disease) ? $disease[1] : null
            ];
        }

        return new Alumni(
            array_merge(
                ['nis' => $row['nomor_induk_pondok']],
                ['level_id' => $row['jenjang']],
                ['major_name' => $row['jurusan']],
                ['academic_year' => $row['tahun_ajaran']],
                ['graduate_year' => Date::excelToDateTimeObject($row['tanggal_lulus'])->format('Y-m-d H:i:s')],
                ['alumni_talent' => $row['minat_bakat_yang_dimiliki']],
                ['advanced_study' => $row['studi_lanjutan_atau_jurusan']],
                ['profession' => $row['profesi_atau_aktivitas_kegiatan']],
                ['marriage_status' => $row['status_menikah']],
                ['alumni_phone' => $row['nomor_telepon_alumni']],
                ['alumni_email' => $row['email_alumni']],
                ['alumni_province_id' => $row['provinsi_alumni']],
                ['alumni_regency_id' => $row['kabupaten_alumni']],
                ['alumni_district_id' => $row['kecamatan_alumni']],
                ['alumni_village' => $row['kelurahan_alumni']],
                ['alumni_sub_village' => $row['dusun_alumni']],
                ['alumni_rt' => $row['rt_alumni']],
                ['alumni_rw' => $row['rw_alumni']],
                ['alumni_street' => $row['jalan_alumni']],
                $this->column($this->setting_forms, $row)
            )
        );

    }

    /**
     * Validate each row
     *
     * @return array
     */
    public function rules(): array
    {
        $rules = array_merge(
            [
                'email_alumni' => 'required|email|unique:alumnis,alumni_email',
                'nomor_telepon_alumni' => 'required',
                'status_menikah' => 'required',
                'tanggal_lulus' => new ImportGraduationYear($this->graduation_year)
            ],
            $this->personalDataRule($this->setting_forms)
        );

        return $rules;
    }

    /**
     * posisi heading row pada excel
     *
     * @return int
     */
    public function headingRow(): int
    {
        return 3;
    }

    /**
     * Mengambil jumlah baris
     *
     * @return int
     */
    public function getRowCount(): int
    {
        return $this->rows;
    }

    /**
     * Event
     *
     * @return array
     */
    public function registerEvents(): array
    {
        return [
            BeforeImport::class => function (BeforeImport $event) {
                $totalRows = $event->getReader()->getTotalRows();
                try {
                    foreach (Arr::wrap($totalRows) as $key => $value) {
                        $this->rows = $value - 3;
                        break;
                    }
                } catch (\Throwable $th) {
                    $this->rows = 3;
                }
            },
            AfterImport::class => function (AfterImport $event)
            {
                DiseaseHistory::insert($this->disease_historeis);

                if (DB::getDriverName() === 'pgsql') {
                    $prefix = DB::getTablePrefix();
                    foreach (['alumnis', 'disease_histories'] as $table) {
                        $fullTable = $prefix . $table;
                        DB::statement("SELECT setval(pg_get_serial_sequence('{$fullTable}', 'id'), COALESCE((SELECT MAX(id) FROM {$fullTable}), 1))");
                    }
                }
            }
        ];
    }

    /**
     * @return int
     */
    public function batchSize(): int
    {
        return 1000;
    }
}

