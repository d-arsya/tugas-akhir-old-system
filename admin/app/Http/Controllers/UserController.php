<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Requests\UserRequest;
use App\Http\Services\UserService;
use Illuminate\Support\Facades\Log;
use App\Http\Services\RegistrantService;
use App\Models\Merchant;
use App\Notifications\CreatePasswordNotification;
use App\Notifications\MerchantRegisteredNotification;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(User::class, 'user');
    }

    /** Display a listing of the resource. */
    public function index()
    {
        return view('user.index');
    }

    /** Display a list of majors. */
    public function list(Request $request)
    {
        if ($request->user()->cannot('viewAny', User::class)) {
            abort(403, 'THIS ACTION IS UNAUTHORIZED.');
        }

        $users = User::where('role', '!=', 'SuperAdmin')->latest()
            ->get();

        $no = 0;
        $data = array();
        foreach ($users as $user) {
            $editUrl = route('user.edit', ['user' => $user->id]);
            $deleteUrl = route('user.destroy', ['user' => $user->id]);
            $detailIcon = url('/assets/svg/icons/data_detail.svg');
            $destroyIcon = url('/assets/svg/icons/data_destroy.svg');

            $actions = "<div class=\"actions\">
                <a href='{$editUrl}' class='mr-2'>
                    <img src='{$detailIcon}' alt='Detail' />
                </a>
                <a
                    href=\"modaDelete\"
                    class=\"modal-with-zoom-anim ws-normal\"
                    onClick=\"deleteData(event, " . $user->id . ", '" . $deleteUrl . "')\">
                    <img src=\"" . $destroyIcon . "\" alt=\"Destroy\" >
                </a>
            </div>";

            $no++;
            $row = array();
            $row[] = $no;
            $row[] = $user->name;
            $row[] = $user->email;
            $row[] = $user->role;
            $row[] = RegistrantService::datatableDate($user->created_at, 'Y-m-d H:i:s', 'd F Y \j\a\m H:i');
            $row[] = UserService::getAccountStatus($user->is_blocked);
            $row[] = $actions;
            $data[] = $row;
        }

        $output = array("data" => $data);
        return response()->json($output);
    }

    /** Show the form for creating a new resource. */
    public function create()
    {
        return view('user.create');
    }

    /** Store a newly created resource in storage. */
    public function store(UserRequest $request)
    {
        try {
            $user = User::create($request->validated());
            $user->notify(new CreatePasswordNotification($user));

            return response()->json(['message' => 'Data berhasil disimpan ke dalam basis data.'], 200);
        } catch (\Throwable $th) {
            optional($user)->delete();
            Log::info($th->getMessage());
            return response()->json(['message' => 'Terjadi kesalahan. Data gagal disimpan ke dalam basis data.'], 500);
        }
    }

    /** Show the form for editing the specified resource. */
    public function edit(User $user)
    {
        return view('user.edit', compact('user'));
    }

    /** Update the specified resource in storage. */
    public function update(UserRequest $request, User $user)
    {
        try {
            $user->update($request->validated());

            return response()->json(['message' => 'Data berhasil diupdate.'], 200);
        } catch (\Throwable $th) {
            Log::info($th->getMessage());
            return response()->json(['message' => 'Data gagal diupdate.'], 500);
        }
    }

    /** Remove the specified resource from storage. */
    public function destroy(User $user)
    {
        try {
            $user->delete();

            return response()->json(['message' => 'Data berhasil dihapus dari basis data.'], 200);
        } catch (\Throwable $th) {
            return response()->json(['message' => 'Data gagal dihapus dari basis data'], 500);
        }
    }
}
