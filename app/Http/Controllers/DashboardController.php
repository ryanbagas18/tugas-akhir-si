<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\Pendaftaran;
use App\Models\Trainee;
use App\Models\JadwalAudisi;
use App\Models\Anggota;
use App\Models\Latihan;
use App\Models\Presensi;
use Illuminate\Support\Facades\DB;
use App\Models\Materi;
use App\Models\Periode;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $peran = optional($user->userRole)->peran ?? '';
        $userId = $user->id_user;

        $stats = [
            'total_pendaftar' => 0,
            'trainee_aktif' => 0,
            'trainee_lulus' => 0,
            'jadwal_audisi_aktif' => 0,
            'total_anggota' => 0,
            'total_presensi' => 0,
            'latihan_akan_datang' => 0,
            'status' => '-',
            'nilai' => '-',
            'jadwal' => null,
        ];

        $extra = [
            'periode_aktif' => null,
            'count_belum_jadwal' => 0,
            'count_menunggu_nilai' => 0,
            'count_selesai_dinilai' => 0,
            'latihan_terakhir' => null,
            'hadir_terakhir' => 0,
            'trainee_data' => null,
        ];

        if (in_array($peran, ['admin', 'divisi_pelatihan'])) {
            $stats['total_pendaftar'] = Pendaftaran::count();
            $stats['trainee_aktif'] = Trainee::where(
                'status',
                'aktif',
            )->count();
            $stats['trainee_lulus'] = Trainee::where(
                'status',
                'lulus',
            )->count();
            $stats['jadwal_audisi_aktif'] = JadwalAudisi::whereDate(
                'tanggal_audisi',
                '>=',
                now(),
            )->count();

            $extra['periode_aktif'] = Periode::where('jenis_periode', 'audisi')
                ->where('status', 'aktif')
                ->first();

            $extra['count_belum_jadwal'] = Trainee::where('status', 'aktif')
                ->whereNull('id_jadwal')
                ->count();
            $extra['count_menunggu_nilai'] = Trainee::where('status', 'aktif')
                ->whereNotNull('id_jadwal')
                ->whereNull('nilai_akhir')
                ->count();
            $extra['count_selesai_dinilai'] = Trainee::whereNotNull(
                'nilai_akhir',
            )->count();
        } elseif ($peran === 'divisi_keanggotaan') {
            $stats['total_anggota'] = Anggota::count();
            $stats['total_presensi'] = Presensi::count();
            $stats['latihan_akan_datang'] = Latihan::whereDate(
                'tanggal_sesi',
                '>=',
                now(),
            )->count();

            $extra['latihan_terakhir'] = Latihan::whereDate(
                'tanggal_sesi',
                '<',
                now(),
            )
                ->orderBy('tanggal_sesi', 'desc')
                ->first();
            if ($extra['latihan_terakhir']) {
                $extra['hadir_terakhir'] = Presensi::where(
                    'id_sesi',
                    $extra['latihan_terakhir']->id_sesi,
                )
                    ->where('status_kehadiran', 'hadir')
                    ->count();
            }
        } elseif ($peran === 'pelatih') {
            $stats['trainee_aktif'] = Trainee::where(
                'status',
                'aktif',
            )->count();
            $stats['total_presensi'] = Presensi::count();
            $stats['latihan_akan_datang'] = Latihan::whereDate(
                'tanggal_sesi',
                '>=',
                now(),
            )->count();

            $extra['latihan_terakhir'] = Latihan::whereDate(
                'tanggal_sesi',
                '<',
                now(),
            )
                ->orderBy('tanggal_sesi', 'desc')
                ->first();
            $extra['latihan_berikutnya'] = Latihan::whereDate(
                'tanggal_sesi',
                '>=',
                now(),
            )
                ->orderBy('tanggal_sesi', 'asc')
                ->first();

            if ($extra['latihan_terakhir']) {
                $extra['hadir_terakhir'] = Presensi::where(
                    'id_sesi',
                    $extra['latihan_terakhir']->id_sesi,
                )
                    ->where('status_kehadiran', 'hadir')
                    ->count();
                $extra['total_trainee_terakhir'] = Trainee::where(
                    'status',
                    'aktif',
                )->count();
            }

            $extra['trainee_sudah_latihan'] = Trainee::where('status', 'aktif')
                ->whereHas('presensis')
                ->count();
            $extra['trainee_belum_latihan'] = Trainee::where('status', 'aktif')
                ->whereDoesntHave('presensis')
                ->count();
        } elseif ($peran === 'trainee') {
            $trainee = Trainee::with('jadwalAudisi')
                ->where('id_user', $userId)
                ->first();
            $extra['trainee_data'] = $trainee;
            if ($trainee) {
                $stats['status'] = $trainee->status;
                $stats['nilai'] = $trainee->nilai_akhir;
                $stats['jadwal'] = $trainee->jadwalAudisi;
                $stats['total_presensi'] = Presensi::where(
                    'id_trainee',
                    $trainee->id_trainee,
                )->count();
            }
        }

        return view(
            'dashboard.index',
            compact('user', 'peran', 'stats', 'extra'),
        );
    }

    public function profil()
    {
        $user = Auth::user();

        return view('profil.index', compact('user'));
    }

    public function updatePassword(Request $request)
    {
        $request->validate(
            [
                'current_password' => 'required',
                'password' => 'required|min:6|confirmed',
            ],
            [
                'current_password.required' => 'Password saat ini harus diisi',
                'password.required' => 'Password baru harus diisi',
                'password.min' => 'Password baru minimal 6 karakter',
                'password.confirmed' => 'Konfirmasi password tidak cocok',
            ],
        );

        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->with('error', 'Password saat ini tidak cocok!');
        }

        DB::table('users')
            ->where('id_user', $user->id_user)
            ->update(['password' => Hash::make($request->password)]);

        return back()->with('success', 'Password berhasil diperbarui!');
    }
}
