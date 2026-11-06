
# KostGo

## Menjalankan aplikasi

Siapkan PHP, Composer, Node.js, dan database MySQL atau SQLite. Salin `.env.example` menjadi `.env`, isi pengaturan database, lalu atur `ADMIN_DEFAULT_PASSWORD` dan `OWNER_DEFAULT_PASSWORD` di `.env` (jangan masukkan password ke Git).

Jalankan setup awal satu kali:

```powershell
composer install
php artisan key:generate
php artisan migrate --seed
npm install
npm run build
```

Setelah setup selesai, untuk membuka aplikasi cukup jalankan:

```powershell
php artisan serve
```

Buka `http://127.0.0.1:8000` untuk halaman landing, lalu pilih **Login**. Setelah berhasil masuk, pengguna diarahkan ke dashboard sesuai perannya. Tombol **Keluar / ganti akun** mengakhiri sesi sebelum akun lain dapat digunakan.

## Akun bawaan

Seeder membuat akun admin `admin123` dan akun pemilik `flora`, `adit`, `rasya`, serta `dewanti`. Password akun admin dan semua akun pemilik dibaca dari variabel lokal `ADMIN_DEFAULT_PASSWORD` dan `OWNER_DEFAULT_PASSWORD` di `.env`. Penghuni masuk menggunakan email akun yang sudah terhubung ke data penghuni aktif.

Untuk membuat atau memperbarui akun admin/pemilik setelah setup awal, pastikan kedua variabel password tersebut sudah diatur di `.env`, lalu jalankan `php artisan db:seed --class=AccountSeeder`. Pendaftaran mandiri hanya tersedia untuk penghuni; `/admin/daftar` akan mengarahkan kembali ke halaman login karena akun admin dibuat melalui seeder, bukan pendaftaran publik.

Penghuni baru dapat membuat akun sendiri melalui tautan **Daftar akun penghuni** pada halaman login. Nama lengkap dan nama akun dipilih sendiri; username harus 3–30 karakter, hanya berisi huruf, angka, titik, atau garis bawah, dan tidak boleh diawali/diakhiri titik atau memakai nama `admin`, `official`, maupun `support`. Email harus valid dan berakhiran `@gmail.com`. Password harus 8–32 karakter tanpa spasi atau emoji, dengan huruf besar, huruf kecil, angka, dan simbol; password yang memuat username, kata `password`, atau urutan angka mudah ditebak ditolak. Aturan ini hanya berlaku untuk pendaftaran penghuni baru; akun admin/pemilik tetap menggunakan kredensial yang sudah disiapkan. Setelah daftar, admin perlu membuka **Data Penghuni → Tambah/Edit Penghuni** dan menghubungkan akun tersebut ke penghuni aktif serta kamarnya sebelum penghuni dapat login.

### Login Google dan Facebook

Login sosial bersifat opsional. Buat OAuth client di Google Cloud Console dan Meta for Developers. Pastikan `APP_URL` di `.env` sama persis dengan alamat aplikasi yang dibuka; untuk `php artisan serve` dengan port default, gunakan `APP_URL=http://127.0.0.1:8000`. Daftarkan callback URL berikut sebagai **Authorized redirect URI** / **Valid OAuth Redirect URI**:

- Google: `${APP_URL}/auth/google/callback`
- Facebook: `${APP_URL}/auth/facebook/callback`

Isi `GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET`, `FACEBOOK_CLIENT_ID`, dan `FACEBOOK_CLIENT_SECRET` di `.env`. Nilai redirect URL dapat memakai default dari `APP_URL` atau diatur lewat `GOOGLE_REDIRECT_URI` dan `FACEBOOK_REDIRECT_URI`. Jangan commit atau bagikan kredensial tersebut. Setelah mengubah `.env`, jalankan `php artisan config:clear` (atau buat ulang config cache di production). Tombol hanya ditampilkan untuk provider yang sudah memiliki konfigurasi lengkap.

Login sosial hanya berlaku untuk akun penghuni. Pendaftaran melalui provider membuat akun penghuni baru, tetapi admin tetap harus menghubungkannya ke data penghuni aktif dan kamar sebelum akun bisa masuk ke portal. Akun admin dan pemilik tetap menggunakan form login biasa.

Nomor kamar dibuat otomatis berdasarkan tipe: Standar menggunakan `A-01`, `A-02`, dan seterusnya; Premium menggunakan `B-01`, `B-02`, dan seterusnya; Eksklusif menggunakan `C-01`, `C-02`, dan seterusnya. Harga dan fasilitas ditetapkan otomatis: Standar Rp1.000.000 (kamar mandi luar, kasur, lemari pakaian, meja belajar); Premium Rp1.200.000 (kamar mandi dalam, kasur, AC, lemari pakaian, Wi-Fi, meja belajar); Eksklusif Rp1.500.000 (kamar mandi dalam, Wi-Fi, lemari pakaian, kasur, listrik, meja belajar). Migrasi akan menyesuaikan nomor, harga, dan fasilitas kamar lama menurut tipenya tanpa mengubah relasi penghuni.

Jangan bagikan atau commit file `.env`. Password bawaan yang sederhana sebaiknya hanya dipakai untuk penggunaan lokal/demo.
