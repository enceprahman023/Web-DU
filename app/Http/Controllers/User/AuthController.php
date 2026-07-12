<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\User\AuthService;

class AuthController extends Controller
{
    protected $authService;

    public function __construct(AuthService $authService)
    {
        $this->authService = $authService;
    }

    // Tampilkan form register
    public function showUserRegister()
    {
        return redirect('/ppdb#register');
    }

    // Proses pendaftaran user / calon siswa
    public function registerUser(Request $request)
    {
        $validator = \Illuminate\Support\Facades\Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'tingkatan' => 'required|in:smp-it,ma',
            'jenis_pendaftaran' => 'required|in:baru,pindahan',
            'no_hp' => 'required|string|max:15',
            'tempat_lahir' => 'required|string|max:100',
            'tanggal_lahir' => 'required|date',
            'password' => 'required|min:6|confirmed',
        ]);

        if ($validator->fails()) {
            return redirect('/ppdb#register')
                ->withErrors($validator)
                ->withInput()
                ->with('register_error', true);
        }

        $user = $this->authService->registerUser($request->all());

        return redirect('/ppdb')->with('register_success', 'Akun Anda berhasil dibuat. Silakan login untuk melanjutkan.');
    }

    // Proses login user / calon siswa
    public function loginUser(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (\Illuminate\Support\Facades\Auth::attempt($credentials)) {
            $user = \Illuminate\Support\Facades\Auth::user();
            
            if ($user->role === 'user') {
                $request->session()->regenerate();
                return redirect('/dashboard')->with('success', 'Selamat datang kembali!');
            }
            
            if ($user->isAdmin()) {
                $request->session()->regenerate();
                return redirect('/admin/dashboard');
            }

            \Illuminate\Support\Facades\Auth::logout();
            return back()->withErrors(['email' => 'Akses ditolak. Role tidak valid.']);
        }

        return back()->withErrors(['email' => 'Email atau password salah. Silakan coba lagi.']);
    }
}
