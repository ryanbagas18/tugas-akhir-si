<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Aspek;
use App\Models\KategoriPenilaian;
use App\Models\Penilaian;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class AspekController extends Controller
{
    public function index()
    {
        $kategoris = KategoriPenilaian::with(['aspeks'])
            ->withCount('aspeks')
            ->get();

        $totalBobot = Aspek::where('nilai_maksimal', '>', 0)
            ->where('bobot', '>', 0)
            ->sum('bobot');

        return view('admin.aspek.index', compact('kategoris', 'totalBobot'));
    }

    public function createAspek()
    {
        $kategoris = KategoriPenilaian::all();
        return view('admin.aspek.create_aspek', compact('kategoris'));
    }

    public function createKategori()
    {
        return view('admin.aspek.create_kategori');
    }

    public function edit($id)
    {
        $aspek = Aspek::findOrFail($id);
        $kategoris = KategoriPenilaian::all();

        return view('admin.aspek.edit', compact('aspek', 'kategoris'));
    }

    public function editKategori($id_kategori)
    {
        $kategori = KategoriPenilaian::findOrFail($id_kategori);
        return view('admin.aspek.edit_kategori', compact('kategori'));
    }

    public function updateKategori(Request $request, $id_kategori)
    {
        $kategori = KategoriPenilaian::findOrFail($id_kategori);

        $request->validate([
            'nama_kategori' =>
                'required|string|max:100|unique:kategori_penilaians,nama_kategori,' .
                $id_kategori .
                ',id_kategori_penilaian',
        ]);

        $kategori->update([
            'nama_kategori' => $request->nama_kategori,
            'butuh_judul_lagu' => $request->has('butuh_judul_lagu') ? 1 : 0,
        ]);

        return redirect()
            ->route('admin.aspek.index')
            ->with('success', 'Kategori Penilaian berhasil diupdate.');
    }

    public function storeKategori(Request $request)
    {
        $request->validate([
            'nama_kategori' =>
                'required|string|max:100|unique:kategori_penilaians,nama_kategori',
        ]);

        KategoriPenilaian::create([
            'nama_kategori' => $request->nama_kategori,
            'butuh_judul_lagu' => $request->has('butuh_judul_lagu') ? 1 : 0,
        ]);

        return redirect()
            ->route('admin.aspek.index')
            ->with('success', 'Kategori Penilaian baru berhasil dibuat!');
    }

    public function destroyKategori($id_kategori)
    {
        $kategori = KategoriPenilaian::findOrFail($id_kategori);

        if ($kategori->aspeks->count() > 0) {
            return redirect()
                ->back()
                ->with(
                    'error',
                    'GAGAL HAPUS KATEGORI! Kategori "' .
                        $kategori->nama_kategori .
                        '" sudah memiliki ' .
                        $kategori->aspeks->count() .
                        ' Aspek Penilaian di dalamnya. Harap hapus semua aspek terkait terlebih dahulu.',
                );
        }

        $kategori->delete();

        return redirect()
            ->route('admin.aspek.index')
            ->with('success', 'Kategori Penilaian berhasil dihapus.');
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_kategori_penilaian' =>
                'required|exists:kategori_penilaians,id_kategori_penilaian',
            'nama_aspek' => 'required|string|max:100',
            'deskripsi' => 'nullable|string',
        ]);

        $nilaiMax = 0;
        $bobotDesimal = 0.0;

        if (!$request->filled('is_deskriptif')) {
            $request->validate([
                'nilai_maksimal' => 'required|integer|min:1',
                'bobot' => 'required|numeric|min:0|max:100',
            ]);

            $bobotDesimal = $request->bobot / 100;

            $nilaiMax = $request->nilai_maksimal;
        } else {
            $nilaiMax = 0;
            $bobotDesimal = 0.0;
        }

        Aspek::create([
            'id_kategori_penilaian' => $request->id_kategori_penilaian,
            'nama_aspek' => $request->nama_aspek,
            'nilai_maksimal' => $nilaiMax,
            'bobot' => $bobotDesimal,
            'deskripsi' => $request->deskripsi,
            'id_user' => \Illuminate\Support\Facades\Auth::id(),
        ]);

        return redirect()
            ->route('admin.aspek.index')
            ->with('success', 'Aspek baru berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $aspek = Aspek::findOrFail($id);
        $bobotLamaDesimal = $aspek->bobot;

        if ($request->has('bobot') && !$request->has('nama_aspek')) {
            $request->validate([
                'bobot' => 'required|numeric|min:0|max:100',
            ]);

            $bobotBaruDesimal = $request->bobot / 100;

            $aspek->update([
                'bobot' => $bobotBaruDesimal,
            ]);

            return redirect()
                ->back()
                ->with('success', 'Bobot berhasil diperbarui.');
        }

        $request->validate([
            'id_kategori_penilaian' =>
                'required|exists:kategori_penilaians,id_kategori_penilaian',
            'nama_aspek' => 'required|string|max:100',
            'deskripsi' => 'nullable|string',
        ]);

        $data = [
            'id_kategori_penilaian' => $request->id_kategori_penilaian,
            'nama_aspek' => $request->nama_aspek,
            'deskripsi' => $request->deskripsi,
        ];

        if ($request->filled('is_deskriptif')) {
            $data['nilai_maksimal'] = 0;
            $data['bobot'] = 0.0;
        } else {
            $request->validate([
                'nilai_maksimal' => 'required|integer|min:1',
                'bobot' => 'required|numeric|min:0|max:100',
            ]);

            $bobotBaru = $request->bobot / 100;

            $data['nilai_maksimal'] = $request->nilai_maksimal;
            $data['bobot'] = $bobotBaru;
        }

        $aspek->update($data);

        return redirect()
            ->route('admin.aspek.index')
            ->with('success', 'Data aspek berhasil diupdate.');
    }
    //HAPUS ASPEK
    public function destroy($id)
    {
        try {
            DB::beginTransaction();

            $aspek = Aspek::withCount(['penilaians'])->findOrFail($id);

            if ($aspek->penilaians_count > 0) {
                return back()->with(
                    'error',
                    'GAGAL HAPUS! Aspek sudah digunakan dalam penilaian.',
                );
            }


            $aspek->delete();
            DB::commit();

            return back()->with('success', 'Aspek penilaian berhasil dihapus.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with(
                'error',
                'Terjadi kesalahan: ' . $e->getMessage(),
            );
        }
    }

    public function updateBobotMassal(Request $request)
    {
        if (empty($request->bobot)) {
            return redirect()
                ->back()
                ->with(
                    'error',
                    'Tidak ada bobot aspek yang diubah untuk disimpan.',
                );
        }

        $rules = [];
        $messages = [];
        foreach (array_keys($request->bobot) as $id) {
            $rules['bobot.' . $id] = 'required|numeric|min:0|max:100';
            $messages['bobot.' . $id . '.required'] =
                'Bobot untuk aspek harus diisi.';
            $messages['bobot.' . $id . '.min'] =
                'Bobot tidak boleh kurang dari 0%.';
            $messages['bobot.' . $id . '.max'] =
                'Bobot tidak boleh lebih dari 100%.';
        }

        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        DB::beginTransaction();
        try {
            foreach ($request->bobot as $id_aspek => $bobot_persen) {
                \App\Models\Aspek::where('id_aspek', $id_aspek)->update([
                    'bobot' => $bobot_persen / 100,
                ]);
            }
            DB::commit();
            return redirect()
                ->back()
                ->with(
                    'success',
                    'Semua bobot aspek berhasil diperbarui secara massal.',
                );
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()
                ->back()
                ->with(
                    'error',
                    'Gagal menyimpan perubahan massal. Error: ' .
                        $e->getMessage(),
                );
        }
    }
}
