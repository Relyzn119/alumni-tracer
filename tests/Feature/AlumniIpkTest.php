<?php

namespace Tests\Feature;

use App\Models\Alumni;
use App\Models\Dosen;
use App\Models\Peminatan;
use App\Models\Prodi;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class AlumniIpkTest extends TestCase
{
    private array $createdFiles = [];

    protected function setUp(): void
    {
        parent::setUp();

        Schema::dropIfExists('alumnis');
        Schema::dropIfExists('dosens');
        Schema::dropIfExists('prodis');
        Schema::dropIfExists('peminatans');
        Schema::dropIfExists('users');

        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->string('role')->default('user');
            $table->string('npm')->nullable();
            $table->string('fakultas')->nullable();
            $table->string('prodi')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('prodis', function (Blueprint $table) {
            $table->id();
            $table->string('kd_prodi')->nullable();
            $table->string('prodi');
            $table->timestamps();
        });

        Schema::create('peminatans', function (Blueprint $table) {
            $table->id();
            $table->string('kd_peminatan')->nullable();
            $table->string('peminatan');
            $table->timestamps();
        });

        Schema::create('dosens', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->timestamps();
        });

        Schema::create('alumnis', function (Blueprint $table) {
            $table->id();
            $table->string('no_alumni')->nullable();
            $table->string('npm')->unique()->nullable();
            $table->string('nama')->nullable();
            $table->string('stambuk')->nullable();
            $table->unsignedBigInteger('peminatan')->nullable();
            $table->unsignedBigInteger('prodi')->nullable();
            $table->string('fakultas')->nullable();
            $table->string('thn_lulus')->nullable();
            $table->date('sempro')->nullable();
            $table->date('semhas')->nullable();
            $table->date('mejahijau')->nullable();
            $table->date('yudisium')->nullable();
            $table->string('judul')->nullable();
            $table->text('file')->nullable();
            $table->string('nik')->nullable();
            $table->text('ktp')->nullable();
            $table->text('ijazah')->nullable();
            $table->unsignedBigInteger('penguji1')->nullable();
            $table->unsignedBigInteger('penguji2')->nullable();
            $table->unsignedBigInteger('pembimbing1')->nullable();
            $table->unsignedBigInteger('pembimbing2')->nullable();
            $table->string('tempat_lhr')->nullable();
            $table->date('tanggal_lhr')->nullable();
            $table->string('ayah')->nullable();
            $table->string('ibu')->nullable();
            $table->string('ipk')->nullable();
            $table->string('provinsi')->nullable();
            $table->string('kota')->nullable();
            $table->string('kecamatan')->nullable();
            $table->string('kelurahan')->nullable();
            $table->string('gender')->nullable();
            $table->string('pekerjaan')->nullable();
            $table->string('alamat')->nullable();
            $table->string('periode_wisuda')->nullable();
            $table->string('tahun_wisuda')->nullable();
            $table->string('no_hp')->nullable();
            $table->string('facebook')->nullable();
            $table->string('instagram')->nullable();
            $table->string('tiktok')->nullable();
            $table->boolean('status')->default(0);
            $table->timestamps();
        });
    }

    protected function tearDown(): void
    {
        foreach ($this->createdFiles as $path) {
            if (File::exists($path)) {
                File::delete($path);
            }
        }

        parent::tearDown();
    }

    public function test_student_cannot_set_ipk_and_defaults_to_dash_until_admin_or_fakultas_sets_it(): void
    {
        $prodi = Prodi::create(['kd_prodi' => '51', 'prodi' => 'Teknik Informatika']);
        $minat = Peminatan::create(['kd_peminatan' => 'SC', 'peminatan' => 'Sistem Cerdas']);
        $dosen = Dosen::create(['nama' => 'Dr. Andi']);

        $student = User::create([
            'name' => 'Mahasiswa Uji',
            'email' => 'mhs@umi.test',
            'password' => bcrypt('secret'),
            'role' => 'user',
            'npm' => '20239999',
        ]);

        $admin = User::create([
            'name' => 'Super Admin',
            'email' => 'superadmin@umi.test',
            'password' => bcrypt('secret'),
            'role' => 'admin',
        ]);

        $fakultasAdmin = User::create([
            'name' => 'Admin FIK',
            'email' => 'fik@umi.test',
            'password' => bcrypt('secret'),
            'role' => 'fakultas',
            'fakultas' => 'Fakultas Ilmu Komputer',
            'prodi' => 'Teknik Informatika',
        ]);

        // Student registration form shows read-only '-' IPK without editable name="ipk"
        $formRes = $this->actingAs($student)->get(route('Daftar.create'));
        $formRes->assertStatus(200);
        $formRes->assertSee('id="ipk_readonly"', false);
        $formRes->assertDontSee('name="ipk"', false);

        // Student submits form with tampered ipk=4.00 -> must be ignored and stored as '-'
        $foto = UploadedFile::fake()->image('foto.jpg');
        $ktp = UploadedFile::fake()->image('ktp.jpg');
        $ijazah = UploadedFile::fake()->image('ijazah.jpg');

        $this->actingAs($student)->post(route('Daftar.store'), [
            'npm' => '20239999',
            'nama' => 'Mahasiswa Uji',
            'stambuk' => '2020',
            'peminatan' => $minat->id,
            'prodi' => $prodi->id,
            'fakultas' => 'Fakultas Ilmu Komputer',
            'judul' => 'Skripsi Uji',
            'tempat_lhr' => 'Medan',
            'tanggal_lhr' => '2002-01-01',
            'ayah' => 'Bapak',
            'ibu' => 'Ibu',
            'ipk' => '4.00',
            'file' => $foto,
            'ktp' => $ktp,
            'ijazah' => $ijazah,
            'penguji1' => $dosen->id,
            'penguji2' => $dosen->id,
            'pembimbing1' => $dosen->id,
            'pembimbing2' => $dosen->id,
            'provinsi' => 'Sumatera Utara',
            'kota' => 'Medan',
            'kecamatan' => 'Medan Polonia',
            'kelurahan' => 'Madras Hulu',
            'gender' => 'Laki-Laki',
        ])->assertRedirect(route('user.home'));

        $alumni = Alumni::where('npm', '20239999')->firstOrFail();
        $this->createdFiles[] = public_path('images/alumni/' . $alumni->file);
        $this->createdFiles[] = public_path('images/ktp/' . $alumni->ktp);
        $this->createdFiles[] = public_path('images/ijazah/' . $alumni->ijazah);

        $this->assertSame('-', $alumni->ipk);
        $this->assertSame('-', $alumni->display_ipk);

        // Student update also ignores tampered ipk
        $this->actingAs($student)->put(route('Daftar.update', $alumni->id), [
            'nama' => 'Mahasiswa Uji Update',
            'ipk' => '3.99',
        ])->assertRedirect(route('user.home'));

        $this->assertSame('-', $alumni->fresh()->ipk);

        // Super Admin opens edit page and sets IPK to 3.75
        $this->actingAs($admin)
            ->get(route('alumni.edit', $alumni->id))
            ->assertStatus(200)
            ->assertSee('name="ipk"', false);

        $this->actingAs($admin)->put(route('alumni.update', $alumni->id), [
            'npm' => $alumni->npm,
            'nama' => $alumni->nama,
            'ipk' => '3.75',
        ])->assertRedirect(route('alumni.index'));

        $this->assertSame('3.75', $alumni->fresh()->ipk);

        // Invalid IPK like 5.00 is rejected
        $this->actingAs($admin)->put(route('alumni.update', $alumni->id), [
            'npm' => $alumni->npm,
            'nama' => $alumni->nama,
            'ipk' => '5.00',
        ])->assertSessionHasErrors('ipk');

        // Admin Fakultas can update IPK to 3.82 and clearing it resets back to '-'
        $this->actingAs($fakultasAdmin)->put(route('falkutas.update', $alumni->id), [
            'npm' => $alumni->npm,
            'nama' => $alumni->nama,
            'ipk' => '3.82',
        ])->assertRedirect(route('falkutas.index'));

        $this->assertSame('3.82', $alumni->fresh()->ipk);

        $this->actingAs($fakultasAdmin)->put(route('falkutas.update', $alumni->id), [
            'npm' => $alumni->npm,
            'nama' => $alumni->nama,
            'ipk' => '',
        ])->assertRedirect(route('falkutas.index'));

        $this->assertSame('-', $alumni->fresh()->ipk);
    }
}
