<?php

namespace App\Http\Controllers;

use App\Models\Ewallet;
use App\Models\EwalletTransaction;
use App\Models\EwalletTransactionDetail;
use App\Models\Student;
use DB;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class QRCodeController extends Controller
{
    /**
     * Defining scan functions for qr code.
     */
    public function scan(EwalletTransaction $ewalletTransaction): View
    {
        try {
            return view('e-wallet.scan-qr', compact('ewalletTransaction'));
        } catch (\Throwable $th) {
            info($th);

            abort(500);
        }
    }

    /**
     * Validating scan result.
     */
    public function validateScan(EwalletTransaction $ewalletTransaction, Request $request): JsonResponse
    {
        try {
            $scannedEwallet = Ewallet::where('unique_id', $request->qr)->first();

            if ($scannedEwallet) {
                if ($scannedEwallet->ewalletable instanceof Student) {
                    if ($scannedEwallet->is_active) {
                        DB::beginTransaction();

                        EwalletTransactionDetail::updateOrCreate([
                            'ewallet_transaction_id' => $ewalletTransaction->id,
                        ], [
                            'ewallet_id' => $scannedEwallet->id,
                            'ewallet_transaction_id' => $ewalletTransaction->id,
                        ]);

                        DB::commit();

                        return response()->json([
                            'message' => 'Berhasil memindai E-Wallet.',
                            'redirect' => route('transactions.show', $ewalletTransaction->id),
                        ]);
                    } else {
                        return response()->json([
                            'message' => 'Hubungi Admin untuk mengaktifkan kembali akun dompet digital Anda dan membuat pin baru.',
                            'is_blocked' => 1,
                        ], 500);
                    }
                } else {
                    return response()->json([
                        'message' => 'E-Wallet yang dipindai bukan milik Santri.',
                    ], 500);
                }
            } else {
                return response()->json([
                    'message' => 'E-Wallet tidak ditemukan.',
                ], 500);
            }
        } catch (\Throwable $th) {
            info($th);
            DB::rollBack();

            return response()->json([
                'message' => 'Terjadi kesalahan. Silahkan reload halaman ini.',
            ], 500);
        }
    }
}
