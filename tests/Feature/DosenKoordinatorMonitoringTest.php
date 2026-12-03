<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DosenKoordinatorMonitoringTest extends TestCase
{
    use RefreshDatabase;

    private function dosenSession(): array
    {
        return [
            'user' => [
                'id'          => 2,
                'politala_id' => 'DOS001',
                'nama'        => 'Dosen Kemahasiswaan Test',
                'email'       => 'dosen@politala.ac.id',
                'role'        => 'dosen',
            ],
        ];
    }

    private function koordinatorSession(): array
    {
        return [
            'user' => [
                'id'          => 3,
                'politala_id' => 'KOR001',
                'nama'        => 'Koorprodi Test',
                'email'       => 'koor@politala.ac.id',
                'role'        => 'koordinator',
            ],
        ];
    }

    public function test_dosen_can_monitor_all_permitted_pages_with_get_only(): void
    {
        $this->withSession($this->dosenSession())
            ->get(route('admin.dashboard'))
            ->assertStatus(200)
            ->assertSee('Dashboard Kemahasiswaan')
            ->assertDontSee('SISTEM TPK')
            ->assertDontSee('KELOLA KRITERIA');

        $this->withSession($this->dosenSession())
            ->get(route('admin.rekomendasi'))
            ->assertStatus(200);

        $this->withSession($this->dosenSession())
            ->get(route('admin.rekomendasi.lomba', 1))
            ->assertStatus(200);

        $this->withSession($this->dosenSession())
            ->get(route('admin.minat'))
            ->assertStatus(200)
            ->assertSee('DATA MINAT');

        $this->withSession($this->dosenSession())
            ->get(route('admin.skill'))
            ->assertStatus(200)
            ->assertSee('DATA SKILL');

        $this->withSession($this->dosenSession())
            ->get(route('admin.lomba'))
            ->assertStatus(200)
            ->assertSee('DATA LOMBA');

        $this->withSession($this->dosenSession())
            ->get(route('admin.asesmen'))
            ->assertStatus(200)
            ->assertSee('DATA ASESMEN');

        $this->withSession($this->dosenSession())
            ->get(route('admin.mahasiswa'))
            ->assertStatus(200)
            ->assertSee('DATA MAHASISWA');
    }

    public function test_koordinator_can_monitor_all_permitted_pages_with_get_only(): void
    {
        $this->withSession($this->koordinatorSession())
            ->get(route('admin.dashboard'))
            ->assertStatus(200)
            ->assertSee('Dashboard Koordinator')
            ->assertDontSee('SISTEM TPK')
            ->assertDontSee('KELOLA KRITERIA');

        $this->withSession($this->koordinatorSession())
            ->get(route('admin.rekomendasi'))
            ->assertStatus(200);

        $this->withSession($this->koordinatorSession())
            ->get(route('admin.rekomendasi.lomba', 1))
            ->assertStatus(200);

        $this->withSession($this->koordinatorSession())
            ->get(route('admin.minat'))
            ->assertStatus(200)
            ->assertSee('DATA MINAT');

        $this->withSession($this->koordinatorSession())
            ->get(route('admin.skill'))
            ->assertStatus(200)
            ->assertSee('DATA SKILL');

        $this->withSession($this->koordinatorSession())
            ->get(route('admin.lomba'))
            ->assertStatus(200)
            ->assertSee('DATA LOMBA');

        $this->withSession($this->koordinatorSession())
            ->get(route('admin.asesmen'))
            ->assertStatus(200)
            ->assertSee('DATA ASESMEN');

        $this->withSession($this->koordinatorSession())
            ->get(route('admin.mahasiswa'))
            ->assertStatus(200)
            ->assertSee('DATA MAHASISWA');
    }

    public function test_dosen_and_koordinator_cannot_access_tpk_and_kriteria_pages(): void
    {
        foreach ([$this->dosenSession(), $this->koordinatorSession()] as $session) {
            $this->withSession($session)->get(route('admin.tpk'))->assertStatus(403);
            $this->withSession($session)->get(route('admin.tpk.export'))->assertStatus(403);
            $this->withSession($session)->get(route('admin.kriteria'))->assertStatus(403);
        }
    }

    public function test_dosen_and_koordinator_cannot_modify_any_master_data(): void
    {
        foreach ([$this->dosenSession(), $this->koordinatorSession()] as $session) {
            // Minat & Skill
            $this->withSession($session)->post(route('admin.minat.store'), ['nama' => 'Test'])->assertStatus(403);
            $this->withSession($session)->put(route('admin.minat.update', 1), ['nama' => 'Test'])->assertStatus(403);
            $this->withSession($session)->delete(route('admin.minat.destroy', 1))->assertStatus(403);
            $this->withSession($session)->post(route('admin.minat.skill.store', 1), ['nama' => 'Test'])->assertStatus(403);

            $this->withSession($session)->post(route('admin.skill.store'), ['nama' => 'Test'])->assertStatus(403);
            $this->withSession($session)->put(route('admin.skill.update', 1), ['nama' => 'Test'])->assertStatus(403);
            $this->withSession($session)->delete(route('admin.skill.destroy', 1))->assertStatus(403);

            // Lomba & Cabang Lomba
            $this->withSession($session)->post(route('admin.lomba.store'), ['nama' => 'Test'])->assertStatus(403);
            $this->withSession($session)->put(route('admin.lomba.update', 1), ['nama' => 'Test'])->assertStatus(403);
            $this->withSession($session)->delete(route('admin.lomba.destroy', 1))->assertStatus(403);
            $this->withSession($session)->post(route('admin.lomba.cabang.store', 1), ['nama_cabang' => 'Test'])->assertStatus(403);
            $this->withSession($session)->put(route('admin.lomba.cabang.update', 1), ['nama_cabang' => 'Test'])->assertStatus(403);
            $this->withSession($session)->delete(route('admin.lomba.cabang.destroy', 1))->assertStatus(403);

            // Asesmen
            $this->withSession($session)->post(route('admin.asesmen.store'), ['nama' => 'Test'])->assertStatus(403);
            $this->withSession($session)->put(route('admin.asesmen.update', 1), ['nama' => 'Test'])->assertStatus(403);
            $this->withSession($session)->put(route('admin.asesmen.tutup', 1))->assertStatus(403);
            $this->withSession($session)->put(route('admin.asesmen.aktifkan', 1))->assertStatus(403);
            $this->withSession($session)->delete(route('admin.asesmen.destroy', 1))->assertStatus(403);

            // Mahasiswa
            $this->withSession($session)->post(route('admin.mahasiswa.store'), ['nim' => '123'])->assertStatus(403);
            $this->withSession($session)->put(route('admin.mahasiswa.update', 1), ['nim' => '123'])->assertStatus(403);
            $this->withSession($session)->delete(route('admin.mahasiswa.destroy', 1))->assertStatus(403);

            // Kriteria & TPK
            $this->withSession($session)->put(route('admin.kriteria.update', 1), ['skor' => 5])->assertStatus(403);
            $this->withSession($session)->post(route('admin.tpk.save_weights'), [])->assertStatus(403);
        }
    }
}
