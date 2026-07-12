<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class UserDashboardTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test user can register via /register-user route.
     */
    public function test_user_can_register(): void
    {
        $response = $this->post(route('register.user'), [
            'name' => 'Calon Santri',
            'email' => 'santri@darululum.com',
            'tingkatan' => 'smp-it',
            'jenis_pendaftaran' => 'baru',
            'no_hp' => '08123456789',
            'tempat_lahir' => 'Bandung',
            'tanggal_lahir' => '2013-05-12',
            'password' => 'secret123',
            'password_confirmation' => 'secret123'
        ]);

        $response->assertRedirect(route('user.dashboard'));
        $this->assertAuthenticated();
        
        $this->assertDatabaseHas('users', [
            'email' => 'santri@darululum.com',
            'tingkatan' => 'smp-it',
            'jenis_pendaftaran' => 'baru',
            'role' => 'user'
        ]);
    }

    /**
     * Test user can login via /login-user route.
     */
    public function test_user_can_login(): void
    {
        $user = User::factory()->create([
            'email' => 'santri@darululum.com',
            'password' => bcrypt('secret123'),
            'role' => 'user',
            'tingkatan' => 'ma',
            'jenis_pendaftaran' => 'baru'
        ]);

        $response = $this->post(route('login.user'), [
            'email' => 'santri@darululum.com',
            'password' => 'secret123'
        ]);

        $response->assertRedirect(route('user.dashboard'));
        $this->assertAuthenticatedAs($user);
    }

    /**
     * Test guest cannot access dashboard.
     */
    public function test_guest_cannot_access_dashboard(): void
    {
        $response = $this->get(route('user.dashboard'));
        $response->assertRedirect('/login');
    }

    /**
     * Test user can edit profile / formulir.
     */
    public function test_user_can_update_formulir(): void
    {
        $user = User::factory()->create([
            'role' => 'user',
            'tingkatan' => 'smp-it',
            'jenis_pendaftaran' => 'baru'
        ]);

        $response = $this->actingAs($user)->post(route('user.formulir.update'), [
            'name' => 'Santri Updated Name',
            'no_hp' => '089988776655',
            'tempat_lahir' => 'Jakarta',
            'tanggal_lahir' => '2012-10-10',
            'asal_sekolah' => 'SDN Cibeber',
            'nama_ortu' => 'Ayah Santri',
            'alamat' => 'Jalan Pesantren No. 10'
        ]);

        $response->assertRedirect();
        
        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Santri Updated Name',
            'asal_sekolah' => 'SDN Cibeber',
            'nama_ortu' => 'Ayah Santri',
            'alamat' => 'Jalan Pesantren No. 10'
        ]);
    }

    /**
     * Test user can upload documents.
     */
    public function test_user_can_upload_documents(): void
    {
        Storage::fake('public');

        $user = User::factory()->create([
            'role' => 'user',
            'tingkatan' => 'ma',
            'jenis_pendaftaran' => 'baru'
        ]);

        $fileKK = UploadedFile::fake()->create('kk.pdf', 100);
        $fileAkta = UploadedFile::fake()->image('akta.jpg');

        $response = $this->actingAs($user)->post(route('user.upload.store'), [
            'file_kk' => $fileKK,
            'file_akta' => $fileAkta,
        ]);

        $response->assertRedirect();
        
        $user->refresh();
        $this->assertNotNull($user->file_kk);
        $this->assertNotNull($user->file_akta);

        Storage::disk('public')->assertExists($user->file_kk);
        Storage::disk('public')->assertExists($user->file_akta);
    }

    /**
     * Test user can upload payment receipt.
     */
    public function test_user_can_upload_payment_receipt(): void
    {
        Storage::fake('public');

        $user = User::factory()->create([
            'role' => 'user',
            'tingkatan' => 'ma',
            'jenis_pendaftaran' => 'baru',
            'status_pembayaran' => 'Belum Dibayar'
        ]);

        $receiptFile = UploadedFile::fake()->image('receipt.jpg');

        $response = $this->actingAs($user)->post(route('user.pembayaran.store'), [
            'file_pembayaran' => $receiptFile
        ]);

        $response->assertRedirect();
        
        $user->refresh();
        $this->assertNotNull($user->file_pembayaran);
        $this->assertEquals('Menunggu Verifikasi', $user->status_pembayaran);

        Storage::disk('public')->assertExists($user->file_pembayaran);
    }

    /**
     * Test user can access and update their profile / login account.
     */
    public function test_user_can_update_profile(): void
    {
        $user = User::factory()->create([
            'role' => 'user',
            'name' => 'Original Name',
            'email' => 'original@darululum.com',
            'password' => bcrypt('password123')
        ]);

        $response = $this->actingAs($user)->get(route('user.profile'));
        $response->assertStatus(200);
        $response->assertSee('Edit Profil');
        $response->assertSee('Pengaturan Akun');

        $response = $this->actingAs($user)->post(route('user.profile.update'), [
            'name' => 'New Profile Name',
            'email' => 'newemail@darululum.com',
            'password' => 'newpassword123',
            'password_confirmation' => 'newpassword123'
        ]);

        $response->assertRedirect();
        
        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'New Profile Name',
            'email' => 'newemail@darululum.com'
        ]);
        
        // Assert password was updated
        $this->assertTrue(\Illuminate\Support\Facades\Hash::check('newpassword123', $user->refresh()->password));
    }

    /**
     * Test redirection of authenticated user when accessing guest pages or admin panel.
     */
    public function test_user_redirections(): void
    {
        $user = User::factory()->create(['role' => 'user']);

        // Logged in user accessing /ppdb should go to user dashboard
        $response = $this->actingAs($user)->get('/ppdb');
        $response->assertRedirect(route('user.dashboard'));

        // Logged in user accessing /login-admin should go to user dashboard
        $response = $this->actingAs($user)->get('/login-admin');
        $response->assertRedirect(route('user.dashboard'));

        // Logged in user accessing admin dashboard should be blocked and redirected back to user dashboard
        $response = $this->actingAs($user)->get(route('admin.dashboard'));
        $response->assertRedirect(route('user.dashboard'));
        $response->assertSessionHas('error');
    }

    /**
     * Test redirection of authenticated admin when accessing guest pages or user dashboard.
     */
    public function test_admin_redirections(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        // Logged in admin accessing /ppdb should see the public PPDB page
        $response = $this->actingAs($admin)->get('/ppdb');
        $response->assertStatus(200);

        // Logged in admin accessing user dashboard should go to admin dashboard
        $response = $this->actingAs($admin)->get(route('user.dashboard'));
        $response->assertRedirect(route('admin.dashboard'));
    }

    /**
     * Test admin can upload candidate requirements.
     */
    public function test_admin_can_upload_candidate_requirements(): void
    {
        Storage::fake('public');

        $admin = User::factory()->create(['role' => 'admin']);
        $candidate = User::factory()->create(['role' => 'user']);

        $fileKK = UploadedFile::fake()->create('kk_admin.pdf', 100);
        $filePembayaran = UploadedFile::fake()->image('struk_admin.jpg');

        $response = $this->actingAs($admin)->post(route('admin.ppdb.upload_persyaratan', $candidate->id), [
            'file_kk' => $fileKK,
            'file_pembayaran' => $filePembayaran
        ]);

        $response->assertRedirect();
        
        $candidate->refresh();
        $this->assertNotNull($candidate->file_kk);
        $this->assertNotNull($candidate->file_pembayaran);
        $this->assertEquals('Lunas', $candidate->status_pembayaran);

        Storage::disk('public')->assertExists($candidate->file_kk);
        Storage::disk('public')->assertExists($candidate->file_pembayaran);
    }

    /**
     * Test admin can delete candidate requirements.
     */
    public function test_admin_can_delete_candidate_requirements(): void
    {
        Storage::fake('public');

        $admin = User::factory()->create(['role' => 'admin']);
        
        // Simulasikan file sudah diunggah
        $filePathKK = 'documents/temp/kk.pdf';
        $filePathBayar = 'payments/temp/struk.jpg';
        Storage::disk('public')->put($filePathKK, 'dummy content');
        Storage::disk('public')->put($filePathBayar, 'dummy content');

        $candidate = User::factory()->create([
            'role' => 'user',
            'file_kk' => $filePathKK,
            'file_pembayaran' => $filePathBayar,
            'status_pembayaran' => 'Lunas'
        ]);

        // Hapus KK
        $response = $this->actingAs($admin)->delete(route('admin.ppdb.hapus_persyaratan', [$candidate->id, 'file_kk']));
        $response->assertRedirect();
        
        $candidate->refresh();
        $this->assertNull($candidate->file_kk);
        Storage::disk('public')->assertMissing($filePathKK);

        // Hapus Pembayaran
        $response = $this->actingAs($admin)->delete(route('admin.ppdb.hapus_persyaratan', [$candidate->id, 'file_pembayaran']));
        $response->assertRedirect();

        $candidate->refresh();
        $this->assertNull($candidate->file_pembayaran);
        $this->assertEquals('Belum Dibayar', $candidate->status_pembayaran);
        Storage::disk('public')->assertMissing($filePathBayar);
    }

    /**
     * Test non-admin cannot upload or delete candidate requirements.
     */
    public function test_non_admin_cannot_upload_or_delete_candidate_requirements(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $candidate = User::factory()->create(['role' => 'user']);

        // Upload
        $response = $this->actingAs($user)->post(route('admin.ppdb.upload_persyaratan', $candidate->id), [
            'file_kk' => UploadedFile::fake()->create('kk.pdf', 100)
        ]);
        $response->assertRedirect(route('user.dashboard')); // blocked by AdminMiddleware

        // Delete
        $response = $this->actingAs($user)->delete(route('admin.ppdb.hapus_persyaratan', [$candidate->id, 'file_kk']));
        $response->assertRedirect(route('user.dashboard')); // blocked by AdminMiddleware
    }

    /**
     * Test admin can access persyaratan index.
     */
    public function test_admin_can_access_persyaratan_index(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $candidate = User::factory()->create(['role' => 'user', 'name' => 'Candidate Persyaratan Test']);

        $response = $this->actingAs($admin)->get(route('admin.persyaratan.index'));
        $response->assertStatus(200);
        $response->assertSee('Kelola Persyaratan PPDB');
        $response->assertSee('Candidate Persyaratan Test');
    }

    /**
     * Test guest and regular user cannot access persyaratan index.
     */
    public function test_non_admin_cannot_access_persyaratan_index(): void
    {
        // Guest
        $response = $this->get(route('admin.persyaratan.index'));
        $response->assertRedirect('/login');

        // User
        $user = User::factory()->create(['role' => 'user']);
        $response = $this->actingAs($user)->get(route('admin.persyaratan.index'));
        $response->assertRedirect(route('user.dashboard'));
    }
}
