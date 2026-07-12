<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
// use App\Models\User;
use Illuminate\Support\Facades\Hash;
use App\Services\AuthService;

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
        return view('admin.login');
    }

    // ✅ UBAH: login() → adminLogin()
    public function adminLogin(Request $request)
    {
        // Validasi input
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:6'
        ]);

        // Coba login
        if (Auth::attempt($request->only('email', 'password'))) {
            $request->session()->regenerate();
            
            // ✅ CEK: Hanya admin yang boleh login via login-admin
            $user = auth()->user();
            if (!in_array($user->role, ['admin', 'superadmin'])) {
                Auth::logout(); // logout jika bukan admin
                return back()->withErrors([
                    'email' => 'Hanya admin yang boleh login disini.',
                ]);
            }
            
            // Redirect ke admin dashboard
            return redirect('/admin/dashboard');
        }

        // Jika gagal
        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->onlyInput('email');
    }

    //  LOGOUT: Redirect ke login-admin atau home
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login-admin'); 
    }

    // Tampilkan form registrasi admin
    public function showAdminRegister()
    {
        return view('admin.register');
    }

    // Proses registrasi admin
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

    public function registerUser(Request $request)
{
    $request->validate([
        'jenis_pendaftaran' => 'required',
        'tingkatan' => 'required',
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        'no_hp' => 'required',
        'tempat_lahir' => 'required',
        'tanggal_lahir' => 'required|date',
        'password' => 'required|min:6|confirmed',
    ]);

    $this->authService->registerUser($request->all());

    return redirect()->back()->with('success', 'Pendaftaran berhasil!');
}

}
