
{{-- HEADER PENGHUNI KOSTGO --}}

<style>
.kostgo-header {
    width: 100%;
    min-height: 66px;
    background: #ffffff;
    border-bottom: 1px solid #e2e8f0;
    display: flex;
    justify-content: flex-end;
    align-items: center;
    padding: 10px 16px;
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}

.kostgo-header-right {
    display: flex;
    align-items: center;
    gap: 18px;
}

.kostgo-theme-btn {
    width: 48px;
    height: 48px;
    border: 1px solid #cbd5e1;
    background: #f8fafc;
    border-radius: 15px;
    color: #334155;
    font-size: 25px;
    cursor: pointer;
}

.kostgo-user {
    display: flex;
    flex-direction: column;
    text-align: right;
    gap: 4px;
}

.kostgo-username {
    font-size: 16px;
    font-weight: 600;
    color: #172033;
}

.kostgo-role {
    font-size: 13px;
    color: #64748b;
}

.kostgo-logout {
    padding: 11px 15px;
    border: 1px solid #cbd5e1;
    border-radius: 11px;
    background: #ffffff;
    color: #172033;
    font-size: 13px;
    cursor: pointer;
}

.kostgo-logout:hover {
    background: #f1f5f9;
}

/* DARK MODE HEADER */
body.kostgo-dark .kostgo-header {
    background: #111827;
    border-color: #374151;
}

body.kostgo-dark .kostgo-username {
    color: #ffffff;
}

body.kostgo-dark .kostgo-role {
    color: #94a3b8;
}

body.kostgo-dark .kostgo-theme-btn,
body.kostgo-dark .kostgo-logout {
    background: #1f2937;
    color: #ffffff;
    border-color: #475569;
}

/* RESPONSIVE */
@media (max-width: 480px) {
    .kostgo-header-right {
        gap: 9px;
    }

    .kostgo-theme-btn {
        width: 40px;
        height: 40px;
    }

    .kostgo-username {
        font-size: 13px;
    }

    .kostgo-logout {
        padding: 9px;
        font-size: 11px;
    }
}
</style>

<header class="kostgo-header">

    <div class="kostgo-header-right">

        <!-- DARK MODE -->
        <button
            type="button"
            class="kostgo-theme-btn"
            id="kostgoThemeBtn"
            aria-label="Ganti tema"
        >
            <span id="kostgoThemeIcon">☾</span>
        </button>

        <!-- NAMA PENGHUNI -->
        <div class="kostgo-user">

            <span class="kostgo-username">
                {{ auth()->user()->name ?? 'Penghuni' }}
            </span>

            <span class="kostgo-role">
                Penghuni
            </span>

        </div>

        <!-- LOGOUT -->
        <form method="POST"
              action="{{ route('logout') }}"
              style="margin:0;">
            @csrf

            <button
                type="submit"
                class="kostgo-logout"
            >
                Keluar / ganti akun
            </button>
        </form>

    </div>

</header>

<script>
(function () {

    function initKostgoHeader() {

        const button =
            document.getElementById('kostgoThemeBtn');

        const icon =
            document.getElementById('kostgoThemeIcon');

        if (!button || !icon) return;

        const savedTheme =
            localStorage.getItem('kostgo_tenant_theme');

        if (savedTheme === 'dark') {
            document.body.classList.add('kostgo-dark');
        }

        function updateIcon() {
            icon.textContent =
                document.body.classList.contains('kostgo-dark')
                ? '☀'
                : '☾';
        }

        updateIcon();

        button.addEventListener('click', function () {

            document.body.classList.toggle('kostgo-dark');

            const theme =
                document.body.classList.contains('kostgo-dark')
                ? 'dark'
                : 'light';

            localStorage.setItem(
                'kostgo_tenant_theme',
                theme
            );

            updateIcon();

        });

    }

    if (document.readyState === 'loading') {
        document.addEventListener(
            'DOMContentLoaded',
            initKostgoHeader
        );
    } else {
        initKostgoHeader();
    }

})();
</script>
