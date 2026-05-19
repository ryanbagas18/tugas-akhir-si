<?php

namespace App\Http\Controllers\Trainee;

use App\Http\Controllers\Controller;
use App\Models\HasilKuis;
use App\Models\Kuis;
use App\Models\KuisAssignment;
use App\Models\Trainee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KuisController extends Controller
{
    private function currentTrainee(): Trainee
    {
        $user = Auth::user();
        $userId = $user->id_user ?? $user->id;
        $trainee = Trainee::where('id_user', $userId)->first();
        if (!$trainee) {
            abort(404, 'Data trainee tidak ditemukan.');
        }
        return $trainee;
    }

    public function index()
    {
        $trainee = $this->currentTrainee();

        $assignments = KuisAssignment::with(['hasilKuis.kuis.aspek'])
            ->where('id_trainee', $trainee->id_trainee)
            ->orderByRaw("FIELD(status, 'assigned', 'completed')")
            ->orderBy('assigned_at', 'desc')
            ->get();

        return view('trainee.kuis.index', compact('trainee', 'assignments'));
    }

    public function show($id_assignment)
    {
        $trainee = $this->currentTrainee();

        $assignment = KuisAssignment::with(['hasilKuis.kuis'])
            ->where('id_assignment', $id_assignment)
            ->where('id_trainee', $trainee->id_trainee)
            ->firstOrFail();

        $kuis = $assignment->hasilKuis->map(function ($hasil) {
            return [
                'id_kuis' => $hasil->id_kuis,
                'pertanyaan' => $hasil->kuis->konten_kuis ?? '',
                'tipe_lampiran' => $hasil->kuis->tipe_lampiran ?? null,
                'lampiran_path' => $hasil->kuis->lampiran_path ?? null,
                'opsi_jawaban' => $hasil->kuis->opsi_jawaban ?? [],
                'jawaban_pengguna' => $hasil->jawaban_pengguna ?? '',
            ];
        });

        return view(
            'trainee.kuis.show',
            compact('trainee', 'assignment', 'kuis'),
        );
    }

    public function submit(Request $request, $id_assignment)
    {
        $trainee = $this->currentTrainee();

        $assignment = KuisAssignment::with(['hasilKuis.kuis'])
            ->where('id_assignment', $id_assignment)
            ->where('id_trainee', $trainee->id_trainee)
            ->firstOrFail();

        $request->validate([
            'jawaban' => 'required|array',
            'jawaban.*' => 'nullable|string|max:255',
        ]);

        $totalBenar = 0;
        $totalSoal = 0;

        foreach ($request->jawaban as $kuisId => $jawabanUser) {
            $hasil = $assignment->hasilKuis->where('id_kuis', $kuisId)->first();

            if (!$hasil) {
                continue;
            }

            $kuis = $hasil->kuis;
            $jawaban = trim($jawabanUser);
            $kunci = trim((string) $kuis->jawaban_benar);
            $benar = $jawaban === $kunci;

            $hasil->update([
                'jawaban_pengguna' => $jawaban,
                'apakah_benar' => $benar ? 1 : 0,
            ]);

            if ($benar) {
                $totalBenar++;
            }
            $totalSoal++;
        }

        $persentase =
            $totalSoal > 0 ? round(($totalBenar / $totalSoal) * 100, 2) : 0;

        $assignment->update([
            'total_skor' => $persentase,
            'status' => 'completed',
            'completed_at' => now(),
        ]);
        $this->updateNilaiKuis($trainee->id_trainee);
        $this->prosesKelanjutanKuis($trainee->id_trainee, $assignment);

        return redirect()
            ->route('trainee.kuis.index')
            ->with('success', 'Jawaban berhasil disimpan.');
    }

    private function prosesKelanjutanKuis($id_trainee, $completedAssignment)
    {
        try {
            $firstQuiz = $completedAssignment->hasilKuis->first();
            if (!$firstQuiz) {
                return;
            }

            $kategoriId =
                $firstQuiz->kuis->aspek->id_kategori_penilaian ?? null;
            $currentDifficulty = $completedAssignment->tingkat_kesulitan;

            if (!$kategoriId) {
                return;
            }
            $nextDifficulty = $this->tentukanTingkatKesulitanBerikutnya(
                $currentDifficulty,
            );

            if ($nextDifficulty === null) {
                return;
            }
            $existingNext = KuisAssignment::where('id_trainee', $id_trainee)
                ->where('tingkat_kesulitan', $nextDifficulty)
                ->whereHas('hasilKuis.kuis.aspek', function ($query) use (
                    $kategoriId,
                ) {
                    $query->where('id_kategori_penilaian', $kategoriId);
                })
                ->where('status', 'assigned')
                ->exists();

            if ($existingNext) {
                return;
            }

            $nextKuisList = Kuis::whereHas('aspek', function ($query) use (
                $kategoriId,
            ) {
                $query->where('id_kategori_penilaian', $kategoriId);
            })
                ->where('tingkat_kesulitan', $nextDifficulty)
                ->get();

            if ($nextKuisList->isEmpty()) {
                return;
            }

            $judulPaket = $this->generateJudulPaket($nextDifficulty);

            $newAssignment = KuisAssignment::create([
                'id_trainee' => $id_trainee,
                'tingkat_kesulitan' => $nextDifficulty,
                'judul_paket' => $judulPaket,
                'total_skor' => 0,
                'status' => 'assigned',
                'id_user' => Auth::id(),
                'assigned_at' => now(),
            ]);

            foreach ($nextKuisList as $kuis) {
                HasilKuis::create([
                    'id_assignment' => $newAssignment->id_assignment,
                    'id_kuis' => $kuis->id_kuis,
                    'jawaban_pengguna' => '',
                    'apakah_benar' => 0,
                ]);
            }
        } catch (\Exception $e) {
        }
    }

    private function generateJudulPaket($difficulty): string
    {
        return match ($difficulty) {
            'mudah' => 'Paket Soal Mudah',
            'sedang' => 'Paket Soal Sedang',
            'sulit' => 'Paket Soal Sulit',
            default => 'Paket Soal',
        };
    }

    private function tentukanTingkatKesulitanBerikutnya($currentDifficulty)
    {
        $progressionMap = [
            'mudah' => 'sedang',
            'sedang' => 'sulit',
            'sulit' => null,
        ];

        return $progressionMap[$currentDifficulty] ?? null;
    }

    private function updateNilaiKuis($id_trainee)
    {
        $allAssignments = KuisAssignment::where(
            'id_trainee',
            $id_trainee,
        )->get();
        $totalSkor = $allAssignments->sum('total_skor');
        $jumlahDitugaskan = $allAssignments->count();
        $nilaiAkhir =
            $jumlahDitugaskan > 0 ? $totalSkor / $jumlahDitugaskan : 0;
        Trainee::where('id_trainee', $id_trainee)->update([
            'nilai_kuis' => round($nilaiAkhir, 2),
        ]);
    }
}
