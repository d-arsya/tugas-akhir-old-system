<?php

namespace App\Http\Controllers;

use App\Http\Requests\Transaction\StoreTransactionRequest;
use App\Http\Requests\UpdateTransactionItemRequest;
use App\Http\Requests\ValidatePinRequest;
use App\Http\Services\EwalletService;
use App\Models\EwalletTransaction;
use App\Models\EwalletTransactionItem;
use App\Notifications\SuccessfulTransactionNotification;
use Cookie;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTransactionRequest $request)
    {
        try {
            DB::beginTransaction();

            $ewalletTransaction = $request->user()->ewallet->ewalletTransactions()->create([
                'code' => EwalletService::generateTransactionCode('purchase', $request->user()),
                'name' => 'Purchase',
                'type' => 'purchase',
                'amount' => array_sum(str_replace('.', '', $request->amount)),
                'status' => 'waiting',
                'payment_method' => 'E-Wallet',
                'payment_account' => $request->user()->unique_number,
                'payment_on_behalf_of' => $request->user()->name,
            ]);

            $counter = 0;
            foreach ($request->validated()['desc'] as $transactionItem) {
                $ewalletTransaction->ewalletTransactionItems()->create([
                    'description' => $request->validated()['desc'][$counter],
                    'price' => str_replace('.', '', $request->validated()['amount'][$counter]),
                ]);

                $counter++;
            }

            DB::commit();

            return response()->json([
                'message' => 'Berhasil disimpan.',
                'redirect' => route('transactions.scan_qr_code', $ewalletTransaction->id),
            ]);
        } catch (\Throwable $th) {
            info($th);
            DB::rollBack();

            return response()->json([
                'message' => 'Terjadi kesalahan.',
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(EwalletTransaction $transaction)
    {
        try {
            return view('e-wallet.transactions.checkout-confirmation', [
                'ewalletTransaction' => $transaction,
            ]);
        } catch (\Throwable $th) {
            info($th);

            abort(500);
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(EwalletTransactionItem $transaction)
    {
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateTransactionItemRequest $request, EwalletTransactionItem $transaction)
    {
        try {
            DB::beginTransaction();

            $transaction->update([
                'description' => $request->validated()['description'],
                'price' => $request->validated()['amount'],
            ]);

            DB::commit();

            return response()->json([
                'message' => 'Item transaksi berhasil di-update.',
                'currentTotal' => rupiah($transaction->ewalletTransaction->total_items_price),
            ]);
        } catch (\Throwable $th) {
            info($th);
            DB::rollBack();

            return response()->json([
                'message' => 'Item transaksi gagal di-update.',
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    /**
     * Validate the ewalletable pin.
     */
    public function validatePin(ValidatePinRequest $request, EwalletTransaction $ewalletTransaction): JsonResponse
    {
        try {
            if ($ewalletTransaction) {
                if ($ewalletTransaction->ewalletTransactionDetail->ewallet->pin == $request->pin) {
                    if ($ewalletTransaction->ewalletTransactionDetail->ewallet->total_saldo >= $ewalletTransaction->total_items_price) {
                        DB::beginTransaction();

                        $ewalletTransaction->update([
                            'status' => 'valid',
                        ]);

                        $ewalletTransaction->ewallet->ewalletable->notify(new SuccessfulTransactionNotification($ewalletTransaction, 'merchant'));
                        $ewalletTransaction->ewalletTransactionDetail->ewallet->ewalletable->notify(new SuccessfulTransactionNotification($ewalletTransaction, 'student'));

                        $ewalletTransaction->ewallet->update([
                            'total_balance' => $ewalletTransaction->ewallet->total_saldo,
                        ]);

                        $ewalletTransaction->ewalletTransactionDetail->ewallet->update([
                            'total_balance' => $ewalletTransaction->ewalletTransactionDetail->ewallet->total_saldo,
                        ]);

                        DB::commit();

                        return response()->json([
                            'message' => 'Pin sesuai. Transaksi berhasil dilakukan.',
                            'redirect' => route('ewallet.index'),
                        ]);
                    } else {
                        return response()->json([
                            'message' => 'Saldo tidak cukup.',
                            'is_balance_insufficient' => 1,
                        ], 500);
                    }
                } else {
                    if ($request->cookie('validate-pin') <= 2) {
                        Cookie::queue('validate-pin', $request->cookie('validate-pin') + 1, 1);

                        return response()->json([
                            'message' => 3 - $request->cookie('validate-pin') == 1 ? 'Pin tidak cocok! Coba kesempatan terakhir.' : 'Pin tidak cocok! Coba dalam '.(3 - $request->cookie('validate-pin')).' kali kesempatan.',
                        ], 500);
                    } else {
                        Cookie::queue('validate-pin', 0, 1);
                        $ewalletTransaction->ewalletTransactionDetail->ewallet->update(['is_active' => 0]);

                        return response()->json([
                            'message' => 'Terlalu banyak percobaan. Silahkan coba lagi nanti.',
                            'is_blocked' => 1,
                        ], 500);
                    }
                }
            } else {
                return response()->json([
                    'message' => 'Transaksi tidak ditemukan. Kembali ke halaman listing.',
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
