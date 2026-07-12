<?php

namespace App\Services\Admin;

use App\Models\User;

class PPDBService
{
    /**
     * Mengambil daftar semua calon siswa dengan filter
     */
    public function getAllPendaftars($filters = [])
    {
        $query = User::where('role', 'user')->latest();

        if (!empty($filters['search'])) {
            $query->where('name', 'like', '%' . $filters['search'] . '%');
        }

        if (!empty($filters['tingkatan'])) {
            $query->where('tingkatan', $filters['tingkatan']);
        }

        if (!empty($filters['jenis'])) {
            $query->where('jenis_pendaftaran', $filters['jenis']);
        }

        return $query->paginate(15);
    }

    /**
     * Mengambil detail pendaftar berdasarkan ID
     */
    public function getPendaftarById($id)
    {
        return User::findOrFail($id);
    }
}
