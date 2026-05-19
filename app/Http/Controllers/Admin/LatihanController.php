<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Latihan;
use App\Models\Periode;
use App\Models\Target;
use App\Models\Trainee;
use App\Models\Presensi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;

class LatihanController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $peran = optional($user->userRole)->peran;

        if (
            !in_array($peran, [
                'admin',
                'divisi_keanggotaan',
                'divisi_pelatihan',
                'pelatih',
            ])
        ) {
            abort(403, 'Akses ditolak.');
        }

        $periodesQuery = Periode::where('jenis_periode', 'latihan')->with([
            'latihans' => function ($q) {
                $q->orderBy('tanggal_sesi')->orderBy('waktu_mulai');
            },
        ]);

        try {
            $periodesQuery->orderByRaw(
                "FIELD(status, 'aktif', 'mendatang', 'selesai')",
            );
        } catch (\Exception $e) {
            $periodesQuery->orderBy('status');
        }

        $periodes = $periodesQuery->orderBy('tanggal_mulai', 'desc')->get();

        return view('admin.latihan.index', compact('periodes'));
    }

    public function create()
    {
        $periodes = Periode::where('jenis_periode', 'latihan')
            ->whereIn('status', ['aktif', 'mendatang'])
            ->orderBy('tanggal_mulai', 'desc')
            ->get();

        return view('admin.latihan.create', compact('periodes'));
    }

    public function store(Request $request)
    {
        $periode = Periode::findOrFail($request->id_periode);
        $tanggalSesi = $request->tanggal_sesi;

        if (
            $tanggalSesi < $periode->tanggal_mulai ||
            $tanggalSesi > $periode->tanggal_selesai
        ) {
            return back()
                ->with(
                    'error',
                    "Tanggal sesi harus dalam periode latihan ({$periode->tanggal_mulai} hingga {$periode->tanggal_selesai})",
                )
                ->withInput();
        }

        $validated = $request->validate([
            'nama_sesi' => 'required|string|max:100',
            'id_periode' => 'required|exists:periodes,id_periode',
            'tanggal_sesi' => 'required|date|after_or_equal:today',
            'waktu_mulai' => 'required|date_format:H:i',
            'waktu_selesai' => 'required|date_format:H:i|after:waktu_mulai',
            'lokasi' => 'required|string|max:100',
            'jenis_sesi' => 'required|in:reguler,tambahan,teori,camp,konser',
            'kehadiran_pelatih' => 'nullable|boolean',
            'klasifikasis' => 'required|array|min:1',
            'klasifikasis.*' => 'exists:klasifikasis,id_klasifikasi',
        ]);

        $klasifikasiIds = array_filter($validated['klasifikasis'], function (
            $value,
        ) {
            return $value !== 'all' && is_numeric($value);
        });

        if (empty($klasifikasiIds)) {
            return back()
                ->with(
                    'error',
                    'Pilih minimal satu klasifikasi untuk sesi latihan.',
                )
                ->withInput();
        }

        try {
            DB::beginTransaction();

            $latihan = Latihan::create([
                'nama_sesi' => $validated['nama_sesi'],
                'id_periode' => $validated['id_periode'],
                'tanggal_sesi' => $validated['tanggal_sesi'],
                'waktu_mulai' => $validated['waktu_mulai'],
                'waktu_selesai' => $validated['waktu_selesai'],
                'lokasi' => $validated['lokasi'],
                'jenis_sesi' => $validated['jenis_sesi'],
                'kehadiran_pelatih' => $request->has('kehadiran_pelatih'),
                'id_user' => Auth::id(),
            ]);

            $latihan->klasifikasis()->attach($klasifikasiIds);

            $trainees = Trainee::where('status', 'aktif')
                ->whereIn('id_klasifikasi', $klasifikasiIds)
                ->get();

            foreach ($trainees as $trainee) {
                Presensi::create([
                    'id_sesi' => $latihan->id_sesi,
                    'id_trainee' => $trainee->id_trainee,
                    'status_kehadiran' => null,
                    'id_user' => Auth::id(),
                ]);
            }

            DB::commit();

            return redirect()
                ->route('admin.latihan.index')
                ->with('success', 'Sesi latihan berhasil disimpan.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function edit($id)
    {
        $latihan = Latihan::findOrFail($id);

        $periodes = Periode::where('jenis_periode', 'latihan')
            ->orderBy('tanggal_mulai', 'desc')
            ->get();

        return view('admin.latihan.edit', compact('latihan', 'periodes'));
    }

    public function update(Request $request, $id)
    {
        $latihan = Latihan::findOrFail($id);

        $validated = $request->validate([
            'nama_sesi' => 'required|string|max:100',
            'id_periode' => 'required|exists:periodes,id_periode',
            'tanggal_sesi' => 'required|date|after_or_equal:today',
            'waktu_mulai' => 'required|date_format:H:i',
            'waktu_selesai' => 'required|date_format:H:i|after:waktu_mulai',
            'lokasi' => 'required|string|max:100',
            'jenis_sesi' => 'required|in:reguler,tambahan,teori,camp,konser',
            'kehadiran_pelatih' => 'nullable|boolean',
            'klasifikasis' => 'required|array|min:1',
            'klasifikasis.*' => 'exists:klasifikasis,id_klasifikasi',
        ]);

        $klasifikasiIds = array_filter($validated['klasifikasis'], function (
            $value,
        ) {
            return $value !== 'all' && is_numeric($value);
        });

        if (empty($klasifikasiIds)) {
            return back()
                ->with(
                    'error',
                    'Pilih minimal satu klasifikasi untuk sesi latihan.',
                )
                ->withInput();
        }

        try {
            DB::beginTransaction();

            $latihan->update([
                'nama_sesi' => $validated['nama_sesi'],
                'id_periode' => $validated['id_periode'],
                'tanggal_sesi' => $validated['tanggal_sesi'],
                'waktu_mulai' => $validated['waktu_mulai'],
                'waktu_selesai' => $validated['waktu_selesai'],
                'lokasi' => $validated['lokasi'],
                'jenis_sesi' => $validated['jenis_sesi'],
                'kehadiran_pelatih' => $request->has('kehadiran_pelatih'),
            ]);

            $latihan->klasifikasis()->sync($klasifikasiIds);

            Presensi::where('id_sesi', $latihan->id_sesi)->delete();

            $trainees = Trainee::where('status', 'aktif')
                ->whereIn('id_klasifikasi', $klasifikasiIds)
                ->get();

            foreach ($trainees as $trainee) {
                Presensi::create([
                    'id_sesi' => $latihan->id_sesi,
                    'id_trainee' => $trainee->id_trainee,
                    'status_kehadiran' => null,
                    'id_user' => \Illuminate\Support\Facades\Auth::id(),
                ]);
            }

            DB::commit();

            return redirect()
                ->route('admin.latihan.index')
                ->with('success', 'Sesi latihan berhasil diperbarui.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage())->withInput();
        }
    }

    public function show($id)
    {
        $latihan = Latihan::with(['targets.materi', 'user'])->findOrFail($id);
        return view('admin.latihan.show', compact('latihan'));
    }

    public function destroy($id)
    {
        try {
            DB::beginTransaction();

            $latihan = Latihan::find($id);
            if (!$latihan) {
                return back()->with('error', 'Latihan tidak ditemukan.');
            }

            $presensiCount = DB::table('presensis')
                ->where('id_sesi', $id)
                ->count();
            $targetCount = DB::table('targets')->where('id_sesi', $id)->count();

            $progressCount = DB::table('progress')
                ->join(
                    'targets',
                    'progress.id_target',
                    '=',
                    'targets.id_target',
                )
                ->where('targets.id_sesi', $id)
                ->count();

            if ($targetCount > 0) {
                return back()->with(
                    'error',
                    'Tidak dapat menghapus sesi latihan karena terdapat ' .
                        $targetCount .
                        ' target latihan yang terkait. Hapus target terlebih dahulu.',
                );
            }

            if ($progressCount > 0) {
                return back()->with(
                    'error',
                    'Tidak dapat menghapus sesi latihan karena terdapat ' .
                        $progressCount .
                        ' catatan progress yang terkait. Hapus progress terlebih dahulu.',
                );
            }
            if ($presensiCount > 0) {
                DB::table('presensis')->where('id_sesi', $id)->delete();
            }

            DB::statement('SET FOREIGN_KEY_CHECKS=0');

            try {
                $deleted = DB::table('latihans')
                    ->where('id_sesi', $id)
                    ->delete();
            } finally {
                DB::statement('SET FOREIGN_KEY_CHECKS=1');
            }

            DB::commit();

            return redirect()
                ->route('admin.latihan.index')
                ->with('success', 'Sesi latihan berhasil dihapus.');
        } catch (\Illuminate\Database\QueryException $e) {
            DB::rollBack();
            return back()->with(
                'error',
                'Gagal menghapus sesi latihan. Pastikan tidak ada data terkait yang masih digunakan: ' .
                    $e->getMessage(),
            );
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with(
                'error',
                'Terjadi kesalahan: ' . $e->getMessage(),
            );
        }
    }

    public function traineeIndex()
    {
        $user = Auth::user();
        $trainee = Trainee::where('id_user', $user->id_user)->first();

        if (!$trainee) {
            return redirect('/')->with(
                'error',
                'Data trainee tidak ditemukan.',
            );
        }

        $latihans = Latihan::where('id_periode', $trainee->id_periode)
            ->whereHas('klasifikasis', function ($query) use ($trainee) {
                $query->where(
                    'klasifikasis.id_klasifikasi',
                    $trainee->id_klasifikasi,
                );
            })
            ->with([
                'presensi' => function ($q) use ($trainee) {
                    $q->where('id_trainee', $trainee->id_trainee);
                },
            ])
            ->orderBy('tanggal_sesi')
            ->orderBy('waktu_mulai')
            ->get();

        foreach ($latihans as $latihan) {
            $presensi = $latihan->presensi->first();
            $latihan->status_kehadiran = $presensi
                ? $presensi->status_kehadiran
                : null;
        }

        return view('trainee.latihan.index', compact('latihans', 'trainee'));
    }
}
