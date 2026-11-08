<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Pengaduan | KostGo</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <script>
        try {
            document.documentElement.dataset.theme =
                localStorage.getItem('kostgo-elegant-cream-v1') === 'dark'
                    ? 'dark' : 'light';
        } catch (e) {
            document.documentElement.dataset.theme = 'light';
        }
    </script> 

    @vite(['resources/css/bootstrap.css', 'resources/css/tenant/header.css', 'resources/js/app.js', 'resources/css/tenant/mobile-menu.css', 'resources/css/tenant/complaints/create.css'])
</head>

<body>

@php
    $namaPenghuni = $penghuni->nama ?? 'Penghuni KostGo';
    $namaCabang = $cabang->nama_cabang ?? 'Cabang KostGo';
    $nomorKamar = $kamar->nomor_kamar ?? '-';
@endphp

<!-- ICONS -->

<svg xmlns="http://www.w3.org/2000/svg" style="display:none">

    <symbol id="i-home" viewBox="0 0 24 24">
        <path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1z"/>
        <path d="M9 21v-8h6v8"/>
    </symbol>

    <symbol id="i-arrow" viewBox="0 0 24 24">
        <path d="m12 19-7-7 7-7M5 12h14"/>
    </symbol>

    <symbol id="i-image" viewBox="0 0 24 24">
        <rect x="3" y="3" width="18" height="18" rx="3"/>
        <circle cx="8.5" cy="8.5" r="1.5"/>
        <path d="m3 17 6-6 8 8"/>
    </symbol>

    <symbol id="i-send" viewBox="0 0 24 24">
        <path d="m22 2-7 20-4-9-9-4Z"/>
        <path d="M22 2 11 13"/>
    </symbol>

    <symbol id="i-moon" viewBox="0 0 24 24">
        <path d="M20.9 13A9 9 0 0 1 11 3.1 9 9 0 1 0 20.9 13Z"/>
    </symbol>

    <symbol id="i-sun" viewBox="0 0 24 24">
        <circle cx="12" cy="12" r="4"/>
        <path d="M12 2v2m0 16v2M4.93 4.93l1.42 1.42m11.3 11.3 1.42 1.42M2 12h2m16 0h2M4.93 19.07l1.42-1.42m11.3-11.3 1.42-1.42"/>
    </symbol>

</svg>

<!-- HEADER -->

<header class="header">
    <div class="header-inner">

        <a href="{{ route('tenant.complaints.index') }}" class="brand">
            <span class="brand-mark">
                <svg class="icon">
                    <use href="#i-home"/>
                </svg>
            </span>

            <span>
                <strong>KostGo.</strong>
                <small>Resident Space</small>
            </span>
        </a>

        <div class="header-actions">
            @include('tenant.mobile-menu')

            <a
                href="{{ route('tenant.complaints.index') }}"
                class="back-btn"
            >
                <svg class="icon">
                    <use href="#i-arrow"/>
                </svg>

                <span class="back-label">
                    Kembali ke Layanan Admin
                </span>
            </a>

            <button
                id="themeToggle"
                class="theme-btn"
                type="button"
                aria-label="Ganti tema"
            >
                <svg class="icon">
                    <use id="themeIcon" href="#i-moon"/>
                </svg>
            </button>

        </div>

    </div>
</header>

<!-- CONTENT -->

<main class="container">

    <div class="page-head">

        <div class="eyebrow">
            RESIDENT SUPPORT / NEW REPORT
        </div>

        <h1>Buat Pengaduan Baru.</h1>

        <p>
            Jelaskan masalah yang kamu alami agar
            pengelola dapat menindaklanjutinya.
        </p>

        <span class="location">
            {{ $namaCabang }} · Kamar {{ $nomorKamar }}
        </span>

    </div>

    <!-- VALIDATION ERRORS -->

    @if($errors->any())
        <div class="notice" role="alert">
            Periksa kembali data pengaduan.
            Ada informasi yang belum sesuai.
        </div>
    @endif

    <!-- FORM LAYOUT -->

    <div class="form-layout">

        <section class="panel">

            <h2>Detail pengaduan</h2>

            <p class="panel-sub">
                Isi informasi di bawah dengan jelas dan lengkap.
            </p>

            <form
                id="complaintForm"
                action="{{ route('tenant.complaints.store') }}"
                method="POST"
                enctype="multipart/form-data"
            >
                @csrf

                <!-- JUDUL -->

                <div class="field">

                    <label for="judul">
                        Judul Pengaduan
                    </label>

                    <input
                        type="text"
                        id="judul"
                        name="judul"
                        minlength="5"
                        maxlength="150"
                        value="{{ old('judul') }}"
                        placeholder="Contoh: Keran kamar mandi bocor"
                        required
                    >

                    @error('judul')
                        <span class="error">{{ $message }}</span>
                    @enderror

                </div>

                <!-- DESKRIPSI -->

                <div class="field">

                    <label for="isi_pengaduan">
                        Jelaskan Kendala
                    </label>

                    <textarea
                        id="isi_pengaduan"
                        name="isi_pengaduan"
                        minlength="10"
                        maxlength="3000"
                        placeholder="Jelaskan masalah, lokasi kejadian, dan sejak kapan terjadi..."
                        required
                    >{{ old('isi_pengaduan') }}</textarea>

                    <span class="hint">
                        Minimal 10 karakter, maksimal 3.000 karakter.
                    </span>

                    @error('isi_pengaduan')
                        <span class="error">{{ $message }}</span>
                    @enderror

                </div>

                <!-- FOTO BUKTI -->

                <div class="field">

                    <label for="foto_bukti">
                        Foto Bukti (Opsional)
                    </label>

                    <div class="upload-line">

                        <div class="upload-info">

                            <span class="upload-icon">
                                <svg class="icon">
                                    <use href="#i-image"/>
                                </svg>
                            </span>

                            <span>
                                <strong>Lampirkan foto</strong>
                                <small>
                                    JPG, PNG, WebP · Maksimal 2 MB
                                </small>
                            </span>

                        </div>

                        <div>

                            <input
                                id="foto_bukti"
                                class="file-input"
                                type="file"
                                name="foto_bukti"
                                accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                            >

                            <label for="foto_bukti" class="choose">
                                Pilih Foto
                            </label>

                        </div>

                    </div>

                    <!-- PREVIEW FOTO -->

                    <div class="preview" id="photoPreview">

                        <img
                            id="previewImage"
                            alt="Pratinjau foto bukti"
                        >

                        <div class="preview-footer">

                            <span
                                class="filename"
                                id="fileName"
                            ></span>

                            <button
                                type="button"
                                class="remove"
                                id="removePhoto"
                            >
                                Hapus Foto
                            </button>

                        </div>

                    </div>

                    <span
                        class="error"
                        id="photoError"
                        role="alert"
                        style="display:none"
                    ></span>

                    @error('foto_bukti')
                        <span class="error">
                            {{ $message }}
                        </span>
                    @enderror

                </div>

                <!-- SUBMIT -->

                <button
                    class="submit"
                    type="submit"
                    id="submitButton"
                >
                    <svg class="icon">
                        <use href="#i-send"/>
                    </svg>

                    <span id="submitText">
                        Kirim Pengaduan
                    </span>

                </button>

            </form>

        </section>

        <!-- TIPS -->

        <aside class="tips">

            <h3>Sebelum mengirim</h3>

            <p>
                <strong>
                    01. Tulis masalah yang spesifik.
                </strong>
                Misalnya AC tidak dingin atau keran bocor.
            </p>

            <p>
                <strong>
                    02. Jelaskan lokasi dan waktunya.
                </strong>
                Agar pengelola lebih mudah memahami kondisi.
            </p>

            <p>
                <strong>
                    03. Tambahkan foto jika ada.
                </strong>
                Foto membantu memperjelas laporan.
            </p>

            <p>
                Setelah laporan dikirim, kamu dapat melihat
                statusnya di halaman Layanan Admin.
            </p>

        </aside>

    </div>

</main>

<!-- FOOTER -->

<footer class="footer">
    &copy; {{ date('Y') }} KostGo
</footer>

<!-- JAVASCRIPT -->

<script>
(function () {

    /* DARK / LIGHT MODE */

    const themeButton = document.getElementById('themeToggle');
    const themeIcon = document.getElementById('themeIcon');
    const themeKey = 'kostgo-elegant-cream-v1';

    function updateIcon() {
        const dark =
            document.documentElement.dataset.theme === 'dark';

        if (themeIcon) {
            themeIcon.setAttribute(
                'href',
                dark ? '#i-sun' : '#i-moon'
            );
        }

        if (themeButton) {
            themeButton.setAttribute(
                'aria-label',
                dark
                    ? 'Aktifkan mode terang'
                    : 'Aktifkan mode gelap'
            );
        }
    }

    if (themeButton) {

        themeButton.addEventListener('click', function () {

            const next =
                document.documentElement.dataset.theme === 'dark'
                    ? 'light' : 'dark';

            document.documentElement.dataset.theme = next;

            try {
                localStorage.setItem(themeKey, next);
            } catch (e) {}

            updateIcon();
        });

    }

    updateIcon();

    /* FILE UPLOAD */

    const fileInput = document.getElementById('foto_bukti');
    const preview = document.getElementById('photoPreview');
    const previewImage = document.getElementById('previewImage');
    const fileName = document.getElementById('fileName');
    const removePhoto = document.getElementById('removePhoto');
    const photoError = document.getElementById('photoError');

    const form = document.getElementById('complaintForm');
    const submitButton = document.getElementById('submitButton');
    const submitText = document.getElementById('submitText');

    let objectUrl = null;

    function clearPhoto() {

        fileInput.value = '';
        preview.classList.remove('visible');
        previewImage.removeAttribute('src');
        fileName.textContent = '';

        photoError.style.display = 'none';
        photoError.textContent = '';

        if (objectUrl) {
            URL.revokeObjectURL(objectUrl);
            objectUrl = null;
        }
    }

    fileInput.addEventListener('change', function () {

        if (objectUrl) {
            URL.revokeObjectURL(objectUrl);
            objectUrl = null;
        }

        const file = fileInput.files[0];

        if (!file) {
            clearPhoto();
            return;
        }

        const validTypes = [
            'image/jpeg',
            'image/png',
            'image/webp'
        ];

        if (
            !validTypes.includes(file.type) ||
            file.size > 2 * 1024 * 1024
        ) {
            clearPhoto();

            photoError.textContent =
                'Gunakan JPG, PNG, atau WebP maksimal 2 MB.';

            photoError.style.display = 'block';

            return;
        }

        objectUrl = URL.createObjectURL(file);

        previewImage.src = objectUrl;
        fileName.textContent = file.name;

        preview.classList.add('visible');
        photoError.style.display = 'none';
        photoError.textContent = '';
    });

    removePhoto.addEventListener('click', clearPhoto);

    /* KIRIM FORM */

    form.addEventListener('submit', function (event) {

        if (!form.checkValidity()) {
            return;
        }

        if (submitButton.disabled) {
            event.preventDefault();
            return;
        }

        submitButton.disabled = true;
        submitText.textContent = 'Mengirim Pengaduan...';
    });

    window.addEventListener('pageshow', function () {
        submitButton.disabled = false;
        submitText.textContent = 'Kirim Pengaduan';
    });

})();
</script>

</body>
</html>
