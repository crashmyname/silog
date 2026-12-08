<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Actual Delivery · LogiBoard</title>
<meta name="csrf-token" content="<?= (new \Bpjs\Framework\Core\Request())->csrfToken() ?>" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" />
<style>
:root{
  --bg:#f7f8fb; --panel:#fff; --panel-2:#fbfcfe;
  --line:#e6e9ef; --line-soft:#eef1f6;
  --text:#0f172a; --text-2:#4b5568; --text-3:#8b95a8;
  --accent:#2563eb; --accent-soft:#eff4ff;
  --green:#059669; --green-soft:#ecfdf5;
  --amber:#b45309; --amber-soft:#fff8eb;
  --red:#dc2626; --red-soft:#fef2f2;
  --shadow:0 1px 3px rgba(15,23,42,.06);
}
html[data-theme="dark"]{
  --bg:#0b0f17; --panel:#101623; --panel-2:#0e1420;
  --line:#1e2635; --line-soft:#171e2b;
  --text:#e9eefb; --text-2:#95a1b8; --text-3:#5f6b82;
  --accent:#60a5fa; --accent-soft:rgba(96,165,250,.12);
  --green:#34d399; --green-soft:rgba(52,211,153,.12);
  --amber:#fbbf24; --amber-soft:rgba(251,191,36,.12);
  --red:#f87171; --red-soft:rgba(248,113,113,.12);
  --shadow:0 1px 2px rgba(0,0,0,.4);
}
*{margin:0;padding:0;box-sizing:border-box}
body{font-family:'Inter',system-ui,sans-serif;background:var(--bg);color:var(--text);font-size:14px;line-height:1.5}
.app{max-width:1400px;margin:0 auto;padding:24px}

.head{display:flex;align-items:center;justify-content:space-between;margin-bottom:18px;gap:14px;flex-wrap:wrap}
.head h1{font-size:22px;font-weight:800;letter-spacing:-.5px}
.head p{color:var(--text-2);font-size:13px;margin-top:3px}

.btn{
  display:inline-flex;align-items:center;gap:7px;padding:9px 15px;border-radius:8px;
  font-size:13px;font-weight:600;font-family:inherit;cursor:pointer;border:1px solid transparent;
  transition:.15s;text-decoration:none;
}
.btn-primary{background:var(--accent);color:#fff}
.btn-primary:hover{opacity:.9}
.btn-ghost{background:var(--panel);border-color:var(--line);color:var(--text-2)}
.btn-ghost:hover{background:var(--line-soft);color:var(--text)}
.btn-danger{background:var(--red-soft);color:var(--red)}
.btn-sm{padding:6px 11px;font-size:12.5px;border-radius:6px}
.btn-icon{padding:6px 8px;background:var(--panel);border:1px solid var(--line);color:var(--text-2)}
.btn-icon:hover{background:var(--line-soft);color:var(--text)}
.btn-icon.danger:hover{color:var(--red);border-color:var(--red)}

.card{background:var(--panel);border:1px solid var(--line);border-radius:12px;box-shadow:var(--shadow);margin-bottom:18px;overflow:hidden}
.card-head{padding:14px 18px;border-bottom:1px solid var(--line-soft);display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap}
.card-head h3{font-size:14px;font-weight:700;letter-spacing:-.2px}
.card-body{padding:18px}

.field{margin-bottom:14px}
.field label{display:block;font-size:12.5px;font-weight:600;color:var(--text-2);margin-bottom:6px}
.field label .req{color:var(--red)}
.input,.select{
  width:100%;padding:9px 12px;font-size:13.5px;font-family:inherit;
  background:var(--panel);color:var(--text);
  border:1px solid var(--line);border-radius:8px;transition:.15s;
}
.input:focus,.select:focus{outline:none;border-color:var(--accent);box-shadow:0 0 0 3px var(--accent-soft)}
.select{cursor:pointer;appearance:none;
  background-image:linear-gradient(45deg,transparent 50%,var(--text-3) 50%),linear-gradient(135deg,var(--text-3) 50%,transparent 50%);
  background-position:calc(100% - 16px) 50%,calc(100% - 11px) 50%;
  background-size:5px 5px,5px 5px;background-repeat:no-repeat;padding-right:32px;
}
.grid-4{display:grid;grid-template-columns:repeat(4,1fr);gap:12px}
.grid-3{display:grid;grid-template-columns:repeat(3,1fr);gap:12px}
.grid-4 > .field, .grid-3 > .field{min-width:0}  /* cegah select melebarkan kolom grid */
@media(max-width:900px){.grid-4{grid-template-columns:1fr 1fr}.grid-3{grid-template-columns:1fr}}

/* Cycle card */
.cycle-card{
  border:1px solid var(--line);border-radius:10px;padding:14px;margin-bottom:14px;
  background:var(--panel-2);
}
.cycle-card-head{
  display:flex;align-items:center;justify-content:space-between;gap:12px;margin-bottom:12px;
}
.cycle-badge{
  display:inline-flex;align-items:center;gap:8px;padding:5px 12px;border-radius:999px;
  font-size:12px;font-weight:800;letter-spacing:.3px;
  background:var(--accent-soft);color:var(--accent);
}
.cycle-badge small{font-weight:500;color:var(--text-3)}

.status-tag{
  display:inline-flex;align-items:center;gap:5px;font-size:11px;font-weight:700;
  padding:4px 10px;border-radius:99px;text-transform:uppercase;letter-spacing:.3px;
}
.status-waiting{background:var(--line-soft);color:var(--text-2)}
.status-on_the_way{background:var(--accent-soft);color:var(--accent)}
.status-arrived{background:var(--amber-soft);color:var(--amber)}
.status-delivered{background:var(--green-soft);color:var(--green)}
.status-delayed{background:var(--red-soft);color:var(--red)}
.status-cancelled{background:var(--line-soft);color:var(--text-3)}

/* Item table */
.items-table{width:100%;border-collapse:collapse;table-layout:fixed;font-size:12.5px;margin-top:10px}
.items-table th{
  text-align:left;font-weight:600;font-size:10.5px;letter-spacing:.4px;text-transform:uppercase;
  color:var(--text-3);padding:8px 10px;background:var(--panel);border-bottom:1px solid var(--line);
}
.items-table td{padding:8px 10px;border-bottom:1px solid var(--line-soft);vertical-align:middle}
.items-table td input{padding:6px 8px;font-size:12.5px;width:100%}
.items-table td .sm{width:100%}
.items-table td:first-child{min-width:0}

.empty{padding:44px 16px;text-align:center}
.empty i{font-size:32px;color:var(--text-3);display:block;margin-bottom:12px;opacity:.55}
.empty b{display:block;color:var(--text);margin-bottom:6px;font-size:14px}
.empty p{color:var(--text-3);font-size:12.5px}

.toast{position:fixed;bottom:24px;left:50%;transform:translate(-50%,80px);
  padding:12px 18px;border-radius:9px;font-size:13px;font-weight:600;
  background:var(--panel);color:var(--text);border:1px solid var(--line);
  box-shadow:0 14px 36px rgba(15,23,42,.18);display:flex;align-items:center;gap:9px;
  opacity:0;transition:.3s;z-index:300;pointer-events:none;max-width:90vw;
}
.toast.show{transform:translate(-50%,0);opacity:1}
.toast.ok{border-color:var(--green);color:var(--green)}
.toast.err{border-color:var(--red);color:var(--red)}

/* ===== Select2 theme ===== */
.select2-container{width:100%!important;max-width:100%}
.select2-container--default .select2-selection--single{
  height:auto;min-height:38px;display:flex;align-items:center;
  background:var(--panel);border:1px solid var(--line);border-radius:8px;transition:.15s;
}
.select2-container--default .select2-selection--single .select2-selection__rendered{
  color:var(--text);font-size:13.5px;line-height:1.5;padding:6px 30px 6px 12px;
  width:100%;min-width:0;
  white-space:nowrap;overflow:hidden;text-overflow:ellipsis;   /* teks terpilih dipotong ..., tidak melebar */
}
.select2-container--default .select2-selection--single .select2-selection__placeholder{color:var(--text-3)}
.select2-container--default .select2-selection--single .select2-selection__arrow{height:100%;top:0;right:6px}
.select2-container--default .select2-selection--single .select2-selection__arrow b{border-color:var(--text-3) transparent transparent transparent}
.select2-container--default.select2-container--open .select2-selection--single .select2-selection__arrow b{border-color:transparent transparent var(--text-3) transparent}
.select2-container--default.select2-container--focus .select2-selection--single,
.select2-container--default.select2-container--open .select2-selection--single{
  border-color:var(--accent);box-shadow:0 0 0 3px var(--accent-soft);
}
.select2-dropdown{
  background:var(--panel);color:var(--text);border:1px solid var(--line);
  border-radius:8px;box-shadow:0 14px 36px rgba(15,23,42,.18);overflow:hidden;
  max-width:min(520px,92vw);
}
.select2-dropdown.select2-wide{min-width:min(420px,92vw)}   /* dropdown ICS dibuat lebih lega */
.select2-container--default .select2-search--dropdown{padding:8px}
.select2-container--default .select2-search--dropdown .select2-search__field{
  background:var(--panel);color:var(--text);border:1px solid var(--line);
  border-radius:6px;padding:7px 10px;font-size:13px;font-family:inherit;
}
.select2-container--default .select2-search--dropdown .select2-search__field:focus{outline:none;border-color:var(--accent)}
.select2-results__option{
  font-size:13px;padding:8px 12px;
  white-space:normal;word-break:break-word;line-height:1.4;   /* teks panjang turun baris */
}
.select2-container--default .select2-results__option--selected{background:var(--accent-soft);color:var(--accent)}
.select2-container--default .select2-results__option--highlighted.select2-results__option--selectable{background:var(--accent);color:#fff}
</style>
</head>
<body>
<div class="app">

  <div class="head">
    <div>
      <h1>Actual Delivery</h1>
      <p>Input realisasi pengiriman per cycle per customer</p>
    </div>
    <div style="display:flex;gap:8px">
        <a class="btn btn-primary" href="/silog/admin/actual-delivery/board">
        <i class="fa-solid fa-table-cells"></i> Lihat Papan
        </a>
        <button class="btn btn-ghost" id="btnImportExcel" style="color:var(--green);border-color:var(--green)">
          <i class="fa-solid fa-file-import"></i> Import Excel
        </button>
        <input type="file" id="fileImport" accept=".xlsx,.xls,.csv" style="display:none" />
        <a class="btn btn-ghost" href="/silog/admin">
        <i class="fa-solid fa-arrow-left"></i> Kembali
        </a>
    </div>
  </div>

  <!-- FILTER -->
  <div class="card">
    <div class="card-body">
      <div class="grid-3">
        <div class="field" style="margin:0">
          <label>Tanggal</label>
          <input type="date" class="input" id="fltDate" />
        </div>
        <div class="field" style="margin:0">
          <label>Customer</label>
          <select class="select" id="fltCustomer">
            <option value="">— Pilih customer —</option>
          </select>
        </div>
        <div class="field" style="margin:0;display:flex;align-items:flex-end;gap:8px">
          <button class="btn btn-primary" id="btnLoad" style="flex:1">
            <i class="fa-solid fa-magnifying-glass"></i> Tampilkan
          </button>
        </div>
      </div>
    </div>
  </div>

  <!-- CYCLE AREA -->
  <div class="card">
    <div class="card-head">
      <h3><i class="fa-solid fa-truck-fast" style="color:var(--accent)"></i> Data Cycle</h3>
      <button class="btn btn-primary btn-sm" id="btnSaveAll">
        <i class="fa-solid fa-floppy-disk"></i> Simpan Semua
      </button>
    </div>
    <div class="card-body" id="cyclesWrap">
      <div class="empty">
        <i class="fa-solid fa-truck"></i>
        <b>Pilih tanggal & customer</b>
        <p>Setelah itu daftar cycle akan muncul untuk diisi.</p>
      </div>
    </div>
  </div>

</div>

<!-- MODAL PREVIEW IMPORT -->
<div id="previewModal" style="display:none;position:fixed;inset:0;z-index:999;background:rgba(15,23,42,.7);backdrop-filter:blur(4px);align-items:center;justify-content:center;padding:20px;">
  <div style="background:var(--panel);border-radius:12px;width:100%;max-width:1100px;max-height:90vh;display:flex;flex-direction:column;box-shadow:0 24px 60px rgba(0,0,0,.3);">

    <!-- HEADER -->
    <div style="padding:16px 20px;border-bottom:1px solid var(--line);display:flex;justify-content:space-between;align-items:center;">
      <h3 style="font-size:16px;font-weight:800;color:var(--text);"><i class="fa-solid fa-file-excel" style="color:var(--green)"></i> Preview Import</h3>
      <button type="button" id="btnClosePreview" style="background:none;border:none;font-size:20px;cursor:pointer;color:var(--text-3);">&times;</button>
    </div>

    <!-- BODY -->
    <div style="padding:20px;overflow-y:auto;flex:1;">
      <div style="margin-bottom:14px;display:flex;gap:16px;font-size:13px;">
        <span style="color:var(--green);font-weight:700;"><i class="fa-solid fa-check-circle"></i> <span id="cntValid">0</span> Baris Siap Masuk</span>
        <span style="color:var(--red);font-weight:700;"><i class="fa-solid fa-times-circle"></i> <span id="cntInvalid">0</span> Baris Error</span>
      </div>

      <div style="border:1px solid var(--line);border-radius:8px;overflow:hidden;">
        <table style="width:100%;border-collapse:collapse;font-size:12px;text-align:left;">
          <thead style="background:var(--panel-2);border-bottom:1px solid var(--line);">
            <tr>
              <th style="padding:10px;">Baris</th>
              <th style="padding:10px;">Customer</th>
              <th style="padding:10px;">Rute / Cycle</th>
              <th style="padding:10px;">Tanggal</th>
              <th style="padding:10px;">ICS Code</th>
              <th style="padding:10px;">QTY</th>
              <th style="padding:10px;">Status</th>
            </tr>
          </thead>
          <tbody id="previewTableBody">
            <!-- Diisi via JS -->
          </tbody>
        </table>
      </div>
    </div>

    <!-- FOOTER -->
    <div style="padding:16px 20px;border-top:1px solid var(--line);display:flex;justify-content:flex-end;gap:10px;background:var(--panel-2);border-radius:0 0 12px 12px;">
      <button type="button" class="btn btn-ghost" id="btnCancelImport">Batal</button>
      <button type="button" class="btn btn-primary" id="btnProcessImport" disabled>
        <i class="fa-solid fa-cloud-arrow-up"></i> Proses Import
      </button>
    </div>
  </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>
<script>
const CSRF = document.querySelector('meta[name="csrf-token"]')?.content || '';
const $ = id => document.getElementById(id);
const esc = s => String(s ?? '').replace(/[&<>"]/g, m => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;'}[m]));

function toast(msg, type='info') {
  let el = document.getElementById('toast');
  if (!el) {
    el = document.createElement('div');
    el.id = 'toast';
    el.className = 'toast';
    el.innerHTML = '<i></i><span></span>';
    document.body.appendChild(el);
  }
  const ic = el.querySelector('i');
  const sp = el.querySelector('span');
  const cls = type==='success'?'ok':type==='error'?'err':'info';
  const icon = type==='success'?'fa-circle-check':type==='error'?'fa-circle-xmark':'fa-circle-info';
  el.className = 'toast ' + cls;
  ic.className = 'fa-solid ' + icon;
  sp.textContent = msg;
  requestAnimationFrame(() => el.classList.add('show'));
  clearTimeout(window.__toastTimer);
  window.__toastTimer = setTimeout(() => el.classList.remove('show'), 2800);
}

/* ============================================================
   SELECT2 HELPER
   ============================================================ */
function initSelect2(root, opts = {}) {
  jQuery(root).find('select.select').each(function () {
    const $el = jQuery(this);
    if ($el.hasClass('select2-hidden-accessible')) return; // sudah di-init

    const firstOpt = this.options[0];
    const placeholder = firstOpt && firstOpt.value === '' ? firstOpt.text : '';
    const isStatus = this.dataset.role === 'status';
    const isItem   = this.dataset.role === 'item_id';

    $el.select2({
      width: '100%',
      placeholder: placeholder,
      minimumResultsForSearch: isStatus ? Infinity : 0, // status cuma 6 pilihan, search tidak perlu
      language: {
        noResults: () => 'Data tidak ditemukan',
        searching: () => 'Mencari…',
      },
      ...opts,
    });

    $el.on('select2:open', function () {
      // dropdown ICS dibuat lebih lebar (dropdownCssClass tidak didukung di build standar)
      if (isItem) {
        const dd = $el.data('select2')?.$dropdown;
        if (dd) dd.addClass('select2-wide');
      }
      // fix: kotak search tidak auto-focus di jQuery 3.6+ + Select2 4.0.13
      setTimeout(() => {
        const f = document.querySelector('.select2-container--open .select2-search__field');
        if (f) f.focus();
      }, 0);
    });
  });
}

// tanggal lokal (bukan UTC) dalam format YYYY-MM-DD
function todayLocal() {
  const d = new Date();
  const p = n => String(n).padStart(2, '0');
  return `${d.getFullYear()}-${p(d.getMonth() + 1)}-${p(d.getDate())}`;
}

/* ============================================================
   STATE
   ============================================================ */
let customers = [];
let items     = [];
let vehicles  = [];
let activeCustomerId = null;
let activeCustomer   = null;
let deliveriesByCycle = {};

// cache status hasil save terakhir, dipakai sebagai fallback kalau
// server tidak mengembalikan nilai status untuk cycle tertentu.
const lastSavedStatus = {};

const STATUS_OPTIONS = [
  { v: 'waiting',    l: 'Waiting' },
  { v: 'on_the_way', l: 'On The Way' },
  { v: 'arrived',    l: 'Arrived' },
  { v: 'delivered',  l: 'Delivered' },
  { v: 'delayed',    l: 'Delayed' },
  { v: 'cancelled',  l: 'Cancelled' },
];

// normalisasi status dari berbagai bentuk (null, kosong, uppercase)
function normalizeStatus(raw) {
  const s = String(raw ?? '').toLowerCase().trim();
  return STATUS_OPTIONS.find(o => o.v === s) ? s : '';
}

// normalisasi key cycle supaya cocok untuk customer_cycle_id / cycle_id, number/string
function cycleKeyOf(c) {
  return c?.customer_cycle_id ?? c?.cycle_id ?? c?.id ?? null;
}

/* ============================================================
   LOAD MASTER DROPDOWNS
   ============================================================ */
async function loadMasters() {
  try {
    const [cRes, iRes, vRes] = await Promise.all([
      fetch('/silog/admin/customers/list', { headers:{'Accept':'application/json','X-Requested-With':'XMLHttpRequest'}, credentials:'same-origin' }).then(r=>r.json()),
      fetch('/silog/admin/items/list',     { headers:{'Accept':'application/json','X-Requested-With':'XMLHttpRequest'}, credentials:'same-origin' }).then(r=>r.json()),
      fetch('/silog/admin/vehicles/list',  { headers:{'Accept':'application/json','X-Requested-With':'XMLHttpRequest'}, credentials:'same-origin' }).then(r=>r.json()),
    ]);
    customers = cRes.data || [];
    items     = iRes.data || [];
    vehicles  = vRes.data || [];
  } catch (e) {
    toast('Gagal memuat master data', 'error');
  }

  const sel = $('fltCustomer');
  sel.innerHTML = '<option value="">— Pilih customer —</option>' +
    customers.map(c => `<option value="${c.id}">${esc(c.code)} — ${esc(c.name)}</option>`).join('');
  initSelect2(sel.parentElement);
}

let currentImportFile = null;

// 1. Trigger file dialog
$('btnImportExcel').addEventListener('click', () => {
    $('fileImport').click();
});

// 2. Saat file dipilih -> Tembak ke Preview API
$('fileImport').addEventListener('change', async function() {
    const file = this.files[0];
    if (!file) return;

    currentImportFile = file;
    const btn = $('btnImportExcel');
    const originalHtml = btn.innerHTML;

    btn.disabled = true;
    btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Menganalisa…';

    const formData = new FormData();
    formData.append('file', file);

    try {
        const res = await fetch('/silog/admin/actual-delivery/preview-import', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': CSRF,
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            credentials: 'same-origin',
            body: formData
        });

        const json = await res.json();

        if (!res.ok) throw new Error(json.errors ? Object.values(json.errors)[0] : (json.message || 'Gagal analisa'));

        renderPreview(json.rows);
        $('previewModal').style.display = 'flex';

    } catch (e) {
        toast(e.message, 'error');
        this.value = '';
    } finally {
        btn.disabled = false;
        btn.innerHTML = originalHtml;
    }
});

// 3. Render Tabel Preview
function renderPreview(rows) {
    const tbody = $('previewTableBody');
    let validCount = 0, invalidCount = 0;

    tbody.innerHTML = rows.map(r => {
        if (r.is_valid) validCount++;
        else invalidCount++;

        const bgColor = r.is_valid ? 'var(--green-soft)' : 'var(--red-soft)';
        const txtColor = r.is_valid ? 'var(--green)' : 'var(--red)';
        const statusIcon = r.is_valid ? 'fa-check-circle' : 'fa-times-circle';
        const statusText = r.is_valid ? 'Valid' : r.error_msg;

        return `
            <tr style="border-bottom:1px solid var(--line-soft);background:${bgColor};color:${r.is_valid ? 'var(--text)' : txtColor};">
                <td style="padding:10px;font-weight:700;">#${r.row_num}</td>
                <td style="padding:10px;">${esc(r.raw_cust)}</td>
                <td style="padding:10px;">${esc(r.raw_rute) + ' ' + esc(r.etd_plan) + '-' + esc(r.eta_plan)}</td>
                <td style="padding:10px;">${esc(r.date || r.raw_date)}</td>
                <td style="padding:10px;">${esc(r.raw_ics)}</td>
                <td style="padding:10px;font-weight:700;">${r.raw_qty}</td>
                <td style="padding:10px;font-weight:700;"><i class="fa-solid ${statusIcon}"></i> ${esc(statusText)}</td>
            </tr>
        `;
    }).join('');

    $('cntValid').textContent = validCount;
    $('cntInvalid').textContent = invalidCount;

    const btnProcess = $('btnProcessImport');
    btnProcess.disabled = (validCount === 0);
    btnProcess.innerHTML = `<i class="fa-solid fa-cloud-arrow-up"></i> Proses Import (${validCount} Valid)`;
}

// 4. Aksi Tutup Modal
function closePreviewModal() {
    $('previewModal').style.display = 'none';
    $('fileImport').value = '';
    currentImportFile = null;
}
$('btnClosePreview').addEventListener('click', closePreviewModal);
$('btnCancelImport').addEventListener('click', closePreviewModal);

// 5. Eksekusi Import (Proses data valid)
$('btnProcessImport').addEventListener('click', async () => {
    if (!currentImportFile) return;

    const btn = $('btnProcessImport');
    btn.disabled = true;
    btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Menyimpan ke DB…';

    const formData = new FormData();
    formData.append('file', currentImportFile);

    try {
        const res = await fetch('/silog/admin/actual-delivery/import', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': CSRF,
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            credentials: 'same-origin',
            body: formData
        });

        const json = await res.json();

        if (!res.ok) throw new Error(json.message || 'Gagal import');

        toast(json.message, 'success');
        closePreviewModal();

        if ($('fltDate').value && $('fltCustomer').value) {
            await loadDeliveries();
        }

    } catch (e) {
        toast(e.message, 'error');
        btn.disabled = false;
        btn.innerHTML = '<i class="fa-solid fa-cloud-arrow-up"></i> Proses Import';
    }
});

/* ============================================================
   LOAD DELIVERY BY DATE + CUSTOMER
   ============================================================ */
async function loadDeliveries() {
  const date = $('fltDate').value;
  const cid  = parseInt($('fltCustomer').value || '0');

  if (!date)   { toast('Pilih tanggal', 'error'); return; }
  if (!cid)    { toast('Pilih customer', 'error'); return; }

  activeCustomerId = cid;
  activeCustomer   = customers.find(c => c.id === cid);

  try {
    const url = `/silog/admin/actual-delivery/list?date=${encodeURIComponent(date)}&customer_id=${cid}`;
    const res = await fetch(url, {
      headers:{'Accept':'application/json','X-Requested-With':'XMLHttpRequest'},
      credentials:'same-origin',
    });
    const json = await res.json();

    deliveriesByCycle = {};
    (json.data || []).forEach(d => {
      // index ganda (number & string) untuk customer_cycle_id / cycle_id
      const key = cycleKeyOf(d);
      if (key == null) return;
      deliveriesByCycle[key]         = d;
      deliveriesByCycle[String(key)] = d;

      // simpan juga status ke cache supaya tidak hilang kalau render berikutnya
      const st = normalizeStatus(d.status ?? d.delivery_status);
      if (st) lastSavedStatus[key] = st;
    });

    renderCycles();
  } catch (e) {
    toast('Gagal memuat: ' + e.message, 'error');
  }
}

/* ============================================================
   RENDER
   ============================================================ */
function renderCycles() {
  const wrap = $('cyclesWrap');

  if (!activeCustomer) {
    wrap.innerHTML = `<div class="empty">
      <i class="fa-solid fa-truck"></i>
      <b>Pilih customer</b>
      <p>Customer tidak ditemukan.</p>
    </div>`;
    return;
  }

  const cycles = activeCustomer.cycles || [];
  if (!cycles.length) {
    wrap.innerHTML = `<div class="empty">
      <i class="fa-solid fa-circle-info"></i>
      <b>Customer ini belum punya cycle</b>
      <p>Buka <a href="/silog/admin/customers" style="color:var(--accent)">Master Customer</a> untuk menambahkan cycle.</p>
    </div>`;
    return;
  }

  wrap.innerHTML = cycles.map(cc => renderCycleCard(cc)).join('');

  // Init select2 untuk semua select di dalam card (kendaraan, status, ICS)
  initSelect2(wrap);

  // Bind events
  wrap.querySelectorAll('.cycle-card').forEach(card => {
    // Add item
    card.querySelector('[data-act="add-item"]')?.addEventListener('click', () => {
      addItemRow(card, {});
    });

    // Remove item
    card.querySelectorAll('[data-act="remove-item"]').forEach(btn => {
      btn.addEventListener('click', () => btn.closest('tr').remove());
    });

    // Status badge update (pakai jQuery .on, bukan addEventListener, karena Select2 memicu event via jQuery)
    const statusSel = card.querySelector('[data-role="status"]');
    if (statusSel) {
      jQuery(statusSel).on('change', () => {
        const badge = card.querySelector('.status-badge');
        badge.className = 'status-badge status-tag status-' + statusSel.value;
        badge.textContent = statusSel.options[statusSel.selectedIndex].text;
      });
    }

    // Vehicle dropdown → update vehicle_note
    const vehSel = card.querySelector('[data-role="vehicle_id"]');
    if (vehSel) {
      jQuery(vehSel).on('change', () => {
        const vid = parseInt(vehSel.value || '0');
        const hidden = card.querySelector('[data-role="vehicle_note"]');
        if (!vid) { hidden.value = ''; return; }
        const v = vehicles.find(x => x.id === vid);
        if (!v) return;
        hidden.value = [v.plate_number, v.tonase, v.jenis].filter(Boolean).join(' / ');
      });
    }
  });
}

function renderCycleCard(cc) {
  // lookup tahan terhadap perbedaan tipe/key
  const existing = deliveriesByCycle[cc.id] || deliveriesByCycle[String(cc.id)] || {};

  // prioritas status: dari server → cache save terakhir → default 'waiting'
  const statusFromServer = normalizeStatus(existing.status ?? existing.delivery_status);
  const statusFromCache  = normalizeStatus(lastSavedStatus[cc.id] ?? lastSavedStatus[String(cc.id)]);
  const status    = statusFromServer || statusFromCache || 'waiting';
  const statusLbl = STATUS_OPTIONS.find(o => o.v === status)?.l || 'Waiting';

  const existingItems = Array.isArray(existing.items) ? existing.items : [];
  const cycleNum = cc.cycle_number;

  return `
    <div class="cycle-card" data-cycle-id="${cc.id}">
      <div class="cycle-card-head">
        <div style="display:flex;align-items:center;gap:12px;flex-wrap:wrap">
          <span class="cycle-badge">CYCLE ${cycleNum}</span>
          <small style="color:var(--text-3);font-size:12px">
            ETD plan: <b>${cc.etd_from_ise?.substring(0,5) || '—'}</b>
            · ETA plan: <b>${cc.eta_at_customer?.substring(0,5) || '—'}</b>
          </small>
        </div>
        <span class="status-badge status-tag status-${status}">${statusLbl}</span>
      </div>

      <div class="grid-4">
        <div class="field" style="margin:0">
          <label>Kendaraan</label>
          <select class="select" data-role="vehicle_id">
            <option value="">— Pilih kendaraan —</option>
            ${vehicles.map(v => {
              const label = [v.plate_number, v.tonase, v.jenis].filter(Boolean).join(' / ');
              return `<option value="${v.id}" ${String(v.id) === String(existing.vehicle_id || '') ? 'selected' : ''}>${esc(label)}</option>`;
            }).join('')}
          </select>
          <input type="hidden" data-role="vehicle_note" value="${esc(existing.vehicle_note || '')}" />
        </div>
        <div class="field" style="margin:0">
          <label>Actual Departure</label>
          <input type="time" class="input" data-role="actual_departure"
                 value="${(existing.actual_departure || '').substring(0,5)}" />
        </div>
        <div class="field" style="margin:0">
          <label>Actual Arrival</label>
          <input type="time" class="input" data-role="actual_arrival"
                 value="${(existing.actual_arrival || '').substring(0,5)}" />
        </div>
        <div class="field" style="margin:0">
          <label>Status</label>
          <select class="select" data-role="status">
            ${STATUS_OPTIONS.map(o => `<option value="${o.v}" ${o.v===status?'selected':''}>${o.l}</option>`).join('')}
          </select>
        </div>
      </div>

      <div style="margin-top:14px">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:6px">
          <label style="font-size:12.5px;font-weight:600;color:var(--text-2)">Detail Item (ICS)</label>
          <button type="button" class="btn btn-ghost btn-sm" data-act="add-item">
            <i class="fa-solid fa-plus"></i> Tambah Item
          </button>
        </div>

        <table class="items-table">
          <thead>
            <tr>
              <th>ICS</th>
              <th style="width:100px">Total</th>
              <th style="width:100px">Plan</th>
              <th style="width:100px">Actual</th>
              <th style="width:40px"></th>
            </tr>
          </thead>
          <tbody data-role="items-body">
            ${existingItems.length
              ? existingItems.map(it => renderItemRow(it)).join('')
              : ''}
          </tbody>
        </table>
      </div>

      <div class="field" style="margin-top:12px;margin-bottom:0">
        <label>Catatan</label>
        <input type="text" class="input" data-role="notes" maxlength="255"
               value="${esc(existing.notes || '')}" placeholder="Catatan opsional" />
      </div>
    </div>
  `;
}

function renderItemRow(it) {
  // normalisasi nama field item (server bisa pakai beberapa variasi)
  const itemId  = it.item_id ?? it.ics_item_id ?? it.id ?? '';
  const total   = it.total_delivery ?? it.total ?? 0;
  const plan    = it.plan_delivery  ?? it.plan  ?? 0;
  const actual  = it.actual_delivery ?? it.actual ?? 0;

  return `
    <tr>
      <td>
        <select class="select" data-role="item_id">
          <option value="">— Pilih ICS —</option>
          ${items.map(m => {
            const label = `${m.ics_code || ''} — ${m.ics_name || ''} - ${m.part_number || ''}`;
            return `<option value="${m.id}" ${String(m.id)===String(itemId)?'selected':''}>${esc(label)}</option>`;
          }).join('')}
        </select>
      </td>
      <td><input type="number" class="input sm" data-role="total_delivery" min="0" value="${total}" /></td>
      <td><input type="number" class="input sm" data-role="plan_delivery"  min="0" value="${plan}" /></td>
      <td><input type="number" class="input sm" data-role="actual_delivery" min="0" value="${actual}" /></td>
      <td style="text-align:center">
        <button type="button" class="btn btn-icon btn-sm danger" data-act="remove-item" title="Hapus">
          <i class="fa-solid fa-xmark"></i>
        </button>
      </td>
    </tr>
  `;
}

function addItemRow(card, data) {
  const tbody = card.querySelector('[data-role="items-body"]');
  const wrapper = document.createElement('tbody');
  wrapper.innerHTML = renderItemRow(data).trim();
  const newTr = wrapper.firstElementChild;
  if (!newTr) return;
  tbody.appendChild(newTr);

  initSelect2(newTr);   // harus setelah appendChild

  newTr.querySelector('[data-act="remove-item"]')?.addEventListener('click', () => newTr.remove());
}

/* ============================================================
   COLLECT & SAVE
   ============================================================ */
function collectAll() {
  const date = $('fltDate').value;
  const cid  = activeCustomerId;
  if (!date || !cid) return null;

  const cycles = [];
  document.querySelectorAll('#cyclesWrap .cycle-card').forEach(card => {
    const cycleId = parseInt(card.dataset.cycleId);
    const items = [];
    card.querySelectorAll('[data-role="items-body"] tr').forEach(tr => {
      const itemId = parseInt(tr.querySelector('[data-role="item_id"]').value || '0');
      if (!itemId) return;
      items.push({
        item_id: itemId,
        total_delivery:  parseInt(tr.querySelector('[data-role="total_delivery"]').value || '0'),
        plan_delivery:   parseInt(tr.querySelector('[data-role="plan_delivery"]').value  || '0'),
        actual_delivery: parseInt(tr.querySelector('[data-role="actual_delivery"]').value || '0'),
      });
    });

    cycles.push({
        cycle_id:         cycleId,
        vehicle_id:       parseInt(card.querySelector('[data-role="vehicle_id"]').value || '0') || null,
        vehicle_note:     card.querySelector('[data-role="vehicle_note"]').value.trim() || null,
        actual_departure: card.querySelector('[data-role="actual_departure"]').value || null,
        actual_arrival:   card.querySelector('[data-role="actual_arrival"]').value   || null,
        status:           card.querySelector('[data-role="status"]').value,
        notes:            card.querySelector('[data-role="notes"]').value.trim(),
        items:            items,
    });
  });

  return {
    delivery_date: date,
    customer_id:   cid,
    cycles:        cycles,
  };
}

async function saveAll() {
  const payload = collectAll();
  if (!payload) { toast('Lengkapi filter dulu', 'error'); return; }
  if (!payload.cycles.length) { toast('Tidak ada cycle untuk disimpan', 'error'); return; }

  const btn = $('btnSaveAll');
  btn.disabled = true;
  btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Menyimpan…';

  try {
    const res = await fetch('/silog/admin/actual-delivery', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': CSRF,
        'Accept': 'application/json',
        'X-Requested-With': 'XMLHttpRequest',
      },
      credentials: 'same-origin',
      body: JSON.stringify(payload),
    });
    const json = await res.json();
    if (!res.ok) {
      toast(json.errors ? Object.values(json.errors)[0] : (json.message || 'Gagal'), 'error');
      return;
    }

    // update cache status dari payload yang BARU disimpan
    payload.cycles.forEach(c => {
      const st = normalizeStatus(c.status);
      if (st) lastSavedStatus[c.cycle_id] = st;
    });

    // sinkronkan state lokal dari payload (jangan bergantung penuh
    // pada response GET yang bisa saja tidak lengkap / key-nya beda).
    payload.cycles.forEach(c => {
      const key = c.cycle_id;
      const prev = deliveriesByCycle[key] || deliveriesByCycle[String(key)] || {};
      const merged = {
        ...prev,
        customer_cycle_id: key,
        status:            c.status,
        vehicle_id:        c.vehicle_id,
        vehicle_note:      c.vehicle_note,
        actual_departure:  c.actual_departure,
        actual_arrival:    c.actual_arrival,
        notes:             c.notes,
        items:             c.items.map(i => ({ ...i })),
      };
      deliveriesByCycle[key]         = merged;
      deliveriesByCycle[String(key)] = merged;
    });

    toast('Actual delivery tersimpan', 'success');

    // render ulang dari state lokal, TIDAK memanggil loadDeliveries()
    // yang sebelumnya menimpa status jadi 'waiting'.
    renderCycles();

  } catch (e) {
    toast('Error: ' + e.message, 'error');
  } finally {
    btn.disabled = false;
    btn.innerHTML = '<i class="fa-solid fa-floppy-disk"></i> Simpan Semua';
  }
}

/* ============================================================
   INIT
   ============================================================ */
$('fltDate').value = todayLocal();
$('btnLoad').addEventListener('click', loadDeliveries);
$('btnSaveAll').addEventListener('click', saveAll);

(async function init() {
  await loadMasters();
})();
</script>
</body>
</html>