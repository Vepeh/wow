<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $data = $request->validate([
            'nis' => 'required',
            'nama_anggota' => 'required',
            'kelas' => 'required',
            'jurusan' => 'required',
            'username' => 'required',
            'password' => 'required',
        ]);
        $data['password'] = bcrypt($data['password']);
        User::create($data);

        return redirect('/');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'loginus' => 'required',
            'loginpw' => 'required',
        ]);
        if (auth()->attempt([
            'username' => $data['loginus'],
            'password' => $data['loginpw']])) {
            $request->session()->regenerate();
            if (auth()->user()->role == 'admin') {
                return redirect('/admin/books');
            } else {
                return redirect('home');
            }

        }

        return redirect('/');

    }

    public function logout()
    {
        Auth::logout();

        return redirect('/');

    }
}
