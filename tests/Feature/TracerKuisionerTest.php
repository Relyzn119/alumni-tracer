<?php

namespace Tests\Feature;

use App\Models\Alumni;
use App\Models\Peminatan;
use App\Models\Prodi;
use App\Models\TracerAlumni;
use App\Models\TracerCategory;
use App\Models\TracerQuestion;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class TracerKuisionerTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::dropIfExists('tracer_questions');
        Schema::dropIfExists('tracer_categories');
        Schema::dropIfExists('alumni_careers');
        Schema::dropIfExists('tracer_alumnis');
        Schema::dropIfExists('alumnis');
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

        Schema::create('alumnis', function (Blueprint $table) {
            $table->id();
            $table->string('npm')->unique()->nullable();
            $table->string('nama')->nullable();
            $table->string('fakultas')->nullable();
            $table->unsignedBigInteger('peminatan')->nullable();
            $table->unsignedBigInteger('prodi')->nullable();
            $table->string('nik')->nullable();
            $table->boolean('status')->default(0);
            $table->timestamps();
        });

        $tracerMigration = require database_path('migrations/2026_08_05_153621_create_tracer_alumnis_table.php');
        $tracerMigration->up();

        $careerMigration = require database_path('migrations/2026_08_05_153819_create_alumni_careers_table.php');
        $careerMigration->up();

        $kuisionerMigration = require database_path('migrations/2026_12_13_180000_create_tracer_kuisioner_tables.php');
        $kuisionerMigration->up();
    }

    public function test_default_categories_and_questions_are_seeded_on_migrate(): void
    {
        $this->assertGreaterThanOrEqual(7, TracerCategory::count());
        $this->assertDatabaseHas('tracer_categories', ['judul' => 'Identitas Alumni']);
        $this->assertDatabaseHas('tracer_categories', ['judul' => '13. Matriks Evaluasi Kompetensi']);
        $this->assertDatabaseHas('tracer_questions', ['field_key' => 'f8_status']);
        $this->assertDatabaseHas('tracer_questions', ['field_key' => 'f17_kompetensi']);
    }

    public function test_admin_can_crud_reorder_categories_and_fields_and_user_tracer_reflects_changes(): void
    {
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@umi.test',
            'password' => bcrypt('secret'),
            'role' => 'admin',
        ]);

        $prodi = Prodi::create(['kd_prodi' => '51', 'prodi' => 'Teknik Informatika']);
        $minat = Peminatan::create(['kd_peminatan' => 'SC', 'peminatan' => 'Sistem Cerdas']);

        $alumniUser = User::create([
            'name' => 'Budi Santoso',
            'email' => 'budi@umi.test',
            'password' => bcrypt('secret'),
            'role' => 'user',
            'npm' => '20230001',
        ]);

        Alumni::create([
            'npm' => '20230001',
            'nama' => 'Budi Santoso',
            'fakultas' => 'Ilmu Komputer',
            'prodi' => $prodi->id,
            'peminatan' => $minat->id,
            'nik' => '127100001111',
            'status' => 1,
        ]);

        // 1. Admin dashboard Kuisioner page loads and navbar includes Kuisioner
        $this->actingAs($admin)
            ->get(route('admin.kuisioner.index'))
            ->assertStatus(200)
            ->assertSee('Identitas Alumni')
            ->assertSee(route('admin.kuisioner.index'));

        // 2. Admin adds a field inside Identitas Alumni (e.g., Domisili / Checkbox Hobi) and deletes NPWP
        $identitas = TracerCategory::where('kode', 'identitas_alumni')->firstOrFail();
        $npwpQuestion = TracerQuestion::where('category_id', $identitas->id)->where('field_key', 'npwp')->firstOrFail();

        $this->actingAs($admin)
            ->delete(route('admin.kuisioner.question.destroy', $npwpQuestion->id))
            ->assertRedirect(route('admin.kuisioner.category.show', $identitas->id));

        $this->assertDatabaseMissing('tracer_questions', ['id' => $npwpQuestion->id]);

        $this->actingAs($admin)->post(route('admin.kuisioner.question.store', $identitas->id), [
            'label' => 'Alamat Domisili Saat Ini',
            'tipe_field' => 'textarea',
            'lebar_kolom' => 12,
            'urutan' => 4,
            'is_active' => 1,
        ])->assertRedirect(route('admin.kuisioner.category.show', $identitas->id));

        // 3. Admin adds a new category "Matriks Evaluasi Pekerjaan" and adds multiple field types inside it
        $this->actingAs($admin)->post(route('admin.kuisioner.category.store'), [
            'judul' => 'Matriks Evaluasi Pekerjaan',
            'deskripsi' => 'Evaluasi pengalaman selama bekerja',
            'ikon' => 'fa-solid fa-briefcase',
            'warna_header' => 'teal-lt',
            'urutan' => 8,
            'is_active' => 1,
        ]);

        $evalCategory = TracerCategory::where('judul', 'Matriks Evaluasi Pekerjaan')->firstOrFail();

        // Add checkbox field
        $this->actingAs($admin)->post(route('admin.kuisioner.question.store', $evalCategory->id), [
            'label' => 'Fasilitas Kerja yang Diterima',
            'tipe_field' => 'checkbox',
            'lebar_kolom' => 6,
            'urutan' => 1,
            'is_active' => 1,
            'option_labels' => ['BPJS Kesehatan', 'Tunjangan Transport', 'Bonus Tahunan'],
            'option_values' => ['bpjs', 'transport', 'bonus'],
        ])->assertRedirect(route('admin.kuisioner.category.show', $evalCategory->id));

        // Add select/combobox field
        $this->actingAs($admin)->post(route('admin.kuisioner.question.store', $evalCategory->id), [
            'label' => 'Sistem Kerja Saat Ini',
            'tipe_field' => 'select',
            'lebar_kolom' => 6,
            'urutan' => 2,
            'is_active' => 1,
            'option_labels' => ['WFO', 'WFH', 'Hybrid'],
            'option_values' => ['wfo', 'wfh', 'hybrid'],
        ]);

        // Add matrix_single field inside Matriks Evaluasi Pekerjaan
        $this->actingAs($admin)->post(route('admin.kuisioner.question.store', $evalCategory->id), [
            'label' => 'Penilaian Kepuasan Aspek Pekerjaan',
            'tipe_field' => 'matrix_single',
            'lebar_kolom' => 12,
            'urutan' => 3,
            'is_active' => 1,
            'matrix_row_header' => 'Aspek Pekerjaan',
            'matrix_row_labels' => ['Kenyamanan Lingkungan Kerja', 'Kesesuaian Gaji'],
            'matrix_col_values' => ['1', '2', '3', '4', '5'],
            'matrix_col_labels' => ['1', '2', '3', '4', '5'],
        ]);

        // 4. Admin moves "13. Matriks Evaluasi Kompetensi" to position 15 (very bottom)
        $kompetensiCat = TracerCategory::where('kode', 'matriks_kompetensi')->firstOrFail();
        $this->actingAs($admin)->post(route('admin.kuisioner.category.reorder'), [
            'orders' => [
                $kompetensiCat->id => 15,
            ],
        ])->assertRedirect(route('admin.kuisioner.index'));

        $this->assertSame(15, $kompetensiCat->fresh()->urutan);

        // 5. User opens /alumni-tracer and sees updated fields, deleted NPWP gone, and reordered category at the bottom
        $userPage = $this->actingAs($alumniUser)->get(route('user.tracer.index'));
        $userPage->assertStatus(200);
        $userPage->assertDontSee('NPWP (Opsional)');
        $userPage->assertSee('Alamat Domisili Saat Ini');
        $userPage->assertSee('Matriks Evaluasi Pekerjaan');
        $userPage->assertSee('Fasilitas Kerja yang Diterima');
        $userPage->assertSee('Sistem Kerja Saat Ini');
        $userPage->assertSee('Kenyamanan Lingkungan Kerja');

        // Verify "Matriks Evaluasi Pekerjaan" appears before "13. Matriks Evaluasi Kompetensi" (which is now #15 at bottom)
        $html = $userPage->getContent();
        $posEval = strpos($html, 'Matriks Evaluasi Pekerjaan');
        $posKomp = strpos($html, '13. Matriks Evaluasi Kompetensi');
        $this->assertNotFalse($posEval);
        $this->assertNotFalse($posKomp);
        $this->assertGreaterThan($posEval, $posKomp);

        // 6. User submits questionnaire with both legacy and newly created dynamic fields
        $domisiliQ = TracerQuestion::where('category_id', $identitas->id)->where('label', 'Alamat Domisili Saat Ini')->firstOrFail();
        $fasilitasQ = TracerQuestion::where('category_id', $evalCategory->id)->where('label', 'Fasilitas Kerja yang Diterima')->firstOrFail();
        $sistemQ = TracerQuestion::where('category_id', $evalCategory->id)->where('label', 'Sistem Kerja Saat Ini')->firstOrFail();

        $submitResponse = $this->actingAs($alumniUser)->post(route('user.tracer.store'), [
            'answers' => [
                'nik' => '127100001111',
                'no_hp' => '08123456789',
                $domisiliQ->field_key => 'Jl. Sudirman No. 10 Medan',
                'f8_status' => '1',
                'f5c_nama_instansi' => 'PT. Teknologi Nusantara',
                'f5a1_provinsi' => 'Sumatera Utara',
                'f5a2_kabupaten' => 'Medan',
                $fasilitasQ->field_key => ['bpjs', 'bonus'],
                $sistemQ->field_key => 'hybrid',
                'f17_kompetensi' => [
                    'f1761_f1762' => ['A' => '4', 'B' => '5'],
                ],
                'f21_metode_pembelajaran' => [
                    'f21' => '2',
                ],
            ],
        ]);

        $submitResponse->assertRedirect(route('user.tracer.index'));

        $saved = TracerAlumni::first();
        $this->assertNotNull($saved);
        $this->assertSame(1, (int) $saved->f8_status);
        $this->assertSame('PT. Teknologi Nusantara', $saved->f5c_nama_instansi);
        $this->assertSame('Jl. Sudirman No. 10 Medan', $saved->getAnswer($domisiliQ->field_key));
        $this->assertSame(['bpjs', 'bonus'], $saved->getAnswer($fasilitasQ->field_key));
        $this->assertSame('hybrid', $saved->getAnswer($sistemQ->field_key));
        $this->assertDatabaseHas('alumni_careers', [
            'perusahaan' => 'PT. Teknologi Nusantara',
            'is_current' => 1,
        ]);

        // 7. Admin previews tracer entry and sees "Data Utama" and "Data Kuisioner" tabs with formatted answers
        $adminTracerPage = $this->actingAs($admin)->get(route('tracer-alumni.index'));
        $adminTracerPage->assertStatus(200);
        $adminTracerPage->assertSee('Data Utama');
        $adminTracerPage->assertSee('Data Kuisioner');
        $adminTracerPage->assertSee('BPJS Kesehatan');
        $adminTracerPage->assertSee('Bonus Tahunan');
        $adminTracerPage->assertSee('Hybrid');
        $adminTracerPage->assertSee(route('admin.tracer.export'));

        // 8. Admin exports Tracer Alumni Excel (.xlsx) and non-admin is blocked
        $this->actingAs($alumniUser)
            ->get(route('admin.tracer.export'))
            ->assertStatus(401);

        $exportResponse = $this->actingAs($admin)->get(route('admin.tracer.export'));
        $exportResponse->assertStatus(200);
        $exportResponse->assertDownload('data_tracer_alumni_semua_' . date('Y-m-d') . '.xlsx');

        $exportInstance = new \App\Exports\TracerAlumniExport();
        $headings = $exportInstance->headings();
        $rows = $exportInstance->array();

        $this->assertContains('NPM', $headings);
        $this->assertContains('Fasilitas Kerja yang Diterima', $headings);
        $this->assertCount(1, $rows);
        $this->assertContains('20230001', $rows[0]);
        $this->assertContains('BPJS Kesehatan, Bonus Tahunan', $rows[0]);
        $this->assertContains('Hybrid', $rows[0]);
    }
}
