<?php

namespace App\Http\Controllers;

use App\Exports\EwalletsExport;
use App\Http\Requests\Ewallet\TopUpRequest;
use App\Http\Requests\Ewallet\ValidatePinRequest;
use App\Http\Services\EwalletService;
use App\Http\Services\MerchantService;
use App\Models\Ewallet;
use App\Models\EwalletTransaction;
use App\Models\Merchant;
use App\Models\Student;
use App\Notifications\EwalletTransactionNotification;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Facades\Excel;
use Psr\Container\ContainerExceptionInterface;
use Psr\Container\NotFoundExceptionInterface;
use Yajra\DataTables\Facades\DataTables;

class EwalletController extends Controller
{
    /** Menampilkan halaman list ewallet */
    public function index()
    {
        return view('ewallet.index');
    }

    /**
     * Define method for supplying widget data on ewallet.
     */
    public function ewalletWidget(Request $request)
    {
        try {
            return response()->json(
                $this->ewalletBalanceArray(
                    $request->is_active == 'active' ? 1 : ($request->is_active == 'inactive' ? 0 : null),
                    $request->ewalletable == 'santri' ? 'App\Models\Student' : ($request->ewalletable == 'merchant' ? 'App\Models\Merchant' : null),
                )
            );
        } catch (\Throwable $th) {
            info($th);

            return response()->json([
                'message' => 'Terjadi kesalahan saat memuat data.',
            ], 500);
        }
    }

    public function ewalletBalance($is_active, $ewalletable): int
    {
        try {
            return Ewallet::when($ewalletable !== null, function ($query) use ($ewalletable) {
                return $query->where('ewalletable_type', $ewalletable);
            })
                ->when($is_active !== null, function ($query) use ($is_active) {
                    return $query->where('is_active', $is_active);
                })
                ->sum('total_balance');
        } catch (\Throwable $th) {
            info($th);

            return 0;
        }
    }

    protected function ewalletBalanceArray($is_active, $ewalletable)
    {
        try {
            return [
                'totalBalances' => $ewalletable == null
                    ? rupiah($this->ewalletBalance($is_active, 'App\Models\Merchant') + $this->ewalletBalance($is_active, 'App\Models\Student'), false)
                    : rupiah($this->ewalletBalance($is_active, $ewalletable), false),
                'merchantBalances' => $ewalletable != 'App\Models\Student'
                    ? rupiah($this->ewalletBalance($is_active, 'App\Models\Merchant'), false)
                    : rupiah(0, false),
                'studentBalances' => $ewalletable != 'App\Models\Merchant'
                    ? rupiah($this->ewalletBalance($is_active, 'App\Models\Student'), false)
                    : rupiah(0, false),
            ];
        } catch (\Throwable $th) {
            info($th);

            return [
                'totalBalances' => 0,
                'merchantBalances' => 0,
                'studentBalances' => 0,
            ];
        }
    }

    protected function ewalletListExample(Request $request)
    {
        $columns = [
            'id',
            'unique_id',
            'ewallet_user_name',
            'ewallet_user_type',
            'total_saldo',
            'ewallet_transactions_count',
            'is_active',
        ];

        $start = $request->input('start');
        $limit = $request->input('length');
        $prefix = DB::getTablePrefix();

        $ewallet = Ewallet::select([
            'ewallets.id',
            'ewallets.unique_id',
            'ewallets.ewalletable_id',
            'ewallets.ewalletable_type',
            'ewallets.is_active',
            DB::raw("CASE
                WHEN {$prefix}ewallets.ewalletable_type = 'App\\Models\\Student' THEN {$prefix}student_grades.fullname
                ELSE {$prefix}merchants.name
            END as ewallet_user_name"),
            DB::raw("COUNT({$prefix}ewallet_transactions.id) as ewallet_transactions_count"),
        ])
            ->leftJoin('ewallet_transactions', 'ewallets.id', '=', 'ewallet_transactions.ewallet_id')
            ->leftJoin('ewallet_transaction_details', 'ewallet_transactions.id', '=', 'ewallet_transaction_details.ewallet_transaction_id')
            ->leftJoin('students', function ($join) {
                $join->on('ewallets.ewalletable_id', '=', 'students.id')
                    ->where('ewallets.ewalletable_type', 'App\Models\Student')
                    ->leftJoin('student_grades', function ($join) {
                        $join->on('students.id', '=', 'student_grades.student_id')
                            ->where('student_grades.grade_status', 'active');
                    });
            })
            ->leftJoin('merchants', function ($join) {
                $join->on('ewallets.ewalletable_id', '=', 'merchants.id')
                    ->where('ewallets.ewalletable_type', 'App\Models\Merchant');
            })
            ->groupBy(['ewallets.id', 'student_grades.fullname', 'merchants.name']);

        $data['recordsTotal'] = $ewallet->get()->count();

        if ($request->input('search.value')) {
            $search = $request->input('search.value');

            $ewallet->where(function ($query) use ($search) {
                $query->where('ewallets.unique_id', 'like', '%'.$search.'%');
            });
        }

        $data['recordsFiltered'] = $ewallet->get()->count();

        $order = $request->input('order.0.column') ?? 1;
        $sort_by = $request->input('order.0.dir') ?? 'asc';

        $ewallet->orderBy($columns[$order], $sort_by);

        $ewallet->offset($start)->limit($limit);

        $data['draw'] = $request->input('draw');

        $ewallets = $ewallet->get();
        $data['data'] = [];

        foreach ($ewallets as $e) {
            $data['data'][] = [
                $e->id,
                $e->unique_id,
                $e->ewallet_user_name,
                $e->ewallet_user_type,
                rupiah($e->total_balance, false),
                $e->ewallet_transactions_count,
                $e->is_active ? 'Aktif' : 'Nonaktif',
            ];
        }

        return response()->json($data);
    }

    public function ewalletListAmar(Request $request)
    {
        $prefix = DB::getTablePrefix();

        return datatables()->of(
            Ewallet::select([
                'ewallets.id',
                'ewallets.unique_id',
                'ewallets.ewalletable_id',
                'ewallets.ewalletable_type',
                'ewallets.ewalletable_name',
                'ewallets.is_active',
                'ewallets.total_balance',
                DB::raw("COUNT({$prefix}ewallet_transactions.id) as ewallet_transactions_count"),
            ])
                ->leftJoin('ewallet_transactions', 'ewallets.id', '=', 'ewallet_transactions.ewallet_id')
                ->groupBy('ewallets.id')
        )
            ->addIndexColumn()
            ->editColumn('unique_id', fn (Ewallet $ewallet) => view('ewallet._partials.datatables.id', compact('ewallet')))
            ->editColumn('ewalletable_type', fn ($ewallet) => view('ewallet._partials.datatables.user', ['ewallet' => $ewallet]))
            ->editColumn('total_balance', fn ($ewallet) => rupiah($ewallet->total_balance, false))
            ->editColumn('is_active', fn ($ewallet) => view('ewallet._partials.datatables.status', ['ewallet' => $ewallet]))
            ->editColumn('action', fn ($ewallet) => view('ewallet._partials.datatables.actions', ['ewallet' => $ewallet]))
            ->filter(function (Builder $query) use ($request) {
                $activeFilter = $request->input('ewallet');
                $ewalletableFilter = $request->input('ewalletable');

                if ($activeFilter) {
                    if ($activeFilter == 'active') {
                        $query->where('ewallets.is_active', 1);
                    } else {
                        $query->where('ewallets.is_active', 0);
                    }
                }

                if ($ewalletableFilter) {
                    if ($ewalletableFilter == 'santri') {
                        $query->where('ewallets.ewalletable_type', 'App\Models\Student');
                    } elseif ($ewalletableFilter == 'merchant') {
                        $query->where('ewallets.ewalletable_type', 'App\Models\Merchant');
                    }
                }

                $search = $request->input('search.value');

                if ($search) {
                    $query->where(function (Builder $query) use ($search) {
                        $query->orWhere('ewallets.unique_id', 'like', '%'.$search.'%')
                            ->orWhere('ewallets.ewalletable_name', 'like', '%'.$search.'%');
                    });
                }
            })
            ->make(true);
    }

    /** Menampilkan data list ewallet */
    public function ewalletList(Request $request)
    {
        // return $this->ewalletListExample($request);
        return $this->ewalletListAmar($request);
    }

    /** Kolom yang dapat di sorting pada list data ewallet */
    protected function orderCol(Request $request)
    {
        $column = [
            'id',
            'id',
            'unique_id',
            'full_name',
            'owned',
            'balance',
            'transaction',
            'ewallet_status',
        ];

        if (! empty($request->input('order.0.column'))) {
            return $column[$request->order[0]['column']];
        }

        return 'id';
    }

    /** Menampilkan detail ewallet */
    public function detail(Ewallet $ewallet)
    {
        return view('ewallet.detail', [
            'ewallet' => $ewallet,
            'student' => $ewallet->ewalletable,
        ]);
    }

    /** Menampilkan halaman pengaturan eWallet */
    public function setting(Ewallet $ewallet)
    {
        return view('ewallet.setting', [
            'ewallet' => $ewallet,
            'student' => $ewallet->ewalletable,
        ]);
    }

    /** Update status eWallet */
    public function updateSetting(Request $request, Ewallet $ewallet)
    {
        $this->validate($request, [
            'is_active' => 'required|boolean',
        ]);

        try {
            $ewallet->update([
                'is_active' => $request->input('is_active'),
            ]);

            return response()->json([
                'message' => 'Data berhasil diupdate.',
            ]);
        } catch (\Throwable $th) {
            info($th->getMessage());

            return response()->json([
                'message' => 'Data gagal diupdate.',
            ], 500);
        }
    }

    /** Mengirim email reset pin */
    public function sendEmailResetPin(Ewallet $ewallet)
    {
        try {
            $token = Str::random(10);
            $email_expired = now()->addMinutes(60); // 1 jam
            $student = $ewallet->ewalletable;

            $student->ewallet()->update([
                'reset_pin_token' => Hash::make($token),
                'reset_pin_expired' => $email_expired,
            ]);

            RateLimiter::attempt(
                'send-message:'.$student->id,
                $perMinute = 6,
                function () use ($student, $token) {
                    $student->sendEmailResetPinNotification($token);
                }
            );

            if (RateLimiter::tooManyAttempts('send-message:'.$student->id, $perMinute = 6)) {
                $seconds = RateLimiter::availableIn('send-message:'.$student->id);

                setcookie('reset-pin-throttle-end-'.$student->id, now()->addSeconds($seconds), time() + $seconds, '/');
                throw new \Exception('', 500);
            }

            return response()->json([
                'message' => 'Email reset pin berhasil terkirim.',
            ], 200);
        } catch (\Throwable $th) {
            info($th->getMessage());

            return response()->json([
                'redirect' => route('ewallet.setting', ['ewallet' => $ewallet->id]),
                'message' => 'Email reset pin gagal dikirim.',
            ], 500);
        }
    }

    /** Data transaksi ewallet untuk table serverside */
    public function transactionList(Request $request, Ewallet $ewallet)
    {
        if ($ewallet->ewalletable instanceof Student) {
            $ewalletTransactions = $ewallet->ewalletTransactions()->get();

            $purchaseTransactions = EwalletTransaction::whereHas('ewalletTransactionDetail', function ($query) use ($ewallet) {
                return $query->where('ewallet_id', $ewallet->id);
            })->get();

            $ewalletTransactions = $ewalletTransactions->merge($purchaseTransactions)->sortByDesc('created_at');
        } else {
            $ewalletTransactions = $ewallet->ewalletTransactions()->get()->sortByDesc('created_at');
        }

        return DataTables::collection($ewalletTransactions)
            ->addIndexColumn()
            ->editColumn('name', function (EwalletTransaction $ewalletTransaction) use ($ewallet) {
                if ($ewalletTransaction->type == 'purchase') {
                    if ($ewallet->ewalletable instanceof Student) {
                        if ($ewalletTransaction->ewalletTransactionDetail()->exists()) {
                            return 'Pembelian - '.$ewalletTransaction->ewallet->ewalletable->merchant_name;
                        } elseif (! $ewalletTransaction->ewalletTransactionDetail()->exists()) {
                            return 'Pembelian - Belum ditentukan';
                        }
                    } elseif ($ewallet->ewalletable instanceof Merchant) {
                        if ($ewalletTransaction->ewalletTransactionDetail()->exists()) {
                            return 'Penjualan - '.$ewalletTransaction->ewallet_belongs_name;
                        } elseif (! $ewalletTransaction->ewalletTransactionDetail()->exists()) {
                            return 'Penjualan - Belum ditentukan';
                        }
                    }
                } else {
                    return $ewalletTransaction->name;
                }
            })
            ->editColumn('created_at', function ($query) {
                return formatDate($query->created_at, 'd F Y, H:i');
            })
            ->editColumn('total_items_price', fn (EwalletTransaction $ewalletTransaction) => rupiah($ewalletTransaction->total_items_price, false))
            ->editColumn('status', function ($query) {
                return $this->statusLabel($query->status);
            })
            ->addColumn('action', function (EwalletTransaction $ewalletTransaction) {
                return MerchantService::editButton($ewalletTransaction);
            })
            ->rawColumns(['status', 'action'])
            ->make(true);
    }

    /** Mengkonveri status pembayaran ke label html */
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

    /** Print qrcode */
    public function qrCodePrint(Ewallet $ewallet)
    {
        return view('ewallet.qrcode-print', [
            'ewallet' => $ewallet,
        ]);
    }

    /**
     * Generate PDF for all qr codes.
     */
    public function qrCodePrintAll()
    {
        return view('ewallet.qrcode-print-all', [
            'students' => Student::get(),
        ]);
    }

    /** Menampilkan halaman detail transaksi */
    public function transactionDetail(EwalletTransaction $ewalletTransaction)
    {
        $ewallet = $ewalletTransaction->ewallet;

        if ($ewallet->ewalletable_type == 'App\Models\Student') {
            return view('ewallet.transaction-detail.index', [
                'ewalletStatus' => $this->statusLabel($ewalletTransaction->status),
                'ewallet' => $ewallet,
                'ewalletTransaction' => $ewalletTransaction,
                'latestStudentGrade' => $ewallet->ewalletable->studentGrades()->latest()->first(),
            ]);
        } elseif ($ewallet->ewalletable_type == 'App\Models\Merchant') {
            return view('ewallet.transaction-detail.index', [
                'ewalletStatus' => $this->statusLabel($ewalletTransaction->status),
                'ewallet' => $ewallet,
                'ewalletTransaction' => $ewalletTransaction,
            ]);
        }
    }

    /** Mengupdate status transaksi */
    public function transactionUpdate(Request $request, EwalletTransaction $ewalletTransaction)
    {
        $request->validate([
            'status' => ['required', Rule::in(['valid', 'invalid', 'process', 'waiting'])],
            'invalid_note' => ['required_if:status,invalid'],
        ], [
            'invalid_note.required_if' => 'Kolom catatan wajib untuk diisi.',
        ]);

        try {
            $ewalletTransaction->update([
                'status' => $request->status,
                'invalid_note' => $request->invalid_note,
            ]);

            $ewalletTransaction->ewallet->update([
                'total_balance' => $ewalletTransaction->ewallet->total_saldo,
            ]);

            return response()->json([
                'message' => 'Status transaksi berhasil diubah',
            ]);
        } catch (\Exception $e) {
            info($e->getMessage());

            return response()->json([
                'message' => 'Status transaksi gagal diubah',
            ], 500);
        }
    }

    /* Membuat function isi saldo dengan cash */
    public function topUp(Ewallet $ewallet, TopUpRequest $request)
    {
        try {
            if ($ewallet->is_active != 1) {
                return response()->json([
                    'message' => 'Ewallet tidak aktif.',
                ], 500);
            }

            DB::beginTransaction();

            $transaction = $ewallet->ewalletTransactions()->create([
                'code' => EwalletService::generateTransactionCode('income', $ewallet->ewalletable),
                'name' => 'Isi saldo',
                'amount' => str_replace('.', '', $request->amount),
                'status' => 'valid',
                'type' => 'income',
                'payment_method' => 'Cash',
                'payment_account' => 'Cash',
                'payment_on_behalf_of' => request()->user()->name,
                'transfer_news_number' => null,
            ]);

            if ($ewallet->ewalletable_type == 'App\Models\Student') {
                $ewallet->ewalletable->notify(new EwalletTransactionNotification($transaction));
                auth()->user()->notify(new EwalletTransactionNotification($transaction));
            } elseif ($ewallet->ewalletable_type == 'App\Models\Merchant') {
                $ewallet->ewalletable->notify(new EwalletTransactionNotification($transaction));
                auth()->user()->notify(new EwalletTransactionNotification($transaction));
            }

            $ewallet->update([
                'total_balance' => $ewallet->total_saldo,
            ]);

            DB::commit();

            return response()->json([
                'message' => 'Isi saldo berhasil dilakukan.',
                'redirect' => route('ewallet.detail', ['ewallet' => $ewallet->id]),
            ]);
        } catch (\Throwable $th) {
            DB::rollBack();
            info($th->getMessage());

            return response()->json([
                'message' => 'Isi saldo gagal dilakukan.',
            ], 500);
        }
    }

    /**
     * Membuat function tarik saldo dengan cash
     *
     * @return JsonResponse
     *
     * @throws ContainerExceptionInterface
     * @throws NotFoundExceptionInterface
     */
    public function withdraw(Ewallet $ewallet, Request $request)
    {
        $withdraw_amount = str_replace('.', '', session()->get('withdraw_amount'));

        try {
            if ($ewallet->total_saldo < str_replace('.', '', $withdraw_amount)) {
                return response()->json([
                    'message' => 'Saldo tidak mencukupi.',
                    'redirect' => route('ewallet.detail', ['ewallet' => $ewallet->id]),
                ], 500);
            }

            if ($ewallet->is_active != 1) {
                if ($ewallet->ewalletable_type == 'App\Models\Student' && $ewallet->ewalletable->student_status != 'inactive') {
                    return response()->json([
                        'message' => 'Ewallet tidak aktif.',
                    ], 500);
                }
            }

            DB::beginTransaction();

            $transaction = $ewallet->ewalletTransactions()->create([
                'code' => EwalletService::generateTransactionCode('expense', $ewallet->ewalletable),
                'name' => 'Tarik saldo',
                'amount' => $withdraw_amount,
                'status' => 'valid',
                'type' => 'expense',
                'payment_method' => 'Cash',
                'payment_account' => 'Cash',
                'payment_on_behalf_of' => request()->user()->name,
                'transfer_news_number' => null,
            ]);

            // Sending emails to the officer and the student
            if ($ewallet->ewalletable_type == 'App\Models\Student') {
                $ewallet->ewalletable->notify(new EwalletTransactionNotification($transaction));
                auth()->user()->notify(new EwalletTransactionNotification($transaction));
            } elseif ($ewallet->ewalletable_type == 'App\Models\Merchant') {
                $ewallet->ewalletable->notify(new EwalletTransactionNotification($transaction));
                auth()->user()->notify(new EwalletTransactionNotification($transaction));
            }

            $ewallet->update([
                'total_balance' => $ewallet->total_saldo,
            ]);

            DB::commit();

            // Clearing sessions after success
            session()->forget('withdraw_amount');

            return response()->json([
                'message' => 'Tarik saldo berhasil dilakukan.',
                'redirect' => route('ewallet.detail', ['ewallet' => $ewallet->id]),
            ]);
        } catch (\Throwable $th) {
            DB::rollBack();
            info($th->getMessage());

            return response()->json([
                'message' => 'Tarik saldo gagal dilakukan.',
            ], 500);
        }
    }

    /**
     * function for validating when withdraw is confirmed
     *
     * @return JsonResponse
     */
    public function validatePinConfirm(Ewallet $ewallet, TopUpRequest $request)
    {
        session(['withdraw_amount' => $request->amount]);

        return response()->json([
            'message' => 'Mengarahkan ke halaman masuk pin.',
            'redirect' => route('ewallet.validatePinView', $ewallet),
        ]);
    }

    /**
     * function for providing the view for pin confirmation
     *
     * @return Application|Factory|View
     */
    public function validatePinView(Ewallet $ewallet)
    {
        return view('ewallet.validate-pin', compact('ewallet'));
    }

    /**
     * function for validating pin when withdrawing.
     */
    public function validatePin(Ewallet $ewallet, ValidatePinRequest $request)
    {
        try {
            if ($ewallet->pin == $request->pin) {
                return response()->json([
                    'message' => 'Pin benar.',
                ]);
            } else {
                if ($request->cookie('validate-pin') <= 2) {
                    Cookie::queue('validate-pin', $request->cookie('validate-pin') + 1, 1);

                    return response()->json([
                        'message' => 3 - $request->cookie('validate-pin') == 1 ? 'Pin tidak cocok! Coba kesempatan terakhir.' : 'Pin tidak cocok! Coba dalam '.(3 - $request->cookie('validate-pin')).' kali kesempatan.',
                    ], 500);
                } else {
                    Cookie::queue('validate-pin', 0, 1);
                    $ewallet->update(['is_active' => 0]);

                    return response()->json([
                        'message' => 'Terlalu banyak percobaan. Silahkan coba lagi nanti.',
                        'redirect' => route('ewallet.blockedPinView', ['ewallet' => $ewallet->id]),
                    ], 500);
                }
            }
        } catch (\Throwable $th) {
            info($th->getMessage());

            return response()->json([
                'message' => 'Pin gagal divalidasi.',
            ], 500);
        }
    }

    public function blockedPinView(Ewallet $ewallet)
    {
        try {
            return view('ewallet.blocked-pin', compact('ewallet'));
        } catch (\Throwable $th) {
            info($th);

            abort(500);
        }
    }

    public function export(Request $request)
    {
        $ewallets = Ewallet::when($request->ewallet_status != null, function ($query) use ($request) {
            return $query->where('is_active', $request->ewallet_status == 'active' ? 1 : ($request->ewallet_status == 'inactive' ? 0 : null));
        })
            ->when($request->ewallet_member != null, function ($query) use ($request) {
                return $query->where(
                    'ewalletable_type',
                    $request->ewallet_member == 'merchant'
                        ? 'App\Models\Merchant'
                        : ($request->ewallet_member == 'santri'
                            ? 'App\Models\Student'
                            : null)
                );
            })
            ->orderBy('created_at', 'desc')
            ->get();

        /** Get status suffix */
        if ($request->ewallet_status !== null) {
            if ($request->ewallet_status == 'active') {
                $statusSuffix = 'Aktif';
            } elseif ($request->ewallet_status == 'inactive') {
                $statusSuffix = 'Nonaktif';
            } else {
                $statusSuffix = 'Semua Status';
            }
        } else {
            $statusSuffix = 'Semua Status';
        }

        /** Get user suffix */
        if ($request->ewallet_member !== null) {
            if ($request->ewallet_member == 'merchant') {
                $memberSuffix = 'Merchant';
            } elseif ($request->ewallet_member == 'santri') {
                $memberSuffix = 'Santri';
            } else {
                $memberSuffix = 'Semua Pengguna';
            }
        } else {
            $memberSuffix = 'Semua Pengguna';
        }

        return Excel::download(new EwalletsExport($ewallets, $memberSuffix, $statusSuffix), 'Laporan Saldo Akhir - '.$memberSuffix.' - '.$statusSuffix.'.xlsx');
    }

    public function resetPin(Ewallet $ewallet, ValidatePinRequest $request)
    {
        try {
            $ewallet->update(['pin' => $request->pin]);

            return response()->json([
                'message' => 'Pin berhasil direset.',
            ]);
        } catch (\Throwable $th) {
            info($th);

            abort(500);
        }
    }
}
