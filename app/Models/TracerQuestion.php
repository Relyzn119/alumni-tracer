<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TracerQuestion extends Model
{
    use HasFactory;

    protected $table = 'tracer_questions';

    protected $fillable = [
        'category_id',
        'field_key',
        'label',
        'placeholder',
        'help_text',
        'tipe_field',
        'opsi',
        'lebar_kolom',
        'is_required',
        'is_active',
        'urutan',
        'conditional_status',
    ];

    protected $casts = [
        'opsi' => 'array',
        'is_required' => 'boolean',
        'is_active' => 'boolean',
        'lebar_kolom' => 'integer',
        'urutan' => 'integer',
        'conditional_status' => 'array',
    ];

    public function category()
    {
        return $this->belongsTo(TracerCategory::class, 'category_id');
    }

    /**
     * Complete catalog of supported field types for the questionnaire builder.
     *
     * @return array<string, array{label: string, group: string, mode: string}>
     */
    public static function fieldTypes(): array
    {
        return [
            'text' => ['label' => 'Teks Singkat (Text Input)', 'group' => 'Input Teks & Angka', 'mode' => 'addon'],
            'textarea' => ['label' => 'Teks Panjang / Paragraf (Textarea)', 'group' => 'Input Teks & Angka', 'mode' => 'basic'],
            'number' => ['label' => 'Angka (Number)', 'group' => 'Input Teks & Angka', 'mode' => 'addon'],
            'currency' => ['label' => 'Nominal Uang / Rupiah (Currency)', 'group' => 'Input Teks & Angka', 'mode' => 'addon'],
            'email' => ['label' => 'Alamat Email (Email)', 'group' => 'Input Teks & Angka', 'mode' => 'basic'],
            'tel' => ['label' => 'Nomor Telepon / WA (Tel)', 'group' => 'Input Teks & Angka', 'mode' => 'basic'],
            'url' => ['label' => 'Tautan / Website / LinkedIn (URL)', 'group' => 'Input Teks & Angka', 'mode' => 'basic'],
            'date' => ['label' => 'Tanggal (Date Picker)', 'group' => 'Waktu & Tanggal', 'mode' => 'basic'],
            'month' => ['label' => 'Bulan & Tahun (Month Picker)', 'group' => 'Waktu & Tanggal', 'mode' => 'basic'],
            'time' => ['label' => 'Jam / Waktu (Time Picker)', 'group' => 'Waktu & Tanggal', 'mode' => 'basic'],
            'radio' => ['label' => 'Radio Button (Pilihan Tunggal)', 'group' => 'Pilihan (Choices)', 'mode' => 'options'],
            'radio_card' => ['label' => 'Radio Card / Kotak Pilihan', 'group' => 'Pilihan (Choices)', 'mode' => 'options'],
            'checkbox' => ['label' => 'Checkbox (Pilihan Ganda / Banyak)', 'group' => 'Pilihan (Choices)', 'mode' => 'options'],
            'select' => ['label' => 'Combobox / Dropdown (Select)', 'group' => 'Pilihan (Choices)', 'mode' => 'options'],
            'multiselect' => ['label' => 'Multi-Select Combobox (Pilih Banyak)', 'group' => 'Pilihan (Choices)', 'mode' => 'options'],
            'toggle' => ['label' => 'Switch Ya / Tidak (Toggle)', 'group' => 'Pilihan (Choices)', 'mode' => 'basic'],
            'rating_star' => ['label' => 'Rating Bintang (1-5 / Custom)', 'group' => 'Skala & Rating', 'mode' => 'scale'],
            'scale_likert' => ['label' => 'Skala Likert / Linear (1-5 / Custom)', 'group' => 'Skala & Rating', 'mode' => 'scale'],
            'range' => ['label' => 'Slider Nilai (Range)', 'group' => 'Skala & Rating', 'mode' => 'scale'],
            'matrix_single' => ['label' => 'Matriks Evaluasi 1 Dimensi (Baris x Skala)', 'group' => 'Matriks / Grid Evaluasi', 'mode' => 'matrix_single'],
            'matrix_dual' => ['label' => 'Matriks Perbandingan 2 Dimensi (A & B)', 'group' => 'Matriks / Grid Evaluasi', 'mode' => 'matrix_dual'],
            'file' => ['label' => 'Upload File / Dokumen / Gambar', 'group' => 'Berkas', 'mode' => 'basic'],
        ];
    }

    /**
     * Human-readable label for this question's field type.
     */
    public function getFieldTypeLabelAttribute(): string
    {
        return self::fieldTypes()[$this->tipe_field]['label'] ?? strtoupper($this->tipe_field);
    }

    /**
     * Legacy columns stored directly on tracer_alumnis table.
     */
    public static function legacyColumns(): array
    {
        return [
            'nik',
            'npwp',
            'no_hp',
            'email',
            'f8_status',
            'f502_bulan_cari_kerja',
            'f505_gaji',
            'f5a1_provinsi',
            'f5a2_kabupaten',
            'f1101_jenis_instansi',
            'f1102_instansi_lainnya',
            'f5c_nama_instansi',
            'f5d_tingkat_instansi',
            'f18a_sumber_biaya_studi',
            'f18b_perguruan_tinggi',
            'f18c_prodi',
            'f18d_tanggal_masuk',
            'f1201_sumber_dana',
            'f1202_sumber_dana_lainnya',
            'f14_hubungan_studi',
            'f15_pendidikan_sesuai',
            'f17_kompetensi',
            'f21_metode_pembelajaran',
            'f301_waktu_cari_kerja',
            'f4_cara_cari_kerja',
            'f6_jumlah_dilamar',
            'f7_jumlah_respon',
            'f7a_jumlah_wawancara',
            'f1001_aktif_cari_kerja',
            'f16_alasan_tidak_sesuai',
        ];
    }
}
