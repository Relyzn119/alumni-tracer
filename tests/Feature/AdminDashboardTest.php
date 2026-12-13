<?php

namespace Tests\Feature;

use App\Models\Alumni;
use App\Models\Mahasiswa;
use App\Models\Prodi;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::dropIfExists('mahasiswas');
        Schema::dropIfExists('alumnis');
        Schema::dropIfExists('prodis');
        Schema::dropIfExists('users');

        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->string('role')->default('user');
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('prodis', function (Blueprint $table) {
            $table->id();
            $table->string('kd_prodi')->nullable();
            $table->string('prodi');
            $table->timestamps();
        });

        Schema::create('alumnis', function (Blueprint $table) {
            $table->id();
            $table->string('npm')->nullable();
            $table->string('nama')->nullable();
            $table->string('stambuk')->nullable();
            $table->string('fakultas')->nullable();
            $table->unsignedBigInteger('prodi')->nullable();
            $table->boolean('status')->default(0);
            $table->timestamps();
        });

        Schema::create('mahasiswas', function (Blueprint $table) {
            $table->id();
            $table->string('kota')->nullable();
            $table->string('provinsi')->nullable();
            $table->string('fakultas')->nullable();
            $table->string('tahun_masuk')->nullable();
            $table->unsignedBigInteger('prodi')->nullable();
            $table->timestamps();
        });
    }

    public function test_admin_dashboard_shows_total_alumni_per_fakultas_and_per_prodi(): void
    {
        $admin = User::create([
            'name' => 'Admin Dashboard',
            'email' => 'admin-dash@umi.test',
            'password' => bcrypt('secret'),
            'role' => 'admin',
        ]);

        $ti = Prodi::create(['kd_prodi' => '51', 'prodi' => 'Teknik Informatika']);
        $si = Prodi::create(['kd_prodi' => '52', 'prodi' => 'Sistem Informasi']);
        $mnj = Prodi::create(['kd_prodi' => '58', 'prodi' => 'Manajemen']);

        Alumni::create(['npm' => '101', 'nama' => 'A1', 'stambuk' => '2020', 'fakultas' => 'Ilmu Komputer', 'prodi' => $ti->id, 'status' => 1]);
        Alumni::create(['npm' => '102', 'nama' => 'A2', 'stambuk' => '2020', 'fakultas' => 'Ilmu Komputer', 'prodi' => $ti->id, 'status' => 0]);
        Alumni::create(['npm' => '103', 'nama' => 'A3', 'stambuk' => '2021', 'fakultas' => 'Ilmu Komputer', 'prodi' => $si->id, 'status' => 1]);
        Alumni::create(['npm' => '104', 'nama' => 'A4', 'stambuk' => '2021', 'fakultas' => 'Ekonomi', 'prodi' => $mnj->id, 'status' => 1]);

        Mahasiswa::create(['kota' => 'Medan', 'provinsi' => 'Sumatera Utara', 'fakultas' => 'Ilmu Komputer', 'tahun_masuk' => '2023', 'prodi' => $ti->id]);

        $response = $this->actingAs($admin)->get(route('admin.home'));

        $response->assertStatus(200);
        $response->assertSee('Total Alumni Per Fakultas');
        $response->assertSee('Total Alumni Per Program Studi');
        $response->assertSee('Ilmu Komputer');
        $response->assertSee('Ekonomi');
        $response->assertSee('Teknik Informatika');
        $response->assertSee('Sistem Informasi');
        $response->assertSee('Manajemen');

        $response->assertViewHas('alumniPerFakultas', function ($collection) {
            $fik = $collection->firstWhere('nama_fakultas', 'Ilmu Komputer');
            $eko = $collection->firstWhere('nama_fakultas', 'Ekonomi');
            return $fik && $fik->total === 3 && $fik->approved === 2 && $fik->pending === 1
                && $eko && $eko->total === 1 && $eko->approved === 1;
        });

        $response->assertViewHas('alumniPerProdi', function ($collection) {
            $tiRow = $collection->firstWhere('nama_prodi', 'Teknik Informatika');
            $siRow = $collection->firstWhere('nama_prodi', 'Sistem Informasi');
            return $tiRow && $tiRow->total === 2 && $tiRow->approved === 1 && $tiRow->pending === 1
                && $siRow && $siRow->total === 1;
        });
    }
}
