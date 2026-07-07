<?php

namespace App\Http\Controllers;

use App\Http\Requests\Ewallet\ConfirmationRequest;
use App\Http\Services\EwalletService;
use App\Http\Traits\UploadTraits;
use App\Models\Ewallet;
use App\Models\EwalletTransaction;
use App\Rules\AutonumericRule;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;

class EwalletController extends Controller
{
    use UploadTraits;

    /** Menampilkan halaman pembuatan pin */
    public function createPin()
    {
        return view('e-wallet.create-pin');
    }

    /** Cek apakah pin valid atau tidak */
    public function pinValidation(Request $request)
    {
        $request->validate(['pin' => ['required', 'numeric', 'digits:6']]);

        try {
            return response()->json(['message' => 'Pin valid.'], 200);
        } catch (\Throwable $th) {
            info($th->getMessage());

            return response()->json(['message' => $th->getMessage()], 500);
        }
    }

    /** Menyimpan pin & data ewallet */
    public function storePin(Request $request)
    {
        $request->validate(
            ['pin' => ['bail', 'required', 'numeric', 'digits:6', 'confirmed']],
            ['pin.confirmed' => 'Pin tidak cocok!']
        );

        try {
            $ewallet = Ewallet::create([
                'unique_id' => $request->user()->nis,
                'pin' => $request->pin,
                'student_name' => request()->user()->studentGrades()->firstWhere('grade_status', 'active')->fullname,
                'ewalletable_name' => request()->user()->studentGrades()->firstWhere('grade_status', 'active')->fullname,
                'student_grade_level' => request()->user()->studentGrades()->firstWhere('grade_status', 'active')->level->name,
                'student_grade_number' => request()->user()->studentGrades()->firstWhere('grade_status', 'active')->grade,
                'student_father_fullname' => request()->user()->studentGrades()->firstWhere('grade_status', 'active')->father_fullname,
                'is_active' => 1,
            ]);
            $request->user()->ewallet()->save($ewallet);

            $request->session()->put('login_ewallet', true);

            return response()->json([
                'message' => 'Pin berhasil disimpan.',
                'redirect' => route('ewallet.index'),
            ], 200);
        } catch (\Throwable $th) {
            info($th->getMessage());

            return response()->json(['message' => 'Pin gagal disimpan.'], 500);
        }
    }

    /** Menampilkan halaman edit pin */
    public function editPin()
    {
        return view('e-wallet.edit-pin');
    }

    /** Memvalidasi pin sebelumnya */
    public function prevPinValidation(Request $request)
    {
        $request->validate(['pin' => ['required', 'numeric', 'digits:6']]);

        try {
            if ($request->user()->ewallet->pin != $request->pin) {
                throw (new Exception('Pin salah!', 500));
            }

            return response()->json(['message' => 'Pin valid.'], 200);
        } catch (\Throwable $th) {
            info($th->getMessage());

            return response()->json(['message' => $th->getMessage()], 500);
        }
    }

    /** Mengupdate pin */
    public function updatePin(Request $request)
    {
        $request->validate(
            ['pin' => ['required', 'numeric', 'digits:6', 'confirmed']],
            ['pin.confirmed' => 'Pin tidak cocok!']
        );

        try {
            $request->user()->ewallet()->update([
                'pin' => $request->pin,
            ]);

            return response()->json([
                'message' => 'Pin berhasil diupdate.',
                'redirect' => route('ewallet.index'),
            ], 200);
        } catch (\Throwable $th) {
            info($th->getMessage());

            return response()->json([
                'message' => 'Pin gagal diupdate.',
            ], 500);
        }
    }

    /** Mengirim email reset pin */
    public function sendEmailResetPin(Request $request)
    {
        try {
            $token = Str::random(10);
            $email_expired = now()->addMinutes(60); // 1 jam
            $student = $request->user();

            $student->ewallet()->update([
                'reset_pin_token' => Hash::make($token),
                'reset_pin_expired' => $email_expired,
            ]);

            RateLimiter::attempt(
                'send-message:' . $student->id,
                $perMinute = 6,
                function () use ($student, $token) {
                    $student->sendEmailResetPinNotification($token);
                }
            );

            if (RateLimiter::tooManyAttempts('send-message:' . $student->id, $perMinute = 6)) {
                $seconds = RateLimiter::availableIn('send-message:' . $student->id);

                setcookie('throttle-end-' . $student->id, now()->addSeconds($seconds), time() + $seconds, '/');

                return response()->json([
                    'status' => 'throttle',
                    'message' => trans('auth.throttle-email', ['seconds' => $seconds]),
                ], 500);
            }

            return response()->json([
                'message' => 'Cek email kamu ya. Kami sudah mengirimkan tautan untuk mereset pin kamu.',
                'redirect' => route('ewallet.index'),
            ], 200);
        } catch (\Throwable $th) {
            info($th->getMessage());

            return response()->json([
                'message' => 'Email gagal dikirim.',
            ], 500);
        }
    }

    /** Menampilkan halaman reset pin */
    public function showResetPinForm(Request $request, $token)
    {
        if (!Hash::check($token, $request->user()->ewallet->reset_pin_token)) {
            return redirect()->route('ewallet.index')->with([
                'error' => 'Token tidak valid.',
            ]);
        }

        if ($request->user()->ewallet->reset_pin_expired < now()) {
            return redirect()->route('ewallet.index')->with([
                'error' => 'Token sudah kadaluarsa.',
            ]);
        }

        return view('e-wallet.reset-pin', compact('token'));
    }

    /** Mengupdate pin */
    public function resetPin(Request $request)
    {
        $request->validate(
            ['pin' => ['required', 'numeric', 'digits:6', 'confirmed']],
            ['pin.confirmed' => 'Pin tidak cocok!']
        );

        try {
            $request->user()->ewallet()->update([
                'pin' => $request->pin,
                'reset_pin_token' => null,
                'reset_pin_expired' => null,
            ]);

            return response()->json([
                'message' => 'Pin berhasil diupdate.',
                'redirect' => route('ewallet.index'),
            ], 200);
        } catch (\Throwable $th) {
            info($th->getMessage());

            return response()->json([
                'message' => 'Pin gagal diupdate.',
            ], 500);
        }
    }

    /** Menampilkan halaman login */
    public function showLoginForm()
    {
        return view('e-wallet.login');
    }

    /** Melakukan aksi login */
    public function login(Request $request)
    {
        $request->validate([
            'pin' => ['required', 'numeric', 'digits:6'],
        ]);

        try {
            $student = $request->user();

            if ($request->pin != $student->ewallet->pin) {
                return response()->json([
                    'message' => 'PIN salah.',
                ], 404);
            }

            $request->session()->put('login_ewallet', true);

            return response()->json([
                'message' => 'Selamat Anda berhasil login.',
                'redirect' => route('ewallet.index'),
            ], 200);
        } catch (\Throwable $th) {
            return response()->json([
                'message' => 'Maaf Anda gagal login.',
            ], 500);
        }
    }

    /** Menampilkan dashboard ewallet */
    public function index(Request $request)
    {
        $ewalletTransactions = $request->user()->ewallet->ewalletTransactions()->get();

        $purchaseTransactions = EwalletTransaction::where('status', 'valid')->whereHas('ewalletTransactionDetail', function ($query) use ($request) {
            return $query->where('ewallet_id', $request->user()->ewallet->id);
        })->get();

        $ewalletTransactions = $ewalletTransactions->merge($purchaseTransactions);

        return view('e-wallet.index', [
            'totalSaldo' => $request->user()->ewallet->total_saldo,
            'ewalletTransactions' => $ewalletTransactions,
        ]);
    }

    /** Data transaksi ewallet untuk table serverside */
    public function transactionList(Request $request)
    {
        $ewalletTransactions = $request->user()->ewallet->ewalletTransactions()->when($request->status != null, function ($query) use ($request) {
            return $query->where('status', $request->status);
        })
            ->when($request->dateStart != null && $request->dateEnd != null, function ($query) use ($request) {
                $parsedDateStart = Carbon::createFromFormat('d/m/Y', $request->dateStart)->startOfDay();
                $parsedDateEnd = Carbon::createFromFormat('d/m/Y', $request->dateEnd)->endOfDay();

                return $query->whereBetween('created_at', [$parsedDateStart, $parsedDateEnd]);
            })->get();

        $purchaseTransactions = EwalletTransaction::where('status', 'valid')->whereHas('ewalletTransactionDetail', function ($query) use ($request) {
            return $query->where('ewallet_id', $request->user()->ewallet->id);
        })->when($request->status != null, function ($query) use ($request) {
            return $query->where('status', $request->status);
        })
            ->when($request->dateStart != null && $request->dateEnd != null, function ($query) use ($request) {
                $parsedDateStart = Carbon::createFromFormat('d/m/Y', $request->dateStart)->startOfDay();
                $parsedDateEnd = Carbon::createFromFormat('d/m/Y', $request->dateEnd)->endOfDay();

                return $query->whereBetween('created_at', [$parsedDateStart, $parsedDateEnd]);
            })->get();

        $ewalletTransactions = $ewalletTransactions->merge($purchaseTransactions)->sortByDesc('created_at');

        return DataTables::collection($ewalletTransactions)
            ->addIndexColumn()
            ->editColumn('name', fn (EwalletTransaction $ewalletTransaction) => $ewalletTransaction->name == 'Purchase' ? 'Jual Beli' : $ewalletTransaction->name)
            ->editColumn('created_at', function (EwalletTransaction $ewalletTransaction) {
                return formatDate($ewalletTransaction->created_at, 'd F Y, H:i');
            })
            ->editColumn('total_items_price', fn (EwalletTransaction $ewalletTransaction) => rupiah($ewalletTransaction->total_items_price, false))
            ->editColumn('status', function ($query) {
                return $this->statusLabel($query->status);
            })
            ->addColumn('action', function ($query) {
                $detailUrl = route('ewallet.transactionDetail', $query->id);
                $confirmUrl = route('ewallet.showConfirmationForm', $query->id);

                return EwalletService::detailTransactionButton($query->status, $detailUrl, $confirmUrl);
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

    /** Menyimpan data topup lewat transfer bank */
    public function storeTopUpBankTransfer(Request $request)
    {
        $request->validate([
            'amount' => new AutonumericRule(1000, 'nominal'),
        ]);

        try {
            $ewalletTransaction = $request->user()->ewallet->ewalletTransactions()->create([
                'code' => EwalletService::generateTransactionCode('income', $request->user()),
                'name' => 'Isi saldo',
                'type' => 'income',
                'amount' => str_replace('.', '', $request->amount),
                'status' => 'waiting',
                'payment_method' => 'Bank Transfer (Manual)',
                'payment_account' => 'BSI 9898 6652 2522 888',
                'payment_on_behalf_of' => 'Tabungan Pondok ROJA',
                'transfer_news_number' => rand(10, 99),
            ]);

            return response()->json([
                'message' => 'Transaksi berhasil dibuat.',
                'redirect' => route('ewallet.transactionDetail', $ewalletTransaction->id),
            ], 200);
        } catch (\Throwable $th) {
            info($th->getMessage());

            return response()->json([
                'message' => 'Transaksi gagal dibuat.',
            ], 500);
        }
    }

    /** Menampilkan halaman konfirmasi isi saldo */
    public function showConfirmationForm(EwalletTransaction $ewalletTransaction)
    {
        return view('e-wallet.confirmation', [
            'ewalletTransaction' => $ewalletTransaction,
        ]);
    }

    /** Mengkonfirmasi pengisian saldo */
    public function confirm(ConfirmationRequest $request, EwalletTransaction $ewalletTransaction)
    {
        try {
            $ewalletTransaction->update(array_merge(
                $request->validated(),
                [
                    'status' => 'process',
                    'payment_amount' => $ewalletTransaction->amount,
                    'payment_attachment' => $this->uploadFileToAdmin($request->file('payment_attachment')),
                ]
            ));

            return response()->json([
                'message' => 'Transaksi berhasil dikonfirmasi.',
                'redirect' => route('ewallet.index'),
            ], 200);
        } catch (\Throwable $th) {
            info($th->getMessage());

            return response()->json([
                'message' => 'Transaksi gagal dikonfirmasi.',
            ], 500);
        }
    }

    /** Menampilkan halaman tutorial isi saldo via transfer bank */
    public function topUpBankTransfer()
    {
        return view('e-wallet.top-up.bank-transfer');
    }

    /** Menampilkan halaman tutorial isi saldo via cash */
    public function topUpCash()
    {
        return view('e-wallet.top-up.cash');
    }

    /** Menampilkan halaman tutorial ambil uang via kasir */
    public function withDraw()
    {
        return view('e-wallet.withdraw');
    }

    /** Menampilkan halaman detail transaksi */
    public function transactionDetail(EwalletTransaction $ewalletTransaction)
    {
        return view('e-wallet.transaction-detail', compact('ewalletTransaction'));
    }

    /** Menampilkan halaman ewallet yang tidak aktif */
    public function showInactivePage(Request $request)
    {
        if ($request->user()->ewallet->is_active) {
            return redirect()->route('ewallet.index');
        }

        return view('e-wallet.inactive');
    }
}
