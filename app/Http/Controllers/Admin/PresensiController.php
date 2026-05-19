<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Presensi;
use App\Models\Trainee;
use App\Models\Latihan;
use App\Models\Periode;
use App\Models\Anggota;
use App\Http\Controllers\Admin\AnggotaController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PresensiController extends Controller
{
    public function index(Request $request)
    {
        $periodeQuery = Periode::with([
            'latihans' => function ($q) {
                $q->withCount([
                    'presensi as presensi_count' => function ($q) {
                        $q->where('status_kehadiran', 'hadir');
                    },
                ])
                    ->orderBy('tanggal_sesi', 'desc')
                    ->orderBy('waktu_mulai');
            },
        ])->where('jenis_periode', 'latihan')->orderByRaw("CASE 
                WHEN status = 'aktif' THEN 1 
                WHEN status = 'mendatang' THEN 2 
                WHEN status = 'selesai' THEN 3 
                ELSE 4 
            END");

        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $periodeQuery->whereHas('latihans', function ($q) use ($search) {
                $q->where('nama_sesi', 'like', "%{$search}%")->orWhere(
                    'lokasi',
                    'like',
                    "%{$search}%",
                );
            });
        }

        $periodes = $periodeQuery->get();

        return view('admin.presensi.index', compact('periodes'));
    }

    public function create()
    {
        $data = [
            'title' => 'Tambah Presensi Manual',
            'trainees' => Trainee::with('user')->where('status', 1)->get(),
            'latihans' => Latihan::orderBy('tanggal_sesi', 'desc')->get(),
        ];

        return view('admin.presensi.create', $data);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_trainee' => 'required|exists:trainees,id_trainee',
            'id_sesi' => 'required|exists:latihans,id_sesi',
            'status_kehadiran' => 'required|in:hadir,izin,sakit,alpha',
            'alasan_ketidakhadiran' => 'nullable|string|max:255',
        ]);

        $validated['id_user'] = auth()->id();

        $existing = Presensi::where('id_trainee', $request->id_trainee)
            ->where('id_sesi', $request->id_sesi)
            ->exists();

        if ($existing) {
            return back()->with(
                'error',
                'Data presensi untuk trainee ini sudah ada di sesi tersebut.',
            );
        }

        Presensi::create($validated);

        $latihan = Latihan::findOrFail($request->id_sesi);
        if ($latihan->jenis_sesi === 'konser') {
            $anggotaController = new AnggotaController();
            $anggotaController->generateRaporForAllTrainees(
                $latihan->id_periode,
            );
            return redirect()
                ->route('admin.presensi.index')
                ->with(
                    'success',
                    'Presensi konser berhasil ditambahkan dan Rapor telah diterbitkan untuk semua trainee!',
                );
        } else {
            $this->monitorTraineeProgress($request->id_trainee);
            return redirect()
                ->route('admin.presensi.show', $request->id_sesi)
                ->with('success', 'Presensi berhasil ditambahkan.');
        }
    }

    public function show($id)
    {
        $latihan = Latihan::with(['presensi.trainee.user'])->findOrFail($id);
        $presensi = $latihan->presensis;

        return view('admin.presensi.show', compact('latihan', 'presensi'));
    }

    public function edit($id)
    {
        $presensi = Presensi::with(['trainee.user', 'latihan'])->findOrFail(
            $id,
        );

        return view('admin.presensi.edit', compact('presensi'));
    }

    public function update(Request $request, $id)
    {
        $presensi = Presensi::findOrFail($id);

        $validated = $request->validate([
            'status_kehadiran' => 'required|in:hadir,izin,sakit,alpha',
            'alasan_ketidakhadiran' => 'nullable|string|max:255',
        ]);

        $validated['id_user'] = auth()->id();

        $presensi->update($validated);

        if ($presensi->latihan->jenis_sesi === 'konser') {
            $anggotaController = new \App\Http\Controllers\Admin\AnggotaController();
            $anggotaController->generateRaporForAllTrainees(
                $presensi->latihan->id_periode,
            );
            return redirect()
                ->route('admin.presensi.show', $presensi->id_sesi)
                ->with(
                    'success',
                    'Presensi konser berhasil diperbarui dan Rapor telah diterbitkan untuk semua trainee!',
                );
        } else {
            $this->monitorTraineeProgress($presensi->id_trainee);
            return redirect()
                ->route('admin.presensi.show', $presensi->id_sesi)
                ->with('success', 'Data presensi berhasil diperbarui');
        }
    }

    public function destroy($id)
    {
        try {
            $presensi = Presensi::findOrFail($id);

            if ($presensi->is_bulk && $presensi->kehadiran === 'hadir') {
                return back()->with(
                    'error',
                    'Tidak dapat menghapus presensi yang merupakan bagian dari presensi massal. Gunakan fitur edit presensi massal.',
                );
            }

            if (
                $presensi->catatan &&
                str_contains(strtolower($presensi->catatan), 'khusus')
            ) {
                return back()->with(
                    'warning',
                    'Presensi ini memiliki catatan khusus. Pastikan untuk mencatat perubahan ini.',
                );
            }

            $id_sesi = $presensi->id_sesi;
            $presensi->delete();

            $latihan = Latihan::find($id_sesi);
            if ($latihan) {
                $latihan->update([
                    'jumlah_hadir' => $latihan
                        ->presensi()
                        ->where('kehadiran', 'hadir')
                        ->count(),
                ]);
            }

            return back()->with('success', 'Data presensi berhasil dihapus');
        } catch (\Illuminate\Database\QueryException $e) {
            return back()->with(
                'error',
                'Tidak dapat menghapus presensi. Data mungkin masih terkait dengan modul lain.',
            );
        } catch (\Exception $e) {
            return back()->with(
                'error',
                'Terjadi kesalahan: ' . $e->getMessage(),
            );
        }
    }

    public function createBulk($id_sesi)
    {
        $latihan = Latihan::findOrFail($id_sesi);

        //Get trainees yang sesuai dengan klasifikasi latihan
        $klasifikasiIds = $latihan->klasifikasis
            ->pluck('id_klasifikasi')
            ->toArray();

        $trainees = Trainee::with('user')
            ->where('status', 1)
            ->where('id_periode', $latihan->id_periode)
            ->whereIn('id_klasifikasi', $klasifikasiIds)
            ->orderBy('id_trainee', 'asc')
            ->get();

        $existingPresensi = Presensi::where('id_sesi', $id_sesi)
            ->get()
            ->keyBy('id_trainee');

        return view(
            'admin.presensi.create-bulk',
            compact('latihan', 'trainees', 'existingPresensi'),
        );
    }

    public function storeBulk(Request $request, $id_sesi)
    {
        $request->validate([
            'presensi' => 'required|array',
            'presensi.*.id_trainee' => 'required|exists:trainees,id_trainee',
            'presensi.*.status_kehadiran' =>
                'required|in:hadir,izin,sakit,alpha',
            'presensi.*.keterangan' => 'nullable|string|max:255',
        ]);

        try {
            DB::beginTransaction();

            foreach ($request->presensi as $data) {
                Presensi::updateOrCreate(
                    [
                        'id_sesi' => $id_sesi,
                        'id_trainee' => $data['id_trainee'],
                    ],
                    [
                        'status_kehadiran' => $data['status_kehadiran'],
                        'alasan_ketidakhadiran' => $data['keterangan'] ?? null,
                        'id_user' => auth()->id(),
                    ],
                );
            }

            DB::commit();

            $latihan = Latihan::findOrFail($id_sesi);
            if ($latihan->jenis_sesi === 'konser') {
                $anggotaController = new \App\Http\Controllers\Admin\AnggotaController();
                $anggotaController->generateRaporForAllTrainees(
                    $latihan->id_periode,
                );
                return redirect()
                    ->route('admin.presensi.index')
                    ->with(
                        'success',
                        'Presensi massal konser berhasil disimpan dan Rapor telah diterbitkan untuk semua trainee!',
                    );
            } else {
                return redirect()
                    ->route('admin.presensi.index')
                    ->with('success', 'Presensi massal berhasil disimpan.');
            }
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with(
                'error',
                'Gagal menyimpan presensi: ' . $e->getMessage(),
            );
        }
    }

    private function monitorTraineeProgress($id_trainee)
    {
        try {
            $trainee = Trainee::with(['user.pendaftaran', 'periode'])
                ->where('id_trainee', $id_trainee)
                ->where('status', 'aktif')
                ->first();

            if (!$trainee) {
                return;
            }

            $totalSesi = Latihan::where(
                'id_periode',
                $trainee->id_periode,
            )->count();

            if ($totalSesi == 0) {
                return;
            }

            $hadirSesi = Presensi::where('id_trainee', $trainee->id_trainee)
                ->whereIn('status_kehadiran', ['hadir', 'izin', 'sakit'])
                ->count();

            $persenKehadiran =
                $totalSesi > 0 ? round(($hadirSesi / $totalSesi) * 100) : 0;

            $ikutCamp = Presensi::where('id_trainee', $trainee->id_trainee)
                ->whereHas('latihan', function ($q) use ($trainee) {
                    $q->where('id_periode', $trainee->id_periode)->where(
                        'jenis_sesi',
                        'camp',
                    );
                })
                ->where('status_kehadiran', 'hadir')
                ->exists();

            $ikutKonser = Presensi::where('id_trainee', $trainee->id_trainee)
                ->whereHas('latihan', function ($q) use ($trainee) {
                    $q->where('id_periode', $trainee->id_periode)->where(
                        'jenis_sesi',
                        'konser',
                    );
                })
                ->where('status_kehadiran', 'hadir')
                ->exists();
        } catch (\Exception $e) {
        }
    }
}
