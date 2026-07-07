<?php

namespace App\Http\Controllers\Student;

use App\Models\Student;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use App\Models\AcademicYear;
use App\Models\StudentGrade;
use App\Models\DiseaseHistory;
use App\Models\StudentAccount;
use App\Http\Traits\UUIDTraits;
use App\Http\Traits\UploadTraits;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use App\Http\Requests\Student\GuardianRequest;
use Illuminate\Validation\ValidationException;
use App\Http\Requests\Student\AttachmentRequest;

class AttachmentController extends Controller
{
    use UploadTraits, UUIDTraits;

    /**
     * Menampilkan halaman create student attachment
     */
    public function attachment()
    {
        $this->validatePreviousData();

        return view('student.create.data.attachment');
    }

    /**
     * Memvalidasi data lampiran
     */
    public function validateAttachmentData(AttachmentRequest $request)
    {
        try {
            $password = $this->generatePassword();
            $academic_year_id = session('student-personal-data')->academic_year_id;

            $all_data = array_merge(
                $this->getAllDataFromSession(),
                $this->getAttachmentData($request),
                [
                    'current_academic_year' => AcademicYear::find($academic_year_id)->year
                ]
            );

            $nis = session('student-personal-data')->nis;

            if(!$nis) {
                $nis = $this->generateMasterId(session('student-personal-data')->academic_year_id);
            }

            $student_account = Student::create([
                'nis' => $nis,
                'password' => Hash::make($password),
                'academic_year_id' => session('student-personal-data')->academic_year_id,
                'source' => session('student-personal-data')->source,
                'student_status' => 'active',
            ]);

            $student = StudentGrade::create($all_data + [
                'student_id' => $student_account->id
            ]);

            $this->createDiseaseHistory($student);

            $this->deleteAllSessionData();

            session()->flash('success', true);
            return response()->json([
                'status' => 'success',
                'redirect' => route('student.edit', [
                    'student_grade' => $student->id
                ])
            ]);
        } catch (\Throwable $th) {
            Log::info($th);
            return response()->json(['status' => 'failed'], 500);
        }
    }

    /**
     * Memvalidasi data sebelumnya untuk mencegah melompati step
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    protected function validatePreviousData()
    {
        $request = new GuardianRequest();
        $guardian_data = (new GuardianController())->sessionData();
        $validator = Validator::make($guardian_data->toArray(), $request->rules(), $request->messages(), $request->attributes());
        if ($validator->fails()) {
            throw (new ValidationException($validator))
                ->redirectTo(route('student.create.data.guardian'));
        }
    }

    /**
     * Menyimpan data riwayat penyakit
     */
    protected function createDiseaseHistory(StudentGrade $student_grade)
    {
        $disease_names = session('student-identity-data')->disease_name;
        $disease_status = session('student-identity-data')->disease_status;
        foreach (Arr::wrap($disease_names) as $key => $disease_name) {
            if (empty($disease_name) && empty($disease_status[$key])) {
                continue;
            }

            DiseaseHistory::create([
                'society_id' => $student_grade->id,
                'society' => 'student',
                'disease_name' => $disease_name,
                'disease_status' => $disease_status[$key]
            ]);
        }
    }

    /**
     * Mengambil semua data dari session
     */
    protected function getAllDataFromSession()
    {
        $personal_data = Arr::except(session('student-personal-data')->toArray(), ['nis','date_of_birth', 'academic_year_id', 'source']);
        $identity_data = Arr::except(session('student-identity-data')->toArray(), ['disease_name', 'disease_status']);
        $family_data = session('student-family-data')->toArray();
        $guardian_data = session('student-guardian-data')->toArray();
        $additional_data = [
            'date_of_birth' => formatDate(session('student-personal-data')->date_of_birth, 'Y-m-d'),
            'grade' => session('student-personal-data')->grade,
            'grade_status' => 'active',
            'grade_note' => session('student-personal-data')->source,
            'registered_by_admin' => 1
        ];

        return array_merge(
            $personal_data,
            $identity_data,
            $family_data,
            $guardian_data,
            $additional_data
        );
    }

    /**
     * Mengupload gambar dan mengembalikan path gambar dalam bentuk array.
     */
    protected function getAttachmentData(AttachmentRequest $request)
    {
        return [
            'attach_certificate' => $this->uploadFile($request->attach_certificate),
            'attach_photo' => $this->uploadFile($request->attach_photo),
            'attach_family_card' => $this->uploadFile($request->attach_family_card),
            'attach_ksp' => $this->uploadFile($request->attach_ksp),
            'attach_kip' => $this->uploadFile($request->attach_kip),
            'attach_report_card' => $this->uploadFile($request->attach_report_card),
            'attach_birth_certificate' => $this->uploadFile($request->attach_birth_certificate)
        ];
    }

    /**
     * Menghapus data session yang berhubungan dengan form wizard.
     */
    protected function deleteAllSessionData()
    {
        $session_names = ['email-data', 'student-personal-data', 'student-identity-data', 'student-family-data', 'student-guardian-data'];

        foreach ($session_names as $key => $name) {
            session()->forget($name);
        }
    }

    /**
     * Membuat password
     */
    protected function generatePassword()
    {
        return Str::upper(Str::random(8));
    }
}
