@extends('Partials.AdminDashboard')
@section('title', 'Kelola Download')

@section('content')
    <div class="container-xl min-vh-100">
        <div class="page-header d-print-none mb-5">
            <div class="container-xl">
                <div class="row g-2 align-items-center">
                    <div class="col">
                        <div class="d-flex justify-content-between align-items-center">
                            <h2 class="page-title mt-3">
                                Pusat Download
                            </h2>

                            <nav aria-label="breadcrumb" class="ms-auto">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{ route('admin.home') }}">Home</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Kelola Download</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <a href="{{ route('admin.download.create') }}" class="btn btn-outline-primary me-2">
                        <i class="fa-solid fa-plus me-2"></i>Upload Dokumen
                    </a>
                    <a href="{{ route('media.download') }}" target="_blank" class="btn btn-outline-secondary">
                        <i class="fa-solid fa-arrow-up-right-from-square me-2"></i>Lihat Halaman Publik
                    </a>
                </div>
                <div class="table-responsive m-3">
                    <table class="table table-bordered" id="example" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Judul Dokumen</th>
                                <th>Kategori</th>
                                <th>Format &amp; Ukuran</th>
                                <th>Nama File</th>
                                <th>Unduhan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($downloads as $item)
                                @php
                                    $meta = $item->file_meta;
                                @endphp
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>
                                        <div class="fw-semibold">{{ $item->judul }}</div>
                                        @if ($item->keterangan)
                                            <div class="text-muted small">{{ \Illuminate\Support\Str::limit($item->keterangan, 90) }}</div>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge bg-azure-lt">{{ $item->kategori ?: 'Umum' }}</span>
                                    </td>
                                    <td>
                                        <span class="badge {{ $meta['badge_class'] }}">
                                            <i class="{{ $meta['icon'] }} me-1"></i>{{ strtoupper($item->ekstensi ?: 'FILE') }}
                                        </span>
                                        <span class="text-muted small ms-1">{{ $item->formatted_size }}</span>
                                    </td>
                                    <td>
                                        <a href="{{ route('media.download.file', $item->id) }}" class="text-decoration-none">
                                            <i class="fa-solid fa-download me-1"></i>{{ $item->original_name ?: $item->file }}
                                        </a>
                                    </td>
                                    <td>{{ $item->jumlah_download }}x</td>
                                    <td class="d-flex gap-1">
                                        <a href="{{ route('admin.download.edit', $item->id) }}" class="btn btn-primary btn-sm" title="Edit">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </a>

                                        <form action="{{ route('admin.download.destroy', $item->id) }}" method="post" onsubmit="return confirm('Yakin ingin menghapus file ini?')">
                                            @method('delete')
                                            @csrf
                                            <button class="btn btn-danger btn-sm" type="submit" title="Hapus">
                                                <i class="fa-solid fa-trash-can"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
