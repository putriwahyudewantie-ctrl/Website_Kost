# KostGo — Sistem Informasi Manajemen & Kasir Kost Modern
> **Tugas Ujian Akhir Semester (UAS) Kelompok**  
> Diadaptasi dari model arsitektur dan pengalaman pengguna layanan SaaS: **[ResikGo](https://resikgo.com/)** (*Aplikasi Kasir Laundry Terlengkap di Indonesia*).

---

## 👥 Profil Tim Pengembang (Tugas UAS)

| No | Nama Mahasiswa | NIM | Peran / Jobdesk |
|---|---|---|---|
| 1 | **[Nama Mahasiswa 1 - Ketua]** | `[NIM Mahasiswa 1]` | Project Manager, System Architecture & User Flow |
| 2 | **[Nama Mahasiswa 2]** | `[NIM Mahasiswa 2]` | Frontend Developer & Responsive Web Styling |
| 3 | **[Nama Mahasiswa 3]** | `[NIM Mahasiswa 3]` | Logika POS Kasir, Kalkulator Listrik & WhatsApp Otomasi |
| 4 | **[Nama Mahasiswa 4]** | `[NIM Mahasiswa 4]` | Dokumentasi Laporan, Testing & Skenario Presentasi |

- **Mata Kuliah**: Pemrograman Web / Rekayasa Perangkat Lunak  
- **Dosen Pengampu**: `[Nama Dosen Pengampu]`  
- **Program Studi / Fakultas**: Teknik Informatika / Sistem Informasi  
- **Tahun Akademik**: 2025/2026  

---

## 📌 Latar Belakang Masalah & Solusi

Banyak pemilik kos-kosan (*juragan kost*) di Indonesia masih mengelola propertinya secara manual menggunakan buku catatan fisik atau spreadsheet sederhana. Hal ini menimbulkan berbagai masalah:
1. **Penagihan Sewa Terlambat**: Pemilik sering sungkan atau lupa menagih saat sewa jatuh tempo.
2. **Kekeliruan Menghitung Meteran Listrik**: Sulit mengkalkulasi pemakaian kWh bulanan kamar secara akurat dan transparan.
3. **Ketiadaan Bukti Bayar Resmi**: Kuitansi manual sering hilang dan tidak memiliki arsip digital.
4. **Kesulitan Memantau Okupansi**: Pemilik yang memiliki banyak kamar atau multi-cabang kesulitan mengetahui ketersediaan kamar kosong secara real-time.

### Solusi: KostGo
Mengambil inspirasi dari **ResikGo** yang sukses mendigitalisasi operasional laundry di Indonesia, **KostGo** mengadaptasi model tersebut menjadi ekosistem digital untuk bisnis kos-kosan:
- Sistem kasir kilat & kuitansi resmi digital (QRIS & Transfer).
- Pencatatan meteran listrik per kamar dengan kalkulasi kWh otomatis.
- Notifikasi pengingat jatuh tempo via WhatsApp otomatis tanpa perlu simpan kontak.
- Pemantauan status kamar & tingkat okupansi secara visual dan real-time.

---

## 🔄 Pemetaan Elemen (Benchmark: ResikGo ➔ KostGo)

| Bagian ResikGo (Kasir Laundry) | Adaptasi pada KostGo (Kasir & Manajemen Kost) |
|---|---|
| **POS Kasir Laundry & Kiloan** | **POS Kasir Sewa Kost & Deposit** |
| **Integrasi Antar-Jemput Lintasena Express** | **Pencatatan Meteran Listrik & Air per Kamar** |
| **Notifikasi Status Cucian via WhatsApp** | **Pengingat Jatuh Tempo & Tagihan via WhatsApp** |
| **Manajemen Inventori & Deterjen** | **Manajemen Status Kamar & Okupansi Real-time** |
| **Membership & Poin Pelanggan** | **Arsip KTP, Data Kontak Darurat & Kontrak Sewa** |
| **Review & Rating Outlet** | **Tiket Komplain & Pelaporan Kerusakan Fasilitas** |
| **Laporan Omzet & Keuangan Laundry** | **Laporan Pemasukan Sewa, Operasional & Laba Bersih** |
| **Paket Harga: Free, Starter, Pro, Enterprise** | **Paket Harga: Free, Starter, Juragan Pro, Enterprise** |

---

## 💻 Teknologi yang Digunakan

Proyek ini dibangun menggunakan arsitektur web modern berbasis framework **Laravel**:
- **Framework**: Laravel 12 (PHP 8.2+)
- **Templating Engine**: Laravel Blade (`resources/views/landing.blade.php`, `resources/views/dashboard.blade.php`)
- **Database**: SQLite (default zero-configuration, siap pakai) / MySQL (XAMPP)
- **Styling**: Tailwind CSS (CDN) + Custom CSS Glassmorphism
- **Icons**: Lucide Icons
- **Version Control**: Git & GitHub Repository

---

## 📂 Struktur Berkas Proyek Laravel

```
d:\web kost/
│
├── app/
│   └── Http/Controllers/
│       └── KostController.php       # Controller untuk landing & dashboard
├── config/                         # Konfigurasi sistem Laravel
├── database/
│   └── database.sqlite             # Database SQLite lokal
├── public/
│   └── assets/
│       ├── css/style.css           # Styling kustom, glassmorphism, print nota
│       └── js/
│           ├── main.js             # Skrip interaktif landing (tabs, toggle harga)
│           └── app.js              # Prototype logika kasir kost & WhatsApp
├── resources/
│   └── views/
│       ├── landing.blade.php       # View landing page (mirip ResikGo)
│       └── dashboard.blade.php     # View mini-dashboard kasir kost
├── routes/
│   └── web.php                     # Rute URL aplikasi
├── .env                            # Konfigurasi lingkungan & database
└── README.md                       # Dokumentasi laporan tugas UAS
```

---

## 🚀 Cara Menjalankan Aplikasi Laravel

1. Buka terminal (Command Prompt / PowerShell) di folder proyek:
   ```bash
   cd "D:\web kost"
   ```
2. Jalankan development server bawaan Laravel:
   ```bash
   php artisan serve
   ```
3. Buka browser dan akses alamat:
   - **Landing Page**: [http://127.0.0.1:8000](http://127.0.0.1:8000)
   - **Dashboard Kasir Kost**: [http://127.0.0.1:8000/dashboard](http://127.0.0.1:8000/dashboard)

---

## 🐙 Cara Menghubungkan ke GitHub

1. Buat repository baru di [GitHub](https://github.com/new) (misal bernama `web-kost`), biarkan kosong tanpa README.
2. Di terminal folder `D:\web kost`, jalankan:
   ```bash
   git remote add origin https://github.com/USERNAME-GITHUB/web-kost.git
   git branch -M main
   git push -u origin main
   ```
3. Seluruh kode Laravel dan tampilan web akan terunggah secara rapi ke akun GitHub Anda.

---

## 🎯 Skenario Demo Presentasi di Depan Dosen Penguji

1. **Demonstrasi Landing Page (`/`)**:
   - Tunjukkan bagian **Hero Section** dengan 4 tab interaktif (*Status Kamar*, *Kasir & Kwitansi*, *Notifikasi WA*, *Laporan Finansial*).
   - Tunjukkan tombol toggle **Bulanan vs Tahunan** di bagian paket harga (harga otomatis berubah dengan potongan diskon 20%).
   - Tunjukkan bagian **FAQ** accordion dan **Profil Tim Tugas UAS**.
   - Tunjukkan fitur **Dark Mode / Light Mode** dengan menekan tombol ikon bulan/matahari di navigasi atas.

2. **Demonstrasi Mini-Dashboard Kasir (`/dashboard`)**:
   - **Filter Kamar**: Klik filter *"Terisi"*, *"Kosong"*, atau *"Jatuh Tempo"*.
   - **Pencarian Cepat**: Ketik nomor kamar (contoh: `101`) atau nama penghuni di bilah pencarian.
   - **Simulasi Bayar Kasir**: Klik tombol **"Bayar Kasir"** pada Kamar 101 atau 102. Pilih metode bayar (QRIS / Tunai / Transfer), lalu klik *"Konfirmasi Lunas"*. Kuitansi digital resmi dengan rincian biaya sewa + listrik akan langsung muncul dan siap dicetak!
   - **Simulasi Pengingat WhatsApp**: Klik tombol **"Kirim WA"** (ikon chat hijau). Sistem akan memunculkan preview teks penagihan sopan lengkap dengan rincian biaya dan link pembayaran yang siap dikirim langsung.
   - **Simulasi Catat Meteran Listrik**: Klik tombol **"Meteran Listrik"** (ikon petir kuning). Masukkan angka meteran baru dan lihat bagaimana sistem otomatis menghitung selisih kWh dikali tarif Rp 1.500.
   - **Reset Demo**: Jika data demo ingin dikembalikan ke kondisi semula saat berganti giliran penguji, cukup klik tombol merah *"Reset Demo"*.

---

## 📄 Lisensi
Proyek ini dibuat untuk tujuan akademik dan pemenuhan Tugas Ujian Akhir Semester (UAS). Bebas digunakan, dimodifikasi, dan dikembangkan lebih lanjut.
