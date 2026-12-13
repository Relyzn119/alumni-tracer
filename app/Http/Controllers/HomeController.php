<?php
namespace App\Http\Controllers;

use App\Models\Alumni;
use App\Models\Mahasiswa;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        return view('home');
    }
    public function admin()
    {
        // Group by stambuk and count the number of alumni in each group
        $alumniData = Alumni::where('status', 1)->select('stambuk', DB::raw('count(*) as total'))
            ->groupBy('stambuk')
            ->get();
        $mahasiswa = Mahasiswa::count();
                                                     // Prepare data for the chart
        $categories = $alumniData->pluck('stambuk'); // List of stambuk
        $data       = $alumniData->pluck('total');   // Count of alumni in each stambu
        $alumni     = Alumni::select(['id'])->count();
        $pending    = Alumni::where('status', 0)->count();
        $user       = User::count();

        // Ambil data mahasiswa berdasarkan kota, fakultas, dan hitung jumlahnya
        $data_mahasiswa = Mahasiswa::select('kota', 'fakultas', 'tahun_masuk', DB::raw('count(*) as total'))
            ->groupBy('kota', 'fakultas', 'tahun_masuk')
            ->get();

// Format data_mahasiswa untuk ApexCharts
        $labels    = $data_mahasiswa->pluck('kota');        // Kota-kota
        $faculties = $data_mahasiswa->pluck('fakultas');    // Fakultas
        $years     = $data_mahasiswa->pluck('tahun_masuk'); // Tahun masuk
        $values    = $data_mahasiswa->pluck('total');       // Jumlah mahasiswa per kota, fakultas, dan tahun masuk

// Mengambil data jumlah mahasiswa berdasarkan provinsi dan fakultas
        $provinces = Mahasiswa::select('provinsi', 'fakultas', 'tahun_masuk', DB::raw('count(*) as jumlah'))
            ->groupBy('provinsi', 'fakultas', 'tahun_masuk')
            ->get();

// Menyiapkan data untuk chart
        $province_names     = $provinces->pluck('provinsi')->toArray();    // Nama-nama provinsi
        $province_faculties = $provinces->pluck('fakultas')->toArray();    // Fakultas
        $province_years     = $provinces->pluck('tahun_masuk')->toArray(); // Tahun masuk
        $province_values    = $provinces->pluck('jumlah')->toArray();      // Jumlah mahasiswa per provinsi, fakultas, dan tahun masuk

        // Mengambil jumlah mahasiswa per tahun_masuk
        $mahasiwa_pertahun_masuk = Mahasiswa::selectRaw('tahun_masuk, COUNT(*) as jumlah')
            ->groupBy('tahun_masuk')
            ->orderBy('tahun_masuk', 'asc') // Urutkan berdasarkan tahun
            ->get();

        // Menyediakan mahasiwa_pertahun_masuk ke view
        $yearstahunmasuk  = $mahasiwa_pertahun_masuk->pluck('tahun_masuk');
        $countstahunmasuk = $mahasiwa_pertahun_masuk->pluck('jumlah');

        // Total alumni per fakultas (approved, pending, total)
        $alumniPerFakultas = Alumni::select(
            'fakultas',
            DB::raw('COUNT(*) as total'),
            DB::raw('SUM(CASE WHEN status = 1 THEN 1 ELSE 0 END) as approved'),
            DB::raw('SUM(CASE WHEN status = 0 THEN 1 ELSE 0 END) as pending')
        )
            ->groupBy('fakultas')
            ->get()
            ->map(function ($row) {
                return (object) [
                    'nama_fakultas' => trim((string) $row->fakultas) !== '' ? $row->fakultas : 'Belum Diisi',
                    'total'         => (int) $row->total,
                    'approved'      => (int) $row->approved,
                    'pending'       => (int) $row->pending,
                ];
            })
            ->groupBy('nama_fakultas')
            ->map(function ($items, $name) {
                return (object) [
                    'nama_fakultas' => $name,
                    'total'         => $items->sum('total'),
                    'approved'      => $items->sum('approved'),
                    'pending'       => $items->sum('pending'),
                ];
            })
            ->sortByDesc('total')
            ->values();

        // Total alumni per program studi (termasuk prodi yang belum memiliki alumni)
        $alumniPerProdi = DB::table('prodis')
            ->leftJoin('alumnis', 'prodis.id', '=', 'alumnis.prodi')
            ->select(
                'prodis.id',
                'prodis.kd_prodi',
                'prodis.prodi as nama_prodi',
                DB::raw('COUNT(alumnis.id) as total'),
                DB::raw('SUM(CASE WHEN alumnis.status = 1 THEN 1 ELSE 0 END) as approved'),
                DB::raw('SUM(CASE WHEN alumnis.status = 0 THEN 1 ELSE 0 END) as pending')
            )
            ->groupBy('prodis.id', 'prodis.kd_prodi', 'prodis.prodi')
            ->orderByDesc('total')
            ->orderBy('prodis.prodi')
            ->get()
            ->map(function ($row) {
                return (object) [
                    'id'         => $row->id,
                    'kd_prodi'   => $row->kd_prodi,
                    'nama_prodi' => $row->nama_prodi,
                    'total'      => (int) $row->total,
                    'approved'   => (int) $row->approved,
                    'pending'    => (int) $row->pending,
                ];
            });

        $approvedAlumni = Alumni::where('status', 1)->count();

        return view('admin.Dashboard.Dashboard', compact([
            'labels', 'years', 'values', 'mahasiswa', 'alumni', 'pending', 'user', 'approvedAlumni',
            'categories', 'data', 'province_names', 'province_years', 'province_values',
            'yearstahunmasuk', 'countstahunmasuk', 'faculties', 'province_faculties',
            'alumniPerFakultas', 'alumniPerProdi',
        ]));
    }

    public function user()
    {
        $data = Alumni::with('minat', 'prodis', 'dosenpenguji1', 'dosenpenguji2', 'dosenpembimbing1', 'dosenpembimbing2')->where('status', 1)->where(function ($query) {
            $query->where('npm', Auth()->user()->npm);
        })->get();
        return view('User.Data.Data', compact(['data']));
    }

    public function falkutas()
    {
        $userFaculty = Auth::user()->fakultas; // Get logged-in user's faculty

        $data = Alumni::where('fakultas', $userFaculty)->where('status', 1)->select('stambuk', DB::raw('count(*) as total'))
            ->groupBy('stambuk')
            ->pluck('total', 'stambuk');

        $categories = $data->keys();
        $values     = $data->values();

        $alumni   = Alumni::select(['id'])->where('fakultas', auth()->user()->fakultas)->count();
        $pending  = Alumni::where('status', 0)->where('fakultas', auth()->user()->fakultas)->count();
        $approved = Alumni::where('status', 1)->where('fakultas', auth()->user()->fakultas)->count();

        // Ambil data mahasiswa berdasarkan kota dan hitung jumlahnya
        $data_mahasiswa = Mahasiswa::select('kota', 'tahun_masuk', DB::raw('count(*) as total'))
            ->groupBy('kota', 'tahun_masuk')
            ->where('fakultas', $userFaculty)
            ->get();

                                                        // Format data_mahasiswa untuk ApexCharts
        $city_labels = $data_mahasiswa->pluck('kota');  // Kota-kota
        $city_values = $data_mahasiswa->pluck('total'); // Jumlah mahasiswa per kota dan tahun masuk

        // Mengambil data jumlah mahasiswa berdasarkan provinsi
        $provinces = Mahasiswa::select('provinsi', 'tahun_masuk', DB::raw('count(*) as jumlah'))
            ->groupBy('provinsi', 'tahun_masuk')
            ->where('fakultas', $userFaculty)
            ->get();

                                                                     // Menyiapkan data untuk chart
        $province_names  = $provinces->pluck('provinsi')->toArray(); // Nama-nama provinsi
        $province_values = $provinces->pluck('jumlah')->toArray();   // Jumlah mahasiswa per provinsi dan tahun masuk

        return view('falkutas.dashboard.index', compact('city_labels', 'city_values', 'province_names', 'province_values', 'alumni', 'pending', 'approved', 'categories', 'values'));
    }

}
