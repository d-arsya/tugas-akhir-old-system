<?php

namespace App\Http\Controllers\Register;

use App\Models\Member;
use App\Models\SettingForm;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use App\Models\DiseaseHistory;
use App\Http\Traits\UploadTrait;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use App\Http\Requests\Register\GuardianRequest;
use App\Http\Requests\Register\AttachmentRequest;
use App\Http\Controllers\Register\GuardianController;
use Illuminate\Auth\Events\Registered;

class AttachmentController extends Controller
{
    use UploadTrait;

    /**
     * Passowrd expired
     *
     * @var int
     */
    protected $passowrd_expired = 1;

    /**
     * Menampilkan halaman data lampiran
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function showAttachmentForm()
    {
        $this->validatePreviousData();

        return view('register.data.attachment', [
            'settings' => SettingForm::all()
        ]);
    }

    /**
     * Memvalidasi data lampiran
     *
     * @param \App\Http\Requests\Register\AttachmentRequest $request
     *
     * @return void
     */
    public function validateAttachmentData(AttachmentRequest $request)
    {
        try {
            $password = $this->generatePassword();

            $all_data = array_merge(
                $this->getAllDataFromSession(),
                $this->getAttachmentData($request),
                ['password' => Hash::make($password)]
            );

            Cookie::queue(Cookie::make('registrant-password', $password), $this->passowrd_expired);

            event(new Registered($registrant = Member::create($all_data)));

            $this->createDiseaseHistory($registrant);

            $registrant->sendPasswordNotification($password);

            $this->deleteAllSessionData();

            return response()->json([
                'status' => 'success',
                'redirect' => route('register.success', [
                    'id' => $registrant->id,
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
                ->redirectTo(route('register.data.guardian'));
        }
    }

    /**
     * Menyimpan data riwayat penyakit
     *
     * @param  \App\Models\Member $registrant
     *
     * @return void
     */
    protected function createDiseaseHistory(Member $registrant)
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
     *
     * @return array
     */
    protected function getAllDataFromSession()
    {
        $email_data = session('email-data')->toArray();
        $personal_data = Arr::except(session('personal-data')->toArray(), ['date_of_birth']);
        $identity_data = Arr::except(session('identity-data')->toArray(), ['disease_name', 'disease_status']);
        $family_data = session('family-data')->toArray();
        $guardian_data = session('guardian-data')->toArray();
        $additional_data = [
            'registrant_id' => $this->generateRegistrantId(),
            'date_of_birth' => formatDate(session('personal-data')->date_of_birth, 'Y-m-d'),
            'academic_year_id' => session('academic_year')->id,
            'registration_path' => session('academic_year')->type
        ];

        return array_merge(
            $email_data,
            $personal_data,
            $identity_data,
            $family_data,
            $guardian_data,
            $additional_data
        );
    }

    /**
     * Mengupload gambar dan mengembalikan path gambar dalam bentuk array.
     *
     * @param \App\Http\Requests\Register\AttachmentRequest $request
     *
     * @return array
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
     *
     * @return void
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
     *
     * @return string
     */
    protected function generatePassword()
    {
        return Str::upper(Str::random(8));
    }

    /**
     * Membuat UUID pendaftar
     *
     * @return string
     */
    protected function generateRegistrantId()
    {
        $active_academic_year = session('academic_year');
        $increment = ltrim($active_academic_year->serial_number, '0');
        $pad_length = strlen($active_academic_year->serial_number);
        $prefix = "PR";
        $year = substr($active_academic_year->year, 0, 4);
        $registrant_id = $prefix . $year . str_pad($increment, $pad_length, "0", STR_PAD_LEFT);
        $order = Member::where('registrant_id', $registrant_id)->first();

        while ($order) {
            $increment += 1;
            $registrant_id = $prefix . $year . str_pad($increment, $pad_length, "0", STR_PAD_LEFT);
            $order = Member::where('registrant_id', $registrant_id)->first();
        }

        return $registrant_id;
    }
}
