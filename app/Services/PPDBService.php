<?php

namespace App\Services;

use App\Models\User;

class PPDBService
{
    /**
     * Mengambil daftar semua calon siswa
     */
    public function getAllPendaftars()
    {
        return User::where('role', 'user')->latest()->get();
    }

    /**
     * Mengambil detail pendaftar berdasarkan ID
     */
    public function getPendaftarById($id)
    {
        return User::findOrFail($id);
    }
}
