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
     * Define ewallet transaction history index page.
     */
    public function index(Request $request): View
    {
        try {
            return view('e-wallet.transaction-history.index', [
                'ewalletTransactions' => EwalletTransaction::whereHas('ewalletTransactionDetail', function ($query) {
                    return $query->where('ewallet_id', auth()->user()->ewallet->id);
                })->where('status', 'valid'),
            ]);
        } catch (\Throwable $th) {
            info($th);

            abort(500);
        }
    }

    /**
     * Define datatables for ewallet transaction history index page.
     */
    public function list(Request $request): JsonResponse
    {
        try {
            return DataTables::collection(EwalletTransaction::whereHas('ewalletTransactionDetail', function ($query) {
                return $query->where('ewallet_id', auth()->user()->ewallet->id);
            })
                ->when($request->dateStart != null && $request->dateEnd != null, function ($query) use ($request) {
                    $dateStart = Carbon::createFromFormat('d/m/Y', $request->dateStart)->startOfDay()->format('Y-m-d H:i:s');
                    $dateEnd = Carbon::createFromFormat('d/m/Y', $request->dateEnd)->endOfDay()->format('Y-m-d H:i:s');

                    return $query->whereBetween('created_at', [$dateStart, $dateEnd]);
                })
                ->where('status', 'valid')
                ->get()
            )
                ->addIndexColumn()
                ->editColumn('total_items_price', fn (EwalletTransaction $ewalletTransaction) => rupiah($ewalletTransaction->total_items_price))
                ->editColumn('created_at', fn (EwalletTransaction $ewalletTransaction) => $ewalletTransaction->created_at->translatedFormat('d F Y, H:i'))
                ->editColumn('status', fn (EwalletTransaction $ewalletTransaction) => view('e-wallet.transaction-history.partials.status', compact('ewalletTransaction')))
                ->addColumn('actions', fn (EwalletTransaction $ewalletTransaction) => view('e-wallet.transaction-history.partials.actions', compact('ewalletTransaction')))
                ->make(true);
        } catch (\Throwable $th) {
            info($th);

            return response()->json([
                'message' => 'Terjadi kesalahan. Silahkan reload halaman ini.',
            ], 500);
        }
    }

    /**
     * Displaying specific ewallet transaction.
     */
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
}
