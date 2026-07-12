<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Services\Admin\AuthService;

class AuthController extends Controller
{
    protected $authService;

    public function __construct(AuthService $authService)
    {
        $this->authService = $authService;
    }

    // Tampilkan form login
    public function showAdminLogin()
    {
        if (Auth::check()) {
            $user = Auth::user();
            if (in_array($user->role, ['admin', 'superadmin'])) {
                return redirect('/admin/dashboard');
            }
            return redirect('/dashboard');
        }
        return view('admin.login');
    }

    // Proses login admin
    public function adminLogin(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $user = Auth::user();
            
            // Cek apakah rolenya admin atau superadmin
            if (in_array($user->role, ['admin', 'superadmin'])) {
                $request->session()->regenerate();
                return redirect('/admin/dashboard');
            }
            
            // Jika bukan admin, logout paksa
            Auth::logout();
            return back()->withErrors(['email' => 'Anda tidak memiliki akses admin.']);
        }

        return back()->withErrors(['email' => 'Kredensial yang diberikan tidak cocok dengan data kami.']);
    }

    // Tampilkan form register
    public function showAdminRegister()
    {
        return view('admin.register');
    }

    // Proses register admin
    public function adminRegister(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $this->authService->registerAdmin($request->all());

        return back()->with('success', 'Akun admin berhasil didaftarkan!');
    }

    // Logout
    public function logout(Request $request)
    {
        $isAdmin = false;
        if (Auth::check()) {
            $isAdmin = in_array(Auth::user()->role, ['admin', 'superadmin']);
        }

        Auth::logout();
        
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        if ($isAdmin) {
            return redirect('/login-admin');
        }
        
        return redirect('/ppdb');
    }
}
