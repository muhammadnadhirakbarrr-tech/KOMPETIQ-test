<?php

namespace Tests\Feature;

use App\Models\CabangLomba;
use App\Models\Lomba;
use App\Models\Mahasiswa;
use App\Models\Minat;
use App\Models\Rekomendasi;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LombaTest extends TestCase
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

    public function test_guest_cannot_access_kelola_lomba_and_is_redirected_to_login(): void
    {
        $this->get(route('admin.lomba'))->assertRedirect('/login');
    }

    public function test_admin_can_view_search_and_filter_lomba_by_tingkat(): void
    {
        Lomba::create([
            'nama'            => 'GEMASTIK XIX',
            'tingkat'         => 'Nasional',
            'deskripsi'       => 'Kompetisi TIK nasional',
            'penyelenggara'   => 'Puspresnas',
            'kuota_peserta'   => 15,
            'tanggal_mulai'   => '2026-08-01',
            'tanggal_selesai' => '2026-08-14',
            'jenis_lomba'     => 'Nasional',
        ]);

        Lomba::create([
            'nama'            => 'Hackathon Kalimantan',
            'tingkat'         => 'Regional',
            'deskripsi'       => 'Lomba aplikasi regional',
            'penyelenggara'   => 'Politala',
            'kuota_peserta'   => 10,
            'tanggal_mulai'   => '2026-09-01',
            'tanggal_selesai' => '2026-09-10',
            'jenis_lomba'     => 'Regional',
        ]);

        // Semua data
        $this->withSession($this->adminSession())
            ->get(route('admin.lomba'))
            ->assertStatus(200)
            ->assertSee('GEMASTIK XIX')
            ->assertSee('Hackathon Kalimantan');

        // Pencarian
        $this->withSession($this->adminSession())
            ->get(route('admin.lomba', ['search' => 'GEMASTIK']))
            ->assertStatus(200)
            ->assertSee('GEMASTIK XIX')
            ->assertDontSee('Hackathon Kalimantan');

        // Filter tingkat
        $this->withSession($this->adminSession())
            ->get(route('admin.lomba', ['tingkat' => 'Regional']))
            ->assertStatus(200)
            ->assertSee('Hackathon Kalimantan')
            ->assertDontSee('GEMASTIK XIX');
    }

    public function test_admin_can_create_update_and_delete_lomba(): void
    {
        // Create
        $this->withSession($this->adminSession())
            ->post(route('admin.lomba.store'), [
                'nama'            => 'PKM & PIMNAS',
                'penyelenggara'   => 'Ditjen Diktiristek',
                'tingkat'         => 'Nasional',
                'kuota_peserta'   => 20,
                'tanggal_mulai'   => '2026-06-01',
                'tanggal_selesai' => '2026-08-09',
                'deskripsi'       => 'Program Kreativitas Mahasiswa',
            ])
            ->assertRedirect(route('admin.lomba'))
            ->assertSessionHas('success');

        $lomba = Lomba::where('nama', 'PKM & PIMNAS')->first();
        $this->assertNotNull($lomba);

        // Update
        $this->withSession($this->adminSession())
            ->from(route('admin.lomba'))
            ->put(route('admin.lomba.update', $lomba->id_lomba), [
                'nama'            => 'PKM & PIMNAS 39',
                'penyelenggara'   => 'Kemendiktisaintek',
                'tingkat'         => 'Nasional',
                'kuota_peserta'   => 25,
                'tanggal_mulai'   => '2026-06-01',
                'tanggal_selesai' => '2026-08-15',
                'deskripsi'       => 'Deskripsi baru',
            ])
            ->assertRedirect(route('admin.lomba'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('lomba', [
            'id_lomba'      => $lomba->id_lomba,
            'nama'          => 'PKM & PIMNAS 39',
            'kuota_peserta' => 25,
        ]);

        // Delete (sekalian hapus relasi rekomendasi)
        $mhs = Mahasiswa::create([
            'nim'   => '2501301099',
            'nama'  => 'Mhs Uji',
            'email' => 'mhs@politala.ac.id',
        ]);
        $rek = Rekomendasi::create([
            'id_mahasiswa' => $mhs->id_Mahasiswa,
            'id_lomba'     => $lomba->id_lomba,
            'skor'         => 90,
        ]);

        $this->withSession($this->adminSession())
            ->from(route('admin.lomba'))
            ->delete(route('admin.lomba.destroy', $lomba->id_lomba))
            ->assertRedirect(route('admin.lomba'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('lomba', ['id_lomba' => $lomba->id_lomba]);
        $this->assertDatabaseMissing('rekomendasi', ['id_rekomendasi' => $rek->id_rekomendasi]);
    }

    public function test_lomba_validation_fails_when_end_date_before_start_date_or_fields_empty(): void
    {
        $this->withSession($this->adminSession())
            ->from(route('admin.lomba'))
            ->post(route('admin.lomba.store'), [
                'nama'            => '',
                'penyelenggara'   => '',
                'tingkat'         => '',
                'kuota_peserta'   => 0,
                'tanggal_mulai'   => '2026-08-10',
                'tanggal_selesai' => '2026-08-01',
                'deskripsi'       => '',
            ])
            ->assertRedirect(route('admin.lomba'))
            ->assertSessionHasErrors([
                'nama',
                'penyelenggara',
                'tingkat',
                'kuota_peserta',
                'tanggal_selesai',
                'deskripsi',
            ]);
    }

    public function test_admin_can_crud_cabang_lomba(): void
    {
        $minat1 = Minat::create(['nama' => 'Cyber Security', 'kategori' => 'Teknologi & Perangkat Lunak', 'deskripsi' => 'Sec']);
        $minat2 = Minat::create(['nama' => 'Data Mining', 'kategori' => 'Teknologi & Perangkat Lunak', 'deskripsi' => 'Data']);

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

        // Tambah cabang
        $this->withSession($this->adminSession())
            ->from(route('admin.lomba'))
            ->post(route('admin.lomba.cabang.store', $lomba->id_lomba), [
                'nama_cabang' => 'Bidang Keamanan Siber',
                'id_minat'    => $minat1->id_Minat,
                'kuota'       => 3,
                'deskripsi'   => 'CTF tim 3 orang',
            ])
            ->assertRedirect(route('admin.lomba'))
            ->assertSessionHas('success');

        $cabang = CabangLomba::where('nama_cabang', 'Bidang Keamanan Siber')->first();
        $this->assertNotNull($cabang);

        // Update cabang
        $this->withSession($this->adminSession())
            ->from(route('admin.lomba'))
            ->put(route('admin.lomba.cabang.update', $cabang->id_cabang), [
                'nama_cabang' => 'Bidang Penambangan Data',
                'id_minat'    => $minat2->id_Minat,
                'kuota'       => 4,
                'deskripsi'   => 'Analisis dataset',
            ])
            ->assertRedirect(route('admin.lomba'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('cabang_lomba', [
            'id_cabang'   => $cabang->id_cabang,
            'nama_cabang' => 'Bidang Penambangan Data',
            'id_minat'    => $minat2->id_Minat,
            'kuota'       => 4,
        ]);

        // Hapus cabang
        $this->withSession($this->adminSession())
            ->from(route('admin.lomba'))
            ->delete(route('admin.lomba.cabang.destroy', $cabang->id_cabang))
            ->assertRedirect(route('admin.lomba'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('cabang_lomba', ['id_cabang' => $cabang->id_cabang]);
    }

    public function test_cabang_validation_requires_valid_minat_and_positive_kuota(): void
    {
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

        $this->withSession($this->adminSession())
            ->from(route('admin.lomba'))
            ->post(route('admin.lomba.cabang.store', $lomba->id_lomba), [
                'nama_cabang' => '',
                'id_minat'    => 99999,
                'kuota'       => 0,
            ])
            ->assertRedirect(route('admin.lomba'))
            ->assertSessionHasErrors(['nama_cabang', 'id_minat', 'kuota']);
    }
}
