<?php

namespace Database\Seeders;

use App\Models\TracerCategory;
use App\Models\TracerQuestion;
use Illuminate\Database\Seeder;

class TracerKuisionerSeeder extends Seeder
{
    /**
     * Seed default Tracer Study categories & questions matching the original form.
     */
    public function run(): void
    {
        if (TracerCategory::count() > 0) {
            return;
        }

        // 1. Identitas Alumni
        $identitas = TracerCategory::create([
            'kode' => 'identitas_alumni',
            'judul' => 'Identitas Alumni',
            'deskripsi' => 'Data identitas dasar alumni dan kontak tambahan yang dapat dihubungi.',
            'ikon' => 'fa-solid fa-id-card',
            'warna_header' => 'primary',
            'urutan' => 1,
            'is_active' => true,
            'show_alumni_profile' => true,
            'conditional_status' => null,
        ]);

        $this->seedQuestions($identitas->id, [
            [
                'field_key' => 'nik',
                'label' => 'NIK (Opsional)',
                'placeholder' => 'Nomor Induk Kependudukan',
                'tipe_field' => 'text',
                'lebar_kolom' => 4,
                'is_required' => false,
            ],
            [
                'field_key' => 'npwp',
                'label' => 'NPWP (Opsional)',
                'placeholder' => 'Nomor NPWP',
                'tipe_field' => 'text',
                'lebar_kolom' => 4,
                'is_required' => false,
            ],
            [
                'field_key' => 'no_hp',
                'label' => 'Nomor HP / Whatsapp (Opsional)',
                'placeholder' => '08xxxxxxxxxx',
                'tipe_field' => 'tel',
                'lebar_kolom' => 4,
                'is_required' => false,
            ],
        ]);

        // 2. Status Utama Saat Ini
        $status = TracerCategory::create([
            'kode' => 'status_utama',
            'judul' => '1. Jelaskan Status Anda Saat Ini?',
            'deskripsi' => 'Pilih satu status utama yang paling menggambarkan kondisi Anda saat ini.',
            'ikon' => 'fa-solid fa-user-doctor',
            'warna_header' => 'primary-lt',
            'urutan' => 2,
            'is_active' => true,
            'show_alumni_profile' => false,
            'conditional_status' => null,
        ]);

        $this->seedQuestions($status->id, [
            [
                'field_key' => 'f8_status',
                'label' => 'Status Anda Saat Ini',
                'tipe_field' => 'radio_card',
                'lebar_kolom' => 12,
                'is_required' => true,
                'opsi' => [
                    'choices' => [
                        ['value' => '1', 'label' => 'Bekerja (Full Time / Part Time)'],
                        ['value' => '3', 'label' => 'Wiraswasta / Pemilik Usaha'],
                        ['value' => '4', 'label' => 'Melanjutkan Pendidikan'],
                        ['value' => '5', 'label' => 'Tidak Kerja Tetapi Sedang Mencari Kerja'],
                        ['value' => '2', 'label' => 'Belum Memungkinkan Bekerja (Menikah, Mengurus Keluarga, dll)'],
                    ],
                ],
            ],
        ]);

        // 3. Informasi Bekerja & Wiraswasta
        $kerja = TracerCategory::create([
            'kode' => 'bekerja_wiraswasta',
            'judul' => 'Informasi Bekerja & Wiraswasta',
            'deskripsi' => 'Diisi oleh alumni yang bekerja atau berwiraswasta.',
            'ikon' => 'fa-solid fa-briefcase',
            'warna_header' => 'info-lt',
            'urutan' => 3,
            'is_active' => true,
            'show_alumni_profile' => false,
            'conditional_status' => ['1', '3'],
        ]);

        $this->seedQuestions($kerja->id, [
            [
                'field_key' => 'f502_bulan_cari_kerja',
                'label' => '2. Berapa bulan sebelum/setelah lulus Anda memperoleh pekerjaan / wiraswasta pertama?',
                'placeholder' => 'Contoh: 3',
                'tipe_field' => 'number',
                'lebar_kolom' => 6,
                'opsi' => ['suffix' => 'Bulan'],
            ],
            [
                'field_key' => 'f505_gaji',
                'label' => '3. Rata-rata pendapatan per bulan (Take Home Pay)?',
                'placeholder' => 'Contoh: 4500000',
                'tipe_field' => 'currency',
                'lebar_kolom' => 6,
                'opsi' => ['prefix' => 'Rp'],
            ],
            [
                'field_key' => 'f5a1_provinsi',
                'label' => '4a. Provinsi Tempat Kerja',
                'placeholder' => 'Masukkan Provinsi',
                'tipe_field' => 'text',
                'lebar_kolom' => 6,
            ],
            [
                'field_key' => 'f5a2_kabupaten',
                'label' => '4b. Kota / Kabupaten Tempat Kerja',
                'placeholder' => 'Masukkan Kota/Kabupaten',
                'tipe_field' => 'text',
                'lebar_kolom' => 6,
            ],
            [
                'field_key' => 'f1101_jenis_instansi',
                'label' => '5. Jenis Perusahaan / Instansi Tempat Bekerja',
                'placeholder' => '-- Pilih Jenis Instansi --',
                'tipe_field' => 'select',
                'lebar_kolom' => 6,
                'opsi' => [
                    'choices' => [
                        ['value' => '1', 'label' => 'Instansi Pemerintah (Termasuk BUMN/BUMD)'],
                        ['value' => '2', 'label' => 'Organisasi Non-profit / Lembaga Swadaya Masyarakat'],
                        ['value' => '3', 'label' => 'Perusahaan Swasta'],
                        ['value' => '4', 'label' => 'Wiraswasta / Perusahaan Sendiri'],
                        ['value' => '5', 'label' => 'BUMN/BUMD'],
                        ['value' => '6', 'label' => 'Institusi/Organisasi Multilateral'],
                        ['value' => '7', 'label' => 'Lainnya'],
                    ],
                ],
            ],
            [
                'field_key' => 'f5c_nama_instansi',
                'label' => '6. Nama Perusahaan / Kantor Tempat Bekerja',
                'placeholder' => 'Contoh: PT. Bank Mandiri',
                'tipe_field' => 'text',
                'lebar_kolom' => 6,
            ],
            [
                'field_key' => 'f5d_tingkat_instansi',
                'label' => '8. Tingkat Tempat Kerja / Tingkat Instansi',
                'placeholder' => '-- Pilih Tingkat --',
                'tipe_field' => 'select',
                'lebar_kolom' => 6,
                'opsi' => [
                    'choices' => [
                        ['value' => 'Lokal/Wilayah', 'label' => 'Lokal / Wilayah / Berizin Lokal'],
                        ['value' => 'Nasional', 'label' => 'Nasional / Berizin Nasional'],
                        ['value' => 'Internasional', 'label' => 'Internasional / Multinasional'],
                    ],
                ],
            ],
            [
                'field_key' => 'f14_hubungan_studi',
                'label' => '11. Seberapa erat hubungan bidang studi dengan pekerjaan Anda?',
                'placeholder' => '-- Pilih Erat/Tidak --',
                'tipe_field' => 'select',
                'lebar_kolom' => 6,
                'opsi' => [
                    'choices' => [
                        ['value' => '1', 'label' => 'Sangat Erat'],
                        ['value' => '2', 'label' => 'Erat'],
                        ['value' => '3', 'label' => 'Cukup Erat'],
                        ['value' => '4', 'label' => 'Kurang Erat'],
                        ['value' => '5', 'label' => 'Tidak Sama Sekali'],
                    ],
                ],
            ],
            [
                'field_key' => 'f15_pendidikan_sesuai',
                'label' => '12. Tingkat pendidikan apa yang paling sesuai untuk pekerjaan Anda saat ini?',
                'placeholder' => '-- Pilih Tingkat --',
                'tipe_field' => 'select',
                'lebar_kolom' => 12,
                'opsi' => [
                    'choices' => [
                        ['value' => '1', 'label' => 'Setingkat Lebih Tinggi'],
                        ['value' => '2', 'label' => 'Tingkat yang Sama'],
                        ['value' => '3', 'label' => 'Setingkat Lebih Rendah'],
                        ['value' => '4', 'label' => 'Tidak Perlu Pendidikan Tinggi'],
                    ],
                ],
            ],
        ]);

        // 4. Informasi Melanjutkan Pendidikan
        $studi = TracerCategory::create([
            'kode' => 'melanjutkan_pendidikan',
            'judul' => 'Informasi Melanjutkan Pendidikan',
            'deskripsi' => 'Diisi oleh alumni yang sedang melanjutkan studi.',
            'ikon' => 'fa-solid fa-graduation-cap',
            'warna_header' => 'warning-lt',
            'urutan' => 4,
            'is_active' => true,
            'show_alumni_profile' => false,
            'conditional_status' => ['4'],
        ]);

        $this->seedQuestions($studi->id, [
            [
                'field_key' => 'f18b_perguruan_tinggi',
                'label' => '9a. Nama Perguruan Tinggi',
                'placeholder' => 'Contoh: Universitas Indonesia',
                'tipe_field' => 'text',
                'lebar_kolom' => 6,
            ],
            [
                'field_key' => 'f18c_prodi',
                'label' => '9b. Program Studi',
                'placeholder' => 'Contoh: Magister Teknik Informatika',
                'tipe_field' => 'text',
                'lebar_kolom' => 6,
            ],
            [
                'field_key' => 'f18d_tanggal_masuk',
                'label' => '9c. Tanggal Masuk Studi Lanjut',
                'tipe_field' => 'date',
                'lebar_kolom' => 6,
            ],
            [
                'field_key' => 'f1201_sumber_dana',
                'label' => '10. Sumber Pembiayaan Kuliah',
                'placeholder' => '-- Pilih Sumber Biaya --',
                'tipe_field' => 'select',
                'lebar_kolom' => 6,
                'opsi' => [
                    'choices' => [
                        ['value' => '1', 'label' => 'Biaya Sendiri / Keluarga'],
                        ['value' => '2', 'label' => 'Beasiswa ADIK'],
                        ['value' => '3', 'label' => 'Beasiswa BIDIKMISI / KIP-K'],
                        ['value' => '4', 'label' => 'Beasiswa PPA'],
                        ['value' => '5', 'label' => 'Beasiswa AFIRMASI'],
                        ['value' => '6', 'label' => 'Beasiswa Perusahaan / Swasta'],
                        ['value' => '7', 'label' => 'Lainnya'],
                    ],
                ],
            ],
        ]);

        // 5. Proses Mencari Pekerjaan
        $cariKerja = TracerCategory::create([
            'kode' => 'proses_mencari_kerja',
            'judul' => 'Proses Mencari Pekerjaan',
            'deskripsi' => 'Riwayat pencarian kerja sebelum dan sesudah lulus.',
            'ikon' => 'fa-solid fa-magnifying-glass',
            'warna_header' => 'success-lt',
            'urutan' => 5,
            'is_active' => true,
            'show_alumni_profile' => false,
            'conditional_status' => ['1', '3', '5'],
        ]);

        $this->seedQuestions($cariKerja->id, [
            [
                'field_key' => 'f301_waktu_cari_kerja',
                'label' => '15. Kapan Anda mulai mencari pekerjaan?',
                'placeholder' => '-- Pilih --',
                'tipe_field' => 'select',
                'lebar_kolom' => 12,
                'opsi' => [
                    'choices' => [
                        ['value' => '1', 'label' => 'Sebelum Lulus'],
                        ['value' => '2', 'label' => 'Sesudah Lulus'],
                        ['value' => '3', 'label' => 'Saya Tidak Mencari Kerja'],
                    ],
                ],
            ],
            [
                'field_key' => 'f6_jumlah_dilamar',
                'label' => '17. Berapa instansi yang Anda lamar?',
                'placeholder' => '0',
                'tipe_field' => 'number',
                'lebar_kolom' => 4,
            ],
            [
                'field_key' => 'f7_jumlah_respon',
                'label' => '18. Berapa instansi yang merespons?',
                'placeholder' => '0',
                'tipe_field' => 'number',
                'lebar_kolom' => 4,
            ],
            [
                'field_key' => 'f7a_jumlah_wawancara',
                'label' => '19. Berapa instansi mengundang wawancara?',
                'placeholder' => '0',
                'tipe_field' => 'number',
                'lebar_kolom' => 4,
            ],
            [
                'field_key' => 'f1001_aktif_cari_kerja',
                'label' => '20. Apakah Anda aktif mencari pekerjaan dalam 4 minggu terakhir?',
                'placeholder' => '-- Pilih --',
                'tipe_field' => 'select',
                'lebar_kolom' => 12,
                'conditional_status' => ['5'],
                'opsi' => [
                    'choices' => [
                        ['value' => '1', 'label' => 'Tidak'],
                        ['value' => '2', 'label' => 'Tidak, tapi sedang menunggu hasil lamaran'],
                        ['value' => '3', 'label' => 'Ya, saya akan mulai bekerja dalam 2 minggu ke depan'],
                        ['value' => '4', 'label' => 'Ya, tapi belum pasti bekerja dalam 2 minggu ke depan'],
                    ],
                ],
            ],
        ]);

        // 6. 13. Matriks Evaluasi Kompetensi
        $kompetensi = TracerCategory::create([
            'kode' => 'matriks_kompetensi',
            'judul' => '13. Matriks Evaluasi Kompetensi',
            'deskripsi' => 'Berikan penilaian tingkat kompetensi Anda pada: (A) Saat Lulus dan (B) Diperlukan Dalam Pekerjaan (Skala 1 = Sangat Rendah s/d 5 = Sangat Tinggi).',
            'ikon' => 'fa-solid fa-chart-line',
            'warna_header' => 'dark',
            'urutan' => 6,
            'is_active' => true,
            'show_alumni_profile' => false,
            'conditional_status' => null,
        ]);

        $this->seedQuestions($kompetensi->id, [
            [
                'field_key' => 'f17_kompetensi',
                'label' => 'Penilaian Tingkat Kompetensi (A & B)',
                'tipe_field' => 'matrix_dual',
                'lebar_kolom' => 12,
                'is_required' => true,
                'opsi' => [
                    'group_a_label' => '(A) Pada Saat Lulus',
                    'group_b_label' => '(B) Diperlukan Pekerjaan Saat Ini',
                    'row_header' => 'Aspek / Jenis Kompetensi',
                    'rows' => [
                        ['key' => 'f1761_f1762', 'label' => 'Etika'],
                        ['key' => 'f1763_f1764', 'label' => 'Keahlian Berdasarkan Bidang Ilmu (Main Discipline)'],
                        ['key' => 'f1765_f1766', 'label' => 'Bahasa Inggris'],
                        ['key' => 'f1767_f1768', 'label' => 'Penggunaan Teknologi Informasi (IT)'],
                        ['key' => 'f1769_f1770', 'label' => 'Komunikasi'],
                        ['key' => 'f1771_f1772', 'label' => 'Kerjasama Tim (Teamwork)'],
                        ['key' => 'f1773_f1774', 'label' => 'Pengembangan Diri (Self Development)'],
                    ],
                    'columns' => [
                        ['value' => '1', 'label' => '1'],
                        ['value' => '2', 'label' => '2'],
                        ['value' => '3', 'label' => '3'],
                        ['value' => '4', 'label' => '4'],
                        ['value' => '5', 'label' => '5'],
                    ],
                ],
            ],
        ]);

        // 7. 14. Penekanan Metode Pembelajaran di Prodi
        $metode = TracerCategory::create([
            'kode' => 'metode_pembelajaran',
            'judul' => '14. Penekanan Metode Pembelajaran di Prodi',
            'deskripsi' => 'Seberapa besar penekanan metode pembelajaran di bawah ini yang dilaksanakan pada program studi Anda? (Skala 1 = Sangat Besar s/d 5 = Tidak Sama Sekali).',
            'ikon' => 'fa-solid fa-book-open',
            'warna_header' => 'dark',
            'urutan' => 7,
            'is_active' => true,
            'show_alumni_profile' => false,
            'conditional_status' => null,
        ]);

        $this->seedQuestions($metode->id, [
            [
                'field_key' => 'f21_metode_pembelajaran',
                'label' => 'Penekanan Metode Pembelajaran',
                'tipe_field' => 'matrix_single',
                'lebar_kolom' => 12,
                'is_required' => true,
                'opsi' => [
                    'row_header' => 'Metode Pembelajaran',
                    'rows' => [
                        ['key' => 'f21', 'label' => 'Perkuliahan'],
                        ['key' => 'f22', 'label' => 'Demonstrasi'],
                        ['key' => 'f23', 'label' => 'Partisipasi Dalam Proyek Riset'],
                        ['key' => 'f24', 'label' => 'Magang / Internship'],
                        ['key' => 'f25', 'label' => 'Praktikum'],
                        ['key' => 'f26', 'label' => 'Kerja Lapangan'],
                        ['key' => 'f27', 'label' => 'Diskusi'],
                    ],
                    'columns' => [
                        ['value' => '1', 'label' => '1 (Sangat Besar)'],
                        ['value' => '2', 'label' => '2 (Besar)'],
                        ['value' => '3', 'label' => '3 (Cukup Besar)'],
                        ['value' => '4', 'label' => '4 (Kurang Besar)'],
                        ['value' => '5', 'label' => '5 (Tidak Sama Sekali)'],
                    ],
                ],
            ],
        ]);
    }

    private function seedQuestions(int $categoryId, array $questions): void
    {
        foreach ($questions as $index => $question) {
            TracerQuestion::create([
                'category_id' => $categoryId,
                'field_key' => $question['field_key'],
                'label' => $question['label'],
                'placeholder' => $question['placeholder'] ?? null,
                'help_text' => $question['help_text'] ?? null,
                'tipe_field' => $question['tipe_field'],
                'opsi' => $question['opsi'] ?? null,
                'lebar_kolom' => $question['lebar_kolom'] ?? 12,
                'is_required' => $question['is_required'] ?? false,
                'is_active' => true,
                'urutan' => $index + 1,
                'conditional_status' => $question['conditional_status'] ?? null,
            ]);
        }
    }
}
