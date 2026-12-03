<?php

namespace Tests\Feature;

use App\Mail\NotifikasiAsesmenMahasiswa;
use App\Models\Asesmen;
use App\Models\Mahasiswa;
use App\Models\Minat;
use App\Models\PeriodeAsesmen;
use App\Models\Skill;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class AssesmenFormTest extends TestCase
{
    use RefreshDatabase;

    private function createActivePeriod(array $overrides = []): PeriodeAsesmen
    {
        return PeriodeAsesmen::create(array_merge([
            'nama'         => 'Semester Ganjil 2026/2027',
            'tgl_buka'     => now()->subDays(5)->toDateString(),
            'tgl_berakhir' => now()->addDays(10)->toDateString(),
            'status'       => 'Aktif',
        ], $overrides));
    }

    public function test_assesmen_page_shows_closed_notice_when_no_active_period_or_expired(): void
    {
        // Tidak ada periode aktif sama sekali
        $this->get(route('assesmen'))
            ->assertStatus(200)
            ->assertSee('Periode Asesmen Saat Ini Sedang Ditutup');

        // Periode status Aktif tapi tanggal berakhir sudah lewat
        $this->createActivePeriod([
            'tgl_buka'     => now()->subDays(20)->toDateString(),
            'tgl_berakhir' => now()->subDay()->toDateString(),
        ]);

        $this->get(route('assesmen'))
            ->assertStatus(200)
            ->assertSee('Periode Asesmen Saat Ini Sedang Ditutup');
    }

    public function test_assesmen_page_shows_form_with_readonly_nama_when_period_is_active(): void
    {
        $this->createActivePeriod();

        $response = $this->get(route('assesmen'));

        $response->assertStatus(200)
            ->assertSee('Data Identitas Mahasiswa')
            ->assertSee('Terkunci otomatis sesuai pangkalan data mahasiswa.')
            ->assertSee('readonly', false);
    }

    public function test_cek_nim_returns_student_data_when_registered_and_error_when_missing_or_empty(): void
    {
        Mahasiswa::create([
            'nim'   => '2501301082',
            'nama'  => 'Muhammad Nadhir Akbar',
            'email' => 'nadhir@mhs.politala.ac.id',
        ]);

        // NIM kosong
        $this->getJson(route('assesmen.cek-nim', ['nim' => '']))
            ->assertStatus(200)
            ->assertJson([
                'success' => false,
                'message' => 'NIM tidak boleh kosong.',
            ]);

        // NIM tidak terdaftar
        $this->getJson(route('assesmen.cek-nim', ['nim' => '99999999']))
            ->assertStatus(200)
            ->assertJson([
                'success' => false,
                'message' => 'Mahasiswa dengan NIM tersebut tidak ditemukan.',
            ]);

        // NIM terdaftar resmi
        $this->getJson(route('assesmen.cek-nim', ['nim' => ' 2501301082 ']))
            ->assertStatus(200)
            ->assertJson([
                'success' => true,
                'nim'     => '2501301082',
                'nama'    => 'Muhammad Nadhir Akbar',
                'email'   => 'nadhir@mhs.politala.ac.id',
            ]);
    }

    public function test_submit_assesmen_is_rejected_when_period_is_closed(): void
    {
        Mahasiswa::create([
            'nim'   => '2501301082',
            'nama'  => 'Muhammad Nadhir Akbar',
            'email' => 'nadhir@mhs.politala.ac.id',
        ]);

        $response = $this->post(route('assesmen.store'), [
            'nim'   => '2501301082',
            'nama'  => 'Muhammad Nadhir Akbar',
            'minat' => ['Web Frontend Development'],
        ]);

        $response->assertRedirect(route('assesmen'));
        $response->assertSessionHas('error');
        $this->assertDatabaseCount('asesmen', 0);
    }

    public function test_submit_assesmen_fails_when_nim_is_unregistered_or_nama_is_empty(): void
    {
        $this->createActivePeriod();

        // NIM tidak terdaftar -> harus ditolak dan TIDAK boleh membuat record mahasiswa baru
        $response = $this->from(route('assesmen'))
            ->post(route('assesmen.store'), [
                'nim'   => '26999999',
                'nama'  => 'Mahasiswa Asal',
                'minat' => ['Web Frontend Development'],
            ]);

        $response->assertRedirect(route('assesmen'));
        $response->assertSessionHasErrors(['nim']);
        $this->assertDatabaseMissing('mahasiswa', ['nim' => '26999999']);
        $this->assertDatabaseCount('asesmen', 0);

        // NIM kosong dan nama kosong
        $this->from(route('assesmen'))
            ->post(route('assesmen.store'), [
                'nim'  => '',
                'nama' => '',
            ])
            ->assertRedirect(route('assesmen'))
            ->assertSessionHasErrors(['nim', 'nama']);
    }

    public function test_registered_student_can_submit_and_update_assesmen_and_receives_notification_mail(): void
    {
        Mail::fake();
        $this->createActivePeriod();

        $minatWeb = Minat::create([
            'nama'      => 'Web Backend & Cloud Development',
            'kategori'  => 'Teknologi & Perangkat Lunak',
            'deskripsi' => 'Server dan cloud',
        ]);
        Skill::create(['id_minat' => $minatWeb->id_Minat, 'nama' => 'PHP & Laravel']);

        $mhs = Mahasiswa::create([
            'nim'   => '2501301082',
            'nama'  => 'Muhammad Nadhir Akbar',
            'email' => 'nadhir@mhs.politala.ac.id',
        ]);

        // 1. Submit pertama
        $response = $this->post(route('assesmen.store'), [
            'nim'         => '2501301082',
            'nama'        => 'Muhammad Nadhir Akbar',
            'minat'       => ['Web Backend & Cloud Development', 'UI/UX & Product Design'],
            'prioritas'   => 'Web Backend & Cloud Development',
            'skills'      => ['UI/UX Design', 'PHP & Laravel', 'Git'],
            'opportunity' => ['Lomba & Hackathon', 'Magang/MSIB'],
        ]);

        $response->assertRedirect(route('assesmen'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('asesmen', [
            'id_mahasiswa'     => $mhs->id_Mahasiswa,
            'minat_terpilih'   => 'Web Backend & Cloud Development',
            'skill_utama'      => 'PHP & Laravel',
            'skill_tambahan'   => 'UI/UX Design, Git',
            'peluang_terpilih' => 'Lomba & Hackathon, Magang/MSIB',
        ]);

        Mail::assertSent(NotifikasiAsesmenMahasiswa::class, function ($mail) use ($mhs) {
            return $mail->hasTo($mhs->email);
        });

        // 2. Submit pembaruan oleh NIM yang sama -> harus update baris yang sama (tetap 1 row)
        $this->post(route('assesmen.store'), [
            'nim'       => '2501301082',
            'nama'      => 'Muhammad Nadhir Akbar',
            'prioritas' => 'Web Backend & Cloud Development',
            'skills'    => ['PHP & Laravel'],
        ])
            ->assertRedirect(route('assesmen'))
            ->assertSessionHas('success');

        $this->assertDatabaseCount('asesmen', 1);
        $asesmen = Asesmen::where('id_mahasiswa', $mhs->id_Mahasiswa)->first();
        $this->assertNull($asesmen->skill_tambahan);
    }
}
