@extends('Partials.AdminDashboard')
@section('title', isset($question) ? 'Edit Field Kuisioner' : 'Tambah Field Kuisioner')

@section('content')
@php
    $isEdit = isset($question);
    $currentType = old('tipe_field', $question->tipe_field ?? 'text');
    $opsi = $question->opsi ?? [];

    $groupedTypes = [];
    foreach ($fieldTypes as $key => $meta) {
        $groupedTypes[$meta['group']][$key] = $meta;
    }

    $choices = $opsi['choices'] ?? [
        ['value' => '1', 'label' => 'Pilihan 1'],
        ['value' => '2', 'label' => 'Pilihan 2'],
    ];

    $matrixRows = $opsi['rows'] ?? [
        ['key' => 'aspek_1', 'label' => 'Aspek Penilaian 1'],
        ['key' => 'aspek_2', 'label' => 'Aspek Penilaian 2'],
    ];

    $matrixCols = $opsi['columns'] ?? [
        ['value' => '1', 'label' => '1'],
        ['value' => '2', 'label' => '2'],
        ['value' => '3', 'label' => '3'],
        ['value' => '4', 'label' => '4'],
        ['value' => '5', 'label' => '5'],
    ];
@endphp

<div class="container-xl min-vh-100">
    <div class="page-header d-print-none mb-4">
        <div class="container-xl">
            <div class="row g-2 align-items-center">
                <div class="col">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <div>
                            <h2 class="page-title mt-3">
                                {{ $isEdit ? 'Edit Field Pertanyaan' : 'Tambah Field Pertanyaan' }}
                            </h2>
                            <p class="text-secondary mb-0">Kategori: <strong>{{ $category->judul }}</strong></p>
                        </div>
                        <nav aria-label="breadcrumb" class="ms-auto">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('admin.home') }}">Dashboard</a></li>
                                <li class="breadcrumb-item"><a href="{{ route('admin.kuisioner.index') }}">Kuisioner</a></li>
                                <li class="breadcrumb-item"><a href="{{ route('admin.kuisioner.category.show', $category->id) }}">{{ \Illuminate\Support\Str::limit($category->judul, 25) }}</a></li>
                                <li class="breadcrumb-item active" aria-current="page">{{ $isEdit ? 'Edit Field' : 'Tambah Field' }}</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12">
        <div class="card shadow-sm">
            <div class="card-header">
                <a href="{{ route('admin.kuisioner.category.show', $category->id) }}" class="btn btn-secondary ms-auto">
                    <i class="fa-solid fa-arrow-left me-2"></i>Kembali ke Kategori
                </a>
            </div>
            <div class="card-body">
                @if ($errors->any())
                    <div class="alert alert-danger mb-3">
                        <ul class="mb-0 ps-3">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ $isEdit ? route('admin.kuisioner.question.update', $question->id) : route('admin.kuisioner.question.store', $category->id) }}" method="POST">
                    @csrf
                    @if ($isEdit)
                        @method('PUT')
                    @endif

                    <div class="row g-3">
                        <div class="col-md-8">
                            <label for="label" class="form-label required">Label / Pertanyaan</label>
                            <input type="text"
                                   class="form-control @error('label') is-invalid @enderror"
                                   id="label"
                                   name="label"
                                   value="{{ old('label', $question->label ?? '') }}"
                                   placeholder="Contoh: Seberapa puas Anda dengan lingkungan kerja saat ini?"
                                   required>
                        </div>

                        <div class="col-md-4">
                            <label for="urutan" class="form-label required">Urutan Tampil</label>
                            <input type="number"
                                   class="form-control @error('urutan') is-invalid @enderror"
                                   id="urutan"
                                   name="urutan"
                                   min="1"
                                   value="{{ old('urutan', $question->urutan ?? $nextOrder ?? 1) }}"
                                   required>
                        </div>

                        <div class="col-md-6">
                            <label for="tipe_field" class="form-label required">Tipe Input Field</label>
                            <select name="tipe_field" id="tipe_field" class="form-select" required>
                                @foreach ($groupedTypes as $groupLabel => $items)
                                    <optgroup label="{{ $groupLabel }}">
                                        @foreach ($items as $typeKey => $typeMeta)
                                            <option value="{{ $typeKey }}"
                                                    data-mode="{{ $typeMeta['mode'] }}"
                                                    {{ $currentType === $typeKey ? 'selected' : '' }}>
                                                {{ $typeMeta['label'] }}
                                            </option>
                                        @endforeach
                                    </optgroup>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label for="lebar_kolom" class="form-label required">Lebar Kolom Tampilan</label>
                            @php $selectedWidth = (int) old('lebar_kolom', $question->lebar_kolom ?? 12); @endphp
                            <select name="lebar_kolom" id="lebar_kolom" class="form-select" required>
                                <option value="12" {{ $selectedWidth === 12 ? 'selected' : '' }}>Penuh (1 Baris Penuh - 12/12)</option>
                                <option value="8" {{ $selectedWidth === 8 ? 'selected' : '' }}>Dua Pertiga (8/12)</option>
                                <option value="6" {{ $selectedWidth === 6 ? 'selected' : '' }}>Setengah (2 Kolom Sejajar - 6/12)</option>
                                <option value="4" {{ $selectedWidth === 4 ? 'selected' : '' }}>Sepertiga (3 Kolom Sejajar - 4/12)</option>
                                <option value="3" {{ $selectedWidth === 3 ? 'selected' : '' }}>Seperempat (4 Kolom Sejajar - 3/12)</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label for="placeholder" class="form-label">Placeholder / Teks Contoh (Opsional)</label>
                            <input type="text"
                                   class="form-control"
                                   id="placeholder"
                                   name="placeholder"
                                   value="{{ old('placeholder', $question->placeholder ?? '') }}"
                                   placeholder="Contoh: Masukkan jawaban Anda...">
                        </div>

                        <div class="col-md-6">
                            <label for="help_text" class="form-label">Teks Bantuan / Petunjuk Kecil (Opsional)</label>
                            <input type="text"
                                   class="form-control"
                                   id="help_text"
                                   name="help_text"
                                   value="{{ old('help_text', $question->help_text ?? '') }}"
                                   placeholder="Muncul di bawah field untuk membantu alumni mengisi">
                        </div>
                    </div>

                    <!-- DYNAMIC CONFIGURATOR: ADDON PREFIX/SUFFIX -->
                    <div id="config-addon" class="card bg-light-subtle border mt-4 config-panel" style="display: none;">
                        <div class="card-header">
                            <h4 class="card-title mb-0"><i class="fa-solid fa-tag me-2"></i>Pengaturan Prefix / Suffix (Opsional)</h4>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Prefix (Teks di Awal Input)</label>
                                    <input type="text" name="addon_prefix" class="form-control" value="{{ old('addon_prefix', $opsi['prefix'] ?? '') }}" placeholder="Contoh: Rp">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Suffix (Teks di Akhir Input)</label>
                                    <input type="text" name="addon_suffix" class="form-control" value="{{ old('addon_suffix', $opsi['suffix'] ?? '') }}" placeholder="Contoh: Bulan, Tahun, %">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- DYNAMIC CONFIGURATOR: CHOICES (Radio, Radio Card, Checkbox, Select, Multiselect) -->
                    <div id="config-options" class="card bg-light-subtle border mt-4 config-panel" style="display: none;">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h4 class="card-title mb-0"><i class="fa-solid fa-list-ul me-2"></i>Daftar Pilihan / Opsi Jawaban</h4>
                            <button type="button" class="btn btn-sm btn-primary" onclick="addChoiceRow()">
                                <i class="fa-solid fa-plus me-1"></i>Tambah Opsi
                            </button>
                        </div>
                        <div class="card-body">
                            <div class="form-hint mb-2">Nilai/Value boleh dikosongkan (akan otomatis disamakan dengan Label Pilihan).</div>
                            <div id="choices-container" class="space-y-2">
                                @foreach ($choices as $choice)
                                    <div class="row g-2 mb-2 choice-row align-items-center">
                                        <div class="col-md-6">
                                            <input type="text" name="option_labels[]" class="form-control" value="{{ $choice['label'] ?? '' }}" placeholder="Label Pilihan (tampil ke user)">
                                        </div>
                                        <div class="col-md-5">
                                            <input type="text" name="option_values[]" class="form-control" value="{{ $choice['value'] ?? '' }}" placeholder="Nilai Tersimpan (opsional)">
                                        </div>
                                        <div class="col-md-1">
                                            <button type="button" class="btn btn-outline-danger w-100" onclick="this.closest('.choice-row').remove()" title="Hapus Opsi">
                                                <i class="fa-solid fa-trash-can"></i>
                                            </button>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <!-- DYNAMIC CONFIGURATOR: SCALE / RATING / RANGE -->
                    <div id="config-scale" class="card bg-light-subtle border mt-4 config-panel" style="display: none;">
                        <div class="card-header">
                            <h4 class="card-title mb-0"><i class="fa-solid fa-star-half-stroke me-2"></i>Pengaturan Skala / Rating / Range</h4>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-2">
                                    <label class="form-label">Nilai Minimum</label>
                                    <input type="number" name="scale_min" class="form-control" value="{{ old('scale_min', $opsi['min'] ?? 1) }}">
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label">Nilai Maksimum</label>
                                    <input type="number" name="scale_max" class="form-control" value="{{ old('scale_max', $opsi['max'] ?? 5) }}">
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label">Langkah (Step)</label>
                                    <input type="number" name="scale_step" class="form-control" min="1" value="{{ old('scale_step', $opsi['step'] ?? 1) }}">
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Label Kiri (Min)</label>
                                    <input type="text" name="scale_min_label" class="form-control" value="{{ old('scale_min_label', $opsi['min_label'] ?? 'Sangat Rendah') }}">
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Label Kanan (Max)</label>
                                    <input type="text" name="scale_max_label" class="form-control" value="{{ old('scale_max_label', $opsi['max_label'] ?? 'Sangat Tinggi') }}">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- DYNAMIC CONFIGURATOR: MATRIX SINGLE / DUAL -->
                    <div id="config-matrix" class="card bg-light-subtle border mt-4 config-panel" style="display: none;">
                        <div class="card-header">
                            <h4 class="card-title mb-0"><i class="fa-solid fa-table-cells me-2"></i>Pengaturan Matriks Evaluasi</h4>
                        </div>
                        <div class="card-body">
                            <div class="row g-3 mb-4">
                                <div class="col-md-4">
                                    <label class="form-label">Judul Kolom Aspek (Kiri)</label>
                                    <input type="text" name="matrix_row_header" class="form-control" value="{{ old('matrix_row_header', $opsi['row_header'] ?? 'Aspek Penilaian') }}">
                                </div>
                                <div class="col-md-4 matrix-dual-only" style="display: none;">
                                    <label class="form-label">Judul Grup A (Matriks Ganda)</label>
                                    <input type="text" name="matrix_group_a" class="form-control" value="{{ old('matrix_group_a', $opsi['group_a_label'] ?? '(A) Pada Saat Lulus') }}">
                                </div>
                                <div class="col-md-4 matrix-dual-only" style="display: none;">
                                    <label class="form-label">Judul Grup B (Matriks Ganda)</label>
                                    <input type="text" name="matrix_group_b" class="form-control" value="{{ old('matrix_group_b', $opsi['group_b_label'] ?? '(B) Diperlukan Pekerjaan Saat Ini') }}">
                                </div>
                            </div>

                            <div class="mb-4">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <label class="form-label fw-bold mb-0">Daftar Baris / Aspek Pertanyaan</label>
                                    <button type="button" class="btn btn-sm btn-primary" onclick="addMatrixRow()">
                                        <i class="fa-solid fa-plus me-1"></i>Tambah Baris Aspek
                                    </button>
                                </div>
                                <div id="matrix-rows-container">
                                    @foreach ($matrixRows as $row)
                                        <div class="row g-2 mb-2 matrix-row-item align-items-center">
                                            <input type="hidden" name="matrix_row_keys[]" value="{{ $row['key'] ?? '' }}">
                                            <div class="col-md-11">
                                                <input type="text" name="matrix_row_labels[]" class="form-control" value="{{ $row['label'] ?? '' }}" placeholder="Contoh: Kepuasan Gaji / Etika / Kerjasama Tim">
                                            </div>
                                            <div class="col-md-1">
                                                <button type="button" class="btn btn-outline-danger w-100" onclick="this.closest('.matrix-row-item').remove()">
                                                    <i class="fa-solid fa-trash-can"></i>
                                                </button>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            <div>
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <label class="form-label fw-bold mb-0">Daftar Kolom Skala Nilai</label>
                                    <button type="button" class="btn btn-sm btn-outline-primary" onclick="addMatrixCol()">
                                        <i class="fa-solid fa-plus me-1"></i>Tambah Kolom Skala
                                    </button>
                                </div>
                                <div id="matrix-cols-container">
                                    @foreach ($matrixCols as $col)
                                        <div class="row g-2 mb-2 matrix-col-item align-items-center">
                                            <div class="col-md-4">
                                                <input type="text" name="matrix_col_values[]" class="form-control" value="{{ $col['value'] ?? '' }}" placeholder="Nilai (misal: 1)">
                                            </div>
                                            <div class="col-md-7">
                                                <input type="text" name="matrix_col_labels[]" class="form-control" value="{{ $col['label'] ?? '' }}" placeholder="Label Kolom (misal: 1 (Sangat Baik))">
                                            </div>
                                            <div class="col-md-1">
                                                <button type="button" class="btn btn-outline-danger w-100" onclick="this.closest('.matrix-col-item').remove()">
                                                    <i class="fa-solid fa-trash-can"></i>
                                                </button>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- CONDITIONAL & STATUS TOGGLES -->
                    <div class="row g-3 mt-3">
                        <div class="col-md-12">
                            <label class="form-label">Khusus Status Tertentu (Opsional)</label>
                            <div class="form-hint mb-2">Kosongkan semua jika mengikuti aturan kategori induk.</div>
                            @php
                                $selectedCond = old('conditional_status', isset($question) ? ($question->conditional_status ?? []) : []);
                                if (!is_array($selectedCond)) { $selectedCond = []; }
                            @endphp
                            <div class="d-flex flex-wrap gap-3">
                                @foreach ($statusOptions as $val => $lbl)
                                    <label class="form-check">
                                        <input class="form-check-input"
                                               type="checkbox"
                                               name="conditional_status[]"
                                               value="{{ $val }}"
                                               {{ in_array((string) $val, array_map('strval', $selectedCond), true) ? 'checked' : '' }}>
                                        <span class="form-check-label">{{ $lbl }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-check form-switch mt-2">
                                <input class="form-check-input" type="checkbox" name="is_required" value="1" {{ old('is_required', $question->is_required ?? false) ? 'checked' : '' }}>
                                <span class="form-check-label fw-medium">Wajib Diisi (Required)</span>
                            </label>
                        </div>

                        <div class="col-md-6">
                            <label class="form-check form-switch mt-2">
                                <input class="form-check-input" type="checkbox" name="is_active" value="1" {{ old('is_active', $question->is_active ?? true) ? 'checked' : '' }}>
                                <span class="form-check-label fw-medium">Aktif (Tampil di Form Alumni)</span>
                            </label>
                        </div>
                    </div>

                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="fa-solid fa-floppy-disk me-2"></i>Simpan Field Pertanyaan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    function updateConfigPanels() {
        const select = document.getElementById('tipe_field');
        const option = select.options[select.selectedIndex];
        const mode = option ? option.getAttribute('data-mode') : 'basic';

        document.querySelectorAll('.config-panel').forEach(el => el.style.display = 'none');
        document.querySelectorAll('.matrix-dual-only').forEach(el => el.style.display = 'none');

        if (mode === 'addon') {
            document.getElementById('config-addon').style.display = 'block';
        } else if (mode === 'options') {
            document.getElementById('config-options').style.display = 'block';
        } else if (mode === 'scale') {
            document.getElementById('config-scale').style.display = 'block';
        } else if (mode === 'matrix_single' || mode === 'matrix_dual') {
            document.getElementById('config-matrix').style.display = 'block';
            if (mode === 'matrix_dual') {
                document.querySelectorAll('.matrix-dual-only').forEach(el => el.style.display = 'block');
            }
        }
    }

    function addChoiceRow() {
        const container = document.getElementById('choices-container');
        const div = document.createElement('div');
        div.className = 'row g-2 mb-2 choice-row align-items-center';
        div.innerHTML = `
            <div class="col-md-6">
                <input type="text" name="option_labels[]" class="form-control" placeholder="Label Pilihan (tampil ke user)">
            </div>
            <div class="col-md-5">
                <input type="text" name="option_values[]" class="form-control" placeholder="Nilai Tersimpan (opsional)">
            </div>
            <div class="col-md-1">
                <button type="button" class="btn btn-outline-danger w-100" onclick="this.closest('.choice-row').remove()" title="Hapus Opsi">
                    <i class="fa-solid fa-trash-can"></i>
                </button>
            </div>
        `;
        container.appendChild(div);
    }

    function addMatrixRow() {
        const container = document.getElementById('matrix-rows-container');
        const div = document.createElement('div');
        div.className = 'row g-2 mb-2 matrix-row-item align-items-center';
        div.innerHTML = `
            <input type="hidden" name="matrix_row_keys[]" value="">
            <div class="col-md-11">
                <input type="text" name="matrix_row_labels[]" class="form-control" placeholder="Nama Aspek Pertanyaan">
            </div>
            <div class="col-md-1">
                <button type="button" class="btn btn-outline-danger w-100" onclick="this.closest('.matrix-row-item').remove()">
                    <i class="fa-solid fa-trash-can"></i>
                </button>
            </div>
        `;
        container.appendChild(div);
    }

    function addMatrixCol() {
        const container = document.getElementById('matrix-cols-container');
        const div = document.createElement('div');
        div.className = 'row g-2 mb-2 matrix-col-item align-items-center';
        div.innerHTML = `
            <div class="col-md-4">
                <input type="text" name="matrix_col_values[]" class="form-control" placeholder="Nilai (misal: 6)">
            </div>
            <div class="col-md-7">
                <input type="text" name="matrix_col_labels[]" class="form-control" placeholder="Label Kolom">
            </div>
            <div class="col-md-1">
                <button type="button" class="btn btn-outline-danger w-100" onclick="this.closest('.matrix-col-item').remove()">
                    <i class="fa-solid fa-trash-can"></i>
                </button>
            </div>
        `;
        container.appendChild(div);
    }

    document.getElementById('tipe_field').addEventListener('change', updateConfigPanels);
    document.addEventListener('DOMContentLoaded', updateConfigPanels);
</script>
@endsection
