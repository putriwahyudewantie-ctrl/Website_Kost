
<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\ArsipPembayaranController;
use App\Http\Controllers\Admin\KamarController;
use App\Http\Controllers\Admin\LaporanKeuanganController;
use App\Http\Controllers\Admin\LayananAduanController;
use App\Http\Controllers\Admin\NotifikasiWhatsAppController;
use App\Http\Controllers\Admin\PenghuniController;
use App\Http\Controllers\Admin\PengingatPembayaranController;
use App\Http\Controllers\Owner\RoomChangeApprovalController;

use App\Http\Controllers\Auth\SessionController;
use App\Http\Controllers\Auth\SocialLoginController;

use App\Http\Controllers\Tenant\TenantComplaintController;
use App\Http\Controllers\Tenant\TenantDashboardController;
use App\Http\Controllers\Tenant\TenantProfileController;
use App\Http\Controllers\Tenant\TenantRoomController;

use Illuminate\Support\Facades\Route;


/*
|--------------------------------------------------------------------------
| HALAMAN LOGIN DAN REGISTRASI
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {

    Route::get('/login', [
        SessionController::class,
        'create',
    ])->name('login');

    Route::post('/login', [
        SessionController::class,
        'store',
    ])
        ->middleware('throttle:5,1')
        ->name('login.store');

    Route::get('/daftar', [
        SessionController::class,
        'registration',
    ])->name('register');

    Route::post('/daftar', [
        SessionController::class,
        'register',
    ])
        ->middleware('throttle:5,1')
        ->name('register.store');

    Route::get('/auth/{provider}/redirect', [
        SocialLoginController::class,
        'redirect',
    ])
        ->middleware('throttle:10,1')
        ->whereIn('provider', ['google', 'facebook'])
        ->name('social.redirect');

    Route::get('/auth/{provider}/callback', [
        SocialLoginController::class,
        'callback',
    ])
        ->whereIn('provider', ['google', 'facebook'])
        ->name('social.callback');

});


/*
|--------------------------------------------------------------------------
| HALAMAN PUBLIK
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
})->name('landing');

Route::get('/landing', function () {
    return redirect()->route('landing');
});

Route::get('/penghuni/login', function () {
    return redirect()->route('login');
})->name('tenant.login');

Route::get('/admin/daftar', function () {

    return redirect()
        ->route('login')
        ->with(
            'status',
            'Pendaftaran akun admin tidak tersedia. Masuk menggunakan akun admin yang sudah disiapkan.'
        );

})->name('admin.register');


/*
|--------------------------------------------------------------------------
| PREVIEW DASHBOARD PENGHUNI
| HANYA UNTUK PENGEMBANGAN LOKAL
|--------------------------------------------------------------------------
*/

if (app()->environment('local')) {

    Route::get('/preview-penghuni', function () {

        $cabang = (object) [
            'nama_cabang' => 'KostGo Standar',
        ];

        $kamar = (object) [
            'nomor_kamar' => 'A-03',
        ];

        $jumlahKosong = 4;
        $jumlahTerisi = 6;
        $jumlahPerbaikan = 0;

        return view('tenant.dashboard', compact(
            'cabang',
            'kamar',
            'jumlahKosong',
            'jumlahTerisi',
            'jumlahPerbaikan'
        ));

    })->name('preview.penghuni');

}


/*
|--------------------------------------------------------------------------
| ROUTE YANG MEMERLUKAN LOGIN
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {


    /*
    |--------------------------------------------------------------------------
    | LOGOUT DAN REDIRECT DASHBOARD
    |--------------------------------------------------------------------------
    */

    Route::post('/logout', [
        SessionController::class,
        'destroy',
    ])->name('logout');

    Route::get('/dashboard', [
        SessionController::class,
        'dashboard',
    ])->name('dashboard');


    /*
    |--------------------------------------------------------------------------
    | HALAMAN ADMIN
    |--------------------------------------------------------------------------
    */

    Route::prefix('admin')
        ->name('admin.')
        ->group(function () {


            /*
            | FITUR KHUSUS ADMIN
            */

            Route::middleware('role:admin')->group(function () {

                // DASHBOARD ADMIN
                Route::get('/dashboard', [
                    AdminController::class,
                    'dashboard',
                ])->name('dashboard');


                // KAMAR - CREATE
                Route::get('/kamar/create', [
                    KamarController::class,
                    'create',
                ])->name('kamar.create');

                Route::post('/kamar', [
                    KamarController::class,
                    'store',
                ])->name('kamar.store');


                // KAMAR - EDIT
                Route::get('/kamar/{id}/edit', [
                    KamarController::class,
                    'edit',
                ])->name('kamar.edit');

                Route::put('/kamar/{id}', [
                    KamarController::class,
                    'update',
                ])->name('kamar.update');

                Route::delete('/kamar/{id}', [
                    KamarController::class,
                    'destroy',
                ])->name('kamar.destroy');


                // DATA PENGHUNI - CREATE
                Route::get('/penghuni/create', [
                    PenghuniController::class,
                    'create',
                ])->name('penghuni.create');

                Route::post('/penghuni', [
                    PenghuniController::class,
                    'store',
                ])->name('penghuni.store');


                // DATA PENGHUNI - EDIT
                Route::get('/penghuni/{id}/edit', [
                    PenghuniController::class,
                    'edit',
                ])->name('penghuni.edit');

                Route::put('/penghuni/{id}', [
                    PenghuniController::class,
                    'update',
                ])->name('penghuni.update');

                Route::put('/penghuni/{id}/nonaktifkan', [
                    PenghuniController::class,
                    'nonaktifkan',
                ])->name('penghuni.nonaktifkan');


                // NOTIFIKASI WHATSAPP
                Route::get('/notifikasi-whatsapp', [
                    NotifikasiWhatsAppController::class,
                    'index',
                ])->name('notifikasi-whatsapp');


                // UPDATE STATUS ADUAN
                Route::patch('/layanan-aduan/{id}/status', [
                    LayananAduanController::class,
                    'updateStatus',
                ])->name('layanan-aduan.update-status');

            });


            /*
            |--------------------------------------------------------------------------
            | FITUR ADMIN DAN PEMILIK
            |--------------------------------------------------------------------------
            */

            Route::middleware('role:admin,pemilik')->group(function () {


                // DATA KAMAR
                Route::get('/kamar', [
                    KamarController::class,
                    'index',
                ])->name('kamar');

                Route::get('/kamar/{id}', [
                    KamarController::class,
                    'show',
                ])->name('kamar.show');


                // DATA PENGHUNI
                Route::get('/penghuni', [
                    PenghuniController::class,
                    'index',
                ])->name('penghuni');

                Route::get('/penghuni/{id}', [
                    PenghuniController::class,
                    'show',
                ])->name('penghuni.show');

                Route::get('/arsip-penghuni', [
                    PenghuniController::class,
                    'arsip',
                ])->name('penghuni.arsip');


                // ARSIP PEMBAYARAN
                Route::get('/arsip-pembayaran', [
                    ArsipPembayaranController::class,
                    'index',
                ])->name('pembayaran.arsip');


                // PENGINGAT PEMBAYARAN
                Route::get('/pengingat-pembayaran', [
                    PengingatPembayaranController::class,
                    'index',
                ])->name('pengingat-pembayaran');


                // LAPORAN KEUANGAN
                Route::get('/laporan-keuangan', [
                    LaporanKeuanganController::class,
                    'index',
                ])->name('laporan-keuangan');


                // LAYANAN ADUAN
                Route::get('/layanan-aduan', [
                    LayananAduanController::class,
                    'index',
                ])->name('layanan-aduan');

            });

        });


    /*
    |--------------------------------------------------------------------------
    | HALAMAN PEMILIK
    |--------------------------------------------------------------------------
    */

    Route::get('/pemilik/dashboard', [
        AdminController::class,
        'dashboard',
    ])
        ->middleware('role:pemilik')
        ->name('owner.dashboard');

    Route::prefix('pemilik')
        ->name('owner.')
        ->middleware('role:pemilik')
        ->group(function () {
            Route::get('/persetujuan-perubahan', [
                RoomChangeApprovalController::class,
                'index',
            ])->name('persetujuan-perubahan');

            Route::post('/persetujuan-perubahan/{id}/setujui', [
                RoomChangeApprovalController::class,
                'approve',
            ])->name('persetujuan-perubahan.approve');

            Route::post('/persetujuan-perubahan/{id}/tolak', [
                RoomChangeApprovalController::class,
                'reject',
            ])->name('persetujuan-perubahan.reject');
        });


    /*
    |--------------------------------------------------------------------------
    | HALAMAN PENGHUNI
    |--------------------------------------------------------------------------
    */

    Route::prefix('penghuni')
        ->name('tenant.')
        ->middleware('role:tenant')
        ->group(function () {


            // DASHBOARD PENGHUNI
            Route::get('/dashboard', [
                TenantDashboardController::class,
                'index',
            ])->name('dashboard');


            // INFORMASI KAMAR
            Route::get('/kamar', [
                TenantRoomController::class,
                'index',
            ])->name('rooms.index');


            /*
            |--------------------------------------------------------------------------
            | LAYANAN ADMIN / PENGADUAN
            |--------------------------------------------------------------------------
            */


            // HALAMAN UTAMA LAYANAN ADMIN
            Route::get('/layanan-admin', [
                TenantComplaintController::class,
                'index',
            ])->name('complaints.index');


            // HALAMAN BARU UNTUK MEMBUAT PENGADUAN
            Route::get('/layanan-admin/buat', function () {

                $controller = app(
                    TenantComplaintController::class
                );

                $halaman = app()->call([
                    $controller,
                    'index',
                ]);

                // Menggunakan data yang sama dengan
                // halaman utama Layanan Admin.
                $data = $halaman->getData();

                return view(
                    'tenant.complaints.create',
                    $data
                );

            })->name('complaints.create');


            // MENYIMPAN PENGADUAN
            // TETAP MENGGUNAKAN CONTROLLER ASLI
            Route::post('/layanan-admin', [
                TenantComplaintController::class,
                'store',
            ])->name('complaints.store');


            /*
            |--------------------------------------------------------------------------
            | PORTAL PRIBADI
            |--------------------------------------------------------------------------
            */

            Route::get('/portal-pribadi', [
                TenantProfileController::class,
                'index',
            ])->name('profile.index');

        });

});


/*
|--------------------------------------------------------------------------
| PREVIEW INFORMASI KAMAR
| HANYA UNTUK PENGEMBANGAN LOKAL
|--------------------------------------------------------------------------
*/

if (app()->environment('local')) {

    Route::get('/preview-kamar', function () {

        $cabang = (object) [
            'id' => 1,
            'nama_cabang' => 'KostGo Standar',
        ];

        $penghuni = (object) [
            'id' => 8,
            'nama' => 'Penghuni KostGo',
            'tanggal_masuk' => '2026-10-28',
            'status' => 'aktif',
        ];

        $kamar = (object) [
            'id' => 12,
            'nomor_kamar' => 'A-03',
            'tipe_kamar' => 'Standar',
            'harga' => 850000,
            'status' => 'terisi',
            'keterangan' => 'Kamar contoh untuk preview desain.',
        ];

        $daftarKamar = collect([

            (object) [
                'id' => 8,
                'nomor_kamar' => 'A-01',
                'tipe_kamar' => 'Standar',
                'harga' => 850000,
                'status' => 'terisi',
            ],

            (object) [
                'id' => 10,
                'nomor_kamar' => 'A-02',
                'tipe_kamar' => 'Standar',
                'harga' => 850000,
                'status' => 'terisi',
            ],

            $kamar,

            (object) [
                'id' => 14,
                'nomor_kamar' => 'A-04',
                'tipe_kamar' => 'Premium',
                'harga' => 1250000,
                'status' => 'tersedia',
            ],

            (object) [
                'id' => 16,
                'nomor_kamar' => 'A-05',
                'tipe_kamar' => 'Eksklusif',
                'harga' => 1500000,
                'status' => 'terisi',
            ],

            (object) [
                'id' => 17,
                'nomor_kamar' => 'A-06',
                'tipe_kamar' => 'Standar',
                'harga' => 850000,
                'status' => 'perbaikan',
            ],

        ]);

        $jumlahKosong = $daftarKamar
            ->where('status', 'tersedia')
            ->count();

        $jumlahTerisi = $daftarKamar
            ->where('status', 'terisi')
            ->count();

        $jumlahPerbaikan = $daftarKamar
            ->where('status', 'perbaikan')
            ->count();

        return view('tenant.rooms.index', compact(
            'cabang',
            'penghuni',
            'kamar',
            'daftarKamar',
            'jumlahKosong',
            'jumlahTerisi',
            'jumlahPerbaikan'
        ));

    })->name('preview.kamar');

}
