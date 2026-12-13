<?php

namespace App\Http\Controllers;

use App\Models\Download;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class DownloadController extends Controller
{
    /**
     * Allowed file extensions for public download uploads.
     */
    private const ALLOWED_EXTENSIONS = [
        'jpg', 'jpeg', 'png', 'gif', 'webp',
        'pdf',
        'doc', 'docx', 'odt', 'rtf',
        'xls', 'xlsx', 'ods', 'csv',
        'ppt', 'pptx', 'odp',
        'txt',
        'zip', 'rar', '7z',
    ];

    /**
     * MIME types explicitly blocked for security.
     */
    private const BLOCKED_MIMES = [
        'text/x-php',
        'application/x-httpd-php',
        'application/x-php',
        'text/html',
        'application/javascript',
        'text/javascript',
        'image/svg+xml',
        'application/x-msdownload',
        'application/x-executable',
        'application/x-sh',
    ];

    /**
     * Display a listing of downloadable files.
     */
    public function index()
    {
        $downloads = Download::latest()->get();
        return view('admin.Download.Index', compact('downloads'));
    }

    /**
     * Show the form for creating a new downloadable file.
     */
    public function create()
    {
        return view('admin.Download.Create');
    }

    /**
     * Store a newly created downloadable file in storage.
     */
    public function store(Request $request)
    {
        $validated = $this->validateRequest($request, true);

        $fileData = $this->storeUploadedFile($request->file('file'));

        Download::create(array_merge([
            'judul' => $validated['judul'],
            'kategori' => $validated['kategori'] ?: 'Umum',
            'keterangan' => $validated['keterangan'] ?? null,
        ], $fileData));

        return redirect()->route('admin.download.index')->with('toast_success', 'File Download Berhasil Ditambahkan');
    }

    /**
     * Show the form for editing the specified downloadable file.
     */
    public function edit($id)
    {
        $find = Download::findOrFail($id);
        return view('admin.Download.Edit', compact('find'));
    }

    /**
     * Update the specified downloadable file in storage.
     */
    public function update(Request $request, $id)
    {
        $data = Download::findOrFail($id);
        $validated = $this->validateRequest($request, false);

        $updateData = [
            'judul' => $validated['judul'],
            'kategori' => $validated['kategori'] ?: 'Umum',
            'keterangan' => $validated['keterangan'] ?? null,
        ];

        if ($request->hasFile('file') && $request->file('file')->isValid()) {
            $this->deleteStoredFile($data->file);
            $updateData = array_merge($updateData, $this->storeUploadedFile($request->file('file')));
        }

        $data->update($updateData);

        return redirect()->route('admin.download.index')->with('toast_success', 'File Download Berhasil Diubah');
    }

    /**
     * Remove the specified downloadable file from storage.
     */
    public function destroy($id)
    {
        $data = Download::findOrFail($id);
        $this->deleteStoredFile($data->file);
        $data->delete();

        return redirect()->route('admin.download.index')->with('toast_success', 'File Download Berhasil Dihapus');
    }

    /**
     * Validate create/update input and enforce allowed file formats.
     */
    private function validateRequest(Request $request, bool $fileRequired): array
    {
        $fileRule = [
            $fileRequired ? 'required' : 'nullable',
            'file',
            'max:20480',
            function ($attribute, $value, $fail) {
                if (!$value instanceof UploadedFile) {
                    return;
                }
                $ext = strtolower($value->getClientOriginalExtension());
                if (!in_array($ext, self::ALLOWED_EXTENSIONS, true)) {
                    $fail('Format file .' . $ext . ' tidak didukung. Gunakan format JPG, PNG, PDF, Word, Excel, PowerPoint, TXT, CSV, atau ZIP/RAR.');
                    return;
                }
                $mime = strtolower((string) $value->getMimeType());
                if (in_array($mime, self::BLOCKED_MIMES, true)) {
                    $fail('Tipe file tidak diizinkan untuk diunggah.');
                }
            },
        ];

        return $request->validate([
            'judul' => 'required|string|max:255',
            'kategori' => 'nullable|string|max:100',
            'keterangan' => 'nullable|string|max:2000',
            'file' => $fileRule,
        ], [
            'judul.required' => 'Judul dokumen wajib diisi.',
            'file.required' => 'File dokumen wajib diunggah.',
            'file.max' => 'Ukuran file maksimal 20 MB.',
        ]);
    }

    /**
     * Move uploaded file into public/dokumen/download and return metadata.
     */
    private function storeUploadedFile(UploadedFile $file): array
    {
        $directory = public_path('dokumen/download');
        File::ensureDirectoryExists($directory);

        $originalName = $file->getClientOriginalName();
        $extension = strtolower($file->getClientOriginalExtension());
        $size = (int) ($file->getSize() ?: 0);

        $baseSlug = Str::slug(pathinfo($originalName, PATHINFO_FILENAME)) ?: 'dokumen';
        $storedName = time() . '_' . Str::random(6) . '_' . $baseSlug . '.' . $extension;

        $file->move($directory, $storedName);

        return [
            'file' => $storedName,
            'original_name' => $originalName,
            'ekstensi' => $extension,
            'ukuran' => $size,
        ];
    }

    /**
     * Remove a previously stored file from public/dokumen/download if present.
     */
    private function deleteStoredFile(?string $fileName): void
    {
        if (!$fileName) {
            return;
        }
        $path = public_path('dokumen/download/' . $fileName);
        if (File::exists($path)) {
            File::delete($path);
        }
    }
}
