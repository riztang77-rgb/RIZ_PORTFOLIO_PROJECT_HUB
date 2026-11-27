// =====================================================
// SISTEM HAJI MODERN — main.js
// =====================================================
document.addEventListener('DOMContentLoaded', function () {

  // ---- Sidebar toggle ----
  const toggleBtn = document.getElementById('toggleSidebar');
  const sidebar = document.getElementById('sidebarEl');
  if (toggleBtn && sidebar) {
    toggleBtn.addEventListener('click', () => sidebar.classList.toggle('collapsed'));
  }

  // ---- Dropdown helper ----
  function setupDropdown(btnId, menuId) {
    const btn = document.getElementById(btnId);
    const menu = document.getElementById(menuId);
    if (!btn || !menu) return;
    btn.addEventListener('click', (e) => {
      e.stopPropagation();
      document.querySelectorAll('.quick-action-menu.show, .notif-menu.show').forEach(m => {
        if (m !== menu) m.classList.remove('show');
      });
      menu.classList.toggle('show');
    });
  }
  setupDropdown('quickActionBtn', 'quickActionMenu');
  setupDropdown('notifBtn', 'notifMenu');

  document.addEventListener('click', () => {
    document.querySelectorAll('.quick-action-menu.show, .notif-menu.show').forEach(m => m.classList.remove('show'));
  });

  // ---- Global live search ----
  const searchInput = document.getElementById('globalSearchInput');
  const searchResults = document.getElementById('globalSearchResults');
  let searchTimer = null;

  if (searchInput) {
    searchInput.addEventListener('input', function () {
      clearTimeout(searchTimer);
      const q = this.value.trim();
      if (q.length < 2) { searchResults.classList.remove('show'); return; }
      searchTimer = setTimeout(() => runGlobalSearch(q), 300);
    });
    searchInput.addEventListener('focus', function () {
      if (this.value.trim().length >= 2) searchResults.classList.add('show');
    });
    document.addEventListener('click', (e) => {
      if (!e.target.closest('.global-search')) searchResults.classList.remove('show');
    });
  }

  function runGlobalSearch(q) {
    fetch(BASE_URL + 'api/search.php?q=' + encodeURIComponent(q))
      .then(r => r.json())
      .then(data => renderSearchResults(data))
      .catch(() => { searchResults.innerHTML = '<div class="search-result-empty">Terjadi kesalahan pencarian.</div>'; searchResults.classList.add('show'); });
  }

  function renderSearchResults(data) {
    let html = '';
    const groups = [
      { key: 'jamaah', label: 'Jamaah', icon: 'fa-user' },
      { key: 'paket', label: 'Paket', icon: 'fa-suitcase-rolling' },
      { key: 'invoice', label: 'Invoice', icon: 'fa-file-invoice' },
      { key: 'transaksi', label: 'Transaksi', icon: 'fa-receipt' },
    ];
    let total = 0;
    groups.forEach(g => {
      const items = data[g.key] || [];
      if (items.length === 0) return;
      total += items.length;
      html += `<div class="search-result-category">${g.label}</div>`;
      items.forEach(item => {
        html += `<a href="${item.url}" class="search-result-item">
                    <span class="srt-title"><i class="fa-solid ${g.icon}"></i> ${item.title}</span>
                    <span class="srt-meta">${item.meta}</span>
                  </a>`;
      });
    });
    if (total === 0) html = '<div class="search-result-empty">Tidak ditemukan hasil untuk pencarian ini.</div>';
    searchResults.innerHTML = html;
    searchResults.classList.add('show');
  }

  // ---- Confirm delete ----
  document.querySelectorAll('.confirm-delete').forEach(el => {
    el.addEventListener('click', function (e) {
      if (!confirm('Yakin ingin menghapus data ini? Tindakan ini tidak dapat dibatalkan.')) {
        e.preventDefault();
      }
    });
  });
});

// ---- Chart helpers (dipanggil dari dashboard.php) ----
function renderKeuanganChart(canvasId, labels, pemasukan, pengeluaran) {
  const ctx = document.getElementById(canvasId);
  if (!ctx) return;
  new Chart(ctx, {
    type: 'line',
    data: {
      labels: labels,
      datasets: [
        { label: 'Pemasukan', data: pemasukan, borderColor: '#18a066', backgroundColor: 'rgba(24,160,102,0.12)', tension: 0.35, fill: true },
        { label: 'Pengeluaran', data: pengeluaran, borderColor: '#e0523c', backgroundColor: 'rgba(224,82,60,0.1)', tension: 0.35, fill: true },
      ]
    },
    options: {
      responsive: true,
      plugins: { legend: { position: 'bottom', labels: { boxWidth: 10, font: { size: 11.5 } } } },
      scales: { y: { ticks: { callback: (v) => 'Rp ' + (v/1000000).toFixed(1) + 'jt' } } }
    }
  });
}

function renderJamaahChart(canvasId, labels, values) {
  const ctx = document.getElementById(canvasId);
  if (!ctx) return;
  new Chart(ctx, {
    type: 'bar',
    data: {
      labels: labels,
      datasets: [{ label: 'Jumlah Jamaah', data: values, backgroundColor: '#d4af37', borderRadius: 8, maxBarThickness: 34 }]
    },
    options: {
      responsive: true,
      plugins: { legend: { display: false } },
      scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
    }
  });
}
