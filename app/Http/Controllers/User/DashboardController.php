<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\User;

class DashboardController extends Controller
{
    /**
     * Tampilkan halaman utama dashboard user
     */
    public function index()
    {
        $user = auth()->user();



        // Cek kelengkapan data diri
        $isProfileComplete = !empty($user->asal_sekolah) && 
                             !empty($user->nama_ortu) && 
                             !empty($user->alamat) && 
                             !empty($user->no_hp) && 
                             !empty($user->tempat_lahir) && 
                             !empty($user->tanggal_lahir);

        // Cek kelengkapan berkas
        $isFilesComplete = !empty($user->file_kk) && 
                           !empty($user->file_akta) && 
                           !empty($user->file_ijazah) && 
                           !empty($user->file_foto);

        return view('pages.dashboard', compact('user', 'isProfileComplete', 'isFilesComplete'));
    }

    /**
     * Tampilkan halaman edit profil akun (Nama, Email, Password)
     */
    public function profile()
    {
        $user = auth()->user();



        return view('pages.profile', compact('user'));
    }

    /**
     * Simpan pembaruan profil akun
     */
    public function updateProfile(Request $request)
    {
        $user = auth()->user();



        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:6|confirmed',
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
        ];

        if ($request->filled('password')) {
            $data['password'] = \Illuminate\Support\Facades\Hash::make($request->password);
        }

        $user->update($data);

        return redirect()->back()->with('success', 'Profil akun login berhasil diperbarui.');
    }

    /**
     * Tampilkan halaman data diri formulir
     */
    public function formulir()
    {
        $user = auth()->user();



        return view('pages.formulir', compact('user'));
    }

    /**
     * Simpan pembaruan data diri formulir
     */
    public function updateFormulir(Request $request)
    {
        $user = auth()->user();



        $request->validate([
            'name' => 'required|string|max:255',
            'no_hp' => 'required|string|max:15',
            'tempat_lahir' => 'required|string|max:100',
            'tanggal_lahir' => 'required|date',
            'asal_sekolah' => 'required|string|max:255',
            'nama_ortu' => 'required|string|max:255',
            'alamat' => 'required|string',
        ]);

        $user->update([
            'name' => $request->name,
            'no_hp' => $request->no_hp,
            'tempat_lahir' => $request->tempat_lahir,
            'tanggal_lahir' => $request->tanggal_lahir,
            'asal_sekolah' => $request->asal_sekolah,
            'nama_ortu' => $request->nama_ortu,
            'alamat' => $request->alamat,
        ]);

        return redirect()->back()->with('success', 'Formulir data diri berhasil diperbarui.');
    }

    /**
     * Tampilkan halaman upload berkas
     */
    public function upload()
    {
        $user = auth()->user();



        return view('pages.upload', compact('user'));
    }

    /**
     * Proses upload berkas persyaratan
     */
    public function storeUpload(Request $request)
    {
        $user = auth()->user();



        // Tentukan tipe berkas yang valid untuk divalidasi
        $request->validate([
            'file_kk' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'file_akta' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'file_ijazah' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'file_foto' => 'nullable|file|mimes:jpg,jpeg,png|max:2048',
        ]);

        $uploadedFields = [];
        $fileKeys = ['file_kk', 'file_akta', 'file_ijazah', 'file_foto'];

        foreach ($fileKeys as $key) {
            if ($request->hasFile($key)) {
                // Hapus berkas lama jika sudah ada
                if ($user->$key) {
                    Storage::disk('public')->delete($user->$key);
                }

                // Unggah berkas baru
                $path = $request->file($key)->store('documents/' . $user->id, 'public');
                $uploadedFields[$key] = $path;
            }
        }

        if (count($uploadedFields) > 0) {
            $user->update($uploadedFields);
            return redirect()->back()->with('success', 'Berkas berhasil diunggah.');
        }

        return redirect()->back()->with('error', 'Pilih berkas terlebih dahulu untuk diunggah.');
    }

    /**
     * Tampilkan halaman pembayaran
     */
    public function pembayaran()
    {
        $user = auth()->user();



        // Hitung nominal berdasarkan tingkatan
        $nominal = ($user->tingkatan === 'ma') ? 200000 : 150000;

        return view('pages.pembayaran', compact('user', 'nominal'));
    }

    /**
     * Proses unggah bukti pembayaran
     */
    public function storePembayaran(Request $request)
    {
        $user = auth()->user();



        $request->validate([
            'file_pembayaran' => 'required|file|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('file_pembayaran')) {
            // Hapus file lama jika ada
            if ($user->file_pembayaran) {
                Storage::disk('public')->delete($user->file_pembayaran);
            }

            // Simpan bukti bayar baru
            $path = $request->file('file_pembayaran')->store('payments/' . $user->id, 'public');

            $user->update([
                'file_pembayaran' => $path,
                'status_pembayaran' => 'Menunggu Verifikasi'
            ]);

            return redirect()->back()->with('success', 'Bukti pembayaran berhasil diunggah. Silakan tunggu proses verifikasi oleh panitia.');
        }

        return redirect()->back()->with('error', 'Gagal mengunggah bukti pembayaran.');
    }
}
