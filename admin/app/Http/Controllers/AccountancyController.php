<?php

namespace App\Http\Controllers;

use App\Models\Accountancy;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Lang;
use App\Http\Requests\AccountancyRequest;
use App\Http\Services\AccountancyService;

class AccountancyController extends Controller
{
    /**
     * @var array
     */
    protected $datatable_data = [];

    /**
     * @var int
     */
    protected $level = 0;

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $accounts = Accountancy::all();
        return view('accountancy.index', compact('accounts'));
    }

    /**
     * Menampilkan listing accountancy
     *
     * @return void
     */
    public function list()
    {
        $ac = Accountancy::where('is_parent', 1)->where('parent_id', NULL)->get();
        $this->getChild($ac);
        $accounts = $this->datatable_data;

        $no = 0;
        $data = array();
        foreach ($accounts as $account) {
            $account = new Accountancy($account);
            $editUrl = route('accountancy.edit', ['accountancy' => $account->id]);
            $deleteUrl = route('accountancy.showDestroy', ['accountancy' => $account->id]);
            $detailIcon = url('/assets/svg/icons/data_detail.svg');
            $destroyIcon = url('/assets/svg/icons/data_destroy.svg');
            $childIcon = url('/assets/svg/icons/Child.svg');

            $no++;
            $row = array();
            $row[] = $no;
            $row[] = AccountancyService::getName($account, $childIcon);
            $row[] = AccountancyService::getGroup($account->group);
            $row[] = AccountancyService::getAction($account, $editUrl, $deleteUrl, $detailIcon, $destroyIcon);
            $data[] = $row;
        }

        $output = array("data" => $data);
        return response()->json($output);
    }

    /**
     * Logic treeview
     *
     * @param  mixed $data
     * @return void
     */
    protected function getChild($data)
    {
        if ($data->count() > 0) {
            foreach ($data as $item) {
                $this->datatable_data[] = array_merge($item->toArray(), [
                    'level' => $this->level
                ]);

                if ($item->childs->count() > 0) {
                    $this->level++;
                    $this->getChild($item->childs);
                }
            }
            $this->level--;
        }
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(AccountancyRequest $request)
    {
        try {
            Accountancy::create($request->validated());

            return response()->json(['message' => Lang::get('admin.create-success')], 200);
        } catch (\Throwable $th) {
            Log::info($th->getMessage());
            return response()->json(['message' => Lang::get('admin.create-failed')], 500);
        }
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Accountancy  $accountancy
     * @return \Illuminate\Http\Response
     */
    public function edit(Accountancy $accountancy)
    {
        $accounts = Accountancy::all();
        return view('accountancy.edit', compact('accountancy', 'accounts'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Accountancy  $accountancy
     * @return \Illuminate\Http\Response
     */
    public function update(AccountancyRequest $request, Accountancy $accountancy)
    {
        try {
            $accountancy->update($request->validated());

            return response()->json(['message' => 'Data berhasil diupdate.'], 200);
        } catch (\Throwable $th) {
            Log::info($th->getMessage());
            return response()->json(['message' => 'Data gagal diupdate.'], 500);
        }
    }

    /**
     * Menampilkan view hapus akun
     *
     * @param  mixed $accountancy
     * @return void
     */
    public function showDestroy(Accountancy $accountancy)
    {
        return view('accountancy.delete.delete', [
            'accountancy' => $accountancy
        ]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Accountancy  $accountancy
     * @return \Illuminate\Http\Response
     */
    public function destroy(Accountancy $accountancy)
    {
        try {
            $accountancy->delete();

            session()->flash('delete', 'success');

            return response()->json([
                'message' => Lang::get('admin.delete-success'),
                'redirect' => route('accountancy.index')
            ]);
        } catch (\Throwable $th) {
            Log::info($th->getMessage());
            return response()->json(['message' => 'Data gagal dihapus dari basis data'], 500);
        }
    }

    /**
     * Menampilkan view delegasi anak akun ke induk akun yang lain
     *
     * @param  mixed $accountancy
     * @return void
     */
    public function showDelegateChild(Accountancy $accountancy)
    {
        $this->getChild($accountancy->childs);

        return view('accountancy.delete.delegate-child', [
            'accountancy' => $accountancy,
            'accountancies' => Accountancy::when($accountancy->parent_id === NULL, function ($query) use ($accountancy) {
                $query
                    ->whereNull('parent_id')
                    ->where('id', '!=', $accountancy->id);
            })
                ->when($accountancy->parent_id, function ($query) use ($accountancy) {
                    $query
                        ->whereNotNull('parent_id')
                        ->where('id', '!=', $accountancy->id)
                        ->whereNotIn('id', collect($this->datatable_data)->pluck('id')->toArray());
                })
                ->get()
        ]);
    }

    /**
     * Mendelegasikan anak akun dan hapus akun
     *
     * @param  mixed $request
     * @param  mixed $accountancy
     * @return void
     */
    public function delegateChild(Request $request, Accountancy $accountancy)
    {
        $this->validate(
            $request,
            ['parent_id' => 'required'],
            ['parent_id.required' => 'Kolom pilih induk wajib untuk dipilih.'],
        );

        try {
            foreach ($accountancy->childs as $key => $account) {
                $account->update(['parent_id' => $request->parent_id]);
            }

            $accountancy->delete();

            session()->flash('delete', 'success');

            return response()->json([
                'message' => Lang::get('admin.delete-success'),
                'redirect' => route('accountancy.index')
            ]);
        } catch (\Throwable $th) {
            Log::info($th->getMessage());
            return response()->json(['message' => 'Data gagal dihapus dari basis data'], 500);
        }
    }
}
