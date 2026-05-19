<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Aspek;
use App\Models\Kuis;
use App\Models\KuisAssignment;
use App\Models\Trainee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class KuisController extends Controller
{
    private function processOpsiJawaban(Request $request)
    {
        $opsiArray = $request->input('opsi');
        $filteredOptions = array_filter($opsiArray, function ($option) {
            return !empty(trim($option));
        });
        
        $filteredOptions = array_values($filteredOptions);
        
        $minOptions = 2;
        if (count($filteredOptions) < $minOptions) {
            throw ValidationException::withMessages([
                'opsi' => "Minimal {$minOptions} pilihan jawaban.",
            ]);
        }
        
        return $filteredOptions;
    }
    public function index()
    {
        $kuis = Kuis::with(['aspek.kategori'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        return view('admin.kuis.index', compact('kuis'));
    }

    public function create()
    {
        $aspeks = Aspek::with('kategori')->orderBy('id_aspek')->get();
        return view('admin.kuis.create', compact('aspeks'));
    }

    public function store(Request $request)
    {
        $request->validate(
            [
                'judul_kuis' => 'required|string|max:100',
                'id_aspek' => 'required|exists:aspeks,id_aspek',
                'tingkat_kesulitan' => 'required|in:mudah,sedang,sulit',
                'konten_kuis' => 'required|string|max:1000',
                'opsi' => 'required|array|min:2|max:4',
                'opsi.*' => 'nullable|string|max:255',
                'jawaban_benar' => 'required|integer|min:0|max:3',
                'penjelasan' => 'nullable|string|max:500',
                'tipe_lampiran' => 'nullable|in:audio,image',
                'lampiran' =>
                    'nullable|file|max:10240|mimes:mp3,wav,m4a,ogg,jpeg,jpg,png,gif',
            ],
            [
                'judul_kuis.required' => 'Judul kuis wajib diisi',
                'judul_kuis.max' => 'Judul kuis maksimal 100 karakter',
                'id_aspek.required' => 'Aspek penilaian wajib dipilih',
                'id_aspek.exists' => 'Aspek yang dipilih tidak valid',
                'tingkat_kesulitan.required' =>
                    'Tingkat kesulitan wajib dipilih',
                'tingkat_kesulitan.in' => 'Tingkat kesulitan tidak valid',
                'konten_kuis.required' => 'Konten kuis wajib diisi',
                'konten_kuis.max' => 'Konten kuis maksimal 1000 karakter',
                'opsi.required' => 'Opsi jawaban wajib diisi',
                'opsi.array' => 'Opsi jawaban harus berupa array',
                'opsi.min' => 'Minimal 2 opsi jawaban',
                'opsi.max' => 'Maksimal 4 opsi jawaban',
                'opsi.*.max' => 'Setiap opsi maksimal 255 karakter',
                'jawaban_benar.required' => 'Jawaban benar wajib dipilih',
                'jawaban_benar.integer' => 'Jawaban benar harus berupa angka',
                'jawaban_benar.min' => 'Jawaban benar tidak valid',
                'jawaban_benar.max' => 'Jawaban benar tidak valid',
                'penjelasan.max' => 'Penjelasan maksimal 500 karakter',
                'tipe_lampiran.in' => 'Tipe lampiran tidak valid',
                'lampiran.file' => 'Lampiran harus berupa file',
                'lampiran.max' => 'Ukuran file lampiran maksimal 10MB',
                'lampiran.mimes' => 'Format file lampiran tidak diizinkan',
            ],
        );

        $lampiranPath = null;
        if ($request->hasFile('lampiran')) {
            $lampiranPath = $request->file('lampiran')->store('kuis', 'public');
        }

        $filteredOptions = $this->processOpsiJawaban($request);

        $correctIndex = $request->input('jawaban_benar');
        if (
            !isset($filteredOptions[$correctIndex]) ||
            empty(trim($filteredOptions[$correctIndex]))
        ) {
            throw ValidationException::withMessages([
                'jawaban_benar' =>
                    'Jawaban benar harus mengarah ke opsi yang tidak kosong.',
            ]);
        }

        Kuis::create([
            'judul_kuis' => $request->judul_kuis,
            'id_aspek' => $request->id_aspek, 
            'tingkat_kesulitan' => $request->tingkat_kesulitan,
            'konten_kuis' => $request->konten_kuis,
            'tipe_lampiran' => $request->tipe_lampiran,
            'lampiran_path' => $lampiranPath,
            'opsi_jawaban' => $filteredOptions,
            'jawaban_benar' => $request->jawaban_benar,
            'penjelasan' => $request->penjelasan,
            'id_user' => Auth::id(),
        ]);

        return redirect()
            ->route('admin.kuis.index')
            ->with('success', 'Kuis berhasil dibuat.');
    }

    public function edit($id)
    {
        $kuis = Kuis::findOrFail($id);
        $aspeks = Aspek::with('kategori')->orderBy('id_aspek')->get();
        return view('admin.kuis.edit', compact('kuis', 'aspeks'));
    }

    public function update(Request $request, $id)
    {
        $kuis = Kuis::findOrFail($id);

        $request->validate([
            'judul_kuis' => 'required|string|max:100',
            'id_aspek' => 'required|exists:aspeks,id_aspek',
            'tingkat_kesulitan' => 'required|in:mudah,sedang,sulit',
            'konten_kuis' => 'required|string|max:1000',
            'opsi' => 'required|array|min:2|max:4',
            'opsi.*' => 'nullable|string|max:255',
            'jawaban_benar' => 'required|integer|min:0|max:3',
            'penjelasan' => 'nullable|string|max:500',
            'tipe_lampiran' => 'nullable|in:audio,image',
            'lampiran' => 'nullable|file|max:10240|mimes:mp3,webp,png,jpg,jpeg',
        ]);

        $lampiranPath = $kuis->lampiran_path;
        if ($request->hasFile('lampiran')) {
            if ($lampiranPath) {
                Storage::disk('public')->delete($lampiranPath);
            }
            $lampiranPath = $request->file('lampiran')->store('kuis', 'public');
        }

        $filteredOptions = $this->processOpsiJawaban($request);

        $correctIndex = $request->input('jawaban_benar');
        if (!isset($filteredOptions[$correctIndex]) || empty(trim($filteredOptions[$correctIndex]))) {
            throw ValidationException::withMessages([
                'jawaban_benar' => 'Jawaban benar harus mengarah ke opsi yang tidak kosong.',
            ]);
        }

        $kuis->update([
            'judul_kuis' => $request->judul_kuis,
            'id_aspek' => $request->id_aspek,
            'tingkat_kesulitan' => $request->tingkat_kesulitan,
            'konten_kuis' => $request->konten_kuis,
            'tipe_lampiran' => $request->tipe_lampiran,
            'lampiran_path' => $lampiranPath,
            'opsi_jawaban' => $filteredOptions,
            'jawaban_benar' => $request->jawaban_benar,
            'penjelasan' => $request->penjelasan,
        ]);

        return redirect()
            ->route('admin.kuis.index')
            ->with('success', 'Kuis berhasil diperbarui.');
    }

    public function destroy($id)
    {
        try {
            DB::beginTransaction();

            $kuis = Kuis::withCount(['kuisAssignments'])->findOrFail($id);

            if ($kuis->kuis_assignments_count > 0) {
                return back()->with(
                    'error',
                    'Tidak dapat menghapus kuis yang sudah diberikan kepada peserta. Batalkan pemberian kuis terlebih dahulu.',
                );
            }

            if (
                $kuis->lampiran_path &&
                Storage::exists('public/' . $kuis->lampiran_path)
            ) {
                Storage::delete('public/' . $kuis->lampiran_path);
            }

            $kuis->delete();
            DB::commit();

            return redirect()
                ->route('admin.kuis.index')
                ->with('success', 'Kuis berhasil dihapus.');
        } catch (\Illuminate\Database\QueryException $e) {
            DB::rollBack();
            return back()->with(
                'error',
                'Gagal menghapus kuis. Data mungkin masih digunakan di modul lain.',
            );
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with(
                'error',
                'Terjadi kesalahan: ' . $e->getMessage(),
            );
        }
    }

    public function show($id)
    {
        return redirect()->route('admin.kuis.edit', $id);
    }

    public function rehitNilaiKuis()
    {
        $trainees = Trainee::all();
        $updatedCount = 0;
        foreach ($trainees as $trainee) {
            $allAssignments = KuisAssignment::where('id_trainee', $trainee->id_trainee)->get();
            $totalSkor = $allAssignments->sum('total_skor');
            $jumlahDitugaskan = $allAssignments->count();
            $nilaiAkhir = $jumlahDitugaskan > 0 ? $totalSkor / $jumlahDitugaskan : 0;
            $trainee->update([
                'nilai_kuis' => round($nilaiAkhir, 2)
            ]);
            $updatedCount++;
        }
        return redirect()->back()->with('success', "Berhasil rehit nilai kuis untuk {$updatedCount} trainee.");
    }
}
