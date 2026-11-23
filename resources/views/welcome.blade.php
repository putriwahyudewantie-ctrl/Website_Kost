    <!DOCTYPE html>
    <html lang="id" data-theme="light">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="theme-color" content="#f3f6ed">
        <meta name="description" content="Kelola bisnis kost lebih rapi dengan KostGo. Pantau kamar, tagihan, pembayaran, dan laporan dalam satu tempat.">
        <link rel="icon" type="image/png" href="{{ asset('assets/favicon.png') }}">
        <title>KostGo | Sistem Kasir &amp; Kost Modern</title>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
        <style>
            :root {
                color-scheme: light;
                --page: #f3f6ed;
                --header: #fffef9;
                --surface: #fffef9;
                --surface-hover: #e8efdf;
                --text: #243126;
                --muted: #50604f;
                --subtle: #586a56;
                --line: rgba(44, 71, 43, .16);
                --purple: #315c2b;
                --green: #3e7137;
            }

            :root[data-theme="dark"] {
                color-scheme: dark;
                --page: #161d17;
                --header: #202a21;
                --surface: #202a21;
                --surface-hover: #2b3a2c;
                --text: #eff5e9;
                --muted: #c5d3c0;
                --subtle: #b9cbb3;
                --line: rgba(232, 245, 225, .18);
                --purple: #a8c89c;
                --green: #bed8b5;
            }

            * { box-sizing: border-box; }
            html { scroll-behavior: smooth; }
            body {
                min-width: 320px;
                margin: 0;
                background: var(--page);
                color: var(--text);
                font-family: 'Inter', sans-serif;
                font-weight: 500;
                line-height: 1.6;
                -webkit-font-smoothing: antialiased;
            }
            a { color: inherit; text-decoration: none; }
            button { color: inherit; font: inherit; }
            a:focus-visible, button:focus-visible, summary:focus-visible {
                outline: 3px solid #5b8b4e;
                outline-offset: 4px;
            }
            .site-header {
                position: sticky;
                z-index: 5;
                top: 0;
                height: 84px;
                border-bottom: 1px solid var(--line);
                background: var(--header);
            }
            .header-inner {
                width: min(100% - 48px, 1276px);
                height: 100%;
                margin: 0 auto;
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 28px;
            }
            .brand {
                display: inline-flex;
                flex: 0 0 auto;
                align-items: center;
                gap: 12px;
                font-family: 'Plus Jakarta Sans', sans-serif;
                font-size: 23px;
                font-weight: 800;
                letter-spacing: -.9px;
            }
            h1, h2, h3, h4 {
                font-family: 'Plus Jakarta Sans', sans-serif;
                font-weight: 800;
                letter-spacing: -.025em;
            }
            .brand-mark {
                width: 47px;
                height: 47px;
                display: grid;
                place-items: center;
                border-radius: 16px;
                background: linear-gradient(145deg, #4b7c42, #294c2c);
                box-shadow: 0 7px 22px rgba(0, 0, 0, .18);
                color: #fff;
            }
            .brand-mark svg { width: 24px; height: 24px; }
            .brand-caption {
                display: block;
                margin-top: -3px;
                color: var(--subtle);
                font-family: 'Inter', sans-serif;
                font-size: 10px;
                font-weight: 500;
                letter-spacing: 0;
            }
            .main-nav {
                display: flex;
                align-items: center;
                gap: 32px;
                color: var(--muted);
                font-size: 15px;
                font-weight: 600;
            }
            .main-nav a:hover { color: var(--text); }
            .header-actions { display: flex; align-items: center; gap: 12px; }
            .theme-toggle, .login-button, .register-button {
                min-height: 42px;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                border: 1px solid var(--line);
                border-radius: 14px;
            }
            .theme-toggle {
                width: 42px;
                background: transparent;
                color: var(--muted);
                cursor: pointer;
            }
            .theme-toggle svg { width: 19px; height: 19px; }
            .login-button {
                gap: 9px;
                padding: 0 19px;
                border-color: transparent;
                background: linear-gradient(135deg, #477b3d, #315c2b);
                box-shadow: 0 5px 14px rgba(0, 0, 0, .16);
                color: #fff;
                font-weight: 700;
            }
            .login-button svg { width: 17px; height: 17px; }
            .register-button {
                padding: 0 16px;
                border-color: var(--line);
                background: transparent;
                color: var(--text);
                font-weight: 700;
            }
            .register-button:hover {
                border-color: rgba(23, 23, 23, .4);
                background: var(--surface-hover);
            }
            .hero {
                min-height: 560px;
                padding: 0 20px;
                display: flex;
                align-items: center;
                justify-content: center;
                overflow: hidden;
                background:
                    linear-gradient(rgba(22, 42, 24, .52), rgba(22, 42, 24, .4)),
                    url('/assets/kost-background.png') center 48% / cover no-repeat;
                text-align: center;
            }
            .hero-content {  
                width: min(100%, 880px);
                margin: 0 auto;
                padding: 40px 0; 
            }
            .hero h1 {
                margin: 0 auto 22px;
                color: #fffef7;
                font-family: 'Plus Jakarta Sans', sans-serif;
                font-size: clamp(42px, 5.2vw, 66px);
                font-weight: 800;
                letter-spacing: -3.7px;
                line-height: .99;
            }
            .hero h1 span {
                display: block;
                padding-top: 4px;
                color: #fffef7;
            }
            .hero-guidance {
                max-width: 650px;
                margin: 20px auto 0;
                color: #fffef7;
                font-size: clamp(13px, 1.5vw, 16px);
                line-height: 1.7;
                text-shadow: 0 1px 5px rgba(0, 0, 0, .35);
            }
            .preview-nav {
                margin-top: 46px;
                width: min(100%, 600px);
                min-height: 72px;
                margin: 0 auto;
                padding: 9px;
                display: flex;
                align-items: center;
                justify-content: space-around;
                gap: 4px;
                border: 1px solid var(--line);
                border-radius: 19px;
                background: var(--surface);
                box-shadow: 0 18px 55px rgba(0, 0, 0, .12);
            }
            .preview-nav a {
                min-height: 48px;
                padding: 0 13px;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                gap: 8px;
                border-radius: 13px;
                color: var(--subtle);
                font-size: 14px;
                font-weight: 600;
            }
            .preview-nav a:first-child {
                background: var(--surface-hover);
                color: var(--text);
            }
            .preview-nav svg { width: 17px; height: 17px; flex: 0 0 auto; }
            .section {
                padding: 88px 24px;
                border-top: 1px solid var(--line);
                scroll-margin-top: 84px;
            }
            .section-inner { width: min(100%, 1040px); margin: 0 auto; }
            .section-kicker {
                margin: 0 0 12px;
                color: var(--text);
                font-size: 12px;
                font-weight: 700;
                letter-spacing: 1.4px;
                text-align: center;
                text-transform: uppercase;
            }
            .section h2 {
                margin: 0 0 34px;
                font-family: 'Plus Jakarta Sans', sans-serif;
                font-size: clamp(30px, 4vw, 42px);
                letter-spacing: -1.5px;
                text-align: center;
            }
            .feature-grid {
                display: grid;
                grid-template-columns: repeat(3, 1fr);
                gap: 18px;
            }
            .feature-card {
                padding: 24px;
                border: 1px solid var(--line);
                border-radius: 18px;
                background: var(--surface);
            }
            .feature-icon {
                width: 42px;
                height: 42px;
                margin-bottom: 16px;
                display: grid;
                place-items: center;
                border-radius: 13px;
                background: rgba(61, 105, 52, .12);
                color: var(--purple);
            }
            .feature-icon svg { width: 21px; height: 21px; }
            .feature-card h3 { margin: 0 0 9px; font-size: 17px; }
            .feature-card p { margin: 0; color: var(--muted); font-size: 14px; line-height: 1.6; }
            .location-card {
                overflow: hidden;
                border: 1px solid var(--line);
                border-radius: 20px;
                background: var(--surface);
            }
            .location-map {
                width: 100%;
                height: 390px;
                display: block;
                border: 0;
                background: var(--surface-hover);
            }
            .location-info {
                padding: 22px 24px;
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 20px;
            }
            .location-info h3 { margin: 0 0 6px; font-size: 17px; }
            .location-info p { margin: 0; color: var(--muted); font-size: 14px; line-height: 1.6; }
            .location-link {
                min-height: 42px;
                padding: 0 16px;
                display: inline-flex;
                flex: 0 0 auto;
                align-items: center;
                justify-content: center;
                border-radius: 12px;
                background: linear-gradient(135deg, #477b3d, #315c2b);
                color: #fff;
                font-size: 14px;
                font-weight: 700;
            }
            .testimonial {
                max-width: 740px;
                margin: 0 auto;
                color: var(--muted);
                font-size: 19px;
                line-height: 1.7;
                text-align: center;
            }
            .testimonial strong { display: block; margin-top: 18px; color: var(--text); font-size: 14px; }
            .faq-list { width: min(100%, 760px); margin: 0 auto; }
            .faq-list details { padding: 19px 0; border-bottom: 1px solid var(--line); }
            .faq-list summary { cursor: pointer; font-weight: 700; }
            .faq-list p { margin: 12px 0 0; color: var(--muted); line-height: 1.6; }
            .site-footer {
                padding: 24px;
                border-top: 1px solid var(--line);
                color: var(--subtle);
                font-size: 13px;
                text-align: center;
            }
            :root[data-theme="dark"] .hero {
                background:
                    linear-gradient(rgba(20, 20, 20, .3), rgba(20, 20, 20, .4)),
                    url('/assets/kost-background.png') center 48% / cover no-repeat;
            }
            .hamburger {
                display: none;
                width: 40px;
                height: 40px;
                padding: 9px;
                flex-shrink: 0;
                flex-direction: column;
                justify-content: center;
                gap: 5px;
                border: 1px solid var(--line);
                border-radius: 12px;
                background: transparent;
                cursor: pointer;
            }

            .hamburger span {
                display: block;
                width: 100%;
                height: 2px;
                border-radius: 2px;
                background: var(--text);
            }

            @media (max-width: 900px) {
                .site-header {
                    height: auto;
                    min-height: 72px;
                }

                .header-inner {
                    position: relative;
                    width: calc(100% - 24px);
                    min-height: 72px;
                    height: auto;
                    flex-wrap: wrap;
                    gap: 0;
                    padding: 10px 0;
                }

                .brand {
                    gap: 9px;
                    font-size: 19px;
                }

                .brand-mark {
                    width: 41px;
                    height: 41px;
                    border-radius: 14px;
                }

                .brand-caption {
                    font-size: 9px;
                }

                .header-actions {
                    margin-left: auto;
                    gap: 7px;
                }

                .theme-toggle {
                    width: 39px;
                    min-height: 39px;
                }

                .register-button {
                    min-height: 39px;
                    padding: 0 10px;
                }

                .login-button {
                    min-height: 39px;
                    padding: 0 11px;
                }

                .hamburger {
                    display: flex;
                }

                .main-nav {
                    display: none;
                    order: 3;
                    flex: 0 0 100%;
                    width: 100%;
                    align-items: stretch;
                    flex-direction: column;
                    gap: 0;
                    margin-top: 10px;
                    padding: 8px 0;
                    border-top: 1px solid var(--line);
                    color: var(--text);
                }

                .main-nav.active {
                    display: flex;
                }

                .main-nav a {
                    padding: 12px 10px;
                    border-radius: 8px;
                }

                .main-nav a:hover {
                    background: var(--surface-hover);
                }

                .hero {
                    min-height: 560px;
                    padding: 72px 20px 38px;
                }

                .hero h1 {
                    max-width: 640px;
                    font-size: clamp(41px, 8vw, 58px);
                    letter-spacing: -2.7px;
                }

                .preview-nav {
                    min-height: auto;
                    flex-wrap: wrap;
                    justify-content: center;
                }

                .preview-nav a {
                    min-height: 43px;
                    padding: 0 9px;
                    font-size: 12px;
                }

                .section {
                    padding: 68px 20px;
                    scroll-margin-top: 90px;
                }

                .feature-grid {
                    grid-template-columns: 1fr;
                }

                .location-map {
                    height: 320px;
                }

                .location-info {
                    align-items: flex-start;
                    flex-direction: column;
                }
            }
            @media (max-width: 420px) {
                .header-inner { width: calc(100% - 24px); }
                .brand-caption { display: none; }
                .header-actions { gap: 7px; }
                .theme-toggle { width: 39px; min-height: 39px; }
                .hero { padding-top: 62px; }
                .hero h1 { font-size: 40px; letter-spacing: -2.3px; }
                .preview-nav { border-radius: 15px; }
                .preview-nav a { flex: 1 1 42%; }
            }
            @media (prefers-reduced-motion: reduce) {
                *, *::before, *::after { scroll-behavior: auto !important; }
            }
            .foto-kost-section {
                padding: 60px 20px;
            }

            .foto-kost-section h2 {
                text-align: center;
                margin-bottom: 10px;
            }

            .section-description {
                text-align: center;
                margin-bottom: 30px;
            }

            .foto-kost-grid {
                display: grid;
                grid-template-columns: repeat(3, minmax(0, 1fr));
                gap: 24px;
                max-width: 1100px;
                margin: 0 auto;
            }

            .foto-kost-card {
                padding: 20px;
                border-radius: 16px;
                border: 1px solid var(--line);
                background: var(--surface);
                box-shadow: 0 4px 12px rgba(0, 0, 0, 0.06);

                display: flex;
                flex-direction: column;
            }

            .foto-kost-card h3 {
                display: block;
                width: 100%;
                min-height: 24px;
                font-size: 18px;
                margin: 15px 0;
                color: var(--text) !important;
                text-align: center;
                line-height: 1.5;
                position: relative;
                z-index: 1;
            }

            html[data-theme="dark"] .foto-kost-card h3 {
                color: #ffffff !important;
            }

            .foto-preview {
                height: 190px;
                border: 2px dashed #aaa;
                border-radius: 12px;
                display: flex;
                align-items: center;
                justify-content: center;
                overflow: hidden;
                margin-bottom: 15px;
                color: var(--muted);
                background: var(--surface-hover);
                flex-shrink: 0;
            }

            .foto-preview img {
                width: 100%;
                height: 100%;
                object-fit: cover;
            }

            .foto-kost-card input[type="file"] {
                width: 100%;
                font-size: 13px;
            }

            @media (max-width: 768px) {
                .foto-kost-grid {
                    grid-template-columns: repeat(2, minmax(0, 1fr));
                }
            }

            @media (max-width: 480px) {
                .foto-kost-grid {
                    grid-template-columns: 1fr;
                }
            }
            .whatsapp-float {
                position: fixed;
                width: 65px;
                height: 65px;
                right: 25px;
                bottom: 25px;
                background-color: #25D366;
                color: #ffffff;
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                box-shadow: 0 4px 15px rgba(0, 0, 0, 0.25);
                z-index: 9999;
                text-decoration: none;
                transition: transform 0.3s ease,
                            background-color 0.3s ease;
            }

            .whatsapp-float svg {
                width: 38px;
                height: 38px;
            }

            .whatsapp-float:hover {
                background-color: #1ebe5d;
                transform: scale(1.1);
            }

            @media (max-width: 600px) {
                .whatsapp-float {
                    width: 55px;
                    height: 55px;
                    right: 18px;
                    bottom: 18px;
                }

                .whatsapp-float svg {
                    width: 32px;
                    height: 32px;
                }
            }

            .site-footer {
                padding: 24px;
                border-top: 1px solid var(--line);
                background: var(--header);
                color: var(--subtle);
                font-size: 13px;
                text-align: left;
            }

            .footer-container {
                width: min(100%, 1276px);
                margin: 0 auto;
            }

            .footer-grid {
                display: grid;
                grid-template-columns: 1.2fr 1fr 1fr 1fr;
                gap: 40px;
                padding-bottom: 36px;
            }

            .footer-brand {
                display: flex;
                align-items: center;
                gap: 10px;
                margin-bottom: 14px;
                color: var(--text);
                font-family: 'Plus Jakarta Sans', sans-serif;
                font-size: 21px;
                font-weight: 800;
            }

            .footer-brand-icon {
                width: 40px;
                height: 40px;
                display: grid;
                place-items: center;
                border-radius: 12px;
                background: var(--text);
                color: var(--header);
            }

            .footer-description {
                max-width: 280px;
                margin: 0;
                color: var(--muted);
                line-height: 1.7;
            }

            .footer-column h3 {
                margin: 0 0 16px;
                color: var(--text);
                font-size: 13px;
                font-weight: 800;
            }

            .footer-column a,
            .footer-contact p {
                display: block;
                margin: 0 0 10px;
                color: var(--subtle);
                font-size: 13px;
                line-height: 1.5;
                text-decoration: none;
            }

            .footer-column a:hover {
                color: var(--text);
            }

            .footer-bottom {
                display: flex;
                justify-content: space-between;
                align-items: center;
                flex-wrap: wrap;
                gap: 12px 24px;
                padding-top: 20px;
                border-top: 1px solid var(--line);
                color: var(--subtle);
                font-size: 12px;
            }

            .footer-bottom p {
                margin: 0;
                line-height: 1.6;
            }

            .footer-bottom p:last-child {
                max-width: 100%;
                text-align: right;
            }

            @media (max-width: 600px) {
                .footer-bottom {
                    flex-direction: column;
                    align-items: flex-start;
                }

                .footer-bottom p:last-child {
                    text-align: left;
                }
            }
            /* KARTU PILIHAN KATEGORI KOST */
            .foto-kost-grid {
                display: grid;
                grid-template-columns: repeat(3, minmax(0, 1fr));
                gap: 24px;
                max-width: 1100px;
                margin: 30px auto 0;
            }

            .foto-kost-card {
                width: 100%;
                padding: 18px;
                border: 1px solid var(--line);
                border-radius: 18px;
                background: var(--surface);
                color: var(--text);
                text-align: left;
                font: inherit;
                cursor: pointer;
                transition: transform .25s ease, box-shadow .25s ease,
                            border-color .25s ease;
            }

            .foto-kost-card:hover {
                transform: translateY(-5px);
                border-color: var(--text);
                box-shadow: 0 12px 28px rgba(0, 0, 0, .10);
            }

            .foto-kost-card:focus-visible {
                outline: 3px solid var(--text);
                outline-offset: 4px;
            }

            .foto-kost-card h3 {
                margin: 16px 0 8px;
                color: var(--text);
                font-size: 20px;
                text-align: left;
            }

            .foto-kost-card p {
                margin: 0 0 18px;
                color: var(--muted);
                font-size: 14px;
                line-height: 1.7;
            }

            .foto-kost-card .foto-preview {
                height: 210px;
                margin: 0;
                border: none;
                border-radius: 12px;
                overflow: hidden;
            }

            .foto-kost-card .foto-preview img {
                width: 100%;
                height: 100%;
                object-fit: cover;
                transition: transform .3s ease;
            }

            .foto-kost-card:hover .foto-preview img {
                transform: scale(1.04);
            }

            .kost-card-link {
                display: inline-block;
                color: var(--text);
                font-size: 14px;
                font-weight: 700;
            }

            /* PANEL DETAIL FASILITAS */
            .detail-kost {
                max-width: 1100px;
                margin: 45px auto 0;
                padding: 30px;
                border: 1px solid var(--line);
                border-radius: 20px;
                background: var(--surface);
                animation: munculDetail .3s ease;
                scroll-margin-top: 110px;
            }

            .detail-kost[hidden] {
                display: none;
            }

            @keyframes munculDetail {
                from {
                    opacity: 0;
                    transform: translateY(12px);
                }

                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }

            .detail-kost-header {
                display: flex;
                align-items: flex-start;
                justify-content: space-between;
                gap: 20px;
                margin-bottom: 25px;
            }

            .detail-kost-header .section-kicker {
                text-align: left;
            }

            .detail-kost-header h2 {
                margin: 0 0 10px;
                font-size: clamp(26px, 4vw, 36px);
                text-align: left;
            }

            .detail-kost-header p:last-child {
                margin: 0;
                color: var(--muted);
                line-height: 1.7;
            }

            .tutup-detail-kost {
                flex-shrink: 0;
                padding: 10px 16px;
                border: 1px solid var(--line);
                border-radius: 10px;
                background: var(--surface);
                color: var(--text);
                cursor: pointer;
            }

            .tutup-detail-kost:hover {
                background: var(--surface-hover);
            }

            /* FOTO KAMAR DAN DAFTAR FASILITAS */
            .detail-kamar {
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 30px;
                align-items: start;
            }

            .detail-foto-kamar {
                overflow: hidden;
                border-radius: 16px;
                background: var(--surface-hover);
            }

            .detail-foto-kamar img {
                display: block;
                width: 100%;
                height: auto;
            }

            .detail-info-kamar h3 {
                margin: 0 0 18px;
                font-size: 21px;
            }

            .daftar-fasilitas-kost {
                display: grid;
                gap: 12px;
            }

            .item-fasilitas-kost {
                display: flex;
                align-items: flex-start;
                gap: 12px;
                padding: 14px;
                border: 1px solid var(--line);
                border-radius: 12px;
                background: var(--surface);
            }

            .item-fasilitas-kost .ikon-fasilitas {
                display: grid;
                place-items: center;
                flex-shrink: 0;
                width: 38px;
                height: 38px;
                border-radius: 10px;
                background: var(--surface-hover);
                font-size: 19px;
            }

            .item-fasilitas-kost h4 {
                margin: 0 0 5px;
                font-size: 15px;
            }

            .item-fasilitas-kost p {
                margin: 0;
                color: var(--muted);
                font-size: 13px;
                line-height: 1.6;
            }

            /* FASILITAS TAMBAHAN */
            .fasilitas-tambahan-kost {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 20px;
                margin-top: 30px;
            }

            .kost-fasilitas-card {
            overflow: hidden;
            border: 1px solid var(--line);
            border-radius: 16px;
            background: var(--surface);
            }

            .kost-fasilitas-card img {
                display: block;
                width: 100%;
                height: auto;
            }

            .kost-fasilitas-card .kost-fasilitas-caption {
            padding: 18px;
            }

            .kost-fasilitas-caption h3 {
                margin: 0 0 8px;
                font-size: 17px;
            }

            .kost-fasilitas-caption p {
                margin: 0;
                color: var(--muted);
                font-size: 14px;
                line-height: 1.7;
            }

            /* TAMPILAN HP DAN TABLET */
            @media (max-width: 768px) {
                .foto-kost-grid {
                    grid-template-columns: 1fr;
                    gap: 18px;
                }

                .foto-kost-card .foto-preview {
                    height: 240px;
                }

                .detail-kost {
                    padding: 20px;
                }

                .detail-kamar {
                    grid-template-columns: 1fr;
                    gap: 22px;
                }

                .detail-foto-kamar {
                    min-height: 280px;
                    height: auto;
                }

                .fasilitas-tambahan-kost {
                    grid-template-columns: 1fr;
                }

                .detail-kost-header {
                    flex-direction: column;
                }
            }
        </style>
    </head>
    <body>
        <header class="site-header">
            
            <div class="header-inner">
                <a class="brand" href="#home" aria-label="KostGo, ke halaman utama">
                    <span class="brand-mark">
                        <svg viewBox="0 0 24 24" fill="none" 
                        stroke="currentColor" stroke-width="1.8" 
                        stroke-linecap="round" stroke-linejoin="round" 
                        aria-hidden="true">
                            <path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1z"/>
                            <path d="M9 21v-8h6v8"/>
                        </svg>
                    </span>
                    <span>KostGo<span class="brand-caption">Sistem Kasir &amp; Kost Modern</span></span>
                </a>
            <nav class="main-nav" id="mainNav" aria-label="Navigasi utama">
                    <a href="#home">Home</a>
                    <a href="#foto-kost">Fasilitas</a>
                    <a href="#cara-kerja">Cara Kerja</a>
                    <a href="#testimoni">Testimoni</a>
                    <a href="#faq">FAQ</a>
                    <a href="#lokasi">Lokasi</a>
                </nav>

                <div class="header-actions">
                    <button class="theme-toggle" id="themeToggle" type="button"
                        aria-label="Aktifkan mode terang" title="Aktifkan mode terang">
                        <svg id="themeIcon" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="1.8"
                            stroke-linecap="round" stroke-linejoin="round"
                            aria-hidden="true">
                            <path d="M20.9 13A9 9 0 0 1 11 3.1 9 9 0 1 0 20.9 13Z"/>
                        </svg>
                    </button>

                    <a class="register-button" href="{{ route('register') }}">Daftar</a>

                    <a class="login-button" href="{{ route('login') }}">
                        <svg viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="1.8"
                            stroke-linecap="round" stroke-linejoin="round"
                            aria-hidden="true">
                            <rect x="3" y="3" width="7" height="7" rx="1"/>
                            <rect x="14" y="3" width="7" height="7" rx="1"/>
                            <rect x="3" y="14" width="7" height="7" rx="1"/>
                            <rect x="14" y="14" width="7" height="7" rx="1"/>
                        </svg>
                        Login
                    </a>

                    <button class="hamburger" id="hamburger" type="button"
                        aria-label="Buka menu" aria-expanded="false"
                        aria-controls="mainNav">
                        <span></span>
                        <span></span>
                        <span></span>
                    </button>
                </div>
            </div>
        </header>

        <main>
            <section class="hero" id="home">
                <div class="hero-content">
                    <h1>Kelola Bisnis Kost Lebih Rapi,<span>Tagihan Lancar Tanpa Ribet Nagih</span></h1>
                    <p class="hero-guidance">
                        Pendaftaran mandiri hanya untuk penghuni. Pemilik dan admin masuk menggunakan akun yang telah diberikan.
                    </p>
                </div>
            </section>

        <section id="foto-kost" class="foto-kost-section">
                <div class="container">

                    <h2>Kamar & Fasilitas Kost</h2>
                    <p class="section-description">
                        Pilih kategori kost untuk melihat kamar dan fasilitas
                        yang tersedia sesuai kebutuhanmu.
                    </p>

                    <!-- PILIHAN KATEGORI KOST -->
                    <div class="foto-kost-grid">

                        <!-- KOST STANDAR -->
                        <button type="button"
                            class="foto-kost-card"
                            onclick="pilihKost('standar')">
                            <div class="foto-preview">
                                <img src="{{ asset('assets/Kamar_Standar.png') }}"
                                    alt="Kamar Kost Standar">
                            </div>
                            <h3>Kost Standar</h3>
                            <p>Kamar nyaman dengan fasilitas dasar
                                untuk kebutuhan sehari-hari.</p>
                            <span class="kost-card-link">Lihat Fasilitas →</span>
                        </button>

                        <!-- KOST PREMIUM -->
                        <button type="button"
                            class="foto-kost-card"
                            onclick="pilihKost('premium')">
                            <div class="foto-preview">
                                <img src="{{ asset('assets/Kamar_Premium.png') }}"
                                    alt="Kamar Kost Premium">
                            </div>
                            <h3>Kost Premium</h3>
                            <p>Kamar dengan fasilitas lebih lengkap
                                untuk kenyamanan ekstra.</p>

                            <span class="kost-card-link">Lihat Fasilitas →</span>
                        </button>

                        <!-- KOST EKSKLUSIF -->
                        <button type="button"
                            class="foto-kost-card"
                            onclick="pilihKost('eksklusif')">

                            <div class="foto-preview">
                                <img src="{{ asset('assets/Kamar_Eksklusif.png') }}"
                                    alt="Kamar Kost Eksklusif">
                            </div>
                            <h3>Kost Eksklusif</h3>
                            <p>Hunian dengan fasilitas pribadi
                                dan kenyamanan lebih.</p>

                            <span class="kost-card-link">Lihat Fasilitas →</span>
                        </button>
                    </div>

                    <!-- DETAIL FASILITAS -->
                    <div id="detail-kost" class="detail-kost" hidden>

                        <div class="detail-kost-header">
                            <div>
                                <p class="section-kicker">INFORMASI KATEGORI</p>
                                <h2 id="judul-detail-kost">Fasilitas Kost</h2>
                                <p id="deskripsi-detail-kost"></p>
                            </div>

                            <button type="button"
                                class="tutup-detail-kost"
                                onclick="tutupDetailKost()">
                                ✕ Tutup
                            </button>
                        </div>

                        <!-- FOTO DAN INFORMASI KAMAR -->
                        <div class="detail-kamar">
                            <div class="detail-foto-kamar">
                                <img id="gambar-detail-kost"
                                    src="{{ asset('assets/Kamar_Standar.png') }}"
                                    alt="Foto kamar">
                            </div>

                            <div class="detail-info-kamar">
                                <h3>Fasilitas yang Didapat</h3>

                                <div id="daftar-fasilitas-kost"
                                    class="daftar-fasilitas-kost">
                                </div>
                            </div>
                        </div>

                        <!-- FOTO FASILITAS TAMBAHAN -->
                        <div id="fasilitas-tambahan-kost"
                            class="fasilitas-tambahan-kost">
                        </div>

                    </div>

                </div>
            </section> 

            <section class="section" id="cara-kerja">
                <div class="section-inner">
                    <p class="section-kicker">Semua lebih praktis</p>
                    <h2 id="status-kamar">Operasional kost dalam satu tempat</h2>
                    <div class="feature-grid">
                        <article class="feature-card">
                            <span class="feature-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 20V6m0 11h18M7 17v-6h11a3 3 0 0 1 3 3v3M7 11V8h8a3 3 0 0 1 3 3"/></svg></span>
                            <h3>Pantau status kamar</h3>
                            <p>Lihat kamar tersedia dan terisi secara real-time agar pengelolaan hunian lebih tertata.</p>
                        </article>
                        <article class="feature-card">
                            <span class="feature-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="6" y="3" width="12" height="18" rx="2"/><path d="M9 7h6M9 11h1m4 0h1m-6 4h1m4 0h1"/></svg></span>
                            <h3>Tagihan dan kuitansi</h3>
                            <p>Catat pembayaran dengan rapi, termasuk tagihan bulanan dan pemakaian meteran listrik.</p>
                        </article>
                        <article class="feature-card">
                            <span class="feature-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 3v18h18M7 14l4-4 4 3 6-7"/><path d="M16 6h5v5"/></svg></span>
                            <h3>Laporan lebih jelas</h3>
                            <p>Gunakan ringkasan finansial dan ekspor laporan PDF atau Excel untuk memudahkan pencatatan.</p>
                        </article>
                    </div>
                </div>
            </section>

            <section class="section" id="testimoni">
                <div class="section-inner">
                    <p class="section-kicker">Cerita pengguna</p>
                    <h2>Kelola kost dengan lebih tenang</h2>
                    <p class="testimonial">“Informasi kamar dan pembayaran jadi lebih mudah dipantau. Tidak perlu lagi mencari catatan tagihan satu per satu.”<strong>Pengelola Kost</strong></p>
                </div>
            </section>

            <section class="section" id="faq">
                <div class="section-inner">
                    <p class="section-kicker">Pertanyaan umum</p>
                    <h2>FAQ</h2>
                    <div class="faq-list">
                        <details>
                            <summary>Apakah KostGo perlu diinstal?</summary>
                            <p>Tidak. KostGo dapat digunakan melalui browser, tanpa memasang aplikasi.</p>
                        </details>
                        <details>
                            <summary>Apakah bisa dipakai untuk kost kecil?</summary>
                            <p>Bisa. KostGo tersedia gratis untuk pengelolaan hingga 5 kamar.</p>
                        </details>
                        <details>
                            <summary>Bagaimana cara mulai menggunakan KostGo?</summary>
                            <p>Masuk melalui tombol Login. Jika belum memiliki akun penghuni, pilih opsi daftar di halaman masuk.</p>
                        </details>
                    </div>
                </div>
            </section>

            <section class="section" id="lokasi">
                <div class="section-inner">
                    <p class="section-kicker">Lokasi strategis</p>
                    <h2>Lokasi Kost di Fakultas Ilmu Komputer UNSRI</h2>
                    <div class="location-card">
                        <iframe
                            class="location-map"
                            src="https://www.google.com/maps?q=Fakultas+Ilmu+Komputer+Universitas+Sriwijaya,+Bukit+Besar,+Palembang&output=embed"
                            title="Peta lokasi kost di Fakultas Ilmu Komputer Universitas Sriwijaya, Bukit Besar, Palembang"
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"
                        ></iframe>
                        <div class="location-info">
                            <div>
                                <h3>Fakultas Ilmu Komputer — UNSRI Bukit Besar</h3>
                                <p>Lokasi kost ditandai di Fakultas Ilmu Komputer UNSRI, Kampus Palembang, Bukit Besar.</p>
                            </div>
                            <a
                                class="location-link"
                                href="https://www.google.com/maps/dir/?api=1&amp;destination=Fakultas+Ilmu+Komputer+Universitas+Sriwijaya,+Bukit+Besar,+Palembang"
                                target="_blank"
                                rel="noopener noreferrer"
                            >Buka Petunjuk Arah ke Lokasi Kost</a>
                        </div>
                    </div>
                </div>
            </section>
        </main>


        <footer class="site-footer">
                <div class="footer-bottom">
                    <p>© {{ date('Y') }} KostGo.</p>
                </div>
        </footer>

        <script>
            const themeToggle = document.getElementById('themeToggle');
            const themeIcon = document.getElementById('themeIcon');

            function applyTheme(theme) {
                const light = theme === 'light';
                document.documentElement.dataset.theme = light ? 'light' : 'dark';
                themeIcon.innerHTML = light
                    ? '<circle cx="12" cy="12" r="4"/><path d="M12 2v2m0 16v2M4.93 4.93l1.42 1.42m11.3 11.3 1.42 1.42M2 12h2m16 0h2M4.93 19.07l1.42-1.42m11.3-11.3 1.42-1.42"/>'
                    : '<path d="M20.9 13A9 9 0 0 1 11 3.1 9 9 0 1 0 20.9 13Z"/>';
                themeToggle.setAttribute('aria-label', light ? 'Aktifkan mode gelap' : 'Aktifkan mode terang');
                themeToggle.title = light ? 'Aktifkan mode gelap' : 'Aktifkan mode terang';
                try {
                    localStorage.setItem('KostGo-theme-v2', light ? 'light' : 'dark');
                } catch (error) {}
            }

            let savedTheme = 'dark';
            try {
                savedTheme = localStorage.getItem('KostGo-theme-v2') || 'light';
            } catch (error) {}
            applyTheme(savedTheme);
            themeToggle.addEventListener('click', () => {
                applyTheme(document.documentElement.dataset.theme === 'dark' ? 'light' : 'dark');
            });
        </script>

        <script>
            function previewFoto(event, imageId, placeholderId) {
            const file = event.target.files[0];

            if (!file) return;

            if (!file.type.startsWith('image/')) {
                alert('Silakan pilih file gambar.');
                event.target.value = '';
                return;
            }

            const image = document.getElementById(imageId);
            const placeholder = document.getElementById(placeholderId);

            image.src = URL.createObjectURL(file);
            image.style.display = 'block';
            placeholder.style.display = 'none';
            }
        </script>

        <script>
            const hamburger = document.getElementById('hamburger');
            const mainNav = document.getElementById('mainNav');

            hamburger.addEventListener('click', function () {
                mainNav.classList.toggle('active');

                const isOpen = mainNav.classList.contains('active');

                hamburger.setAttribute('aria-expanded', isOpen);
                hamburger.setAttribute(
                    'aria-label',
                    isOpen ? 'Tutup menu' : 'Buka menu'
                );
            });

            mainNav.querySelectorAll('a').forEach(function (link) {
                link.addEventListener('click', function () {
                    mainNav.classList.remove('active');
                    hamburger.setAttribute('aria-expanded', 'false');
                });
            });
        </script>
    
        <script>
            // Data fasilitas setiap kategori kost.
            const dataKost = {
                standar: {
                    nama: 'Kost Standar',
                    deskripsi:
                        'Pilihan kamar nyaman dengan fasilitas dasar untuk kebutuhan sehari-hari.',
                    gambar: "{{ asset('assets/Kamar_Standar.png') }}",

                    fasilitas: [
                        {
                            ikon: '🛏️',
                            nama: 'Tempat Tidur',
                            deskripsi: 'Tempat tidur untuk menunjang waktu istirahat.'
                        },
                        {
                            ikon: '🪑',
                            nama: 'Meja dan Kursi',
                            deskripsi: 'Area untuk belajar atau mengerjakan tugas.'
                        },
                        {
                            ikon: '👕',
                            nama: 'Lemari Pakaian',
                            deskripsi: 'Tempat menyimpan pakaian dan barang pribadi.'
                        },
                        {
                            ikon: '💡',
                            nama: 'Listrik',
                            deskripsi: 'Lampu kamar untuk aktivitas sehari-hari.'
                        },
                        {
                            ikon: '🌀',
                            nama: 'Kipas Angin',
                            deskripsi: 'Kipas angin untuk membantu menjaga sirkulasi udara di dalam kamar.'
                        },
                        {
                            ikon: '📶',
                            nama: 'WiFi',
                            deskripsi: 'Akses WiFi untuk mendukung aktivitas sehari-hari.'
                        }
                    ],

                    tambahan: [
                        {
                            gambar: "{{ asset('assets/Dapur_Kost_Standar.png') }}",
                            nama: 'Dapur Bersama',
                            deskripsi:
                                'Fasilitas dapur bersama yang dapat digunakan penghuni Kost Standar.'
                        },
                        {
                            gambar: "{{ asset('assets/KM_Standar.png') }}",
                            nama: 'Kamar Mandi Bersama',
                            deskripsi:
                                'Fasilitas Kamar Mandi bersama yang dapat digunakan penghuni Kost Standar.'
                        }
                    ]
                },

                premium: {
                    nama: 'Kost Premium',
                    deskripsi:
                        'Pilihan kamar dengan fasilitas lebih lengkap untuk kenyamanan ekstra.',
                    gambar: "{{ asset('assets/Kamar_Premium.png') }}",

                    fasilitas: [
                        {
                            ikon: '🛏️',
                            nama: 'Tempat Tidur',
                            deskripsi: 'Tempat tidur untuk menunjang kenyamanan istirahat.'
                        },
                        {
                            ikon: '🪑',
                            nama: 'Meja dan Kursi',
                            deskripsi: 'Area khusus untuk belajar atau bekerja.'
                        },
                        {
                            ikon: '👕',
                            nama: 'Lemari Pakaian',
                            deskripsi: 'Tempat untuk menyimpan pakaian dan barang pribadi.'
                        },
                        {
                            ikon: '💡',
                            nama: 'listrik',
                            deskripsi: 'Penerangan kamar untuk menunjang aktivitas.'
                        },
                        {
                            ikon: '❄️',
                            nama: 'AC',
                            deskripsi: 'AC untuk menjaga suhu kamar tetap nyaman.'
                        },
                        {
                            ikon: '📶',
                            nama: 'WiFi',
                            deskripsi: 'Akses WiFi untuk mendukung aktivitas sehari-hari.'
                        }
                    ],

                    tambahan: [
                        {
                            gambar: "{{ asset('assets/Dapur_Kost_Premium.png') }}",
                            nama: 'Dapur Bersama',
                            deskripsi:
                                'Fasilitas dapur bersama yang dapat digunakan penghuni Kost Premium.'
                        },
                        {
                            gambar: "{{ asset('assets/KM_Premium.png') }}",
                            nama: 'Kamar Mandi',
                            deskripsi:
                                'Fasilitas Kamar Mandi yang dapat digunakan penghuni Kost Premium.'
                        },
                    ]
                },

                eksklusif: {
                    nama: 'Kost Eksklusif',
                    deskripsi:
                        'Pilihan kamar dengan fasilitas pribadi dan kenyamanan lebih.',
                    gambar: "{{ asset('assets/Kamar_Eksklusif.png') }}",

                    fasilitas: [
                        {
                            ikon: '🛏️',
                            nama: 'Tempat Tidur',
                            deskripsi: 'Tempat tidur untuk menunjang kenyamanan istirahat.'
                        },
                        {
                            ikon: '🪑',
                            nama: 'Meja dan Kursi',
                            deskripsi: 'Area untuk bekerja, belajar, atau beraktivitas.'
                        },
                        {
                            ikon: '👕',
                            nama: 'Lemari Pakaian',
                            deskripsi: 'Tempat menyimpan pakaian dan barang pribadi.'
                        },
                        {
                            ikon: '💡',
                            nama: 'Listrik',
                            deskripsi: 'Penerangan kamar untuk menunjang aktivitas sehari-hari.'
                        },
                        {
                            ikon: '❄️',
                            nama: 'AC',
                            deskripsi: 'AC untuk menjaga suhu kamar tetap nyaman.'
                        },
                        {
                            ikon: '📶',
                            nama: 'WiFi',
                            deskripsi: 'Akses WiFi untuk mendukung aktivitas sehari-hari.'
                        }
                    ],

                    tambahan: [
                        {
                            gambar: "{{ asset('assets/Dapur_Eksklusif.png') }}",
                            nama: 'Dapur',
                            deskripsi:
                                'Fasilitas dapur yang dapat digunakan penghuni Kost Eksklusif.'
                        },
                        {
                            gambar: "{{ asset('assets/KM_Eksklusif.png') }}",
                            nama: 'Kamar Mandi',
                            deskripsi:
                                'Fasilitas Kamar Mandi yang dapat digunakan penghuni Kost Eksklusif.'
                        }
                    ]
                }
            };

            // Menampilkan detail kategori yang dipilih.
            function pilihKost(kategori) {
                const kost = dataKost[kategori];

                if (!kost) return;

                const panel = document.getElementById('detail-kost');

                document.getElementById('judul-detail-kost').textContent =
                    kost.nama;

                document.getElementById('deskripsi-detail-kost').textContent =
                    kost.deskripsi;

                const gambar = document.getElementById('gambar-detail-kost');

                gambar.src = kost.gambar;
                gambar.alt = 'Foto ' + kost.nama;

                // Membuat daftar fasilitas kamar.
                const daftar = document.getElementById('daftar-fasilitas-kost');

                daftar.replaceChildren();

                kost.fasilitas.forEach(function(fasilitas) {
                    const item = document.createElement('div');
                    item.className = 'item-fasilitas-kost';

                    const ikon = document.createElement('span');
                    ikon.className = 'ikon-fasilitas';
                    ikon.textContent = fasilitas.ikon;

                    const isi = document.createElement('div');

                    const judul = document.createElement('h4');
                    judul.textContent = fasilitas.nama;

                    const deskripsi = document.createElement('p');
                    deskripsi.textContent = fasilitas.deskripsi;

                    isi.append(judul, deskripsi);
                    item.append(ikon, isi);
                    daftar.appendChild(item);
                });

                // Menampilkan foto fasilitas tambahan jika tersedia.
                const tambahan = document.getElementById(
                    'fasilitas-tambahan-kost'
                );

                tambahan.replaceChildren();

                kost.tambahan.forEach(function(fasilitas) {
                    const kartu = document.createElement('article');
                    kartu.className = 'kost-fasilitas-card';

                    const foto = document.createElement('img');
                    foto.src = fasilitas.gambar;
                    foto.alt = fasilitas.nama;
                    foto.loading = 'lazy';

                    const caption = document.createElement('div');
                    caption.className = 'kost-fasilitas-caption';

                    const judul = document.createElement('h3');
                    judul.textContent = fasilitas.nama;

                    const deskripsi = document.createElement('p');
                    deskripsi.textContent = fasilitas.deskripsi;

                    caption.append(judul, deskripsi);
                    kartu.append(foto, caption);
                    tambahan.appendChild(kartu);
                });

                // Tampilkan detail dan arahkan layar ke bagian tersebut.
                panel.hidden = false;

                panel.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }

            // Menutup panel detail fasilitas.
            function tutupDetailKost() {
                document.getElementById('detail-kost').hidden = true;
            }
        </script>

        <a href="https://wa.me/6282182064200"
        class="whatsapp-float"
        target="_blank"
        rel="noopener noreferrer"
        aria-label="Hubungi kami melalui WhatsApp">

            <svg viewBox="0 0 32 32" aria-hidden="true">
                <path fill="currentColor"
                    d="M16 .5C7.45.5.5 7.45.5 16c0 2.73.72 5.4 2.08 7.75L.5 31.5l8-2.05A15.4 15.4 0 0 0 16 31.5c8.55 0 15.5-6.95 15.5-15.5S24.55.5 16 .5zm0 28.2a12.7 12.7 0 0 1-6.47-1.77l-.46-.27-4.75 1.22 1.27-4.63-.3-.48A12.65 12.65 0 1 1 16 28.7zm6.95-9.48c-.38-.19-2.25-1.11-2.6-1.24-.35-.13-.6-.19-.85.19-.25.38-.98 1.24-1.2 1.5-.22.25-.44.28-.82.09-.38-.19-1.6-.59-3.05-1.88-1.13-1.01-1.9-2.25-2.12-2.63-.22-.38-.02-.58.17-.77.17-.17.38-.44.57-.66.19-.22.25-.38.38-.63.13-.25.06-.47-.03-.66-.1-.19-.85-2.05-1.17-2.81-.31-.74-.63-.64-.85-.65h-.73c-.25 0-.66.09-1.01.47-.35.38-1.33 1.3-1.33 3.16s1.36 3.66 1.55 3.91c.19.25 2.67 4.08 6.47 5.72.9.39 1.6.62 2.15.79.9.29 1.72.25 2.37.15.72-.11 2.25-.92 2.57-1.81.32-.89.32-1.65.22-1.81-.1-.16-.35-.25-.73-.44z"/>
            </svg>
        </a>
    </body>
    </html>
