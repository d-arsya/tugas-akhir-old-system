<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Swift_TransportException;
use App\Models\BackupDatabase;
use Illuminate\Support\Facades\Log;
use App\Http\Requests\SettingRequest;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('can:do-as-superadmin');
    }

    /**
     * Menampilkan halaman setting
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function setting()
    {
        $setting = Setting::first();

        return view('setting.setting', compact('setting'));
    }

    /**
     * Update data setting
     *
     * @param \Illuminate\Http\Request $request
     *
     * @return \Illuminate\Http\Response
     */
    public function updateBackupFrequency(Request $request)
    {
        $request->validate([
            'backup_frequency' => 'required|numeric'
        ]);

        $setting = Setting::first();

        try {
            $setting->update([
                'backup_frequency' => $request->backup_frequency
            ]);

            return response()->json(['message' => 'Data berhasil diupdate.'], 200);
        } catch (\Throwable $th) {
            Log::info($th->getMessage());
            return response()->json(['message' => 'Data gagal diupdate.'], 500);
        }
    }

    /**
     * Method updateSmtpConfig
     *
     * @param SettingRequest $request
     *
     * @return void
     */
    public function updateSmtpConfig(SettingRequest $request)
    {
        $setting = Setting::first();

        try {
            $transport = (new \Swift_SmtpTransport(
                $request->smtp_host,
                $this->getTypeOfEncryptionPort($request->type_of_encryption),
                $request->type_of_encryption
            ))
                ->setUsername($request->smtp_username)
                ->setPassword($request->smtp_password);

            // Create the Mailer using your created Transport
            $mailer = new \Swift_Mailer($transport);

            $mailer->getTransport()->start();

            $setting->update($request->getCustomValidatedData());

            Artisan::call('config:clear');

            return response()->json(['message' => 'Data berhasil diupdate.'], 200);
        } catch (Swift_TransportException $e) {
            return response()->json(['message' => 'Akun smtp tidak valid'], 500);
        } catch (\Throwable $th) {
            Log::info($th->getMessage());
            return response()->json(['message' => 'Data gagal diupdate.'], 500);
        }
    }

    /**
     * Mengambil port bedasarkan tipe enkripsi email smtp
     *
     * @param  mixed $type_of_encryption
     *
     * @return string
     */
    protected function getTypeOfEncryptionPort($type_of_encryption)
    {
        if ($type_of_encryption === "ssl") {
            return '465';
        }

        if ($type_of_encryption === "tls") {
            return '587';
        }
    }

    /**
     * Mengaktifkan / menonaktifkan 2 factor authentication
     *
     * @param Request $request
     *
     * @return \Illuminate\Http\Response
     */
    public function update2faStatus(Request $request)
    {
        $request->validate([
            'enabled_2fa' => 'required|boolean'
        ]);

        try {
            $setting = Setting::first();

            $setting->update([
                'enabled_2fa' => $request->enabled_2fa
            ]);

            return response()->json(['message' => 'Data berhasil diupdate.'], 200);
        } catch (\Throwable $th) {
            return response()->json(['message' => 'Data gagal diupdate.'], 500);
        }
    }

    /**
     * Download backup databse secara langsung
     *
     * @return \Illuminate\Http\Response
     */
    public function downloadDB()
    {
        $db_name = config('app.name') . '_' . formatDate(now(), 'd_m_Y_H_i_s') . '.sql';
        $driver = config('database.default');

        if ($driver === 'pgsql') {
            $conn = config('database.connections.pgsql');
            \Spatie\DbDumper\Databases\PostgreSql::create()
                ->setDbName($conn['database'])
                ->setUserName($conn['username'])
                ->setPassword($conn['password'])
                ->setHost($conn['host'])
                ->setPort($conn['port'])
                ->dumpToFile(Storage::path('public/' . $db_name));
        } else {
            $conn = config('database.connections.mysql');
            \Spatie\DbDumper\Databases\MySql::create()
                ->setDbName($conn['database'])
                ->setUserName($conn['username'])
                ->setPassword($conn['password'])
                ->setHost($conn['host'] ?? '127.0.0.1')
                ->setPort($conn['port'] ?? 3306)
                ->dumpToFile(Storage::path('public/' . $db_name));
        }

        return response()
            ->download(Storage::path('public/' . $db_name))
            ->deleteFileAfterSend(true);
    }

    /**
     * Create Download Link
     *
     * @param string $path
     *
     * @return string
     */
    protected function createDownloadLink($path)
    {
        if ($path) {
            return "<a class='btn btn-primary' href='{$path}' download>Download</a>";
        }

        return "";
    }
}
