<?php

namespace Tests\Feature;

use App\Models\Instruktur;
use App\Models\Lapangan;
use App\Models\Member;
use App\Models\Perlengkapan;
use App\Models\User;
use Database\Seeders\WakandaSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WakandaSystemTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_redirects_to_dashboard_and_displays_seeded_metrics(): void
    {
        $this->seed(WakandaSeeder::class);

        $response = $this->post('/login', [
            'email' => 'user01@wakanda.id',
            'password' => 'password',
        ]);

        $response->assertRedirect(route('dashboard'));

        $dashboard = $this->get('/dashboard');
        $dashboard->assertOk();
        $dashboard->assertSee('Wakanda Olahraga');
        $dashboard->assertSee('Sistem Manajemen Venue & Olahraga');
        $dashboard->assertSee('12 Lapangan');
        $dashboard->assertSee('48 Unit');
        $dashboard->assertSee('152 Pelanggan');
        $dashboard->assertSee('8 Pelatih');
        $dashboard->assertSee('Lapangan Futsal A');
        $dashboard->assertSee('Raket Badminton');
        $dashboard->assertSee('Ahmad Fauzi');
        $dashboard->assertSee('Hanif');
    }

    public function test_admin_can_crud_all_modules(): void
    {
        $admin = User::create([
            'name' => 'AdminTest',
            'email' => 'admin@test.local',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        $this->actingAs($admin);

        // Lapangan
        $this->post(route('lapangan.store'), [
            'nama' => 'Lapangan Padel Baru',
            'jenis_permukaan' => 'Rumput Sintetis',
            'ukuran' => '10m x 20m',
            'status' => 'Tersedia',
            'tarif_per_jam' => 200000,
        ])->assertRedirect(route('lapangan.index'));

        $lapangan = Lapangan::firstOrFail();
        $this->put(route('lapangan.update', $lapangan), [
            'nama' => 'Lapangan Padel Updated',
            'jenis_permukaan' => 'Rumput Sintetis',
            'ukuran' => '10m x 20m',
            'status' => 'Digunakan',
            'tarif_per_jam' => 210000,
        ])->assertRedirect(route('lapangan.index'));
        $this->assertDatabaseHas('lapangan', ['nama' => 'Lapangan Padel Updated', 'status' => 'Digunakan']);

        // Perlengkapan (Alat & Rental)
        $this->post(route('perlengkapan.store'), [
            'nama' => 'Sepatu Futsal',
            'merek' => 'Specs',
            'kategori' => 'Futsal',
            'kondisi' => 'Baik',
            'tarif' => 35000,
            'stok_tersedia' => 6,
            'stok_disewa' => 2,
        ])->assertRedirect(route('perlengkapan.index'));

        $alat = Perlengkapan::firstOrFail();
        $this->assertDatabaseHas('perlengkapan', ['nama' => 'Sepatu Futsal', 'merek' => 'Specs', 'stok_tersedia' => 6]);

        // Member
        $this->post(route('member.store'), [
            'nama' => 'Dewi Lestari',
            'email' => 'dewi@example.com',
            'telepon' => '081111222333',
            'tingkat' => 'VIP',
            'aktif_sejak' => 2025,
            'status' => 'Aktif',
        ])->assertRedirect(route('member.index'));

        $member = Member::firstOrFail();
        $this->assertDatabaseHas('member', ['nama' => 'Dewi Lestari', 'tingkat' => 'VIP']);

        // Instruktur
        $this->post(route('instruktur.store'), [
            'nama' => 'Coach Raka',
            'lisensi' => 'INT-777',
            'spesialisasi' => 'Basket',
            'jadwal' => '10:00 - 12:00',
            'status' => 'Aktif',
        ])->assertRedirect(route('instruktur.index'));

        $instruktur = Instruktur::firstOrFail();
        $this->assertDatabaseHas('instruktur', ['nama' => 'Coach Raka', 'lisensi' => 'INT-777']);

        // Delete allowed for admin
        $this->delete(route('lapangan.destroy', $lapangan))->assertRedirect(route('lapangan.index'));
        $this->delete(route('perlengkapan.destroy', $alat))->assertRedirect(route('perlengkapan.index'));
        $this->delete(route('member.destroy', $member))->assertRedirect(route('member.index'));
        $this->delete(route('instruktur.destroy', $instruktur))->assertRedirect(route('instruktur.index'));
    }

    public function test_petugas_cannot_delete_records(): void
    {
        $petugas = User::create([
            'name' => 'PetugasTest',
            'email' => 'petugas@test.local',
            'password' => bcrypt('password'),
            'role' => 'petugas',
        ]);

        $lapangan = Lapangan::create([
            'nama' => 'Lapangan Uji',
            'jenis_permukaan' => 'Lantai Kayu',
            'ukuran' => 'Standar',
            'status' => 'Tersedia',
            'tarif_per_jam' => 100000,
        ]);

        $this->actingAs($petugas)
            ->delete(route('lapangan.destroy', $lapangan))
            ->assertForbidden();
    }

    public function test_all_module_pages_and_api_render_cleanly(): void
    {
        $this->seed(WakandaSeeder::class);

        $admin = User::where('email', 'user01@wakanda.id')->firstOrFail();

        $this->actingAs($admin);

        $this->get(route('lapangan.index'))->assertOk()->assertSee('Lapangan Futsal A');
        $this->get(route('lapangan.create'))->assertOk();
        $this->get(route('perlengkapan.index'))->assertOk()->assertSee('Raket Badminton');
        $this->get(route('perlengkapan.create'))->assertOk();
        $this->get(route('member.index'))->assertOk()->assertSee('Ahmad Fauzi');
        $this->get(route('member.create'))->assertOk();
        $this->get(route('instruktur.index'))->assertOk()->assertSee('Hanif');
        $this->get(route('instruktur.create'))->assertOk();

        $this->getJson('/api/perlengkapan')->assertOk()->assertJsonFragment(['nama' => 'Raket Badminton']);
    }
}
