@extends('Partials.AdminDashboard')
@section('title', 'Kelola Kuisioner Tracer Alumni')

@section('content')
<div class="container-xl min-vh-100">
    <div class="page-header d-print-none mb-4">
        <div class="container-xl">
            <div class="row g-2 align-items-center">
                <div class="col">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <div>
                            <h2 class="page-title mt-3">
                                <i class="fa-solid fa-list-check me-2 text-primary"></i> Kelola Kuisioner Tracer Alumni
                            </h2>
                            <p class="text-secondary mb-0">
                                Atur kategori, urutan tampil, serta field pertanyaan yang akan muncul pada halaman pengisian Tracer Alumni user.
                            </p>
                        </div>
                        <nav aria-label="breadcrumb" class="ms-auto">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('admin.home') }}">Dashboard</a></li>
                                <li class="breadcrumb-item"><a href="{{ route('tracer-alumni.index') }}">Tracer Alumni</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Kuisioner</li>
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
                <div class="d-flex gap-2 align-items-center">
                    <a href="{{ route('admin.kuisioner.category.create') }}" class="btn btn-primary">
                        <i class="fa-solid fa-plus me-2"></i>Tambah Kategori Baru
                    </a>
                    <button type="submit" form="reorder-categories-form" class="btn btn-outline-success">
                        <i class="fa-solid fa-arrow-down-1-9 me-2"></i>Simpan Urutan Nomor
                    </button>
                </div>
                <span class="text-muted small">
                    <i class="fa-solid fa-circle-info me-1"></i>
                    Ubah nomor urut atau gunakan tombol panah untuk memindahkan posisi kategori (misal ke paling atas / paling bawah).
                </span>
            </div>

            <form id="reorder-categories-form" action="{{ route('admin.kuisioner.category.reorder') }}" method="POST">
                @csrf
            </form>

            <div class="table-responsive m-3">
                <table class="table table-bordered table-vcenter align-middle" width="100%">
                    <thead>
                        <tr>
                            <th style="width: 110px;">Urutan</th>
                            <th>Kategori</th>
                            <th>Kondisi Tampil</th>
                            <th class="text-center">Jumlah Field</th>
                            <th class="text-center">Status</th>
                            <th style="width: 310px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($categories as $index => $cat)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-1">
                                        <input type="number"
                                               form="reorder-categories-form"
                                               name="orders[{{ $cat->id }}]"
                                               value="{{ $cat->urutan }}"
                                               min="1"
                                               class="form-control form-control-sm text-center"
                                               style="width: 56px;">
                                        <div class="btn-group-vertical btn-group-sm">
                                            <form action="{{ route('admin.kuisioner.category.move', [$cat->id, 'up']) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="btn btn-outline-secondary btn-sm py-0 px-1" title="Naikkan" {{ $index === 0 ? 'disabled' : '' }}>
                                                    <i class="fa-solid fa-chevron-up" style="font-size: 10px;"></i>
                                                </button>
                                            </form>
                                            <form action="{{ route('admin.kuisioner.category.move', [$cat->id, 'down']) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="btn btn-outline-secondary btn-sm py-0 px-1" title="Turunkan" {{ $index === $categories->count() - 1 ? 'disabled' : '' }}>
                                                    <i class="fa-solid fa-chevron-down" style="font-size: 10px;"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="badge {{ $cat->header_css_class }} p-2">
                                            <i class="{{ $cat->ikon ?: 'fa-solid fa-clipboard-list' }}"></i>
                                        </span>
                                        <div>
                                            <div class="fw-bold">{{ $cat->judul }}</div>
                                            @if ($cat->deskripsi)
                                                <div class="text-muted small">{{ \Illuminate\Support\Str::limit($cat->deskripsi, 100) }}</div>
                                            @endif
                                            @if ($cat->show_alumni_profile)
                                                <span class="badge bg-azure-lt mt-1">Menampilkan Profil Alumni Terdaftar</span>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    @if (empty($cat->conditional_status))
                                        <span class="badge bg-secondary-lt">Semua Status</span>
                                    @else
                                        <div class="d-flex flex-wrap gap-1">
                                            @foreach ($cat->conditional_status as $st)
                                                <span class="badge bg-info-lt">{{ $statusOptions[$st] ?? $st }}</span>
                                            @endforeach
                                        </div>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-blue-lt fs-6">{{ $cat->questions_count }} Field</span>
                                </td>
                                <td class="text-center">
                                    @if ($cat->is_active)
                                        <span class="badge bg-teal-lt">Aktif</span>
                                    @else
                                        <span class="badge bg-danger-lt">Nonaktif</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex flex-wrap gap-1">
                                        <a href="{{ route('admin.kuisioner.category.show', $cat->id) }}" class="btn btn-info btn-sm">
                                            <i class="fa-solid fa-sliders me-1"></i> Kelola Isi ({{ $cat->questions_count }})
                                        </a>
                                        <a href="{{ route('admin.kuisioner.category.edit', $cat->id) }}" class="btn btn-primary btn-sm" title="Edit Kategori">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </a>
                                        <form action="{{ route('admin.kuisioner.category.destroy', $cat->id) }}" method="POST" onsubmit="return confirm('Hapus kategori ini beserta seluruh pertanyaan di dalamnya?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" title="Hapus Kategori">
                                                <i class="fa-solid fa-trash-can"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    Belum ada kategori kuisioner. Klik <strong>Tambah Kategori Baru</strong> untuk memulai.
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
