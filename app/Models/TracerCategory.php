<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TracerCategory extends Model
{
    use HasFactory;

    protected $table = 'tracer_categories';

    protected $fillable = [
        'kode',
        'judul',
        'deskripsi',
        'ikon',
        'warna_header',
        'urutan',
        'is_active',
        'show_alumni_profile',
        'conditional_status',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'show_alumni_profile' => 'boolean',
        'conditional_status' => 'array',
        'urutan' => 'integer',
    ];

    /**
     * Questions belonging to this category ordered by urutan.
     */
    public function questions()
    {
        return $this->hasMany(TracerQuestion::class, 'category_id')->orderBy('urutan')->orderBy('id');
    }

    /**
     * Active questions belonging to this category ordered by urutan.
     */
    public function activeQuestions()
    {
        return $this->hasMany(TracerQuestion::class, 'category_id')
            ->where('is_active', true)
            ->orderBy('urutan')
            ->orderBy('id');
    }

    /**
     * Available header color themes for Tabler cards.
     *
     * @return array<string, array{label: string, class: string}>
     */
    public static function headerThemes(): array
    {
        return [
            'primary' => ['label' => 'Biru Utama (Solid)', 'class' => 'bg-primary text-white'],
            'primary-lt' => ['label' => 'Biru Lembut', 'class' => 'bg-primary-lt text-primary'],
            'info-lt' => ['label' => 'Biru Muda (Info)', 'class' => 'bg-info-lt text-info'],
            'success-lt' => ['label' => 'Hijau (Success)', 'class' => 'bg-success-lt text-success'],
            'warning-lt' => ['label' => 'Kuning / Oranye (Warning)', 'class' => 'bg-warning-lt text-warning'],
            'danger-lt' => ['label' => 'Merah Lembut', 'class' => 'bg-danger-lt text-danger'],
            'purple-lt' => ['label' => 'Ungu Lembut', 'class' => 'bg-purple-lt text-purple'],
            'teal-lt' => ['label' => 'Teal Lembut', 'class' => 'bg-teal-lt text-teal'],
            'dark' => ['label' => 'Gelap (Dark)', 'class' => 'bg-dark text-white'],
        ];
    }

    /**
     * Resolve CSS class for the card header.
     */
    public function getHeaderCssClassAttribute(): string
    {
        $themes = self::headerThemes();
        return $themes[$this->warna_header]['class'] ?? 'bg-primary-lt text-primary';
    }
}
