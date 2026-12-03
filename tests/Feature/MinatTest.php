<?php

namespace Tests\Feature;

use App\Models\Lomba;
use App\Models\Mahasiswa;
use App\Models\Minat;
use App\Models\Rekomendasi;
use App\Models\Skill;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MinatTest extends TestCase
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

    public function test_guest_cannot_access_kelola_minat_and_is_redirected_to_login(): void
    {
        $response = $this->get(route('admin.minat'));

        $response->assertRedirect('/login');
    }

    public function test_admin_can_view_search_filter_and_sort_minat(): void
    {
        Minat::create([
            'nama'      => 'Web Backend Development',
            'kategori'  => 'Teknologi & Perangkat Lunak',
            'deskripsi' => 'Pengembangan API dan server',
        ]);
        Minat::create([
            'nama'      => 'UI/UX Design',
            'kategori'  => 'Desain & Multimedia Kreatif',
            'deskripsi' => 'Perancangan antarmuka pengguna',
        ]);
        Minat::create([
            'nama'      => 'Cyber Security',
            'kategori'  => 'Teknologi & Perangkat Lunak',
            'deskripsi' => 'Keamanan jaringan dan CTF',
        ]);

        // Tampilan normal
        $this->withSession($this->adminSession())
            ->get(route('admin.minat'))
            ->assertStatus(200)
            ->assertSee('Web Backend Development')
            ->assertSee('UI/UX Design')
            ->assertSee('Cyber Security');

        // Pencarian
        $this->withSession($this->adminSession())
            ->get(route('admin.minat', ['search' => 'UI/UX']))
            ->assertStatus(200)
            ->assertSee('UI/UX Design')
            ->assertDontSee('Cyber Security');

        // Filter kategori
        $this->withSession($this->adminSession())
            ->get(route('admin.minat', ['kategori' => 'Teknologi & Perangkat Lunak']))
            ->assertStatus(200)
            ->assertSee('Web Backend Development')
            ->assertSee('Cyber Security')
            ->assertDontSee('UI/UX Design');

        // Sorting nama descending
        $this->withSession($this->adminSession())
            ->get(route('admin.minat', ['sort' => 'nama_desc']))
            ->assertStatus(200)
            ->assertSeeInOrder(['Web Backend Development', 'UI/UX Design', 'Cyber Security']);
    }

    public function test_admin_can_create_minat_with_skills_and_ignores_blank_skills(): void
    {
        $response = $this->withSession($this->adminSession())
            ->post(route('admin.minat.store'), [
                'nama'      => 'Cloud Engineering',
                'kategori'  => 'Teknologi & Perangkat Lunak',
                'deskripsi' => 'Arsitektur cloud dan container',
                'skills'    => ['Docker', 'Kubernetes', '   '],
            ]);

        $response->assertRedirect(route('admin.minat'));
        $response->assertSessionHas('success');

        $minat = Minat::where('nama', 'Cloud Engineering')->first();
        $this->assertNotNull($minat);
        $this->assertSame('Teknologi & Perangkat Lunak', $minat->kategori);

        $skills = Skill::where('id_minat', $minat->id_Minat)->pluck('nama')->toArray();
        $this->assertCount(2, $skills);
        $this->assertEqualsCanonicalizing(['Docker', 'Kubernetes'], $skills);
    }

    public function test_create_minat_fails_validation_when_required_fields_missing(): void
    {
        $response = $this->withSession($this->adminSession())
            ->from(route('admin.minat'))
            ->post(route('admin.minat.store'), [
                'nama'      => '',
                'kategori'  => 'Teknologi & Perangkat Lunak',
                'deskripsi' => '',
            ]);

        $response->assertRedirect(route('admin.minat'));
        $response->assertSessionHasErrors(['nama', 'deskripsi']);
        $this->assertDatabaseCount('minat', 0);
    }

    public function test_admin_can_update_minat_and_sync_its_skills(): void
    {
        $minat = Minat::create([
            'nama'      => 'Mobile App',
            'kategori'  => 'Teknologi & Perangkat Lunak',
            'deskripsi' => 'Aplikasi mobile awal',
        ]);
        Skill::create(['id_minat' => $minat->id_Minat, 'nama' => 'Flutter']);
        Skill::create(['id_minat' => $minat->id_Minat, 'nama' => 'Dart']);

        // Update dengan jumlah skill lebih banyak (2 -> 3)
        $response = $this->withSession($this->adminSession())
            ->from(route('admin.minat'))
            ->put(route('admin.minat.update', $minat->id_Minat), [
                'nama'      => 'Mobile App Development',
                'kategori'  => 'Teknologi & Perangkat Lunak',
                'deskripsi' => 'Aplikasi Android & iOS',
                'skills'    => ['Kotlin', 'Swift', 'Firebase'],
            ]);

        $response->assertRedirect(route('admin.minat'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('minat', [
            'id_Minat'  => $minat->id_Minat,
            'nama'      => 'Mobile App Development',
            'deskripsi' => 'Aplikasi Android & iOS',
        ]);

        $updatedSkills = Skill::where('id_minat', $minat->id_Minat)->pluck('nama')->toArray();
        $this->assertEqualsCanonicalizing(['Kotlin', 'Swift', 'Firebase'], $updatedSkills);

        // Update dengan jumlah skill lebih sedikit (3 -> 1), skill berlebih harus terhapus
        $this->withSession($this->adminSession())
            ->from(route('admin.minat'))
            ->put(route('admin.minat.update', $minat->id_Minat), [
                'nama'      => 'Mobile App Development',
                'kategori'  => 'Teknologi & Perangkat Lunak',
                'deskripsi' => 'Aplikasi Android & iOS',
                'skills'    => ['Kotlin'],
            ]);

        $reducedSkills = Skill::where('id_minat', $minat->id_Minat)->pluck('nama')->toArray();
        $this->assertSame(['Kotlin'], $reducedSkills);
    }

    public function test_admin_can_store_and_delete_individual_skill_on_minat(): void
    {
        $minat = Minat::create([
            'nama'      => 'Game Development',
            'kategori'  => 'Teknologi & Perangkat Lunak',
            'deskripsi' => 'Pembuatan game',
        ]);

        $this->withSession($this->adminSession())
            ->from(route('admin.minat'))
            ->post(route('admin.minat.skill.store', $minat->id_Minat), [
                'nama' => 'Unity 3D',
            ])
            ->assertRedirect(route('admin.minat'))
            ->assertSessionHas('success');

        $skill = Skill::where('id_minat', $minat->id_Minat)->where('nama', 'Unity 3D')->first();
        $this->assertNotNull($skill);

        $this->withSession($this->adminSession())
            ->from(route('admin.minat'))
            ->delete(route('admin.skill.destroy', $skill->id_skill))
            ->assertRedirect(route('admin.minat'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('skill', ['id_skill' => $skill->id_skill]);
    }

    public function test_admin_can_delete_minat_along_with_related_skills_and_rekomendasi(): void
    {
        $minat = Minat::create([
            'nama'      => 'IoT & Smart Device',
            'kategori'  => 'Teknologi & Perangkat Lunak',
            'deskripsi' => 'Perangkat mikrokontroler',
        ]);
        $skill = Skill::create([
            'id_minat' => $minat->id_Minat,
            'nama'     => 'Arduino',
        ]);
        $mhs = Mahasiswa::create([
            'nim'   => '2501301099',
            'nama'  => 'Mahasiswa Uji',
            'email' => 'uji@mhs.politala.ac.id',
        ]);
        $lomba = Lomba::create([
            'nama'            => 'GEMASTIK Test',
            'id_minat'        => $minat->id_Minat,
            'tingkat'         => 'Nasional',
            'deskripsi'       => 'Lomba IoT',
            'penyelenggara'   => 'Puspresnas',
            'kuota_peserta'   => 3,
            'tanggal_mulai'   => '2026-08-01',
            'tanggal_selesai' => '2026-08-14',
            'jenis_lomba'     => 'Akademik',
        ]);
        $rek = Rekomendasi::create([
            'id_mahasiswa' => $mhs->id_Mahasiswa,
            'id_lomba'     => $lomba->id_lomba,
            'id_minat'     => $minat->id_Minat,
            'id_skill'     => $skill->id_skill,
            'skor'         => 95.50,
        ]);

        $response = $this->withSession($this->adminSession())
            ->from(route('admin.minat'))
            ->delete(route('admin.minat.destroy', $minat->id_Minat));

        $response->assertRedirect(route('admin.minat'));
        $response->assertSessionHas('success');

        $this->assertDatabaseMissing('minat', ['id_Minat' => $minat->id_Minat]);
        $this->assertDatabaseMissing('skill', ['id_skill' => $skill->id_skill]);
        $this->assertDatabaseMissing('rekomendasi', ['id_rekomendasi' => $rek->id_rekomendasi]);
    }

    public function test_updating_or_deleting_nonexistent_minat_returns_404(): void
    {
        $this->withSession($this->adminSession())
            ->put(route('admin.minat.update', 99999), [
                'nama'      => 'Tidak Ada',
                'deskripsi' => 'Tidak Ada',
            ])
            ->assertStatus(404);

        $this->withSession($this->adminSession())
            ->delete(route('admin.minat.destroy', 99999))
            ->assertStatus(404);
    }
}
