@extends('Partials.AdminDashboard')
@section('title', 'Kelola Field - ' . $category->judul)

@section('content')
<div class="container-xl min-vh-100">
    <div class="page-header d-print-none mb-4">
        <div class="container-xl">
            <div class="row g-2 align-items-center">
                <div class="col">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <div>
                            <h2 class="page-title mt-3">
                                <i class="{{ $category->ikon ?: 'fa-solid fa-clipboard-list' }} me-2 text-primary"></i>
                                {{ $category->judul }}
                            </h2>
                            @if ($category->deskripsi)
                                <p class="text-secondary mb-0">{{ $category->deskripsi }}</p>
                            @endif
                        </div>
                        <nav aria-label="breadcrumb" class="ms-auto">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('admin.home') }}">Dashboard</a></li>
                                <li class="breadcrumb-item"><a href="{{ route('admin.kuisioner.index') }}">Kuisioner</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Isi Kategori</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12">
        <div class="card shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div class="d-flex gap-2 flex-wrap">
                    <a href="{{ route('admin.kuisioner.question.create', $category->id) }}" class="btn btn-primary">
                        <i class="fa-solid fa-plus me-2"></i>Tambah Field / Pertanyaan
                    </a>
                    <button type="submit" form="reorder-questions-form" class="btn btn-outline-success">
                        <i class="fa-solid fa-arrow-down-1-9 me-2"></i>Simpan Urutan Field
                    </button>
                    <a href="{{ route('admin.kuisioner.category.edit', $category->id) }}" class="btn btn-outline-primary">
                        <i class="fa-solid fa-pen-to-square me-2"></i>Edit Info Kategori
                    </a>
                </div>
                <a href="{{ route('admin.kuisioner.index') }}" class="btn btn-secondary">
                    <i class="fa-solid fa-arrow-left me-2"></i>Daftar Kategori
                </a>
            </div>

            <form id="reorder-questions-form" action="{{ route('admin.kuisioner.question.reorder', $category->id) }}" method="POST">
                @csrf
            </form>

            <div class="table-responsive m-3">
                <table class="table table-bordered table-vcenter align-middle" width="100%">
                    <thead>
                        <tr>
                            <th style="width: 110px;">Urutan</th>
                            <th>Pertanyaan / Label Field</th>
                            <th>Tipe Input</th>
                            <th class="text-center">Lebar</th>
                            <th class="text-center">Wajib</th>
                            <th class="text-center">Status</th>
                            <th style="width: 150px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($category->questions as $index => $q)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-1">
                                        <input type="number"
                                               form="reorder-questions-form"
                                               name="orders[{{ $q->id }}]"
                                               value="{{ $q->urutan }}"
                                               min="1"
                                               class="form-control form-control-sm text-center"
                                               style="width: 56px;">
                                        <div class="btn-group-vertical btn-group-sm">
                                            <form action="{{ route('admin.kuisioner.question.move', [$q->id, 'up']) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="btn btn-outline-secondary btn-sm py-0 px-1" title="Naikkan" {{ $index === 0 ? 'disabled' : '' }}>
                                                    <i class="fa-solid fa-chevron-up" style="font-size: 10px;"></i>
                                                </button>
                                            </form>
                                            <form action="{{ route('admin.kuisioner.question.move', [$q->id, 'down']) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="btn btn-outline-secondary btn-sm py-0 px-1" title="Turunkan" {{ $index === $category->questions->count() - 1 ? 'disabled' : '' }}>
                                                    <i class="fa-solid fa-chevron-down" style="font-size: 10px;"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="fw-bold">{{ $q->label }}</div>
                                    <div class="text-muted small">
                                        Key: <code>{{ $q->field_key }}</code>
                                        @if ($q->placeholder)
                                            &bull; Placeholder: "{{ $q->placeholder }}"
                                        @endif
                                    </div>
                                    @if (!empty($q->conditional_status))
                                        <div class="mt-1">
                                            @foreach ($q->conditional_status as $st)
                                                <span class="badge bg-info-lt">Khusus: {{ $statusOptions[$st] ?? $st }}</span>
                                            @endforeach
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-azure-lt">{{ $q->field_type_label }}</span>
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-secondary-lt">{{ $q->lebar_kolom }}/12</span>
                                </td>
                                <td class="text-center">
                                    @if ($q->is_required)
                                        <span class="badge bg-warning-lt">Wajib</span>
                                    @else
                                        <span class="badge bg-secondary-lt">Opsional</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if ($q->is_active)
                                        <span class="badge bg-teal-lt">Aktif</span>
                                    @else
                                        <span class="badge bg-danger-lt">Nonaktif</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex gap-1">
                                        <a href="{{ route('admin.kuisioner.question.edit', $q->id) }}" class="btn btn-primary btn-sm" title="Edit Field">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </a>
                                        <form action="{{ route('admin.kuisioner.question.destroy', $q->id) }}" method="POST" onsubmit="return confirm('Hapus field pertanyaan ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" title="Hapus Field">
                                                <i class="fa-solid fa-trash-can"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">
                                    Belum ada field pertanyaan di kategori ini. Klik <strong>Tambah Field / Pertanyaan</strong> untuk menambahkan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
