/**
 * KostGo - Mini Dashboard & POS Kasir Kost Script
 * Logika Prototype untuk Simulasi Presentasi UAS
 */

// Data Dummy Kamar Awal (Tersimpan di localStorage agar persisten saat refresh)
const DEFAULT_ROOMS = [
  {
    id: 'K101',
    number: '101',
    floor: 1,
    type: 'Deluxe',
    price: 1500000,
    tenant: 'Dimas Pratama',
    phone: '081234567890',
    dueDate: '2026-09-15',
    status: 'pending', // 'paid', 'pending', 'overdue', 'vacant', 'maintenance'
    electricInitial: 310,
    electricCurrent: 350, // 40 kWh * 1500 = Rp 60.000
    facilities: ['AC', 'Kamar Mandi Dalam', 'Kasur Queen', 'WiFi']
  },
  {
    id: 'K102',
    number: '102',
    floor: 1,
    type: 'Standard',
    price: 1200000,
    tenant: 'Rizky Ramadhan',
    phone: '085712345678',
    dueDate: '2026-09-28',
    status: 'paid',
    electricInitial: 190,
    electricCurrent: 215,
    facilities: ['Kipas Angin', 'Kamar Mandi Luar', 'Kasur Single', 'WiFi']
  },
  {
    id: 'K103',
    number: '103',
    floor: 1,
    type: 'VIP',
    price: 2000000,
    tenant: 'Anisa Wijaya',
    phone: '081987654321',
    dueDate: '2026-09-08',
    status: 'overdue',
    electricInitial: 400,
    electricCurrent: 445,
    facilities: ['AC', 'Water Heater', 'Smart TV', 'Balkon', 'WiFi']
  },
  {
    id: 'K104',
    number: '104',
    floor: 1,
    type: 'Standard',
    price: 1200000,
    tenant: null,
    phone: null,
    dueDate: null,
    status: 'vacant',
    electricInitial: 150,
    electricCurrent: 150,
    facilities: ['Kipas Angin', 'Kamar Mandi Luar', 'Kasur Single', 'WiFi']
  },
  {
    id: 'K105',
    number: '105',
    floor: 1,
    type: 'Deluxe',
    price: 1500000,
    tenant: null,
    phone: null,
    dueDate: null,
    status: 'maintenance',
    electricInitial: 180,
    electricCurrent: 180,
    facilities: ['AC (Dalam Perbaikan)', 'Kamar Mandi Dalam', 'Kasur Queen']
  },
  {
    id: 'K201',
    number: '201',
    floor: 2,
    type: 'Deluxe',
    price: 1500000,
    tenant: 'Bagus Setiawan',
    phone: '081399887766',
    dueDate: '2026-10-01',
    status: 'paid',
    electricInitial: 270,
    electricCurrent: 310,
    facilities: ['AC', 'Kamar Mandi Dalam', 'Kasur Queen', 'WiFi']
  },
  {
    id: 'K202',
    number: '202',
    floor: 2,
    type: 'Standard',
    price: 1200000,
    tenant: 'Nadia Putri',
    phone: '082155667788',
    dueDate: '2026-09-18',
    status: 'pending',
    electricInitial: 180,
    electricCurrent: 205,
    facilities: ['Kipas Angin', 'Kamar Mandi Luar', 'Kasur Single', 'WiFi']
  },
  {
    id: 'K203',
    number: '203',
    floor: 2,
    type: 'VIP',
    price: 2000000,
    tenant: null,
    phone: null,
    dueDate: null,
    status: 'vacant',
    electricInitial: 220,
    electricCurrent: 220,
    facilities: ['AC', 'Water Heater', 'Smart TV', 'Balkon', 'WiFi']
  }
];

const ELECTRIC_RATE_PER_KWH = 1500;

// State Aplikasi
let rooms = [];
let currentFilter = 'all';
let searchQuery = '';

// Inisialisasi Aplikasi
document.addEventListener('DOMContentLoaded', () => {
  loadRooms();
  renderDashboard();
  setupEventListeners();

  if (window.lucide) {
    window.lucide.createIcons();
  }
});

function loadRooms() {
  const saved = localStorage.getItem('kostgo-rooms-data');
  if (saved) {
    try {
      rooms = JSON.parse(saved);
    } catch (e) {
      rooms = [...DEFAULT_ROOMS];
    }
  } else {
    rooms = [...DEFAULT_ROOMS];
    saveRooms();
  }
}

function saveRooms() {
  localStorage.setItem('kostgo-rooms-data', JSON.stringify(rooms));
}

function setupEventListeners() {
  // Filter tabs
  document.querySelectorAll('.filter-tab-btn').forEach(btn => {
    btn.addEventListener('click', () => {
      document.querySelectorAll('.filter-tab-btn').forEach(b => {
        b.classList.remove('bg-indigo-600', 'text-white');
        b.classList.add('bg-slate-100', 'dark:bg-slate-800', 'text-slate-600', 'dark:text-slate-300');
      });
      btn.classList.remove('bg-slate-100', 'dark:bg-slate-800', 'text-slate-600', 'dark:text-slate-300');
      btn.classList.add('bg-indigo-600', 'text-white');

      currentFilter = btn.getAttribute('data-filter');
      renderDashboard();
    });
  });

  // Search input
  const searchInput = document.getElementById('search-room-input');
  if (searchInput) {
    searchInput.addEventListener('input', (e) => {
      searchQuery = e.target.value.toLowerCase();
      renderDashboard();
    });
  }

  // Reset demo data button
  const resetBtn = document.getElementById('reset-demo-btn');
  if (resetBtn) {
    resetBtn.addEventListener('click', () => {
      if (confirm('Kembalikan semua data kamar ke kondisi awal demo UAS?')) {
        rooms = [...DEFAULT_ROOMS];
        saveRooms();
        renderDashboard();
        showToast('Data demo berhasil direset!');
      }
    });
  }
}

function renderDashboard() {
  updateStatsCounters();
  renderRoomGrid();
  if (window.lucide) window.lucide.createIcons();
}

/**
 * Update Ringkasan Angka Statistik Atas
 */
function updateStatsCounters() {
  const total = rooms.length;
  const occupied = rooms.filter(r => r.status === 'paid' || r.status === 'pending' || r.status === 'overdue').length;
  const vacant = rooms.filter(r => r.status === 'vacant').length;
  const overdue = rooms.filter(r => r.status === 'overdue' || r.status === 'pending').length;

  const occupancyRate = total > 0 ? Math.round((occupied / total) * 100) : 0;

  // Hitung estimasi omzet sewa kamar terisi
  const totalRevenue = rooms
    .filter(r => r.status === 'paid' || r.status === 'pending' || r.status === 'overdue')
    .reduce((sum, r) => sum + r.price, 0);

  // Hitung total tunggakan (pending + overdue)
  const totalPending = rooms
    .filter(r => r.status === 'pending' || r.status === 'overdue')
    .reduce((sum, r) => sum + r.price, 0);

  // Update DOM elements
  const elTotal = document.getElementById('stat-total-rooms');
  const elOccupied = document.getElementById('stat-occupied-rooms');
  const elVacant = document.getElementById('stat-vacant-rooms');
  const elRate = document.getElementById('stat-occupancy-rate');
  const elRevenue = document.getElementById('stat-total-revenue');
  const elPending = document.getElementById('stat-total-pending');

  if (elTotal) elTotal.textContent = total;
  if (elOccupied) elOccupied.textContent = occupied;
  if (elVacant) elVacant.textContent = vacant;
  if (elRate) elRate.textContent = `${occupancyRate}%`;
  if (elRevenue) elRevenue.textContent = formatRupiah(totalRevenue);
  if (elPending) elPending.textContent = formatRupiah(totalPending);
}

/**
 * Render Kartu-Kartu Kamar di Grid
 */
function renderRoomGrid() {
  const container = document.getElementById('rooms-grid-container');
  if (!container) return;

  const filtered = rooms.filter(room => {
    // Filter status
    let matchFilter = true;
    if (currentFilter === 'vacant') matchFilter = room.status === 'vacant';
    else if (currentFilter === 'occupied') matchFilter = ['paid', 'pending', 'overdue'].includes(room.status);
    else if (currentFilter === 'overdue') matchFilter = ['pending', 'overdue'].includes(room.status);
    else if (currentFilter === 'maintenance') matchFilter = room.status === 'maintenance';

    // Search query
    let matchSearch = true;
    if (searchQuery) {
      matchSearch = room.number.toLowerCase().includes(searchQuery) ||
        (room.tenant && room.tenant.toLowerCase().includes(searchQuery)) ||
        room.type.toLowerCase().includes(searchQuery);
    }

    return matchFilter && matchSearch;
  });

  if (filtered.length === 0) {
    container.innerHTML = `
      <div class="col-span-full py-12 text-center text-slate-400 dark:text-slate-500">
        <i data-lucide="search-x" class="w-12 h-12 mx-auto mb-3 opacity-50"></i>
        <p class="font-medium">Tidak ada kamar yang sesuai dengan filter atau kata kunci pencarian.</p>
      </div>
    `;
    return;
  }

  container.innerHTML = filtered.map(room => {
    const statusMeta = getStatusMeta(room.status);
    const electricUsage = Math.max(0, (room.electricCurrent || 0) - (room.electricInitial || 0));
    const electricCost = electricUsage * ELECTRIC_RATE_PER_KWH;
    const totalBill = room.price + electricCost;

    return `
      <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200 dark:border-slate-700/80 shadow-sm hover:shadow-md transition-all p-5 flex flex-col justify-between relative overflow-hidden group">
        <!-- Top Colored Border Accent -->
        <div class="absolute top-0 left-0 right-0 h-1.5 ${statusMeta.accentBar}"></div>
        
        <div>
          <!-- Header Kamar & Status -->
          <div class="flex items-start justify-between mb-3 mt-1">
            <div>
              <div class="flex items-center gap-2">
                <span class="text-xl font-bold text-slate-900 dark:text-white">Kamar ${room.number}</span>
                <span class="text-xs px-2.5 py-0.5 rounded-full font-medium bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-300">
                  Lt. ${room.floor} • ${room.type}
                </span>
              </div>
              <p class="text-xs text-slate-400 dark:text-slate-500 mt-0.5">${formatRupiah(room.price)} / bulan</p>
            </div>
            <span class="inline-flex items-center gap-1.5 text-xs font-semibold px-2.5 py-1 rounded-full ${statusMeta.badgeClass}">
              <span class="w-1.5 h-1.5 rounded-full ${statusMeta.dotClass}"></span>
              ${statusMeta.label}
            </span>
          </div>

          <!-- Info Penghuni -->
          <div class="my-3 p-3 rounded-xl bg-slate-50 dark:bg-slate-900/50 border border-slate-100 dark:border-slate-800/60">
            ${room.tenant ? `
              <div class="flex items-center justify-between">
                <div class="flex items-center gap-2">
                  <div class="w-8 h-8 rounded-full bg-indigo-100 dark:bg-indigo-950 text-indigo-600 dark:text-indigo-400 font-bold text-xs flex items-center justify-center">
                    ${getInitials(room.tenant)}
                  </div>
                  <div>
                    <h4 class="text-sm font-semibold text-slate-800 dark:text-slate-200">${room.tenant}</h4>
                    <p class="text-[11px] text-slate-400 dark:text-slate-500">${room.phone || '-'}</p>
                  </div>
                </div>
                <div class="text-right">
                  <span class="text-[10px] uppercase font-semibold text-slate-400">Jatuh Tempo</span>
                  <p class="text-xs font-bold ${room.status === 'overdue' ? 'text-rose-500' : 'text-slate-700 dark:text-slate-300'}">
                    ${formatDate(room.dueDate)}
                  </p>
                </div>
              </div>
            ` : `
              <div class="flex items-center gap-2 text-slate-400 dark:text-slate-500 py-1">
                <i data-lucide="user-minus" class="w-4 h-4"></i>
                <span class="text-xs italic">${room.status === 'maintenance' ? 'Kamar sedang diperbaiki' : 'Belum ada penghuni (Siap Huni)'}</span>
              </div>
            `}
          </div>

          <!-- Rincian Listrik & Total -->
          ${room.tenant ? `
            <div class="grid grid-cols-2 gap-2 text-xs mb-4 text-slate-600 dark:text-slate-400">
              <div class="p-2 rounded-lg bg-slate-50 dark:bg-slate-900/30 border border-slate-100 dark:border-slate-800">
                <span class="text-[10px] text-slate-400 block">Meteran Listrik</span>
                <span class="font-semibold text-slate-700 dark:text-slate-200">${electricUsage} kWh</span>
                <span class="text-[10px] text-slate-400 block">(Rp ${formatNumber(electricCost)})</span>
              </div>
              <div class="p-2 rounded-lg bg-slate-50 dark:bg-slate-900/30 border border-slate-100 dark:border-slate-800">
                <span class="text-[10px] text-slate-400 block">Total Tagihan</span>
                <span class="font-bold text-indigo-600 dark:text-indigo-400">${formatRupiah(totalBill)}</span>
              </div>
            </div>
          ` : ''}
        </div>

        <!-- Tombol Aksi Kasir -->
        <div class="pt-3 border-t border-slate-100 dark:border-slate-700/60 flex items-center gap-2">
          ${room.tenant ? `
            ${room.status !== 'paid' ? `
              <button onclick="openPaymentModal('${room.id}')" class="flex-1 py-2 px-3 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-xs font-semibold flex items-center justify-center gap-1.5 transition-colors">
                <i data-lucide="receipt" class="w-3.5 h-3.5"></i>
                Bayar Kasir
              </button>
            ` : `
              <button onclick="openReceiptModal('${room.id}')" class="flex-1 py-2 px-3 bg-emerald-50 dark:bg-emerald-950/40 text-emerald-600 dark:text-emerald-400 hover:bg-emerald-100 rounded-xl text-xs font-semibold flex items-center justify-center gap-1.5 transition-colors">
                <i data-lucide="check-circle" class="w-3.5 h-3.5"></i>
                Cetak Kuitansi
              </button>
            `}
            <button onclick="openWaReminderModal('${room.id}')" title="Kirim Notifikasi WhatsApp" class="p-2 bg-emerald-50 hover:bg-emerald-100 dark:bg-emerald-950/50 dark:hover:bg-emerald-900/50 text-emerald-600 dark:text-emerald-400 rounded-xl text-xs transition-colors">
              <i data-lucide="message-circle" class="w-4 h-4"></i>
            </button>
            <button onclick="openElectricModal('${room.id}')" title="Catat Meteran Listrik" class="p-2 bg-amber-50 hover:bg-amber-100 dark:bg-amber-950/50 dark:hover:bg-amber-900/50 text-amber-600 dark:text-amber-400 rounded-xl text-xs transition-colors">
              <i data-lucide="zap" class="w-4 h-4"></i>
            </button>
          ` : `
            <button onclick="openCheckInModal('${room.id}')" class="w-full py-2 px-3 bg-slate-900 dark:bg-slate-700 hover:bg-slate-800 text-white rounded-xl text-xs font-semibold flex items-center justify-center gap-1.5 transition-colors">
              <i data-lucide="user-plus" class="w-3.5 h-3.5"></i>
              Check-In Penghuni Baru
            </button>
          `}
        </div>
      </div>
    `;
  }).join('');
}

/**
 * Metadata Visual Status Kamar
 */
function getStatusMeta(status) {
  switch (status) {
    case 'paid':
      return {
        label: 'Lunas',
        badgeClass: 'bg-emerald-50 text-emerald-600 dark:bg-emerald-950/40 dark:text-emerald-400',
        dotClass: 'bg-emerald-500',
        accentBar: 'bg-emerald-500'
      };
    case 'pending':
      return {
        label: 'Menunggu Bayar',
        badgeClass: 'bg-amber-50 text-amber-600 dark:bg-amber-950/40 dark:text-amber-400',
        dotClass: 'bg-amber-500',
        accentBar: 'bg-amber-500'
      };
    case 'overdue':
      return {
        label: 'Menunggak',
        badgeClass: 'bg-rose-50 text-rose-600 dark:bg-rose-950/40 dark:text-rose-400 animate-pulse',
        dotClass: 'bg-rose-500',
        accentBar: 'bg-rose-500'
      };
    case 'vacant':
      return {
        label: 'Kosong (Siap Huni)',
        badgeClass: 'bg-blue-50 text-blue-600 dark:bg-blue-950/40 dark:text-blue-400',
        dotClass: 'bg-blue-500',
        accentBar: 'bg-blue-500'
      };
    case 'maintenance':
      return {
        label: 'Perbaikan',
        badgeClass: 'bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-400',
        dotClass: 'bg-slate-400',
        accentBar: 'bg-slate-400'
      };
    default:
      return {
        label: status,
        badgeClass: 'bg-slate-100 text-slate-600',
        dotClass: 'bg-slate-400',
        accentBar: 'bg-slate-300'
      };
  }
}

// -------------------------------------------------------------
// MODALS LOGIC (Bayar Kasir, Kirim WA, Meteran Listrik, Kuitansi)
// -------------------------------------------------------------

/**
 * 1. Modal Kasir Terima Pembayaran
 */
window.openPaymentModal = function(roomId) {
  const room = rooms.find(r => r.id === roomId);
  if (!room) return;

  const electricUsage = Math.max(0, (room.electricCurrent || 0) - (room.electricInitial || 0));
  const electricCost = electricUsage * ELECTRIC_RATE_PER_KWH;
  const total = room.price + electricCost;

  const modalHtml = `
    <div id="active-modal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm animate-fadeIn">
      <div class="bg-white dark:bg-slate-800 rounded-2xl max-w-md w-full p-6 shadow-2xl border border-slate-200 dark:border-slate-700">
        <div class="flex items-center justify-between pb-3 border-b border-slate-100 dark:border-slate-700">
          <div class="flex items-center gap-2">
            <div class="p-2 rounded-lg bg-indigo-50 dark:bg-indigo-950 text-indigo-600 dark:text-indigo-400">
              <i data-lucide="receipt" class="w-5 h-5"></i>
            </div>
            <div>
              <h3 class="font-bold text-slate-900 dark:text-white">Kasir Pembayaran Kost</h3>
              <p class="text-xs text-slate-400">Kamar ${room.number} • ${room.tenant}</p>
            </div>
          </div>
          <button onclick="closeModal()" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200">
            <i data-lucide="x" class="w-5 h-5"></i>
          </button>
        </div>

        <div class="space-y-3 py-4 text-sm">
          <div class="flex justify-between text-slate-600 dark:text-slate-300">
            <span>Sewa Kamar (${room.type}):</span>
            <span class="font-semibold text-slate-900 dark:text-white">${formatRupiah(room.price)}</span>
          </div>
          <div class="flex justify-between text-slate-600 dark:text-slate-300">
            <span>Listrik (${electricUsage} kWh @ Rp 1.500):</span>
            <span class="font-semibold text-slate-900 dark:text-white">${formatRupiah(electricCost)}</span>
          </div>
          <div class="flex justify-between text-slate-600 dark:text-slate-300">
            <span>Iuran Sampah & WiFi:</span>
            <span class="font-semibold text-emerald-600 dark:text-emerald-400">Gratis (Termasuk)</span>
          </div>
          <div class="pt-3 border-t border-slate-200 dark:border-slate-700 flex justify-between items-center">
            <span class="font-bold text-slate-900 dark:text-white text-base">Total Bayar:</span>
            <span class="font-bold text-indigo-600 dark:text-indigo-400 text-lg">${formatRupiah(total)}</span>
          </div>

          <div class="pt-2">
            <label class="block text-xs font-semibold text-slate-600 dark:text-slate-400 mb-1">Metode Pembayaran:</label>
            <select id="payment-method-select" class="w-full px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-800 dark:text-slate-200 text-sm">
              <option value="QRIS">QRIS Instan (Gopay / OVO / Dana / ShopeePay)</option>
              <option value="Transfer BCA">Transfer Bank BCA (Virtual Account)</option>
              <option value="Transfer Mandiri">Transfer Bank Mandiri</option>
              <option value="Tunai">Tunai / Cash Langsung ke Penjaga</option>
            </select>
          </div>
        </div>

        <div class="flex gap-2 pt-3 border-t border-slate-100 dark:border-slate-700">
          <button onclick="closeModal()" class="flex-1 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 text-xs font-semibold hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors">
            Batal
          </button>
          <button onclick="processPayment('${room.id}')" class="flex-1 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold flex items-center justify-center gap-1.5 transition-colors shadow-sm">
            <i data-lucide="check" class="w-4 h-4"></i>
            Konfirmasi Lunas
          </button>
        </div>
      </div>
    </div>
  `;

  renderModal(modalHtml);
};

window.processPayment = function(roomId) {
  const room = rooms.find(r => r.id === roomId);
  if (!room) return;

  const method = document.getElementById('payment-method-select')?.value || 'QRIS';

  // Update room status
  room.status = 'paid';
  // Perbarui meteran awal ke posisi akhir saat ini
  room.electricInitial = room.electricCurrent;
  saveRooms();
  closeModal();
  renderDashboard();

  showToast(`Pembayaran Kamar ${room.number} via ${method} berhasil dicatat!`);

  // Tampilkan kuitansi langsung
  setTimeout(() => {
    openReceiptModal(roomId);
  }, 400);
};

/**
 * 2. Modal Cetak Kuitansi Resmi / Invoice PDF
 */
window.openReceiptModal = function(roomId) {
  const room = rooms.find(r => r.id === roomId);
  if (!room) return;

  const invoiceNo = `INV-KG-${new Date().getFullYear()}${(new Date().getMonth()+1).toString().padStart(2, '0')}-${room.number}`;
  const todayStr = new Date().toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' });

  const modalHtml = `
    <div id="active-modal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm animate-fadeIn">
      <div class="bg-white dark:bg-slate-900 rounded-2xl max-w-lg w-full p-6 shadow-2xl border border-slate-200 dark:border-slate-700 max-h-[90vh] overflow-y-auto">
        <div class="flex items-center justify-between pb-3 border-b border-slate-100 dark:border-slate-800 no-print">
          <div class="flex items-center gap-2">
            <div class="p-2 rounded-lg bg-emerald-50 dark:bg-emerald-950 text-emerald-600">
              <i data-lucide="file-check" class="w-5 h-5"></i>
            </div>
            <div>
              <h3 class="font-bold text-slate-900 dark:text-white">Kuitansi Pembayaran Digital</h3>
              <p class="text-xs text-slate-400">Siap dicetak atau dikirim ke WhatsApp penghuni</p>
            </div>
          </div>
          <button onclick="closeModal()" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200">
            <i data-lucide="x" class="w-5 h-5"></i>
          </button>
        </div>

        <!-- Printable Document Area -->
        <div id="printable-receipt" class="p-6 my-4 bg-white text-slate-900 rounded-xl border border-slate-200 shadow-sm font-sans">
          <div class="flex justify-between items-start border-b border-slate-200 pb-4 mb-4">
            <div>
              <div class="flex items-center gap-2 mb-1">
                <span class="w-3 h-3 rounded-full bg-indigo-600"></span>
                <span class="font-extrabold text-lg tracking-tight text-indigo-900">KostGo Residence</span>
              </div>
              <p class="text-[11px] text-slate-500">Jl. Kampus Merdeka No. 42, Sleman, D.I. Yogyakarta</p>
              <p class="text-[11px] text-slate-500">WhatsApp: 0812-3456-7890</p>
            </div>
            <div class="text-right">
              <span class="text-xs font-mono font-bold text-slate-700">${invoiceNo}</span>
              <p class="text-[11px] text-slate-500 mt-0.5">Tanggal: ${todayStr}</p>
              <span class="inline-block mt-1 text-[11px] font-bold text-emerald-700 bg-emerald-100 px-2 py-0.5 rounded">LUNAS</span>
            </div>
          </div>

          <div class="mb-4 text-xs">
            <p class="text-slate-500">Telah Diterima Dari:</p>
            <p class="font-bold text-slate-800 text-sm">${room.tenant} (Kamar ${room.number})</p>
            <p class="text-slate-500">Tipe Kamar: ${room.type} (Lantai ${room.floor})</p>
          </div>

          <table class="w-full text-xs text-left mb-4">
            <thead>
              <tr class="border-b border-slate-200 text-slate-500">
                <th class="py-2">Deskripsi Layanan</th>
                <th class="py-2 text-right">Jumlah</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
              <tr>
                <td class="py-2 text-slate-800">Sewa Kamar Periode 1 Bulan</td>
                <td class="py-2 text-right font-medium">${formatRupiah(room.price)}</td>
              </tr>
              <tr>
                <td class="py-2 text-slate-800">Pemakaian Listrik (${(room.electricCurrent || 0) - (room.electricInitial || 0)} kWh)</td>
                <td class="py-2 text-right font-medium">${formatRupiah(Math.max(0, ((room.electricCurrent || 0) - (room.electricInitial || 0)) * ELECTRIC_RATE_PER_KWH))}</td>
              </tr>
              <tr>
                <td class="py-2 text-slate-800">Kebersihan, WiFi & Air</td>
                <td class="py-2 text-right font-medium text-emerald-600">Rp 0 (Termasuk)</td>
              </tr>
              <tr class="font-bold text-slate-900 border-t border-slate-200">
                <td class="py-2.5">Total Diterima</td>
                <td class="py-2.5 text-right text-indigo-700 text-sm">${formatRupiah(room.price + Math.max(0, ((room.electricCurrent || 0) - (room.electricInitial || 0)) * ELECTRIC_RATE_PER_KWH))}</td>
              </tr>
            </tbody>
          </table>

          <div class="flex justify-between items-end pt-4 border-t border-slate-200 text-[11px] text-slate-500">
            <div>
              <p class="italic text-[10px]">Kuitansi ini adalah bukti pembayaran sah yang dikeluarkan oleh sistem KostGo.</p>
            </div>
            <div class="text-center">
              <p class="mb-6">Pengelola Kost,</p>
              <p class="font-bold text-slate-800 underline">Admin KostGo</p>
            </div>
          </div>
        </div>

        <div class="flex gap-2 pt-2 border-t border-slate-100 dark:border-slate-800 no-print">
          <button onclick="closeModal()" class="flex-1 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 text-xs font-semibold hover:bg-slate-50 dark:hover:bg-slate-800 transition-colors">
            Tutup
          </button>
          <button onclick="window.print()" class="flex-1 py-2.5 rounded-xl bg-slate-900 dark:bg-slate-700 hover:bg-slate-800 text-white text-xs font-semibold flex items-center justify-center gap-1.5 transition-colors">
            <i data-lucide="printer" class="w-4 h-4"></i>
            Cetak Kuitansi
          </button>
        </div>
      </div>
    </div>
  `;

  renderModal(modalHtml);
};

/**
 * 3. Modal Generator Pesan Notifikasi WhatsApp
 */
window.openWaReminderModal = function(roomId) {
  const room = rooms.find(r => r.id === roomId);
  if (!room) return;

  const electricUsage = Math.max(0, (room.electricCurrent || 0) - (room.electricInitial || 0));
  const electricCost = electricUsage * ELECTRIC_RATE_PER_KWH;
  const total = room.price + electricCost;
  const dueFormatted = formatDate(room.dueDate);

  // Template Pesan WA Profesional
  const waMessage = `Halo Kak *${room.tenant}*,\n\nKami menginformasikan rincian tagihan sewa Kamar *${room.number}* di *KostGo Residence*:\n\n• Sewa Kamar: ${formatRupiah(room.price)}\n• Pemakaian Listrik: ${electricUsage} kWh (${formatRupiah(electricCost)})\n• Total Tagihan: *${formatRupiah(total)}*\n• Tanggal Jatuh Tempo: *${dueFormatted}*\n\nPembayaran dapat ditransfer via QRIS atau Rekening BCA: 1234-5678-90 a.n KostGo Residence.\n\nMohon konfirmasi jika sudah melakukan transfer. Terima kasih! 🙏`;

  const phoneSanitized = (room.phone || '').replace(/[^0-9]/g, '');
  const waLink = `https://wa.me/${phoneSanitized.startsWith('0') ? '62' + phoneSanitized.substring(1) : phoneSanitized}?text=${encodeURIComponent(waMessage)}`;

  const modalHtml = `
    <div id="active-modal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm animate-fadeIn">
      <div class="bg-white dark:bg-slate-800 rounded-2xl max-w-md w-full p-6 shadow-2xl border border-slate-200 dark:border-slate-700">
        <div class="flex items-center justify-between pb-3 border-b border-slate-100 dark:border-slate-700">
          <div class="flex items-center gap-2">
            <div class="p-2 rounded-lg bg-emerald-50 dark:bg-emerald-950 text-emerald-600">
              <i data-lucide="message-circle" class="w-5 h-5"></i>
            </div>
            <div>
              <h3 class="font-bold text-slate-900 dark:text-white">Kirim Pengingat WhatsApp</h3>
              <p class="text-xs text-slate-400">Pesan otomatis tanpa perlu ketik manual</p>
            </div>
          </div>
          <button onclick="closeModal()" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200">
            <i data-lucide="x" class="w-5 h-5"></i>
          </button>
        </div>

        <div class="py-4 space-y-3">
          <div>
            <label class="block text-xs font-semibold text-slate-500 dark:text-slate-400 mb-1">Nomor WhatsApp Tujuan:</label>
            <input type="text" readonly value="${room.phone} (${room.tenant})" class="w-full px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 text-xs font-medium">
          </div>

          <div>
            <label class="block text-xs font-semibold text-slate-500 dark:text-slate-400 mb-1">Preview Pesan WhatsApp:</label>
            <textarea id="wa-text-area" rows="8" readonly class="w-full p-3 rounded-xl bg-emerald-50/50 dark:bg-emerald-950/20 border border-emerald-200 dark:border-emerald-800/50 text-slate-800 dark:text-slate-200 text-xs font-mono leading-relaxed resize-none">${waMessage}</textarea>
          </div>
        </div>

        <div class="flex gap-2 pt-3 border-t border-slate-100 dark:border-slate-700">
          <button onclick="copyWaText()" class="flex-1 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 text-xs font-semibold hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors flex items-center justify-center gap-1.5">
            <i data-lucide="copy" class="w-4 h-4"></i>
            Salin Pesan
          </button>
          <a href="${waLink}" target="_blank" rel="noopener noreferrer" class="flex-1 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold flex items-center justify-center gap-1.5 transition-colors shadow-sm text-center">
            <i data-lucide="send" class="w-4 h-4"></i>
            Kirim ke WhatsApp
          </a>
        </div>
      </div>
    </div>
  `;

  renderModal(modalHtml);
};

window.copyWaText = function() {
  const textarea = document.getElementById('wa-text-area');
  if (textarea) {
    textarea.select();
    navigator.clipboard.writeText(textarea.value);
    showToast('Pesan WhatsApp berhasil disalin ke clipboard!');
  }
};

/**
 * 4. Modal Catat Meteran Listrik
 */
window.openElectricModal = function(roomId) {
  const room = rooms.find(r => r.id === roomId);
  if (!room) return;

  const modalHtml = `
    <div id="active-modal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm animate-fadeIn">
      <div class="bg-white dark:bg-slate-800 rounded-2xl max-w-sm w-full p-6 shadow-2xl border border-slate-200 dark:border-slate-700">
        <div class="flex items-center justify-between pb-3 border-b border-slate-100 dark:border-slate-700">
          <div class="flex items-center gap-2">
            <div class="p-2 rounded-lg bg-amber-50 dark:bg-amber-950 text-amber-600">
              <i data-lucide="zap" class="w-5 h-5"></i>
            </div>
            <div>
              <h3 class="font-bold text-slate-900 dark:text-white">Meteran Listrik</h3>
              <p class="text-xs text-slate-400">Kamar ${room.number} • ${room.tenant}</p>
            </div>
          </div>
          <button onclick="closeModal()" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200">
            <i data-lucide="x" class="w-5 h-5"></i>
          </button>
        </div>

        <div class="py-4 space-y-3 text-sm">
          <div>
            <label class="block text-xs font-semibold text-slate-500 dark:text-slate-400 mb-1">Angka Meteran Awal (Bulan Lalu):</label>
            <input type="number" readonly value="${room.electricInitial || 0}" class="w-full px-3 py-2 rounded-xl bg-slate-100 dark:bg-slate-900 text-slate-500 text-xs font-mono">
          </div>

          <div>
            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Angka Meteran Baru (Hari Ini):</label>
            <input id="new-meter-input" type="number" value="${room.electricCurrent || 0}" min="${room.electricInitial || 0}" class="w-full px-3 py-2 rounded-xl bg-white dark:bg-slate-900 border border-indigo-300 dark:border-indigo-700 text-slate-900 dark:text-white text-sm font-bold focus:ring-2 focus:ring-indigo-500">
            <p class="text-[11px] text-slate-400 mt-1">Tarif listrik: Rp 1.500 per kWh</p>
          </div>
        </div>

        <div class="flex gap-2 pt-3 border-t border-slate-100 dark:border-slate-700">
          <button onclick="closeModal()" class="flex-1 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 text-xs font-semibold">
            Batal
          </button>
          <button onclick="saveElectricMeter('${room.id}')" class="flex-1 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold">
            Simpan Meteran
          </button>
        </div>
      </div>
    </div>
  `;

  renderModal(modalHtml);
};

window.saveElectricMeter = function(roomId) {
  const room = rooms.find(r => r.id === roomId);
  const input = document.getElementById('new-meter-input');
  if (!room || !input) return;

  const newVal = parseInt(input.value, 10);
  if (isNaN(newVal) || newVal < (room.electricInitial || 0)) {
    alert('Angka meteran baru tidak boleh lebih kecil dari meteran awal!');
    return;
  }

  room.electricCurrent = newVal;
  saveRooms();
  closeModal();
  renderDashboard();
  showToast(`Meteran listrik Kamar ${room.number} berhasil diperbarui.`);
};

/**
 * 5. Modal Check-In Penghuni Baru
 */
window.openCheckInModal = function(roomId) {
  const room = rooms.find(r => r.id === roomId);
  if (!room) return;

  const modalHtml = `
    <div id="active-modal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm animate-fadeIn">
      <div class="bg-white dark:bg-slate-800 rounded-2xl max-w-md w-full p-6 shadow-2xl border border-slate-200 dark:border-slate-700">
        <div class="flex items-center justify-between pb-3 border-b border-slate-100 dark:border-slate-700">
          <div class="flex items-center gap-2">
            <div class="p-2 rounded-lg bg-indigo-50 dark:bg-indigo-950 text-indigo-600">
              <i data-lucide="user-plus" class="w-5 h-5"></i>
            </div>
            <div>
              <h3 class="font-bold text-slate-900 dark:text-white">Check-In Penghuni Baru</h3>
              <p class="text-xs text-slate-400">Kamar ${room.number} (${room.type})</p>
            </div>
          </div>
          <button onclick="closeModal()" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200">
            <i data-lucide="x" class="w-5 h-5"></i>
          </button>
        </div>

        <div class="py-4 space-y-3 text-xs">
          <div>
            <label class="block font-semibold text-slate-700 dark:text-slate-300 mb-1">Nama Lengkap Penghuni:</label>
            <input id="checkin-name" type="text" placeholder="Contoh: Farhan Maulana" class="w-full px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-800 dark:text-slate-200">
          </div>

          <div>
            <label class="block font-semibold text-slate-700 dark:text-slate-300 mb-1">Nomor WhatsApp:</label>
            <input id="checkin-phone" type="text" placeholder="Contoh: 081234567890" class="w-full px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-800 dark:text-slate-200">
          </div>

          <div>
            <label class="block font-semibold text-slate-700 dark:text-slate-300 mb-1">Tanggal Mulai Sewa / Jatuh Tempo:</label>
            <input id="checkin-date" type="date" value="${new Date().toISOString().split('T')[0]}" class="w-full px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-800 dark:text-slate-200">
          </div>
        </div>

        <div class="flex gap-2 pt-3 border-t border-slate-100 dark:border-slate-700">
          <button onclick="closeModal()" class="flex-1 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 text-xs font-semibold">
            Batal
          </button>
          <button onclick="saveCheckIn('${room.id}')" class="flex-1 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold">
            Simpan Penghuni
          </button>
        </div>
      </div>
    </div>
  `;

  renderModal(modalHtml);
};

window.saveCheckIn = function(roomId) {
  const room = rooms.find(r => r.id === roomId);
  const nameInput = document.getElementById('checkin-name');
  const phoneInput = document.getElementById('checkin-phone');
  const dateInput = document.getElementById('checkin-date');

  if (!nameInput?.value.trim()) {
    alert('Nama penghuni wajib diisi!');
    return;
  }

  room.tenant = nameInput.value.trim();
  room.phone = phoneInput?.value.trim() || '081234567890';
  room.dueDate = dateInput?.value || new Date().toISOString().split('T')[0];
  room.status = 'pending';

  saveRooms();
  closeModal();
  renderDashboard();
  showToast(`Penghuni baru ${room.tenant} berhasil didaftarkan di Kamar ${room.number}!`);
};

// -------------------------------------------------------------
// HELPER UTILITIES
// -------------------------------------------------------------

function renderModal(html) {
  closeModal();
  const wrapper = document.createElement('div');
  wrapper.id = 'modal-wrapper';
  wrapper.innerHTML = html;
  document.body.appendChild(wrapper);
  if (window.lucide) window.lucide.createIcons();
}

window.closeModal = function() {
  const wrapper = document.getElementById('modal-wrapper');
  if (wrapper) wrapper.remove();
};

function formatRupiah(number) {
  return new Intl.NumberFormat('id-ID', {
    style: 'currency',
    currency: 'IDR',
    maximumFractionDigits: 0
  }).format(number);
}

function formatNumber(number) {
  return new Intl.NumberFormat('id-ID').format(number);
}

function formatDate(dateStr) {
  if (!dateStr) return '-';
  const d = new Date(dateStr);
  return d.toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' });
}

function getInitials(name) {
  if (!name) return '??';
  return name.split(' ').map(n => n[0]).slice(0, 2).join('').toUpperCase();
}

function showToast(message) {
  const toast = document.createElement('div');
  toast.className = 'fixed bottom-6 right-6 z-50 bg-slate-900 text-white dark:bg-white dark:text-slate-900 px-4 py-3 rounded-2xl shadow-xl border border-slate-700/50 flex items-center gap-2.5 text-xs font-semibold animate-bounce';
  toast.innerHTML = `<span class="w-2 h-2 rounded-full bg-emerald-400"></span> ${message}`;
  document.body.appendChild(toast);
  setTimeout(() => {
    toast.remove();
  }, 3500);
}
