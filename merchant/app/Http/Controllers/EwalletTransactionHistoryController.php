<?php

namespace App\Http\Controllers;

use App\Models\EwalletTransaction;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class EwalletTransactionHistoryController extends Controller
{
    /**
     * Display main page for ewallet transaction history.
     */
    public function index(Request $request): View
    {
        try {
            return view('e-wallet.transaction-history.index', [
                'ewalletTransactions' => $request->user()->ewallet->ewalletTransactions()->where('type', 'purchase'),
            ]);
        } catch (\Throwable $th) {
            info($th);

            abort(500);
        }
    }

    /**
     * Define datatables for merchant's ewallet transaction history.
     */
    public function list(Request $request): JsonResponse
    {
        try {
            return DataTables::collection(
                $request->user()->ewallet->ewalletTransactions()->where('type', 'purchase')
                    ->when($request->status != null, function ($query) use ($request) {
                        return $query->where('status', $request->status);
                    })
                    ->when($request->dateStart != null && $request->dateEnd != null, function ($query) use ($request) {
                        $dateStart = Carbon::createFromFormat('d/m/Y', $request->dateStart)->startOfDay()->format('Y-m-d H:i:s');
                        $dateEnd = Carbon::createFromFormat('d/m/Y', $request->dateEnd)->endOfDay()->format('Y-m-d H:i:s');

                        return $query->whereBetween('created_at', [$dateStart, $dateEnd]);
                    })
                    ->orderBy('created_at', 'desc')->get()
            )
                ->addIndexColumn()
                ->editColumn('total_items_price', fn (EwalletTransaction $ewalletTransaction) => rupiah($ewalletTransaction->total_items_price))
                ->editColumn('created_at', fn (EwalletTransaction $ewalletTransaction) => $ewalletTransaction->created_at->translatedFormat('d F Y, H:i'))
                ->editColumn('status', fn (EwalletTransaction $ewalletTransaction) => view('e-wallet.transaction-history.partials.status', compact('ewalletTransaction')))
                ->addColumn('action', fn (EwalletTransaction $ewalletTransaction) => view('e-wallet.transaction-history.partials.actions', compact('ewalletTransaction')))
                ->rawColumns(['status', 'actions'])
                ->make(true);
        } catch (\Throwable $th) {
            info($th);

            return response()->json([
                'message' => 'Terjadi kesalahan. Silahkan reload halaman ini.',
            ], 500);
        }
    }

    public function show(EwalletTransaction $transaction_history): View
    {
        try {
            return view('e-wallet.transaction-history.detail', [
                'ewalletTransaction' => $transaction_history,
            ]);
        } catch (\Throwable $th) {
            info($th);

            abort(500);
        }
    }

    /**
     * Delete specific merchant's ewallet transaction history.
     */
    public function destroy(EwalletTransaction $transaction_history): JsonResponse
    {
        try {
            // Delete ewallet transaction detail data if exists
            $transaction_history->ewalletTransactionDetail()->exists()
            ? $transaction_history->ewalletTransactionDetail()->delete()
            : null;

            // Delete ewallet transaction items data if exists
            $transaction_history->ewalletTransactionItems()->exists()
            ? $transaction_history->ewalletTransactionItems()->delete()
            : null;

            // Last, delete the ewallet transaction data itself
            $transaction_history->delete();

            // // Redirecting to ewallet transaction index
            return response()->json([
                'message' => 'Transaksi berhasil dibatalkan.',
                'redirect' => route('transaction-history.index'),
            ]);
        } catch (\Throwable $th) {
            info($th);

            return response()->json([
                'message' => 'Transaksi gagal dibatalkan.',
            ], 500);
        }
    }
}
