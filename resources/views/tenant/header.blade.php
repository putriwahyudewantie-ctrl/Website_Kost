
{{-- HEADER PENGHUNI KOSTGO --}}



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
              class="m-0">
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
