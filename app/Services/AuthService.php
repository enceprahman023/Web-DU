<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthService
{
    /**
     * Daftarkan Admin baru
     */
    public function registerAdmin(array $data)
    {
        return User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => 'admin',
        ]);
    }

    /**
     * Daftarkan User / Calon Siswa baru
     */
    public function registerUser(array $data)
    {
        return User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => 'user',
            'jenis_pendaftaran' => $data['jenis_pendaftaran'] ?? null,
            'tingkatan' => $data['tingkatan'] ?? null,
            'no_hp' => $data['no_hp'] ?? null,
            'tempat_lahir' => $data['tempat_lahir'] ?? null,
            'tanggal_lahir' => $data['tanggal_lahir'] ?? null,
        ]);
    }
}
