<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Latihan;
use Illuminate\Support\Facades\Auth;

class PelatihController extends Controller
{
    public function updateKehadiran(Request $request, $id)
    {
        try {
            $latihan = Latihan::find($id);
            
            if (!$latihan) {
                return redirect()
                    ->route('dashboard')
                    ->with('error', 'Agenda latihan tidak ditemukan.');
            }

            $kehadiranPelatih = $request->has('kehadiran_pelatih');

            $latihan->update([
                'kehadiran_pelatih' => $kehadiranPelatih,
                'id_user' => Auth::id() 
            ]);

            return redirect()
                ->route('dashboard')
                ->with('success', 'Kehadiran berhasil diperbarui.');

        } catch (\Exception $e) {
            
            return redirect()
                ->route('dashboard')
                ->with('error', 'Gagal memperbarui kehadiran: ' . $e->getMessage());
        }
    }

    public function konfirmasiKehadiran(Request $request)
    {
        try {
            $validated = $request->validate([
                'latihan_ids' => 'required|array|min:1',
                'latihan_ids.*' => 'exists:latihans,id_sesi',
                'kesediaan' => 'array',
                'kesediaan.*' => 'exists:latihans,id_sesi'
            ], [
                'latihan_ids.required' => 'Pilih minimal satu agenda latihan.',
                'latihan_ids.min' => 'Pilih minimal satu agenda latihan.',
                'latihan_ids.*.exists' => 'Agenda latihan tidak ditemukan.',
                'kesediaan.*.exists' => 'Agenda latihan tidak valid.'
            ]);

            $userId = Auth::id();
            $selectedLatihanIds = $request->latihan_ids;
            $kesediaanIds = $request->kesediaan ?? [];

            foreach ($selectedLatihanIds as $latihanId) {
                $latihan = Latihan::find($latihanId);
                
                if ($latihan) {
                    $isBersedia = in_array($latihanId, $kesediaanIds);
                    
                    $latihan->update([
                        'kehadiran_pelatih' => $isBersedia,
                        'id_user' => $userId
                    ]);
                }
            }

            return redirect()
                ->route('dashboard')
                ->with('success', 'Konfirmasi kehadiran berhasil disimpan untuk ' . count($selectedLatihanIds) . ' agenda latihan.');

        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()
                ->route('dashboard')
                ->withErrors($e->errors())
                ->withInput();
        } catch (\Exception $e) {
            
            return redirect()
                ->route('dashboard')
                ->with('error', 'Gagal mengkonfirmasi kehadiran: ' . $e->getMessage())
                ->withInput();
        }
    }


    public function getAgendaLatihan()
    {
        try {
            $agendaLatihan = Latihan::with(['presensis' => function($query) {
                    $query->where('status_kehadiran', 'hadir');
                }])
                ->orderBy('tanggal_sesi', 'asc')
                ->get();

            return response()->json([
                'success' => true,
                'data' => $agendaLatihan->map(function($latihan) {
                    return [
                        'id_sesi' => $latihan->id_sesi,
                        'nama_latihan' => $latihan->nama_latihan ?? $latihan->nama_sesi,
                        'tanggal_sesi' => $latihan->tanggal_sesi,
                        'hari' => \Carbon\Carbon::parse($latihan->tanggal_sesi)->format('l'),
                        'tanggal' => \Carbon\Carbon::parse($latihan->tanggal_sesi)->format('d F Y'),
                        'waktu' => \Carbon\Carbon::parse($latihan->tanggal_sesi)->format('H:i'),
                        'kehadiran_pelatih' => $latihan->kehadiran_pelatih ?? false,
                        'jumlah_hadir' => $latihan->presensis->count()
                    ];
                })
            ]);
        } catch (\Exception $e) {
            
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil agenda latihan: ' . $e->getMessage()
            ], 500);
        }
    }
}
