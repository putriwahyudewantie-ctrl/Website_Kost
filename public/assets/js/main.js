/**
 * KostGo - Main Landing Page Script
 * Menghandle interaktivitas UI: Dark Mode, Hero Tabs, Pricing Toggle, FAQ Accordion, dan Mobile Menu
 */

document.addEventListener('DOMContentLoaded', () => {
  // 1. Inisialisasi Lucide Icons
  if (window.lucide) {
    window.lucide.createIcons();
  }

  // 2. Dark Mode Toggle
  initTheme();

  // 3. Hero Showcase Tabs
  initHeroTabs();

  // 4. Pricing Toggle (Bulanan vs Tahunan)
  initPricingToggle();

  // 5. FAQ Accordion
  initFaqAccordion();

  // 6. Mobile Menu
  initMobileMenu();
});

/**
 * Pengaturan Tema (Light / Dark)
 */
function initTheme() {
  const themeToggleBtns = document.querySelectorAll('.theme-toggle-btn');
  
  // Deteksi preferensi tersimpan atau sistem
  const savedTheme = localStorage.getItem('kostgo-theme');
  const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
  
  if (savedTheme === 'dark' || (!savedTheme && prefersDark)) {
    document.documentElement.classList.add('dark');
  } else {
    document.documentElement.classList.remove('dark');
  }

  themeToggleBtns.forEach(btn => {
    btn.addEventListener('click', () => {
      const isDark = document.documentElement.classList.toggle('dark');
      localStorage.setItem('kostgo-theme', isDark ? 'dark' : 'light');
      if (window.lucide) window.lucide.createIcons();
    });
  });
}

/**
 * Tab Interaktif di Hero Section
 */
function initHeroTabs() {
  const tabButtons = document.querySelectorAll('[data-hero-tab]');
  const tabPanels = document.querySelectorAll('[data-hero-panel]');

  if (!tabButtons.length) return;

  tabButtons.forEach(button => {
    button.addEventListener('click', () => {
      const targetId = button.getAttribute('data-hero-tab');

      // Update button active state
      tabButtons.forEach(btn => {
        const isActive = btn === button;
        if (isActive) {
          btn.classList.add('bg-white', 'dark:bg-slate-800', 'text-indigo-600', 'dark:text-indigo-400', 'shadow-sm');
          btn.classList.remove('text-slate-600', 'dark:text-slate-400', 'hover:text-slate-900', 'dark:hover:text-white');
        } else {
          btn.classList.remove('bg-white', 'dark:bg-slate-800', 'text-indigo-600', 'dark:text-indigo-400', 'shadow-sm');
          btn.classList.add('text-slate-600', 'dark:text-slate-400', 'hover:text-slate-900', 'dark:hover:text-white');
        }
      });

      // Show matching panel
      tabPanels.forEach(panel => {
        if (panel.id === targetId) {
          panel.classList.remove('hidden');
          panel.classList.add('block');
        } else {
          panel.classList.add('hidden');
          panel.classList.remove('block');
        }
      });

      if (window.lucide) window.lucide.createIcons();
    });
  });
}

/**
 * Toggle Periode Harga (Bulanan / Tahunan)
 */
function initPricingToggle() {
  const toggleBtn = document.getElementById('billing-toggle');
  const toggleCircle = document.getElementById('billing-toggle-circle');
  const priceElements = document.querySelectorAll('[data-price-monthly]');
  const periodBadges = document.querySelectorAll('.price-period');

  if (!toggleBtn) return;

  let isAnnual = false;

  toggleBtn.addEventListener('click', () => {
    isAnnual = !isAnnual;

    // Toggle button UI
    if (isAnnual) {
      toggleBtn.classList.remove('bg-slate-300', 'dark:bg-slate-700');
      toggleBtn.classList.add('bg-indigo-600');
      toggleCircle.classList.add('translate-x-6');
    } else {
      toggleBtn.classList.add('bg-slate-300', 'dark:bg-slate-700');
      toggleBtn.classList.remove('bg-indigo-600');
      toggleCircle.classList.remove('translate-x-6');
    }

    // Update prices
    priceElements.forEach(el => {
      const monthly = el.getAttribute('data-price-monthly');
      const annual = el.getAttribute('data-price-annual');
      el.textContent = isAnnual ? annual : monthly;
    });

    // Update periods
    periodBadges.forEach(badge => {
      badge.textContent = isAnnual ? '/ bulan (ditagih tahunan)' : '/ bulan';
    });
  });
}

/**
 * FAQ Accordion Interaktif
 */
function initFaqAccordion() {
  const faqItems = document.querySelectorAll('.faq-item');

  faqItems.forEach(item => {
    const trigger = item.querySelector('.faq-trigger');
    const answer = item.querySelector('.faq-answer');
    const icon = item.querySelector('.faq-icon');

    if (!trigger || !answer) return;

    trigger.addEventListener('click', () => {
      const isOpen = !answer.classList.contains('hidden');

      // Tutup semua FAQ lainnya (opsional untuk gaya accordion bersih)
      faqItems.forEach(otherItem => {
        const otherAnswer = otherItem.querySelector('.faq-answer');
        const otherIcon = otherItem.querySelector('.faq-icon');
        if (otherAnswer && otherAnswer !== answer) {
          otherAnswer.classList.add('hidden');
          if (otherIcon) otherIcon.style.transform = 'rotate(0deg)';
        }
      });

      // Toggle item saat ini
      if (isOpen) {
        answer.classList.add('hidden');
        if (icon) icon.style.transform = 'rotate(0deg)';
      } else {
        answer.classList.remove('hidden');
        if (icon) icon.style.transform = 'rotate(180deg)';
      }
    });
  });
}

/**
 * Mobile Navigation Menu
 */
function initMobileMenu() {
  const menuBtn = document.getElementById('mobile-menu-btn');
  const closeBtn = document.getElementById('mobile-menu-close');
  const mobileMenu = document.getElementById('mobile-menu');
  const mobileLinks = document.querySelectorAll('.mobile-nav-link');

  if (!menuBtn || !mobileMenu) return;

  const toggleMenu = () => {
    mobileMenu.classList.toggle('hidden');
  };

  menuBtn.addEventListener('click', toggleMenu);
  if (closeBtn) closeBtn.addEventListener('click', toggleMenu);

  mobileLinks.forEach(link => {
    link.addEventListener('click', () => {
      mobileMenu.classList.add('hidden');
    });
  });
}
