<?php

namespace App\Http\Controllers\Registrant;

use App\Models\Registrant;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use App\Models\AcademicYear;
use App\Models\DiseaseHistory;
use App\Http\Traits\UploadTraits;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use App\Http\Requests\Register\GuardianRequest;
use App\Http\Requests\Register\AttachmentRequest;

class AttachmentController extends Controller
{
    use UploadTraits;

    /**
     * Menampilkan halaman create registrant attachment
     */
    public function attachment()
    {
        return view('registrant.create.data.attachment');
    }

    /**
     * Memvalidasi data lampiran
     */
    public function validateAttachmentData(AttachmentRequest $request)
    {
        try {
            $password = $this->generatePassword();

            $all_data = array_merge(
                $this->getAllDataFromSession(),
                $this->getAttachmentData($request),
                [
                    'password' => Hash::make($password),
                ]
            );

            $registrant = Registrant::create($all_data);

            $this->createDiseaseHistory($registrant);

            $this->deleteAllSessionData();

            session()->flash('success', true);
            return response()->json([
                'status' => 'success',
                'redirect' => route('registrant.edit', [
                    'registrant' => $registrant->id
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
                ->redirectTo(route('registrant.create.data.guardian'));
        }
    }

    /**
     * Menyimpan data riwayat penyakit
     */
    protected function createDiseaseHistory(Registrant $registrant)
    {
        $disease_names = session('identity-data')->disease_name;
        $disease_status = session('identity-data')->disease_status;
        foreach (Arr::wrap($disease_names) as $key => $disease_name) {
            if (empty($disease_name) && empty($disease_status[$key])) {
                continue;
            }

            DiseaseHistory::create([
                'society_id' => $registrant->id,
                'society' => 'registrant',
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
        $personal_data = Arr::except(session('personal-data')->toArray(), ['date_of_birth']);
        $identity_data = Arr::except(session('identity-data')->toArray(), ['disease_name', 'disease_status']);
        $family_data = session('family-data')->toArray();
        $guardian_data = session('guardian-data')->toArray();
        $additional_data = [
            'registrant_id' => $this->generateRegistrantId(),
            'date_of_birth' => formatDate(session('personal-data')->date_of_birth, 'Y-m-d'),
            'academic_year_id' => session('personal-data')->academic_year_id,
            'registration_path' => session('personal-data')->registration_path,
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
        $session_names = ['email-data', 'personal-data', 'identity-data', 'family-data', 'guardian-data'];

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

    /**
     * Membuat UUID pendaftar
     */
    protected function generateRegistrantId()
    {
        $active_academic_year = AcademicYear::find(session('personal-data')->academic_year_id);
        $increment = ltrim($active_academic_year->serial_number, '0');
        $pad_length = strlen($active_academic_year->serial_number);
        $prefix = "PR";
        $year = substr($active_academic_year->year, 0, 4);
        $registrant_id = $prefix . $year . str_pad($increment, $pad_length, "0", STR_PAD_LEFT);
        $order = Registrant::where('registrant_id', $registrant_id)->first();

        while ($order) {
            $increment += 1;
            $registrant_id = $prefix . $year . str_pad($increment, $pad_length, "0", STR_PAD_LEFT);
            $order = Registrant::where('registrant_id', $registrant_id)->first();
        }

        return $registrant_id;
    }
}
