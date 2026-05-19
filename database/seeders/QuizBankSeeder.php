<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class QuizBankSeeder extends Seeder
{
    public function run()
    {
        $now = now();

        $kuis = [
            // ASPEK 1 (Hearing Mayor)
            [
                'judul_kuis' => 'Hearing Mayor - Mudah',
                'id_aspek' => 1,
                'tingkat_kesulitan' => 'mudah',
                'konten_kuis' => 'Dengarkan cuplikan audio: apakah ini tangga nada mayor?',
                'tipe_lampiran' => 'audio',
                'lampiran_path' => 'kuis/hearing_1_mudah.mp3',
                'opsi_jawaban' => ['Mayor', 'Minor'],
                'jawaban_benar' => 0,
                'penjelasan' => 'Tangga nada mayor cenderung terdengar cerah.',
                'waktu_pengerjaan' => 5,
                'id_user' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],

            [
                'judul_kuis' => 'Hearing Minor - Sedang',
                'id_aspek' => 2,
                'tingkat_kesulitan' => 'sedang',
                'konten_kuis' => 'Tentukan apakah ini natural minor, harmonic minor, atau melodic minor.',
                'tipe_lampiran' => 'audio',
                'lampiran_path' => 'kuis/hearing_2_sedang.mp3',
                'opsi_jawaban' => ['Natural minor', 'Harmonic minor', 'Melodic minor'],
                'jawaban_benar' => 0,
                'penjelasan' => 'Natural minor memiliki pola interval spesifik tanpa leading tone.',
                'waktu_pengerjaan' => 8,
                'id_user' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],

          
            [
                'judul_kuis' => 'Hearing Kromatis - Sulit',
                'id_aspek' => 3,
                'tingkat_kesulitan' => 'sedang',
                'konten_kuis' => 'Pilih apakah kromatisme yang digunakan bersifat fungsional atau dekoratif.',
                'tipe_lampiran' => 'audio',
                'lampiran_path' => 'kuis/hearing_3_sedang.mp3',
                'opsi_jawaban' => ['Fungsional', 'Dekoratif', 'Tidak ada kromatisme'],
                'jawaban_benar' => 1,
                'penjelasan' => 'Kromatis dekoratif tidak mempengaruhi tonal center.',
                'waktu_pengerjaan' => 7,
                'id_user' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
         
            [
                'judul_kuis' => 'Reading - Mudah',
                'id_aspek' => 4,
                'tingkat_kesulitan' => 'mudah',
                'konten_kuis' => 'Berapa jumlah garis paranada?',
                'tipe_lampiran' => null,
                'lampiran_path' => null,
                'opsi_jawaban' => ['4', '5', '6'],
                'jawaban_benar' => 1,
                'penjelasan' => 'Paranada memiliki lima garis dan empat spasi.',
                'waktu_pengerjaan' => 3,
                'id_user' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'judul_kuis' => 'Reading - Sedang',
                'id_aspek' => 4,
                'tingkat_kesulitan' => 'sedang',
                'konten_kuis' => 'G-clef menandai register apa?',
                'tipe_lampiran' => null,
                'lampiran_path' => null,
                'opsi_jawaban' => ['Rendah', 'Sedang', 'Tinggi'],
                'jawaban_benar' => 2,
                'penjelasan' => 'Treble clef menunjukkan nada tinggi.',
                'waktu_pengerjaan' => 4,
                'id_user' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'judul_kuis' => 'Reading - Sulit',
                'id_aspek' => 4,
                'tingkat_kesulitan' => 'sulit',
                'konten_kuis' => 'Apa arti tanda ♯ pada notasi musik?',
                'tipe_lampiran' => null,
                'lampiran_path' => null,
                'opsi_jawaban' => ['Menurunkan setengah nada', 'Menaikkan setengah nada', 'Tidak berubah'],
                'jawaban_benar' => 1,
                'penjelasan' => 'Sharp (♯) menaikkan nada setengah langkah.',
                'waktu_pengerjaan' => 5,
                'id_user' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],

            [
                'judul_kuis' => 'Dinamika - Mudah',
                'id_aspek' => 5,
                'tingkat_kesulitan' => 'mudah',
                'konten_kuis' => 'Istilah "piano" berarti?',
                'tipe_lampiran' => null,
                'lampiran_path' => null,
                'opsi_jawaban' => ['Keras', 'Sedang', 'Lembut'],
                'jawaban_benar' => 2,
                'penjelasan' => 'Piano = lembut, Forte = keras.',
                'waktu_pengerjaan' => 3,
                'id_user' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'judul_kuis' => 'Dinamika - Sedang',
                'id_aspek' => 5,
                'tingkat_kesulitan' => 'sedang',
                'konten_kuis' => 'Bagaimana cara menonjolkan dinamika crescendo?',
                'tipe_lampiran' => null,
                'lampiran_path' => null,
                'opsi_jawaban' => ['Menurunkan volume', 'Meningkatkan bertahap', 'Menjaga datar'],
                'jawaban_benar' => 1,
                'penjelasan' => 'Crescendo = peningkatan volume secara bertahap.',
                'waktu_pengerjaan' => 4,
                'id_user' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'judul_kuis' => 'Dinamika - Sulit',
                'id_aspek' => 5,
                'tingkat_kesulitan' => 'sulit',
                'konten_kuis' => 'Apa arti sfz (sforzando)?',
                'tipe_lampiran' => null,
                'lampiran_path' => null,
                'opsi_jawaban' => ['Diam', 'Tekanan tiba-tiba', 'Lembut bertahap'],
                'jawaban_benar' => 1,
                'penjelasan' => 'Sf = tekanan tiba-tiba untuk efek dramatis.',
                'waktu_pengerjaan' => 5,
                'id_user' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],

            [
                'judul_kuis' => 'Intonasi - Mudah',
                'id_aspek' => 6,
                'tingkat_kesulitan' => 'mudah',
                'konten_kuis' => 'Apakah nada pada cuplikan ini stabil?',
                'tipe_lampiran' => 'audio',
                'lampiran_path' => 'kuis/intonasi_6_mudah.mp3',
                'opsi_jawaban' => ['Stabil', 'Melenceng'],
                'jawaban_benar' => 0,
                'penjelasan' => 'Nada stabil menunjukkan intonasi yang baik.',
                'waktu_pengerjaan' => 5,
                'id_user' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'judul_kuis' => 'Intonasi - Sedang',
                'id_aspek' => 6,
                'tingkat_kesulitan' => 'sedang',
                'konten_kuis' => 'Apakah cuplikan ini butuh koreksi intonasi mikro?',
                'tipe_lampiran' => 'audio',
                'lampiran_path' => 'kuis/intonasi_6_sedang.mp3',
                'opsi_jawaban' => ['Ya', 'Tidak', 'Mungkin'],
                'jawaban_benar' => 0,
                'penjelasan' => 'Koreksi mikrotonal diperlukan bila pergeseran pitch halus terjadi.',
                'waktu_pengerjaan' => 7,
                'id_user' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'judul_kuis' => 'Intonasi - Sulit',
                'id_aspek' => 6,
                'tingkat_kesulitan' => 'sulit',
                'konten_kuis' => 'Analisis kestabilan pitch dalam frase panjang.',
                'tipe_lampiran' => 'audio',
                'lampiran_path' => 'kuis/intonasi_6_sulit.mp3',
                'opsi_jawaban' => ['Pitch drifting', 'Transient error', 'Tidak ada masalah'],
                'jawaban_benar' => 0,
                'penjelasan' => 'Pitch drifting menunjukkan kesalahan konsisten selama frase.',
                'waktu_pengerjaan' => 12,
                'id_user' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],

            [
                'judul_kuis' => 'Diksi - Mudah',
                'id_aspek' => 7,
                'tingkat_kesulitan' => 'mudah',
                'konten_kuis' => 'Apa arti diksi dalam bernyanyi?',
                'tipe_lampiran' => null,
                'lampiran_path' => null,
                'opsi_jawaban' => ['Artikulasi kata', 'Tempo lagu', 'Volume suara'],
                'jawaban_benar' => 0,
                'penjelasan' => 'Diksi = kejelasan pengucapan kata.',
                'waktu_pengerjaan' => 4,
                'id_user' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'judul_kuis' => 'Diksi - Sedang',
                'id_aspek' => 7,
                'tingkat_kesulitan' => 'sedang',
                'konten_kuis' => 'Bagaimana diksi yang baik saat menyanyikan teks cepat?',
                'tipe_lampiran' => null,
                'lampiran_path' => null,
                'opsi_jawaban' => ['Pelafalan jelas', 'Bernyanyi pelan', 'Tidak penting'],
                'jawaban_benar' => 0,
                'penjelasan' => 'Pelafalan jelas meningkatkan pemahaman lirik.',
                'waktu_pengerjaan' => 6,
                'id_user' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'judul_kuis' => 'Improvisasi - Sulit',
                'id_aspek' => 7,
                'tingkat_kesulitan' => 'sulit',
                'konten_kuis' => 'Apa tujuan improvisasi dalam performa vokal?',
                'tipe_lampiran' => null,
                'lampiran_path' => null,
                'opsi_jawaban' => ['Mengisi kesalahan', 'Memberi variasi kreatif', 'Mengurangi teknik vokal'],
                'jawaban_benar' => 1,
                'penjelasan' => 'Improvisasi menambah variasi dan ekspresi performa.',
                'waktu_pengerjaan' => 8,
                'id_user' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ];

        $standardKeys = [
            'judul_kuis', 'id_aspek', 'tingkat_kesulitan', 'konten_kuis',
            'tipe_lampiran', 'lampiran_path', 'opsi_jawaban', 'jawaban_benar',
            'penjelasan', 'waktu_pengerjaan', 'id_user', 'created_at', 'updated_at'
        ];

        $kuis = array_map(function ($row) use ($standardKeys) {
            foreach ($standardKeys as $key) {
                if (!array_key_exists($key, $row)) {
                    $row[$key] = null;
                }
            }
            // fix di sini ⬇️
            if (is_array($row['opsi_jawaban'])) {
                $row['opsi_jawaban'] = json_encode($row['opsi_jawaban']);
            }

            return $row;
        }, $kuis);

        DB::table('kuis')->insert($kuis);

        $this->command->info('QuizBankSeeder berhasil: total ' . count($kuis) . ' kuis dimasukkan.');
    }
}
