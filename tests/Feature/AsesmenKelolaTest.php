<?php

namespace Tests\Feature;

use App\Models\Asesmen;
use App\Models\Mahasiswa;
use App\Models\PeriodeAsesmen;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AsesmenKelolaTest extends TestCase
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

    public function test_guest_cannot_access_kelola_asesmen_and_is_redirected_to_login(): void
    {
        $this->get(route('admin.asesmen'))->assertRedirect('/login');
    }

    public function test_admin_can_view_and_search_periode_asesmen(): void
    {
        PeriodeAsesmen::create([
            'nama'         => 'Semester Ganjil 2026/2027',
            'tgl_buka'     => '2026-09-01',
            'tgl_berakhir' => '2026-12-31',
            'status'       => 'Aktif',
        ]);
        PeriodeAsesmen::create([
            'nama'         => 'Semester Genap 2025/2026',
            'tgl_buka'     => '2026-02-01',
            'tgl_berakhir' => '2026-06-30',
            'status'       => 'Selesai',
        ]);

        $this->withSession($this->adminSession())
            ->get(route('admin.asesmen'))
            ->assertStatus(200)
            ->assertSee('Semester Ganjil 2026/2027')
            ->assertSee('Semester Genap 2025/2026');

        $this->withSession($this->adminSession())
            ->get(route('admin.asesmen', ['search' => 'Genap']))
            ->assertStatus(200)
            ->assertSee('Semester Genap 2025/2026')
            ->assertDontSee('Semester Ganjil 2026/2027');
    }

    public function test_admin_can_create_periode_and_close_other_active_periods_when_jadikan_utama(): void
    {
        $lama = PeriodeAsesmen::create([
            'nama'         => 'Periode Lama',
            'tgl_buka'     => '2026-01-01',
            'tgl_berakhir' => '2026-05-31',
            'status'       => 'Aktif',
        ]);

        $response = $this->withSession($this->adminSession())
            ->post(route('admin.asesmen.store'), [
                'nama'          => 'Periode Baru',
                'tgl_buka'      => '2026-09-01',
                'tgl_berakhir'  => '2026-12-31',
                'status'        => 'Aktif',
                'jadikan_utama' => '1',
            ]);

        $response->assertRedirect(route('admin.asesmen'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('periode_asesmen', [
            'id_periode' => $lama->id_periode,
            'status'     => 'Selesai',
        ]);
        $this->assertDatabaseHas('periode_asesmen', [
            'nama'   => 'Periode Baru',
            'status' => 'Aktif',
        ]);
    }

    public function test_create_periode_validates_dates_and_status(): void
    {
        $this->withSession($this->adminSession())
            ->from(route('admin.asesmen'))
            ->post(route('admin.asesmen.store'), [
                'nama'         => '',
                'tgl_buka'     => '2026-12-31',
                'tgl_berakhir' => '2026-09-01',
                'status'       => 'InvalidStatus',
            ])
            ->assertRedirect(route('admin.asesmen'))
            ->assertSessionHasErrors(['nama', 'tgl_berakhir', 'status']);
    }

    public function test_admin_can_update_tutup_aktifkan_and_delete_periode(): void
    {
        $mhs = Mahasiswa::create([
            'nim'   => '2501301099',
            'nama'  => 'Mahasiswa Uji',
            'email' => 'uji@politala.ac.id',
        ]);
        Asesmen::create([
            'id_mahasiswa'   => $mhs->id_Mahasiswa,
            'minat_terpilih' => 'Web Backend',
            'tgl_mulai'      => '2026-09-05',
            'tgl_selesai'    => '2026-09-05',
        ]);

        $p1 = PeriodeAsesmen::create([
            'nama'         => 'Periode Satu',
            'tgl_buka'     => '2026-09-01',
            'tgl_berakhir' => '2026-12-31',
            'status'       => 'Aktif',
        ]);
        $p2 = PeriodeAsesmen::create([
            'nama'         => 'Periode Dua',
            'tgl_buka'     => '2027-01-01',
            'tgl_berakhir' => '2027-05-31',
            'status'       => 'Selesai',
        ]);

        // Update nama
        $this->withSession($this->adminSession())
            ->from(route('admin.asesmen'))
            ->put(route('admin.asesmen.update', $p1->id_periode), [
                'nama'         => 'Periode Satu Revisi',
                'tgl_buka'     => '2026-09-01',
                'tgl_berakhir' => '2026-12-31',
                'status'       => 'Aktif',
            ])
            ->assertRedirect(route('admin.asesmen'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('periode_asesmen', [
            'id_periode' => $p1->id_periode,
            'nama'       => 'Periode Satu Revisi',
        ]);

        // Tutup p1 -> harus merekam snapshot total_respon = 1, total_target = 1
        $this->withSession($this->adminSession())
            ->from(route('admin.asesmen'))
            ->put(route('admin.asesmen.tutup', $p1->id_periode))
            ->assertRedirect(route('admin.asesmen'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('periode_asesmen', [
            'id_periode'   => $p1->id_periode,
            'status'       => 'Selesai',
            'total_respon' => 1,
            'total_target' => 1,
        ]);

        // Aktifkan p2 (sekaligus pastikan p1 tetap Selesai)
        $this->withSession($this->adminSession())
            ->from(route('admin.asesmen'))
            ->put(route('admin.asesmen.aktifkan', $p2->id_periode))
            ->assertRedirect(route('admin.asesmen'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('periode_asesmen', [
            'id_periode' => $p2->id_periode,
            'status'     => 'Aktif',
        ]);

        // Hapus p1
        $this->withSession($this->adminSession())
            ->from(route('admin.asesmen'))
            ->delete(route('admin.asesmen.destroy', $p1->id_periode))
            ->assertRedirect(route('admin.asesmen'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('periode_asesmen', ['id_periode' => $p1->id_periode]);
    }
}
