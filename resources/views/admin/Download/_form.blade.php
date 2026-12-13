@if ($errors->any())
    <div class="alert alert-danger mb-3">
        <ul class="mb-0 ps-3">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="mb-3">
    <label for="judul" class="form-label required">Judul Dokumen</label>
    <input type="text"
           class="form-control @error('judul') is-invalid @enderror"
           id="judul"
           name="judul"
           value="{{ old('judul', $find->judul ?? '') }}"
           placeholder="Contoh: Jadwal Tahun Ajaran Mahasiswa 2027"
           required>
</div>

<div class="mb-3">
    <label for="kategori" class="form-label">Kategori</label>
    <input type="text"
           class="form-control @error('kategori') is-invalid @enderror"
           id="kategori"
           name="kategori"
           list="kategori-options"
           value="{{ old('kategori', $find->kategori ?? '') }}"
           placeholder="Contoh: Jadwal Akademik, Kalender Akademik, Formulir, Panduan, Pengumuman">
    <datalist id="kategori-options">
        <option value="Jadwal Akademik">
        <option value="Kalender Akademik">
        <option value="Panduan & Pedoman">
        <option value="Formulir">
        <option value="Pengumuman">
        <option value="Brosur & PMB">
        <option value="Umum">
    </datalist>
</div>

<div class="mb-3">
    <label for="keterangan" class="form-label">Keterangan</label>
    <textarea class="form-control @error('keterangan') is-invalid @enderror"
              id="keterangan"
              name="keterangan"
              rows="3"
              placeholder="Deskripsi singkat dokumen agar mudah dipahami mahasiswa, orang tua, atau calon mahasiswa...">{{ old('keterangan', $find->keterangan ?? '') }}</textarea>
</div>

<div class="mb-3">
    <label for="download-file-input" class="form-label {{ isset($find) ? '' : 'required' }}">
        Upload File {{ isset($find) ? '(Kosongkan jika tidak ingin mengganti file)' : '' }}
    </label>
    <input type="file"
           class="form-control @error('file') is-invalid @enderror"
           id="download-file-input"
           name="file"
           accept=".jpg,.jpeg,.png,.gif,.webp,.pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.csv,.txt,.zip,.rar,.7z,.odt,.ods,.odp,.rtf"
           {{ isset($find) ? '' : 'required' }}>
    <div class="form-hint">
        Format didukung: JPG, PNG, GIF, WEBP, PDF, Word (DOC/DOCX), Excel (XLS/XLSX), PowerPoint (PPT/PPTX), CSV, TXT, ODT/ODS/ODP, RTF, dan Arsip (ZIP/RAR/7Z). Maksimal 20 MB.
    </div>
</div>

@isset($find)
    <div class="mb-3 p-3 border rounded bg-light-subtle">
        <div class="small text-muted mb-1">File saat ini:</div>
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
            <div>
                <i class="{{ $find->file_meta['icon'] }} me-1"></i>
                <strong>{{ $find->original_name ?: $find->file }}</strong>
                <span class="text-muted ms-2">({{ strtoupper($find->ekstensi ?: 'FILE') }} &bull; {{ $find->formatted_size }})</span>
            </div>
            <a href="{{ route('media.download.file', $find->id) }}" class="btn btn-sm btn-outline-primary">
                <i class="fa-solid fa-download me-1"></i>Unduh File Saat Ini
            </a>
        </div>
    </div>
@endisset

<div id="file-preview-box" class="mb-3 p-3 border rounded" style="display:none;">
    <div id="file-preview-info" class="small fw-medium mb-2"></div>
    <img id="image-preview" src="" class="rounded" alt="Preview Gambar" style="display:none; max-width: 240px; height: auto;" />
</div>

<div class="mt-3">
    <button class="btn btn-primary" type="submit">
        <i class="fa-solid fa-floppy-disk me-2"></i>Simpan
    </button>
</div>

<script>
    document.getElementById('download-file-input').addEventListener('change', function () {
        const file = this.files[0];
        const previewBox = document.getElementById('file-preview-box');
        const previewInfo = document.getElementById('file-preview-info');
        const imgPreview = document.getElementById('image-preview');

        if (!file) {
            previewBox.style.display = 'none';
            return;
        }

        const sizeKB = (file.size / 1024).toFixed(1);
        const sizeLabel = file.size >= 1048576 ? (file.size / 1048576).toFixed(2) + ' MB' : sizeKB + ' KB';
        previewInfo.textContent = 'File dipilih: ' + file.name + ' (' + sizeLabel + ')';
        previewBox.style.display = 'block';

        if (file.type && file.type.startsWith('image/')) {
            const reader = new FileReader();
            reader.onload = function (event) {
                imgPreview.src = event.target.result;
                imgPreview.style.display = 'block';
            };
            reader.readAsDataURL(file);
        } else {
            imgPreview.style.display = 'none';
            imgPreview.src = '';
        }
    });
</script>
