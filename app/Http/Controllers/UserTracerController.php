<?php

namespace App\Http\Controllers;

use App\Models\Alumni;
use App\Models\AlumniCareer;
use App\Models\TracerAlumni;
use App\Models\TracerCategory;
use App\Models\TracerQuestion;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class UserTracerController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Cek 1: Apakah alumni sudah terdaftar di tabel alumnis berdasarkan NPM?
        $alumni = Alumni::where('npm', $user->npm)->first();

        if (!$alumni) {
            return redirect()->route('Daftar.create')->with('toast_error', 'Anda harus mengisi data Alumni terlebih dahulu.');
        }

        // Cek 2: Apakah Data Alumni sudah di-approve oleh Admin (status == 1)?
        if ($alumni->status != 1) {
            return view('User.Tracer.blocked', compact('alumni'));
        }

        // Ambil data tracer yang sudah diisi sebelumnya jika ada
        $tracer = TracerAlumni::where('alumni_id', $alumni->id)->latest()->first();
        $careers = AlumniCareer::where('alumni_id', $alumni->id)->orderBy('tahun_mulai', 'desc')->get();

        $categories = TracerCategory::with('activeQuestions')
            ->where('is_active', true)
            ->orderBy('urutan')
            ->orderBy('id')
            ->get();

        return view('User.Tracer.index', compact('alumni', 'tracer', 'careers', 'categories'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        $alumni = Alumni::where('npm', $user->npm)->firstOrFail();

        if ($alumni->status != 1) {
            return redirect()->back()->with('toast_error', 'Data Alumni Anda belum di-approve Admin.');
        }

        $existingTracer = TracerAlumni::where('alumni_id', $alumni->id)->latest()->first();
        $existingCustom = $existingTracer?->custom_answers ?? [];

        $categories = TracerCategory::with('activeQuestions')
            ->where('is_active', true)
            ->orderBy('urutan')
            ->orderBy('id')
            ->get();

        $submittedAnswers = $request->input('answers', []);
        $submittedFiles = $request->file('answers', []);
        $selectedStatus = (string) ($submittedAnswers['f8_status'] ?? $request->input('f8_status', ''));

        // Validasi dinamis berdasarkan kategori & field aktif yang terlihat untuk status terpilih
        $rules = [];
        $messages = [];

        foreach ($categories as $category) {
            if (!$this->matchesStatusCondition($category->conditional_status, $selectedStatus)) {
                continue;
            }

            foreach ($category->activeQuestions as $question) {
                if (!$this->matchesStatusCondition($question->conditional_status, $selectedStatus)) {
                    continue;
                }

                $key = $question->field_key;

                if ($question->tipe_field === 'file') {
                    $hasExisting = !empty($existingCustom[$key]);
                    $fileRules = ['nullable', 'file', 'max:10240', 'mimes:jpg,jpeg,png,gif,webp,pdf,doc,docx,xls,xlsx,ppt,pptx,zip,rar'];
                    if ($question->is_required && !$hasExisting) {
                        $fileRules[0] = 'required';
                        $messages["answers.{$key}.required"] = "{$question->label} wajib diunggah.";
                    }
                    $rules["answers.{$key}"] = $fileRules;
                    continue;
                }

                if ($question->is_required) {
                    $rules["answers.{$key}"] = 'required';
                    $messages["answers.{$key}.required"] = "{$question->label} wajib diisi.";
                }
            }
        }

        if (!empty($rules)) {
            $request->validate($rules, $messages);
        }

        $customAnswers = is_array($existingCustom) ? $existingCustom : [];
        $legacyColumns = TracerQuestion::legacyColumns();
        $tracerData = [
            'alumni_id' => $alumni->id,
            'user_id' => $user->id,
            'status_approval' => 0,
        ];

        foreach ($categories as $category) {
            foreach ($category->activeQuestions as $question) {
                $key = $question->field_key;

                if ($question->tipe_field === 'file') {
                    $uploaded = $submittedFiles[$key] ?? null;
                    if ($uploaded instanceof UploadedFile && $uploaded->isValid()) {
                        $directory = public_path('dokumen/tracer');
                        File::ensureDirectoryExists($directory);

                        if (!empty($customAnswers[$key])) {
                            $oldPath = public_path('dokumen/tracer/' . $customAnswers[$key]);
                            if (File::exists($oldPath)) {
                                File::delete($oldPath);
                            }
                        }

                        $ext = strtolower($uploaded->getClientOriginalExtension());
                        $storedName = 'tracer_' . $alumni->id . '_' . time() . '_' . Str::random(5) . '.' . $ext;
                        $uploaded->move($directory, $storedName);
                        $value = $storedName;
                    } else {
                        $value = $customAnswers[$key] ?? null;
                    }
                } else {
                    $value = $submittedAnswers[$key] ?? ($request->has($key) ? $request->input($key) : null);
                }

                $customAnswers[$key] = $value;

                if (in_array($key, $legacyColumns, true)) {
                    $tracerData[$key] = $value;
                }
            }
        }

        // Pastikan kolom non-nullable f8_status selalu memiliki nilai integer yang valid
        $tracerData['f8_status'] = (int) ($tracerData['f8_status'] ?? $selectedStatus ?: 0);
        $tracerData['custom_answers'] = $customAnswers;

        // Simpan / update kuesioner tracer
        $tracer = TracerAlumni::updateOrCreate(
            ['alumni_id' => $alumni->id],
            $tracerData
        );

        // Jika status bekerja/wiraswasta (f8_status == 1 atau 3) dan ada nama instansi, catat ke riwayat karir
        $namaInstansi = $tracerData['f5c_nama_instansi'] ?? null;
        if (in_array((int) $tracerData['f8_status'], [1, 3], true) && !empty($namaInstansi)) {
            AlumniCareer::where('alumni_id', $alumni->id)->update(['is_current' => false]);

            AlumniCareer::create([
                'alumni_id' => $alumni->id,
                'tracer_alumni_id' => $tracer->id,
                'perusahaan' => $namaInstansi,
                'jenis_instansi' => $tracerData['f1102_instansi_lainnya'] ?? ($tracerData['f1101_jenis_instansi'] ?? null),
                'lokasi' => trim(($tracerData['f5a1_provinsi'] ?? '') . ' ' . ($tracerData['f5a2_kabupaten'] ?? '')),
                'tahun_mulai' => date('Y'),
                'is_current' => true,
            ]);
        }

        return redirect()->route('user.tracer.index')->with('toast_success', 'Kuesioner Tracer Study berhasil dikirim! Menunggu verifikasi Admin.');
    }

    private function matchesStatusCondition(?array $condition, string $selectedStatus): bool
    {
        if (empty($condition)) {
            return true;
        }

        if ($selectedStatus === '') {
            return false;
        }

        return in_array($selectedStatus, array_map('strval', $condition), true);
    }
}
