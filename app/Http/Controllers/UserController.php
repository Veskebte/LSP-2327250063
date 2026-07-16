<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
class UserController extends Controller
{
    public function index()
    {
        $users = User::latest()->paginate(10);

        // dd($users);

        return view(
            'admin.users.index',
            compact('users')
        );

    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,approved,rejected'
        ]);

        $user = User::findOrFail($id);

        $user->status = $request->status;

        $user->save();

        return redirect()
            ->route('admin.users.show', $id)
            ->with('success', 'Status akun berhasil diperbarui.');
    }

    public function show($id)
    {
        $user = User::findOrFail($id);

        return view(
            'admin.users.show',
            compact('user')
        );
    }
}
