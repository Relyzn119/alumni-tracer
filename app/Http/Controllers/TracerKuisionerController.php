<?php

namespace App\Http\Controllers;

use App\Models\TracerCategory;
use App\Models\TracerQuestion;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TracerKuisionerController extends Controller
{
    /**
     * Status options mapped to f8_status values for conditional visibility.
     *
     * @return array<string, string>
     */
    public static function statusOptions(): array
    {
        return [
            '1' => 'Bekerja (Full Time / Part Time)',
            '3' => 'Wiraswasta / Pemilik Usaha',
            '4' => 'Melanjutkan Pendidikan',
            '5' => 'Tidak Kerja Tetapi Sedang Mencari Kerja',
            '2' => 'Belum Memungkinkan Bekerja',
        ];
    }

    /**
     * Display all questionnaire categories ordered by urutan.
     */
    public function index()
    {
        $categories = TracerCategory::withCount('questions')
            ->orderBy('urutan')
            ->orderBy('id')
            ->get();

        $statusOptions = self::statusOptions();

        return view('admin.kuisioner.index', compact('categories', 'statusOptions'));
    }

    /**
     * Show form to create a new category.
     */
    public function createCategory()
    {
        $nextOrder = ((int) TracerCategory::max('urutan')) + 1;
        $themes = TracerCategory::headerThemes();
        $statusOptions = self::statusOptions();

        return view('admin.kuisioner.category-form', compact('nextOrder', 'themes', 'statusOptions'));
    }

    /**
     * Store a newly created category.
     */
    public function storeCategory(Request $request)
    {
        $validated = $this->validateCategory($request);

        $kode = Str::slug($validated['judul'], '_');
        if ($kode === '') {
            $kode = 'kategori_' . time();
        }
        if (TracerCategory::where('kode', $kode)->exists()) {
            $kode .= '_' . Str::lower(Str::random(4));
        }

        $category = TracerCategory::create([
            'kode' => $kode,
            'judul' => $validated['judul'],
            'deskripsi' => $validated['deskripsi'] ?? null,
            'ikon' => $validated['ikon'] ?: 'fa-solid fa-clipboard-list',
            'warna_header' => $validated['warna_header'],
            'urutan' => $validated['urutan'],
            'is_active' => $request->boolean('is_active'),
            'show_alumni_profile' => $request->boolean('show_alumni_profile'),
            'conditional_status' => $this->normalizeStatusCondition($request->input('conditional_status')),
        ]);

        return redirect()
            ->route('admin.kuisioner.category.show', $category->id)
            ->with('toast_success', 'Kategori kuisioner berhasil ditambahkan! Silakan tambahkan pertanyaan.');
    }

    /**
     * Show a category and all questions/fields inside it.
     */
    public function showCategory($id)
    {
        $category = TracerCategory::with('questions')->findOrFail($id);
        $statusOptions = self::statusOptions();

        return view('admin.kuisioner.category-show', compact('category', 'statusOptions'));
    }

    /**
     * Show form to edit a category.
     */
    public function editCategory($id)
    {
        $category = TracerCategory::findOrFail($id);
        $themes = TracerCategory::headerThemes();
        $statusOptions = self::statusOptions();

        return view('admin.kuisioner.category-form', compact('category', 'themes', 'statusOptions'));
    }

    /**
     * Update an existing category.
     */
    public function updateCategory(Request $request, $id)
    {
        $category = TracerCategory::findOrFail($id);
        $validated = $this->validateCategory($request);

        $category->update([
            'judul' => $validated['judul'],
            'deskripsi' => $validated['deskripsi'] ?? null,
            'ikon' => $validated['ikon'] ?: 'fa-solid fa-clipboard-list',
            'warna_header' => $validated['warna_header'],
            'urutan' => $validated['urutan'],
            'is_active' => $request->boolean('is_active'),
            'show_alumni_profile' => $request->boolean('show_alumni_profile'),
            'conditional_status' => $this->normalizeStatusCondition($request->input('conditional_status')),
        ]);

        return redirect()
            ->route('admin.kuisioner.index')
            ->with('toast_success', 'Kategori kuisioner berhasil diperbarui!');
    }

    /**
     * Delete a category and its questions.
     */
    public function destroyCategory($id)
    {
        $category = TracerCategory::findOrFail($id);
        $category->delete();

        return redirect()
            ->route('admin.kuisioner.index')
            ->with('toast_success', 'Kategori kuisioner berhasil dihapus!');
    }

    /**
     * Move a category up or down, or save bulk category order.
     */
    public function reorderCategories(Request $request)
    {
        $orders = $request->input('orders', []);
        if (is_array($orders) && !empty($orders)) {
            foreach ($orders as $id => $urutan) {
                TracerCategory::where('id', (int) $id)->update(['urutan' => max(1, (int) $urutan)]);
            }
        }

        return redirect()
            ->route('admin.kuisioner.index')
            ->with('toast_success', 'Urutan kategori kuisioner berhasil disimpan!');
    }

    /**
     * Move a single category one step up or down.
     */
    public function moveCategory($id, string $direction)
    {
        $categories = TracerCategory::orderBy('urutan')->orderBy('id')->get()->values();
        $index = $categories->search(fn ($cat) => (int) $cat->id === (int) $id);

        if ($index === false) {
            abort(404);
        }

        $swapIndex = $direction === 'up' ? $index - 1 : $index + 1;
        if (isset($categories[$swapIndex])) {
            $arr = $categories->all();
            $temp = $arr[$index];
            $arr[$index] = $arr[$swapIndex];
            $arr[$swapIndex] = $temp;

            foreach ($arr as $pos => $cat) {
                $cat->update(['urutan' => $pos + 1]);
            }
        }

        return redirect()
            ->route('admin.kuisioner.index')
            ->with('toast_success', 'Posisi kategori diperbarui!');
    }

    /**
     * Show form to create a new question/field inside a category.
     */
    public function createQuestion($categoryId)
    {
        $category = TracerCategory::findOrFail($categoryId);
        $nextOrder = ((int) $category->questions()->max('urutan')) + 1;
        $fieldTypes = TracerQuestion::fieldTypes();
        $statusOptions = self::statusOptions();

        return view('admin.kuisioner.question-form', compact('category', 'nextOrder', 'fieldTypes', 'statusOptions'));
    }

    /**
     * Store a new question/field inside a category.
     */
    public function storeQuestion(Request $request, $categoryId)
    {
        $category = TracerCategory::findOrFail($categoryId);
        $validated = $this->validateQuestion($request);

        $fieldKey = $this->generateUniqueFieldKey($validated['label']);
        $opsi = $this->buildQuestionOpsi($request, $validated['tipe_field']);

        TracerQuestion::create([
            'category_id' => $category->id,
            'field_key' => $fieldKey,
            'label' => $validated['label'],
            'placeholder' => $validated['placeholder'] ?? null,
            'help_text' => $validated['help_text'] ?? null,
            'tipe_field' => $validated['tipe_field'],
            'opsi' => $opsi,
            'lebar_kolom' => $validated['lebar_kolom'],
            'is_required' => $request->boolean('is_required'),
            'is_active' => $request->boolean('is_active'),
            'urutan' => $validated['urutan'],
            'conditional_status' => $this->normalizeStatusCondition($request->input('conditional_status')),
        ]);

        return redirect()
            ->route('admin.kuisioner.category.show', $category->id)
            ->with('toast_success', 'Field pertanyaan berhasil ditambahkan!');
    }

    /**
     * Show form to edit an existing question/field.
     */
    public function editQuestion($id)
    {
        $question = TracerQuestion::with('category')->findOrFail($id);
        $category = $question->category;
        $fieldTypes = TracerQuestion::fieldTypes();
        $statusOptions = self::statusOptions();

        return view('admin.kuisioner.question-form', compact('question', 'category', 'fieldTypes', 'statusOptions'));
    }

    /**
     * Update an existing question/field.
     */
    public function updateQuestion(Request $request, $id)
    {
        $question = TracerQuestion::findOrFail($id);
        $validated = $this->validateQuestion($request);
        $opsi = $this->buildQuestionOpsi($request, $validated['tipe_field']);

        $question->update([
            'label' => $validated['label'],
            'placeholder' => $validated['placeholder'] ?? null,
            'help_text' => $validated['help_text'] ?? null,
            'tipe_field' => $validated['tipe_field'],
            'opsi' => $opsi,
            'lebar_kolom' => $validated['lebar_kolom'],
            'is_required' => $request->boolean('is_required'),
            'is_active' => $request->boolean('is_active'),
            'urutan' => $validated['urutan'],
            'conditional_status' => $this->normalizeStatusCondition($request->input('conditional_status')),
        ]);

        return redirect()
            ->route('admin.kuisioner.category.show', $question->category_id)
            ->with('toast_success', 'Field pertanyaan berhasil diperbarui!');
    }

    /**
     * Delete a question/field.
     */
    public function destroyQuestion($id)
    {
        $question = TracerQuestion::findOrFail($id);
        $categoryId = $question->category_id;
        $question->delete();

        return redirect()
            ->route('admin.kuisioner.category.show', $categoryId)
            ->with('toast_success', 'Field pertanyaan berhasil dihapus!');
    }

    /**
     * Move a question one step up or down within its category.
     */
    public function moveQuestion($id, string $direction)
    {
        $question = TracerQuestion::findOrFail($id);
        $questions = TracerQuestion::where('category_id', $question->category_id)
            ->orderBy('urutan')
            ->orderBy('id')
            ->get()
            ->values();

        $index = $questions->search(fn ($q) => (int) $q->id === (int) $id);
        $swapIndex = $direction === 'up' ? $index - 1 : $index + 1;

        if ($index !== false && isset($questions[$swapIndex])) {
            $arr = $questions->all();
            $temp = $arr[$index];
            $arr[$index] = $arr[$swapIndex];
            $arr[$swapIndex] = $temp;

            foreach ($arr as $pos => $q) {
                $q->update(['urutan' => $pos + 1]);
            }
        }

        return redirect()
            ->route('admin.kuisioner.category.show', $question->category_id)
            ->with('toast_success', 'Urutan pertanyaan diperbarui!');
    }

    /**
     * Save bulk order for questions in a category.
     */
    public function reorderQuestions(Request $request, $categoryId)
    {
        $category = TracerCategory::findOrFail($categoryId);
        $orders = $request->input('orders', []);

        if (is_array($orders) && !empty($orders)) {
            foreach ($orders as $id => $urutan) {
                TracerQuestion::where('id', (int) $id)
                    ->where('category_id', $category->id)
                    ->update(['urutan' => max(1, (int) $urutan)]);
            }
        }

        return redirect()
            ->route('admin.kuisioner.category.show', $category->id)
            ->with('toast_success', 'Urutan pertanyaan berhasil disimpan!');
    }

    private function validateCategory(Request $request): array
    {
        $themes = implode(',', array_keys(TracerCategory::headerThemes()));

        return $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string|max:2000',
            'ikon' => 'nullable|string|max:100',
            'warna_header' => "required|in:{$themes}",
            'urutan' => 'required|integer|min:1',
        ], [
            'judul.required' => 'Judul kategori wajib diisi.',
        ]);
    }

    private function validateQuestion(Request $request): array
    {
        $types = implode(',', array_keys(TracerQuestion::fieldTypes()));

        return $request->validate([
            'label' => 'required|string|max:500',
            'placeholder' => 'nullable|string|max:255',
            'help_text' => 'nullable|string|max:500',
            'tipe_field' => "required|in:{$types}",
            'lebar_kolom' => 'required|integer|in:3,4,6,8,12',
            'urutan' => 'required|integer|min:1',
        ], [
            'label.required' => 'Label / pertanyaan wajib diisi.',
            'tipe_field.required' => 'Tipe field wajib dipilih.',
        ]);
    }

    private function normalizeStatusCondition($input): ?array
    {
        if (!is_array($input) || empty($input)) {
            return null;
        }

        $allowed = array_keys(self::statusOptions());
        $filtered = array_values(array_intersect(array_map('strval', $input), $allowed));

        return empty($filtered) ? null : $filtered;
    }

    private function generateUniqueFieldKey(string $label): string
    {
        $base = Str::slug(Str::limit($label, 28, ''), '_');
        if ($base === '') {
            $base = 'field';
        }
        $key = 'q_' . $base . '_' . Str::lower(Str::random(4));

        while (TracerQuestion::where('field_key', $key)->exists()) {
            $key = 'q_' . $base . '_' . Str::lower(Str::random(4));
        }

        return $key;
    }

    /**
     * Build structured `opsi` JSON based on the selected field type.
     */
    private function buildQuestionOpsi(Request $request, string $tipeField): ?array
    {
        $meta = TracerQuestion::fieldTypes()[$tipeField] ?? ['mode' => 'basic'];
        $mode = $meta['mode'];

        if ($mode === 'addon') {
            $prefix = trim((string) $request->input('addon_prefix', ''));
            $suffix = trim((string) $request->input('addon_suffix', ''));
            if ($prefix === '' && $suffix === '') {
                return null;
            }
            return array_filter([
                'prefix' => $prefix !== '' ? $prefix : null,
                'suffix' => $suffix !== '' ? $suffix : null,
            ]);
        }

        if ($mode === 'options') {
            $labels = $request->input('option_labels', []);
            $values = $request->input('option_values', []);
            $choices = [];

            foreach ($labels as $i => $label) {
                $cleanLabel = trim((string) $label);
                if ($cleanLabel === '') {
                    continue;
                }
                $cleanValue = trim((string) ($values[$i] ?? ''));
                $choices[] = [
                    'value' => $cleanValue !== '' ? $cleanValue : $cleanLabel,
                    'label' => $cleanLabel,
                ];
            }

            return ['choices' => $choices];
        }

        if ($mode === 'scale') {
            $min = (int) $request->input('scale_min', 1);
            $max = max($min + 1, (int) $request->input('scale_max', 5));
            $step = max(1, (int) $request->input('scale_step', 1));

            return [
                'min' => $min,
                'max' => $max,
                'step' => $step,
                'min_label' => trim((string) $request->input('scale_min_label', 'Sangat Rendah')),
                'max_label' => trim((string) $request->input('scale_max_label', 'Sangat Tinggi')),
            ];
        }

        if ($mode === 'matrix_single' || $mode === 'matrix_dual') {
            $rowLabels = $request->input('matrix_row_labels', []);
            $rowKeys = $request->input('matrix_row_keys', []);
            $rows = [];
            foreach ($rowLabels as $i => $rowLabel) {
                $cleanRow = trim((string) $rowLabel);
                if ($cleanRow === '') {
                    continue;
                }
                $existingKey = trim((string) ($rowKeys[$i] ?? ''));
                $key = $existingKey !== '' ? $existingKey : 'row_' . ($i + 1) . '_' . Str::slug(Str::limit($cleanRow, 18, ''), '_');
                $rows[] = [
                    'key' => $key,
                    'label' => $cleanRow,
                ];
            }

            $colValues = $request->input('matrix_col_values', []);
            $colLabels = $request->input('matrix_col_labels', []);
            $columns = [];
            foreach ($colValues as $i => $colVal) {
                $cleanVal = trim((string) $colVal);
                $cleanLbl = trim((string) ($colLabels[$i] ?? ''));
                if ($cleanVal === '' && $cleanLbl === '') {
                    continue;
                }
                $columns[] = [
                    'value' => $cleanVal !== '' ? $cleanVal : $cleanLbl,
                    'label' => $cleanLbl !== '' ? $cleanLbl : $cleanVal,
                ];
            }

            if (empty($columns)) {
                for ($n = 1; $n <= 5; $n++) {
                    $columns[] = ['value' => (string) $n, 'label' => (string) $n];
                }
            }

            $result = [
                'row_header' => trim((string) $request->input('matrix_row_header', 'Aspek Penilaian')) ?: 'Aspek Penilaian',
                'rows' => $rows,
                'columns' => $columns,
            ];

            if ($mode === 'matrix_dual') {
                $result['group_a_label'] = trim((string) $request->input('matrix_group_a', '(A) Kondisi Awal / Saat Lulus')) ?: '(A)';
                $result['group_b_label'] = trim((string) $request->input('matrix_group_b', '(B) Kondisi Saat Ini / Diperlukan')) ?: '(B)';
            }

            return $result;
        }

        return null;
    }
}
