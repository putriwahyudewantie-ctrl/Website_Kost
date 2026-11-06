

<button
    type="button"
    class="tenant-menu-trigger"
    id="tenantMenuTrigger"
    aria-label="Buka menu navigasi"
    aria-controls="tenantMenuDrawer"
    aria-expanded="false"
>
    <svg viewBox="0 0 24 24" aria-hidden="true">
        <path d="M4 6h16M4 12h16M4 18h16"/>
    </svg>
</button>

<div class="tenant-menu-overlay" id="tenantMenuOverlay"></div>
<aside class="tenant-menu-drawer" id="tenantMenuDrawer" role="dialog" aria-modal="true" aria-label="Menu navigasi penghuni" aria-hidden="true">
    <div class="tenant-menu-header">
        <a class="tenant-menu-brand" href="{{ route('tenant.dashboard') }}">Kost<span>Go</span></a>
        <button type="button" class="tenant-menu-close" id="tenantMenuClose" aria-label="Tutup menu navigasi">
            <svg viewBox="0 0 24 24" aria-hidden="true">
                <path d="m6 6 12 12M18 6 6 18"/>
            </svg>
        </button>
    </div>

    <p class="tenant-menu-label">Menu penghuni</p>
    <nav class="tenant-menu-links" aria-label="Navigasi penghuni">
        <a class="tenant-menu-link {{ request()->routeIs('tenant.dashboard') ? 'active' : '' }}" href="{{ route('tenant.dashboard') }}">
            <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3.5" y="3.5" width="7" height="7" rx="1.5"/><rect x="13.5" y="3.5" width="7" height="7" rx="1.5"/><rect x="3.5" y="13.5" width="7" height="7" rx="1.5"/><rect x="13.5" y="13.5" width="7" height="7" rx="1.5"/></svg>
            <span>Beranda</span>
        </a>
        <a class="tenant-menu-link {{ request()->routeIs('tenant.rooms.*') ? 'active' : '' }}" href="{{ route('tenant.rooms.index') }}">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m3.5 10 8.5-7 8.5 7v10a1 1 0 0 1-1 1h-15a1 1 0 0 1-1-1z"/><path d="M9 21v-7h6v7"/></svg>
            <span>Kamar</span>
        </a>
        <a class="tenant-menu-link {{ request()->routeIs('tenant.profile.*') ? 'active' : '' }}" href="{{ route('tenant.profile.index') }}">
            <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="3.5"/><path d="M5 20v-1a7 7 0 0 1 14 0v1z"/></svg>
            <span>Profil</span>
        </a>
        <a class="tenant-menu-link {{ request()->routeIs('tenant.complaints.*') ? 'active' : '' }}" href="{{ route('tenant.complaints.index') }}">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M21 11.5a8.4 8.4 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.4 8.4 0 0 1-3.8-.9L3 21l1.9-5.7a8.4 8.4 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.4 8.4 0 0 1 3.8-.9h.5a8.5 8.5 0 0 1 8 8z"/></svg>
            <span>Aduan</span>
        </a>
    </nav>

    @auth
        <form class="tenant-menu-logout" method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M10 17l5-5-5-5"/><path d="M15 12H3"/><path d="M12 3h7a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-7"/></svg>
                Keluar akun
            </button>
        </form>
    @endauth
</aside>

<script>
    (function () {
        const trigger = document.getElementById('tenantMenuTrigger');
        const drawer = document.getElementById('tenantMenuDrawer');
        const overlay = document.getElementById('tenantMenuOverlay');
        const closeButton = document.getElementById('tenantMenuClose');

        if (!trigger || !drawer || !overlay || !closeButton) {
            return;
        }

        function setOpen(isOpen) {
            trigger.setAttribute('aria-expanded', String(isOpen));
            trigger.setAttribute('aria-label', isOpen ? 'Tutup menu navigasi' : 'Buka menu navigasi');
            drawer.setAttribute('aria-hidden', String(!isOpen));
            drawer.classList.toggle('is-open', isOpen);
            overlay.classList.toggle('is-open', isOpen);
            document.body.style.overflow = isOpen ? 'hidden' : '';

            if (isOpen) {
                closeButton.focus();
            } else {
                trigger.focus();
            }
        }

        trigger.addEventListener('click', function () {
            setOpen(trigger.getAttribute('aria-expanded') !== 'true');
        });

        closeButton.addEventListener('click', function () {
            setOpen(false);
        });

        overlay.addEventListener('click', function () {
            setOpen(false);
        });

        drawer.querySelectorAll('a').forEach(function (link) {
            link.addEventListener('click', function () {
                setOpen(false);
            });
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape' && trigger.getAttribute('aria-expanded') === 'true') {
                setOpen(false);
                return;
            }

            if (event.key === 'Tab' && trigger.getAttribute('aria-expanded') === 'true') {
                const focusable = drawer.querySelectorAll('a[href], button:not([disabled])');
                const first = focusable[0];
                const last = focusable[focusable.length - 1];

                if (event.shiftKey && document.activeElement === first) {
                    event.preventDefault();
                    last.focus();
                } else if (!event.shiftKey && document.activeElement === last) {
                    event.preventDefault();
                    first.focus();
                }
            }
        });
    })();
</script>
