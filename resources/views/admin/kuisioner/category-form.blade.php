@extends('Partials.AdminDashboard')
@section('title', isset($category) ? 'Edit Kategori Kuisioner' : 'Tambah Kategori Kuisioner')

@section('content')
<div class="container-xl min-vh-100">
    <div class="page-header d-print-none mb-4">
        <div class="container-xl">
            <div class="row g-2 align-items-center">
                <div class="col">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <h2 class="page-title mt-3">
                            {{ isset($category) ? 'Edit Kategori Kuisioner' : 'Tambah Kategori Kuisioner Baru' }}
                        </h2>
                        <nav aria-label="breadcrumb" class="ms-auto">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('admin.home') }}">Dashboard</a></li>
                                <li class="breadcrumb-item"><a href="{{ route('admin.kuisioner.index') }}">Kuisioner</a></li>
                                <li class="breadcrumb-item active" aria-current="page">{{ isset($category) ? 'Edit Kategori' : 'Tambah Kategori' }}</li>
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
                <a href="{{ route('admin.kuisioner.index') }}" class="btn btn-secondary ms-auto">
                    <i class="fa-solid fa-arrow-left me-2"></i>Kembali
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

                <form action="{{ isset($category) ? route('admin.kuisioner.category.update', $category->id) : route('admin.kuisioner.category.store') }}" method="POST">
                    @csrf
                    @if (isset($category))
                        @method('PUT')
                    @endif

                    <div class="row g-3">
                        <div class="col-md-8">
                            <label for="judul" class="form-label required">Judul Kategori</label>
                            <input type="text"
                                   class="form-control @error('judul') is-invalid @enderror"
                                   id="judul"
                                   name="judul"
                                   value="{{ old('judul', $category->judul ?? '') }}"
                                   placeholder="Contoh: Matriks Evaluasi Pekerjaan"
                                   required>
                        </div>

                        <div class="col-md-4">
                            <label for="urutan" class="form-label required">Urutan Tampil</label>
                            <input type="number"
                                   class="form-control @error('urutan') is-invalid @enderror"
                                   id="urutan"
                                   name="urutan"
                                   min="1"
                                   value="{{ old('urutan', $category->urutan ?? $nextOrder ?? 1) }}"
                                   required>
                            <div class="form-hint">Angka lebih kecil tampil lebih atas di form alumni.</div>
                        </div>

                        <div class="col-md-12">
                            <label for="deskripsi" class="form-label">Deskripsi / Instruksi Pengisian (Opsional)</label>
                            <textarea class="form-control"
                                      id="deskripsi"
                                      name="deskripsi"
                                      rows="2"
                                      placeholder="Keterangan atau petunjuk singkat untuk kategori ini...">{{ old('deskripsi', $category->deskripsi ?? '') }}</textarea>
                        </div>

                        <div class="col-md-6">
                            <label for="ikon" class="form-label">Ikon Kategori (FontAwesome Class)</label>
                            <input type="text"
                                   class="form-control"
                                   id="ikon"
                                   name="ikon"
                                   list="icon-presets"
                                   value="{{ old('ikon', $category->ikon ?? 'fa-solid fa-clipboard-list') }}"
                                   placeholder="fa-solid fa-clipboard-list">
                            <datalist id="icon-presets">
                                <option value="fa-solid fa-id-card">Identitas</option>
                                <option value="fa-solid fa-user-doctor">Status</option>
                                <option value="fa-solid fa-briefcase">Pekerjaan</option>
                                <option value="fa-solid fa-graduation-cap">Pendidikan</option>
                                <option value="fa-solid fa-magnifying-glass">Pencarian</option>
                                <option value="fa-solid fa-chart-line">Matriks / Evaluasi</option>
                                <option value="fa-solid fa-book-open">Pembelajaran</option>
                                <option value="fa-solid fa-clipboard-check">Checklist</option>
                                <option value="fa-solid fa-star">Rating / Penilaian</option>
                                <option value="fa-solid fa-building">Perusahaan</option>
                            </datalist>
                        </div>

                        <div class="col-md-6">
                            <label for="warna_header" class="form-label required">Tema Warna Header</label>
                            <select name="warna_header" id="warna_header" class="form-select" required>
                                @php $selectedTheme = old('warna_header', $category->warna_header ?? 'primary-lt'); @endphp
                                @foreach ($themes as $key => $theme)
                                    <option value="{{ $key }}" {{ $selectedTheme === $key ? 'selected' : '' }}>
                                        {{ $theme['label'] }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-12">
                            <label class="form-label">Tampilkan Kategori Berdasarkan Status Utama (Opsional)</label>
                            <div class="form-hint mb-2">
                                Kosongkan semua centang agar kategori ini <strong>selalu tampil untuk semua status</strong>. Centang status tertentu jika kategori ini hanya relevan untuk status tersebut.
                            </div>
                            @php
                                $selectedConditions = old('conditional_status', $category->conditional_status ?? []);
                                if (!is_array($selectedConditions)) { $selectedConditions = []; }
                            @endphp
                            <div class="d-flex flex-wrap gap-3">
                                @foreach ($statusOptions as $val => $label)
                                    <label class="form-check">
                                        <input class="form-check-input"
                                               type="checkbox"
                                               name="conditional_status[]"
                                               value="{{ $val }}"
                                               {{ in_array((string) $val, array_map('strval', $selectedConditions), true) ? 'checked' : '' }}>
                                        <span class="form-check-label">{{ $label }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-check form-switch mt-2">
                                <input class="form-check-input"
                                       type="checkbox"
                                       name="is_active"
                                       value="1"
                                       {{ old('is_active', $category->is_active ?? true) ? 'checked' : '' }}>
                                <span class="form-check-label fw-medium">Aktifkan Kategori (Tampil pada Form Alumni)</span>
                            </label>
                        </div>

                        <div class="col-md-6">
                            <label class="form-check form-switch mt-2">
                                <input class="form-check-input"
                                       type="checkbox"
                                       name="show_alumni_profile"
                                       value="1"
                                       {{ old('show_alumni_profile', $category->show_alumni_profile ?? false) ? 'checked' : '' }}>
                                <span class="form-check-label fw-medium">Sertakan Info Profil Alumni Terdaftar (NPM, Nama, Prodi, Fakultas)</span>
                            </label>
                        </div>
                    </div>

                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="fa-solid fa-floppy-disk me-2"></i>{{ isset($category) ? 'Simpan Perubahan' : 'Simpan & Lanjut Tambah Field' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
