<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Latihan;
use App\Models\Periode;
use App\Models\Target;
use App\Models\Materi;
use Illuminate\Http\Request;

class GrafikController extends Controller
{
    public function grafik($id_sesi)
    {
        $latihan = Latihan::with(['targets.materi', 'targets.progresses' => function ($q) {
            $q->orderBy('created_at', 'desc');
        }])->findOrFail($id_sesi);

        $jumlahTarget = $latihan->targets->count();
        $totalCapaian = 0;
        $grafikLabel = [];
        $grafikNilai = [];

        foreach ($latihan->targets as $target) {
            $judulLagu = $target->materi->judul_lagu ?? 'Tanpa Judul';
            $jenisTarget = ucfirst($target->kategori_target);
            $grafikLabel[] = "$judulLagu ($jenisTarget)";
            $progressTerakhir = $target->progresses->first();
            $nilai = $progressTerakhir ? (float) $progressTerakhir->progress_persentase : 0;
            $grafikNilai[] = $nilai;
            $totalCapaian += $nilai;
        }

        $rataRataSesi = $jumlahTarget > 0 ? round($totalCapaian / $jumlahTarget, 1) : 0;

        return view('admin.latihan.grafik_sesi', compact('latihan', 'grafikLabel', 'grafikNilai', 'rataRataSesi', 'jumlahTarget'));
    }

    public function grafikLatest()
    {
        $periode = Periode::where('status', 'aktif')->where('jenis_periode', 'latihan')->orderBy('tanggal_mulai', 'desc')->first();
        if (!$periode) {
            $periode = Periode::where('status', 'mendatang')->where('jenis_periode', 'latihan')->orderBy('tanggal_mulai', 'asc')->first();
        }
        if (!$periode) {
            $periode = Periode::where('jenis_periode', 'latihan')->orderBy('tanggal_mulai', 'desc')->first();
        }
        if (!$periode) {
            return redirect()->route('admin.latihan.index')->with('error', 'Belum ada data periode latihan.');
        }
        return redirect()->route('admin.latihan.grafik_periode', $periode->id_periode);
    }

    public function grafikPeriode($id_periode)
    {
        $periode = Periode::findOrFail($id_periode);
        $allPeriodes = Periode::where('jenis_periode', 'latihan')->orderBy('tanggal_mulai', 'desc')->get();
        $allMateris = Materi::orderBy('judul_lagu', 'asc')->get();

        $grafikData = [];

        $kategoriColors = [
            'intonasi'   => '#007bff', 
            'diksi'      => '#17a2b8',
            'ritmik'     => '#ffc107', 
            'dinamika'   => '#28a745',
            'makna_lagu' => '#6c757d', 
        ];

        foreach ($allMateris as $materi) {
            // tentukan Total Bars (Patokan 100%)
            $totalBars = $materi->total_bars ?? 0;

            // Fallback: Jika di master lagu 0, cari angka terbesar dari target yang pernah diinput
            if ($totalBars == 0) {
                $maxTarget = Target::where('id_materi', $materi->id_materi)->max('birama_end_target');
                $totalBars = $maxTarget > 0 ? $maxTarget : 100; // Default 100 jika kosong
            }

            // 2. Ambil Target sesuai periode
            $targetsMateri = Target::with(['progresses', 'latihan'])
                ->where('id_materi', $materi->id_materi)
                ->whereHas('latihan', function ($q) use ($periode) {
                    $q->where('id_periode', $periode->id_periode);
                })
                ->orderBy('id_target', 'asc')
                ->get();

            if ($targetsMateri->isEmpty()) continue;

            $targetsByKategori = $targetsMateri->groupBy('kategori_target');

            foreach ($targetsByKategori as $kategori => $materiTargets) {
                if (!isset($kategoriColors[$kategori])) continue;

                $plannedDataPct = [];
                $actualDataPct = [];
                $sessionDates = [];
                
                // Metadata untuk tooltip hover
                $plannedBiramaRaw = [];
                $actualBiramaRaw = [];

                foreach ($materiTargets as $target) {
                    $sessionDates[] = $target->latihan->tanggal_sesi->format('Y-m-d');

                    $posisiTarget = $target->birama_end_target;
                    $pctPlanned = ($posisiTarget / $totalBars) * 100;
                    
                    $plannedDataPct[] = round(min($pctPlanned, 100), 1);
                    $plannedBiramaRaw[] = $posisiTarget;

                    $latestProgress = $target->progresses()->orderBy('created_at', 'desc')->first();

                    if ($latestProgress) {
                        $posisiRealisasi = $latestProgress->birama_end_realisasi;
                        
                        $pctActual = ($posisiRealisasi / $totalBars) * 100;
                        $actualDataPct[] = round(min($pctActual, 100), 1);
                        $actualBiramaRaw[] = $posisiRealisasi;
                    } else {
                        $actualDataPct[] = null; 
                        $actualBiramaRaw[] = 0;
                    }
                }

                $grafikData[] = [
                    'materi'   => $materi->judul_lagu,
                    'kategori' => ucfirst($kategori),
                    'labels'   => $sessionDates,
                    'planned'  => $plannedDataPct,
                    'actual'   => $actualDataPct,
                    'total_bars_lagu' => $totalBars,
                    'plannedBirama' => $plannedBiramaRaw,
                    'actualBirama' => $actualBiramaRaw,
                    'color'    => $kategoriColors[$kategori],
                ];
            }
        }

        return view('admin.latihan.grafik', compact(
            'periode', 'allPeriodes', 'allMateris', 'grafikData'
        ));
    }
}