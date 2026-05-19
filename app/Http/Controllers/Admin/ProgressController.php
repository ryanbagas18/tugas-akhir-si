<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Latihan;
use App\Models\Target;
use App\Models\Progress;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProgressController extends Controller
{
    public function index($id_target)
    {
        $target = Target::with(['latihan', 'materi'])->findOrFail($id_target);
        $existingProgress = Progress::where('id_target', $id_target)->orderBy('created_at', 'desc')->first();
        
        if ($existingProgress) {
            return redirect()->route('admin.progress.show', [$id_target, $existingProgress->id_progress]);
        } else {
            return redirect()->route('admin.progress.create', $id_target);
        }
    }

    public function create($id_target)
    {
        $target = Target::with(['latihan', 'materi'])->findOrFail($id_target);
        return view('admin.progress.create', compact('target'));
    }

    public function store(Request $request, $id_target)
    {
        $target = Target::findOrFail($id_target);

        $request->validate([
            'birama_start_realisasi' => 'required|integer|min:1',
            'birama_end_realisasi' => 'required|integer|min:1|gte:birama_start_realisasi',
            'catatan_pelatih' => 'nullable|string'
        ]);

        $calc = $this->hitungProgressDariBirama($target, (int) $request->birama_start_realisasi, (int) $request->birama_end_realisasi);

        Progress::create([
            'id_target' => $id_target,
            'id_user' => auth()->id(),
            'birama_start_realisasi' => $request->birama_start_realisasi,
            'birama_end_realisasi' => $request->birama_end_realisasi,
            'progress_persentase' => $calc['progress_persentase'],
            'catatan_pelatih' => $request->catatan_pelatih
        ]);

        return redirect()->route('admin.progress.index', $id_target)
            ->with('success', 'Progres berhasil ditambahkan');
    }

    public function edit($id_target, $id_progress)
    {
        $target = Target::with(['latihan', 'materi'])->findOrFail($id_target);
        $progress = Progress::with(['user'])->findOrFail($id_progress);
        
        return view('admin.progress.edit', compact('target', 'progress'));
    }

    public function update(Request $request, $id_target, $id_progress)
    {
        $target = Target::findOrFail($id_target);
        $progress = Progress::findOrFail($id_progress);

        $request->validate([
            'birama_start_realisasi' => 'required|integer|min:1',
            'birama_end_realisasi' => 'required|integer|min:1|gte:birama_start_realisasi',
            'catatan_pelatih' => 'nullable|string'
        ]);

        $calc = $this->hitungProgressDariBirama($target, (int) $request->birama_start_realisasi, (int) $request->birama_end_realisasi);
        
        $progress->update([
            'birama_start_realisasi' => $request->birama_start_realisasi,
            'birama_end_realisasi' => $request->birama_end_realisasi,
            'progress_persentase' => $calc['progress_persentase'],
            'catatan_pelatih' => $request->catatan_pelatih,
            'id_user' => auth()->id()
        ]);

        return redirect()->route('admin.progress.show', [$id_target, $id_progress])
            ->with('success', 'Progress berhasil diperbarui');
    }

    public function show($id_target, $id_progress)
    {
        $target = Target::with(['latihan', 'materi'])->findOrFail($id_target);
        $progress = Progress::with(['user'])->findOrFail($id_progress);
        
        return view('admin.progress.show', compact('target', 'progress'));
    }

    public function destroy($id_target, $id_progress)
    {
        try {
            DB::beginTransaction();
            
            $progress = Progress::findOrFail($id_progress);
            
            $progress->delete();
            
            DB::commit();
            
            return redirect()->route('admin.progress.create', $id_target)
                ->with('success', 'Progress berhasil dihapus. Silakan tambahkan progress baru.');
                
        } catch (\Exception $e) {
            DB::rollBack();
            
            return back()->with('error', 'Gagal menghapus progress: ' . $e->getMessage());
        }
    }


    private function hitungProgressDariBirama(Target $target, int $startRealisasi, int $endRealisasi): array
    {
        $startTarget = (int) $target->birama_start_target;
        $endTarget = (int) $target->birama_end_target;

        $panjangTarget = max(0, ($endTarget - $startTarget + 1));

        $overlapStart = max($startTarget, $startRealisasi);
        $overlapEnd = min($endTarget, $endRealisasi);
        
        $overlap = max(0, ($overlapEnd - $overlapStart + 1));

        $persen = $panjangTarget > 0 ? round(($overlap / $panjangTarget) * 100, 2) : 0;

        return [
            'progress_persentase' => $persen,
        ];
    }

}