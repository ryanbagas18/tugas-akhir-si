<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
    AuthController,
    DashboardController,
    PendaftaranController,
    RaporController,
};
use App\Http\Controllers\Admin\{
    AspekController,
    MateriController,
    JadwalController,
    PenilaianController,
    LatihanController,
    PeriodeController,
    TargetController,
    AnggotaController,
    PresensiController,
    ProgressController,
    KuisController,
    KuisAssignmentController,
    PeriodeLatihanController,
    GrafikController,
};
use App\Http\Controllers\Trainee\{
    BookingController,
    KuisController as TraineeKuisController,
};

// PUBLIC & AUTH
Route::get('/', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/daftar', [PendaftaranController::class, 'index'])->name(
    'pendaftaran.form',
);
Route::post('/daftar', [PendaftaranController::class, 'store'])->name(
    'pendaftaran.submit',
);
Route::get('/daftar-sukses', [PendaftaranController::class, 'sukses'])->name(
    'pendaftaran.sukses',
);
Route::post('/check-nrp', [PendaftaranController::class, 'checkNrp'])->name(
    'check.nrp',
);

// DASHBOARD & RAPOR
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name(
        'dashboard',
    );
    Route::get('/rapor', [RaporController::class, 'index'])->name(
        'rapor.index',
    );
    Route::get('/rapor/list', [RaporController::class, 'list'])->name(
        'rapor.list',
    );
    Route::get('/rapor/{id_trainee}', [RaporController::class, 'show'])->name(
        'rapor.show',
    );

    // Profil User & Ganti Password
    Route::get('/profil', [DashboardController::class, 'profil'])->name(
        'profil',
    );
    Route::post('/profil/update-password', [
        DashboardController::class,
        'updatePassword',
    ])->name('profil.update.password');
});

// ADMIN AREA (Main Group)
Route::middleware(['auth'])
    ->prefix('admin')
    ->group(function () {
        // MANAJEMEN ANGGOTA
        Route::middleware([
            'role:admin,divisi_pelatihan,divisi_keanggotaan,pelatih',
        ])
            ->prefix('anggota')
            ->name('admin.anggota.')
            ->group(function () {
                Route::get('/', [AnggotaController::class, 'index'])->name(
                    'index',
                );
                Route::get('/create', [
                    AnggotaController::class,
                    'create',
                ])->name('create');
                Route::post('/store', [
                    AnggotaController::class,
                    'store',
                ])->name('store');
                Route::get('/trainee/{id}', [
                    AnggotaController::class,
                    'showTrainee',
                ])->name('show_trainee');
                Route::get('/anggota/{id}', [
                    AnggotaController::class,
                    'showAnggota',
                ])->name('show_anggota');
                Route::get('/trainee/{id}/edit', [
                    AnggotaController::class,
                    'editTrainee',
                ])->name('edit_trainee');
                Route::put('/trainee/{id}', [
                    AnggotaController::class,
                    'updateTrainee',
                ])->name('update_trainee');
                Route::delete('/{id}', [
                    AnggotaController::class,
                    'destroy',
                ])->name('destroy');
            });

        // PENILAIAN & MONITORING
        Route::prefix('penilaian')
            ->name('admin.penilaian.')
            ->group(function () {
                // AKSES MONITORING
                Route::middleware([
                    'role:admin,divisi_pelatihan,divisi_keanggotaan,pelatih',
                ])->group(function () {
                    Route::get('/', [
                        PenilaianController::class,
                        'index',
                    ])->name('index');
                    Route::get('/jadwal/{id_jadwal}', [
                        PenilaianController::class,
                        'show',
                    ])
                        ->whereNumber('id_jadwal')
                        ->name('show');
                });
                // AKSES INPUT NILAI
                Route::middleware([
                    'role:admin,divisi_pelatihan,pelatih',
                ])->group(function () {
                    Route::get('/saw-periode/{id_periode}', [
                        PenilaianController::class,
                        'sawPeriode',
                    ])->name('saw_periode');
                    Route::get('/{id_jadwal}/trainee/{id_trainee}', [
                        PenilaianController::class,
                        'edit',
                    ])->name('form');
                    Route::put('/{id_jadwal}/trainee/{id_trainee}', [
                        PenilaianController::class,
                        'update',
                    ])->name('update');
                });
            });

        //MANAJEMEN SESI LATIHAN
        Route::prefix('latihan')
            ->name('admin.latihan.')
            ->group(function () {
                Route::middleware(['role:admin,divisi_pelatihan'])->group(
                    function () {
                        Route::get('/create', [
                            LatihanController::class,
                            'create',
                        ])->name('create');
                        Route::post('/', [
                            LatihanController::class,
                            'store',
                        ])->name('store');
                        Route::get('/{id}/edit', [
                            LatihanController::class,
                            'edit',
                        ])->name('edit');
                        Route::put('/{id}', [
                            LatihanController::class,
                            'update',
                        ])->name('update');
                        Route::delete('/{id}', [
                            LatihanController::class,
                            'destroy',
                        ])->name('destroy');

                        // GRAFIK
                        Route::get('/grafik/latest', [
                            GrafikController::class,
                            'grafikLatest',
                        ])->name('grafik_latest');
                        Route::get('/periode/{id_periode}/grafik', [
                            GrafikController::class,
                            'grafikPeriode',
                        ])->name('grafik_periode');
                    },
                );
                Route::middleware([
                    'role:admin,divisi_pelatihan,pelatih',
                ])->group(function () {
                    Route::get('/', [LatihanController::class, 'index'])->name(
                        'index',
                    );
                    Route::get('/{id}', [
                        LatihanController::class,
                        'show',
                    ])->name('show');
                });
            });

        // MANAJEMEN PRESENSI
        Route::prefix('presensi')
            ->name('admin.presensi.')
            ->group(function () {
                // input kehadiran
                Route::middleware(['role:admin,divisi_keanggotaan'])->group(
                    function () {
                        Route::get('/create', [
                            PresensiController::class,
                            'create',
                        ])->name('create');
                        Route::post('/', [
                            PresensiController::class,
                            'store',
                        ])->name('store');
                        Route::get('/{presensi}/edit', [
                            PresensiController::class,
                            'edit',
                        ])->name('edit');
                        Route::put('/{presensi}', [
                            PresensiController::class,
                            'update',
                        ])->name('update');
                        Route::delete('/{presensi}', [
                            PresensiController::class,
                            'destroy',
                        ])->name('destroy');
                        Route::get('/buat-bulk/{latihan}', [
                            PresensiController::class,
                            'createBulk',
                        ])->name('create-bulk');
                        Route::post('/simpan-bulk/{latihan}', [
                            PresensiController::class,
                            'storeBulk',
                        ])->name('store-bulk');
                    },
                );

                // VIEW ACCESS
                Route::middleware([
                    'role:admin,divisi_keanggotaan,divisi_pelatihan,pelatih',
                ])->group(function () {
                    Route::get('/', [PresensiController::class, 'index'])->name(
                        'index',
                    );
                    Route::get('/{latihan}', [
                        PresensiController::class,
                        'show',
                    ])->name('show');
                });
            });

        // OPERASIONAL PELATIHAN
        Route::middleware(['role:admin,divisi_pelatihan,pelatih'])->group(
            function () {
                Route::prefix('periode')
                    ->name('admin.periode.')
                    ->group(function () {
                        Route::get('/', [
                            PeriodeController::class,
                            'index',
                        ])->name('index');
                        Route::get('/create', [
                            PeriodeController::class,
                            'create',
                        ])->name('create');
                        Route::post('/', [
                            PeriodeController::class,
                            'store',
                        ])->name('store');
                        Route::get('/{periode}/edit', [
                            PeriodeController::class,
                            'edit',
                        ])->name('edit');
                        Route::put('/{periode}', [
                            PeriodeController::class,
                            'update',
                        ])->name('update');
                        Route::delete('/{periode}', [
                            PeriodeController::class,
                            'destroy',
                        ])->name('destroy');
                        Route::put('/{id}/aktifkan', [
                            PeriodeController::class,
                            'aktifkan',
                        ])->name('aktifkan');
                    });

                Route::prefix('periode_latihan')
                    ->name('admin.periode_latihan.')
                    ->group(function () {
                        Route::get('/', [
                            PeriodeLatihanController::class,
                            'index',
                        ])->name('index');

                        Route::get('/create', [
                            PeriodeLatihanController::class,
                            'create',
                        ])->name('create');
                        
                        Route::get('/{id}', [
                            PeriodeLatihanController::class,
                            'show',
                        ])->name('show');

                        Route::post('/', [
                            PeriodeLatihanController::class,
                            'store',
                        ])->name('store');
                        Route::get('/{id}/edit', [
                            PeriodeLatihanController::class,
                            'edit',
                        ])->name('edit');
                        Route::put('/{id}', [
                            PeriodeLatihanController::class,
                            'update',
                        ])->name('update');
                        Route::delete('/{id}', [
                            PeriodeLatihanController::class,
                            'destroy',
                        ])->name('destroy');
                        Route::put('/{id}/aktifkan', [
                            PeriodeLatihanController::class,
                            'aktifkan',
                        ])->name('aktifkan');
                    });

                Route::prefix('aspek')
                    ->name('admin.aspek.')
                    ->group(function () {
                        Route::get('/', [
                            AspekController::class,
                            'index',
                        ])->name('index');
                        Route::get('/create', [
                            AspekController::class,
                            'createAspek',
                        ])->name('create');
                        Route::post('/', [
                            AspekController::class,
                            'store',
                        ])->name('store');
                        Route::get('/{aspek}/edit', [
                            AspekController::class,
                            'edit',
                        ])->name('edit');
                        Route::put('/{aspek}', [
                            AspekController::class,
                            'update',
                        ])->name('update');
                        Route::delete('/{aspek}', [
                            AspekController::class,
                            'destroy',
                        ])->name('destroy');
                        Route::post('/update-bobot-massal', [
                            AspekController::class,
                            'updateBobotMassal',
                        ])->name('update_massal');
                    });

                Route::prefix('kategori')
                    ->name('admin.kategori.')
                    ->group(function () {
                        Route::get('/create', [
                            AspekController::class,
                            'createKategori',
                        ])->name('create');
                        Route::post('/store', [
                            AspekController::class,
                            'storeKategori',
                        ])->name('store');
                        Route::put('/update/{id_kategori}', [
                            AspekController::class,
                            'updateKategori',
                        ])->name('update');
                        Route::delete('/{id_kategori}', [
                            AspekController::class,
                            'destroyKategori',
                        ])->name('destroy');
                    });

                Route::prefix('materi')
                    ->name('admin.materi.')
                    ->group(function () {
                        Route::get('/', [
                            MateriController::class,
                            'index',
                        ])->name('index');
                        Route::get('/create', [
                            MateriController::class,
                            'create',
                        ])->name('create');
                        Route::post('/', [
                            MateriController::class,
                            'store',
                        ])->name('store');
                        Route::get('/{materi}', [
                            MateriController::class,
                            'show',
                        ])->name('show');
                        Route::get('/{materi}/edit', [
                            MateriController::class,
                            'edit',
                        ])->name('edit');
                        Route::put('/{materi}', [
                            MateriController::class,
                            'update',
                        ])->name('update');
                        Route::delete('/{materi}', [
                            MateriController::class,
                            'destroy',
                        ])->name('destroy');
                    });

                Route::prefix('target')
                    ->name('admin.target.')
                    ->group(function () {
                        Route::get('/latihan/{id_sesi}', [
                            TargetController::class,
                            'index',
                        ])->name('index');
                        Route::get('/latihan/{id_sesi}/create', [
                            TargetController::class,
                            'create',
                        ])->name('create');
                        Route::post('/latihan/{id_sesi}', [
                            TargetController::class,
                            'store',
                        ])->name('store');
                        Route::get('/{id}/edit', [
                            TargetController::class,
                            'edit',
                        ])->name('edit');
                        Route::put('/{id}', [
                            TargetController::class,
                            'update',
                        ])->name('update');
                        Route::delete('/{id}', [
                            TargetController::class,
                            'destroy',
                        ])->name('destroy');
                        Route::get('/materi/{id}/details', [
                            TargetController::class,
                            'getMateriDetail',
                        ])->name('materi.details');
                    });

                Route::prefix('progress')
                    ->name('admin.progress.')
                    ->group(function () {
                        Route::middleware([
                            'role:admin,divisi_pelatihan,pelatih',
                        ])->group(function () {
                            Route::get('/{id_target}', [
                                ProgressController::class,
                                'index',
                            ])->name('index');
                            Route::get('/{id_target}/create', [
                                ProgressController::class,
                                'create',
                            ])->name('create');
                            Route::post('/{id_target}', [
                                ProgressController::class,
                                'store',
                            ])->name('store');
                            Route::get('/{id_target}/{id_progress}', [
                                ProgressController::class,
                                'show',
                            ])->name('show');
                            Route::get('/{id_target}/{id_progress}/edit', [
                                ProgressController::class,
                                'edit',
                            ])->name('edit');
                            Route::put('/{id_target}/{id_progress}', [
                                ProgressController::class,
                                'update',
                            ])->name('update');
                            Route::delete('/{id_target}/{id_progress}', [
                                ProgressController::class,
                                'destroy',
                            ])->name('destroy');
                        });
                    });

                Route::prefix('kuis')
                    ->name('admin.kuis.')
                    ->group(function () {
                        Route::get('/', [KuisController::class, 'index'])->name(
                            'index',
                        );
                        Route::get('/create', [
                            KuisController::class,
                            'create',
                        ])->name('create');
                        Route::post('/', [
                            KuisController::class,
                            'store',
                        ])->name('store');
                        Route::get('/{kuis}', [
                            KuisController::class,
                            'show',
                        ])->name('show');
                        Route::get('/{kuis}/edit', [
                            KuisController::class,
                            'edit',
                        ])->name('edit');
                        Route::put('/{kuis}', [
                            KuisController::class,
                            'update',
                        ])->name('update');
                        Route::delete('/{kuis}', [
                            KuisController::class,
                            'destroy',
                        ])->name('destroy');
                        Route::post('/rehit-nilai', [
                            KuisController::class,
                            'rehitNilaiKuis',
                        ])->name('rehitNilaiKuis');
                    });

                Route::prefix('kuis-assignments')
                    ->name('admin.kuis-assignments.')
                    ->group(function () {
                        Route::get('/', [
                            KuisAssignmentController::class,
                            'index',
                        ])->name('index');
                        Route::post('/{id}/cancel', [
                            KuisAssignmentController::class,
                            'cancel',
                        ])->name('cancel');
                        Route::delete('/{id}', [
                            KuisAssignmentController::class,
                            'destroy',
                        ])->name('destroy');

                    Route::get('/ranking', [KuisAssignmentController::class, 'ranking'])->name('ranking');
                    });

                Route::prefix('jadwal')
                    ->name('admin.jadwal.')
                    ->group(function () {
                        Route::get('/', [
                            JadwalController::class,
                            'index',
                        ])->name('index');
                        Route::get('/create', [
                            JadwalController::class,
                            'create',
                        ])->name('create');
                        Route::post('/', [
                            JadwalController::class,
                            'store',
                        ])->name('store');
                        Route::get('/{jadwal}', [
                            JadwalController::class,
                            'show',
                        ])->name('show');
                        Route::get('/{jadwal}/edit', [
                            JadwalController::class,
                            'edit',
                        ])->name('edit');
                        Route::put('/{jadwal}', [
                            JadwalController::class,
                            'update',
                        ])->name('update');
                        Route::delete('/{jadwal}', [
                            JadwalController::class,
                            'destroy',
                        ])->name('destroy');
                        Route::delete('/{id_jadwal}/trainee/{id_trainee}', [
                            JadwalController::class,
                            'removeTrainee',
                        ])->name('remove_trainee');
                    });
            },
        );
    });

// PELATIH AREA
Route::middleware(['auth', 'role:pelatih'])
    ->prefix('pelatih')
    ->group(function () {
        Route::post('/konfirmasi-kehadiran', [
            App\Http\Controllers\PelatihController::class,
            'konfirmasiKehadiran',
        ])->name('pelatih.konfirmasi.kehadiran');
        Route::post('/update-kehadiran/{id}', [
            App\Http\Controllers\PelatihController::class,
            'updateKehadiran',
        ])->name('pelatih.update.kehadiran');
        Route::get('/agenda-latihan', [
            App\Http\Controllers\PelatihController::class,
            'getAgendaLatihan',
        ])->name('pelatih.agenda.latihan');
    });

// TRAINEE AREA
Route::middleware(['auth', 'role:trainee'])
    ->prefix('trainee')
    ->group(function () {
        Route::get('/booking', [BookingController::class, 'index'])->name(
            'trainee.booking.index',
        );
        Route::post('/booking', [BookingController::class, 'book'])->name(
            'trainee.booking.book',
        );
        Route::post('/booking/cancel', [
            BookingController::class,
            'cancel',
        ])->name('trainee.booking.cancel');

        Route::get('/latihan', [
            LatihanController::class,
            'traineeIndex',
        ])->name('trainee.latihan.index');

        Route::prefix('kuis')
            ->name('trainee.kuis.')
            ->group(function () {
                Route::get('/', [TraineeKuisController::class, 'index'])->name(
                    'index',
                );
                Route::get('/{id_assignment}', [
                    TraineeKuisController::class,
                    'show',
                ])->name('show');
                Route::post('/{id_assignment}/submit', [
                    TraineeKuisController::class,
                    'submit',
                ])->name('submit');
            });
    });
