<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JadwalAudisi;
use App\Models\Periode;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Trainee;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon; 

class JadwalController extends Controller
{
    public function index()
    {
        return redirect()->route('admin.periode.index');
    }

    public function create(Request $request)
    {
        $periode = Periode::findOrFail($request->id_periode);
        
        return view('admin.jadwal.create', compact('periode'));
    }

    public function show($id)
    {
        $jadwal = JadwalAudisi::with(['periode', 'trainees.user.pendaftaran'])->findOrFail($id);
        
        $jumlahTrainee = $jadwal->trainees->count();
        $slotMaksimal = $jadwal->slot_maksimal;
        $slotKosong = max($slotMaksimal - $jumlahTrainee, 0);

        return view('admin.jadwal.show', compact('jadwal', 'jumlahTrainee', 'slotKosong'));
    }

    public function edit($id)
    {
        $jadwal = JadwalAudisi::findOrFail($id);
        
        $periodes = Periode::where('jenis_periode', 'audisi')
            ->where('status', 'aktif')
            ->get();

        return view('admin.jadwal.edit', compact('jadwal', 'periodes'));
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                'id_periode'    => 'required|exists:periodes,id_periode',
                'tanggal_audisi' => 'required|date|after_or_equal:today', 
                'waktu_mulai'   => 'required',
                'waktu_selesai' => 'required|after:waktu_mulai',
                'slot_maksimal' => 'required|numeric|min:1',
                'lokasi'        => 'required|string'
            ], [
                'tanggal_audisi.after_or_equal' => 'Tanggal Audisi tidak boleh tanggal lampau (Backdate).',
            ]);
            
            $periode = Periode::findOrFail($request->id_periode);
            $tanggalJadwal = Carbon::parse($request->tanggal_audisi);
            
            if ($tanggalJadwal->lt($periode->tanggal_mulai) || $tanggalJadwal->gt($periode->tanggal_selesai)) {
                return redirect()->back()->with('error', 
                    "GAGAL MEMBUAT JADWAL BARU! Tanggal audisi ({$request->tanggal_audisi}) berada di luar range periode audisi yang dipilih. " .
                    "Periode '{$periode->nama_periode}' berlaku dari {$periode->tanggal_mulai} hingga {$periode->tanggal_selesai}."
                )->withInput();
            }

            JadwalAudisi::create([
                'id_periode'    => $request->id_periode,
                'tanggal_audisi' => $request->tanggal_audisi,
                'waktu_mulai'   => $request->waktu_mulai,
                'waktu_selesai' => $request->waktu_selesai,
                'slot_maksimal' => $request->slot_maksimal,
                'slot_terisi'   => 0,
                'lokasi'        => $request->lokasi,
                'id_user'       => Auth::id() 
            ]);

            return redirect()->route('admin.periode.index')->with('success', 'Slot Jadwal dibuat.');

        } 
        
        catch (\Illuminate\Validation\ValidationException $e) 
        {   
            return redirect()->back()
                ->withErrors($e->validator)
                ->withInput();
        } 
        
        catch (\Exception $e)
        {
            return redirect()->back()
                ->with('error', 'Gagal membuat jadwal: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function update(Request $request, $id)
    {
        $jadwal = JadwalAudisi::findOrFail($id);

        $request->validate([
            'id_periode'    => 'required|exists:periodes,id_periode',
            'tanggal_audisi' => 'required|date',
            'waktu_mulai'   => 'required',
            'waktu_selesai' => 'required|after:waktu_mulai',
            'slot_maksimal' => 'required|numeric|min:1',
            'lokasi'        => 'required|string'
        ], [
            'tanggal_audisi.date' => 'Format tanggal tidak valid.',
        ]);
        
        if ($request->slot_maksimal < $jadwal->slot_terisi) {
            return redirect()->back()->with('error', 'Gagal memperbarui! Slot maksimal tidak boleh lebih kecil dari jumlah peserta terisi saat ini (' . $jadwal->slot_terisi . ').');
        }

        $jadwal->update([
            'id_periode'    => $request->id_periode,
            'tanggal_audisi' => $request->tanggal_audisi,
            'waktu_mulai'   => $request->waktu_mulai,
            'waktu_selesai' => $request->waktu_selesai,
            'slot_maksimal' => $request->slot_maksimal,
            'lokasi'        => $request->lokasi,
        ]);

        return redirect()->route('admin.periode.index')->with('success', 'Jadwal berhasil diperbarui.');
    }

    public function destroy($id)
    {
        try {
            $jadwal = JadwalAudisi::findOrFail($id); 

            if ($jadwal->slot_terisi > 0) {
                return redirect()->back()->with('error', 'Gagal menghapus jadwal! Slot ini sudah terisi oleh ' . $jadwal->slot_terisi . ' peserta. Harap pindahkan peserta terlebih dahulu.');
            }

            $jadwal->delete();
            return redirect()->route('admin.periode.index')->with('success', 'Slot Jadwal Audisi berhasil dihapus.');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan saat menghapus jadwal.');
        }
    }

    public function removeTrainee($id_jadwal, $id_trainee)
    {
        $jadwal = JadwalAudisi::findOrFail($id_jadwal);
        $trainee = Trainee::findOrFail($id_trainee);
        
        if ($trainee->id_jadwal != $id_jadwal) {
            return redirect()->back()->with('error', 'Trainee tidak terdaftar di jadwal ini.');
        }

        try {
            DB::beginTransaction();
            
            $trainee->update(['id_jadwal' => null]);

            if ($jadwal->slot_terisi > 0) {
                $jadwal->decrement('slot_terisi');
            }

            DB::commit();
            return redirect()->back()->with('success', 'Trainee berhasil dihapus dari slot. Trainee harus memilih jadwal ulang.');

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}