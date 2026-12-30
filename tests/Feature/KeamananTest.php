<?php

namespace Tests\Feature;

use App\Mail\SendRABMail;
use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class KeamananTest extends TestCase
{
    use RefreshDatabase;

    private const DATA = ['nama' => 'Sari', 'email' => 'sari@example.com', 'telepon' => '0812', 'password' => 'rahasia-1', 'is_mitra' => 0, 'alamat' => 'Jakarta'];

    private function mintaOtp(): string
    {
        Mail::fake();
        $this->postJson('/login/otp/request', self::DATA)->assertJson(['success' => true]);

        return (string) session('pending_user')['otp'];
    }

    public function test_otp_berlaku_10_menit(): void
    {
        $otp = $this->mintaOtp();
        $this->travel(9)->minutes();
        $this->postJson('/login/otp/verify-final', compact('otp'))->assertJson(['success' => true]);
    }

    public function test_otp_kedaluwarsa_setelah_10_menit(): void
    {
        $otp = $this->mintaOtp();
        $this->travel(11)->minutes();
        $this->postJson('/login/otp/verify-final', compact('otp'))->assertJson(['success' => false]);
        $this->assertDatabaseCount('member', 0);
    }

    public function test_otp_hangus_setelah_salah_5_kali(): void
    {
        $otp = $this->mintaOtp();
        for ($i = 0; $i < 5; $i++) {
            $this->postJson('/login/otp/verify-final', ['otp' => 'salah'])->assertJson(['success' => false]);
        }
        $this->postJson('/login/otp/verify-final', compact('otp'))->assertJson(['success' => false]);
    }

    public function test_permintaan_otp_dan_login_dibatasi(): void
    {
        Mail::fake();
        for ($i = 0; $i < 5; $i++) {
            $this->postJson('/login/otp/request', self::DATA)->assertJson(['success' => true]);
        }
        $this->postJson('/login/otp/request', self::DATA)->assertJson(['success' => false]);

        $user = User::factory()->create();
        for ($i = 0; $i < 5; $i++) {
            $this->post('/login/verify', ['email' => $user->email, 'password' => 'salah']);
        }
        $this->post('/login/verify', ['email' => $user->email, 'password' => 'password']);
        $this->assertGuest();
        $this->travel(2)->minutes();
        $this->post('/login/verify', ['email' => $user->email, 'password' => 'password']);
        $this->assertAuthenticated();
    }

    public function test_rab_hanya_dikirim_ke_pemilik_akun(): void
    {
        Mail::fake();
        $rab = [['no' => 1, 'pekerjaan' => 'Cat', 'volume' => '1 m<sup>2</sup>', 'jumlah_harga' => 1000], ['konsep_biaya' => 1, 'total_biaya' => 1001]];
        $this->postJson('/send-rab', ['email' => 'korban@example.com', 'rab' => $rab])->assertUnauthorized();

        $user = User::factory()->create();
        $this->actingAs($user)->postJson('/send-rab', ['email' => 'korban@example.com', 'rab' => $rab])->assertOk();
        Mail::assertSent(SendRABMail::class, fn ($mail) => $mail->hasTo($user->email) && !$mail->hasTo('korban@example.com'));
        $this->postJson('/preview-rab', ['rab' => $rab])->assertOk()->assertSee('Cat');
    }

    public function test_logo_mitra_harus_gambar(): void
    {
        Mail::fake();
        $this->postJson('/login/otp/request', ['is_mitra' => 1] + self::DATA);
        $this->postJson('/login/otp/verify-mitra', ['logo_url' => UploadedFile::fake()->create('jahat.php', 5)])
            ->assertStatus(422)->assertJsonValidationErrors('logo_url');
    }

    public function test_lupa_password(): void
    {
        Notification::fake();
        $user = User::factory()->create();
        $this->post('/lupa-password', ['email' => $user->email])->assertSessionHas('sukses');
        $this->post('/lupa-password', ['email' => 'tidak-ada@example.com'])->assertSessionHas('sukses');

        $token = null;
        Notification::assertSentTo($user, ResetPassword::class, function ($n) use (&$token, $user) {
            $token = $n->token;
            return str_contains($n->toMail($user)->subject, 'Password Baru');
        });
        $this->get("/reset-password/$token?email={$user->email}")->assertOk();

        $baru = ['token' => $token, 'email' => $user->email, 'password' => 'password-baru', 'password_confirmation' => 'password-baru'];
        $this->post('/reset-password', $baru)->assertRedirect(route('login'));
        $this->assertTrue(Hash::check('password-baru', $user->fresh()->katasandi));
        $this->post('/reset-password', $baru)->assertSessionHasErrors('email');
    }

    public function test_login_google_tanpa_pengaturan_kembali_ke_login(): void
    {
        config(['services.google.client_id' => null]);
        $this->get('/login/auth/google')->assertRedirect(route('login'));
        $this->get('/login/auth/google/callback?error=access_denied')->assertRedirect(route('login'));
    }
}
