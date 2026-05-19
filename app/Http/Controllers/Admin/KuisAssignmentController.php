<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KuisAssignment;
use App\Models\Trainee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KuisAssignmentController extends Controller
{
    public function index()
    {
        $assignments = KuisAssignment::with([
            'trainee.user',
            'kuis.aspek.kategori',
        ])
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        $nilaiPerTrainee = DB::table('penilaians')
            ->join('aspeks', 'penilaians.id_aspek', '=', 'aspeks.id_aspek')
            ->join(
                'kategori_penilaians',
                'aspeks.id_kategori_penilaian',
                '=',
                'kategori_penilaians.id_kategori_penilaian',
            )
            ->select(
                'penilaians.id_trainee',
                'kategori_penilaians.nama_kategori',
                DB::raw(
                    'ROUND(AVG((penilaians.nilai / aspeks.nilai_maksimal) * 100), 2) as rata_rata',
                ),
            )
            ->where('aspeks.nilai_maksimal', '>', 0)
            ->groupBy(
                'penilaians.id_trainee',
                'kategori_penilaians.nama_kategori',
            )
            ->get()
            ->groupBy('id_trainee');

        $totalAssignments = $assignments->total();
        $totalTrainee = $nilaiPerTrainee->count();

        return view(
            'admin.kuis-assignments.index',
            compact(
                'assignments',
                'nilaiPerTrainee',
                'totalAssignments',
                'totalTrainee',
            ),
        );
    }

    public function cancel($id)
    {
        try {
            DB::beginTransaction();

            $assignment = KuisAssignment::findOrFail($id);

            if ($assignment->status !== 'assigned') {
                return back()->with(
                    'error',
                    'Hanya dapat membatalkan penugasan yang masih belum dikerjakan.',
                );
            }

            $assignment->delete();
            DB::commit();

            return back()->with(
                'success',
                'Penugasan kuis berhasil dibatalkan.',
            );
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with(
                'error',
                'Gagal membatalkan penugasan: ' . $e->getMessage(),
            );
        }
    }

    public function destroy($id)
    {
        try {
            DB::beginTransaction();

            $assignment = KuisAssignment::findOrFail($id);

            if ($assignment->status === 'pending') {
                return back()->with(
                    'error',
                    'Gunakan tombol "Batalkan" untuk penugasan yang masih pending.',
                );
            }

            $assignment->delete();
            DB::commit();

            return back()->with('success', 'Data penugasan berhasil dihapus.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with(
                'error',
                'Gagal menghapus penugasan: ' . $e->getMessage(),
            );
        }
    }

    public function ranking()
    {
        $trainees = Trainee::with('user')
            ->whereNotNull('nilai_kuis')
            ->orderBy('nilai_kuis', 'desc')
            ->get();

        $groupedByVoiceType = $trainees->groupBy('jenis_suara');

        $rankings = [];
        foreach ($groupedByVoiceType as $voiceType => $traineeGroup) {
            $rankings[$voiceType] = [];
            $currentRank = 1;
            
            foreach ($traineeGroup as $index => $trainee) {
                if ($index > 0 && $trainee->nilai_kuis != $traineeGroup[$index - 1]->nilai_kuis) {
                    $currentRank = $index + 1;
                }
                
                $rankings[$voiceType][] = [
                    'rank' => $currentRank,
                    'trainee' => $trainee,
                    'nilai_kuis' => $trainee->nilai_kuis,
                    'quiz_progress' => $this->getQuizProgress($trainee)
                ];
            }
        }
        ksort($rankings);

        return view('admin.kuis-assignments.ranking', compact('rankings', 'groupedByVoiceType'));
    }

    private function getQuizProgress($trainee)
    {
        $assignments = KuisAssignment::where('id_trainee', $trainee->id_trainee)->get();
        
        if ($assignments->isEmpty()) {
            return '0 / 0 Paket';
        }
        
        $completedCount = $assignments->where('status', 'completed')->count();
        $totalCount = $assignments->count();
        
        if ($completedCount === $totalCount) {
            return $totalCount . ' / ' . $totalCount . ' Selesai';
        } else {
            return $completedCount . ' / ' . $totalCount . ' Paket';
        }
    }
}
