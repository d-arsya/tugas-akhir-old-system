<?php

namespace App\Http\Controllers\Invalid;

use App\Models\Member;
use App\Models\SettingForm;
use Illuminate\Support\Arr;
use App\Models\DiseaseHistory;
use App\Http\Traits\UploadTrait;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use App\Http\Requests\Invalid\AttachmentRequest;

class AttachmentController extends Controller
{
    use UploadTrait;

    /**
     * Menampilkan halaman data lampiran
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function showAttachmentForm()
    {
        return view('invalid.data.attachment', [
            'settings' => SettingForm::all()
        ]);
    }

    /**
     * Memvalidasi data lampiran
     *
     * @param \App\Http\Requests\Invalid\AttachmentRequest $request
     *
     * @return \Illuminate\Http\Response
     */
    public function validateAttachmentData(AttachmentRequest $request)
    {
        try {
            $all_data = array_merge(
                $this->getAllDataFromSession(),
                array_filter($this->getAttachmentData($request)),
            );

            auth()->user()->update($all_data);

            $registrant = auth()->user();

            $this->createDiseaseHistory($registrant);

            $this->deleteAllSessionData();

            session()->flash('fixed', true);

            return response()->json([
                'status' => 'success',
                'redirect' => route('register.success', [
                    'id' => $registrant->id,
                ])
            ]);
        } catch (\Throwable $th) {
            Log::info($th->getMessage());
            return response()->json(['status' => 'failed'], 500);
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
        foreach ($registrant->diseaseHistories() as $key => $disease) {
            $disease->delete();
        }

        $disease_names = session('invalid-registrant')->disease_name;
        $disease_status = session('invalid-registrant')->disease_status;
        foreach ($disease_names as $key => $disease_name) {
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
        $personal_data = Arr::except(session('invalid-registrant')->toArray(), ['date_of_birth', 'disease_name', 'disease_status', 'two_factors']);
        $additional_data = [
            'date_of_birth' => formatDate(session('invalid-registrant')->date_of_birth, 'Y-m-d')
        ];

        return array_merge(
            $personal_data,
            $additional_data,
            [
                'data_validation' => 'fixed'
            ]
        );
    }

    /**
     * Mengupload gambar dan mengembalikan path gambar dalam bentuk array.
     *
     * @param \App\Http\Requests\Invalid\AttachmentRequest $request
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
        $session_names = ['registrant'];

        foreach ($session_names as $key => $name) {
            session()->forget($name);
        }
    }
}
