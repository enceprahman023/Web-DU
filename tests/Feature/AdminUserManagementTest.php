<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminUserManagementTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test unauthenticated users cannot access account management.
     */
    public function test_guest_cannot_access_user_management(): void
    {
        $response = $this->get(route('admin.users.index'));
        $response->assertRedirect('/login');
    }

    /**
     * Test regular users cannot access account management.
     */
    public function test_regular_user_cannot_access_user_management(): void
    {
        $user = User::factory()->create([
            'role' => 'user'
        ]);

        $response = $this->actingAs($user)->get(route('admin.users.index'));
        $response->assertRedirect('/dashboard');
    }

    /**
     * Test admin can access account management.
     */
    public function test_admin_can_access_user_management(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin'
        ]);

        $response = $this->actingAs($admin)->get(route('admin.users.index'));
        $response->assertStatus(200);
        $response->assertSee('Kelola Akun');
        $response->assertSee('Tambah Akun Baru');
    }

    /**
     * Test admin can create a new admin account.
     */
    public function test_admin_can_create_admin_account(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin'
        ]);

        $response = $this->actingAs($admin)->post(route('admin.users.store'), [
            'name' => 'New Staff',
            'email' => 'staff@sekolah.sch.id',
            'password' => 'secret123',
            'role' => 'admin',
        ]);

        $response->assertRedirect(route('admin.users.index', ['tab' => 'admin']));
        $this->assertDatabaseHas('users', [
            'email' => 'staff@sekolah.sch.id',
            'role' => 'admin'
        ]);
    }

    /**
     * Test admin can create a new student (user) account.
     */
    public function test_admin_can_create_student_account(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin'
        ]);

        $response = $this->actingAs($admin)->post(route('admin.users.store'), [
            'name' => 'Calon Siswa',
            'email' => 'siswa@sekolah.sch.id',
            'password' => 'secret123',
            'role' => 'user',
            'tingkatan' => 'ma',
            'jenis_pendaftaran' => 'baru',
            'tempat_lahir' => 'Bandung',
            'tanggal_lahir' => '2012-06-03',
            'no_hp' => '081234567890'
        ]);

        $response->assertRedirect(route('admin.users.index', ['tab' => 'user']));
        $this->assertDatabaseHas('users', [
            'email' => 'siswa@sekolah.sch.id',
            'role' => 'user',
            'tingkatan' => 'ma',
            'jenis_pendaftaran' => 'baru'
        ]);
    }

    /**
     * Test admin cannot delete themselves.
     */
    public function test_admin_cannot_delete_themselves(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin'
        ]);

        $response = $this->actingAs($admin)->delete(route('admin.users.destroy', $admin->id));
        $response->assertSessionHas('error');
        $this->assertDatabaseHas('users', [
            'id' => $admin->id
        ]);
    }
}
