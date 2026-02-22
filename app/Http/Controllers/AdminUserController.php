<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class AdminUserController extends Controller
{
    public function index()
    {
        $users = User::latest()->get();

        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        return view('admin.users.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nis' => 'required|unique:users',
            'nama_anggota' => 'required',
            'kelas' => 'required',
            'jurusan' => 'required',
            'username' => 'required|unique:users',
            'password' => 'required|min:4',
            'role' => 'required',
        ]);
        $data['password'] = bcrypt($data['password']);
        User::create($data);

        return redirect('/admin/users')->with('success', 'User created.');
    }

    public function edit(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'You cannot edit your own account.');
        }

        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $user->update($request->all());

        return redirect('/admin/users')->with('success', 'User updated.');
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'You cannot delete your own account.');
        }

        $user->delete();

        return back()->with('success', 'User deleted.');
    }
}
