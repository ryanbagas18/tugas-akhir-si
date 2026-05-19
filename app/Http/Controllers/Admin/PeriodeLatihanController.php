<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Periode;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use App\Models\Trainee;

class PeriodeLatihanController extends Controller
{
    public function index()
    {
        $query = Periode::orderBy('created_at', 'desc');

        if (Schema::hasColumn('periodes', 'jenis_periode')) {
            $query->where('jenis_periode', 'latihan');
        }

        $periodes = $query->get();
        return view('admin.periode_latihan.index', compact('periodes'));
    }

    public function show($id)
    {
        $periode = Periode::where('id_periode', $id)
            ->where('jenis_periode', 'latihan')
            ->with(['user', 'trainees.user', 'trainees.klasifikasi'])
            ->firstOrFail();

        $trainees = $periode->trainees;

        $stats = [
            'total' => $trainees->count(),
            'trainee_aktif' => $trainees->where('status', 'aktif')->count(),
            'trainee_lulus' => $trainees->where('status', 'lulus')->count(),
        ];

        return view(
            'admin.periode_latihan.show',
            compact('periode', 'trainees', 'stats'),
        );
    }

    public function create()
    {
        return view('admin.periode_latihan.create');
    }

    public function store(Request $request)
    {
        $request->validate(
            [
                'nama_periode' => 'required|string|max:255',
                'tahun_akademik' => 'required|string|max:20',
                'tanggal_mulai' => 'required|date|after_or_equal:today',
                'tanggal_selesai' =>
                    'required|date|after_or_equal:tanggal_mulai',
                'status' => 'nullable|in:aktif,selesai,mendatang',
            ],
            [
                'tanggal_mulai.after_or_equal' =>
                    'Tanggal mulai tidak boleh tanggal lampau (Backdate).',
                'tanggal_selesai.after_or_equal' =>
                    'Tanggal selesai harus sama atau setelah tanggal mulai.',
            ],
        );

        if ($request->status == 'aktif') {
            $q = Periode::where('status', 'aktif');
            if (Schema::hasColumn('periodes', 'jenis_periode')) {
                $q->where('jenis_periode', 'latihan');
            }
            $q->update(['status' => 'selesai']);
        }

        $data = [
            'nama_periode' => $request->nama_periode,
            'tahun_akademik' => $request->tahun_akademik,
            'tanggal_mulai' => $request->tanggal_mulai,
            'tanggal_selesai' => $request->tanggal_selesai,
            'status' => $request->status ?? 'mendatang',
            'id_user' => Auth::id() ?? 1,
        ];

        if (Schema::hasColumn('periodes', 'jenis_periode')) {
            $data['jenis_periode'] = 'latihan';
        }

        Periode::create($data);

        return redirect()
            ->route('admin.periode_latihan.index')
            ->with('success', 'Periode Latihan baru berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $query = Periode::where('id_periode', $id);

        if (Schema::hasColumn('periodes', 'jenis_periode')) {
            $query->where('jenis_periode', 'latihan');
        }

        $periode = $query->firstOrFail();

        return view('admin.periode_latihan.edit', compact('periode'));
    }

    public function update(Request $request, $id)
    {
        try {
            $query = Periode::where('id_periode', $id);

            if (Schema::hasColumn('periodes', 'jenis_periode')) {
                $query->where('jenis_periode', 'latihan');
            }

            $periode = $query->firstOrFail();

            $request->validate([
                'nama_periode' => 'required|string|max:255',
                'tahun_akademik' => 'required|string|max:20',
                'tanggal_mulai' => 'required|date',
                'tanggal_selesai' =>
                    'required|date|after_or_equal:tanggal_mulai',
                'status' => 'required|in:aktif,selesai,mendatang',
            ]);

            if ($request->status == 'aktif' && $periode->status != 'aktif') {
                $q = Periode::where('status', 'aktif');
                if (Schema::hasColumn('periodes', 'jenis_periode')) {
                    $q->where('jenis_periode', 'latihan');
                }
                $q->update(['status' => 'selesai']);
            }

            $periode->update([
                'nama_periode' => $request->nama_periode,
                'tahun_akademik' => $request->tahun_akademik,
                'tanggal_mulai' => $request->tanggal_mulai,
                'tanggal_selesai' => $request->tanggal_selesai,
                'status' => $request->status,
            ]);

            return redirect()
                ->route('admin.periode_latihan.index')
                ->with('success', 'Data periode latihan berhasil diperbarui.');
        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->back()->withErrors($e->validator)->withInput();
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with(
                    'error',
                    'Gagal memperbarui periode: ' . $e->getMessage(),
                )
                ->withInput();
        }
    }

    public function destroy($id)
    {
        try {
            $periode = Periode::findOrFail($id);

            if (
                Schema::hasColumn('periodes', 'jenis_periode') &&
                $periode->jenis_periode !== 'latihan'
            ) {
                abort(403, 'Aksi tidak diizinkan untuk jenis periode ini.');
            }

            if (
                method_exists($periode, 'latihans') &&
                $periode->latihans()->count() > 0
            ) {
                return redirect()
                    ->back()
                    ->with(
                        'error',
                        'GAGAL HAPUS! Periode "' .
                            $periode->nama_periode .
                            '" masih memiliki ' .
                            $periode->latihans()->count() .
                            ' data Sesi Latihan.',
                    );
            }

            $periode->delete();
            return redirect()
                ->route('admin.periode_latihan.index')
                ->with('success', 'Periode latihan berhasil dihapus.');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()
                ->back()
                ->with(
                    'error',
                    'GAGAL HAPUS: Data ini masih terikat dengan tabel lain di database.',
                );
        }
    }

    public function aktifkan($id)
    {
        $periode = Periode::findOrFail($id);

        if (
            Schema::hasColumn('periodes', 'jenis_periode') &&
            $periode->jenis_periode !== 'latihan'
        ) {
            return redirect()->back()->with('error', 'Periode tidak valid.');
        }

        // Deactivate other latihan periods
        $q = Periode::where('status', 'aktif');
        if (Schema::hasColumn('periodes', 'jenis_periode')) {
            $q->where('jenis_periode', 'latihan');
        }
        $q->update(['status' => 'selesai']);

        // Activate selected
        $periode->update(['status' => 'aktif']);

        return redirect()
            ->back()
            ->with('success', 'Periode latihan berhasil diaktifkan.');
    }
}
