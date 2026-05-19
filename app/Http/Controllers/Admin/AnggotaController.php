<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Anggota;
use App\Models\Trainee;
use App\Models\UserRole;
use App\Models\Klasifikasi;
use App\Models\Riwayat;
use App\Models\Latihan;
use App\Models\Presensi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AnggotaController extends Controller
{
    public function index()
    {
        $allActiveTrainees = Trainee::with([
            'user.pendaftaran',
            'klasifikasi',
            'periode',
        ])
            ->where('status', 'aktif')
            ->get();

        $activeTraineesOnly = $allActiveTrainees->filter(function ($t) {
            return !$t->lulus_otomatis;
        });

        $traineesByKlasifikasi = $activeTraineesOnly->groupBy('jenis_suara');
        $traineesMengulang = Trainee::where('status', 'mengulang')->get();

        $traineesLulus = Trainee::with([
            'user.pendaftaran',
            'klasifikasi',
            'periode',
        ])
            ->where('status', 'lulus')
            ->get();

            // Pisahkan anggota berdasarkan status_keanggotaan
        $allAnggotas = Anggota::with('user')
            ->orderBy('nama_lengkap', 'asc')
            ->get();
        $anggotaAktif = $allAnggotas->filter(function ($anggota) {
            return $anggota->status_keanggotaan === 'anggota_aktif';
        });
        $alumni = $allAnggotas->filter(function ($anggota) {
            return $anggota->status_keanggotaan === 'alumni';
        });
        $pengurus = $allAnggotas->filter(function ($anggota) {
            return $anggota->status_keanggotaan === 'pengurus';
        });

        $klasifikasis = Klasifikasi::all();

        return view(
            'admin.anggota.index',
            compact(
                'traineesByKlasifikasi',
                'traineesMengulang',
                'anggotaAktif',
                'alumni',
                'pengurus',
                'traineesLulus',
                'klasifikasis',
            ),
        );
    }

    public function create()
    {
        $currentUserRole = optional(Auth::user()->userRole)->peran;

        switch ($currentUserRole) {
            case 'admin':
                $roles = UserRole::whereNotIn('peran', ['trainee'])->get();
                break;

            case 'divisi_pelatihan':
                $roles = UserRole::where('peran', 'divisi_pelatihan')->get();
                break;

            case 'divisi_keanggotaan':
                $roles = UserRole::where('peran', 'divisi_keanggotaan')->get();
                break;

            default:
                $roles = collect([]);
                break;
        }

        return view('admin.anggota.create', [
            'title' => 'Tambah Anggota',
            'roles' => $roles,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nrp' => 'required|numeric|digits_between:1,9|unique:users,username|unique:pendaftarans,nrp|unique:anggotas,nrp',
            'nama_lengkap' => 'required',
            'email' => 'required|email|unique:anggotas,email',
            'nomor_telepon' => 'required',
            'jenis_suara' => 'required|in:Sopran,Alto,Tenor,Bass',
            'fakultas' => 'required|in:Teknik,Psikologi,Teknobiologi,Bisnis dan Ekonomika,Hukum,Farmasi,Industri Kreatif,Kedokteran',
            'pengalaman_musik' => 'required',
            'tanggal_bergabung' => 'required|date',
            'status_keanggotaan' => 'required|in:anggota_aktif,alumni,pengurus',
            'id_role' => 'required|exists:user_roles,id_role',
        ], [
            'nrp.required' => 'NRP wajib diisi',
            'nrp.numeric' => 'NRP harus berupa angka',
            'nrp.digits_between' => 'NRP harus 1-9 digit',
            'nrp.unique' => 'NRP sudah terdaftar di sistem',
            'email.required' => 'Email wajib diisi',
            'email.email' => 'Format email tidak valid',
            'email.unique' => 'Email sudah terdaftar',
            'jenis_suara.required' => 'Jenis suara wajib dipilih',
            'fakultas.required' => 'Fakultas wajib dipilih',
            'pengalaman_musik.required' => 'Pengalaman musik wajib diisi',
            'tanggal_bergabung.required' => 'Tanggal bergabung wajib diisi',
            'status_keanggotaan.required' => 'Status keanggotaan wajib dipilih',
            'id_role.required' => 'Role wajib dipilih',
        ]);

        DB::beginTransaction();
        try {
         
            $password = $request->nrp;

   
            $anggota = Anggota::create([
                'nrp' => $request->nrp,
                'nama_lengkap' => $request->nama_lengkap,
                'email' => $request->email,
                'nomor_telepon' => $request->nomor_telepon,
                'jenis_suara' => $request->jenis_suara,
                'fakultas' => $request->fakultas,
                'pengalaman_musik' => $request->pengalaman_musik,
                'tanggal_bergabung' => $request->tanggal_bergabung,
                'status_keanggotaan' => $request->status_keanggotaan,
            ]);

          
            User::create([
                'username' => $request->nrp,
                'password' => Hash::make($password),
                'id_role' => $request->id_role,
                'id_anggota' => $anggota->id_anggota,
                'status_akun' => 'aktif',
            ]);

            DB::commit();

            return redirect()
                ->route('admin.anggota.index')
                ->with('success', 'Anggota berhasil ditambahkan manual.')
                ->with('akun_info', [
                    'nrp' => $request->nrp,
                    'password' => $password,
                ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal: ' . $e->getMessage());
        }
    }

    public function promoteTrainee($trainee)
    {
        try {
            
            $user = $trainee->user;
            $pendaftaran = $user->pendaftaran;
            
            $anggota = Anggota::create([
                'nrp' => $pendaftaran->nrp ?? 'N/A',
                'nama_lengkap' => $user->name,
                'email' => $user->email ?? $pendaftaran->email ?? 'no-email@choir.com',
                'jenis_suara' => $trainee->jenis_suara,
                'nomor_telepon' => $pendaftaran->nomor_telepon ?? null,
                'fakultas' => $pendaftaran->fakultas ?? null,
                'pengalaman_musik' => $pendaftaran->pengalaman_musik ?? null,
                'tanggal_bergabung' => now(),
                'status_keanggotaan' => 'anggota_aktif',
            ]);
            
            // Update status trainee
            $trainee->update(['status' => 'lulus']);
            
            // Update user role jika perlu
            $user = $trainee->user;
            if ($user->userRole) {
                // Keep as trainee since 'anggota' not in enum
                // User role tetap 'trainee', status keanggotaan ada di tabel anggota
            }
            
            return [
                'success' => true,
                'message' => 'Trainee berhasil dipromosikan',
                'anggota_id' => $anggota->id_anggota
            ];
            
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Gagal mempromosikan trainee: ' . $e->getMessage()
            ];
        }
    }

    public function repeatTrainee($trainee)
    {
        try {
            $trainee->update(['status' => 'mengulang']);
            
            return [
                'success' => true,
                'message' => 'Trainee berhasil diulang'
            ];
            
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Gagal mengulang trainee: ' . $e->getMessage()
            ];
        }
    }

    public function generateRaporForAllTrainees($id_periode)
    {
        try {
            DB::beginTransaction();
            
            // Ambil semua trainee aktif di periode ini
            $trainees = Trainee::with(['user.pendaftaran', 'periode'])
                ->where('id_periode', $id_periode)
                ->where('status', 'aktif')
                ->get();
            
            $promoted = [];
            $repeated = [];

            foreach ($trainees as $trainee) {
           
            if ($trainee->lulus_otomatis) {
                 
                    try {
                        $result = $this->promoteTrainee($trainee);
                        if ($result['success']) {
                            $promoted[] = $trainee->user->username;
                        }
                    } catch (\Exception $e) {
                  
                    }
                
                } else {
              
                    try {
                        $result = $this->repeatTrainee($trainee);
                        if ($result['success']) {
                            $repeated[] = $trainee->user->username;
                        }
                    } catch (\Exception $e) {
                  
                    }
                }

                try {
                    $trainee->update(['rapor_diterbitkan' => true]);
                } catch (\Exception $e) {
                 
                    throw new \Exception('Gagal menerbitkan rapor untuk trainee ' . $trainee->user->username);
                }
            }
            
            DB::commit();
            
        } catch (\Exception $e) {
            DB::rollBack();
        }
    }

  
    public function editTrainee($id)
    {
        $trainee = Trainee::with('user')->findOrFail($id);
        $klasifikasis = Klasifikasi::orderBy('nama_klasifikasi')->get();
        return view(
            'admin.anggota.edit_trainee',
            compact('trainee', 'klasifikasis'),
        );
    }

    public function updateTrainee(Request $request, $id)
    {
        $request->validate([
            'id_klasifikasi' => 'required|exists:klasifikasis,id_klasifikasi',
            'jenis_suara' => 'required|in:Sopran,Alto,Tenor,Bass',
            'status' => 'required|in:aktif,lulus,mengulang',
        ]);

        $trainee = Trainee::findOrFail($id);
        $trainee->update(
            $request->only(['id_klasifikasi', 'jenis_suara', 'status']),
        );

        return redirect()
            ->route('admin.anggota.index')
            ->with('success', 'Data trainee berhasil diperbarui');
    }

   
    public function showTrainee($id)
    {
        $trainee = Trainee::with([
            'user.pendaftaran',
            'user.userRole',
            'klasifikasi',
        ])->findOrFail($id);
        return view('admin.anggota.show_trainee', compact('trainee'));
    }

    public function showAnggota($id)
    {
        $anggota = Anggota::with([
            'riwayats' => function ($q) {
                $q->orderBy('created_at', 'desc');
            },
        ])->findOrFail($id);

        return view('admin.anggota.show_anggota', compact('anggota'));
    }

   
    public function destroy($id)
    {
        try {
            DB::beginTransaction();

            $anggota = Anggota::findOrFail($id);

            if ($anggota->user) {
                $anggota->user->delete();
            }

            $anggota->riwayats()->delete();

            $anggota->progresses()->delete();

            $anggota->delete();
            DB::commit();

            return back()->with('success', 'Data anggota berhasil dihapus.');
        } catch (\Illuminate\Database\QueryException $e) {
            DB::rollBack();
            return back()->with(
                'error',
                'Gagal menghapus anggota. Data mungkin masih digunakan di modul lain.',
            );
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with(
                'error',
                'Terjadi kesalahan: ' . $e->getMessage(),
            );
        }
    }
}
