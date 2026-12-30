<?php

namespace Tests\Feature;

use App\Models\Mitra;
use App\Models\User;
use Database\Seeders\SimulasiSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\User as GoogleUser;
use Tests\TestCase;

class AkunDanSimulasiTest extends TestCase
{
    use RefreshDatabase;

    private function masukGoogle(): void
    {
        $google = (new GoogleUser)->map(['id' => 'g-123', 'name' => 'Nama Google', 'email' => 'budi@example.com']);
        Socialite::shouldReceive('driver->user')->andReturn($google);
        $this->get('/login/auth/google/callback')->assertRedirect(route('rumahgue'));
    }

    public function test_login_google_tidak_menimpa_akun_lama(): void
    {
        $user = User::create([
            'nama' => 'Budi', 'email' => 'budi@example.com', 'telepon' => '08123',
            'alamat' => 'Bandung', 'katasandi' => Hash::make('rahasia'), 'active' => 1, 'id_verify' => 1,
        ]);

        $this->masukGoogle();

        $this->assertAuthenticatedAs($user);
        $user->refresh();
        $this->assertSame('g-123', $user->g_id);
        $this->assertSame('08123', $user->telepon);
        $this->assertSame('Budi', $user->nama);
        $this->assertTrue(Hash::check('rahasia', $user->katasandi));
    }

    public function test_login_google_membuat_akun_baru(): void
    {
        $this->masukGoogle();

        $this->assertAuthenticated();
        $this->assertDatabaseHas('member', ['email' => 'budi@example.com', 'g_id' => 'g-123']);
    }

    public function test_daftar_dengan_otp_lalu_login(): void
    {
        Mail::fake();
        $this->postJson('/login/otp/request', [
            'nama' => 'Sari', 'email' => 'sari@example.com', 'telepon' => '0812',
            'password' => 'rahasia-1', 'is_mitra' => 0, 'alamat' => 'Jakarta',
        ])->assertJson(['success' => true]);

        $this->postJson('/login/otp/verify-final', ['otp' => session('pending_user')['otp']])
            ->assertJson(['success' => true]);

        $this->post('/login/verify', ['email' => 'sari@example.com', 'password' => 'rahasia-1'])
            ->assertRedirect(route('rumahgue'));
        $this->assertAuthenticated();
    }

    public function test_daftar_mitra_tersimpan(): void
    {
        Mail::fake();
        Storage::fake('public');
        $this->postJson('/login/otp/request', [
            'nama' => 'Tono', 'email' => 'tono@example.com', 'telepon' => '0813',
            'password' => 'rahasia-1', 'is_mitra' => 1, 'alamat' => 'Solo',
        ])->assertJson(['success' => true]);

        $this->postJson('/login/otp/verify-mitra', [
            'nama_perusahaan' => 'CV Tono', 'desk_perusahaan' => 'Kontraktor', 'logo_url' => UploadedFile::fake()->image('logo.png'),
            'jangkauanProvinsi' => '33', 'lok_provinsi' => 'Jawa Tengah', 'lok_kab' => 'Solo',
            'lok_kec' => 'Banjarsari', 'desk_layanan' => 'Pembangunan',
        ])->assertJson(['success' => true]);

        $this->postJson('/login/otp/verify-final', ['otp' => session('pending_mitra')['otp']])
            ->assertJson(['success' => true]);
        $this->assertDatabaseHas('mitra', ['nama_usaha' => 'CV Tono']);
        Storage::disk('public')->assertExists('mitra/' . Mitra::first()->logo_url);
    }

    public function test_simulasi_rab_untuk_berbagai_luas(): void
    {
        $this->seed(SimulasiSeeder::class);

        foreach ([[36, 1], [46, 1], [47, 2], [60, 1], [100, 2], [784, 2]] as [$luas, $lantai]) {
            $res = $this->postJson('/getRecommend', ['luas' => $luas, 'lantai' => $lantai])->assertOk()->json();

            foreach (array_merge($res['ruang_1'], $res['ruang_2'] ?: []) as $ruang) {
                $this->assertGreaterThan(0, $ruang['luas'], "$luas m2: {$ruang['nama']}");
            }

            $luas2 = $res['luas_2'] ?: 0;
            $rab = json_decode($this->postJson('/getRab', [
                'luas' => $luas, 'luasTotal' => $luas + $luas2, 'konsep' => 0,
                'lantai' => $lantai, 'luas2' => $res['luas_2'], 'carpot' => true,
            ])->assertOk()->json(), true);
            $this->assertGreaterThan(0, $rab['fasad']);

            // Kusen, daun pintu, dan pintu WC masing-masing punya materialnya sendiri
            $nama = collect($rab['lantai1']['PEKERJAAN PINTU JENDELA'])->pluck(6)->filter()->pluck('item');
            $this->assertSame($nama->unique()->count(), $nama->count());
        }
    }
}
