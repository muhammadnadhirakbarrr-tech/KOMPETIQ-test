<?php

namespace Tests\Feature;

use App\Models\Minat;
use App\Models\Skill;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SkillTest extends TestCase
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

    public function test_guest_cannot_access_kelola_skill_and_is_redirected_to_login(): void
    {
        $this->get(route('admin.skill'))->assertRedirect('/login');
    }

    public function test_admin_can_view_search_filter_and_sort_skill(): void
    {
        $minatWeb = Minat::create([
            'nama'      => 'Web Development',
            'kategori'  => 'Teknologi & Perangkat Lunak',
            'deskripsi' => 'Web modern',
        ]);
        $minatUi = Minat::create([
            'nama'      => 'UI/UX Design',
            'kategori'  => 'Desain & Multimedia Kreatif',
            'deskripsi' => 'Desain antarmuka',
        ]);

        Skill::create(['nama' => 'Laravel', 'id_minat' => $minatWeb->id_Minat]);
        Skill::create(['nama' => 'Figma', 'id_minat' => $minatUi->id_Minat]);
        Skill::create(['nama' => 'Public Speaking', 'id_minat' => null]);

        // Tampilan normal
        $this->withSession($this->adminSession())
            ->get(route('admin.skill'))
            ->assertStatus(200)
            ->assertSee('Laravel')
            ->assertSee('Figma')
            ->assertSee('Public Speaking');

        // Pencarian
        $this->withSession($this->adminSession())
            ->get(route('admin.skill', ['search' => 'Laravel']))
            ->assertStatus(200)
            ->assertSee('Laravel')
            ->assertDontSee('Figma');

        // Filter belum dikaitkan (Bank Skill)
        $this->withSession($this->adminSession())
            ->get(route('admin.skill', ['id_minat' => 'belum']))
            ->assertStatus(200)
            ->assertSee('Public Speaking')
            ->assertDontSee('Laravel');

        // Filter berdasarkan minat tertentu
        $this->withSession($this->adminSession())
            ->get(route('admin.skill', ['id_minat' => $minatUi->id_Minat]))
            ->assertStatus(200)
            ->assertSee('Figma')
            ->assertDontSee('Laravel');

        // Sorting nama descending
        $this->withSession($this->adminSession())
            ->get(route('admin.skill', ['sort' => 'nama_desc']))
            ->assertStatus(200)
            ->assertSeeInOrder(['Public Speaking', 'Laravel', 'Figma']);
    }

    public function test_admin_can_create_skill_without_minat_and_with_multiple_minat(): void
    {
        $m1 = Minat::create(['nama' => 'Frontend', 'kategori' => 'Teknologi & Perangkat Lunak', 'deskripsi' => 'FE']);
        $m2 = Minat::create(['nama' => 'Mobile', 'kategori' => 'Teknologi & Perangkat Lunak', 'deskripsi' => 'Mobile']);

        // 1. Tambah ke Bank Skill (tanpa minat)
        $this->withSession($this->adminSession())
            ->post(route('admin.skill.store'), [
                'nama' => 'Git & GitHub',
            ])
            ->assertRedirect(route('admin.skill'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('skill', [
            'nama'     => 'Git & GitHub',
            'id_minat' => null,
        ]);

        // 2. Tambah dengan beberapa minat sekaligus
        $this->withSession($this->adminSession())
            ->post(route('admin.skill.store'), [
                'nama'     => 'TypeScript',
                'id_minat' => [$m1->id_Minat, $m2->id_Minat],
            ])
            ->assertRedirect(route('admin.skill'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('skill', ['nama' => 'TypeScript', 'id_minat' => $m1->id_Minat]);
        $this->assertDatabaseHas('skill', ['nama' => 'TypeScript', 'id_minat' => $m2->id_Minat]);
    }

    public function test_create_skill_requires_nama(): void
    {
        $this->withSession($this->adminSession())
            ->from(route('admin.skill'))
            ->post(route('admin.skill.store'), ['nama' => ''])
            ->assertRedirect(route('admin.skill'))
            ->assertSessionHasErrors(['nama']);
    }

    public function test_admin_can_update_skill_name_and_minat_mappings(): void
    {
        $m1 = Minat::create(['nama' => 'Backend', 'kategori' => 'Teknologi & Perangkat Lunak', 'deskripsi' => 'BE']);
        $m2 = Minat::create(['nama' => 'DevOps', 'kategori' => 'Teknologi & Perangkat Lunak', 'deskripsi' => 'Ops']);

        $skill = Skill::create(['nama' => 'PHP', 'id_minat' => $m1->id_Minat]);

        // Ubah nama + pindah relasi ke m2 saja
        $this->withSession($this->adminSession())
            ->from(route('admin.skill'))
            ->put(route('admin.skill.update', $skill->id_skill), [
                'nama'     => 'PHP & Laravel',
                'id_minat' => [$m2->id_Minat],
            ])
            ->assertRedirect(route('admin.skill'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('skill', ['nama' => 'PHP']);
        $this->assertDatabaseMissing('skill', ['nama' => 'PHP & Laravel', 'id_minat' => $m1->id_Minat]);
        $this->assertDatabaseHas('skill', ['nama' => 'PHP & Laravel', 'id_minat' => $m2->id_Minat]);

        $updatedSkill = Skill::where('nama', 'PHP & Laravel')->firstOrFail();

        // Kosongkan minat -> harus tersisa 1 baris di Bank Skill (id_minat = null)
        $this->withSession($this->adminSession())
            ->from(route('admin.skill'))
            ->put(route('admin.skill.update', $updatedSkill->id_skill), [
                'nama'     => 'PHP Core',
                'id_minat' => [],
            ])
            ->assertRedirect(route('admin.skill'));

        $rows = Skill::where('nama', 'PHP Core')->get();
        $this->assertCount(1, $rows);
        $this->assertNull($rows->first()->id_minat);
    }

    public function test_admin_can_delete_all_mappings_of_a_skill(): void
    {
        $m1 = Minat::create(['nama' => 'AI', 'kategori' => 'Teknologi & Perangkat Lunak', 'deskripsi' => 'AI']);
        $m2 = Minat::create(['nama' => 'Data', 'kategori' => 'Teknologi & Perangkat Lunak', 'deskripsi' => 'Data']);

        $s1 = Skill::create(['nama' => 'Python', 'id_minat' => $m1->id_Minat]);
        Skill::create(['nama' => 'Python', 'id_minat' => $m2->id_Minat]);

        $this->withSession($this->adminSession())
            ->from(route('admin.skill'))
            ->delete(route('admin.skill.destroy', $s1->id_skill))
            ->assertRedirect(route('admin.skill'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('skill', ['nama' => 'Python']);
    }

    public function test_updating_or_deleting_nonexistent_skill_returns_404(): void
    {
        $this->withSession($this->adminSession())
            ->put(route('admin.skill.update', 99999), ['nama' => 'Ghost'])
            ->assertStatus(404);

        $this->withSession($this->adminSession())
            ->delete(route('admin.skill.destroy', 99999))
            ->assertStatus(404);
    }
}
