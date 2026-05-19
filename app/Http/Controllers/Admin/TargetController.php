<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Latihan;
use App\Models\Target;
use App\Models\Materi;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TargetController extends Controller
{
    public function index($id_sesi)
    {
        $latihan = Latihan::with(['targets.materi'])->findOrFail($id_sesi);

        return view('admin.target.index', [
            'title' => 'Daftar Target',
            'latihan' => $latihan,
            'targets' => $latihan->targets()->with('materi')->orderBy('urutan')->get(),
        ]);
    }

    public function create($id_sesi)
    {
        $latihan = Latihan::findOrFail($id_sesi);
        $materis = Materi::orderBy('judul_lagu')->get();

        return view('admin.target.create', [
            'title' => 'Tambah Target',
            'latihan' => $latihan,
            'materis' => $materis,
        ]);
    }

    public function store(Request $request, $id_sesi)
    {
        $latihan = Latihan::findOrFail($id_sesi);

        $validated = $request->validate([
            'id_materi' => 'required|exists:materis,id_materi',
            'kategori_target' => 'required|in:intonasi,diksi,ritmik,dinamika,makna_lagu',
            'birama_start_target' => 'required|integer|min:1',
            'birama_end_target' => 'required|integer|min:1|gte:birama_start_target',
            'deskripsi_target' => 'nullable|string|max:255',
            'urutan' => [
                'required',
                'integer',
                'min:1',
                Rule::unique('targets')->where(function ($query) use ($id_sesi) {
                    return $query->where('id_sesi', $id_sesi);
                })->ignore($request->id),
                function ($attribute, $value, $fail) {
                    return 'Kombinasi sesi, materi, kategori target, dan rentang birama sudah ada.';
                }
            ],
        ]);

        $validated['id_sesi'] = $latihan->id_sesi;
        $validated['id_user'] = auth()->id() ?? 1;

        Target::create($validated);

        return redirect()->route('admin.target.index', $latihan->id_sesi)
            ->with('success', 'Target berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $target = Target::with(['latihan', 'materi'])->findOrFail($id);
        $materis = Materi::orderBy('judul_lagu')->get();

        return view('admin.target.edit', [
            'title' => 'Edit Target',
            'target' => $target,
            'latihan' => $target->latihan,
            'materis' => $materis,
        ]);
    }

    public function update(Request $request, $id)
    {
        $target = Target::with('latihan')->findOrFail($id);

        $validated = $request->validate([
            'id_materi' => 'required|exists:materis,id_materi',
            'kategori_target' => 'required|in:intonasi,diksi,ritmik,dinamika,makna_lagu',
            'birama_start_target' => 'required|integer|min:1',
            'birama_end_target' => 'required|integer|min:1|gte:birama_start_target',
            'deskripsi_target' => 'nullable|string|max:255',
            'urutan' => 'nullable|integer|min:1',
        ]);

        $target->update($validated);

        return redirect()->route('admin.target.index', $target->id_sesi)
            ->with('success', 'Target berhasil diperbarui.');
    }

    public function destroy($id)
    {
        try {
            $target = Target::findOrFail($id);
            
            if ($target->progresses()->count() > 0) {
                return back()->with('error', 'Target tidak bisa dihapus karena sudah ada progress yang diinput. Silahkan hapus progress terlebih dahulu mulai dari yang paling kecil.');
            }

            $target->delete();

            return back()->with('success', 'Target berhasil dihapus.');

        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menghapus target: ' . $e->getMessage());
        }
    }

    public function getMateriDetail($id)
    {
        try {
            $materi = Materi::findOrFail($id);
            
            return response()->json([
                'success' => true,
                'data' => [
                    'total_bars'    => $materi->total_bars, 
                    'total_halaman' => $materi->total_halaman
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false], 500);
        }
    }
}