<?php

namespace App\Http\Controllers\Trainee;

use App\Http\Controllers\Controller;
use App\Models\JadwalAudisi;
use App\Models\Trainee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class BookingController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $trainee = Trainee::where('id_user', $user->id_user)->first();
        if(!$trainee) {
            return redirect('/')->with('error', 'Data Trainee tidak ditemukan. Silakan hubungi panitia.');
        }

        $jadwals = JadwalAudisi::whereColumn('slot_terisi', '<', 'slot_maksimal')
                    ->whereHas('periode', function ($q) {
                        $q->where('status', 'aktif');
                    })
                    ->with('periode')
                    ->orderBy('tanggal_audisi')
                    ->orderBy('waktu_mulai')
                    ->get();

        $bolehBatal = false;
        $sudahDinilai = false;
        
        if ($trainee->id_jadwal && $trainee->jadwalAudisi) {
            $jadwalMulai = Carbon::parse($trainee->jadwalAudisi->tanggal_audisi . ' ' . $trainee->jadwalAudisi->waktu_mulai);
            $batasBatal = $jadwalMulai->copy()->subDay();
            $bolehBatal = now()->lessThan($batasBatal);
            
            
            $sudahDinilai = $trainee->penilaians()->count() > 0;
        }

        return view('trainee.booking.index', compact('jadwals', 'trainee', 'bolehBatal', 'sudahDinilai'));
    }

    public function book(Request $request)
    {
        $request->validate([
            'id_jadwal' => 'required|exists:jadwal_audisis,id_jadwal'
        ]);

        $user = Auth::user();

        try {
            DB::beginTransaction();
            $trainee = Trainee::where('id_user', $user->id_user)->lockForUpdate()->first();


            if ($trainee->id_jadwal != null) {
                throw new \Exception('Anda sudah terdaftar di jadwal lain. Batalkan dulu jika ingin pindah.');
            }

            $jadwal = JadwalAudisi::where('id_jadwal', $request->id_jadwal)->lockForUpdate()->first();


            if ($jadwal->slot_terisi >= $jadwal->slot_maksimal) {
                throw new \Exception('Maaf, slot ini baru saja penuh! Silakan pilih slot lain.');
            }

            $jadwal->increment('slot_terisi');

            $trainee->update([
                'id_jadwal' => $jadwal->id_jadwal
            ]);

            DB::commit();
            return redirect()->back()->with('success', 'Berhasil! Jadwal audisi Anda telah tersimpan.');

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function cancel(Request $request)
    {
        $user = Auth::user();

        try {
            DB::beginTransaction();
            $trainee = Trainee::where('id_user', $user->id_user)->lockForUpdate()->first();

            if (!$trainee || $trainee->id_jadwal === null) {
                throw new \Exception('Anda belum memiliki jadwal yang bisa dibatalkan.');
            }

            $jadwal = JadwalAudisi::where('id_jadwal', $trainee->id_jadwal)->lockForUpdate()->first();

            if ($jadwal && $jadwal->slot_terisi > 0) {
                $jadwal->decrement('slot_terisi');
            }

            $trainee->update([
                'id_jadwal' => null,
            ]);

            DB::commit();
            return redirect()->back()->with('success', 'Jadwal audisi Anda telah dibatalkan.');

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}