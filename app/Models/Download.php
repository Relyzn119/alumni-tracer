<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Download extends Model
{
    use HasFactory;

    protected $table = 'downloads';

    protected $fillable = [
        'judul',
        'kategori',
        'keterangan',
        'file',
        'original_name',
        'ekstensi',
        'ukuran',
        'jumlah_download',
    ];

    /**
     * Format file size in human-readable units.
     */
    public function getFormattedSizeAttribute(): string
    {
        $bytes = (int) ($this->ukuran ?? 0);
        if ($bytes <= 0) {
            return '-';
        }
        if ($bytes < 1024) {
            return $bytes . ' B';
        }
        if ($bytes < 1048576) {
            return number_format($bytes / 1024, 1) . ' KB';
        }

        return number_format($bytes / 1048576, 2) . ' MB';
    }

    /**
     * Return true if the file is an image format safe for preview.
     */
    public function isImage(): bool
    {
        return in_array(strtolower((string) $this->ekstensi), ['jpg', 'jpeg', 'png', 'gif', 'webp'], true);
    }

    /**
     * Return true if the file is a PDF document.
     */
    public function isPdf(): bool
    {
        return strtolower((string) $this->ekstensi) === 'pdf';
    }

    /**
     * Map file extension to a FontAwesome icon class and category label.
     *
     * @return array{icon: string, group: string, badge_class: string}
     */
    public function getFileMetaAttribute(): array
    {
        $ext = strtolower((string) $this->ekstensi);

        return match (true) {
            $ext === 'pdf' => [
                'icon' => 'fa-solid fa-file-pdf',
                'group' => 'PDF',
                'badge_class' => 'text-danger bg-danger-lt',
            ],
            in_array($ext, ['doc', 'docx', 'odt', 'rtf'], true) => [
                'icon' => 'fa-solid fa-file-word',
                'group' => 'Word',
                'badge_class' => 'text-primary bg-primary-lt',
            ],
            in_array($ext, ['xls', 'xlsx', 'ods', 'csv'], true) => [
                'icon' => 'fa-solid fa-file-excel',
                'group' => 'Excel',
                'badge_class' => 'text-success bg-success-lt',
            ],
            in_array($ext, ['ppt', 'pptx', 'odp'], true) => [
                'icon' => 'fa-solid fa-file-powerpoint',
                'group' => 'PowerPoint',
                'badge_class' => 'text-warning bg-warning-lt',
            ],
            in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'], true) => [
                'icon' => 'fa-solid fa-file-image',
                'group' => 'Gambar',
                'badge_class' => 'text-info bg-info-lt',
            ],
            in_array($ext, ['zip', 'rar', '7z'], true) => [
                'icon' => 'fa-solid fa-file-zipper',
                'group' => 'Arsip',
                'badge_class' => 'text-secondary bg-secondary-lt',
            ],
            default => [
                'icon' => 'fa-solid fa-file-lines',
                'group' => 'Dokumen',
                'badge_class' => 'text-secondary bg-secondary-lt',
            ],
        };
    }
}
