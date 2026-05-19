<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Pendaftaran;
use App\Models\User;
use App\Models\UserRole;
use App\Models\Trainee;
use App\Models\Periode;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class PendaftaranController extends Controller
{
    public function checkNrp(Request $request)
    {
        $nrp = $request->input('nrp');

        $userExists = User::where('username', $nrp)->exists();
        $pendaftarExists = Pendaftaran::where('nrp', $nrp)->exists();

        if ($userExists || $pendaftarExists) {
            return response()->json([
                'status' => 'taken',
                'message' => 'NRP sudah terdaftar!',
            ]);
        }

        return response()->json(['status' => 'available', 'message' => '']);
    }

    public function index()
    {
        $list_fakultas = Pendaftaran::FAKULTAS;
        return view('pendaftaran.index', compact('list_fakultas'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate(
            [
                'nrp' =>
                    'required|numeric|digits_between:1,9|unique:users,username|unique:pendaftarans,nrp',
                'nama_lengkap' => 'required|string|max:100',
                'email' => 'required|email|unique:pendaftarans,email',
                'nomor_telepon' => 'required|numeric',
                'fakultas' => 'required',
                'pengalaman_musik' => 'required|string',
            ],
            [
                'nrp.required' => 'NRP wajib diisi',
                'nrp.numeric' => 'NRP harus berupa angka',
                'nrp.digits_between' => 'NRP harus 1-9 digit',
                'nrp.unique' => 'NRP sudah terdaftar di sistem',
                'nama_lengkap.required' => 'Nama lengkap wajib diisi',
                'nama_lengkap.string' => 'Nama lengkap harus berupa teks',
                'nama_lengkap.max' => 'Nama lengkap maksimal 100 karakter',
                'email.required' => 'Email wajib diisi',
                'email.email' => 'Format email tidak valid',
                'email.unique' => 'Email sudah terdaftar',
                'nomor_telepon.required' => 'Nomor telepon wajib diisi',
                'nomor_telepon.numeric' => 'Nomor telepon harus berupa angka',
                'fakultas.required' => 'Fakultas wajib dipilih',
                'pengalaman_musik.required' => 'Pengalaman musik wajib diisi',
                'pengalaman_musik.string' =>
                    'Pengalaman musik harus berupa teks',
            ],
        );

        DB::beginTransaction();
        try {
            $periodeAktif = Periode::where('status', 'aktif')
                ->where('jenis_periode', 'latihan')
                ->first();

            if (!$periodeAktif) {
                throw new \Exception(
                    'Mohon maaf, saat ini tidak ada periode latihan yang sedang aktif.',
                );
            }
            $id_periode = $periodeAktif->id_periode;

            $roleTrainee = UserRole::where('peran', 'trainee')->first();

            if (!$roleTrainee) {
                throw new \Exception(
                    "Role 'trainee' tidak ditemukan di database.",
                );
            }
            $idRoleTrainee = $roleTrainee->id_role;

            $user = User::create([
                'username' => $request->nrp,
                'password' => Hash::make($request->nrp),
                'status_akun' => 'aktif',
                'id_anggota' => null,
                'id_role' => $idRoleTrainee,
            ]);

            Pendaftaran::create([
                'nrp' => $request->nrp,
                'nama_lengkap' => $request->nama_lengkap,
                'email' => $request->email,
                'nomor_telepon' => $request->nomor_telepon,
                'fakultas' => $request->fakultas,
                'pengalaman_musik' => $request->pengalaman_musik,
                'status' => 'sukses',
                'id_user' => $user->id_user,
            ]);

            Trainee::create([
                'id_user' => $user->id_user,
                'id_periode' => $id_periode,
                'status' => 'aktif',
                'persentase_kehadiran' => 0,
                // id_jadwal, id_klasifikasi, nilai_akhir NULL dulu
            ]);

            DB::commit();

            return redirect()
                ->route('pendaftaran.sukses')
                ->with([
                    'success' => 'Selamat! Pendaftaran berhasil.',
                    'username' => $request->nrp,
                    'password' => $request->nrp,
                ]);
        } catch (\Exception $e) {
            DB::rollback();
            return back()
                ->with(
                    'error',
                    'Terjadi kesalahan saat menyimpan data pendaftaran: ' .
                        $e->getMessage(),
                )
                ->withInput();
        }
    }

    public function sukses()
    {
        return view('pendaftaran.sukses');
    }
}
