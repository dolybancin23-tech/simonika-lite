<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class LoginRegisterController extends Controller
{
    public function __construct() 
    {
        $this->middleware('guest')->except([
            'logout', 'dashboard'
        ]);
    }

    public function register() 
    {
        return view('auth.register');
    }

    public function store(Request $request) 
    {
        $request->validate([
            'name' => 'required|string|max:250',
            'email' => 'required|string|email|max:250|unique:users',
            'jabatan' => 'nullable|string|max:100',
            'password' => 'required|min:8|confirmed'
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'jabatan' => $request->jabatan,
            'password' => Hash::make($request->password),
            'role' => 'pamong'
        ]);

        $credentials = $request->only('email', 'password');
        Auth::attempt($credentials);
        $request->session()->regenerate();

        return redirect()->route('pamong.dashboard');
    }

    public function login() 
    {
        return view('auth.login');
    }

    public function authenticate(Request $request) 
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            if (Auth::user()->role === 'lurah') {
                return redirect()->route('lurah.dashboard');
            }
            return redirect()->route('pamong.dashboard');
        }

        return back()->withErrors([
            'email' => 'Kredensial tidak sesuai!',
        ])->onlyInput('email');
    }

    public function dashboard() 
    {
        if (Auth::check()) {
            if (Auth::user()->role === 'lurah') {
                return redirect()->route('lurah.dashboard');
            }
            return redirect()->route('pamong.dashboard');
        }

        return redirect()->route('login')
            ->withErrors(['email' => 'Silahkan login terlebih dahulu!'])
            ->onlyInput('email');
    }
    
    public function logout(Request $request) 
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->withSuccess('Anda berhasil logout');
    }
}