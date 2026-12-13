<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TracerAlumni extends Model
{
    use HasFactory;

    protected $table = 'tracer_alumnis';
    protected $guarded = [];

    protected $casts = [
        'f17_kompetensi' => 'array',
        'f21_metode_pembelajaran' => 'array',
        'f4_cara_cari_kerja' => 'array',
        'f16_alasan_tidak_sesuai' => 'array',
        'custom_answers' => 'array',
    ];

    /**
     * Retrieve an answer by field_key across both custom_answers JSON and legacy columns.
     */
    public function getAnswer(string $fieldKey, $default = null)
    {
        $custom = $this->custom_answers ?? [];
        if (is_array($custom) && array_key_exists($fieldKey, $custom)) {
            return $custom[$fieldKey];
        }

        if (in_array($fieldKey, TracerQuestion::legacyColumns(), true)) {
            $val = $this->getAttribute($fieldKey);
            return $val !== null ? $val : $default;
        }

        return $default;
    }

    public function alumni()
    {
        return $this->belongsTo(Alumni::class, 'alumni_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}