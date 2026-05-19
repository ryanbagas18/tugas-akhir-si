<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\UserRole;
use App\Models\Anggota;
use App\Models\Trainee;
use App\Models\Periode;
use App\Models\Klasifikasi;
use App\Models\KategoriPenilaian;
use App\Models\Aspek;
use App\Models\Pendaftaran;
use Illuminate\Support\Facades\Hash;

class TestDataSeeder extends Seeder
{
    public function run()
    {
        // 1️⃣ Roles
        $roles = [
            ['peran' => 'admin'],
            ['peran' => 'pelatih'],
            ['peran' => 'divisi_keanggotaan'],
            ['peran' => 'divisi_pelatihan'],
            ['peran' => 'trainee'],
        ];
        foreach ($roles as $role) UserRole::create($role);

        // 2️⃣ Users
        $superAdminUser = User::create([
            'username' => 'admin',
            'password' => Hash::make('password'),
            'status_akun' => 'aktif',
            'id_role' => 1,
        ]);
        $pelatihUser = User::create([
            'username' => 'masbagus',
            'password' => Hash::make('password'),
            'status_akun' => 'aktif',
            'id_role' => 2,
        ]);
        $divKeanggotaanUser = User::create([
            'username' => 'divkeanggotaan',
            'password' => Hash::make('password'),
            'status_akun' => 'aktif',
            'id_role' => 3,
        ]);
        $divPelatihanUser = User::create([
            'username' => 'divpelatihan',
            'password' => Hash::make('password'),
            'status_akun' => 'aktif',
            'id_role' => 4,
        ]);

        // 3️⃣ Periode
        $periode = Periode::create([
            'nama_periode' => 'Periode Latihan 2024',
            'tahun_akademik' => '2024/2025',
            'tanggal_mulai' => '2024-01-01',
            'tanggal_selesai' => '2024-12-31',
            'status' => 'aktif',
            'jenis_periode' => 'latihan',
            'id_user' => $superAdminUser->id_user,
        ]);

        // 4️⃣ Trainee users
        $traineeUsers = [];
        $traineeUserData = [
            ['username' => '160725000', 'password' => Hash::make('160725000'), 'status_akun' => 'aktif', 'id_role' => 5],
            ['username' => '160721031', 'password' => Hash::make('160721031'), 'status_akun' => 'aktif', 'id_role' => 5],
        ];
        foreach ($traineeUserData as $data) $traineeUsers[] = User::create($data);

        // 5️⃣ Anggota (link ke admin/divisi/pelatih)
        $anggotaData = [
            ['nrp' => '160721048', 'nama_lengkap' => 'Administrator', 'email' => '160721048@student.ubaya.ac.id', 'jenis_suara' => 'Bass', 'nomor_telepon' => '08123456789', 'fakultas' => 'Teknik', 'pengalaman_musik' => 'Pengalaman musik admin', 'tanggal_bergabung' => '2022-01-01', 'status_keanggotaan' => 'pengurus'],
            ['nrp' => '160723001', 'nama_lengkap' => 'Ferdy', 'email' => '160724000@student.ubaya.ac.id', 'jenis_suara' => 'Tenor', 'nomor_telepon' => '08345678901', 'fakultas' => 'Teknik', 'pengalaman_musik' => 'Pengalaman musik Ferdy', 'tanggal_bergabung' => '2021-09-01', 'status_keanggotaan' => 'pengurus'],
            ['nrp' => '160722001', 'nama_lengkap' => 'Daniel', 'email' => 's160723000@student.ubaya.ac.id', 'jenis_suara' => 'Bass', 'nomor_telepon' => '08456789012', 'fakultas' => 'Teknik', 'pengalaman_musik' => 'Pengalaman musik Daniel', 'tanggal_bergabung' => '2022-03-15', 'status_keanggotaan' => 'pengurus'],
        ];
        $userIds = [$superAdminUser->id_user, $pelatihUser->id_user, $divKeanggotaanUser->id_user];
        foreach ($anggotaData as $index => $data) {
            $anggota = Anggota::create($data);
            User::where('id_user', $userIds[$index])->update(['id_anggota' => $anggota->id_anggota]);
        }

        // 6️⃣ Pendaftaran calon trainee
        $pendaftaranData = [
            ['nrp' => '160725000', 'nama_lengkap' => 'Marsel', 'email' => '160725000@student.ubaya.ac.id', 'nomor_telepon' => '08123456789', 'fakultas' => 'Teknik', 'pengalaman_musik' => 'Pernah bergabung dengan paduan suara sekolah', 'status' => 'sukses', 'id_user' => $traineeUsers[0]->id_user],
            ['nrp' => '160721031', 'nama_lengkap' => 'Andika', 'email' => 's160721031@student.ubaya.ac.id', 'nomor_telepon' => '08234567890', 'fakultas' => 'Psikologi', 'pengalaman_musik' => 'Belum pernah bergabung paduan suara', 'status' => 'sukses', 'id_user' => $traineeUsers[1]->id_user],
        ];
        foreach ($pendaftaranData as $data) Pendaftaran::create($data);

        // 7️⃣ Trainee (periode + status awal)
        $traineeData = [
            ['id_user' => $traineeUsers[0]->id_user, 'id_periode' => $periode->id_periode, 'id_klasifikasi' => null, 'id_jadwal' => null, 'jenis_suara' => 'Tenor', 'range_suara' => 'C3-C5', 'nilai_akhir' => 75.00, 'status' => 'aktif', 'rapor_diterbitkan' => 0, 'persentase_kehadiran' => 0.00],
            ['id_user' => $traineeUsers[1]->id_user, 'id_periode' => $periode->id_periode, 'id_klasifikasi' => null, 'id_jadwal' => null, 'jenis_suara' => 'Bass', 'range_suara' => 'E2-G4', 'nilai_akhir' => 80.00, 'status' => 'aktif', 'rapor_diterbitkan' => 0, 'persentase_kehadiran' => 0.00],
        ];
        foreach ($traineeData as $data) Trainee::create($data);

        // 8️⃣ Kategori Penilaian
        $kategoriPenilaian = [
            ['nama_kategori' => 'HEARING', 'butuh_judul_lagu' => 0],
            ['nama_kategori' => 'READING', 'butuh_judul_lagu' => 0],
            ['nama_kategori' => 'DYNAMIC', 'butuh_judul_lagu' => 0],
            ['nama_kategori' => 'MENYANYIKAN LAGU BEBAS', 'butuh_judul_lagu' => 1],
        ];
        foreach ($kategoriPenilaian as $kategori) KategoriPenilaian::create($kategori);

        // 9️⃣ Aspek Penilaian
        $aspekData = [
            ['nama_aspek' => 'Hearing Mayor', 'bobot' => 0.10, 'nilai_maksimal' => 5, 'deskripsi' => 'Interval: 1-5-4-2-1', 'id_kategori_penilaian' => 1, 'id_user' => $superAdminUser->id_user],
            ['nama_aspek' => 'Hearing Minor', 'bobot' => 0.15, 'nilai_maksimal' => 5, 'deskripsi' => 'Interval: 1-3-5-8-5-3-1', 'id_kategori_penilaian' => 1, 'id_user' => $superAdminUser->id_user],
            ['nama_aspek' => 'Hearing Kromatis', 'bobot' => 0.20, 'nilai_maksimal' => 5, 'deskripsi' => 'Interval: 1-2-3-4-5-6-7-8', 'id_kategori_penilaian' => 1, 'id_user' => $superAdminUser->id_user],
            ['nama_aspek' => 'Reading', 'bobot' => 0.20, 'nilai_maksimal' => 5, 'deskripsi' => 'Kemampuan membaca notasi', 'id_kategori_penilaian' => 2, 'id_user' => $superAdminUser->id_user],
            ['nama_aspek' => 'Dinamika', 'bobot' => 0.15, 'nilai_maksimal' => 5, 'deskripsi' => 'Kontrol volume dan ekspresi', 'id_kategori_penilaian' => 3, 'id_user' => $superAdminUser->id_user],
            ['nama_aspek' => 'Intonasi', 'bobot' => 0.05, 'nilai_maksimal' => 5, 'deskripsi' => 'Akurasi nada', 'id_kategori_penilaian' => 4, 'id_user' => $superAdminUser->id_user],
            ['nama_aspek' => 'Diksi', 'bobot' => 0.15, 'nilai_maksimal' => 5, 'deskripsi' => 'Pengucapan kata', 'id_kategori_penilaian' => 4, 'id_user' => $superAdminUser->id_user],
            ['nama_aspek' => 'Ekspresi', 'bobot' => 0.00, 'nilai_maksimal' => 0, 'deskripsi' => 'Ekspresi wajah dan gerakan', 'id_kategori_penilaian' => 4, 'id_user' => $superAdminUser->id_user],
            ['nama_aspek' => 'Tone', 'bobot' => 0.00, 'nilai_maksimal' => 0, 'deskripsi' => 'Kualitas warna suara', 'id_kategori_penilaian' => 4, 'id_user' => $superAdminUser->id_user],
        ];
        foreach ($aspekData as $aspek) Aspek::create($aspek);

        // 🔟 Klasifikasi
        $klasifikasiData = [
            ['nama_klasifikasi' => 'Adagio', 'kode_klasifikasi' => 'ADG', 'deskripsi' => 'Tingkat pemula', 'urutan_level' => 1, 'target_nilai_minimal' => 60.00, 'id_user' => $pelatihUser->id_user],
            ['nama_klasifikasi' => 'Andante', 'kode_klasifikasi' => 'AND', 'deskripsi' => 'Tingkat menengah', 'urutan_level' => 2, 'target_nilai_minimal' => 75.00, 'id_user' => $pelatihUser->id_user],
            ['nama_klasifikasi' => 'Allegro', 'kode_klasifikasi' => 'ALG', 'deskripsi' => 'Tingkat lanjutan', 'urutan_level' => 3, 'target_nilai_minimal' => 85.00, 'id_user' => $pelatihUser->id_user],
        ];
        foreach ($klasifikasiData as $klasifikasi) Klasifikasi::create($klasifikasi);

        $this->command->info(' Test data seeded successfully!');
    }
}
