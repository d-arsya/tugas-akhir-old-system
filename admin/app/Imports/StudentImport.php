<?php

namespace App\Imports;

use App\Models\Grade;
use App\Models\Student;
use App\Models\Registrant;
use App\Models\SettingForm;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use App\Models\StudentGrade;
use App\Models\DiseaseHistory;
use App\Models\StudentAccount;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Events\AfterImport;
use Maatwebsite\Excel\Validators\Failure;
use App\Traits\Imports\ReusableColumnData;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\BeforeImport;
use App\Http\Traits\Requests\PersonalRequest;
use App\Models\AcademicYear;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\SkipsFailures;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\WithBatchInserts;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\RemembersRowNumber;

class StudentImport implements ToModel, SkipsEmptyRows, WithValidation, WithHeadingRow, WithEvents, SkipsOnFailure, WithBatchInserts, WithChunkReading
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
     * ID student
     *
     * @var int
     */
    protected $student_id = 0;

    /**
     * Data akun siswa
     *
     * @var array
     */
    protected $students = [];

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
     * NISP harus unik tiap baris
     *
     * @var array
     */
    protected $unique_nisp = [];

    /**
     * Batch index insert to database
     *
     * @var int
     */
    protected $batch_index = 0;

    /**
     * kelas
     *
     * @var string
     */
    protected $grade;

    /**
     * subkelas
     *
     * @var string
     */
    protected $sub_grade;

    /**
     * ID Jenjang
     *
     * @var string
     */
    protected $level_id;

    /**
     * __construct
     *
     * @param  mixed $academic_year
     * @return void
     */
    public function __construct($academic_year, $grade, $sub_grade)
    {
        $this->academic_year = $academic_year;
        $this->setting_forms = SettingForm::all();
        $this->grade = $grade;
        $this->sub_grade = $sub_grade;
    }

    /**
     * model
     *
     * @param  array $row
     * @return \App\Model\Student
     */
    public function model(array $row)
    {
        if (!$this->isDuplicateEmail($row) || !$this->isDuplicateNISP($row)) {
            return null;
        }

        $this->batchIndexIncrement();

        $student_id = optional(Student::withTrashed()->orderBy('id', 'desc')->first())->id + $this->batch_index;
        $student_grade_id = optional(StudentGrade::withTrashed()->orderBy('id', 'desc')->first())->id + $this->batch_index;

        $this->handleStudent($row, $student_id);

        $this->handleDiseaseHistory($row, $student_grade_id);

        return new StudentGrade(
            array_merge(
                ['id' => $student_grade_id],
                ['student_id' => $student_id],
                ['level_id' => $this->getLevel($this->grade)->id],
                ['grade' => $this->grade],
                ['sub_grade' => $this->sub_grade],
                ['grade_status' => $this->isActiveKbmStatus($row['keterangan_kbm'])],
                ['grade_note' => getKbmStatus($row['keterangan_kbm'])],
                ['prev_grade_note' => getKbmStatus($row['keterangan_kbm'])],
                ['current_academic_year' => $this->academic_year->year],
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
     * Memvalidasi nisp yang duplikat di excel
     *
     * @param  mixed $row
     * @return bool
     */
    protected function isDuplicateNISP($row)
    {
        if (in_array($row['nisp'], $this->unique_nisp) && ($row['nisp'] != '' && $row['nisp'] != NULL)) {
            $error = ['nisp' => 'Duplikate nisp harus unik.'];
            $failures[] = new Failure($this->getRowNumber(), 'nisp', $error, $row);
            $this->failures = array_merge($this->failures, $failures);
            return false;
        }

        $this->unique_nisp[] = $row['nisp'];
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
            $this->insertStudent();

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
     * Insert student account to database
     */
    protected function insertStudent()
    {
        Student::insert($this->students);
        $this->students = [];
    }

    /**
     * Menghandle akun student
     *
     * @param  mixed $row
     * @param  mixed $id
     * @return void
     */
    protected function handleStudent($row, $id)
    {
        if($row['nisp']) {
            $this->students[] = [
                'id' => $id,
                'nis' => $row['nisp'],
                'email' => $row['email'],
                'password' => !$row['password'] ? null : Hash::make($row['password']),
                'academic_year_id' => $this->academic_year->id,
                'source' => $row['sumber'],
                'student_status' => 'active'
            ];
        } else {
            $this->students[] = [
                'id' => $id,
                'email' => $row['email'],
                'password' => !$row['password'] ? null : Hash::make($row['password']),
                'nis' => $this->generateMasterId($this->batch_index),
                'academic_year_id' => $this->academic_year->id,
                'source' => $row['sumber'],
                'student_status' => 'active'
            ];
        }
    }

    /**
     * Insert disease history to database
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
     * @param  mixed $society
     * @return void
     */
    protected function handleDiseaseHistory($row, $society_id)
    {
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
                'society' => 'student',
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
                'email' => ['nullable', 'email', Rule::unique('students', 'email')->withoutTrashed(), 'unique:registrants,email'],
                'nisp' => ['nullable', 'numeric', Rule::unique('students', 'nis')->withoutTrashed()],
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
     * Mengambil id level
     *
     * @return int
     */
    public function getLevelID()
    {
        return $this->level_id;
    }

    /**
     * @param  mixed $grade
     * @return object
     */
    protected function getLevel($grade): object
    {
        $grade = Grade::where('label', $grade)->first();
        return $grade->level;
    }

    /**
     * @param  string $kbm_note
     * @return string
     */
    protected function isActiveKbmStatus(string $kbm_note): string
    {
        return in_array($kbm_note, ['keluar', 'lulus']) ? 'inactive' : 'active';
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
                $this->level_id = $this->getLevel($this->grade)->id;
            },
            AfterImport::class => function (AfterImport $event) {
                if (!empty($this->students)) {
                    $this->insertStudent();
                }

                if (!empty($this->disease_histories)) {
                    $this->insertDiseaseHistory();
                }

                if (DB::getDriverName() === 'pgsql') {
                    $prefix = DB::getTablePrefix();
                    foreach (['students', 'student_grades', 'disease_histories'] as $table) {
                        $fullTable = $prefix . $table;
                        DB::statement("SELECT setval(pg_get_serial_sequence('{$fullTable}', 'id'), COALESCE((SELECT MAX(id) FROM {$fullTable}), 1))");
                    }
                }
            }
        ];
    }

    /**
     * Generate nomor induk santri
     *
     * @return string
     */
    public function generateMasterId($index)
    {
        $academic_year = AcademicYear::where('id', $this->academic_year->id)->first()->year;
        $academic_year_name = (explode("/",$academic_year));
        $year = substr($academic_year_name[0], -2);
        $CURRENT_YEAR = $year;
        Log::info($CURRENT_YEAR);
        $PAD_LENGTH = 5;
        $default = '00000';

        $student = Student::withTrashed()->orderBy('nis', 'desc')->first();
        $increment = optional($student)->nis ? substr($student->nis, 2) : $default;
        $increment = ltrim($increment, '0') != "" ? ltrim($increment, '0') : '0';

        Log::info($CURRENT_YEAR . str_pad($increment + $index, $PAD_LENGTH, "0", STR_PAD_LEFT));

        return $CURRENT_YEAR . str_pad($increment + $index, $PAD_LENGTH, "0", STR_PAD_LEFT);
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
    public function chunkSize(): int
    {
        return 100;
    }
}
