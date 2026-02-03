<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    public function showLogin()
    {
        return view('auth.custom-login');
    }

    // FIX untuk error "showLoginForm does not exist"
    public function showLoginForm()
    {
        return $this->showLogin();
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->username)->first();

        if (!$user) {
            return back()->withErrors(['username' => 'Akun tidak ditemukan']);
        }

        
        if (!Hash::check($request->password, $user->password)) {
            return back()->withErrors(['password' => 'Password salah']);
        }

        Auth::login($user);

        switch ($user->role) {
            case 'siswa':
                return redirect('/dashboard');
            case 'admin':
                return redirect('/admin/dashboard');
            case 'dudi':
                return redirect('/dudi/dashboard');
            default:
                Auth::logout();
                return back()->withErrors(['role' => 'Role tidak dikenali']);
        }
    }

    public function logout()
    {
        Auth::logout();
        return redirect('/login');
    }
}
