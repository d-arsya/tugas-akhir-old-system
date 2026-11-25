<?php

namespace App\Imports;

use App\Models\Registrant;
use App\Models\SettingForm;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use App\Models\AcademicYear;
use App\Models\DiseaseHistory;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Events\AfterSheet;
use Maatwebsite\Excel\Events\AfterImport;
use Maatwebsite\Excel\Validators\Failure;
use App\Traits\Imports\ReusableColumnData;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\BeforeImport;
use App\Http\Traits\Requests\PersonalRequest;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\SkipsFailures;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\WithBatchInserts;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\RemembersRowNumber;

class RegistrantsImport implements ToModel, WithValidation, SkipsEmptyRows, WithHeadingRow, WithEvents, SkipsOnFailure, WithBatchInserts, WithChunkReading
{
    use PersonalRequest, ReusableColumnData, SkipsFailures, RemembersRowNumber;

    /**
     * Jumlah baris
     *
     * @var int
     */
    public $rows = 0;

    /**
     * academic year
     *
     * @var mixed
     */
    protected $academic_year;

    /**
     * Setting form data
     *
     * @var mixed
     */
    protected $setting_forms;

    /**
     * ID registrant
     *
     * @var int
     */
    protected $registrant_id = 0;

    /**
     * Data riwayat penyakit
     *
     * @var array
     */
    protected $disease_histories = [];

    /**
     * Email harus unik tiap baris
     *
     * @var array
     */
    protected $unique_email = [];

    /**
     * Batch index insert to database
     *
     * @var int
     */
    protected $batch_index = 0;

    /**
     * __construct
     *
     * @param  mixed $academic_year
     * @return void
     */
    public function __construct($academic_year)
    {
        $this->academic_year = $academic_year;
        $this->setting_forms = SettingForm::all();
    }

    /**
     * model
     *
     * @param  array $row
     * @return \App\Model\Registrant
     */
    public function model(array $row)
    {
        if (!$this->isDuplicateEmail($row)) {
            return null;
        }

        $this->batchIndexIncrement();

        $registrant_id = optional(Registrant::orderBy('id', 'desc')->first())->id + $this->batch_index;

        $this->handleDiseaseHistory($row, $registrant_id);

        return new Registrant(
            array_merge(
                ['id' => $registrant_id],
                ['registered_by_admin' => 1],
                ['academic_year_id' => $this->academic_year->id],
                ['level_id' => $row['jenjang']],
                ['registrant_id' => $this->generateRegistrantId($this->academic_year->id, $this->batch_index)],
                ['registration_path' => $row['jalur_pendaftaran']],
                ['email' => $row['email']],
                ['password' => !$row['password'] ? null : Hash::make($row['password'])],
                ['created_at' => now()->addSecond($this->rowNumber)],
                $this->column($this->setting_forms, $row)
            )
        );
    }

    /**
     * Memvalidasi email yang duplikat di excel
     *
     * @param  mixed $row
     * @return bool
     */
    protected function isDuplicateEmail($row)
    {
        if (in_array($row['email'], $this->unique_email) && ($row['email'] != '' && $row['email'] != NULL)) {
            $error = ['email' => 'Duplikate email harus unik.'];
            $failures[] = new Failure($this->getRowNumber(), 'email', $error, $row);
            $this->failures = array_merge($this->failures, $failures);
            return false;
        }

        $this->unique_email[] = $row['email'];
        return true;
    }

    /**
     * Increment batch index
     *
     * @return void
     */
    protected function batchIndexIncrement()
    {
        if ($this->batch_index >= $this->batchSize()) {
            $this->insertDiseaseHistory();

            $this->batch_index = 0;
        }

        $this->batch_index++;
    }

    /**
     * @param  array $row
     * @return void
     */
    protected function rowsIncrement(array $data)
    {
        if (!empty($data)) {
            $this->rows++;
        }
    }

    /**
     * Insert to database
     */
    protected function insertDiseaseHistory()
    {
        DiseaseHistory::insert($this->disease_histories);
        $this->disease_histories = [];
    }

    /**
     * Menghandle riwayat penyakit
     *
     * @param  mixed $row
     * @param  mixed $society_id
     * @return void
     */
    protected function handleDiseaseHistory($row, $society_id) {
        if (!getInputStatus($this->setting_forms, 28)) {
            return false;
        }

        $diseases = explode('.', $row[Str::slug(getinputlabel($this->setting_forms, 28), '_')]);

        foreach (Arr::wrap($diseases) as $index => $disease) {
            if (empty($disease)) {
                continue;
            }

            $disease = explode(',', $disease);

            $this->disease_histories[] = [
                'society' => 'registrant',
                'society_id' => $society_id,
                'disease_name' => array_key_exists(0, $disease) ? $disease[0] : null,
                'disease_status' => array_key_exists(1, $disease) ? $disease[1] : null
            ];
        }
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
                'email' => ['nullable', 'email', 'unique:registrants,email', Rule::unique('students', 'email')->withoutTrashed()],
                'password' => 'nullable'
            ],
            $this->personalDataRule($this->setting_forms)
        );

        return $rules;
    }

    /**
     * @param  mixed $data
     * @param  mixed $index
     * @return array
     */
    public function prepareForValidation($data, $index) {
        $this->rowsIncrement($data);

        return $data;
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
            AfterImport::class => function (AfterImport $event)
            {
                if (!empty($this->disease_histories)) {
                    $this->insertDiseaseHistory();
                }

                if (DB::getDriverName() === 'pgsql') {
                    $prefix = DB::getTablePrefix();
                    foreach (['registrants', 'disease_histories'] as $table) {
                        $fullTable = $prefix . $table;
                        DB::statement("SELECT setval(pg_get_serial_sequence('{$fullTable}', 'id'), COALESCE((SELECT MAX(id) FROM {$fullTable}), 1))");
                    }
                }
            }
        ];
    }

    /**
     * Membuat UUID pendaftar
     *
     * @return string
     */
    protected function generateRegistrantId($academic_year_id, $index)
    {
        $current_academic_year = AcademicYear::find($academic_year_id);
        $prefix = "PR";
        $year = substr($current_academic_year->year, 0, 4);
        $registrant_count = Registrant::where('academic_year_id', $academic_year_id)->count();

        if ($registrant_count != 0) {
            $last_registrant = Registrant::orderBy('id', 'DESC')->first();
            $number = Str::replace($prefix . $year, '', $last_registrant->registrant_id);
            $max_registrant_id = intval(ltrim($number, '0'));
        }

        $increment = $registrant_count != 0 ? $max_registrant_id + $index : (ltrim($current_academic_year->serial_number, '0') + $index - 1);
        $pad_length = strlen($current_academic_year->serial_number);
        $registrant_id = $prefix . $year . str_pad($increment, $pad_length, "0", STR_PAD_LEFT);

        return $registrant_id;
    }

    /**
     * @return int
     */
    public function batchSize(): int
    {
        return 100;
    }

    /**
     * @return int
     */
    public function chunkSize(): int {
        return 100;
    }
}
