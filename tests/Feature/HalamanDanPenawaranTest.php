<?php

namespace Tests\Feature;

use App\Models\Mitra;
use App\Models\Penawaran;
use App\Models\TawaranMitra;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HalamanDanPenawaranTest extends TestCase
{
    use RefreshDatabase;

    private function mitra(string $provinsi = '32'): Mitra
    {
        $user = User::factory()->create(['is_mitra' => 1]);

        return Mitra::create([
            'id_member' => $user->id, 'nama_usaha' => 'CV Maju', 'desk_usaha' => '<p>Kontraktor</p>', 'telepon' => '0899',
            'email' => $user->email, 'jangkauan_provinsi' => $provinsi, 'lok_provinsi' => '32', 'lok_kab' => '1', 'lok_kec' => '1',
            'desk_layanan' => 'Pembangunan',
        ]);
    }

    /** Membuka semua link internal yang ada di setiap halaman. */
    public function test_tidak_ada_link_dan_gambar_mati(): void
    {
        foreach ([null, $this->mitra()->member] as $user) {
            $user ? $this->actingAs($user) : null;
            $antre = ['/', '/login', '/register-mitra', '/lupa-password', '/properti', '/berita', '/profil', '/mitra', '/penawaran'];
            $sudah = [];

            while ($url = array_shift($antre)) {
                $sudah[$url] = true;
                $res = $this->get($url);
                $this->assertContains($res->status(), [200, 302], "$url: {$res->status()}");
                if ($res->status() !== 200) {
                    continue;
                }
                $html = $res->getContent();
                $this->assertStringNotContainsString('href="#"', $html, $url);

                preg_match_all('/<a\s[^>]*href="([^"]+)"/', $html, $link);
                foreach ($link[1] as $href) {
                    $href = html_entity_decode($href);
                    if (preg_match('/^(#|tel:|mailto:|javascript:)/', $href)) {
                        continue;
                    }
                    if (str_starts_with($href, 'http') && !str_starts_with($href, url('/'))) {
                        continue;
                    }
                    $jalur = '/' . ltrim(explode('#', str_replace(url('/'), '', $href))[0], '/');
                    if (!isset($sudah[$jalur]) && !in_array($jalur, $antre) && !str_contains($jalur, '/auth/google')) {
                        $antre[] = $jalur;
                    }
                }

                preg_match_all('/(?:src=|href=|url\()["\']?([^"\')\s]*assets\/[^"\')\s]+)/', $html, $aset);
                foreach ($aset[1] as $file) {
                    $file = ltrim(str_replace(url('/'), '', $file), '/');
                    $this->assertFileExists(public_path($file), "$url: $file");
                }
            }
            $this->assertGreaterThan(20, count($sudah));
        }
        $this->get('/properti/tidak-ada')->assertNotFound()->assertSee('Ke beranda');
        $this->get('/alamat-ngawur')->assertNotFound();
    }

    public function test_alur_penawaran_sampai_mitra_dipilih(): void
    {
        $mitra = $this->mitra();
        $mitraLain = $this->mitra('31');
        $user = User::factory()->create(['telepon' => '08555']);

        $this->actingAs($user)->post('/penawaran', ['layanan' => 'Pembangunan', 'provinsi' => '32', 'luas_tanah' => 120, 'catatan' => '<script>x</script>'])
            ->assertRedirect(route('profil'));
        $permintaan = Penawaran::first();

        $this->actingAs($mitraLain->member)->get('/mitra')->assertOk()->assertDontSee($user->nama);
        $this->post("/mitra/tawar/{$permintaan->id}", ['harga' => 1, 'pesan' => 'x'])->assertForbidden();

        $this->actingAs($mitra->member)->get('/mitra')->assertOk()->assertSee($user->nama)->assertDontSee('08555')->assertDontSee('<script>x', false);
        $this->post("/mitra/tawar/{$permintaan->id}", ['harga' => 300000000, 'pesan' => 'Siap'])->assertSessionHas('sukses');
        $tawaran = TawaranMitra::first();

        $this->post("/tawaran/{$tawaran->id}/pilih")->assertForbidden();
        $this->actingAs($user)->get('/profil')->assertOk()->assertSee('CV Maju')->assertSee('300.000.000');
        $this->post("/tawaran/{$tawaran->id}/pilih")->assertSessionHas('sukses');

        $this->actingAs($mitra->member)->get('/mitra')->assertOk()->assertSee('08555');
        $this->post("/mitra/tawar/{$permintaan->id}", ['harga' => 1, 'pesan' => 'x'])->assertSessionHasErrors('harga');
        $this->assertSame(300000000, (int) $tawaran->fresh()->harga);
    }

    public function test_profil_dan_ganti_password(): void
    {
        $user = User::factory()->create();
        $this->get('/profil')->assertRedirect(route('login'));
        $this->actingAs($user)->post('/profil', ['nama' => 'Baru', 'telepon' => '0811', 'email' => 'lain@example.com', 'is_mitra' => 1])->assertSessionHas('sukses');
        $user->refresh();
        $this->assertSame(['Baru', 0], [$user->nama, (int) $user->is_mitra]);
        $this->assertNotSame('lain@example.com', $user->email);

        $baru = ['password' => 'password-baru', 'password_confirmation' => 'password-baru'];
        $this->post('/profil/password', $baru + ['password_lama' => 'salah'])->assertSessionHasErrors('password_lama');
        $this->post('/profil/password', $baru + ['password_lama' => 'password'])->assertSessionHas('sukses');
    }
}
