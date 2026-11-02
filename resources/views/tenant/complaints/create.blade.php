
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Pengaduan | KostGo</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <script>
        try {
            document.documentElement.dataset.theme =
                localStorage.getItem('kostgo-elegant-cream-v1') === 'dark'
                    ? 'dark' : 'light';
        } catch (e) {
            document.documentElement.dataset.theme = 'light';
        }
    </script>

    <style>
        /* KOSTGO ELEGANT SOFT CREAM */

        :root {
            color-scheme: light;
            --bg: #F2EDE6;
            --card: #FFFCF8;
            --sidebar: #F8F3ED;
            --text: #393630;
            --muted: #756D64;
            --line: #E4D9CC;
            --primary: #B69F85;
            --primary-dark: #655545;
            --accent: #655545;
            --mint: #EDE3D7;
            --input: #F9F5F0;
            --shadow: 0 10px 28px rgba(61,50,39,.08);
        }

        :root[data-theme="dark"] {
            color-scheme: dark;
            --bg: #302E2B;
            --card: #403B36;
            --sidebar: #37332F;
            --text: #F4EDE4;
            --muted: #C9BBAB;
            --line: #62574B;
            --primary: #D7BFA3;
            --primary-dark: #E8D3BB;
            --accent: #E8D3BB;
            --mint: #51483F;
            --input: #37322E;
            --shadow: 0 10px 28px rgba(0,0,0,.12);
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            color: var(--text);
            background: var(--bg);
            font: 14px/1.6 'DM Sans', sans-serif;
        }

        h1, h2, h3, p {
            margin: 0;
        }

        h1, h2, h3 {
            font-family: 'Manrope', sans-serif;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        button, input, textarea {
            font: inherit;
        }

        button {
            cursor: pointer;
        }

        .icon {
            width: 20px;
            height: 20px;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.8;
            stroke-linecap: round;
            stroke-linejoin: round;
            flex: none;
        }

        /* HEADER */

        .header {
            height: 82px;
            border-bottom: 1px solid var(--line);
            background: var(--card);
        }

        .header-inner {
            max-width: 1160px;
            height: 100%;
            margin: auto;
            padding: 0 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .brand-mark {
            width: 43px;
            height: 43px;
            display: grid;
            place-items: center;
            background: #E1D3C2;
            color: #544739;
            border-radius: 14px;
        }

        .brand strong {
            display: block;
            font: 800 20px 'Manrope', sans-serif;
            letter-spacing: -1px;
        }

        .brand small {
            display: block;
            color: var(--muted);
            font-size: 11px;
        }

        .header-actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .back-btn {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            padding: 10px 14px;
            border-radius: 12px;
            border: 1px solid var(--line);
            background: var(--card);
            color: var(--text);
            font-size: 12px;
            font-weight: 800;
            transition: .2s;
        }

        .back-btn:hover {
            background: var(--mint);
        }

        .theme-btn {
            display: grid;
            place-items: center;
            width: 41px;
            height: 41px;
            border: 1px solid var(--line);
            background: var(--card);
            color: var(--text);
            border-radius: 12px;
            transition: .2s;
        }

        .theme-btn:hover {
            background: var(--mint);
        }

        /* MAIN CONTENT */

        .container {
            max-width: 900px;
            margin: auto;
            padding: 40px 24px 75px;
        }

        .eyebrow {
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 2px;
            color: var(--primary-dark);
        }

        .page-head h1 {
            font-size: clamp(28px,3.5vw,39px);
            letter-spacing: -1.5px;
            margin: 8px 0;
            line-height: 1.3;
        }

        .page-head p {
            color: var(--muted);
        }

        .location {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-top: 17px;
            padding: 8px 13px;
            border-radius: 30px;
            background: var(--mint);
            color: var(--accent);
            font-size: 11px;
            font-weight: 800;
        }

        /* FORM LAYOUT */

        .form-layout {
            display: grid;
            grid-template-columns: minmax(0,1.65fr) minmax(220px,.8fr);
            align-items: start;
            gap: 20px;
            margin-top: 28px;
        }

        .panel {
            padding: 27px;
            border: 1px solid var(--line);
            border-radius: 22px;
            background: var(--card);
            box-shadow: var(--shadow);
        }

        .panel h2 {
            font-size: 18px;
            margin-bottom: 5px;
        }

        .panel-sub {
            color: var(--muted);
            font-size: 12px;
            margin-bottom: 24px;
        }

        /* FORM FIELDS */

        .field {
            margin-bottom: 22px;
        }

        .field label {
            display: block;
            margin-bottom: 8px;
            font-size: 12px;
            font-weight: 800;
        }

        .field input[type="text"],
        .field textarea {
            width: 100%;
            border-radius: 12px;
            border: 1px solid var(--line);
            background: var(--input);
            color: var(--text);
            padding: 13px 15px;
            font-size: 13px;
            outline: none;
            transition: .2s;
        }

        .field input[type="text"]:focus,
        .field textarea:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(182,159,133,.18);
        }

        .field textarea {
            min-height: 160px;
            resize: vertical;
        }

        .field input::placeholder,
        .field textarea::placeholder {
            color: var(--muted);
            opacity: .85;
        }

        .hint {
            display: block;
            margin-top: 7px;
            color: var(--muted);
            font-size: 11px;
        }

        .error {
            display: block;
            margin-top: 7px;
            color: #B9544D;
            font-size: 11px;
            font-weight: 700;
        }

        :root[data-theme="dark"] .error {
            color: #F2A8A0;
        }

        /* UPLOAD FOTO */

        .upload-line {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
            padding: 15px;
            border: 1px dashed var(--primary);
            border-radius: 13px;
            background: var(--input);
        }

        .upload-info {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .upload-icon {
            width: 42px;
            height: 42px;
            display: grid;
            place-items: center;
            background: var(--mint);
            color: var(--primary-dark);
            border-radius: 12px;
        }

        .upload-info strong {
            display: block;
            font-size: 12px;
        }

        .upload-info small {
            display: block;
            color: var(--muted);
            font-size: 10px;
        }

        .file-input {
            position: absolute;
            width: 1px;
            height: 1px;
            opacity: 0;
        }

        .file-input:focus-visible + .choose {
            outline: 3px solid var(--primary);
            outline-offset: 3px;
        }

        .choose {
            display: inline-flex;
            align-items: center;
            padding: 9px 13px;
            border-radius: 9px;
            border: 1px solid var(--line);
            background: var(--card);
            color: var(--text);
            font-size: 11px;
            font-weight: 800;
            cursor: pointer;
            transition: .2s;
        }

        .choose:hover {
            background: var(--mint);
        }

        /* PREVIEW FOTO */

        .preview {
            display: none;
            padding: 14px;
            margin-top: 12px;
            border-radius: 12px;
            background: var(--mint);
        }

        .preview.visible {
            display: block;
        }

        .preview img {
            display: block;
            max-width: 100%;
            max-height: 250px;
            object-fit: contain;
            border-radius: 9px;
            margin-bottom: 10px;
        }

        .preview-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .filename {
            font-size: 11px;
            color: var(--muted);
            overflow-wrap: anywhere;
        }

        .remove {
            padding: 7px 11px;
            border-radius: 8px;
            border: 1px solid var(--line);
            background: var(--card);
            color: var(--text);
            font-size: 11px;
        }

        .remove:hover {
            background: var(--bg);
        }

        /* SUBMIT BUTTON */

        .submit {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            width: 100%;
            padding: 14px 18px;
            border: 0;
            border-radius: 12px;
            background: #786451;
            color: #FFFFFF;
            font-size: 13px;
            font-weight: 800;
            transition: .2s;
        }

        .submit:hover {
            background: #5E4D3E;
            transform: translateY(-1px);
        }

        .submit:disabled {
            opacity: .7;
            cursor: wait;
            transform: none;
        }

        :root[data-theme="dark"] .submit {
            background: #C7AD90;
            color: #302A25;
        }

        :root[data-theme="dark"] .submit:hover {
            background: #E0C9AD;
        }

        /* TIPS */

        .tips {
            padding: 23px;
            border: 1px solid var(--line);
            background: var(--mint);
            border-radius: 20px;
        }

        .tips h3 {
            font-size: 15px;
            margin-bottom: 12px;
        }

        .tips p {
            font-size: 12px;
            color: var(--muted);
            margin-bottom: 12px;
        }

        .tips strong {
            color: var(--text);
        }

        .tips p:last-child {
            margin-bottom: 0;
        }

        /* ERROR NOTICE */

        .notice {
            padding: 13px 16px;
            margin: 18px 0 0;
            border-radius: 12px;
            background: #F7EBD8;
            color: #926B35;
            font-size: 12px;
        }

        :root[data-theme="dark"] .notice {
            background: #594A34;
            color: #F3D5A1;
        }

        /* FOOTER */

        .footer {
            padding: 24px;
            text-align: center;
            border-top: 1px solid var(--line);
            color: var(--muted);
            font-size: 11px;
        }

        :root[data-theme="dark"] .brand-mark {
            background: #6A5949;
            color: #F7EBDD;
        }

        a:focus-visible,
        button:focus-visible {
            outline: 3px solid var(--primary);
            outline-offset: 3px;
        }

        /* RESPONSIVE */

        @media(max-width:760px) {
            .form-layout {
                grid-template-columns: 1fr;
            }

            .container {
                padding: 28px 16px 60px;
            }

            .panel {
                padding: 21px;
            }

            .header-inner {
                padding: 0 16px;
            }
        }

        @media(max-width:490px) {
            .back-label {
                display: none;
            }

            .back-btn {
                padding: 10px;
            }

            .brand strong {
                font-size: 17px;
            }
        }
    </style>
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
    &copy; {{ date('Y') }} KostGo.
    Resident Support · {{ $namaPenghuni }}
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
