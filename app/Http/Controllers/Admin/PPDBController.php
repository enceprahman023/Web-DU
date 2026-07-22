<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\Admin\PPDBService;

class PPDBController extends Controller
{
    protected $ppdbService;

    public function __construct(PPDBService $ppdbService)
    {
        $this->ppdbService = $ppdbService;
    }
    public function index(Request $request)
    {
        $filters = $request->only(['search', 'tingkatan', 'jenis']);
        $pendaftars = $this->ppdbService->getAllPendaftars($filters);
        return view('admin.ppdb.index', compact('pendaftars'));
    }

    public function persyaratanIndex(Request $request)
    {
        $filters = $request->only(['search', 'tingkatan', 'status_kelengkapan']);
        
        $query = \App\Models\User::where('role', 'user')->latest();

        if (!empty($filters['search'])) {
            $query->where('name', 'like', '%' . $filters['search'] . '%');
        }

        if (!empty($filters['tingkatan'])) {
            $query->where('tingkatan', $filters['tingkatan']);
        }

        if (!empty($filters['status_kelengkapan'])) {
            if ($filters['status_kelengkapan'] === 'lengkap') {
                $query->whereNotNull('file_kk')
                      ->whereNotNull('file_akta')
                      ->whereNotNull('file_ijazah')
                      ->whereNotNull('file_foto');
            } elseif ($filters['status_kelengkapan'] === 'belum_lengkap') {
                $query->where(function($q) {
                    $q->whereNull('file_kk')
                      ->orWhereNull('file_akta')
                      ->orWhereNull('file_ijazah')
                      ->orWhereNull('file_foto');
                });
            }
        }

        $pendaftars = $query->paginate(15)->appends($request->query());

        return view('admin.persyaratan.index', compact('pendaftars'));
    }

    public function show(Request $request, $id)
    {
        $pendaftar = $this->ppdbService->getPendaftarById($id);
        
        // Pastikan hanya membuka detail user biasa, bukan admin
        if ($pendaftar->isAdmin()) {
            return redirect()->route('admin.ppdb.index')->with('error', 'Data tidak valid.');
        }

        // Tentukan URL kembali dinamis berdasarkan referer
        $backUrl = route('admin.ppdb.index');
        $referer = $request->headers->get('referer');
        if ($referer && str_contains($referer, 'persyaratan')) {
            $backUrl = route('admin.persyaratan.index');
        }

        return view('admin.ppdb.show', compact('pendaftar', 'backUrl'));
    }

    public function verifikasi(Request $request, $id)
    {
        $request->validate([
            'status_pendaftaran' => 'required|in:Belum Diverifikasi,Diverifikasi,Ditolak',
            'status_pembayaran' => 'required|in:Belum Dibayar,Menunggu Verifikasi,Lunas',
        ]);

        $pendaftar = \App\Models\User::findOrFail($id);

        if ($pendaftar->isAdmin()) {
            return redirect()->route('admin.ppdb.index')->with('error', 'Data tidak valid.');
        }

        $pendaftar->update([
            'status_pendaftaran' => $request->status_pendaftaran,
            'status_pembayaran' => $request->status_pembayaran,
        ]);

        return redirect()->back()->with('success', 'Status pendaftaran dan pembayaran berhasil diperbarui.');
    }

    public function uploadPersyaratan(Request $request, $id)
    {
        $request->validate([
            'file_kk' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'file_akta' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'file_ijazah' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'file_foto' => 'nullable|file|mimes:jpg,jpeg,png|max:2048',
            'file_pembayaran' => 'nullable|file|mimes:jpg,jpeg,png|max:2048',
        ]);

        $pendaftar = \App\Models\User::findOrFail($id);

        if ($pendaftar->isAdmin()) {
            return redirect()->route('admin.ppdb.index')->with('error', 'Data tidak valid.');
        }

        $uploadedFields = [];
        $fileKeys = ['file_kk', 'file_akta', 'file_ijazah', 'file_foto', 'file_pembayaran'];

        foreach ($fileKeys as $key) {
            if ($request->hasFile($key)) {
                // Hapus berkas lama jika sudah ada
                if ($pendaftar->$key) {
                    \Illuminate\Support\Facades\Storage::disk('public')->delete($pendaftar->$key);
                }

                // Tentukan folder penyimpanan
                $folder = ($key === 'file_pembayaran') ? 'payments/' : 'documents/';
                $path = $request->file($key)->store($folder . $pendaftar->id, 'public');
                $uploadedFields[$key] = $path;

                // Jika yang di-upload adalah pembayaran, ubah status pembayaran menjadi lunas jika admin yang upload
                if ($key === 'file_pembayaran' && $pendaftar->status_pembayaran !== 'Lunas') {
                    $uploadedFields['status_pembayaran'] = 'Lunas';
                }
            }
        }

        if (count($uploadedFields) > 0) {
            $pendaftar->update($uploadedFields);
            return redirect()->back()->with('success', 'Persyaratan pendaftaran berhasil diunggah/diperbarui.');
        }

        return redirect()->back()->with('error', 'Pilih berkas terlebih dahulu untuk diunggah.');
    }

    public function hapusPersyaratan($id, $field)
    {
        $whitelist = ['file_kk', 'file_akta', 'file_ijazah', 'file_foto', 'file_pembayaran'];

        if (!in_array($field, $whitelist)) {
            return redirect()->back()->with('error', 'Jenis dokumen tidak valid.');
        }

        $pendaftar = \App\Models\User::findOrFail($id);

        if ($pendaftar->isAdmin()) {
            return redirect()->route('admin.ppdb.index')->with('error', 'Data tidak valid.');
        }

        if ($pendaftar->$field) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($pendaftar->$field);
            
            $updateData = [$field => null];
            
            // Jika menghapus pembayaran, set juga status pembayaran ke Belum Dibayar
            if ($field === 'file_pembayaran') {
                $updateData['status_pembayaran'] = 'Belum Dibayar';
            }
            
            $pendaftar->update($updateData);

            return redirect()->back()->with('success', 'Berkas persyaratan berhasil dihapus.');
        }

        return redirect()->back()->with('error', 'Berkas memang belum diunggah.');
    }
}
