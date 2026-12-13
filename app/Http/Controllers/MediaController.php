<?php

namespace App\Http\Controllers;

use App\Models\Download;
use App\Models\Gallery;
use App\Models\Video;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class MediaController extends Controller
{
    public function foto()
    {
        $data = Gallery::all();
        return view('FrontPage.Foto', compact(['data']));
    }

    public function video()
    {
        $data = Video::all();
        return view('FrontPage.Video', compact(['data']));
    }

    public function download(Request $request)
    {
        $query = Download::query();

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                    ->orWhere('keterangan', 'like', "%{$search}%")
                    ->orWhere('kategori', 'like', "%{$search}%")
                    ->orWhere('original_name', 'like', "%{$search}%");
            });
        }

        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        if ($request->filled('format')) {
            $extensions = match ($request->format) {
                'pdf' => ['pdf'],
                'word' => ['doc', 'docx', 'odt', 'rtf'],
                'excel' => ['xls', 'xlsx', 'ods', 'csv'],
                'ppt' => ['ppt', 'pptx', 'odp'],
                'gambar' => ['jpg', 'jpeg', 'png', 'gif', 'webp'],
                'arsip' => ['zip', 'rar', '7z'],
                default => [],
            };
            if (!empty($extensions)) {
                $query->whereIn('ekstensi', $extensions);
            }
        }

        $data = $query->latest()->get();
        $categories = Download::whereNotNull('kategori')
            ->where('kategori', '!=', '')
            ->distinct()
            ->orderBy('kategori')
            ->pluck('kategori');

        return view('FrontPage.Download', compact('data', 'categories'));
    }

    public function downloadFile($id)
    {
        $item = Download::findOrFail($id);
        $path = public_path('dokumen/download/' . $item->file);

        if (!File::exists($path)) {
            abort(404, 'File tidak ditemukan.');
        }

        $item->increment('jumlah_download');

        $rawName = basename($item->original_name ?: $item->file);
        $downloadName = preg_replace('/[^A-Za-z0-9._ -]/', '_', $rawName) ?: $item->file;

        return response()->download($path, $downloadName);
    }
}
