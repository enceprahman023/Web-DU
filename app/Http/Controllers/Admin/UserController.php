<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * Display a listing of user and admin accounts.
     */
    public function index(Request $request)
    {
        $activeTab = $request->query('tab', 'admin');
        
        $admins = User::whereIn('role', ['admin', 'superadmin'])
            ->orderBy('name')
            ->get();
            
        $users = User::where('role', 'user')
            ->orderBy('name')
            ->get();

        return view('admin.users.index', compact('admins', 'users', 'activeTab'));
    }

    /**
     * Show the form for creating a new user or admin account.
     */
    public function create()
    {
        return view('admin.users.create');
    }

    /**
     * Store a newly created account in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6',
            'role' => 'required|in:superadmin,admin,user',
            'no_hp' => 'nullable|string|max:20',
            'tingkatan' => 'nullable|required_if:role,user|in:smp-it,ma',
            'jenis_pendaftaran' => 'nullable|required_if:role,user|in:baru,pindahan',
            'tempat_lahir' => 'nullable|required_if:role,user|string|max:100',
            'tanggal_lahir' => 'nullable|required_if:role,user|date',
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'no_hp' => $request->no_hp,
        ];

        if ($request->role === 'user') {
            $data['tingkatan'] = $request->tingkatan;
            $data['jenis_pendaftaran'] = $request->jenis_pendaftaran;
            $data['tempat_lahir'] = $request->tempat_lahir;
            $data['tanggal_lahir'] = $request->tanggal_lahir;
        }

        User::create($data);

        return redirect()->route('admin.users.index', ['tab' => $request->role === 'user' ? 'user' : 'admin'])
            ->with('success', 'Akun berhasil ditambahkan!');
    }

    /**
     * Show the form for editing the specified account.
     */
    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('admin.users.edit', compact('user'));
    }

    /**
     * Update the specified account in storage.
     */
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $id,
            'password' => 'nullable|string|min:6',
            'role' => 'required|in:superadmin,admin,user',
            'no_hp' => 'nullable|string|max:20',
            'tingkatan' => 'nullable|required_if:role,user|in:smp-it,ma',
            'jenis_pendaftaran' => 'nullable|required_if:role,user|in:baru,pindahan',
            'tempat_lahir' => 'nullable|required_if:role,user|string|max:100',
            'tanggal_lahir' => 'nullable|required_if:role,user|date',
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
            'no_hp' => $request->no_hp,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        if ($request->role === 'user') {
            $data['tingkatan'] = $request->tingkatan;
            $data['jenis_pendaftaran'] = $request->jenis_pendaftaran;
            $data['tempat_lahir'] = $request->tempat_lahir;
            $data['tanggal_lahir'] = $request->tanggal_lahir;
        } else {
            // Reset PPDB fields if role is changed to admin/superadmin
            $data['tingkatan'] = null;
            $data['jenis_pendaftaran'] = null;
            $data['tempat_lahir'] = null;
            $data['tanggal_lahir'] = null;
        }

        $user->update($data);

        return redirect()->route('admin.users.index', ['tab' => $request->role === 'user' ? 'user' : 'admin'])
            ->with('success', 'Akun berhasil diperbarui!');
    }

    /**
     * Remove the specified account from storage.
     */
    public function destroy($id)
    {
        $user = User::findOrFail($id);

        // Prevent self-deletion
        if ($user->id === auth()->id()) {
            return redirect()->back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri yang sedang aktif digunakan.');
        }

        $tab = $user->role === 'user' ? 'user' : 'admin';
        $user->delete();

        return redirect()->route('admin.users.index', ['tab' => $tab])
            ->with('success', 'Akun berhasil dihapus!');
    }
}
