<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMerchantRequest;
use App\Http\Requests\UpdateMerchantRequest;
use App\Models\Ewallet;
use App\Models\Merchant;
use App\Notifications\MerchantRegisteredNotification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

class MerchantController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        try {
            return view('merchant.index');
        } catch (\Throwable $th) {
            info($th);

            abort(500);
        }
    }

    /**
     * Define DataTables for merchant.
     */
    public function list(Request $request): JsonResponse
    {
        try {
            return DataTables::collection(Merchant::get())
                ->addIndexColumn()
                ->editColumn('is_blocked', fn(Merchant $merchant) => !$merchant->is_blocked ? "<span class='tbr_label tbr_label-success'>Active</span>" : "<span class='tbr_label tbr_label-danger'>Nonactive</span>")
                ->editColumn('created_at', fn(Merchant $merchant) => $merchant->created_at->translatedFormat('d F Y'))
                ->addColumn(
                    'actions',
                    fn(Merchant $merchant) => "
                <div class='actions d-flex justify-content-center'>
                <a href='" .
                        route('merchant.edit', $merchant->id) .
                        "' class='modal-with-zoom-anim ws-normal'>
                <img src='" .
                        asset('assets/svg/icons/data_detail.svg') .
                        "' alt='Detail'>
                </a>
                </div>",
                )
                ->rawColumns(['is_blocked', 'actions'])
                ->make(true);
        } catch (\Throwable $th) {
            info($th);

            return response()->json(
                [
                    'message' => 'Internal Server Error',
                ],
                500,
            );
        }
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        try {
            return view('merchant.create', [
                'unique_number' => $this->generateUniqueNumber(),
            ]);
        } catch (\Throwable $th) {
            info($th);

            abort(500);
        }
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreMerchantRequest $request)
    {
        try {
            DB::beginTransaction();

            $generatedPassword = substr(bcrypt($request->email), -8);

            $merchant = Merchant::create(
                $request->validated() + [
                    'unique_number' => $this->generateUniqueNumber(),
                    'password' => bcrypt($generatedPassword),
                ],
            );

            $merchant->notify(new MerchantRegisteredNotification($merchant, $generatedPassword));

            DB::commit();

            return response()->json([
                'message' => 'Berhasil disimpan.',
                'redirect' => route('merchant.index'),
            ]);
        } catch (\Throwable $th) {
            info($th);

            return response()->json(
                [
                    'message' => 'Gagal disimpan.',
                ],
                500,
            );
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(Merchant $merchant)
    {
        try {
            return view('merchant.detail', compact('merchant'));
        } catch (\Throwable $th) {
            info($th);

            abort(500);
        }
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateMerchantRequest $request, Merchant $merchant)
    {
        try {
            DB::beginTransaction();

            $merchant->update($request->validated());

            if ($request->is_blocked) {
                Ewallet::where('unique_id', $merchant->unique_number)
                    ->first()
                    ->update([
                        'is_active' => 0,
                    ]);
            } elseif (!$request->is_blocked) {
                Ewallet::where('unique_id', $merchant->unique_number)
                    ->first()
                    ->update([
                        'is_active' => 1,
                    ]);
            }

            DB::commit();

            return response()->json([
                'message' => 'Berhasil disimpan.',
                'redirect' => route('merchant.index'),
            ]);
        } catch (\Throwable $th) {
            info($th);

            return response()->json(
                [
                    'message' => 'Gagal disimpan.',
                ],
                500,
            );
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }

    /**
     * Generate unique number for merchant.
     */
    protected function generateUniqueNumber(): string
    {
        $merchantCount = Merchant::whereYear('created_at', today()->format('Y'))->max('id');
        $uniqueNumber = today()->format('Y') . str_pad($merchantCount + 1, 3, '0', STR_PAD_LEFT);

        return $uniqueNumber;
    }
}
