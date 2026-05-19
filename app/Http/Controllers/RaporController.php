<?php

namespace App\Http\Controllers;

use App\Models\HasilKuis;
use App\Models\KuisAssignment;
use App\Models\Penilaian;
use App\Models\Presensi;
use App\Models\Trainee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RaporController extends Controller
{
    
    private function getPeranUser(): string
    {
        return (string) (optional(Auth::user()->userRole)->peran ?? '');
    }

    private function getTraineeData(): ?Trainee
    {
        $user = Auth::user();
        $userId = $user->id_user ?? $user->id;
        return Trainee::with(['user.pendaftaran', 'klasifikasi', 'jadwalAudisi.periode'])
            ->where('id_user', $userId)
            ->first();
    }

    public function index()
    {
        $trainee = $this->getTraineeData();
        if (!$trainee) abort(404, 'Data trainee tidak ditemukan.');
        
        return $this->show($trainee->id_trainee);
    }

    public function list()
    {
        if ($this->getPeranUser() === 'trainee') {
            return redirect()->route('rapor.index');
        }

        $trainees = Trainee::with(['user.pendaftaran', 'klasifikasi', 'jadwalAudisi.periode'])
            ->orderBy('id_trainee', 'desc')
            ->paginate(15);

        return view('rapor.list', compact('trainees'));
    }

    public function show($id_trainee)
    {
        $trainee = Trainee::with(['user.pendaftaran', 'klasifikasi', 'jadwalAudisi.periode'])
            ->findOrFail($id_trainee);

        if ($this->getPeranUser() === 'trainee') {
            $self = $this->getTraineeData();
            if (!$self || (int)$self->id_trainee !== (int)$id_trainee) {
                abort(403, 'Akses ditolak.');
            }
        }

        $penilaianRaw = Penilaian::with('aspek')
            ->where('id_trainee', $trainee->id_trainee)
            ->orderBy('created_at', 'desc')
            ->get()
            ->unique('id_aspek')
            ->values();

        $daftarNilai = [];
        foreach ($penilaianRaw as $data) {
            if (!$data->aspek) continue;
            $maxSkor = (float)($data->aspek->nilai_maksimal ?? 0);
            $skor = (float)($data->nilai ?? 0);
            $persen = $maxSkor > 0 ? round(($skor / $maxSkor) * 100) : 0; 

            $daftarNilai[] = [
                'aspek'   => $data->aspek->nama_aspek ?? '-',
                'skor'    => $skor,
                'max'     => $maxSkor,
                'persen'  => $persen,
                'catatan' => $data->catatan,
            ];
        }

        $idT = $trainee->id_trainee;
        $statistik = [
            'nilai_akhir' => $trainee->nilai_akhir,
            'status_trainee' => $trainee->status,
            'presensi'    => [
                'total' => Presensi::where('id_trainee', $idT)->count(),
                'hadir' => Presensi::where('id_trainee', $idT)->where('status_kehadiran', 'hadir')->count()
            ],
            'tugas_kuis'  => [
                'total' => KuisAssignment::where('id_trainee', $idT)->count(),
                'selesai' => KuisAssignment::where('id_trainee', $idT)->where('status', 'completed')->count()
            ],
            'sudah_konser' => Presensi::where('id_trainee', $idT)
                ->whereHas('latihan', function($q) {
                    $q->where('jenis_sesi', 'konser');
                })->where('status_kehadiran', 'hadir')->exists(),
                
            'sudah_camp' => Presensi::where('id_trainee', $idT)
                ->whereHas('latihan', function($q) {
                    $q->where('jenis_sesi', 'camp');
                })->where('status_kehadiran', 'hadir')->exists(),
        ];

        $riwayatKuis = HasilKuis::with(['kuis.aspek', 'assignment.trainee'])
            ->whereHas('assignment', function($query) use ($idT) {
            })
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        $kuisAssignments = KuisAssignment::with(['kuis', 'hasilKuis'])
            ->where('id_trainee', $idT)
            ->orderBy('completed_at', 'desc')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        $aspekTerendah = null;
        $aspekBerbobot = array_filter($daftarNilai, fn($item) => $item['max'] > 0);

        if (!empty($aspekBerbobot)) {
            usort($aspekBerbobot, fn($a, $b) => $a['persen'] <=> $b['persen']);
            $kandidatTerendah = array_values($aspekBerbobot)[0];

            if ($kandidatTerendah['persen'] < 100) {
                $aspekTerendah = $kandidatTerendah;
            }
        }

        return view('rapor.show', compact('trainee', 'statistik', 'daftarNilai', 'aspekTerendah', 'riwayatKuis', 'kuisAssignments'));
    }
}