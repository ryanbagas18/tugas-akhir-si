<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Trainee;
use App\Models\Penilaian;
use App\Models\Aspek;
use App\Models\Kuis;
use App\Models\JadwalAudisi;
use App\Models\Periode;
use App\Models\KuisAssignment;
use App\Models\TraineeLagu;
use App\Models\KategoriPenilaian;
use App\Models\Klasifikasi;
use App\Models\HasilKuis;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Carbon\Carbon;

class PenilaianController extends Controller
{
    public function index(Request $request)
    {
        $keyword = $request->input('search');
        $searchResults = null;

        if ($keyword) {
            $searchResults = Trainee::with(['user.pendaftaran', 'jadwalAudisi'])
                ->whereHas('user.pendaftaran', function ($q) use ($keyword) {
                    $q->where('nrp', 'like', "%$keyword%");
                })
                ->orWhereHas('user.pendaftaran', function ($q) use ($keyword) {
                    $q->where('nama_lengkap', 'like', "%$keyword%");
                })
                ->orWhereHas('user.anggota', function ($q) use ($keyword) {
                    $q->where('nama_lengkap', 'like', "%$keyword%");
                })
                ->get();
        }

        $periodeQuery = Periode::withCount(['jadwalAudisis', 'trainees'])
            ->with([
                'jadwalAudisis' => function ($q) {
                    $q->orderBy('tanggal_audisi', 'desc')->withCount([
                        'trainees',
                    ]);
                },
            ])
            ->where('status', 'aktif')
            ->orderBy('id_periode', 'desc');

        if (Schema::hasColumn('periodes', 'jenis_periode')) {
            $periodeQuery->where('jenis_periode', 'audisi');
        }

        $periodes = $periodeQuery->get();

        return view(
            'admin.penilaian.index',
            compact('periodes', 'keyword', 'searchResults'),
        );
    }

    public function show($id_jadwal)
    {
        $jadwal = JadwalAudisi::with('periode')->findOrFail($id_jadwal);

        $trainees = Trainee::where('id_jadwal', $id_jadwal)
            ->with(['user.pendaftaran', 'klasifikasi'])
            ->get();

        return view('admin.penilaian.show', compact('jadwal', 'trainees'));
    }

    public function edit($id_jadwal, $id_trainee)
    {
        $trainee = Trainee::with([
            'user.pendaftaran',
            'klasifikasi',
        ])->findOrFail($id_trainee);
        $jadwal = JadwalAudisi::findOrFail($id_jadwal);
        $kategoris = KategoriPenilaian::with('aspeks')->get();
        $klasifikasis = Klasifikasi::all();
        $existingNilai = Penilaian::where('id_trainee', $id_trainee)->get();
        $laguTersimpan = TraineeLagu::where('id_trainee', $id_trainee)
            ->pluck('judul_lagu', 'id_kategori_penilaian')
            ->toArray();

        $kategoriList = Penilaian::join(
            'aspeks',
            'penilaians.id_aspek',
            '=',
            'aspeks.id_aspek',
        )
            ->join(
                'kategori_penilaians',
                'aspeks.id_kategori_penilaian',
                '=',
                'kategori_penilaians.id_kategori_penilaian',
            )
            ->select(
                'aspeks.id_kategori_penilaian',
                'kategori_penilaians.nama_kategori',
                DB::raw(
                    'ROUND(AVG((penilaians.nilai / aspeks.nilai_maksimal) * 100), 2) as rataRataNilai',
                ),
            )
            ->where('penilaians.id_trainee', $id_trainee)
            ->where('aspeks.nilai_maksimal', '>', 0)
            ->groupBy(
                'aspeks.id_kategori_penilaian',
                'kategori_penilaians.nama_kategori',
            )
            ->orderBy('kategori_penilaians.nama_kategori')
            ->get();

        return view(
            'admin.penilaian.form',
            compact(
                'trainee',
                'jadwal',
                'kategoris',
                'klasifikasis',
                'existingNilai',
                'laguTersimpan',
                'kategoriList',
            ),
        );
    }

    public function update(Request $request, $id_jadwal, $id_trainee)
    {
        $request->validate([
            'nilai' => 'required|array',
            'catatan' => 'nullable|string',
            'jenis_suara' => 'required|in:Sopran,Alto,Tenor,Bass',
            'range_note' => 'required|string|max:50',
            'jumlah_soal_per_aspek' =>
                'required_if:auto_assign,on|integer|min:1|max:15', // Required hanya jika checkbox dicentang
        ]);

        try {
            DB::beginTransaction();

            Penilaian::where('id_trainee', $id_trainee)->delete();

            foreach ($request->nilai as $id_aspek => $skor) {
                $catatanSimpan = isset($request->catatan_aspek[$id_aspek])
                    ? $request->catatan_aspek[$id_aspek]
                    : $request->catatan;

                Penilaian::create([
                    'id_trainee' => $id_trainee,
                    'id_jadwal' => $id_jadwal,
                    'id_aspek' => $id_aspek,
                    'nilai' => $skor,
                    'catatan' => $catatanSimpan,
                    'id_user' => Auth::user()->id_user ?? Auth::id(),
                ]);
            }

            if ($request->has('judul_lagu_kategori')) {
                foreach (
                    $request->judul_lagu_kategori
                    as $id_kategori => $judul
                ) {
                    if (!empty($judul)) {
                        TraineeLagu::updateOrCreate(
                            [
                                'id_trainee' => $id_trainee,
                                'id_kategori_penilaian' => $id_kategori,
                            ],
                            ['judul_lagu' => $judul],
                        );
                    } else {
                        TraineeLagu::where('id_trainee', $id_trainee)
                            ->where('id_kategori_penilaian', $id_kategori)
                            ->delete();
                    }
                }
            }

            $sawScore = $this->calculateSawScore($request->nilai);
            $nilaiAkhirPersen = round($sawScore * 100, 2);

            $semuaKelas = Klasifikasi::orderBy(
                'target_nilai_minimal',
                'desc',
            )->get();

            $id_klasifikasi_final = $semuaKelas->last()->id_klasifikasi ?? null;

            foreach ($semuaKelas as $kelas) {
                if ($nilaiAkhirPersen >= $kelas->target_nilai_minimal) {
                    $id_klasifikasi_final = $kelas->id_klasifikasi;
                    break;
                }
            }

            $trainee = Trainee::findOrFail($id_trainee);
            $trainee->update([
                'nilai_akhir' => $nilaiAkhirPersen,
                'id_klasifikasi' => $id_klasifikasi_final,
                'status' => 'aktif',
                'jenis_suara' => $request->jenis_suara,
                'range_suara' => $request->range_note,
            ]);

            $pesanKuis = '';
            if ($request->has('auto_assign')) {
                try {
                    $jumlahSoalPerAspek = $request->input(
                        'jumlah_soal_per_aspek',
                        1,
                    );

                    $pesanKuis = $this->autoAssignKuis(
                        $id_trainee,
                        $jumlahSoalPerAspek,
                    );
                } catch (\Exception $e) {
                    $pesanKuis = ' (Catatan: Penugasan kuis mengalami masalah)';
                }
            }

            DB::commit();

            return redirect()
                ->route('admin.penilaian.show', $id_jadwal)
                ->with('success', 'Penilaian berhasil disimpan! ' . $pesanKuis);
        } catch (\Exception $e) {
            DB::rollback();
            return back()->with(
                'error',
                'Terjadi kesalahan: ' . $e->getMessage(),
            );
        }
    }

    public function sawPeriode($id_periode)
    {
        $periode = Periode::findOrFail($id_periode);

        $aspeksQuery = Aspek::where('nilai_maksimal', '>', 0)->where(
            'bobot',
            '>',
            0,
        );

        if (Schema::hasColumn('aspeks', 'id_periode')) {
            $aspeksQuery->where('id_periode', $id_periode);
        }

        $aspeks = $aspeksQuery->get();

        if ($aspeks->isEmpty()) {
            $aspeks = Aspek::where('nilai_maksimal', '>', 0)
                ->where('bobot', '>', 0)
                ->get();
        }

        $weights = [];
        $totalBobotDB = $aspeks->sum('bobot');
        foreach ($aspeks as $index => $aspek) {
            $normalizedWeight =
                $totalBobotDB > 0 ? $aspek->bobot / $totalBobotDB : 0;
            $weights[] = [
                'id' => $aspek->id_aspek,
                'code' => 'C' . ($index + 1),
                'name' => $aspek->nama_aspek,
                'weight' => $normalizedWeight,
                'max' => $aspek->nilai_maksimal,
            ];
        }

        $trainees = Trainee::with([
            'penilaians',
            'user.pendaftaran',
            'jadwalAudisi',
            'klasifikasi',
        ])
            ->whereHas('jadwalAudisi', function ($q) use ($id_periode) {
                $q->where('id_periode', $id_periode);
            })
            ->whereHas('penilaians')
            ->get();

        $alternatives = [];
        $rawScores = [];

        foreach ($trainees as $t) {
            $scores = [];
            $hasValue = false;
            foreach ($weights as $w) {
                $nilaiData = $t->penilaians
                    ->where('id_aspek', $w['id'])
                    ->first();
                $nilai = $nilaiData ? $nilaiData->nilai : 0;

                $scores[$w['code']] = (float) $nilai;
                $rawScores[$w['code']][] = (float) $nilai;
                if ($nilai > 0) {
                    $hasValue = true;
                }
            }

            if ($hasValue) {
                $namaPeserta = $t->user->name ?? 'Trainee #' . $t->id_trainee;
                $alternatives[] = [
                    'id' => $t->id_trainee,
                    'name' => $namaPeserta,
                    'jadwal' => $t->jadwalAudisi
                        ? Carbon::parse(
                            $t->jadwalAudisi->tanggal_audisi,
                        )->format('d M Y')
                        : '-',
                    'scores' => $scores,
                    'nilai_akhir_db' => $t->nilai_akhir,
                    'klasifikasi' => $t->klasifikasi,
                ];
            }
        }

        $ranked = [];
        $normalizedRows = [];

        if (!empty($alternatives) && !empty($weights)) {
            $maxScores = [];
            foreach ($weights as $w) {
                $colValues = $rawScores[$w['code']] ?? [0];
                $maxFromData = max($colValues);

                $maxScores[$w['code']] = $w['max'];
            }

            foreach ($alternatives as $alt) {
                $totalScore = 0;
                $rowNorm = [];
                foreach ($weights as $w) {
                    if ($w['weight'] == 0) {
                        continue;
                    }

                    $val = $alt['scores'][$w['code']];
                    $max = $maxScores[$w['code']];
                    $r = $max > 0 ? $val / $max : 0;

                    $rowNorm[$w['code']] = $r;
                    $totalScore += $w['weight'] * $r;
                }
                $normalizedRows[$alt['name']] = $rowNorm;

                $ranked[] = [
                    'id_trainee' => $alt['id'],
                    'name' => $alt['name'],
                    'jadwal' => $alt['jadwal'],
                    'score' => round($totalScore, 4),
                    'score_db' => $alt['nilai_akhir_db'],
                    'klasifikasi' => $alt['klasifikasi'],
                ];
            }

            usort($ranked, function ($a, $b) {
                return $b['score'] <=> $a['score'];
            });
            foreach ($ranked as $key => $val) {
                $ranked[$key]['rank'] = $key + 1;
            }
        }

        $countTrainee = count($alternatives);
        $countAspek = count($weights);

        return view(
            'admin.penilaian.saw_demo',
            compact(
                'periode',
                'weights',
                'alternatives',
                'normalizedRows',
                'ranked',
                'countTrainee',
                'countAspek',
            ),
        );
    }

    public function finalisasi($id_periode)
    {
        $aspeks = Aspek::where('nilai_maksimal', '>', 0)
            ->where('bobot', '>', 0)
            ->get();
        $trainees = Trainee::with('penilaians')
            ->where('id_periode', $id_periode)
            ->whereHas('penilaians')
            ->get();

        if ($aspeks->isEmpty() || $trainees->isEmpty()) {
            return redirect()
                ->back()
                ->with('error', 'Data tidak cukup untuk finalisasi.');
        }

        $maxScores = [];
        foreach ($aspeks as $aspek) {
            $maxVal = 0;
            foreach ($trainees as $t) {
                $nilai =
                    $t->penilaians->where('id_aspek', $aspek->id_aspek)->first()
                        ->nilai ?? 0;
                if ($nilai > $maxVal) {
                    $maxVal = $nilai;
                }
            }
            $maxScores[$aspek->id_aspek] = $maxVal == 0 ? 1 : $maxVal;
        }

        $totalBobotDB = $aspeks->sum('bobot');

        DB::beginTransaction();
        try {
            foreach ($trainees as $t) {
                $finalScore = 0;
                foreach ($aspeks as $aspek) {
                    $nilai =
                        $t->penilaians
                            ->where('id_aspek', $aspek->id_aspek)
                            ->first()->nilai ?? 0;
                    $max = $maxScores[$aspek->id_aspek];
                    $r = $max > 0 ? $nilai / $max : 0;
                    $w = $totalBobotDB > 0 ? $aspek->bobot / $totalBobotDB : 0;
                    $finalScore += $w * $r;
                }

                $nilaiAkhirPersen = round($finalScore * 100, 2);

                $t->update([
                    'nilai_akhir' => $nilaiAkhirPersen,
                ]);
            }

            DB::commit();
            return redirect()
                ->back()
                ->with(
                    'success',
                    'Nilai periode ini berhasil DIFINALISASI. Data aman.',
                );
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()
                ->back()
                ->with('error', 'Gagal finalisasi: ' . $e->getMessage());
        }
    }

    protected function calculateSawScore(array $nilaiInput): float
    {
        if (empty($nilaiInput)) {
            return 0;
        }

        $aspeks = Aspek::whereIn('id_aspek', array_keys($nilaiInput))
            ->where('nilai_maksimal', '>', 0)
            ->get();

        $totalBobotContext = $aspeks->sum('bobot');
        if ($totalBobotContext <= 0) {
            return 0;
        }

        $finalScore = 0;
        foreach ($aspeks as $aspek) {
            $id = $aspek->id_aspek;
            $skorUser = $nilaiInput[$id] ?? 0;
            $maxSkorAspek = $aspek->nilai_maksimal;

            if ($maxSkorAspek > 0) {
                $clampedScore = min($skorUser, $maxSkorAspek);
                $r = $clampedScore / $maxSkorAspek;
            } else {
                $r = 0;
            }
            $w = $aspek->bobot / $totalBobotContext;
            $finalScore += $w * $r;
        }
        return $finalScore;
    }

    private function autoAssignKuis($id_trainee, $jumlahSoalPerAspek = 1)
    {
        $kategoriList = Penilaian::join(
            'aspeks',
            'penilaians.id_aspek',
            '=',
            'aspeks.id_aspek',
        )
            ->join(
                'kategori_penilaians',
                'aspeks.id_kategori_penilaian',
                '=',
                'kategori_penilaians.id_kategori_penilaian',
            )
            ->select(
                'aspeks.id_kategori_penilaian',
                'kategori_penilaians.nama_kategori',
                DB::raw(
                    'ROUND(AVG((penilaians.nilai / aspeks.nilai_maksimal) * 100), 2) as rataRataNilai',
                ),
            )
            ->where('penilaians.id_trainee', $id_trainee)
            ->where('aspeks.nilai_maksimal', '>', 0)
            ->groupBy(
                'aspeks.id_kategori_penilaian',
                'kategori_penilaians.nama_kategori',
            )
            ->orderBy('kategori_penilaians.nama_kategori')
            ->get();
        $tingkatKesulitan = ['mudah', 'sedang', 'sulit'];
        $scoreTerendah = $kategoriList->min('rataRataNilai') ?: 100;
        if ($scoreTerendah >= 90) {
            return 'Tidak ada kuis adaptif yang perlu ditugaskan.';
        } elseif ($scoreTerendah >= 80) {
            $tingkatKesulitan = ['sulit'];
        } elseif ($scoreTerendah >= 60) {
            $tingkatKesulitan = ['sedang', 'sulit'];
        }
        foreach ($tingkatKesulitan as $tingkat) {
            $existingAssignment = KuisAssignment::where(
                'id_trainee',
                $id_trainee,
            )
                ->where('tingkat_kesulitan', $tingkat)
                ->first();
            if ($existingAssignment) {
                continue;
            }
            $judulPaket = match ($tingkat) {
                'mudah' => 'Paket Soal Mudah',
                'sedang' => 'Paket Soal Sedang',
                'sulit' => 'Paket Soal Sulit',
                default => 'Paket Soal',
            };
            $assignment = KuisAssignment::create([
                'id_trainee' => $id_trainee,
                'tingkat_kesulitan' => $tingkat,
                'judul_paket' => $judulPaket,
                'total_skor' => 0,
                'status' => 'assigned',
                'id_user' => Auth::id(),
                'assigned_at' => now(),
            ]);
            foreach ($kategoriList as $kategori) {
                $rataRata = $kategori->rataRataNilai;
                $idKategori = $kategori->id_kategori_penilaian;

                if ($rataRata >= 90) {
                    continue;
                }
                $kuisList = Kuis::whereHas(
                    'aspek',
                    fn($q) => $q->where('id_kategori_penilaian', $idKategori),
                )
                    ->where('tingkat_kesulitan', $tingkat)
                    ->inRandomOrder()
                    ->take($jumlahSoalPerAspek)
                    ->get();
                foreach ($kuisList as $kuis) {
                    HasilKuis::create([
                        'id_assignment' => $assignment->id_assignment,
                        'id_kuis' => $kuis->id_kuis,
                        'jawaban_pengguna' => '',
                        'apakah_benar' => 0,
                    ]);
                }
            }
        }

        $jumlahAspekLemah = $kategoriList
            ->where('rataRataNilai', '<', 90)
            ->count();
        $totalSoal =
            $jumlahAspekLemah * $jumlahSoalPerAspek * count($tingkatKesulitan);

        return "Kuis ditugaskan: {$jumlahSoalPerAspek} soal per aspek lemah " .
            "({$totalSoal} total soal untuk " .
            count($tingkatKesulitan) .
            ' tingkat kesulitan)';
    }
}
