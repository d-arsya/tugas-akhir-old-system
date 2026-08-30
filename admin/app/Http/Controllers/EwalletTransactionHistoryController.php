<?php

namespace App\Http\Controllers;

use App\Exports\AllTransactionHistoryExport;
use App\Exports\TransactionHistoryExport;
use App\Models\EwalletTransaction;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use Yajra\DataTables\Facades\DataTables;

class EwalletTransactionHistoryController extends Controller
{
    /**
     * Showing index page for ewallet transaction history.
     */
    public function index(): View
    {
        try {
            return view('ewallet.transaction-history.index');
        } catch (\Throwable $th) {
            info($th);

            abort(500);
        }
    }

    /**
     * Defining datatables for ewallet transaction history index page.
     */
    public function list(Request $request): JsonResponse
    {
        try {
            $prefix = DB::getTablePrefix();

            return DataTables::of(
                EwalletTransaction::select(
                    'ewallet_transactions.*',
                    DB::raw("SUM({$prefix}ewallet_transaction_items.price) as total_items_price")
                )
                    ->leftJoin('ewallet_transaction_items', 'ewallet_transactions.id', 'ewallet_transaction_items.ewallet_transaction_id')
                    ->groupBy('ewallet_transactions.id')
            )
                ->addIndexColumn()
                ->editColumn('total_items_price', fn (EwalletTransaction $ewalletTransaction) => rupiah($ewalletTransaction->total_items_price))
                ->editColumn('created_at', fn (EwalletTransaction $ewalletTransaction) => $ewalletTransaction->created_at->translatedFormat('d F Y, H:i'))
                ->editColumn('status', fn (EwalletTransaction $ewalletTransaction) => view('ewallet.transaction-history._partials.status', compact('ewalletTransaction')))
                ->addColumn('type', fn (EwalletTransaction $ewalletTransaction) => view('ewallet.transaction-history._partials.type', compact('ewalletTransaction')))
                ->addColumn('actions', fn (EwalletTransaction $ewalletTransaction) => view('ewallet.transaction-history._partials.actions', compact('ewalletTransaction')))
                ->filter(function (Builder $query) use ($request) {
                    $search = $request->input('search.value');

                    $query
                        ->when($request->date != null, fn ($query) => $this->whereDate($query, $request->date))
                        ->when($request->ewallet != null, function ($query) use ($request) {
                            return $query->where('status', $request->ewallet);
                        })
                        ->when($request->type != null, function ($query) use ($request) {
                            return $query->where('type', $request->type);
                        })
                        ->when($search, function (Builder $query) use ($search) {
                            $query->orWhere(function (Builder $query) use ($search) {
                                $query->orWhere('ewallet_transactions.code', 'like', "%{$search}%");
                            });
                        });
                })
                ->rawColumns(['actions'])
                ->make(true);
        } catch (\Throwable $th) {
            info($th);

            return response()->json([
                'message' => 'Terjadi kesalahan. Silahkan reload ulang halaman ini.',
            ], 500);
        }
    }

    /**
     * Display specific ewallet transaction history.
     */
    public function detail(EwalletTransaction $ewalletTransaction): View
    {
        try {
            $ewalletTransaction->type = $this->typeLabel($ewalletTransaction->type);
            $ewalletTransaction->status = $this->statusLabel($ewalletTransaction->status);

            return view('ewallet.transaction-history.detail-transaction', compact('ewalletTransaction'));
        } catch (\Throwable $th) {
            info($th);

            abort(500);
        }
    }

    /**
     * Returning date that requested.
     */
    public function whereDate(Builder $query, string $date): Builder
    {
        $explodedDate = explode(' - ', $date);

        if (count($explodedDate) == 1) {
            return $query->whereDate('ewallet_transactions.created_at', Carbon::createFromFormat('d/m/Y', $date)->format('Y-m-d'));
        } else {
            return $query->whereBetween('ewallet_transactions.created_at', [
                Carbon::createFromFormat('d/m/Y', $explodedDate[0])->startOfDay(),
                Carbon::createFromFormat('d/m/Y', $explodedDate[1])->endOfDay(),
            ]);
        }
    }

    public function export(Request $request)
    {
        try {
            $transactions = EwalletTransaction::when(
                $request->ewallet_date != null,
                fn ($query) => $this->whereDate($query, $request->ewallet_date)
            )
                ->orderBy('created_at', 'desc')
                ->get();

            /**
             * Suffixs
             */

            /** date */
            if ($request->ewallet_date) {
                $explodedDate = explode(' - ', $request->ewallet_date);

                if (count($explodedDate) == 1) {
                    $dateSuffix = Carbon::createFromFormat('d/m/Y', $explodedDate[0])->translatedFormat('d f Y');
                } else {
                    $dateSuffix = Carbon::createFromFormat('d/m/Y', $explodedDate[0])->translatedFormat('d M Y').' s.d '.Carbon::createFromFormat('d/m/Y', $explodedDate[1])->translatedFormat('d M Y');
                }
            } else {
                $dateSuffix = 'Semua Tanggal';
            }

            /** type */
            if ($request->ewallet_type) {
                if ($request->ewallet_type == 'income') {
                    $typeSuffix = 'Isi Saldo';
                } elseif ($request->ewallet_type == 'expense') {
                    $typeSuffix = 'Tarik Saldo';
                } elseif ($request->ewallet_type == 'purchase') {
                    $typeSuffix = 'Jual Beli';
                } else {
                    $typeSuffix = 'Tidak diketahui';
                }
            } else {
                $typeSuffix = 'Semua Jenis Transaksi';
            }

            /** status */
            if ($request->ewallet_status) {
                if ($request->ewallet_status == 'valid') {
                    $statusSuffix = 'Berhasil';
                } elseif ($request->ewallet_status == 'waiting') {
                    $statusSuffix = 'Menunggu';
                } elseif ($request->ewallet_status == 'process') {
                    $statusSuffix = 'Diproses';
                } elseif ($request->ewallet_status == 'invalid') {
                    $statusSuffix = 'Gagal';
                } else {
                    $statusSuffix = 'Tidak diketahui';
                }
            } else {
                $statusSuffix = 'Semua Status';
            }

            if ($request->ewallet_type == null) {
                return Excel::download(new AllTransactionHistoryExport($transactions, $request, $dateSuffix, $typeSuffix, $statusSuffix), 'Laporan Riwayat Transaksi - '.$dateSuffix.' - '.$typeSuffix.' - '.$statusSuffix.'.xlsx');
            } else {
                return Excel::download(new TransactionHistoryExport($transactions, $request, $request->ewallet_type, $dateSuffix, $typeSuffix, $statusSuffix), 'Laporan Riwayat Transaksi - '.$dateSuffix.' - '.$typeSuffix.' - '.$statusSuffix.'.xlsx');
            }
        } catch (\Throwable $th) {
            info($th);

            abort(500);
        }
    }

    protected function typeLabel($type)
    {
        switch ($type) {
            case 'purchase':
                return 'Jual Beli';
            case 'income':
                return 'Isi Saldo';
            case 'expense':
                return 'Tarik Saldo';
            default:
                return '';
        }
    }

    protected function statusLabel($status)
    {
        switch ($status) {
            case 'waiting':
                return '<span class="tbr_label tbr_label-warning">Menunggu</span>';
            case 'valid':
                return '<span class="tbr_label tbr_label-success">Berhasil</span>';
            case 'invalid':
                return '<span class="tbr_label tbr_label-danger">Gagal</span>';
            case 'process':
                return '<span class="tbr_label tbr_label-primary">Diproses</span>';
            default:
                return '';
        }
    }

    protected function statusLabelText($status)
    {
        switch ($status) {
            case 'waiting':
                return 'Menunggu';
            case 'valid':
                return 'Berhasil';
            case 'invalid':
                return 'Gagal';
            case 'process':
                return 'Diproses';
            default:
                return '';
        }
    }
}
