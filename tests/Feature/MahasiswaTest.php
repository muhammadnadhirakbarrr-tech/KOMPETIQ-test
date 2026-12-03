<?php

namespace Tests\Feature;

use App\Models\Asesmen;
use App\Models\Lomba;
use App\Models\Mahasiswa;
use App\Models\Rekomendasi;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MahasiswaTest extends TestCase
{
    use RefreshDatabase;

    private function adminSession(): array
    {
        return [
            'user' => [
                'id'          => 1,
                'politala_id' => 'ADM001',
                'nama'        => 'Administrator Test',
                'email'       => 'admin@politala.ac.id',
                'role'        => 'admin',
            ],
        ];
    }

    public function test_guest_cannot_access_kelola_mahasiswa_and_is_redirected_to_login(): void
    {
        $this->get(route('admin.mahasiswa'))->assertRedirect('/login');
    }

    public function test_admin_can_view_search_and_filter_mahasiswa_by_asesmen_status(): void
    {
        $mhsSudah = Mahasiswa::create([
            'nim'   => '2501301001',
            'nama'  => 'Budi Santoso',
            'email' => 'budi@mhs.politala.ac.id',
        ]);
        Asesmen::create([
            'id_mahasiswa'   => $mhsSudah->id_Mahasiswa,
            'minat_terpilih' => 'Web Frontend Development',
            'skill_utama'    => 'React',
            'tgl_mulai'      => '2026-10-01',
            'tgl_selesai'    => '2026-10-01',
        ]);

        Mahasiswa::create([
            'nim'   => '2501301002',
            'nama'  => 'Siti Aminah',
            'email' => 'siti@mhs.politala.ac.id',
        ]);

        // Semua mahasiswa
        $this->withSession($this->adminSession())
            ->get(route('admin.mahasiswa'))
            ->assertStatus(200)
            ->assertSee('Budi Santoso')
            ->assertSee('Siti Aminah');

        // Pencarian nama/NIM
        $this->withSession($this->adminSession())
            ->get(route('admin.mahasiswa', ['search' => '2501301001']))
            ->assertStatus(200)
            ->assertSee('Budi Santoso')
            ->assertDontSee('Siti Aminah');

        // Filter sudah asesmen
        $this->withSession($this->adminSession())
            ->get(route('admin.mahasiswa', ['status' => 'sudah']))
            ->assertStatus(200)
            ->assertSee('Budi Santoso')
            ->assertDontSee('Siti Aminah');

        // Filter belum asesmen
        $this->withSession($this->adminSession())
            ->get(route('admin.mahasiswa', ['status' => 'belum']))
            ->assertStatus(200)
            ->assertSee('Siti Aminah')
            ->assertDontSee('Budi Santoso');
    }

    public function test_admin_can_create_and_update_mahasiswa_and_rejects_duplicate_nim_or_email(): void
    {
        // Create
        $this->withSession($this->adminSession())
            ->post(route('admin.mahasiswa.store'), [
                'nim'   => '2601301001',
                'nama'  => 'Rizky Pratama',
                'email' => 'rizky@mhs.politala.ac.id',
            ])
            ->assertRedirect(route('admin.mahasiswa'))
            ->assertSessionHas('success');

        $mhs = Mahasiswa::where('nim', '2601301001')->first();
        $this->assertNotNull($mhs);

        // Duplikat NIM & email ditolak
        $this->withSession($this->adminSession())
            ->from(route('admin.mahasiswa'))
            ->post(route('admin.mahasiswa.store'), [
                'nim'   => '2601301001',
                'nama'  => 'Duplikat',
                'email' => 'rizky@mhs.politala.ac.id',
            ])
            ->assertRedirect(route('admin.mahasiswa'))
            ->assertSessionHasErrors(['nim', 'email']);

        // Update dengan NIM & email yang sama (harus diizinkan karena milik sendiri)
        $this->withSession($this->adminSession())
            ->from(route('admin.mahasiswa'))
            ->put(route('admin.mahasiswa.update', $mhs->id_Mahasiswa), [
                'nim'   => '2601301001',
                'nama'  => 'Rizky Pratama Putra',
                'email' => 'rizky@mhs.politala.ac.id',
            ])
            ->assertRedirect(route('admin.mahasiswa'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('mahasiswa', [
            'id_Mahasiswa' => $mhs->id_Mahasiswa,
            'nama'         => 'Rizky Pratama Putra',
        ]);
    }

    public function test_admin_can_delete_mahasiswa_along_with_asesmen_and_rekomendasi(): void
    {
        $mhs = Mahasiswa::create([
            'nim'   => '2601301055',
            'nama'  => 'Dewi Lestari',
            'email' => 'dewi@mhs.politala.ac.id',
        ]);
        $asesmen = Asesmen::create([
            'id_mahasiswa'   => $mhs->id_Mahasiswa,
            'minat_terpilih' => 'UI/UX Design',
            'tgl_mulai'      => '2026-10-01',
            'tgl_selesai'    => '2026-10-01',
        ]);
        $lomba = Lomba::create([
            'nama'            => 'GEMASTIK',
            'tingkat'         => 'Nasional',
            'deskripsi'       => 'Gemastik',
            'penyelenggara'   => 'Puspresnas',
            'kuota_peserta'   => 10,
            'tanggal_mulai'   => '2026-08-01',
            'tanggal_selesai' => '2026-08-14',
            'jenis_lomba'     => 'Nasional',
        ]);
        $rek = Rekomendasi::create([
            'id_mahasiswa' => $mhs->id_Mahasiswa,
            'id_lomba'     => $lomba->id_lomba,
            'skor'         => 98,
        ]);

        $this->withSession($this->adminSession())
            ->from(route('admin.mahasiswa'))
            ->delete(route('admin.mahasiswa.destroy', $mhs->id_Mahasiswa))
            ->assertRedirect(route('admin.mahasiswa'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('mahasiswa', ['id_Mahasiswa' => $mhs->id_Mahasiswa]);
        $this->assertDatabaseMissing('asesmen', ['id_asesmen' => $asesmen->id_asesmen]);
        $this->assertDatabaseMissing('rekomendasi', ['id_rekomendasi' => $rek->id_rekomendasi]);
    }

    public function test_admin_can_download_mahasiswa_excel_template(): void
    {
        $response = $this->withSession($this->adminSession())
            ->get(route('admin.mahasiswa.template'));

        $response->assertStatus(200);
        $this->assertStringContainsString(
            'Template_Import_Mahasiswa_Politala.xlsx',
            (string) $response->headers->get('content-disposition')
        );
    }

    public function test_updating_or_deleting_nonexistent_mahasiswa_returns_404(): void
    {
        $this->withSession($this->adminSession())
            ->put(route('admin.mahasiswa.update', 99999), [
                'nim'   => '99999999',
                'nama'  => 'Ghost',
                'email' => 'ghost@mhs.politala.ac.id',
            ])
            ->assertStatus(404);

        $this->withSession($this->adminSession())
            ->delete(route('admin.mahasiswa.destroy', 99999))
            ->assertStatus(404);
    }
}
