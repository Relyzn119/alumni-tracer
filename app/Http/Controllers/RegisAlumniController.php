<?php

namespace App\Http\Controllers;

use App\Models\Alumni;
use App\Models\Dosen;
use App\Models\Peminatan;
use App\Models\Prodi;
use App\Models\User;
use Illuminate\Http\Request;

class RegisAlumniController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $data = User::where('name', auth()->user()->name)->first();
        $peminatan = Peminatan::all();
        $prodi = Prodi::all();
        $dosens = Dosen::all();
        $alumni = Alumni::where('npm', auth()->user()->npm)->first();
        return view('User.Register.Create', compact(['prodi', 'peminatan', 'data', 'dosens', 'alumni']));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $userNpm = auth()->user()->npm ?? $request->npm;
        $existing = Alumni::where('npm', $userNpm)->first();

        if ($existing) {
            if ($existing->status == 1) {
                return redirect()->back()->with('toast_error', 'Tidak bisa upload file/gambar lagi karena registrasi data alumni sudah disetujui oleh admin, silakan hubungi admin untuk membukanya kembali.');
            } else {
                return $this->update($request, $existing->id);
            }
        }

        $this->validate($request, rules: [
            "npm" => "required|unique:alumnis",
            "nama" => "required",
            "stambuk" => "required",
            "peminatan" => "required",
            "prodi" => "required",
            "fakultas" => "required",
            "judul" => "required",
            "tempat_lhr" => "required",
            "tanggal_lhr" => "required",
            "ayah" => "required",
            "ibu" => "required",
            "file" => "required|mimes:jpg,jpeg,png|max:2048",
            "ktp" => "required|mimes:jpg,jpeg,png|max:2048",
            "ijazah" => "required|mimes:jpg,jpeg,png|max:2048",
            "penguji1" => "required",
            "penguji2" => "required",
            "pembimbing1" => "required",
            "pembimbing2" => "required",
            "provinsi" => "required",
            "kota" => "required",
            "kecamatan" => "required",
            "kelurahan" => "required",
            "gender" => "required",
        ], messages: [
            'npm.required' => 'NPM wajib diisi.',
            'npm.unique' => 'NPM sudah digunakan.',

            'nama.required' => 'Nama wajib diisi.',
            'stambuk.required' => 'Stambuk wajib diisi.',
            'peminatan.required' => 'Peminatan wajib dipilih.',
            'prodi.required' => 'Program studi wajib dipilih.',
            'fakultas.required' => 'Fakultas wajib dipilih.',
            'judul.required' => 'Judul skripsi wajib diisi.',

            'tempat_lhr.required' => 'Tempat lahir wajib diisi.',
            'tanggal_lhr.required' => 'Tanggal lahir wajib diisi.',

            'ayah.required' => 'Nama ayah wajib diisi.',
            'ibu.required' => 'Nama ibu wajib diisi.',

            'file.required' => 'Foto alumni wajib diunggah.',
            'file.mimes' => 'Format foto alumni harus jpg, jpeg, atau png.',
            'file.max' => 'Ukuran foto alumni maksimal 2 MB.',
            'file.uploaded' => 'Foto alumni gagal diunggah. Pastikan ukuran file maksimal 2 MB dan koneksi internet stabil.',

            'ktp.required' => 'Foto KTP wajib diunggah.',
            'ktp.mimes' => 'Format foto KTP harus jpg, jpeg, atau png.',
            'ktp.max' => 'Ukuran foto KTP maksimal 2 MB.',
            'ktp.uploaded' => 'Foto KTP gagal diunggah. Pastikan ukuran file maksimal 2 MB dan koneksi internet stabil.',

            'ijazah.required' => 'Foto ijazah wajib diunggah.',
            'ijazah.mimes' => 'Format foto ijazah harus jpg, jpeg, atau png.',
            'ijazah.max' => 'Ukuran foto ijazah maksimal 2 MB.',
            'ijazah.uploaded' => 'Foto ijazah gagal diunggah. Pastikan ukuran file maksimal 2 MB dan koneksi internet stabil.',

            'penguji1.required' => 'Dosen penguji 1 wajib dipilih.',
            'penguji2.required' => 'Dosen penguji 2 wajib dipilih.',
            'pembimbing1.required' => 'Dosen pembimbing 1 wajib dipilih.',
            'pembimbing2.required' => 'Dosen pembimbing 2 wajib dipilih.',

            'provinsi.required' => 'Provinsi wajib dipilih.',
            'kota.required' => 'Kota/Kabupaten wajib dipilih.',
            'kecamatan.required' => 'Kecamatan wajib dipilih.',
            'kelurahan.required' => 'Kelurahan wajib dipilih.',
            'gender.required' => 'Jenis kelamin wajib dipilih.',
        ]);
        $data = Alumni::create([
            "npm" => $request->npm,
            "nama" => $request->nama,
            "stambuk" => $request->stambuk,
            "peminatan" => $request->peminatan,
            "prodi" => $request->prodi,
            "fakultas" => $request->fakultas,
            "sempro" => $request->sempro,
            "semhas" => $request->semhas,
            "mejahijau" => $request->mejahijau,
            "yudisium" => $request->yudisium,
            "thn_lulus" => $request->yudisium ? \Carbon\Carbon::parse($request->yudisium)->format('Y') : null,
            "tempat_lhr" => $request->tempat_lhr,
            "tanggal_lhr" => $request->tanggal_lhr,
            "judul" => $request->judul,
            "nik" => $request->nik,
            "ayah" => $request->ayah,
            "ibu" => $request->ibu,
            "ipk" => '-',
            "penguji1" => $request->penguji1,
            "penguji2" => $request->penguji2,
            "pembimbing1" => $request->pembimbing1,
            "pembimbing2" => $request->pembimbing2,
            "provinsi" => $request->provinsi,
            "kota" => $request->kota,
            "kecamatan" => $request->kecamatan,
            "kelurahan" => $request->kelurahan,
            "gender" => $request->gender,
            "periode_wisuda" => $request->periode_wisuda,
            "tahun_wisuda" => $request->tahun_wisuda,
            "no_hp" => $request->no_hp,
            "facebook" => $request->facebook,
            "instagram" => $request->instagram,
            "tiktok" => $request->tiktok,
        ]);
        // Handle file upload for 'file'
        if ($request->hasFile('file')) {
            $fileName = $request->file('file')->getClientOriginalName();
            $request->file('file')->move('images/alumni/', $fileName);
            $data->file = $fileName;
        }

        // Handle file upload for 'ktp'
        if ($request->hasFile('ktp')) {
            $ktpFileName = 'ktp_' . time() . '_' . $request->file('ktp')->getClientOriginalName();
            $request->file('ktp')->move('images/ktp/', $ktpFileName);
            $data->ktp = $ktpFileName;
        }

        // Handle file upload for 'ijazah'
        if ($request->hasFile('ijazah')) {
            $ijazahFileName = 'ijazah_' . time() . '_' . $request->file('ijazah')->getClientOriginalName();
            $request->file('ijazah')->move('images/ijazah/', $ijazahFileName);
            $data->ijazah = $ijazahFileName;
        }

        $data->save();
        return redirect()->route('user.home')->with('toast_info', 'Berhasil Daftar, admin akan melakukan validasi data yang anda daftarkan');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $data = Alumni::findOrFail($id);

        if ($data->status == 1) {
            return redirect()->back()->with('toast_error', 'Tidak bisa upload file/gambar lagi karena registrasi data alumni sudah disetujui oleh admin, silakan hubungi admin untuk membukanya kembali.');
        }

        $this->validate($request, [
            'file' => 'nullable|mimes:jpg,jpeg,png|max:2048',
            'ktp' => 'nullable|mimes:jpg,jpeg,png|max:2048',
            'ijazah' => 'nullable|mimes:jpg,jpeg,png|max:2048',
        ], [
            'file.mimes' => 'Format foto alumni harus berupa JPG, JPEG, atau PNG.',
            'file.max' => 'Ukuran foto alumni maksimal 2 MB.',
            'file.uploaded' => 'Foto alumni gagal diunggah. Pastikan ukuran file maksimal 2 MB dan koneksi internet stabil.',
            'ktp.mimes' => 'Format foto KTP harus berupa JPG, JPEG, atau PNG.',
            'ktp.max' => 'Ukuran foto KTP maksimal 2 MB.',
            'ktp.uploaded' => 'Foto KTP gagal diunggah. Pastikan ukuran file maksimal 2 MB dan koneksi internet stabil.',
            'ijazah.mimes' => 'Format foto ijazah harus berupa JPG, JPEG, atau PNG.',
            'ijazah.max' => 'Ukuran foto ijazah maksimal 2 MB.',
            'ijazah.uploaded' => 'Foto ijazah gagal diunggah. Pastikan ukuran file maksimal 2 MB dan koneksi internet stabil.',
        ]);

        // Simpan data yang akan diupdate ke dalam array
        $updateData = $request->only([
            'npm',
            'nama',
            'stambuk',
            'peminatan',
            'prodi',
            'sempro',
            'semhas',
            'mejahijau',
            'yudisium',
            'fakultas',
            'judul',
            'tanggal_lhr',
            'tempat_lhr',
            'ayah',
            'ibu',
            'penguji1',
            'penguji2',
            'pembimbing1',
            'pembimbing2',
            'nik',
            'provinsi',
            'kota',
            'kecamatan',
            'kelurahan',
            'gender',
            'periode_wisuda',
            'tahun_wisuda',
            'no_hp',
            'facebook',
            'instagram',
            'tiktok',
        ]);
        if ($request->filled('yudisium')) {
            $updateData['thn_lulus'] = \Carbon\Carbon::parse($request->yudisium)->format('Y');
        }
        if ($data->ipk === null || trim((string) $data->ipk) === '') {
            $updateData['ipk'] = '-';
        }
        // Cek apakah file baru diupload
        if ($request->hasFile('file') && $request->file('file')->isValid()) {
            // Hapus file foto lama jika ada
            if ($data->file) {
                $oldPhotoPath = public_path('images/alumni/' . $data->file);
                if (file_exists($oldPhotoPath)) {
                    unlink($oldPhotoPath);
                }
            }

            // Simpan file baru
            $file = $request->file('file');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('images/alumni'), $fileName);

            // Tambahkan nama file baru ke data update
            $updateData['file'] = $fileName;
        }

        // Handle file upload for 'ktp'
        if ($request->hasFile('ktp') && $request->file('ktp')->isValid()) {
            // Hapus file KTP lama jika ada
            if ($data->ktp) {
                $oldKtpPath = public_path('images/ktp/' . $data->ktp);
                if (file_exists($oldKtpPath)) {
                    unlink($oldKtpPath);
                }
            }

            // Simpan file KTP baru
            $ktpFile = $request->file('ktp');
            $ktpFileName = 'ktp_' . time() . '_' . $ktpFile->getClientOriginalName();
            $ktpFile->move(public_path('images/ktp'), $ktpFileName);

            // Tambahkan nama file KTP baru ke data update
            $updateData['ktp'] = $ktpFileName;
        }

        // Handle file upload for 'ijazah'
        if ($request->hasFile('ijazah') && $request->file('ijazah')->isValid()) {
            // Hapus file Ijazah lama jika ada
            if ($data->ijazah) {
                $oldIjazahPath = public_path('images/ijazah/' . $data->ijazah);
                if (file_exists($oldIjazahPath)) {
                    unlink($oldIjazahPath);
                }
            }

            // Simpan file Ijazah baru
            $ijazahFile = $request->file('ijazah');
            $ijazahFileName = 'ijazah_' . time() . '_' . $ijazahFile->getClientOriginalName();
            $ijazahFile->move(public_path('images/ijazah'), $ijazahFileName);

            // Tambahkan nama file Ijazah baru ke data update
            $updateData['ijazah'] = $ijazahFileName;
        }

        // Update data user
        $data->update($updateData);
        return redirect()->route('user.home')->with('toast_info', 'Perubahan berhasil disimpan. Admin akan memvalidasi data yang telah Anda ubah');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
