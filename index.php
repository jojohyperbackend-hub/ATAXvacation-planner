<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Vacation Planner</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inconsolata:wght@400;500&family=Poppins:wght@600;700&family=Roboto:wght@400;500&display=swap" rel="stylesheet">
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    :root {
      --primary:   #FCA311;
      --secondary: #14213D;
      --success:   #16A34A;
      --warning:   #D97706;
      --danger:    #DC2626;
      --surface:   #FFFFFF;
      --text:      #000000;
      --neutral:   #E5E5E5;

      --radius-sm: 4px;
      --radius-md: 8px;

      --sp-xs: 4px;
      --sp-sm: 8px;
      --sp-md: 16px;
      --sp-lg: 24px;
      --sp-xl: 32px;

      --font-display: 'Poppins', sans-serif;
      --font-body:    'Roboto', sans-serif;
      --font-label:   'Inconsolata', monospace;
    }

    body {
      font-family: var(--font-body);
      font-size: 1rem;
      color: var(--text);
      background: var(--surface);
      line-height: 1.5;
      min-height: 100vh;
    }

    /* ── Navbar ── */
    .navbar {
      background: var(--secondary);
      height: 56px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 0 var(--sp-xl);
      position: sticky;
      top: 0;
      z-index: 100;
    }
    .navbar-brand {
      font-family: var(--font-display);
      font-size: 1.25rem;
      font-weight: 700;
      color: var(--surface);
      letter-spacing: -0.01em;
    }
    .navbar-brand span { color: var(--primary); }
    .navbar-meta {
      font-family: var(--font-label);
      font-size: 0.75rem;
      color: rgba(255,255,255,0.5);
      text-transform: uppercase;
      letter-spacing: 0.08em;
    }

    /* ── Layout ── */
    .page {
      max-width: 1120px;
      margin: 0 auto;
      padding: var(--sp-xl) var(--sp-md);
    }

    /* ── Section header ── */
    .section-header {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-bottom: var(--sp-lg);
      flex-wrap: wrap;
      gap: var(--sp-sm);
    }
    .section-title {
      font-family: var(--font-display);
      font-size: 1.5rem;
      font-weight: 600;
      line-height: 1.2;
    }

    /* ── Buttons ── */
    .btn {
      display: inline-flex;
      align-items: center;
      gap: var(--sp-xs);
      height: 40px;
      padding: 0 var(--sp-md);
      border-radius: var(--radius-md);
      font-family: var(--font-body);
      font-size: 0.875rem;
      font-weight: 500;
      cursor: pointer;
      border: none;
      text-decoration: none;
      transition: opacity 0.15s, background 0.15s;
      white-space: nowrap;
    }
    .btn:hover { opacity: 0.85; }
    .btn:active { opacity: 0.7; }
    .btn-primary  { background: var(--primary); color: var(--text); }
    .btn-secondary { background: var(--secondary); color: var(--surface); }
    .btn-ghost    { background: transparent; color: var(--text); border: 1px solid var(--text); }
    .btn-danger   { background: var(--danger); color: var(--surface); }
    .btn-sm       { height: 32px; padding: 0 var(--sp-sm); font-size: 0.75rem; }

    /* ── Form ── */
    .form-group { display: flex; flex-direction: column; gap: var(--sp-xs); }
    .form-label {
      font-family: var(--font-label);
      font-size: 0.75rem;
      font-weight: 500;
      text-transform: uppercase;
      letter-spacing: 0.06em;
      color: var(--text);
    }
    .form-input {
      background: var(--neutral);
      border: 1px solid var(--neutral);
      border-radius: var(--radius-sm);
      padding: var(--sp-sm) 12px;
      font-family: var(--font-body);
      font-size: 1rem;
      color: var(--text);
      width: 100%;
      transition: border-color 0.15s;
      outline: none;
    }
    .form-input:focus { border-color: var(--primary); }

    .form-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
      gap: var(--sp-md);
    }
    .form-grid .span-2 { grid-column: span 2; }

    /* ── Card ── */
    .card {
      background: var(--surface);
      border: 1px solid var(--neutral);
      border-radius: var(--radius-md);
      padding: var(--sp-md);
    }
    .card + .card { margin-top: var(--sp-md); }

    /* ── Trip card ── */
    .trip-list { display: flex; flex-direction: column; gap: var(--sp-md); }
    .trip-card {
      background: var(--surface);
      border: 1px solid var(--neutral);
      border-radius: var(--radius-md);
      padding: var(--sp-md);
      display: grid;
      grid-template-columns: 1fr auto;
      gap: var(--sp-md);
      align-items: start;
      cursor: pointer;
      transition: border-color 0.15s;
    }
    .trip-card:hover { border-color: var(--primary); }
    .trip-card.active { border-color: var(--primary); border-width: 2px; }

    .trip-card-main { display: flex; flex-direction: column; gap: var(--sp-xs); }
    .trip-name {
      font-family: var(--font-display);
      font-size: 1.25rem;
      font-weight: 600;
      line-height: 1.2;
    }
    .trip-destination {
      font-size: 0.875rem;
      color: #555;
    }
    .trip-meta {
      display: flex;
      flex-wrap: wrap;
      gap: var(--sp-sm);
      margin-top: var(--sp-xs);
    }
    .badge {
      font-family: var(--font-label);
      font-size: 0.75rem;
      font-weight: 500;
      text-transform: uppercase;
      letter-spacing: 0.04em;
      background: var(--neutral);
      color: var(--text);
      border-radius: var(--radius-sm);
      padding: 2px 8px;
    }
    .badge-gold { background: var(--primary); color: var(--text); }

    .trip-card-actions { display: flex; gap: var(--sp-xs); align-items: flex-start; flex-shrink: 0; }

    /* ── Budget bar ── */
    .budget-section { margin-top: var(--sp-sm); }
    .budget-row {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: var(--sp-xs);
    }
    .budget-label {
      font-family: var(--font-label);
      font-size: 0.75rem;
      text-transform: uppercase;
      letter-spacing: 0.04em;
    }
    .budget-value { font-size: 0.875rem; font-weight: 500; }
    .progress-track {
      background: var(--neutral);
      border-radius: 3px;
      height: 6px;
      overflow: hidden;
    }
    .progress-fill {
      background: var(--primary);
      height: 100%;
      border-radius: 3px;
      transition: width 0.4s ease;
    }
    .progress-fill.over { background: var(--danger); }

    /* ── Detail panel ── */
    .detail-panel { display: none; }
    .detail-panel.visible { display: block; }

    .tabs {
      display: flex;
      border-bottom: 1px solid var(--neutral);
      margin-bottom: var(--sp-lg);
      gap: 0;
    }
    .tab-btn {
      font-family: var(--font-label);
      font-size: 0.75rem;
      font-weight: 500;
      text-transform: uppercase;
      letter-spacing: 0.06em;
      padding: var(--sp-sm) var(--sp-md);
      background: none;
      border: none;
      cursor: pointer;
      color: #888;
      border-bottom: 2px solid transparent;
      margin-bottom: -1px;
      transition: color 0.15s, border-color 0.15s;
    }
    .tab-btn:hover { color: var(--text); }
    .tab-btn.active { color: var(--text); border-bottom-color: var(--primary); }

    .tab-content { display: none; }
    .tab-content.active { display: block; }

    /* ── Itinerary ── */
    .day-group { margin-bottom: var(--sp-xl); }
    .day-label {
      font-family: var(--font-display);
      font-size: 1rem;
      font-weight: 600;
      margin-bottom: var(--sp-md);
      display: flex;
      align-items: center;
      gap: var(--sp-sm);
    }
    .day-label::after {
      content: '';
      flex: 1;
      height: 1px;
      background: var(--neutral);
    }

    .activity-row {
      display: grid;
      grid-template-columns: 80px 1fr auto;
      gap: var(--sp-sm) var(--sp-md);
      align-items: center;
      padding: var(--sp-sm) 0;
      border-bottom: 1px solid var(--neutral);
    }
    .activity-time {
      font-family: var(--font-label);
      font-size: 0.75rem;
      color: #888;
    }
    .activity-info { display: flex; flex-direction: column; gap: 2px; }
    .activity-name { font-weight: 500; font-size: 0.875rem; }
    .activity-place { font-size: 0.75rem; color: #666; }
    .activity-cost {
      font-family: var(--font-label);
      font-size: 0.75rem;
      font-weight: 500;
      color: var(--text);
      white-space: nowrap;
    }

    /* ── Expenses ── */
    .expense-categories { display: flex; flex-direction: column; gap: var(--sp-md); }
    .expense-cat-row {
      display: grid;
      grid-template-columns: 120px 1fr 120px;
      gap: var(--sp-md);
      align-items: center;
    }
    .expense-cat-name {
      font-family: var(--font-label);
      font-size: 0.75rem;
      text-transform: uppercase;
      letter-spacing: 0.04em;
    }

    /* ── Empty state ── */
    .empty-state {
      padding: var(--sp-xl) var(--sp-md);
      text-align: center;
      border: 1px dashed var(--neutral);
      border-radius: var(--radius-md);
    }
    .empty-state p {
      font-size: 0.875rem;
      color: #888;
      margin-bottom: var(--sp-md);
    }

    /* ── Modal ── */
    .modal-overlay {
      position: fixed;
      inset: 0;
      background: rgba(0,0,0,0.4);
      display: none;
      align-items: center;
      justify-content: center;
      z-index: 200;
      padding: var(--sp-md);
    }
    .modal-overlay.open { display: flex; }
    .modal {
      background: var(--surface);
      border-radius: var(--radius-md);
      padding: var(--sp-lg);
      width: 100%;
      max-width: 560px;
      max-height: 90vh;
      overflow-y: auto;
    }
    .modal-header {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-bottom: var(--sp-lg);
    }
    .modal-title {
      font-family: var(--font-display);
      font-size: 1.25rem;
      font-weight: 600;
    }
    .modal-close {
      background: none;
      border: none;
      font-size: 1.25rem;
      cursor: pointer;
      color: #888;
      padding: var(--sp-xs);
      line-height: 1;
    }
    .modal-footer {
      display: flex;
      justify-content: flex-end;
      gap: var(--sp-sm);
      margin-top: var(--sp-lg);
    }

    /* ── Confirm modal ── */
    .confirm-body { font-size: 0.875rem; color: #444; margin-bottom: var(--sp-md); }
    .confirm-name { font-weight: 600; color: var(--text); }

    /* ── Toast ── */
    .toast-wrap {
      position: fixed;
      bottom: var(--sp-lg);
      right: var(--sp-lg);
      display: flex;
      flex-direction: column;
      gap: var(--sp-sm);
      z-index: 300;
    }
    .toast {
      background: var(--secondary);
      color: var(--surface);
      font-size: 0.875rem;
      padding: var(--sp-sm) var(--sp-md);
      border-radius: var(--radius-md);
      opacity: 0;
      transform: translateY(8px);
      transition: opacity 0.2s, transform 0.2s;
    }
    .toast.show { opacity: 1; transform: translateY(0); }
    .toast.success { border-left: 3px solid var(--success); }
    .toast.error   { border-left: 3px solid var(--danger); }

    /* ── Divider ── */
    .divider { border: none; border-top: 1px solid var(--neutral); margin: var(--sp-xl) 0; }

    /* ── Responsive ── */
    @media (max-width: 768px) {
      .navbar { padding: 0 var(--sp-md); }
      .page { padding: var(--sp-lg) var(--sp-md); }
      .form-grid { grid-template-columns: 1fr; }
      .form-grid .span-2 { grid-column: span 1; }
      .trip-card { grid-template-columns: 1fr; }
      .trip-card-actions { flex-direction: row; }
      .activity-row { grid-template-columns: 60px 1fr auto; }
      .expense-cat-row { grid-template-columns: 1fr; gap: var(--sp-xs); }
      .modal { padding: var(--sp-md); }
      .toast-wrap { right: var(--sp-md); left: var(--sp-md); }
    }
    @media (max-width: 480px) {
      .section-header { flex-direction: column; align-items: flex-start; }
      .tabs { overflow-x: auto; }
      .tab-btn { flex-shrink: 0; }
    }
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar">
  <div class="navbar-brand">vacation<span>.</span></div>
  <div class="navbar-meta">planner</div>
</nav>

<!-- Page -->
<main class="page">

  <!-- Trip List Section -->
  <section id="section-trips">
    <div class="section-header">
      <h2 class="section-title">Trips kamu</h2>
      <button class="btn btn-primary" onclick="openModal('modal-trip')">+ Buat trip</button>
    </div>

    <div class="trip-list" id="trip-list">
      <div class="empty-state">
        <p>Belum ada trip. Yuk rencanain liburan pertama kamu!</p>
        <button class="btn btn-primary" onclick="openModal('modal-trip')">+ Buat trip</button>
      </div>
    </div>
  </section>

  <hr class="divider" id="divider-detail" style="display:none;">

  <!-- Detail Panel -->
  <section class="detail-panel" id="detail-panel">
    <div class="section-header">
      <div>
        <h2 class="section-title" id="detail-title">—</h2>
        <p style="font-size:0.875rem;color:#666;margin-top:4px;" id="detail-subtitle">—</p>
      </div>
      <button class="btn btn-ghost btn-sm" onclick="closeDetail()">↑ Tutup</button>
    </div>

    <!-- Tabs -->
    <div class="tabs">
      <button class="tab-btn active" data-tab="itinerary">Itinerary</button>
      <button class="tab-btn" data-tab="budget">Budget</button>
    </div>

    <!-- Tab: Itinerary -->
    <div class="tab-content active" id="tab-itinerary">
      <div style="display:flex;justify-content:flex-end;margin-bottom:var(--sp-md);">
        <button class="btn btn-secondary btn-sm" onclick="openModal('modal-activity')">+ Tambah aktivitas</button>
      </div>
      <div id="itinerary-body">
        <div class="empty-state"><p>Belum ada aktivitas. Tambah dulu yuk.</p></div>
      </div>
    </div>

    <!-- Tab: Budget -->
    <div class="tab-content" id="tab-budget">
      <div style="display:flex;justify-content:flex-end;margin-bottom:var(--sp-md);">
        <button class="btn btn-secondary btn-sm" onclick="openModal('modal-expense')">+ Catat pengeluaran</button>
      </div>
      <div id="budget-summary" style="margin-bottom:var(--sp-xl);"></div>
      <div id="budget-categories" class="expense-categories"></div>
    </div>
  </section>

</main>

<!-- Toast -->
<div class="toast-wrap" id="toast-wrap"></div>

<!-- Modal: Buat Trip -->
<div class="modal-overlay" id="modal-trip">
  <div class="modal">
    <div class="modal-header">
      <h3 class="modal-title">Buat trip baru</h3>
      <button class="modal-close" onclick="closeModal('modal-trip')">✕</button>
    </div>
    <div class="form-grid">
      <div class="form-group span-2">
        <label class="form-label" for="trip-name">Nama trip</label>
        <input class="form-input" id="trip-name" type="text" placeholder="Liburan Bali 2025">
      </div>
      <div class="form-group span-2">
        <label class="form-label" for="trip-dest">Destinasi</label>
        <input class="form-input" id="trip-dest" type="text" placeholder="Bali, Indonesia">
      </div>
      <div class="form-group">
        <label class="form-label" for="trip-start">Tanggal berangkat</label>
        <input class="form-input" id="trip-start" type="date">
      </div>
      <div class="form-group">
        <label class="form-label" for="trip-end">Tanggal pulang</label>
        <input class="form-input" id="trip-end" type="date">
      </div>
      <div class="form-group">
        <label class="form-label" for="trip-persons">Jumlah orang</label>
        <input class="form-input" id="trip-persons" type="number" min="1" value="1">
      </div>
      <div class="form-group">
        <label class="form-label" for="trip-budget">Total budget (Rp)</label>
        <input class="form-input" id="trip-budget" type="number" min="0" placeholder="5000000">
      </div>
    </div>
    <div class="modal-footer">
      <button class="btn btn-ghost" onclick="closeModal('modal-trip')">Batal</button>
      <button class="btn btn-primary" onclick="submitCreateTrip()">Buat trip</button>
    </div>
  </div>
</div>

<!-- Modal: Konfirmasi Hapus Trip -->
<div class="modal-overlay" id="modal-confirm-delete">
  <div class="modal" style="max-width:400px;">
    <div class="modal-header">
      <h3 class="modal-title">Hapus trip?</h3>
      <button class="modal-close" onclick="closeModal('modal-confirm-delete')">✕</button>
    </div>
    <p class="confirm-body">Trip <span class="confirm-name" id="confirm-trip-name"></span> bakal dihapus permanen. Nggak bisa di-undo.</p>
    <div class="modal-footer">
      <button class="btn btn-ghost" onclick="closeModal('modal-confirm-delete')">Batal</button>
      <button class="btn btn-danger" onclick="confirmDeleteTrip()">Hapus</button>
    </div>
  </div>
</div>

<!-- Modal: Tambah Aktivitas -->
<div class="modal-overlay" id="modal-activity">
  <div class="modal">
    <div class="modal-header">
      <h3 class="modal-title">Tambah aktivitas</h3>
      <button class="modal-close" onclick="closeModal('modal-activity')">✕</button>
    </div>
    <div class="form-grid">
      <div class="form-group">
        <label class="form-label" for="act-day">Hari ke-</label>
        <input class="form-input" id="act-day" type="number" min="1" value="1">
      </div>
      <div class="form-group">
        <label class="form-label" for="act-time">Jam</label>
        <input class="form-input" id="act-time" type="time" value="09:00">
      </div>
      <div class="form-group span-2">
        <label class="form-label" for="act-name">Nama aktivitas</label>
        <input class="form-input" id="act-name" type="text" placeholder="Snorkeling di Nusa Penida">
      </div>
      <div class="form-group span-2">
        <label class="form-label" for="act-place">Tempat</label>
        <input class="form-input" id="act-place" type="text" placeholder="Nusa Penida, Bali">
      </div>
      <div class="form-group">
        <label class="form-label" for="act-cost">Estimasi biaya (Rp)</label>
        <input class="form-input" id="act-cost" type="number" min="0" placeholder="150000">
      </div>
      <div class="form-group span-2">
        <label class="form-label" for="act-notes">Catatan</label>
        <input class="form-input" id="act-notes" type="text" placeholder="Bawa sunscreen, snorkel gear disediain">
      </div>
    </div>
    <div class="modal-footer">
      <button class="btn btn-ghost" onclick="closeModal('modal-activity')">Batal</button>
      <button class="btn btn-secondary" onclick="submitAddActivity()">Tambah</button>
    </div>
  </div>
</div>

<!-- Modal: Catat Pengeluaran -->
<div class="modal-overlay" id="modal-expense">
  <div class="modal">
    <div class="modal-header">
      <h3 class="modal-title">Catat pengeluaran</h3>
      <button class="modal-close" onclick="closeModal('modal-expense')">✕</button>
    </div>
    <div class="form-grid">
      <div class="form-group span-2">
        <label class="form-label" for="exp-category">Kategori</label>
        <select class="form-input" id="exp-category">
          <option value="Transport">Transport</option>
          <option value="Akomodasi">Akomodasi</option>
          <option value="Makan">Makan</option>
          <option value="Aktivitas">Aktivitas</option>
          <option value="Lain-lain">Lain-lain</option>
        </select>
      </div>
      <div class="form-group span-2">
        <label class="form-label" for="exp-desc">Keterangan</label>
        <input class="form-input" id="exp-desc" type="text" placeholder="Tiket pesawat PP">
      </div>
      <div class="form-group">
        <label class="form-label" for="exp-amount">Jumlah (Rp)</label>
        <input class="form-input" id="exp-amount" type="number" min="0" placeholder="1200000">
      </div>
    </div>
    <div class="modal-footer">
      <button class="btn btn-ghost" onclick="closeModal('modal-expense')">Batal</button>
      <button class="btn btn-secondary" onclick="submitAddExpense()">Catat</button>
    </div>
  </div>
</div>

<script>
const API = 'api.php';

// ── State ──
let trips      = [];
let activeTrip = null;
let itinerary  = [];
let expenses   = [];
let pendingDeleteId   = null;
let pendingDeleteName = null;

// ── Init ──
document.addEventListener('DOMContentLoaded', () => {
  loadTrips();
  initTabs();
});

// ── API ──
async function api(action, method = 'GET', body = null) {
  const opts = { method, headers: { 'Content-Type': 'application/json' } };
  if (body) opts.body = JSON.stringify(body);
  const url = `${API}?action=${action}`;
  const res  = await fetch(url, opts);
  return res.json();
}

// ── Trips ──
async function loadTrips() {
  const res = await api('get_trips');
  if (!res.success) return toast('Gagal load trips', 'error');
  trips = res.data;
  renderTrips();
}

function renderTrips() {
  const el = document.getElementById('trip-list');
  if (!trips.length) {
    el.innerHTML = `<div class="empty-state"><p>Belum ada trip. Yuk rencanain liburan pertama kamu!</p><button class="btn btn-primary" onclick="openModal('modal-trip')">+ Buat trip</button></div>`;
    return;
  }
  el.innerHTML = trips.map(t => {
    const spent = getSpentForTrip(t);
    const pct   = t.budget_total > 0 ? Math.min((spent / t.budget_total) * 100, 100) : 0;
    const over  = spent > t.budget_total;
    const isActive = activeTrip && activeTrip.id === t.id;
    return `
      <div class="trip-card ${isActive ? 'active' : ''}" onclick="selectTrip(${t.id})">
        <div class="trip-card-main">
          <div class="trip-name">${esc(t.name)}</div>
          <div class="trip-destination">📍 ${esc(t.destination)}</div>
          <div class="trip-meta">
            <span class="badge">${formatDate(t.start_date)} — ${formatDate(t.end_date)}</span>
            <span class="badge">${t.duration_days} hari</span>
            <span class="badge">${t.persons} orang</span>
            <span class="badge badge-gold">Rp ${fmt(t.budget_total)}</span>
          </div>
          <div class="budget-section">
            <div class="budget-row">
              <span class="budget-label">Terpakai</span>
              <span class="budget-value ${over ? 'over' : ''}">Rp ${fmt(spent)} / Rp ${fmt(t.budget_total)}</span>
            </div>
            <div class="progress-track">
              <div class="progress-fill ${over ? 'over' : ''}" style="width:${pct}%"></div>
            </div>
          </div>
        </div>
        <div class="trip-card-actions" onclick="event.stopPropagation()">
          <button class="btn btn-ghost btn-sm" onclick="selectTrip(${t.id})">Detail →</button>
          <button class="btn btn-danger btn-sm" onclick="askDeleteTrip(${t.id}, '${esc(t.name)}')">Hapus</button>
        </div>
      </div>`;
  }).join('');
}

function getSpentForTrip(trip) {
  if (activeTrip && activeTrip.id === trip.id) {
    return expenses.reduce((s, e) => s + Number(e.amount), 0);
  }
  return 0;
}

async function submitCreateTrip() {
  const name        = val('trip-name');
  const destination = val('trip-dest');
  const start_date  = val('trip-start');
  const end_date    = val('trip-end');
  const persons     = parseInt(val('trip-persons'));
  const budget_total = parseFloat(val('trip-budget'));

  if (!name || !destination || !start_date || !end_date || !budget_total)
    return toast('Semua field wajib diisi', 'error');

  const res = await api('create_trip', 'POST', { name, destination, start_date, end_date, persons, budget_total });
  if (!res.success) return toast(res.error, 'error');

  closeModal('modal-trip');
  clearInputs(['trip-name','trip-dest','trip-start','trip-end','trip-persons','trip-budget']);
  toast('Trip berhasil dibuat!', 'success');
  loadTrips();
}

function askDeleteTrip(id, name) {
  pendingDeleteId   = id;
  pendingDeleteName = name;
  document.getElementById('confirm-trip-name').textContent = name;
  openModal('modal-confirm-delete');
}

async function confirmDeleteTrip() {
  if (!pendingDeleteId) return;
  const res = await api('delete_trip', 'POST', { id: pendingDeleteId });
  closeModal('modal-confirm-delete');
  if (!res.success) return toast(res.error, 'error');

  if (activeTrip && activeTrip.id === pendingDeleteId) closeDetail();
  toast('Trip dihapus.', 'success');
  pendingDeleteId = null;
  loadTrips();
}

// ── Detail ──
async function selectTrip(id) {
  const res = await api(`get_detail&trip_id=${id}`);
  if (!res.success) return toast('Gagal load detail', 'error');
  activeTrip = res.data;
  itinerary  = activeTrip.itinerary  || [];
  expenses   = activeTrip.expenses   || [];

  document.getElementById('detail-title').textContent    = activeTrip.name;
  document.getElementById('detail-subtitle').textContent = `${activeTrip.destination} · ${activeTrip.duration_days} hari · ${activeTrip.persons} orang`;
  document.getElementById('detail-panel').classList.add('visible');
  document.getElementById('divider-detail').style.display = '';

  renderItinerary();
  renderBudget();
  renderTrips();

  document.getElementById('detail-panel').scrollIntoView({ behavior: 'smooth', block: 'start' });
}

function closeDetail() {
  activeTrip = null;
  itinerary  = [];
  expenses   = [];
  document.getElementById('detail-panel').classList.remove('visible');
  document.getElementById('divider-detail').style.display = 'none';
  renderTrips();
}

// ── Itinerary ──
function renderItinerary() {
  const el = document.getElementById('itinerary-body');
  if (!itinerary.length) {
    el.innerHTML = `<div class="empty-state"><p>Belum ada aktivitas. Tambah dulu yuk.</p></div>`;
    return;
  }

  const maxDay = Math.max(...itinerary.map(a => a.day));
  let html = '';
  for (let d = 1; d <= maxDay; d++) {
    const acts = itinerary.filter(a => a.day === d).sort((a,b) => a.time.localeCompare(b.time));
    if (!acts.length) continue;
    html += `<div class="day-group"><div class="day-label">Hari ${d}</div>`;
    acts.forEach((a, i) => {
      const idx = itinerary.indexOf(a);
      html += `
        <div class="activity-row">
          <span class="activity-time">${a.time}</span>
          <div class="activity-info">
            <span class="activity-name">${esc(a.name)}</span>
            <span class="activity-place">${esc(a.place)}${a.notes ? ' · ' + esc(a.notes) : ''}</span>
          </div>
          <div style="display:flex;align-items:center;gap:8px;">
            <span class="activity-cost">Rp ${fmt(a.cost)}</span>
            <button class="btn btn-danger btn-sm" onclick="deleteActivity(${idx})">✕</button>
          </div>
        </div>`;
    });
    html += `</div>`;
  }
  el.innerHTML = html;
}

async function submitAddActivity() {
  const day   = parseInt(val('act-day'));
  const time  = val('act-time');
  const name  = val('act-name');
  const place = val('act-place');
  const cost  = parseFloat(val('act-cost')) || 0;
  const notes = val('act-notes');

  if (!name || !place || !day || !time) return toast('Nama, tempat, hari, dan jam wajib diisi', 'error');

  itinerary.push({ day, time, name, place, cost, notes });
  await saveItinerary();
  closeModal('modal-activity');
  clearInputs(['act-day','act-time','act-name','act-place','act-cost','act-notes']);
  renderItinerary();
  toast('Aktivitas ditambahkan', 'success');
}

async function deleteActivity(idx) {
  itinerary.splice(idx, 1);
  await saveItinerary();
  renderItinerary();
  toast('Aktivitas dihapus', 'success');
}

async function saveItinerary() {
  await api('save_itinerary', 'POST', { trip_id: activeTrip.id, itinerary });
}

// ── Budget ──
const CATEGORIES = ['Transport', 'Akomodasi', 'Makan', 'Aktivitas', 'Lain-lain'];

function renderBudget() {
  const total   = activeTrip.budget_total;
  const spent   = expenses.reduce((s, e) => s + Number(e.amount), 0);
  const sisa    = total - spent;
  const over    = sisa < 0;

  document.getElementById('budget-summary').innerHTML = `
    <div class="card" style="display:grid;grid-template-columns:repeat(auto-fill,minmax(150px,1fr));gap:var(--sp-md);">
      <div>
        <div class="budget-label" style="font-family:var(--font-label);font-size:.75rem;text-transform:uppercase;letter-spacing:.04em;margin-bottom:4px;">Total budget</div>
        <div style="font-family:var(--font-display);font-size:1.25rem;font-weight:700;">Rp ${fmt(total)}</div>
      </div>
      <div>
        <div class="budget-label" style="font-family:var(--font-label);font-size:.75rem;text-transform:uppercase;letter-spacing:.04em;margin-bottom:4px;">Terpakai</div>
        <div style="font-family:var(--font-display);font-size:1.25rem;font-weight:700;color:var(--primary);">Rp ${fmt(spent)}</div>
      </div>
      <div>
        <div class="budget-label" style="font-family:var(--font-label);font-size:.75rem;text-transform:uppercase;letter-spacing:.04em;margin-bottom:4px;">Sisa</div>
        <div style="font-family:var(--font-display);font-size:1.25rem;font-weight:700;color:${over ? 'var(--danger)' : 'var(--success)'};">Rp ${fmt(Math.abs(sisa))} ${over ? '(over!)' : ''}</div>
      </div>
    </div>
    <div style="margin-top:var(--sp-md);">
      <div class="progress-track" style="height:8px;">
        <div class="progress-fill ${over ? 'over' : ''}" style="width:${Math.min((spent/total)*100,100)}%"></div>
      </div>
    </div>`;

  const catEl = document.getElementById('budget-categories');
  if (!expenses.length) {
    catEl.innerHTML = `<div class="empty-state"><p>Belum ada pengeluaran dicatat.</p></div>`;
    return;
  }

  catEl.innerHTML = CATEGORIES.map(cat => {
    const catExps = expenses.filter(e => e.category === cat);
    const catTotal = catExps.reduce((s,e) => s + Number(e.amount), 0);
    if (!catTotal) return '';
    const pct = total > 0 ? Math.min((catTotal / total) * 100, 100) : 0;
    return `
      <div>
        <div class="expense-cat-row">
          <span class="expense-cat-name">${cat}</span>
          <div class="progress-track" style="flex:1;">
            <div class="progress-fill" style="width:${pct}%"></div>
          </div>
          <span style="font-family:var(--font-label);font-size:.75rem;font-weight:500;text-align:right;">Rp ${fmt(catTotal)}</span>
        </div>
        ${catExps.map((e, i) => `
          <div style="display:flex;justify-content:space-between;align-items:center;padding:4px 0 4px 8px;border-left:2px solid var(--neutral);margin-top:4px;">
            <span style="font-size:.875rem;color:#555;">${esc(e.desc)}</span>
            <div style="display:flex;align-items:center;gap:8px;">
              <span style="font-size:.875rem;font-weight:500;">Rp ${fmt(e.amount)}</span>
              <button class="btn btn-danger btn-sm" onclick="deleteExpense(${expenses.indexOf(e)})">✕</button>
            </div>
          </div>`).join('')}
      </div>`;
  }).join('');
}

async function submitAddExpense() {
  const category = val('exp-category');
  const desc     = val('exp-desc');
  const amount   = parseFloat(val('exp-amount'));

  if (!desc || !amount) return toast('Keterangan dan jumlah wajib diisi', 'error');

  expenses.push({ category, desc, amount });
  await saveExpenses();
  closeModal('modal-expense');
  clearInputs(['exp-desc','exp-amount']);
  renderBudget();
  renderTrips();
  toast('Pengeluaran dicatat', 'success');
}

async function deleteExpense(idx) {
  expenses.splice(idx, 1);
  await saveExpenses();
  renderBudget();
  renderTrips();
  toast('Pengeluaran dihapus', 'success');
}

async function saveExpenses() {
  await api('save_expenses', 'POST', { trip_id: activeTrip.id, expenses });
}

// ── Tabs ──
function initTabs() {
  document.querySelectorAll('.tab-btn').forEach(btn => {
    btn.addEventListener('click', () => {
      const tab = btn.dataset.tab;
      document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
      document.querySelectorAll('.tab-content').forEach(c => c.classList.remove('active'));
      btn.classList.add('active');
      document.getElementById('tab-' + tab).classList.add('active');
    });
  });
}

// ── Modal ──
function openModal(id) {
  document.getElementById(id).classList.add('open');
}
function closeModal(id) {
  document.getElementById(id).classList.remove('open');
}
document.addEventListener('click', e => {
  if (e.target.classList.contains('modal-overlay')) {
    e.target.classList.remove('open');
  }
});

// ── Toast ──
function toast(msg, type = 'success') {
  const wrap = document.getElementById('toast-wrap');
  const el   = document.createElement('div');
  el.className = `toast ${type}`;
  el.textContent = msg;
  wrap.appendChild(el);
  requestAnimationFrame(() => el.classList.add('show'));
  setTimeout(() => {
    el.classList.remove('show');
    setTimeout(() => el.remove(), 200);
  }, 3000);
}

// ── Utils ──
function val(id) { return document.getElementById(id)?.value?.trim() || ''; }
function esc(s)  { return String(s ?? '').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;'); }
function fmt(n)  { return Number(n).toLocaleString('id-ID'); }
function formatDate(d) {
  if (!d) return '—';
  const [y,m,day] = d.split('-');
  const months = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agt','Sep','Okt','Nov','Des'];
  return `${parseInt(day)} ${months[parseInt(m)-1]}`;
}
function clearInputs(ids) { ids.forEach(id => { const el = document.getElementById(id); if(el) el.value = ''; }); }
</script>
</body>
</html>