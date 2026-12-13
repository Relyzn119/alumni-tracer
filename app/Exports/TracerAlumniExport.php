<?php

namespace App\Exports;

use App\Models\TracerAlumni;
use App\Models\TracerCategory;
use App\Models\TracerQuestion;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class TracerAlumniExport implements FromArray, WithHeadings, ShouldAutoSize, WithStyles
{
    use Exportable;

    private ?string $statusApproval;
    private ?int $prodiId;
    private array $columns = [];

    public function __construct(?string $statusApproval = null, ?int $prodiId = null)
    {
        $this->statusApproval = $statusApproval !== '' ? $statusApproval : null;
        $this->prodiId = $prodiId ?: null;
        $this->buildDynamicColumns();
    }

    /**
     * Build dynamic column definitions from active questionnaire categories & questions.
     */
    private function buildDynamicColumns(): void
    {
        $categories = TracerCategory::with('questions')
            ->orderBy('urutan')
            ->orderBy('id')
            ->get();

        foreach ($categories as $category) {
            foreach ($category->questions as $question) {
                $opsi = $question->opsi ?? [];

                if ($question->tipe_field === 'matrix_single') {
                    foreach ($opsi['rows'] ?? [] as $row) {
                        $this->columns[] = [
                            'type' => 'matrix_single_row',
                            'question' => $question,
                            'row_key' => $row['key'],
                            'header' => '[' . $category->judul . '] ' . ($row['label'] ?? $row['key']),
                        ];
                    }
                    continue;
                }

                if ($question->tipe_field === 'matrix_dual') {
                    $groupA = $opsi['group_a_label'] ?? '(A)';
                    $groupB = $opsi['group_b_label'] ?? '(B)';

                    foreach ($opsi['rows'] ?? [] as $row) {
                        $rowLabel = $row['label'] ?? $row['key'];
                        $this->columns[] = [
                            'type' => 'matrix_dual_a',
                            'question' => $question,
                            'row_key' => $row['key'],
                            'header' => '[' . $category->judul . '] ' . $rowLabel . ' - ' . $groupA,
                        ];
                        $this->columns[] = [
                            'type' => 'matrix_dual_b',
                            'question' => $question,
                            'row_key' => $row['key'],
                            'header' => '[' . $category->judul . '] ' . $rowLabel . ' - ' . $groupB,
                        ];
                    }
                    continue;
                }

                $this->columns[] = [
                    'type' => 'standard',
                    'question' => $question,
                    'header' => $question->label,
                ];
            }
        }
    }

    public function headings(): array
    {
        $headers = [
            'No',
            'NPM',
            'Nama Alumni',
            'Fakultas',
            'Program Studi',
            'Peminatan',
            'Status Verifikasi',
            'Tanggal Pengisian',
        ];

        foreach ($this->columns as $col) {
            $headers[] = $col['header'];
        }

        return $headers;
    }

    public function array(): array
    {
        $query = TracerAlumni::with(['alumni.prodis', 'alumni.minat'])
            ->latest();

        if ($this->statusApproval !== null && in_array($this->statusApproval, ['0', '1'], true)) {
            $query->where('status_approval', (int) $this->statusApproval);
        }

        if ($this->prodiId !== null) {
            $prodiId = $this->prodiId;
            $query->whereHas('alumni', function ($q) use ($prodiId) {
                $q->where('prodi', $prodiId);
            });
        }

        $tracers = $query->get();
        $rows = [];

        foreach ($tracers as $index => $tracer) {
            $row = [
                $index + 1,
                $tracer->alumni->npm ?? '-',
                $tracer->alumni->nama ?? '-',
                $tracer->alumni->fakultas ?? '-',
                $tracer->alumni->prodis->prodi ?? '-',
                $tracer->alumni->minat->peminatan ?? '-',
                $tracer->status_approval == 1 ? 'Approved' : 'Pending',
                $tracer->created_at ? $tracer->created_at->format('d-m-Y H:i') : '-',
            ];

            foreach ($this->columns as $col) {
                $row[] = $this->formatColumnValue($tracer, $col);
            }

            $rows[] = $row;
        }

        return $rows;
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => [
                'font' => ['bold' => true],
            ],
        ];
    }

    private function formatColumnValue(TracerAlumni $tracer, array $col): string
    {
        /** @var TracerQuestion $question */
        $question = $col['question'];
        $ans = $tracer->getAnswer($question->field_key);
        $opsi = $question->opsi ?? [];

        if ($col['type'] === 'matrix_single_row') {
            if (!is_array($ans)) {
                return '-';
            }
            $val = $ans[$col['row_key']] ?? null;
            if ($val === null || $val === '') {
                return '-';
            }
            $colMap = collect($opsi['columns'] ?? [])->keyBy(fn ($c) => (string) ($c['value'] ?? ''));
            return (string) ($colMap->get((string) $val)['label'] ?? $val);
        }

        if ($col['type'] === 'matrix_dual_a' || $col['type'] === 'matrix_dual_b') {
            if (!is_array($ans)) {
                return '-';
            }
            $dim = $col['type'] === 'matrix_dual_a' ? 'A' : 'B';
            $val = $ans[$col['row_key']][$dim] ?? null;
            return ($val === null || $val === '') ? '-' : (string) $val;
        }

        if ($ans === null || $ans === '' || $ans === []) {
            return '-';
        }

        $choices = collect($opsi['choices'] ?? [])->keyBy(fn ($c) => (string) ($c['value'] ?? ''));

        if (in_array($question->tipe_field, ['select', 'radio', 'radio_card'], true)) {
            $matched = $choices->get((string) $ans);
            return (string) ($matched['label'] ?? $ans);
        }

        if (in_array($question->tipe_field, ['checkbox', 'multiselect'], true) && is_array($ans)) {
            $labels = array_map(function ($v) use ($choices) {
                $matched = $choices->get((string) $v);
                return $matched['label'] ?? (string) $v;
            }, $ans);
            return implode(', ', $labels);
        }

        if ($question->tipe_field === 'toggle') {
            return (string) $ans === '1' ? 'Ya' : 'Tidak';
        }

        if ($question->tipe_field === 'currency') {
            return 'Rp ' . number_format((float) $ans, 0, ',', '.');
        }

        if (is_array($ans)) {
            return implode(', ', array_map(fn ($v) => is_scalar($v) ? (string) $v : json_encode($v), $ans));
        }

        return (string) $ans;
    }
}
