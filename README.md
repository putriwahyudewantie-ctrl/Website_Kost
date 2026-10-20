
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

Penghuni baru dapat membuat akun sendiri melalui tautan **Daftar akun penghuni** pada halaman login. Nama lengkap dan nama akun dipilih sendiri, bagian nama alamat email bebas selama email valid dan berakhiran `@gmail.com`, dan password juga dibuat sendiri (minimal enam karakter). Kredensial ini terpisah dari akun admin/pemilik. Setelah daftar, admin perlu membuka **Data Penghuni → Tambah/Edit Penghuni** dan menghubungkan akun tersebut ke penghuni aktif serta kamarnya sebelum penghuni dapat login.

Jangan bagikan atau commit file `.env`. Password bawaan yang sederhana sebaiknya hanya dipakai untuk penggunaan lokal/demo.
