<?php

namespace Tests\Feature;

use App\Models\Download;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class DownloadFeatureTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::dropIfExists('downloads');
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

        $migration = require database_path('migrations/2026_12_13_173500_create_downloads_table.php');
        $migration->up();
    }

    protected function tearDown(): void
    {
        foreach (Download::all() as $item) {
            $path = public_path('dokumen/download/' . $item->file);
            if (File::exists($path)) {
                File::delete($path);
            }
        }

        parent::tearDown();
    }

    public function test_public_can_view_download_page_and_gallery_navbar_has_download_link(): void
    {
        $response = $this->get(route('media.download'));

        $response->assertStatus(200);
        $response->assertSee('PUSAT DOWNLOAD');
        $response->assertSee(route('media.download'));
    }

    public function test_admin_can_upload_edit_and_delete_download_and_public_can_download(): void
    {
        $admin = User::create([
            'name' => 'Admin Test',
            'email' => 'admin@test.local',
            'password' => bcrypt('secret'),
            'role' => 'admin',
        ]);

        // Admin dashboard navbar contains Konten -> Download
        $this->actingAs($admin)
            ->get(route('admin.download.index'))
            ->assertStatus(200)
            ->assertSee(route('admin.download.index'));

        // Admin uploads PDF document
        $pdf = UploadedFile::fake()->create('jadwal-ajaran-2027.pdf', 120, 'application/pdf');
        $storeResponse = $this->actingAs($admin)->post(route('admin.download.store'), [
            'judul' => 'Jadwal Ajaran Mahasiswa Tahun 2027',
            'kategori' => 'Jadwal Akademik',
            'keterangan' => 'Jadwal perkuliahan resmi tahun ajaran 2027',
            'file' => $pdf,
        ]);

        $storeResponse->assertRedirect(route('admin.download.index'));

        $download = Download::first();
        $this->assertNotNull($download);
        $this->assertSame('Jadwal Ajaran Mahasiswa Tahun 2027', $download->judul);
        $this->assertSame('pdf', $download->ekstensi);
        $this->assertTrue(File::exists(public_path('dokumen/download/' . $download->file)));

        // Public page shows uploaded document & filters work
        $this->get(route('media.download', ['search' => '2027', 'format' => 'pdf']))
            ->assertStatus(200)
            ->assertSee('Jadwal Ajaran Mahasiswa Tahun 2027')
            ->assertSee('Jadwal Akademik')
            ->assertSee(route('media.download.file', $download->id));

        // Guest/public downloads the file and increments counter
        $fileResponse = $this->get(route('media.download.file', $download->id));
        $fileResponse->assertStatus(200);
        $fileResponse->assertDownload('jadwal-ajaran-2027.pdf');

        $this->assertSame(1, $download->fresh()->jumlah_download);

        // Admin updates metadata & replaces file with xlsx
        $oldFile = $download->file;
        $excel = UploadedFile::fake()->create('jadwal-revisi-2027.xlsx', 80, 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        $this->actingAs($admin)->put(route('admin.download.update', $download->id), [
            'judul' => 'Jadwal Ajaran Mahasiswa 2027 Revisi',
            'kategori' => 'Jadwal Akademik',
            'keterangan' => 'Revisi terbaru',
            'file' => $excel,
        ])->assertRedirect(route('admin.download.index'));

        $download->refresh();
        $this->assertSame('Jadwal Ajaran Mahasiswa 2027 Revisi', $download->judul);
        $this->assertSame('xlsx', $download->ekstensi);
        $this->assertFalse(File::exists(public_path('dokumen/download/' . $oldFile)));
        $this->assertTrue(File::exists(public_path('dokumen/download/' . $download->file)));

        // Admin deletes document and file is removed
        $currentFile = $download->file;
        $this->actingAs($admin)
            ->delete(route('admin.download.destroy', $download->id))
            ->assertRedirect(route('admin.download.index'));

        $this->assertDatabaseCount('downloads', 0);
        $this->assertFalse(File::exists(public_path('dokumen/download/' . $currentFile)));
    }

    public function test_admin_upload_rejects_disallowed_executable_extension(): void
    {
        $admin = User::create([
            'name' => 'Admin Test',
            'email' => 'admin2@test.local',
            'password' => bcrypt('secret'),
            'role' => 'admin',
        ]);

        $badFile = UploadedFile::fake()->create('shell.php', 10, 'application/x-php');

        $response = $this->actingAs($admin)->post(route('admin.download.store'), [
            'judul' => 'Bad File',
            'file' => $badFile,
        ]);

        $response->assertSessionHasErrors('file');
        $this->assertDatabaseCount('downloads', 0);
    }

    public function test_non_admin_cannot_access_admin_download_upload(): void
    {
        $user = User::create([
            'name' => 'Alumni Biasa',
            'email' => 'user@test.local',
            'password' => bcrypt('secret'),
            'role' => 'user',
        ]);

        $this->actingAs($user)
            ->get(route('admin.download.index'))
            ->assertStatus(401);
    }
}
