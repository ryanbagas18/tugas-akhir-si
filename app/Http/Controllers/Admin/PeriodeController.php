<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Periode;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;

class PeriodeController extends Controller
{
    public function index()
    {
        $periodes = Periode::with([
            'jadwalAudisis.trainees.user',
            'trainees.user',
        ])
            ->when(Schema::hasColumn('periodes', 'jenis_periode'), function (
                $query,
            ) {
                $query->where('jenis_periode', 'audisi');
            })
            ->orderByRaw(
                "
                CASE 
                    WHEN status = 'aktif' THEN 1 
                    WHEN status = 'mendatang' THEN 2 
                    WHEN status = 'selesai' THEN 3 
                    ELSE 4 
                END ASC
            ",
            )
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.periode.index', compact('periodes'));
    }

    public function edit($id)
    {
        $periode = Periode::findOrFail($id);
        return view('admin.periode.edit', compact('periode'));
    }

    public function update(Request $request, $id)
    {
        $periode = Periode::findOrFail($id);

        $request->validate([
            'nama_periode' => 'required|string|max:255',
            'tahun_akademik' => 'required|string|max:20',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'status' => 'required|in:aktif,selesai,mendatang',
        ]);

        if ($request->status == 'aktif' && $periode->status != 'aktif') {
            $q = Periode::where('status', 'aktif');
            if (Schema::hasColumn('periodes', 'jenis_periode')) {
                $q->where('jenis_periode', 'audisi');
            }
            $q->update(['status' => 'selesai']);
        }

        $data = [
            'nama_periode' => $request->nama_periode,
            'tahun_akademik' => $request->tahun_akademik,
            'tanggal_mulai' => $request->tanggal_mulai,
            'tanggal_selesai' => $request->tanggal_selesai,
            'status' => $request->status,
        ];

        if (Schema::hasColumn('periodes', 'jenis_periode')) {
            $data['jenis_periode'] = 'audisi';
        }

        $periode->update($data);

        return redirect()
            ->route('admin.periode.index')
            ->with('success', 'Data periode audisi berhasil diperbarui.');
    }

    public function destroy($id)
    {
        try {
            $periode = Periode::findOrFail($id);

            if (
                Schema::hasColumn('periodes', 'jenis_periode') &&
                $periode->jenis_periode !== 'audisi'
            ) {
                abort(403, 'Aksi tidak diizinkan untuk jenis periode ini.');
            }

            if (
                method_exists($periode, 'trainees') &&
                $periode->trainees()->count() > 0
            ) {
                return redirect()
                    ->back()
                    ->with(
                        'error',
                        'GAGAL HAPUS! Terdapat ' .
                            $periode->trainees()->count() .
                            ' peserta yang sudah terdaftar di periode ini.',
                    );
            }

            if (
                method_exists($periode, 'jadwalAudisis') &&
                $periode->jadwalAudisis()->count() > 0
            ) {
                return redirect()
                    ->back()
                    ->with(
                        'error',
                        'GAGAL HAPUS! Periode "' .
                            $periode->nama_periode .
                            '" masih memiliki data Jadwal Audisi.',
                    );
            }

            $periode->delete();
            return redirect()
                ->route('admin.periode.index')
                ->with('success', 'Periode audisi berhasil dihapus.');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()
                ->back()
                ->with(
                    'error',
                    'GAGAL HAPUS: Data ini masih digunakan oleh tabel lain.',
                );
        }
    }

    public function create()
    {
        return view('admin.periode.create');
    }

    public function store(Request $request)
    {
        $rules = [
            'nama_periode' => 'required|string',
            'tahun_akademik' => 'required|string',
            'tanggal_mulai' => 'required|date|after_or_equal:today',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'status' => 'nullable|in:aktif,selesai,mendatang',
        ];

        $request->validate($rules);

        if ($request->status == 'aktif') {
            $q = Periode::where('status', 'aktif');
            if (Schema::hasColumn('periodes', 'jenis_periode')) {
                $q->where('jenis_periode', 'audisi');
            }
            $q->update(['status' => 'selesai']);
        }

        $data = [
            'nama_periode' => $request->nama_periode,
            'tahun_akademik' => $request->tahun_akademik,
            'tanggal_mulai' => $request->tanggal_mulai,
            'tanggal_selesai' => $request->tanggal_selesai,
            'status' => $request->status ?? 'mendatang',
            'id_user' => Auth::id(),
        ];

        if (Schema::hasColumn('periodes', 'jenis_periode')) {
            $data['jenis_periode'] = 'audisi';
        }

        Periode::create($data);

        return redirect()
            ->route('admin.periode.index')
            ->with('success', 'Periode Audisi baru berhasil ditambahkan.');
    }

    public function aktifkan($id)
    {
        $periode = Periode::findOrFail($id);

        $q = Periode::where('status', 'aktif');
        if (Schema::hasColumn('periodes', 'jenis_periode')) {
            $q->where('jenis_periode', 'audisi');
        }
        $q->update(['status' => 'selesai']);

        $periode->update(['status' => 'aktif']);

        return redirect()
            ->back()
            ->with('success', 'Periode Audisi berhasil diaktifkan.');
    }
}
