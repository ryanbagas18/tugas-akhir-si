<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Materi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MateriController extends Controller
{
    public function index()
    {
        $materis = Materi::orderBy('judul_lagu')->paginate(10);
        return view('admin.materi.index', compact('materis'));
    }

    public function show($id)
    {
        $materi = Materi::with(['targets.progresses'])->findOrFail($id);

        $totalBars = (int) ($materi->total_bars ?? 0);
        $totalBars = $totalBars > 0 ? $totalBars : 0;

        $kategoriIntervals = [];
        foreach ($materi->targets as $target) {
            $kategori = (string) ($target->kategori_target ?? '');
            if ($kategori === '') {
                continue;
            }

            foreach ($target->progresses as $progress) {
                $start = (int) $progress->birama_start_realisasi;
                $end = (int) $progress->birama_end_realisasi;

                if ($start <= 0 || $end <= 0) {
                    continue;
                }

                if ($start > $end) {
                    [$start, $end] = [$end, $start];
                }

                if ($totalBars > 0) {
                    $start = max(1, min($start, $totalBars));
                    $end = max(1, min($end, $totalBars));
                }

                $kategoriIntervals[$kategori][] = [$start, $end];
            }
        }

        $progressKategori = [];
        foreach ($kategoriIntervals as $kategori => $intervals) {
            usort($intervals, fn($a, $b) => $a[0] <=> $b[0]);

            $merged = [];
            foreach ($intervals as $interval) {
                if (empty($merged)) {
                    $merged[] = $interval;
                    continue;
                }

                $lastIndex = count($merged) - 1;
                $last = $merged[$lastIndex];

                if ($interval[0] <= ($last[1] + 1)) {
                    $merged[$lastIndex][1] = max($last[1], $interval[1]);
                } else {
                    $merged[] = $interval;
                }
            }

            $covered = 0;
            foreach ($merged as $m) {
                $covered += max(0, ($m[1] - $m[0] + 1));
            }

            $percent = $totalBars > 0 ? round(($covered / $totalBars) * 100, 2) : 0;

            $progressKategori[] = [
                'kategori' => $kategori,
                'covered' => $covered,
                'total' => $totalBars,
                'percent' => $percent,
            ];
        }

        usort($progressKategori, fn($a, $b) => strcmp($a['kategori'], $b['kategori']));

        return view('admin.materi.show', compact('materi', 'totalBars', 'progressKategori'));
    }

    public function create()
    {
        return view('admin.materi.create');
    }

    public function edit($id)
    {
        $materi = Materi::findOrFail($id);
        return view('admin.materi.edit', compact('materi'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul_lagu' => 'required|string|max:100',
            'total_bars' => 'required|integer|min:1',
            'total_halaman' => 'nullable|integer',
            'file_notasi' => 'nullable|string|max:255',
        ]);

        Materi::create([
            'judul_lagu' => $request->judul_lagu,
            'total_bars' => $request->total_bars,
            'total_halaman' => $request->total_halaman,
            'file_notasi' => $request->file_notasi,
            'id_user' => Auth::id()
        ]);

        return redirect()->route('admin.materi.index')->with('success', 'Materi berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $materi = Materi::findOrFail($id);

        $request->validate([
            'judul_lagu' => 'required|string|max:100',
            'total_bars' => 'required|integer|min:1',
            'total_halaman' => 'nullable|integer',
            'file_notasi' => 'nullable|string|max:255',
        ]);

        $materi->update([
            'judul_lagu' => $request->judul_lagu,
            'total_bars' => $request->total_bars,
            'total_halaman' => $request->total_halaman,
            'file_notasi' => $request->file_notasi,
        ]);

        return redirect()->route('admin.materi.index')->with('success', 'Materi berhasil diperbarui.');
    }

    public function destroy($id)
    {
        try {
            $materi = Materi::findOrFail($id);
            if ($materi->targets()->count() > 0) {
                return back()->with('error', 'GAGAL HAPUS: Materi "' . $materi->nama_materi . '" masih digunakan dalam target sesi latihan.');
            }

            $materi->delete();
            return redirect()->route('admin.materi.index')->with('success', 'Data materi berhasil dihapus.');

        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menghapus materi: Data masih terikat dengan modul lain.');
        }
    }
}