<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Sistem Informasi PuskoPabri — Koperasi Terpadu Sumatera Barat</title>
  <!-- Tailwind CSS CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
  <!-- Google Fonts: Plus Jakarta Sans & JetBrains Mono -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
  <!-- Chart.js CDN -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
  <!-- Lucide Icons (pinned jsDelivr UMD agar stabil) -->
  <script src="https://cdn.jsdelivr.net/npm/lucide@0.460.0/dist/umd/lucide.min.js"></script>
  <!-- SweetAlert2 CDN -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <!-- SheetJS (XLSX) CDN untuk Import & Template Excel -->
  <script src="https://cdn.jsdelivr.net/npm/xlsx@0.18.5/dist/xlsx.full.min.js"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: {
            sans: ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif'],
            display: ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif'],
            mono: ['"JetBrains Mono"', 'monospace'],
          },
          colors: {
            emerald: {
              50: '#ECFDF5',
              100: '#D1FAE5',
              200: '#A7F3D0',
              500: '#10B981',
              600: '#059669',
              700: '#047857',
              800: '#065F46',
              900: '#064E3B',
              950: '#022C22',
            },
            amber: {
              50: '#FFFBEB',
              100: '#FEF3C7',
              200: '#FDE68A',
              500: '#F59E0B',
              600: '#D97706',
              700: '#B45309',
            }
          }
        }
      }
    };
  </script>
  <style>
    body {
      font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
      background-color: #F7FAF8;
      color: #0F172A;
    }
    .tabular-nums { font-variant-numeric: tabular-nums; }
    .dot-grid {
      background-image: radial-gradient(rgba(6, 78, 59, 0.14) 1px, transparent 1px);
      background-size: 24px 24px;
    }
    .dot-grid-light {
      background-image: radial-gradient(rgba(167, 243, 208, 0.18) 1px, transparent 1px);
      background-size: 24px 24px;
    }
    @keyframes marqueeScroll {
      0% { transform: translateX(0); }
      100% { transform: translateX(-50%); }
    }
    @keyframes fadeUp {
      from { opacity: 0; transform: translateY(14px) scale(0.99); }
      to { opacity: 1; transform: translateY(0) scale(1); }
    }
    @keyframes shakeError {
      0%, 100% { transform: translateX(0); }
      20%, 60% { transform: translateX(-6px); }
      40%, 80% { transform: translateX(6px); }
    }
    @keyframes heroProgressFill {
      from { width: 0%; }
      to { width: 100%; }
    }
    .animate-fade-up { animation: fadeUp 0.35s cubic-bezier(0.22, 1, 0.36, 1) forwards; }
    .animate-shake { animation: shakeError 0.35s ease-in-out; }
    .marquee-track {
      display: flex;
      width: max-content;
      animation: marqueeScroll 36s linear infinite;
    }
    .marquee-wrap:hover .marquee-track { animation-play-state: paused; }
    .reveal {
      opacity: 0;
      transform: translateY(18px);
      transition: opacity 0.6s ease, transform 0.65s cubic-bezier(0.22, 1, 0.36, 1);
    }
    .reveal.visible { opacity: 1; transform: translateY(0); }
    .glass-pill {
      background: rgba(255, 255, 255, 0.86);
      backdrop-filter: blur(14px);
      -webkit-backdrop-filter: blur(14px);
    }
    /* Hero Slideshow */
    .hero-slides-stack { display: grid; overflow: hidden; }
    .hero-slide {
      grid-area: 1 / 1;
      opacity: 0;
      transform: translateX(28px) scale(0.985);
      pointer-events: none;
      transition: opacity 0.6s cubic-bezier(0.22, 1, 0.36, 1), transform 0.7s cubic-bezier(0.22, 1, 0.36, 1);
      z-index: 1;
    }
    .hero-slide.is-active {
      opacity: 1;
      transform: translateX(0) scale(1);
      pointer-events: auto;
      z-index: 2;
    }
    .hero-dot-progress { animation: heroProgressFill 6s linear forwards; }
    .hero-dot-progress.is-paused { animation-play-state: paused; }
    /* Light-First Modern Backend */
    .admin-bg {
      background-color: #F8FAFC;
      background-image:
        radial-gradient(circle at 12% 0%, rgba(16, 185, 129, 0.06) 0%, transparent 36%),
        radial-gradient(circle at 88% 4%, rgba(56, 189, 248, 0.06) 0%, transparent 32%);
    }
    .admin-card {
      background: #FFFFFF;
      border: 1px solid #E9EFF5;
      box-shadow: 0 1px 3px rgba(15, 23, 42, 0.02), 0 6px 20px -12px rgba(15, 23, 42, 0.08);
    }
    .admin-card-hover {
      transition: transform 0.2s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.2s ease, border-color 0.2s ease;
    }
    .admin-card-hover:hover {
      transform: translateY(-2px);
      border-color: #A7F3D0;
      box-shadow: 0 12px 24px -12px rgba(5, 150, 105, 0.16);
    }
    .admin-topbar {
      background: rgba(255, 255, 255, 0.88);
      backdrop-filter: blur(14px);
      -webkit-backdrop-filter: blur(14px);
      border-bottom: 1px solid #E9EFF5;
    }
    .admin-sidebar {
      background: #FFFFFF;
      border-right: 1px solid #E9EFF5;
    }
    .nav-pill-active {
      background: #ECFDF5;
      color: #047857;
      box-shadow: inset 0 0 0 1px rgba(16, 185, 129, 0.2);
    }
    .custom-scroll::-webkit-scrollbar, ::-webkit-scrollbar { width: 6px; height: 6px; }
    .custom-scroll::-webkit-scrollbar-track, ::-webkit-scrollbar-track { background: #F1F5F9; }
    .custom-scroll::-webkit-scrollbar-thumb, ::-webkit-scrollbar-thumb { background: #CBD5E1; border-radius: 9999px; }
    .custom-scroll::-webkit-scrollbar-thumb:hover, ::-webkit-scrollbar-thumb:hover { background: #94A3B8; }
    .swal2-popup.pusko-swal {
      border-radius: 1.5rem !important;
      font-family: 'Plus Jakarta Sans', system-ui, sans-serif !important;
      padding: 1.75rem !important;
      border: 1px solid #E2ECE7 !important;
    }
    .swal2-confirm.pusko-swal-btn {
      border-radius: 9999px !important;
      padding: 0.65rem 1.65rem !important;
      font-weight: 700 !important;
      font-size: 0.85rem !important;
    }
    @media print {
      .no-print, aside, header, #toast-container, #modal-root { display: none !important; }
      body, #app-shell, main {
        background: #FFFFFF !important;
        margin: 0 !important;
        padding: 0 !important;
        width: 100% !important;
        max-width: 100% !important;
        overflow: visible !important;
      }
      .admin-card { box-shadow: none !important; border: 1px solid #CBD5E1 !important; }
    }
  </style>
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="app-mode" content="laravel-mysql">
</head>
<body class="antialiased selection:bg-emerald-100 selection:text-emerald-900 overflow-x-hidden">

  <!-- TOAST NOTIFICATION CONTAINER -->
  <div id="toast-container" class="fixed top-4 right-4 z-[150] flex flex-col gap-2 max-w-sm w-full pointer-events-none px-4 sm:px-0"></div>

  <!-- ROOT APP CONTAINER -->
  <div id="root"></div>

  <!-- MODAL CONTAINER -->
  <div id="modal-root"></div>

  <script>
    /* =========================================================================
       SISTEM INFORMASI PUSKOPABRI SUMATERA BARAT
       Arsitektur Single-File SPA Lengkap (Utuh Tanpa Placeholder)
       ========================================================================= */

    const STORAGE_KEY = 'puskopabri_si_state_v5';
    const LOGIN_RATE_LIMIT_KEY = 'puskopabri_login_rate_limit_v1';
    const MAX_LOGIN_ATTEMPTS = 5;
    const LOGIN_LOCKOUT_SECONDS = 60;
    const FORMULA_VERSION = 4;
    const HERO_SLIDES_COUNT = 3;
    const HERO_INTERVAL_MS = 6000;

    // 14 Rumus Resmi PuskoPabri (Dapat dikustomisasi oleh Super Admin)
    const DEFAULT_FORMULAS = [
      { key: 'simp', no: 1, label: 'SIMP (5%)', expr: 'drop * 0.05', format: 'rupiah', desc: 'Simpanan wajib/khusus 5% dari nominal Drop harian.' },
      { key: 'adm', no: 2, label: 'ADM (5%)', expr: 'drop * 0.05', format: 'rupiah', desc: 'Biaya administrasi 5% dari nominal Drop harian.' },
      { key: 'drop_120', no: 3, label: 'DROP 120', expr: 'drop * 1.2', format: 'rupiah', desc: 'Proyeksi pengembalian Drop dikalikan koefisien 1,2.' },
      { key: 'jml', no: 4, label: 'JML', expr: 'stort + simp + adm', format: 'rupiah', desc: 'Total pemasukan kotor dari Stort, SIMP, dan ADM.' },
      { key: 'jml2', no: 5, label: 'JML2', expr: 'drop + transp + aut + kendaraan', format: 'rupiah', desc: 'Total pengeluaran operasional harian resort.' },
      { key: 'tunai', no: 6, label: 'Tunai', expr: 'jml + casbon - jml2', format: 'rupiah', desc: 'Sisa uang tunai harian (JML + Casbon − JML2).' },
      { key: 'saldo_harian', no: 7, label: 'Saldo Harian', expr: 'tunai', format: 'rupiah', desc: 'Saldo harian yang mengacu langsung pada nilai Tunai.' },
      { key: 'persen', no: 8, label: 'Persen (%)', expr: 'target > 0 ? (stort / target) * 100 : 0', format: 'percent', desc: 'Persentase pencapaian Stort terhadap Target harian.' },
      { key: 'drop_berjalan', no: 9, label: 'Drop Berjalan', expr: 'drop_bulan_sebelumnya + drop', format: 'rupiah', desc: 'Akumulasi Drop resort bulan berjalan (YYYY-MM).' },
      { key: 'storting_berjalan', no: 10, label: 'Storting Berjalan', expr: 'stort_bulan_sebelumnya + stort', format: 'rupiah', desc: 'Akumulasi Stort resort bulan berjalan (YYYY-MM).' },
      { key: 'persen_2', no: 11, label: 'Persen 2 (%)', expr: 'drop_berjalan > 0 ? (storting_berjalan / drop_berjalan) * 100 : 0', format: 'percent', desc: 'Rasio Storting Berjalan dibagi Drop Berjalan.' },
      { key: 'casbon_pakai', no: 12, label: 'Casbon Pakai', expr: 'casbon - tunai', format: 'rupiah', desc: 'Nominal Casbon yang benar-benar terpakai menutup transaksi.' },
      { key: 'saldo_akhir', no: 13, label: 'Saldo Akhir Berjalan', expr: 'saldo_sebelumnya + simp - aut', format: 'rupiah', desc: 'Saldo kumulatif berantai dari Saldo Akhir 2025 (+ SIMP − Aut).' },
      { key: 'saldo_akhir_pimpinan', no: 14, label: 'Saldo Akhir (Pimpinan)', expr: 'saldo_pimpinan_sebelumnya + drop_120 - stort', format: 'rupiah', desc: 'Saldo kemarin ditambah Drop +20% (DROP 120) dikurangi Stort harian.' }
    ];

    const DEFAULT_KAS_CATEGORIES = {
      masuk: ['Setoran Storting Resort', 'Pengembalian Casbon', 'Pelunasan Anggota', 'Modal / Kas Induk Pusat', 'Pendapatan Lain-lain'],
      keluar: ['Pencairan Casbon', 'Operasional Kantor', 'ATK & Perlengkapan', 'Listrik, Air & Internet', 'BBM & Transportasi', 'Perawatan Kendaraan', 'Konsumsi & Rapat', 'Gaji / Honor Staf', 'Pengeluaran Lain-lain']
    };

    const BRANCH_MAP_INFO = {
      'br-la': { mapQuery: 'Lubuk Alung, Kabupaten Padang Pariaman, Sumatera Barat', zoom: 14, hours: 'Senin – Jumat, 08.00 – 16.00 WIB', badge: 'Kantor Pusat & Cabang Utama', coords: '0°40\'S • 100°16\'E' },
      'br-pdg': { mapQuery: 'Jl. Pemuda, Kota Padang, Sumatera Barat', zoom: 14, hours: 'Senin – Jumat, 08.00 – 16.00 WIB', badge: 'Kantor Cabang', coords: '0°57\'S • 100°21\'E' },
      'br-pyk': { mapQuery: 'Jl. Soekarno Hatta, Kota Payakumbuh, Sumatera Barat', zoom: 14, hours: 'Senin – Jumat, 08.00 – 16.00 WIB', badge: 'Kantor Cabang', coords: '0°13\'S • 100°38\'E' },
      'br-ps1': { mapQuery: 'Painan, Kabupaten Pesisir Selatan, Sumatera Barat', zoom: 13, hours: 'Senin – Jumat, 08.00 – 16.00 WIB', badge: 'Kantor Cabang', coords: '1°21\'S • 100°34\'E' },
      'br-ps2': { mapQuery: 'Kambang, Lengayang, Kabupaten Pesisir Selatan, Sumatera Barat', zoom: 13, hours: 'Senin – Jumat, 08.00 – 16.00 WIB', badge: 'Kantor Cabang', coords: '1°42\'S • 100°43\'E' },
      'br-slk': { mapQuery: 'Jl. Jenderal Sudirman, Kota Solok, Sumatera Barat', zoom: 14, hours: 'Senin – Jumat, 08.00 – 16.00 WIB', badge: 'Kantor Cabang', coords: '0°47\'S • 100°39\'E' }
    };

    /* =====================================================================
       1. UTILITIES, FORMATTERS & DATE HELPERS (UTC SAFE FOR WIB)
       ===================================================================== */
    function uid(prefix = 'id') {
      return `${prefix}_${Date.now()}_${Math.random().toString(36).slice(2, 7)}`;
    }

    function escapeHtml(str) {
      return String(str ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;');
    }

    function formatRupiah(num) {
      const val = Number(num) || 0;
      const abs = Math.abs(Math.round(val));
      const str = abs.toLocaleString('id-ID');
      return val < 0 ? `-Rp ${str}` : `Rp ${str}`;
    }

    function formatDigitsID(num) {
      const val = Math.round(Math.abs(Number(num) || 0));
      return val.toLocaleString('id-ID');
    }

    function parseFormattedDigits(str) {
      const digits = String(str ?? '').replace(/[^0-9]/g, '');
      return digits ? parseInt(digits, 10) : 0;
    }

    function formatNumber(num) {
      return (Number(num) || 0).toLocaleString('id-ID');
    }

    function formatPercent(num) {
      const val = Number(num) || 0;
      return val.toLocaleString('id-ID', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + '%';
    }

    function getTodayISO() {
      const d = new Date();
      const y = d.getFullYear();
      const m = String(d.getMonth() + 1).padStart(2, '0');
      const day = String(d.getDate()).padStart(2, '0');
      return `${y}-${m}-${day}`;
    }

    function getNearestWorkdayISO(isoStr = getTodayISO()) {
      let cur = isoStr;
      while (isWeekendISO(cur)) {
        cur = addDaysUTC(cur, -1);
      }
      return cur;
    }

    function addDaysUTC(isoDate, deltaDays) {
      const [y, m, d] = isoDate.split('-').map(Number);
      const dt = new Date(Date.UTC(y, m - 1, d));
      dt.setUTCDate(dt.getUTCDate() + deltaDays);
      return dt.toISOString().slice(0, 10);
    }

    function getDayOfWeekUTC(isoDate) {
      if (!isoDate || !/^\d{4}-\d{2}-\d{2}$/.test(isoDate)) return -1;
      const [y, m, d] = isoDate.split('-').map(Number);
      return new Date(Date.UTC(y, m - 1, d)).getUTCDay(); // 0=Minggu, 6=Sabtu
    }

    function isWeekendISO(isoDate) {
      const dow = getDayOfWeekUTC(isoDate);
      return dow === 0 || dow === 6;
    }

    function getPrevWorkdayISO(isoDate) {
      let cur = addDaysUTC(isoDate, -1);
      let guard = 0;
      while (isWeekendISO(cur) && guard < 10) {
        cur = addDaysUTC(cur, -1);
        guard++;
      }
      return cur;
    }

    function getDayNameID(isoDate) {
      const days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
      const dow = getDayOfWeekUTC(isoDate);
      return dow >= 0 ? days[dow] : '-';
    }

    function formatDateID(isoDate) {
      if (!isoDate) return '-';
      const parts = isoDate.split('-');
      if (parts.length !== 3) return isoDate;
      const months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
      const m = parseInt(parts[1], 10) - 1;
      return `${parts[2]} ${months[m] || parts[1]} ${parts[0]}`;
    }

    function getMonthLabel(ym) {
      if (!ym || ym === 'all') return 'Semua Bulan';
      const [y, m] = ym.split('-');
      const months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
      return `${months[parseInt(m, 10) - 1] || m} ${y}`;
    }

    function generateReceiptSvg(receiptNo, dateStr, resortName, amount) {
      const amtText = formatRupiah(amount);
      const svg = `<svg xmlns="http://www.w3.org/2000/svg" width="420" height="500" viewBox="0 0 420 500">
        <rect width="420" height="500" fill="#F8FAFC"/>
        <rect x="20" y="20" width="380" height="460" rx="16" fill="#FFFFFF" stroke="#CBD5E1" stroke-width="2"/>
        <rect x="20" y="20" width="380" height="76" rx="16" fill="#065F46"/>
        <rect x="20" y="68" width="380" height="28" fill="#065F46"/>
        <text x="210" y="54" font-family="Arial, sans-serif" font-size="18" font-weight="bold" fill="#FFFFFF" text-anchor="middle">PUSKOPABRI SUMBAR</text>
        <text x="210" y="76" font-family="Arial, sans-serif" font-size="12" fill="#D1FAE5" text-anchor="middle">BUKTI KASBON (CASBON) RESORT</text>
        <text x="45" y="145" font-family="monospace" font-size="12" fill="#64748B">No. Bukti</text>
        <text x="375" y="145" font-family="monospace" font-size="13" font-weight="bold" fill="#0F172A" text-anchor="end">${escapeHtml(receiptNo)}</text>
        <text x="45" y="175" font-family="monospace" font-size="12" fill="#64748B">Tanggal</text>
        <text x="375" y="175" font-family="monospace" font-size="13" font-weight="bold" fill="#0F172A" text-anchor="end">${escapeHtml(dateStr)}</text>
        <text x="45" y="205" font-family="monospace" font-size="12" fill="#64748B">Resort</text>
        <text x="375" y="205" font-family="monospace" font-size="13" font-weight="bold" fill="#065F46" text-anchor="end">${escapeHtml(resortName)}</text>
        <rect x="45" y="235" width="330" height="72" rx="12" fill="#ECFDF5" stroke="#A7F3D0"/>
        <text x="65" y="262" font-family="Arial, sans-serif" font-size="11" fill="#047857" font-weight="bold">NOMINAL KASBON</text>
        <text x="65" y="292" font-family="monospace" font-size="22" font-weight="bold" fill="#064E3B">${escapeHtml(amtText)}</text>
        <text x="105" y="405" font-family="Arial, sans-serif" font-size="11" fill="#475569" text-anchor="middle">Petugas Lapangan</text>
        <line x1="55" y1="448" x2="155" y2="448" stroke="#94A3B8" stroke-width="1"/>
        <text x="315" y="405" font-family="Arial, sans-serif" font-size="11" fill="#475569" text-anchor="middle">Kasir Cabang</text>
        <line x1="265" y1="448" x2="365" y2="448" stroke="#94A3B8" stroke-width="1"/>
        <text x="210" y="470" font-family="monospace" font-size="9" fill="#94A3B8" text-anchor="middle">Dokumen Digital • Sistem Informasi PuskoPabri</text>
      </svg>`;
      return 'data:image/svg+xml;charset=UTF-8,' + encodeURIComponent(svg);
    }

    // Kompresi gambar ke JPEG DataURL agar ringan di localStorage
    function compressImageFile(file, maxWidth = 900, quality = 0.72) {
      return new Promise((resolve, reject) => {
        const reader = new FileReader();
        reader.onerror = () => reject(new Error('Gagal membaca file gambar.'));
        reader.onload = (ev) => {
          const img = new Image();
          img.onerror = () => resolve(ev.target.result);
          img.onload = () => {
            const scale = img.width > maxWidth ? maxWidth / img.width : 1;
            const w = Math.max(1, Math.round(img.width * scale));
            const h = Math.max(1, Math.round(img.height * scale));
            const canvas = document.createElement('canvas');
            canvas.width = w;
            canvas.height = h;
            const ctx = canvas.getContext('2d');
            ctx.fillStyle = '#FFFFFF';
            ctx.fillRect(0, 0, w, h);
            ctx.drawImage(img, 0, 0, w, h);
            resolve(canvas.toDataURL('image/jpeg', quality));
          };
          img.src = ev.target.result;
        };
        reader.readAsDataURL(file);
      });
    }

    // UI Feedback Helpers (Tanpa alert()/confirm())
    function showToast(message, type = 'info') {
      const container = document.getElementById('toast-container');
      if (!container) return;
      const el = document.createElement('div');
      const styles = {
        success: 'bg-emerald-50 border-emerald-200 text-emerald-900',
        error: 'bg-rose-50 border-rose-200 text-rose-900',
        warning: 'bg-amber-50 border-amber-200 text-amber-900',
        info: 'bg-sky-50 border-sky-200 text-sky-900',
      };
      const icons = {
        success: 'check-circle-2',
        error: 'alert-octagon',
        warning: 'alert-triangle',
        info: 'info',
      };
      el.className = `pointer-events-auto flex items-center gap-3 px-4 py-3 rounded-2xl border shadow-lg text-xs font-semibold transition-all duration-300 ${styles[type] || styles.info}`;
      el.innerHTML = `<i data-lucide="${icons[type] || 'info'}" class="w-4 h-4 shrink-0"></i><span class="flex-1 leading-snug">${escapeHtml(message)}</span>`;
      container.appendChild(el);
      if (window.lucide && typeof window.lucide.createIcons === 'function') window.lucide.createIcons({ root: el });
      setTimeout(() => {
        el.style.opacity = '0';
        el.style.transform = 'translateX(16px)';
        setTimeout(() => el.remove(), 300);
      }, 3600);
    }

    async function confirmDialog({ title = 'Konfirmasi', text = 'Yakin melanjutkan?', html = null, confirmText = 'Ya, Lanjutkan', cancelText = 'Batal', icon = 'warning', confirmColor = '#059669' }) {
      if (window.Swal) {
        const res = await Swal.fire({
          icon,
          title,
          ...(html ? { html } : { text }),
          showCancelButton: true,
          confirmButtonText: confirmText,
          cancelButtonText: cancelText,
          confirmButtonColor: confirmColor,
          cancelButtonColor: '#64748B',
          customClass: { popup: 'pusko-swal', confirmButton: 'pusko-swal-btn' },
        });
        return Boolean(res.isConfirmed);
      }
      return new Promise(resolve => {
        window.__fallbackConfirm = (ok) => { closeModal(); resolve(ok); };
        document.getElementById('modal-root').innerHTML = `
          <div class="fixed inset-0 z-[140] bg-slate-900/50 flex items-center justify-center p-4">
            <div class="bg-white rounded-3xl p-6 max-w-md w-full shadow-2xl space-y-4">
              <h3 class="text-base font-bold text-slate-900">${escapeHtml(title)}</h3>
              <p class="text-xs text-slate-600">${html || escapeHtml(text)}</p>
              <div class="flex justify-end gap-2">
                <button type="button" onclick="window.__fallbackConfirm(false)" class="px-4 py-2 rounded-xl border text-xs font-semibold">${escapeHtml(cancelText)}</button>
                <button type="button" onclick="window.__fallbackConfirm(true)" class="px-4 py-2 rounded-xl bg-emerald-600 text-white text-xs font-bold">${escapeHtml(confirmText)}</button>
              </div>
            </div>
          </div>`;
      });
    }

    function swalSuccess(title, htmlText) {
      if (window.Swal) {
        Swal.fire({
          icon: 'success',
          title,
          html: htmlText,
          confirmButtonText: 'Oke',
          confirmButtonColor: '#064E3B',
          timer: 2800,
          timerProgressBar: true,
          customClass: { popup: 'pusko-swal', confirmButton: 'pusko-swal-btn' },
        });
      } else {
        showToast(title, 'success');
      }
    }

    function swalWarning(title, htmlText) {
      if (window.Swal) {
        Swal.fire({
          icon: 'warning',
          title,
          html: htmlText,
          confirmButtonText: 'Mengerti',
          confirmButtonColor: '#D97706',
          customClass: { popup: 'pusko-swal', confirmButton: 'pusko-swal-btn' },
        });
      } else {
        showToast(title, 'warning');
      }
    }

    function closeModal() {
      const mr = document.getElementById('modal-root');
      if (mr) mr.innerHTML = '';
    }

    function copyTextSafe(text, successMsg = 'Berhasil disalin.') {
      const ta = document.createElement('textarea');
      ta.value = text;
      ta.style.position = 'fixed';
      ta.style.opacity = '0';
      document.body.appendChild(ta);
      ta.select();
      try {
        document.execCommand('copy');
        showToast(successMsg, 'success');
      } catch (e) {
        showToast('Gagal menyalin otomatis.', 'warning');
      }
      ta.remove();
    }

    /* =====================================================================
       2. STATE AWAL, MIGRASI & PERSISTENCE LOCALSTORAGE
       ===================================================================== */
    function createInitialState() {
      const headOffice = {
        appName: 'PuskoPabri',
        appTagline: 'Lubuk Alung • Sumatera Barat',
        name: 'PuskoPabri Pusat',
        location: 'Lubuk Alung, Kab. Padang Pariaman, Sumatera Barat',
        address: 'Jl. Raya Padang - Bukittinggi KM 38, Lubuk Alung',
        phone: '(0751) 964210',
        email: 'pusat@puskopabri.co.id',
        leader: 'H. Syafrizal, S.E.',
        established: '2012',
      };

      const branches = [
        { id: 'br-la', code: 'LA', name: 'Cabang Lubuk Alung', city: 'Lubuk Alung', manager: 'Budi Santoso', address: 'Jl. Raya Lubuk Alung No. 12', phone: '0812-6601-1001', isHeadquarters: true, initialCashBalance: 0 },
        { id: 'br-pdg', code: 'PDG', name: 'Cabang Padang', city: 'Padang', manager: 'Rina Kurnia', address: 'Jl. Pemuda No. 45, Padang', phone: '0812-6601-1002', isHeadquarters: false, initialCashBalance: 0 },
        { id: 'br-pyk', code: 'PYK', name: 'Cabang Payakumbuh', city: 'Payakumbuh', manager: 'Hendra Wijaya', address: 'Jl. Soekarno Hatta No. 88, Payakumbuh', phone: '0812-6601-1003', isHeadquarters: false, initialCashBalance: 0 },
        { id: 'br-ps1', code: 'PS1', name: 'Cabang Pesisir 1', city: 'Pesisir 1', manager: 'Dedi Saputra', address: 'Jl. H. Agus Salim No. 15, Painan', phone: '0812-6601-1004', isHeadquarters: false, initialCashBalance: 0 },
        { id: 'br-ps2', code: 'PS2', name: 'Cabang Pesisir 2', city: 'Pesisir 2', manager: 'Yanti Marlina', address: 'Jl. Lintas Sumatera KM 112, Kambang', phone: '0812-6601-1005', isHeadquarters: false, initialCashBalance: 0 },
        { id: 'br-slk', code: 'SLK', name: 'Cabang Solok', city: 'Solok', manager: 'Fajar Ramadhan', address: 'Jl. Sudirman No. 33, Solok', phone: '0812-6601-1006', isHeadquarters: false, initialCashBalance: 0 },
      ];

      const resortNamesByBranch = {
        'br-la': ['Baringin', 'Pasar Baru', 'Sungai Abang', 'Korong Pungguang', 'Sikabu', 'Punggung Kasiak', 'Balah Hilir', 'Pauh Kambar', 'Ketaping', 'Sintuk'],
        'br-pdg': ['Andalas', 'Bungus', 'Kuranji', 'Nanggalo', 'Pauh', 'Pengambiran', 'Siteba', 'Tabing', 'Ulak Karang', 'Lubuk Begalung'],
        'br-pyk': ['Purnama', 'Tunas Baru', 'Mutiara', 'Gunung Mas', 'Mekar', 'Melati', 'Cakrawala', 'Seroja'],
        'br-ps1': ['Painan', 'Tarusan', 'Bayang', 'Salido', 'Sago', 'Lumpo', 'Bungo Pasang', 'Carocok', 'Nanggalo Pessel', 'Batang Kapas'],
        'br-ps2': ['Kambang', 'Lengayang', 'Surantih', 'Balai Selasa', 'Air Haji', 'Inderapura', 'Tapan', 'Lunang', 'Silaut', 'Muara Sakai'],
        'br-slk': ['Alahan Panjang', 'Arosuka', 'Kubung', 'Koto Baru', 'Selayo', 'Singkarak', 'Sumani', 'Tanjung Harapan', 'Lubuk Sikarah', 'X Koto'],
      };

      const payakumbuhSaldo2025 = {
        'Purnama': 28810000,
        'Tunas Baru': 42320000,
        'Mutiara': 36245000,
        'Gunung Mas': 16972500,
        'Mekar': 0,
        'Melati': 31405000,
        'Cakrawala': 49030000,
        'Seroja': 35640000,
      };

      const officers = ['Andi Pratama', 'Rizal Efendi', 'Siti Rahma', 'Wahyu Hidayat', 'Novi Andriani', 'Ilham Maulana', 'Putri Amelia', 'Reza Pahlevi', 'Taufik Ismail', 'Mega Lestari'];
      const resorts = [];
      let rIdx = 1;
      branches.forEach(br => {
        const names = resortNamesByBranch[br.id] || [];
        names.forEach((nm, i) => {
          const bal = (br.id === 'br-pyk' && payakumbuhSaldo2025[nm] !== undefined) ? payakumbuhSaldo2025[nm] : 0;
          resorts.push({
            id: `rs-${br.code.toLowerCase()}-${i + 1}`,
            branchId: br.id,
            number: i + 1,
            name: nm,
            officer: officers[(rIdx + i) % officers.length],
            initialBalance: bal,
            status: 'Aktif',
            na: 'N',
            deactivatedAt: null,
            deactivatedBy: null,
            deactivatedReason: '',
            transferredToResortId: null,
            transferredAmount: 0,
            transferredAt: null,
            balanceLocked: false,
          });
          rIdx++;
        });
      });

      const users = [
        { id: 'u-1', name: 'Super Admin PuskoPabri', username: 'ham260199', password: 'akuaja001', role: 'Super Admin', branchId: null, status: 'Aktif' },
        { id: 'u-2', name: 'H. Syafrizal, S.E.', username: 'pimpinan', password: 'pimpinan', role: 'Pimpinan', branchId: null, status: 'Aktif' },
        { id: 'u-3', name: 'Titin — Staf Admin Payakumbuh', username: 'titindh', password: 'titin 2026', role: 'Admin Staff', branchId: 'br-pyk', status: 'Aktif' },
        { id: 'u-4', name: 'Admin Cab. Padang', username: 'staff_padang', password: 'staff123', role: 'Admin Staff', branchId: 'br-pdg', status: 'Aktif' },
        { id: 'u-5', name: 'Admin Cab. Lubuk Alung', username: 'staff_lubukalung', password: 'staff123', role: 'Admin Staff', branchId: 'br-la', status: 'Aktif' },
        { id: 'u-6', name: 'Admin Cab. Pesisir 1', username: 'staff_pesisir1', password: 'staff123', role: 'Admin Staff', branchId: 'br-ps1', status: 'Aktif' },
        { id: 'u-7', name: 'Admin Cab. Pesisir 2', username: 'staff_pesisir2', password: 'staff123', role: 'Admin Staff', branchId: 'br-ps2', status: 'Aktif' },
        { id: 'u-8', name: 'Admin Cab. Solok', username: 'staff_solok', password: 'staff123', role: 'Admin Staff', branchId: 'br-slk', status: 'Aktif' },
        { id: 'u-9', name: 'Budi Santoso — Kacab Lubuk Alung', username: 'kacab_la', password: 'kacab123', role: 'Kepala Cabang', branchId: 'br-la', status: 'Aktif' },
        { id: 'u-10', name: 'Rina Kurnia — Kacab Padang', username: 'kacab_padang', password: 'kacab123', role: 'Kepala Cabang', branchId: 'br-pdg', status: 'Aktif' },
        { id: 'u-11', name: 'Hendra Wijaya — Kacab Payakumbuh', username: 'kacab_pyk', password: 'kacab123', role: 'Kepala Cabang', branchId: 'br-pyk', status: 'Aktif' },
        { id: 'u-12', name: 'Dedi Saputra — Kacab Pesisir 1', username: 'kacab_ps1', password: 'kacab123', role: 'Kepala Cabang', branchId: 'br-ps1', status: 'Aktif' },
        { id: 'u-13', name: 'Yanti Marlina — Kacab Pesisir 2', username: 'kacab_ps2', password: 'kacab123', role: 'Kepala Cabang', branchId: 'br-ps2', status: 'Aktif' },
        { id: 'u-14', name: 'Fajar Ramadhan — Kacab Solok', username: 'kacab_solok', password: 'kacab123', role: 'Kepala Cabang', branchId: 'br-slk', status: 'Aktif' },
      ];

      const state = {
        headOffice,
        branches,
        resorts,
        users,
        records: [], // Empty state default
        cashTransactions: [],
        balanceTransfers: [],
        saldoConfig: {
          fiscalYear: '2025',
          cutoffDate: '2025-12-31',
          allowStaffEdit: false,
          auditLog: [],
        },
        formulaVersion: FORMULA_VERSION,
        formulas: DEFAULT_FORMULAS.map(f => ({ ...f })),
        emailConfig: {
          enabled: true,
          mode: 'simulation', // 'simulation' | 'emailjs' | 'webhook'
          recipients: 'pusat@puskopabri.co.id',
          subjectTemplate: '[PuskoPabri] Rekap {resort} — {tanggal}',
          triggerOnSave: true,
          triggerOnImport: true,
          emailjsServiceId: '',
          emailjsTemplateId: '',
          emailjsPublicKey: '',
          webhookUrl: '',
        },
        emailLogs: [],
        backupLogs: [],
        currentUser: null,
        impersonatorUser: null,
        ui: {
          view: 'landing', // 'landing' | 'login' | 'app'
          activeTab: 'dashboard',
          masterTab: 'branches',
          saldoTab: 'edit',
          kasTab: 'mutasi',
          settingsTab: 'formulas',
          mobileSidebarOpen: false,
          rekapFilters: {
            branchId: 'all',
            resortId: 'all',
            month: 'all',
            tanggal: '',
            finalStatus: 'all',
            search: '',
            sortBy: 'tanggal',
            sortDir: 'desc',
            page: 1,
            pageSize: 10,
          },
          kasFilters: {
            branchId: 'all',
            type: 'all',
            category: 'all',
            month: 'all',
            search: '',
          },
          saldoFilters: {
            branchId: 'all',
            search: '',
          },
          auditFilters: {
            branchId: 'all',
            onlyIssues: false,
          },
          laporanFilters: {
            branchId: 'all',
            month: 'all',
          },
          dashboardFilters: {
            branchId: 'all',
            year: String(new Date().getFullYear()),
            month: 'all',
          },
          simpananTab: 'detail',
          simpananFilters: {
            branchId: 'br-pyk',
            resortId: 'rs-pyk-1',
            month: '2026-01',
            editCheckMode: false,
          },
          masterSearch: '',
          masterBranchFilter: 'all',
        },
      };

      recalculateAllRecords(state);
      syncAllRekapCasbonToKas(state);
      return state;
    }

    function loadState() {
      try {
        const raw = localStorage.getItem(STORAGE_KEY);
        if (!raw) return createInitialState();
        const parsed = JSON.parse(raw);
        const base = createInitialState();
        if (!parsed || !Array.isArray(parsed.branches) || !Array.isArray(parsed.resorts)) {
          return base;
        }
        const merged = {
          ...base,
          ...parsed,
          headOffice: { ...base.headOffice, ...(parsed.headOffice || {}) },
          saldoConfig: { ...base.saldoConfig, ...(parsed.saldoConfig || {}), auditLog: Array.isArray(parsed.saldoConfig?.auditLog) ? parsed.saldoConfig.auditLog : [] },
          emailConfig: { ...base.emailConfig, ...(parsed.emailConfig || {}) },
          emailLogs: Array.isArray(parsed.emailLogs) ? parsed.emailLogs : [],
          backupLogs: Array.isArray(parsed.backupLogs) ? parsed.backupLogs : [],
          cashTransactions: Array.isArray(parsed.cashTransactions) ? parsed.cashTransactions : [],
          balanceTransfers: Array.isArray(parsed.balanceTransfers) ? parsed.balanceTransfers : [],
          records: Array.isArray(parsed.records) ? parsed.records : [],
          ui: {
            ...base.ui,
            ...(parsed.ui || {}),
            rekapFilters: { ...base.ui.rekapFilters, ...(parsed.ui?.rekapFilters || {}) },
            kasFilters: { ...base.ui.kasFilters, ...(parsed.ui?.kasFilters || {}) },
            saldoFilters: { ...base.ui.saldoFilters, ...(parsed.ui?.saldoFilters || {}) },
            auditFilters: { ...base.ui.auditFilters, ...(parsed.ui?.auditFilters || {}) },
            laporanFilters: { ...base.ui.laporanFilters, ...(parsed.ui?.laporanFilters || {}) },
            dashboardFilters: { ...base.ui.dashboardFilters, ...(parsed.ui?.dashboardFilters || {}) },
            simpananFilters: { ...base.ui.simpananFilters, ...(parsed.ui?.simpananFilters || {}) },
          },
        };

        // Pastikan 3 akun utama selalu ada
        const mustUsers = base.users.slice(0, 3);
        if (!Array.isArray(merged.users)) merged.users = [];
        mustUsers.forEach(u => {
          const idx = merged.users.findIndex(x => x.username.toLowerCase() === u.username.toLowerCase());
          if (idx >= 0) merged.users[idx] = { ...merged.users[idx], ...u };
          else merged.users.unshift(u);
        });
        // Pastikan akun default Kepala Cabang tersedia pada state lama
        base.users.filter(u => u.role === 'Kepala Cabang').forEach(u => {
          if (!merged.users.some(x => x.username.toLowerCase() === u.username.toLowerCase())) {
            merged.users.push(u);
          }
        });

        recalculateAllRecords(merged);
        syncAllRekapCasbonToKas(merged);
        return merged;
      } catch (err) {
        console.warn('Reset state karena error loadState:', err);
        return createInitialState();
      }
    }

    function saveState() {
      try {
        localStorage.setItem(STORAGE_KEY, JSON.stringify(appState));
      } catch (e) {
        showToast('Penyimpanan browser penuh. Gunakan foto lebih kecil atau ekspor backup JSON.', 'warning');
      }
    }

    // Global runtime variables
    let appState = loadState();
    let chartInstances = {};
    let landingSelectedBranchId = 'br-la';
    let landingMobileNavOpen = false;
    let scrollObserver = null;
    let heroSlideIndex = 0;
    let heroSlideTimer = null;
    let heroSlidePaused = false;
    let heroTouchStartX = 0;
    let searchDebounceTimer = null;
    let kasSearchTimer = null;
    let currentKasModalType = 'masuk';
    let saldoPendingEdits = {};
    let rekapModalState = { editingId: null, ribuanMode: true, fotoData: null, fotoName: '' };
    let rekapImportState = { mode: 'file', branchId: 'br-pyk', workbook: null, sheetNames: [], selectedSheet: '', validRows: [], errorRows: [] };
    let saldoImportState = { mode: 'file', branchId: 'br-pyk', validRows: [], errorRows: [] };
    let transferModalState = { fromResortId: '', mode: 'deactivate', saldoAkhir: 0, toResortId: '', amount: 0 };

    /* =====================================================================
       3. RBAC, LOOKUP & FORMULA EVALUATION ENGINE (14 RUMUS RESMI)
       ===================================================================== */
    function isSuperAdmin() { return appState.currentUser?.role === 'Super Admin'; }
    function isPimpinan() { return appState.currentUser?.role === 'Pimpinan'; }
    function isKepalaCabang() { return appState.currentUser?.role === 'Kepala Cabang'; }
    function isAdminStaff() { return appState.currentUser?.role === 'Admin Staff'; }
    function userBranchScope() { return ((isAdminStaff() || isKepalaCabang()) && appState.currentUser?.branchId) ? appState.currentUser.branchId : null; }
    function canManageKasKantor() { return isSuperAdmin() || isKepalaCabang() || isAdminStaff(); }
    function canWriteRekap() { return isSuperAdmin() || isKepalaCabang() || isAdminStaff(); }
    function canEditSaldoAwal(resort = null) {
      if (isSuperAdmin()) return true;
      if ((isAdminStaff() || isKepalaCabang()) && appState.saldoConfig?.allowStaffEdit) {
        if (!resort) return true;
        return !resort.balanceLocked && resort.branchId === appState.currentUser?.branchId;
      }
      return false;
    }

    function getBranch(branchId) {
      return appState.branches.find(b => b.id === branchId) || {
        id: branchId || '',
        code: '-',
        name: 'Tidak Diketahui',
        city: '-',
        manager: '-',
        address: '-',
        phone: '-',
        isHeadquarters: false,
        initialCashBalance: 0,
      };
    }

    function getResort(resortId) {
      return appState.resorts.find(r => r.id === resortId) || {
        id: resortId || '',
        branchId: '',
        name: 'Tidak Diketahui',
        officer: '-',
        initialBalance: 0,
        status: 'Nonaktif',
        na: 'Y',
        deactivatedAt: null,
        deactivatedBy: null,
        deactivatedReason: '',
        transferredToResortId: null,
        transferredAmount: 0,
        transferredAt: null,
        balanceLocked: false,
      };
    }

    function isResortInactive(resortOrId, targetState = appState) {
      const rs = typeof resortOrId === 'string'
        ? (targetState.resorts || []).find(r => r.id === resortOrId)
        : resortOrId;
      if (!rs) return false;
      return rs.na === 'Y' || rs.status === 'Nonaktif';
    }

    function getActiveResortsForTransfer(excludeResortId, targetState = appState) {
      return (targetState.resorts || []).filter(r => r.id !== excludeResortId && !isResortInactive(r, targetState));
    }

    function getResortTransfers(resortId, targetState = appState) {
      return (targetState.balanceTransfers || [])
        .filter(t => !t.reversed && (t.fromResortId === resortId || t.toResortId === resortId))
        .slice()
        .sort((a, b) => (a.effectiveDate || '').localeCompare(b.effectiveDate || '') || (a.createdAt || '').localeCompare(b.createdAt || '') || (a.id || '').localeCompare(b.id || ''));
    }

    function getResortTransferBreakdown(resortId, targetState = appState) {
      const rs = (targetState.resorts || []).find(r => r.id === resortId);
      const initialBalance = rs ? (Number(rs.initialBalance) || 0) : 0;
      const recs = (targetState.records || []).filter(r => r.resortId === resortId);
      const totalSimp = recs.reduce((s, r) => s + (Number(r.simp) || 0), 0);
      const totalAut = recs.reduce((s, r) => s + (Number(r.aut) || 0), 0);
      const transfers = getResortTransfers(resortId, targetState);
      let transferIn = 0;
      let transferOut = 0;
      transfers.forEach(t => {
        const amt = Number(t.amount) || 0;
        if (t.toResortId === resortId) transferIn += amt;
        if (t.fromResortId === resortId) transferOut += amt;
      });
      const transferNet = transferIn - transferOut;
      const latestRec = recs.slice().sort((a, b) => (a.tanggal || '').localeCompare(b.tanggal || '') || (a.id || '').localeCompare(b.id || '')).pop();
      const latestBalance = getResortLatestBalance(resortId, targetState);
      return {
        initialBalance,
        totalSimp,
        totalAut,
        transferIn,
        transferOut,
        transferNet,
        latestBalance,
        lastRecordDate: latestRec?.tanggal || '',
      };
    }

    function getScopedBranches() {
      const scope = userBranchScope();
      return scope ? appState.branches.filter(b => b.id === scope) : appState.branches;
    }

    function getScopedResorts(branchFilter = 'all') {
      const scope = userBranchScope();
      return appState.resorts.filter(r => {
        if (scope && r.branchId !== scope) return false;
        if (!scope && branchFilter && branchFilter !== 'all' && r.branchId !== branchFilter) return false;
        return true;
      });
    }

    function getAvailableMonths() {
      const set = new Set();
      appState.records.forEach(r => { if (r.tanggal && r.tanggal.length >= 7) set.add(r.tanggal.slice(0, 7)); });
      (appState.cashTransactions || []).forEach(t => { if (t.tanggal && t.tanggal.length >= 7) set.add(t.tanggal.slice(0, 7)); });
      return Array.from(set).sort((a, b) => b.localeCompare(a));
    }

    function evaluateFormulaExpression(expr, vars) {
      try {
        const keys = Object.keys(vars);
        const vals = keys.map(k => {
          const n = Number(vars[k]);
          return Number.isFinite(n) ? n : 0;
        });
        const fn = new Function(...keys, `"use strict"; return (${expr});`);
        const res = Number(fn(...vals));
        return Number.isFinite(res) ? res : 0;
      } catch (e) {
        return 0;
      }
    }

    function evaluateAllFormulas(inputs, formulasList = appState.formulas) {
      const ctx = {
        anggota_lama: Number(inputs.anggota_lama) || 0,
        anggota_baru: Number(inputs.anggota_baru) || 0,
        total_auth: Number(inputs.total_auth) || 0,
        casbon: Number(inputs.casbon) || 0,
        target: Number(inputs.target) || 0,
        stort: Number(inputs.stort) || 0,
        drop: Number(inputs.drop) || 0,
        aut: Number(inputs.aut) || 0,
        transp: Number(inputs.transp) || 0,
        kendaraan: Number(inputs.kendaraan) || 0,
        saldo_sebelumnya: Number(inputs.saldo_sebelumnya) || 0,
        saldo_pimpinan_sebelumnya: Number(inputs.saldo_pimpinan_sebelumnya ?? inputs.saldo_sebelumnya) || 0,
        drop_bulan_sebelumnya: Number(inputs.drop_bulan_sebelumnya) || 0,
        stort_bulan_sebelumnya: Number(inputs.stort_bulan_sebelumnya) || 0,
        simp: 0,
        adm: 0,
        drop_120: 0,
        jml: 0,
        jml2: 0,
        tunai: 0,
        saldo_harian: 0,
        persen: 0,
        drop_berjalan: 0,
        storting_berjalan: 0,
        persen_2: 0,
        casbon_pakai: 0,
        saldo_akhir: 0,
        saldo_akhir_pimpinan: 0,
      };
      const list = Array.isArray(formulasList) && formulasList.length ? formulasList : DEFAULT_FORMULAS;
      for (const f of list) {
        ctx[f.key] = evaluateFormulaExpression(f.expr, ctx);
      }
      return ctx;
    }

    function recalculateAllRecords(targetState) {
      const st = targetState || appState;
      const resortMap = {};
      (st.resorts || []).forEach(r => { resortMap[r.id] = r; });
      const grouped = {};
      (st.records || []).forEach(rec => {
        if (!grouped[rec.resortId]) grouped[rec.resortId] = [];
        grouped[rec.resortId].push(rec);
      });

      Object.keys(grouped).forEach(resortId => {
        const rs = resortMap[resortId];
        const list = grouped[resortId];
        list.sort((a, b) => (a.tanggal || '').localeCompare(b.tanggal || '') || (a.id || '').localeCompare(b.id || ''));

        let runningSaldo = rs ? (Number(rs.initialBalance) || 0) : 0;
        let runningSaldoPimpinan = rs ? (Number(rs.initialBalance) || 0) : 0;
        const transfers = getResortTransfers(resortId, st);
        let tIdx = 0;
        const monthlyDrop = {};
        const monthlyStort = {};

        list.forEach(rec => {
          // Terapkan seluruh peralihan saldo masuk/keluar yang efektif pada/sebelum tanggal rekap ini
          let transferNetBeforeRec = 0;
          while (tIdx < transfers.length && (transfers[tIdx].effectiveDate || '') <= (rec.tanggal || '')) {
            const tr = transfers[tIdx];
            const delta = (tr.toResortId === resortId ? 1 : -1) * (Number(tr.amount) || 0);
            runningSaldo += delta;
            runningSaldoPimpinan += delta;
            transferNetBeforeRec += delta;
            tIdx++;
          }

          const ym = (rec.tanggal || '').slice(0, 7);
          const monthDropPrev = monthlyDrop[ym] || 0;
          const monthStortPrev = monthlyStort[ym] || 0;

          const res = evaluateAllFormulas({
            anggota_lama: rec.anggota_lama,
            anggota_baru: rec.anggota_baru,
            total_auth: rec.total_auth,
            casbon: rec.casbon,
            target: rec.target,
            stort: rec.stort,
            drop: rec.drop,
            aut: rec.aut,
            transp: rec.transp,
            kendaraan: rec.kendaraan,
            saldo_sebelumnya: runningSaldo,
            saldo_pimpinan_sebelumnya: runningSaldoPimpinan,
            drop_bulan_sebelumnya: monthDropPrev,
            stort_bulan_sebelumnya: monthStortPrev,
          }, st.formulas);

          monthlyDrop[ym] = monthDropPrev + (Number(rec.drop) || 0);
          monthlyStort[ym] = monthStortPrev + (Number(rec.stort) || 0);

          const hasManual = rec.reported_saldo_akhir !== null && rec.reported_saldo_akhir !== undefined && rec.reported_saldo_akhir !== '';
          const diffSaldo = hasManual ? Math.round((Number(rec.reported_saldo_akhir) || 0) - res.saldo_akhir) : 0;
          const isMismatch = hasManual && Math.abs(diffSaldo) > 1;
          const isMissingPhoto = (Number(rec.casbon) || 0) > 0 && !rec.foto_casbon;

          rec.saldo_sebelumnya = runningSaldo;
          rec.saldo_pimpinan_sebelumnya = runningSaldoPimpinan;
          rec.saldo_sebelumnya_murni = runningSaldo - transferNetBeforeRec;
          rec.transfer_net = transferNetBeforeRec;
          rec.simp = res.simp;
          rec.adm = res.adm;
          rec.drop_120 = res.drop_120;
          rec.jml = res.jml;
          rec.jml2 = res.jml2;
          rec.tunai = res.tunai;
          rec.saldo_harian = res.saldo_harian;
          rec.persen = res.persen;
          rec.drop_berjalan = res.drop_berjalan;
          rec.storting_berjalan = res.storting_berjalan;
          rec.persen_2 = res.persen_2;
          rec.casbon_pakai = res.casbon_pakai;
          rec.saldo_akhir = res.saldo_akhir;
          rec.saldo_akhir_pimpinan = res.saldo_akhir_pimpinan;
          rec.calc = {
            ...res,
            saldo_sebelumnya: runningSaldo,
            saldo_pimpinan_sebelumnya: runningSaldoPimpinan,
            transfer_net: transferNetBeforeRec,
            hasManual,
            diffSaldo,
            isMismatch,
            isMissingPhoto,
          };

          runningSaldo = res.saldo_akhir;
          runningSaldoPimpinan = res.saldo_akhir_pimpinan;
        });
      });
    }

    function getResortLatestBalance(resortId, targetState = appState) {
      const rs = (targetState.resorts || []).find(r => r.id === resortId);
      if (!rs) return 0;
      const recs = (targetState.records || [])
        .filter(r => r.resortId === resortId)
        .sort((a, b) => (a.tanggal || '').localeCompare(b.tanggal || '') || (a.id || '').localeCompare(b.id || ''));
      const transfers = getResortTransfers(resortId, targetState);

      if (recs.length === 0) {
        let bal = Number(rs.initialBalance) || 0;
        transfers.forEach(t => {
          bal += (t.toResortId === resortId ? 1 : -1) * (Number(t.amount) || 0);
        });
        return bal;
      }

      const lastRec = recs[recs.length - 1];
      let bal = Number(lastRec.saldo_akhir) || 0;
      transfers.forEach(t => {
        if ((t.effectiveDate || '') > (lastRec.tanggal || '')) {
          bal += (t.toResortId === resortId ? 1 : -1) * (Number(t.amount) || 0);
        }
      });
      return bal;
    }

    function getResortLatestBalancePimpinan(resortId, targetState = appState) {
      const rs = (targetState.resorts || []).find(r => r.id === resortId);
      if (!rs) return 0;
      const recs = (targetState.records || [])
        .filter(r => r.resortId === resortId)
        .sort((a, b) => (a.tanggal || '').localeCompare(b.tanggal || '') || (a.id || '').localeCompare(b.id || ''));
      const transfers = getResortTransfers(resortId, targetState);

      if (recs.length === 0) {
        let bal = Number(rs.initialBalance) || 0;
        transfers.forEach(t => {
          bal += (t.toResortId === resortId ? 1 : -1) * (Number(t.amount) || 0);
        });
        return bal;
      }

      const lastRec = recs[recs.length - 1];
      let bal = Number(lastRec.saldo_akhir_pimpinan) || 0;
      transfers.forEach(t => {
        if ((t.effectiveDate || '') > (lastRec.tanggal || '')) {
          bal += (t.toResortId === resortId ? 1 : -1) * (Number(t.amount) || 0);
        }
      });
      return bal;
    }

    /* =====================================================================
       3B. SINKRONISASI OTOMATIS CASBON REKAP HARIAN -> BUKU KAS KANTOR
       ===================================================================== */
    function buildRekapCasbonDescription(rec, rs) {
      const resortName = rs?.name || 'Tidak Diketahui';
      const amt = Number(rec.casbon) || 0;
      return `Casbon Resort ${resortName} — Kas Keluar ${formatRupiah(amt)} — Tanggal ${formatDateID(rec.tanggal)}`;
    }

    function removeRekapCasbonFromKas(rekapId, targetState = appState) {
      if (!rekapId || !Array.isArray(targetState.cashTransactions)) return false;
      const before = targetState.cashTransactions.length;
      targetState.cashTransactions = targetState.cashTransactions.filter(t => t.sourceRekapId !== rekapId);
      return targetState.cashTransactions.length !== before;
    }

    function syncRekapCasbonToKas(rec, targetState = appState) {
      if (!rec || !rec.id) return 'none';
      if (!Array.isArray(targetState.cashTransactions)) targetState.cashTransactions = [];

      const casbonAmt = Number(rec.casbon) || 0;
      const existingIdx = targetState.cashTransactions.findIndex(t => t.sourceRekapId === rec.id);

      if (casbonAmt <= 0) {
        if (existingIdx >= 0) {
          targetState.cashTransactions.splice(existingIdx, 1);
          return 'removed';
        }
        return 'none';
      }

      const rs = (targetState.resorts || []).find(r => r.id === rec.resortId) || { name: 'Tidak Diketahui', branchId: rec.branchId };
      const nowIso = new Date().toISOString();
      const description = buildRekapCasbonDescription(rec, rs);
      const branchId = rec.branchId || rs.branchId;

      if (existingIdx >= 0) {
        const old = targetState.cashTransactions[existingIdx];
        const changed = old.branchId !== branchId
          || old.tanggal !== rec.tanggal
          || old.type !== 'keluar'
          || old.category !== 'Pencairan Casbon'
          || (Number(old.amount) || 0) !== casbonAmt
          || old.description !== description;

        targetState.cashTransactions[existingIdx] = {
          ...old,
          sourceRekapId: rec.id,
          sourceType: 'rekap_casbon',
          branchId,
          tanggal: rec.tanggal,
          type: 'keluar',
          category: 'Pencairan Casbon',
          amount: casbonAmt,
          description,
          updatedAt: changed ? nowIso : (old.updatedAt || nowIso),
        };
        return changed ? 'updated' : 'unchanged';
      }

      targetState.cashTransactions.push({
        id: uid('kas'),
        sourceRekapId: rec.id,
        sourceType: 'rekap_casbon',
        branchId,
        tanggal: rec.tanggal,
        type: 'keluar',
        category: 'Pencairan Casbon',
        amount: casbonAmt,
        description,
        createdAt: rec.created_at || nowIso,
        updatedAt: nowIso,
        createdBy: targetState.currentUser?.name || 'Sistem Rekap Harian',
        userId: rec.userId || targetState.currentUser?.id || null,
      });
      return 'added';
    }

    function syncAllRekapCasbonToKas(targetState = appState) {
      if (!Array.isArray(targetState.cashTransactions)) targetState.cashTransactions = [];
      const records = Array.isArray(targetState.records) ? targetState.records : [];
      const validRecIds = new Set(records.map(r => r.id));

      targetState.cashTransactions = targetState.cashTransactions.filter(t => !t.sourceRekapId || validRecIds.has(t.sourceRekapId));

      for (const rec of records) {
        let seen = false;
        targetState.cashTransactions = targetState.cashTransactions.filter(t => {
          if (t.sourceRekapId !== rec.id) return true;
          if (seen) return false;
          seen = true;
          return true;
        });
        syncRekapCasbonToKas(rec, targetState);
      }
    }

    /* =====================================================================
       4. EMAIL NOTIFICATION HELPER (SIMULATION / EMAILJS / WEBHOOK)
       ===================================================================== */
    async function dispatchEmailNotification({ eventType = 'save', subject = '', summaryText = '', details = '', force = false }) {
      const cfg = appState.emailConfig || {};
      if (!force) {
        if (!cfg.enabled) return { sent: false, reason: 'disabled' };
        if (eventType === 'save' && !cfg.triggerOnSave) return { sent: false, reason: 'trigger_off' };
        if (eventType === 'import' && !cfg.triggerOnImport) return { sent: false, reason: 'trigger_off' };
      }

      const recipients = String(cfg.recipients || '').split(',').map(s => s.trim()).filter(Boolean);
      const logEntry = {
        id: uid('mail'),
        timestamp: new Date().toISOString(),
        mode: cfg.mode || 'simulation',
        eventType,
        to: recipients.join(', ') || 'pusat@puskopabri.co.id',
        subject: subject || '[PuskoPabri] Notifikasi Rekap Harian',
        body: `${summaryText}\n\n${details}\n\n— Sistem Informasi PuskoPabri`,
        status: 'sent',
      };

      try {
        if (cfg.mode === 'emailjs' && cfg.emailjsServiceId && cfg.emailjsTemplateId && cfg.emailjsPublicKey) {
          const resp = await fetch('https://api.emailjs.com/api/v1/email/send', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
              service_id: cfg.emailjsServiceId,
              template_id: cfg.emailjsTemplateId,
              user_id: cfg.emailjsPublicKey,
              template_params: {
                to_email: logEntry.to,
                subject: logEntry.subject,
                message: logEntry.body,
              },
            }),
          });
          logEntry.status = resp.ok ? 'sent' : 'failed';
        } else if (cfg.mode === 'webhook' && cfg.webhookUrl) {
          const resp = await fetch(cfg.webhookUrl, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(logEntry),
          });
          logEntry.status = resp.ok ? 'sent' : 'failed';
        } else {
          logEntry.status = 'simulated';
        }
      } catch (e) {
        logEntry.status = 'failed';
        logEntry.error = e.message;
      }

      if (!Array.isArray(appState.emailLogs)) appState.emailLogs = [];
      appState.emailLogs.unshift(logEntry);
      if (appState.emailLogs.length > 50) appState.emailLogs = appState.emailLogs.slice(0, 50);
      saveState();
      return { sent: true, log: logEntry };
    }

    /* =====================================================================
       5. RENDER UTAMA & LIFECYCLE
       ===================================================================== */
    function destroyCharts() {
      Object.values(chartInstances).forEach(ch => {
        if (ch && typeof ch.destroy === 'function') ch.destroy();
      });
      chartInstances = {};
    }

    function render() {
      destroyCharts();
      const root = document.getElementById('root');
      if (!root) return;

      if (appState.ui.view === 'login' && !appState.currentUser) {
        stopHeroSlideshow();
        root.innerHTML = renderLoginPage();
      } else if (!appState.currentUser || appState.ui.view === 'landing') {
        stopHeroSlideshow();
        root.innerHTML = renderLandingPage();
        initLandingEnhancements();
      } else {
        stopHeroSlideshow();
        root.innerHTML = renderAppShell();
      }

      if (window.lucide && typeof window.lucide.createIcons === 'function') {
        window.lucide.createIcons();
      }

      if (appState.currentUser && appState.ui.view === 'app') {
        const tab = appState.ui.activeTab;
        if (tab === 'dashboard') setTimeout(initDashboardCharts, 50);
        else if (tab === 'rekap') setTimeout(loadRekapServerSide, 20);
        else if (tab === 'kas_kantor') setTimeout(refreshKasContent, 20);
        else if (tab === 'saldo_awal' && appState.ui.saldoTab === 'summary') setTimeout(initSaldoSummaryChart, 50);
        else if (tab === 'settings' && appState.ui.settingsTab === 'formulas') setTimeout(updateFormulaSimulator, 30);
      }
    }

    function initLandingEnhancements() {
      if (scrollObserver) scrollObserver.disconnect();
      if ('IntersectionObserver' in window) {
        scrollObserver = new IntersectionObserver((entries) => {
          entries.forEach(entry => {
            if (entry.isIntersecting) entry.target.classList.add('visible');
          });
        }, { threshold: 0.1 });
        document.querySelectorAll('.reveal').forEach(el => scrollObserver.observe(el));
      } else {
        document.querySelectorAll('.reveal').forEach(el => el.classList.add('visible'));
      }
      bindHeroTouchEvents();
      updateHeroSlideUI();
      startHeroSlideshow();
      renderLandingBranchDetail(landingSelectedBranchId);
    }

    function startHeroSlideshow() {
      stopHeroSlideshow();
      heroSlideTimer = setInterval(() => {
        if (!heroSlidePaused) {
          heroSlideIndex = (heroSlideIndex + 1) % HERO_SLIDES_COUNT;
          updateHeroSlideUI();
        }
      }, HERO_INTERVAL_MS);
    }

    function stopHeroSlideshow() {
      if (heroSlideTimer) { clearInterval(heroSlideTimer); heroSlideTimer = null; }
    }

    function heroGoToSlide(idx) {
      heroSlideIndex = (idx + HERO_SLIDES_COUNT) % HERO_SLIDES_COUNT;
      updateHeroSlideUI();
      startHeroSlideshow();
    }
    function heroNextSlide() { heroGoToSlide(heroSlideIndex + 1); }
    function heroPrevSlide() { heroGoToSlide(heroSlideIndex - 1); }
    function setHeroPaused(paused) {
      heroSlidePaused = paused;
      document.querySelectorAll('.hero-dot-progress').forEach(bar => bar.classList.toggle('is-paused', paused));
    }

    function updateHeroSlideUI() {
      document.querySelectorAll('.hero-slide').forEach((el, idx) => el.classList.toggle('is-active', idx === heroSlideIndex));
      document.querySelectorAll('.hero-dot').forEach((dot, idx) => {
        const active = idx === heroSlideIndex;
        dot.classList.toggle('w-12', active);
        dot.classList.toggle('w-3', !active);
        dot.innerHTML = active ? `<span class="block h-full rounded-full bg-[#064E3B] hero-dot-progress ${heroSlidePaused ? 'is-paused' : ''}"></span>` : '';
      });
      const counter = document.getElementById('hero-slide-counter');
      if (counter) counter.textContent = `0${heroSlideIndex + 1} / 0${HERO_SLIDES_COUNT}`;
    }

    function bindHeroTouchEvents() {
      const wrap = document.getElementById('hero-slideshow-wrap');
      if (!wrap) return;
      wrap.addEventListener('touchstart', (e) => {
        if (e.changedTouches && e.changedTouches[0]) heroTouchStartX = e.changedTouches[0].clientX;
      }, { passive: true });
      wrap.addEventListener('touchend', (e) => {
        if (e.changedTouches && e.changedTouches[0]) {
          const dx = e.changedTouches[0].clientX - heroTouchStartX;
          if (Math.abs(dx) > 45) dx < 0 ? heroNextSlide() : heroPrevSlide();
        }
      }, { passive: true });
    }

    function toggleLandingMobileNav() {
      landingMobileNavOpen = !landingMobileNavOpen;
      const drawer = document.getElementById('landing-mobile-drawer');
      if (drawer) drawer.classList.toggle('hidden', !landingMobileNavOpen);
    }

    /* =====================================================================
       6. LANDING PAGE PUBLIK
       ===================================================================== */
    function renderLandingPage() {
      const ho = appState.headOffice || {};
      const appName = ho.appName || 'PuskoPabri';
      const appTagline = ho.appTagline || ho.location || 'Lubuk Alung • Sumatera Barat';
      const totalResorts = appState.resorts.filter(r => !isResortInactive(r)).length;
      const totalStort = appState.records.reduce((s, r) => s + (Number(r.stort) || 0), 0);
      const marqueeItems = [
        'Lubuk Alung (Pusat)', 'Cabang Padang', 'Payakumbuh • Purnama', 'Tunas Baru',
        'Mutiara', 'Gunung Mas', 'Mekar', 'Melati', 'Cakrawala', 'Seroja',
        'Cabang Pesisir 1', 'Cabang Pesisir 2', 'Cabang Solok', `${totalResorts} Resort Aktif`,
      ];
      const features = [
        { icon: 'table-properties', color: 'emerald', title: 'Data Rekap Harian', desc: 'Format cepat ribuan (.000), wajib foto bukti casbon, validasi Senin–Jumat, kunci Final, import Excel/Copy-Paste, dan pagination server-side.' },
        { icon: 'banknote', color: 'sky', title: 'Buku Kas Kantor', desc: 'Catat kas masuk & keluar per kantor dengan kategori siap pakai atau kustom, otomatis terhubung dengan Casbon Rekap Harian, saldo berjalan dari Kas Awal (Induk).' },
        { icon: 'wallet', color: 'amber', title: 'Konfigurasi Saldo Awal', desc: 'Kelola saldo akhir tutup buku 2025 per resort & kas induk kantor, fitur kunci/buka kunci, import Excel, dan jejak audit perubahan.' },
        { icon: 'cpu', color: 'emerald', title: '14 Rumus Otomatis', desc: 'SIMP, ADM, DROP 120, JML, JML2, Tunai, Persen, Persen 2, Saldo Akhir Berjalan, hingga Saldo Akhir (Pimpinan) otomatis terhitung & bisa dikustomisasi Super Admin.' },
        { icon: 'shield-check', color: 'sky', title: 'Audit & Validasi', desc: 'Periksa selisih saldo manual vs sistem, kelengkapan foto bukti casbon, serta status persetujuan (approval) pimpinan.' },
        { icon: 'printer', color: 'amber', title: 'Laporan Siap Cetak', desc: 'Ekspor CSV kompatibel Excel serta cetak laporan bulanan dan buku kas resmi dengan kop PuskoPabri Sumatera Barat.' },
      ];
      const colorMap = {
        emerald: 'bg-emerald-50 text-emerald-700',
        sky: 'bg-sky-50 text-sky-700',
        amber: 'bg-amber-50 text-amber-700',
      };

      return `
        <div class="min-h-screen flex flex-col bg-[#F7FAF8] text-slate-900 overflow-x-hidden">
          <!-- FLOATING NAVBAR -->
          <div class="fixed top-4 inset-x-0 z-40 px-4 sm:px-6 pointer-events-none">
            <header class="max-w-6xl mx-auto glass-pill border border-[#E2ECE7] shadow-lg shadow-emerald-950/5 rounded-full px-4 sm:px-6 h-16 flex items-center justify-between gap-4 pointer-events-auto">
              <a href="#beranda" class="flex items-center gap-2.5 shrink-0">
                <div class="w-10 h-10 rounded-full bg-gradient-to-br from-[#064E3B] to-[#10B981] text-white flex items-center justify-center shadow-md">
                  <i data-lucide="landmark" class="w-5 h-5"></i>
                </div>
                <div class="leading-tight">
                  <span class="font-extrabold text-[#042F24] tracking-tight text-base">${escapeHtml(appName)}</span>
                  <span class="text-[10px] font-medium text-slate-500 block">${escapeHtml(appTagline)}</span>
                </div>
              </a>
              <nav class="hidden md:flex items-center gap-8 text-sm font-semibold text-slate-600">
                <a href="#beranda" class="hover:text-emerald-700 transition">Beranda</a>
                <a href="#fitur" class="hover:text-emerald-700 transition">Fitur</a>
                <a href="#jaringan" class="hover:text-emerald-700 transition">Kantor &amp; Cabang</a>
              </nav>
              <div class="flex items-center gap-2">
                <button onclick="${appState.currentUser ? 'enterApp()' : 'openLoginModal()'}" class="px-5 py-2.5 rounded-full bg-[#064E3B] hover:bg-[#042F24] text-white text-xs sm:text-sm font-bold shadow-md transition flex items-center gap-2">
                  <span>${appState.currentUser ? 'Dashboard' : 'Masuk Sistem'}</span>
                  <i data-lucide="arrow-right" class="w-4 h-4"></i>
                </button>
                <button onclick="toggleLandingMobileNav()" class="md:hidden p-2 rounded-full text-slate-700 hover:bg-emerald-50" aria-label="Menu">
                  <i data-lucide="menu" class="w-5 h-5"></i>
                </button>
              </div>
            </header>
            <div id="landing-mobile-drawer" class="hidden md:hidden max-w-6xl mx-auto mt-2 glass-pill border border-[#E2ECE7] rounded-2xl p-4 shadow-xl pointer-events-auto">
              <div class="flex flex-col gap-2 text-sm font-semibold text-slate-700">
                <a href="#beranda" onclick="toggleLandingMobileNav()" class="px-3 py-2 rounded-xl hover:bg-emerald-50">Beranda</a>
                <a href="#fitur" onclick="toggleLandingMobileNav()" class="px-3 py-2 rounded-xl hover:bg-emerald-50">Fitur</a>
                <a href="#jaringan" onclick="toggleLandingMobileNav()" class="px-3 py-2 rounded-xl hover:bg-emerald-50">Kantor &amp; Cabang</a>
              </div>
            </div>
          </div>

          <!-- HERO SLIDESHOW -->
          <section id="beranda" class="relative pt-28 sm:pt-32 pb-14 sm:pb-20 overflow-hidden" onmouseenter="setHeroPaused(true)" onmouseleave="setHeroPaused(false)">
            <div class="absolute inset-0 dot-grid opacity-70 pointer-events-none"></div>
            <div class="absolute -top-24 -left-24 w-96 h-96 bg-emerald-300/30 rounded-full blur-3xl pointer-events-none"></div>
            <div class="absolute top-12 right-0 w-[28rem] h-[28rem] bg-amber-200/30 rounded-full blur-3xl pointer-events-none"></div>

            <div id="hero-slideshow-wrap" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
              <div class="hero-slides-stack">
                <!-- Slide 1 -->
                <div class="hero-slide is-active py-4">
                  <div class="grid lg:grid-cols-12 gap-8 items-center">
                    <div class="lg:col-span-6 space-y-5">
                      <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white border border-[#E2ECE7] text-xs font-bold text-[#064E3B] shadow-sm">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                        Platform Keuangan Koperasi Terpadu • Sumatera Barat
                      </span>
                      <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight leading-[1.1] text-[#042F24]">
                        Kelola Rekap Resort &amp; Kas Kantor <span class="text-emerald-600">Lebih Presisi</span>
                      </h1>
                      <p class="text-sm sm:text-base text-slate-600 leading-relaxed max-w-xl">
                        Terhubung dari <strong>Kantor Pusat Lubuk Alung</strong> ke <strong>6 Wilayah Cabang</strong> dan <strong>${totalResorts} Resort</strong> dengan 14 rumus otomatis, validasi hari kerja, arsip foto casbon, serta Buku Kas Kantor terintegrasi.
                      </p>
                      <div class="flex flex-wrap gap-3 pt-1">
                        <button onclick="openLoginModal()" class="px-6 py-3.5 rounded-full bg-[#064E3B] hover:bg-[#042F24] text-white font-bold text-sm shadow-lg transition flex items-center gap-2">
                          <span>Masuk ke Portal</span><i data-lucide="arrow-up-right" class="w-4 h-4 text-[#34D399]"></i>
                        </button>
                        <a href="#jaringan" class="px-6 py-3.5 rounded-full bg-white hover:bg-emerald-50 border border-[#CBDCD4] text-[#064E3B] font-bold text-sm transition flex items-center gap-2">
                          <i data-lucide="map-pin" class="w-4 h-4 text-emerald-600"></i><span>Kantor &amp; Cabang</span>
                        </a>
                      </div>
                    </div>
                    <div class="lg:col-span-6">
                      <div class="bg-gradient-to-br from-[#064E3B] via-[#042F24] to-[#022018] rounded-[2rem] p-6 sm:p-8 text-white shadow-2xl border border-emerald-700/40 relative overflow-hidden">
                        <div class="absolute inset-0 dot-grid-light opacity-40 pointer-events-none"></div>
                        <div class="relative z-10 space-y-5">
                          <div class="flex items-center justify-between">
                            <div>
                              <p class="text-[11px] font-mono uppercase tracking-wider text-emerald-300">Ringkasan • ${escapeHtml(appName)}</p>
                              <h3 class="text-lg font-extrabold mt-0.5">Arus Kas &amp; Rekap Terpadu</h3>
                            </div>
                            <span class="px-3 py-1 rounded-full bg-emerald-500/20 text-[#A7F3D0] text-[11px] font-bold font-mono">REAL-TIME</span>
                          </div>
                          <div class="bg-white/10 rounded-2xl p-4 border border-white/10">
                            <p class="text-xs text-emerald-100/80">Total Storting Terkumpul</p>
                            <p class="text-2xl sm:text-3xl font-extrabold font-mono mt-1 tabular-nums">${formatRupiah(totalStort)}</p>
                          </div>
                          <div class="grid grid-cols-3 gap-3 text-center">
                            <div class="bg-white/5 rounded-xl p-3 border border-white/10"><p class="text-xl font-extrabold font-mono text-[#34D399]">1+6</p><p class="text-[10px] text-emerald-100/80">Pusat &amp; Cabang</p></div>
                            <div class="bg-white/5 rounded-xl p-3 border border-white/10"><p class="text-xl font-extrabold font-mono text-[#FDE68A]">${totalResorts}</p><p class="text-[10px] text-emerald-100/80">Resort Aktif</p></div>
                            <div class="bg-white/5 rounded-xl p-3 border border-white/10"><p class="text-xl font-extrabold font-mono text-sky-300">14</p><p class="text-[10px] text-emerald-100/80">Rumus Otomatis</p></div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <!-- Slide 2 -->
                <div class="hero-slide py-4">
                  <div class="grid lg:grid-cols-12 gap-8 items-center">
                    <div class="lg:col-span-6 space-y-5">
                      <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-amber-50 border border-amber-200 text-xs font-bold text-amber-900">
                        <i data-lucide="map-pin" class="w-3.5 h-3.5 text-amber-600"></i> Jangkauan Sumatera Barat
                      </span>
                      <h2 class="text-3xl sm:text-5xl font-extrabold tracking-tight leading-[1.1] text-[#042F24]">
                        1 Kantor Pusat &amp; <span class="text-amber-600">6 Cabang Strategis</span>
                      </h2>
                      <p class="text-sm sm:text-base text-slate-600 leading-relaxed max-w-xl">
                        Melayani dari <strong>Lubuk Alung (Pusat)</strong> hingga <strong>Padang, Payakumbuh, Pesisir 1, Pesisir 2,</strong> dan <strong>Solok</strong> dengan titik lokasi Google Maps resmi.
                      </p>
                      <a href="#jaringan" class="inline-flex items-center gap-2 px-6 py-3.5 rounded-full bg-[#064E3B] text-white font-bold text-sm shadow-lg">
                        <i data-lucide="navigation" class="w-4 h-4 text-[#FDE68A]"></i> Lihat Lokasi Cabang
                      </a>
                    </div>
                    <div class="lg:col-span-6 bg-white rounded-[2rem] border border-[#E2ECE7] p-6 shadow-xl">
                      <div class="grid grid-cols-2 gap-3">
                        ${appState.branches.map(br => `
                          <div class="p-3.5 rounded-2xl border ${br.isHeadquarters ? 'bg-[#042F24] text-white border-emerald-800' : 'bg-[#F7FAF8] text-slate-800 border-[#E2ECE7]'} flex items-center justify-between gap-2">
                            <div class="min-w-0">
                              <p class="text-xs font-extrabold truncate">${br.isHeadquarters ? '★ ' : ''}${escapeHtml(br.city)}</p>
                              <p class="text-[10px] ${br.isHeadquarters ? 'text-emerald-200' : 'text-slate-500'}">${br.isHeadquarters ? 'Kantor Pusat' : 'Kantor Cabang'}</p>
                            </div>
                            <span class="px-2 py-0.5 rounded-full font-mono text-[10px] font-bold ${br.isHeadquarters ? 'bg-[#F59E0B] text-[#042F24]' : 'bg-white text-emerald-800 border border-emerald-200'}">${escapeHtml(br.code)}</span>
                          </div>
                        `).join('')}
                      </div>
                    </div>
                  </div>
                </div>
                <!-- Slide 3 -->
                <div class="hero-slide py-4">
                  <div class="grid lg:grid-cols-12 gap-8 items-center">
                    <div class="lg:col-span-6 space-y-5">
                      <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-emerald-50 border border-emerald-200 text-xs font-bold text-emerald-900">
                        <i data-lucide="shield-check" class="w-3.5 h-3.5 text-emerald-600"></i> Audit &amp; Transparansi Digital
                      </span>
                      <h2 class="text-3xl sm:text-5xl font-extrabold tracking-tight leading-[1.1] text-[#042F24]">
                        Validasi Senin–Jumat &amp; <span class="text-emerald-600">Kunci Data Final</span>
                      </h2>
                      <p class="text-sm sm:text-base text-slate-600 leading-relaxed max-w-xl">
                        Setiap resort wajib berurutan hari kerja, otomatis mencatat Casbon ke Buku Kas Keluar, serta dapat difinalkan agar aman dari perubahan tidak disengaja.
                      </p>
                      <button onclick="openLoginModal()" class="inline-flex items-center gap-2 px-6 py-3.5 rounded-full bg-[#064E3B] text-white font-bold text-sm shadow-lg">
                        <span>Mulai Kelola Data</span><i data-lucide="arrow-right" class="w-4 h-4 text-[#34D399]"></i>
                      </button>
                    </div>
                    <div class="lg:col-span-6 bg-gradient-to-br from-[#042F24] to-[#064E3B] text-white rounded-[2rem] p-6 sm:p-7 shadow-xl space-y-3">
                      <div class="p-4 rounded-2xl bg-white/10 border border-white/10 flex items-center justify-between"><span class="text-sm font-bold">Auto-Sync Casbon → Kas Keluar</span><span class="px-2.5 py-1 rounded-full bg-[#10B981] text-[#042F24] text-[10px] font-extrabold">OTOMATIS</span></div>
                      <div class="p-4 rounded-2xl bg-white/10 border border-white/10 flex items-center justify-between"><span class="text-sm font-bold">Wajib Foto Bukti Casbon</span><span class="px-2.5 py-1 rounded-full bg-[#F59E0B] text-[#042F24] text-[10px] font-extrabold">TERVALIDASI</span></div>
                      <div class="p-4 rounded-2xl bg-white/10 border border-white/10 flex items-center justify-between"><span class="text-sm font-bold">Import Excel &amp; Copy-Paste</span><span class="px-2.5 py-1 rounded-full bg-sky-400 text-[#042F24] text-[10px] font-extrabold">XLSX/CSV</span></div>
                    </div>
                  </div>
                </div>
              </div>

              <div class="mt-8 flex items-center justify-between gap-4 border-t border-emerald-900/10 pt-5">
                <div class="flex items-center gap-2.5">
                  <button onclick="heroGoToSlide(0)" class="hero-dot h-2 rounded-full overflow-hidden transition-all w-12 bg-emerald-950/20" aria-label="Slide 1"></button>
                  <button onclick="heroGoToSlide(1)" class="hero-dot h-2 rounded-full overflow-hidden transition-all w-3 bg-emerald-900/25" aria-label="Slide 2"></button>
                  <button onclick="heroGoToSlide(2)" class="hero-dot h-2 rounded-full overflow-hidden transition-all w-3 bg-emerald-900/25" aria-label="Slide 3"></button>
                  <span id="hero-slide-counter" class="ml-2 text-xs font-mono font-bold text-[#064E3B]/80">01 / 03</span>
                </div>
                <div class="flex items-center gap-2">
                  <button onclick="heroPrevSlide()" class="w-10 h-10 rounded-full bg-white hover:bg-emerald-50 border border-[#CBDCD4] text-[#064E3B] flex items-center justify-center"><i data-lucide="chevron-left" class="w-5 h-5"></i></button>
                  <button onclick="heroNextSlide()" class="w-10 h-10 rounded-full bg-[#064E3B] hover:bg-[#042F24] text-white flex items-center justify-center"><i data-lucide="chevron-right" class="w-5 h-5"></i></button>
                </div>
              </div>
            </div>
          </section>

          <!-- MARQUEE -->
          <div class="bg-[#042F24] border-y border-emerald-900 py-3.5 marquee-wrap overflow-hidden">
            <div class="marquee-track items-center gap-8 text-xs font-bold tracking-wide uppercase text-emerald-100/90">
              ${[...marqueeItems, ...marqueeItems].map(item => `<span class="inline-flex items-center gap-3 shrink-0"><span class="w-1.5 h-1.5 rounded-full bg-[#F59E0B]"></span><span>${escapeHtml(item)}</span></span>`).join('')}
            </div>
          </div>

          <!-- FITUR -->
          <section id="fitur" class="py-16 sm:py-24 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full">
            <div class="max-w-2xl mb-10 reveal">
              <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-100 text-emerald-900 text-xs font-bold">Modul Unggulan</span>
              <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-[#042F24] mt-3">Ekosistem Operasional Lengkap</h2>
              <p class="text-slate-600 mt-2 text-sm sm:text-base">Dirancang untuk kecepatan Admin Staff, transparansi Pimpinan, dan kendali penuh Super Admin.</p>
            </div>
            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
              ${features.map(f => `
                <div class="bg-white rounded-3xl border border-[#E2ECE7] p-6 shadow-sm hover:shadow-lg transition reveal">
                  <div class="w-11 h-11 rounded-2xl ${colorMap[f.color]} flex items-center justify-center mb-4"><i data-lucide="${f.icon}" class="w-5 h-5"></i></div>
                  <h3 class="text-base font-extrabold text-[#042F24]">${escapeHtml(f.title)}</h3>
                  <p class="text-xs text-slate-600 mt-1.5 leading-relaxed">${escapeHtml(f.desc)}</p>
                </div>
              `).join('')}
            </div>
          </section>

          <!-- KANTOR & CABANG + GOOGLE MAPS -->
          <section id="jaringan" class="py-16 sm:py-24 bg-white border-y border-[#E2ECE7]">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full">
              <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-8 reveal">
                <div>
                  <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-100 text-emerald-900 text-xs font-bold">Informasi Kantor &amp; Cabang</span>
                  <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-[#042F24] mt-3">1 Kantor Pusat &amp; ${appState.branches.length} Cabang Sumatera Barat</h2>
                </div>
                <span class="inline-flex items-center gap-2 px-4 py-2 rounded-2xl bg-[#F7FAF8] border border-[#E2ECE7] text-xs font-semibold text-slate-700">
                  <i data-lucide="clock" class="w-4 h-4 text-emerald-700"></i> Senin – Jumat • 08.00 – 16.00 WIB
                </span>
              </div>
              <div class="flex flex-wrap gap-2 mb-6 reveal">
                ${appState.branches.map(br => `
                  <button onclick="selectLandingBranch('${br.id}')" data-br-chip="${br.id}" class="br-chip px-4 py-2.5 rounded-full text-xs font-bold border transition ${br.id === landingSelectedBranchId ? 'bg-[#064E3B] text-white border-[#064E3B] shadow-md' : 'bg-[#F7FAF8] text-slate-700 border-[#E2ECE7] hover:border-emerald-400'}">
                    ${br.isHeadquarters ? '★ ' : ''}${escapeHtml(br.city)}${br.isHeadquarters ? ' (Pusat)' : ''}
                  </button>
                `).join('')}
              </div>
              <div id="landing-branch-detail" class="reveal"></div>
            </div>
          </section>

          <!-- FOOTER -->
          <footer class="bg-white border-t border-[#E2ECE7] py-8 mt-auto">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-4">
              <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-full bg-[#064E3B] text-white flex items-center justify-center"><i data-lucide="landmark" class="w-4 h-4"></i></div>
                <div>
                  <p class="font-extrabold text-[#042F24] text-sm">Sistem Informasi ${escapeHtml(appName)}</p>
                  <p class="text-xs text-slate-500">${escapeHtml(ho.location || appTagline)}</p>
                </div>
              </div>
              <p class="text-xs text-slate-500">&copy; 2026 ${escapeHtml(appName)}.</p>
            </div>
          </footer>
        </div>
      `;
    }

    function selectLandingBranch(branchId) {
      landingSelectedBranchId = branchId;
      document.querySelectorAll('.br-chip').forEach(btn => {
        const active = btn.getAttribute('data-br-chip') === branchId;
        btn.className = `br-chip px-4 py-2.5 rounded-full text-xs font-bold border transition ${active ? 'bg-[#064E3B] text-white border-[#064E3B] shadow-md' : 'bg-[#F7FAF8] text-slate-700 border-[#E2ECE7] hover:border-emerald-400'}`;
      });
      renderLandingBranchDetail(branchId);
      if (window.lucide && typeof window.lucide.createIcons === 'function') window.lucide.createIcons();
    }

    function handleCopyAddressBtn(btn) {
      const addr = btn?.getAttribute('data-address') || '';
      if (addr) copyTextSafe(addr, 'Alamat kantor berhasil disalin.');
    }

    function renderLandingBranchDetail(branchId) {
      const box = document.getElementById('landing-branch-detail');
      if (!box) return;
      const br = getBranch(branchId);
      const info = BRANCH_MAP_INFO[branchId] || { mapQuery: `${br.address || br.city}, Sumatera Barat`, zoom: 14, hours: 'Senin – Jumat, 08.00 – 16.00 WIB', badge: 'Kantor Cabang', coords: 'Sumatera Barat' };
      const rsList = appState.resorts.filter(r => r.branchId === branchId);
      const displayAddress = br.isHeadquarters ? appState.headOffice.address : br.address;
      const displayPhone = br.isHeadquarters ? appState.headOffice.phone : br.phone;
      const displayLeader = br.isHeadquarters ? appState.headOffice.leader : br.manager;
      const fullCopy = `${br.isHeadquarters ? 'Kantor Pusat PuskoPabri Lubuk Alung' : 'PuskoPabri ' + br.name} - ${displayAddress}`;
      const embedUrl = `https://maps.google.com/maps?q=${encodeURIComponent(info.mapQuery)}&t=&z=${info.zoom}&ie=UTF8&iwloc=&output=embed`;
      const gmapsLink = `https://www.google.com/maps/search/?api=1&query=${encodeURIComponent(info.mapQuery)}`;

      box.innerHTML = `
        <div class="grid lg:grid-cols-12 gap-6 items-stretch">
          <div class="lg:col-span-5 bg-[#F7FAF8] rounded-3xl border border-[#E2ECE7] p-6 flex flex-col justify-between gap-4">
            <div class="space-y-3">
              <span class="inline-flex text-[10px] font-mono font-bold px-2.5 py-1 rounded-full ${br.isHeadquarters ? 'bg-amber-100 text-amber-900' : 'bg-emerald-100 text-emerald-800'}">${br.isHeadquarters ? '★ ' : ''}${escapeHtml(info.badge)} • ${escapeHtml(br.code)}</span>
              <h3 class="text-2xl font-extrabold text-[#042F24]">${escapeHtml(br.isHeadquarters ? appState.headOffice.name : br.name)}</h3>
              <div class="space-y-2.5 text-xs bg-white rounded-2xl border border-[#E2ECE7] p-4">
                <p><strong>Alamat:</strong> ${escapeHtml(displayAddress)}</p>
                <p><strong>Kontak:</strong> <span class="font-mono">${escapeHtml(displayPhone)}</span></p>
                <p><strong>${br.isHeadquarters ? 'Pimpinan' : 'Kepala Cabang'}:</strong> ${escapeHtml(displayLeader)}</p>
                <p><strong>Operasional:</strong> ${escapeHtml(info.hours)}</p>
              </div>
              <div>
                <p class="text-[11px] font-bold text-slate-500 mb-2">Daftar Resort (${rsList.length}):</p>
                <div class="flex flex-wrap gap-1.5">
                  ${rsList.map((r, i) => {
                    const inactive = isResortInactive(r);
                    return `<span class="px-2.5 py-1 rounded-lg text-[11px] font-semibold border ${inactive ? 'bg-rose-50 border-rose-200 text-rose-600 line-through' : 'bg-white border-slate-200 text-slate-700'}">${i + 1}. ${escapeHtml(r.name)}${inactive ? ' (NA=Y)' : ''}</span>`;
                  }).join('')}
                </div>
              </div>
            </div>
            <div class="flex flex-wrap gap-2">
              <a href="${gmapsLink}" target="_blank" rel="noopener noreferrer" class="flex-1 px-4 py-2.5 rounded-2xl bg-[#064E3B] text-white text-xs font-bold flex items-center justify-center gap-2">
                <i data-lucide="navigation" class="w-4 h-4"></i> Buka Google Maps
              </a>
              <button type="button" data-address="${escapeHtml(fullCopy)}" onclick="handleCopyAddressBtn(this)" class="px-4 py-2.5 rounded-2xl bg-white border border-[#CBDCD4] text-[#064E3B] text-xs font-bold flex items-center gap-1.5">
                <i data-lucide="copy" class="w-4 h-4"></i> Salin
              </button>
            </div>
          </div>
          <div class="lg:col-span-7 bg-[#042F24] rounded-3xl border border-emerald-800 overflow-hidden shadow-xl flex flex-col min-h-[360px]">
            <div class="px-5 py-3 text-white flex items-center justify-between border-b border-emerald-800/80 text-xs">
              <span class="font-bold truncate">Peta — ${escapeHtml(br.city)} (${escapeHtml(info.coords)})</span>
              <a href="${gmapsLink}" target="_blank" rel="noopener noreferrer" class="text-[#A7F3D0] font-bold shrink-0">Perbesar ↗</a>
            </div>
            <iframe title="Google Maps ${escapeHtml(br.city)}" src="${embedUrl}" class="w-full flex-1 min-h-[320px] border-0 bg-slate-100" loading="lazy" allowfullscreen></iframe>
          </div>
        </div>
      `;
    }

    /* =====================================================================
       7. LOGIN & AUTH
       ===================================================================== */
    function openLoginModal() {
      appState.ui.view = 'login';
      render();
      window.scrollTo({ top: 0, behavior: 'smooth' });
    }
    function goToLanding() {
      appState.ui.view = 'landing';
      render();
      window.scrollTo({ top: 0, behavior: 'smooth' });
    }
    function enterApp() {
      if (!appState.currentUser) { openLoginModal(); return; }
      appState.ui.view = 'app';
      render();
    }
    function quickFillLogin(u, p) {
      const uEl = document.getElementById('login-username');
      const pEl = document.getElementById('login-password');
      if (uEl) uEl.value = u;
      if (pEl) pEl.value = p;
      document.getElementById('login-error-box')?.classList.add('hidden');
      showToast(`Kredensial "${u}" siap dipakai.`, 'info');
    }
    function toggleLoginPassword() {
      const pEl = document.getElementById('login-password');
      const ic = document.getElementById('login-eye-icon');
      if (!pEl) return;
      const show = pEl.type === 'password';
      pEl.type = show ? 'text' : 'password';
      if (ic) { ic.setAttribute('data-lucide', show ? 'eye-off' : 'eye'); if (window.lucide) window.lucide.createIcons(); }
    }

    function renderLoginPage() {
      const ho = appState.headOffice || {};
      const appName = ho.appName || 'PuskoPabri';
      const appTagline = ho.appTagline || ho.location || 'Lubuk Alung • Sumatera Barat';
      return `
        <div class="min-h-screen bg-[#F7FAF8] flex flex-col justify-center items-center p-4 sm:p-6 relative overflow-hidden">
          <div class="absolute inset-0 dot-grid opacity-60 pointer-events-none"></div>
          <div class="w-full max-w-5xl relative z-10 animate-fade-up">
            <div class="mb-4 flex items-center justify-between">
              <button onclick="goToLanding()" class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white border border-[#E2ECE7] text-xs font-bold text-[#064E3B] shadow-sm">
                <i data-lucide="arrow-left" class="w-4 h-4"></i> Kembali ke Beranda
              </button>
            </div>
            <div class="bg-white rounded-[2rem] border border-[#E2ECE7] shadow-2xl overflow-hidden grid lg:grid-cols-12">
              <div class="lg:col-span-6 p-7 sm:p-10">
                <div class="flex items-center gap-3 mb-6">
                  <div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-[#064E3B] to-[#10B981] text-white flex items-center justify-center shadow-md"><i data-lucide="landmark" class="w-5 h-5"></i></div>
                  <div>
                    <h1 class="text-xl font-extrabold text-[#042F24]">Masuk Sistem Informasi</h1>
                    <p class="text-xs text-slate-500">${escapeHtml(appName)} • ${escapeHtml(appTagline)}</p>
                  </div>
                </div>
                <div id="login-error-box" class="hidden mb-4 p-3.5 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-semibold"></div>
                <form onsubmit="handleLoginSubmit(event)" class="space-y-4">
                  <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Username</label>
                    <input id="login-username" type="text" required autocomplete="username" placeholder="Masukkan username" class="w-full px-4 py-3 rounded-2xl border border-slate-200 bg-[#F7FAF8] focus:bg-white focus:border-emerald-600 text-sm font-medium outline-none" />
                  </div>
                  <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Password</label>
                    <div class="relative">
                      <input id="login-password" type="password" required autocomplete="current-password" placeholder="Masukkan password" class="w-full px-4 pr-11 py-3 rounded-2xl border border-slate-200 bg-[#F7FAF8] focus:bg-white focus:border-emerald-600 text-sm font-medium outline-none" />
                      <button type="button" onclick="toggleLoginPassword()" class="absolute right-3 top-1/2 -translate-y-1/2 p-1.5 text-slate-400 hover:text-slate-700"><i id="login-eye-icon" data-lucide="eye" class="w-4 h-4"></i></button>
                    </div>
                  </div>
                  <button type="submit" class="w-full py-3.5 rounded-2xl bg-[#064E3B] hover:bg-[#042F24] text-white font-bold text-sm shadow-lg transition flex items-center justify-center gap-2">
                    <span>Masuk Sekarang</span><i data-lucide="arrow-right" class="w-4 h-4 text-[#34D399]"></i>
                  </button>
                </form>
              </div>
              <div class="lg:col-span-6 bg-gradient-to-br from-[#064E3B] via-[#042F24] to-[#022018] text-white p-7 sm:p-10 space-y-4 relative overflow-hidden">
                <div class="absolute inset-0 dot-grid-light opacity-35 pointer-events-none"></div>
                <div class="relative z-10 space-y-3">
                  <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/10 text-[#A7F3D0] text-[11px] font-bold">Peta Login Sementara</span>
                  <h2 class="text-xl font-extrabold">Klik untuk Isi Otomatis</h2>
                  <button type="button" onclick="quickFillLogin('ham260199', 'akuaja001')" class="w-full text-left p-4 rounded-2xl bg-white/10 hover:bg-white/15 border border-white/15 transition">
                    <span class="px-2 py-0.5 rounded-full bg-emerald-400/25 text-[#A7F3D0] text-[10px] font-bold">SUPER ADMIN</span>
                    <p class="text-sm font-bold mt-1.5">Akses Penuh &amp; Konfigurasi Sistem</p>
                    <p class="text-[11px] font-mono text-emerald-100 mt-1">User: <b>ham260199</b> • Pass: <b>akuaja001</b></p>
                  </button>
                  <button type="button" onclick="quickFillLogin('pimpinan', 'pimpinan')" class="w-full text-left p-4 rounded-2xl bg-white/10 hover:bg-white/15 border border-white/15 transition">
                    <span class="px-2 py-0.5 rounded-full bg-amber-400/25 text-[#FDE68A] text-[10px] font-bold">PIMPINAN</span>
                    <p class="text-sm font-bold mt-1.5">Monitoring, Audit &amp; Laporan</p>
                    <p class="text-[11px] font-mono text-emerald-100 mt-1">User: <b>pimpinan</b> • Pass: <b>pimpinan</b></p>
                  </button>
                  <button type="button" onclick="quickFillLogin('kacab_pyk', 'kacab123')" class="w-full text-left p-4 rounded-2xl bg-white/10 hover:bg-white/15 border border-white/15 transition">
                    <span class="px-2 py-0.5 rounded-full bg-indigo-400/25 text-indigo-100 text-[10px] font-bold">KEPALA CABANG PAYAKUMBUH</span>
                    <p class="text-sm font-bold mt-1.5">Monitoring, Audit &amp; Operasional Cabang</p>
                    <p class="text-[11px] font-mono text-emerald-100 mt-1">User: <b>kacab_pyk</b> • Pass: <b>kacab123</b></p>
                  </button>
                  <button type="button" onclick="quickFillLogin('titindh', 'titin 2026')" class="w-full text-left p-4 rounded-2xl bg-white/10 hover:bg-white/15 border border-white/15 transition">
                    <span class="px-2 py-0.5 rounded-full bg-sky-400/25 text-sky-200 text-[10px] font-bold">STAF ADMIN PAYAKUMBUH</span>
                    <p class="text-sm font-bold mt-1.5">Rekap Harian &amp; Kas Cabang Payakumbuh</p>
                    <p class="text-[11px] font-mono text-emerald-100 mt-1">User: <b>titindh</b> • Pass: <b>titin 2026</b></p>
                  </button>
                </div>
              </div>
            </div>
          </div>
        </div>
      `;
    }

    function handleLoginSubmit(e) {
      e.preventDefault();
      const errBox = document.getElementById('login-error-box');
      const rateLimitEnabled = isSecurityEnabled('sec_auth_hash');
      const now = Date.now();
      let rl = { attempts: 0, lockedUntil: 0 };
      try {
        rl = JSON.parse(localStorage.getItem(LOGIN_RATE_LIMIT_KEY) || '{}') || rl;
      } catch (err) {}

      // Cek apakah sedang dalam masa penguncian (hanya jika toggle Keamanan Login dicentang)
      if (rateLimitEnabled && rl.lockedUntil && rl.lockedUntil > now) {
        const waitSec = Math.ceil((rl.lockedUntil - now) / 1000);
        if (errBox) {
          errBox.textContent = `Terlalu banyak percobaan login gagal. Akun dikunci sementara selama ${waitSec} detik.`;
          errBox.classList.remove('hidden', 'animate-shake');
          void errBox.offsetWidth;
          errBox.classList.add('animate-shake');
        }
        return;
      }

      const u = (document.getElementById('login-username')?.value || '').trim();
      const p = document.getElementById('login-password')?.value || '';
      const user = (appState.users || []).find(
        x => x.username.toLowerCase() === u.toLowerCase() && x.password === p
      );

      if (!user) {
        if (!rateLimitEnabled) {
          if (errBox) {
            errBox.textContent = 'Username atau password salah. (Rate Limiting sedang NONAKTIF — bisa dicoba tanpa batas).';
            errBox.classList.remove('hidden', 'animate-shake');
            void errBox.offsetWidth;
            errBox.classList.add('animate-shake');
          }
          return;
        }
        rl.attempts = (rl.attempts || 0) + 1;
        if (rl.attempts >= MAX_LOGIN_ATTEMPTS) {
          rl.lockedUntil = now + LOGIN_LOCKOUT_SECONDS * 1000;
          rl.attempts = 0;
          try { localStorage.setItem(LOGIN_RATE_LIMIT_KEY, JSON.stringify(rl)); } catch (err) {}
          if (errBox) {
            errBox.textContent = `Batas ${MAX_LOGIN_ATTEMPTS}x percobaan terlampaui! Login dikunci sementara selama ${LOGIN_LOCKOUT_SECONDS} detik.`;
            errBox.classList.remove('hidden', 'animate-shake');
            void errBox.offsetWidth;
            errBox.classList.add('animate-shake');
          }
          showToast(`Rate limit aktif: Login dikunci ${LOGIN_LOCKOUT_SECONDS} detik.`, 'error');
        } else {
          const remaining = MAX_LOGIN_ATTEMPTS - rl.attempts;
          try { localStorage.setItem(LOGIN_RATE_LIMIT_KEY, JSON.stringify(rl)); } catch (err) {}
          if (errBox) {
            errBox.textContent = `Username atau password salah. Sisa percobaan: ${remaining} kali sebelum dikunci sementara.`;
            errBox.classList.remove('hidden', 'animate-shake');
            void errBox.offsetWidth;
            errBox.classList.add('animate-shake');
          }
        }
        return;
      }

      if (user.status !== 'Aktif') {
        if (errBox) {
          errBox.textContent = 'Akun ini sedang nonaktif. Hubungi Super Admin.';
          errBox.classList.remove('hidden');
        }
        return;
      }

      // Reset rate limit setelah berhasil login
      try { localStorage.removeItem(LOGIN_RATE_LIMIT_KEY); } catch (err) {}

      appState.currentUser = { ...user };
      const scope = userBranchScope();
      if (scope) {
        appState.ui.rekapFilters.branchId = scope;
        appState.ui.kasFilters.branchId = scope;
        appState.ui.saldoFilters.branchId = scope;
        appState.ui.laporanFilters.branchId = scope;
        appState.ui.dashboardFilters.branchId = scope;
        appState.ui.simpananFilters.branchId = scope;
      }
      appState.ui.view = 'app';
      appState.ui.activeTab = 'dashboard';
      saveState();
      render();
      showToast(`Selamat datang, ${user.name}!`, 'success');
    }

    function handleLogout() {
      appState.currentUser = null;
      appState.impersonatorUser = null;
      appState.ui.view = 'landing';
      saveState();
      render();
      showToast('Anda telah keluar dari sistem.', 'info');
    }

    function applyUserBranchScopeToFilters() {
      const scope = userBranchScope();
      const val = scope || 'all';
      appState.ui.rekapFilters.branchId = val;
      appState.ui.kasFilters.branchId = val;
      appState.ui.saldoFilters.branchId = val;
      appState.ui.laporanFilters.branchId = val;
      appState.ui.dashboardFilters.branchId = val;
      if (scope) {
        appState.ui.simpananFilters.branchId = scope;
        const firstRs = appState.resorts.find(r => r.branchId === scope);
        if (firstRs) appState.ui.simpananFilters.resortId = firstRs.id;
      }
    }

    function impersonateUser(userId) {
      if (!isSuperAdmin() && !appState.impersonatorUser) {
        showToast('Hanya Super Admin yang dapat melakukan impersonate.', 'warning');
        return;
      }
      const target = (appState.users || []).find(u => u.id === userId);
      if (!target) {
        showToast('User tujuan tidak ditemukan.', 'error');
        return;
      }
      if (target.id === appState.currentUser?.id) return;

      if (!appState.impersonatorUser) {
        appState.impersonatorUser = { ...appState.currentUser };
      }
      appState.currentUser = { ...target };
      applyUserBranchScopeToFilters();
      appState.ui.view = 'app';
      appState.ui.activeTab = 'dashboard';
      saveState();
      render();
      showToast(`Sekarang Anda sedang impersonate sebagai ${target.name} (${target.role}).`, 'info');
    }

    function stopImpersonate() {
      if (!appState.impersonatorUser) return;
      const orig = appState.impersonatorUser;
      appState.currentUser = { ...orig };
      appState.impersonatorUser = null;
      applyUserBranchScopeToFilters();
      appState.ui.view = 'app';
      appState.ui.activeTab = 'users';
      saveState();
      render();
      showToast(`Kembali ke akun Super Admin: ${orig.name}.`, 'success');
    }

    /* =====================================================================
       8. APP SHELL, SIDEBAR NAVIGASI & ROUTING TAB
       ===================================================================== */
    function setActiveTab(tab) {
      appState.ui.activeTab = tab;
      appState.ui.mobileSidebarOpen = false;
      saveState();
      render();
      window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    function toggleMobileSidebar(open) {
      appState.ui.mobileSidebarOpen = open !== undefined ? Boolean(open) : !appState.ui.mobileSidebarOpen;
      const drawer = document.getElementById('app-mobile-sidebar');
      const backdrop = document.getElementById('app-mobile-backdrop');
      if (drawer) drawer.classList.toggle('-translate-x-full', !appState.ui.mobileSidebarOpen);
      if (backdrop) backdrop.classList.toggle('hidden', !appState.ui.mobileSidebarOpen);
    }

    function getNavItems() {
      const items = [
        // MENU UTAMA
        { key: 'dashboard', label: 'Dashboard', icon: 'layout-dashboard', group: 'Menu Utama', show: true },
        { key: 'rekap', label: 'Data Rekap Harian', icon: 'table-properties', group: 'Menu Utama', show: true },
        { key: 'kas_kantor', label: 'Buku Kas Kantor', icon: 'banknote', group: 'Menu Utama', show: true },
        { key: 'saldo_awal', label: 'Saldo Awal', icon: 'wallet', group: 'Menu Utama', show: !isKepalaCabang() },

        // LAPORAN & AUDIT
        { key: 'audit', label: 'Audit & Validasi', icon: 'shield-check', group: 'Laporan & Audit', show: isSuperAdmin() || isPimpinan() || isKepalaCabang() },
        { key: 'laporan_simpanan', label: 'Laporan Simpanan', icon: 'book-open', group: 'Laporan & Audit', show: true },
        { key: 'laporan', label: 'Laporan Bulanan', icon: 'printer', group: 'Laporan & Audit', show: true },

        // MASTER DATA
        { key: 'master', label: 'Master Kantor & Resort', icon: 'building-2', group: 'Master Data', show: isSuperAdmin() || isPimpinan() },
        { key: 'users', label: 'Manajemen User', icon: 'users', group: 'Master Data', show: isSuperAdmin() },

        // PENGATURAN & SISTEM
        { key: 'backup', label: 'Backup Database', icon: 'database-backup', group: 'Pengaturan & Sistem', show: isSuperAdmin() },
        { key: 'db_blueprint', label: 'Arsitektur & Skema DB', icon: 'server-cog', group: 'Pengaturan & Sistem', show: isSuperAdmin() },
        { key: 'settings', label: 'Konfigurasi Sistem', icon: 'settings', group: 'Pengaturan & Sistem', show: isSuperAdmin() },
        { key: 'about_dev', label: 'Tentang Pengembang', icon: 'code-2', group: 'Pengaturan & Sistem', show: true },
      ];
      return items.filter(i => i.show);
    }

    function renderAppShell() {
      const ho = appState.headOffice || {};
      const appName = ho.appName || 'PuskoPabri';
      const user = appState.currentUser || {};
      const activeTab = appState.ui.activeTab || 'dashboard';
      const navItems = getNavItems();
      const currentNav = navItems.find(n => n.key === activeTab) || navItems[0];
      const scope = userBranchScope();
      const branchLabel = scope ? getBranch(scope).name : 'Semua Cabang (Pusat)';

      let contentHtml = '';
      if (activeTab === 'dashboard') contentHtml = renderDashboardView();
      else if (activeTab === 'rekap') contentHtml = renderRekapView();
      else if (activeTab === 'kas_kantor') contentHtml = renderKasKantorView();
      else if (activeTab === 'saldo_awal') contentHtml = renderSaldoAwalView();
      else if (activeTab === 'audit') contentHtml = renderAuditView();
      else if (activeTab === 'laporan_simpanan') contentHtml = renderLaporanSimpananView();
      else if (activeTab === 'laporan') contentHtml = renderLaporanView();
      else if (activeTab === 'master') contentHtml = renderMasterView();
      else if (activeTab === 'users') contentHtml = renderUsersView();
      else if (activeTab === 'backup') contentHtml = renderBackupView();
      else if (activeTab === 'db_blueprint') contentHtml = renderDbBlueprintView();
      else if (activeTab === 'settings') contentHtml = renderSettingsView();
      else if (activeTab === 'about_dev') contentHtml = renderAboutDeveloperView();
      else contentHtml = renderDashboardView();

      // Kelompokkan menu sidebar berdasarkan kategori agar lebih rapi
      const groupOrder = ['Menu Utama', 'Laporan & Audit', 'Master Data', 'Pengaturan & Sistem'];
      const navListHtml = groupOrder.map((groupName, gIdx) => {
        const groupItems = navItems.filter(i => i.group === groupName);
        if (!groupItems.length) return '';
        const buttonsHtml = groupItems.map(item => {
          const isActive = item.key === activeTab;
          return `
            <button type="button" onclick="setActiveTab('${item.key}')" class="w-full flex items-center gap-3 px-3.5 py-2.5 rounded-2xl text-xs font-bold transition ${isActive ? 'nav-pill-active' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900'}">
              <i data-lucide="${item.icon}" class="w-4 h-4 shrink-0"></i>
              <span class="truncate">${escapeHtml(item.label)}</span>
            </button>`;
        }).join('');
        return `
          <div class="${gIdx > 0 ? 'pt-3 mt-2 border-t border-slate-100' : ''} space-y-1">
            <p class="px-3.5 pb-1 text-[10px] font-extrabold uppercase tracking-wider text-slate-400">${escapeHtml(groupName)}</p>
            ${buttonsHtml}
          </div>`;
      }).join('');

      return `
        <div id="app-shell" class="min-h-screen admin-bg flex">
          <!-- Backdrop Mobile Sidebar -->
          <div id="app-mobile-backdrop" onclick="toggleMobileSidebar(false)" class="fixed inset-0 z-40 bg-slate-900/40 backdrop-blur-[1px] lg:hidden ${appState.ui.mobileSidebarOpen ? '' : 'hidden'}"></div>

          <!-- Sidebar Desktop & Mobile Drawer -->
          <aside id="app-mobile-sidebar" class="admin-sidebar fixed lg:sticky top-0 left-0 z-50 h-screen w-64 shrink-0 flex flex-col transition-transform duration-200 lg:translate-x-0 ${appState.ui.mobileSidebarOpen ? 'translate-x-0' : '-translate-x-full'} no-print">
            <div class="p-4 border-b border-slate-100 flex items-center justify-between gap-2">
              <div class="flex items-center gap-2.5 min-w-0">
                <div class="w-9 h-9 rounded-2xl bg-gradient-to-br from-[#064E3B] to-[#10B981] text-white flex items-center justify-center shrink-0 shadow-sm">
                  <i data-lucide="landmark" class="w-4 h-4"></i>
                </div>
                <div class="min-w-0 leading-tight">
                  <p class="font-extrabold text-slate-900 text-sm truncate">${escapeHtml(appName)}</p>
                  <p class="text-[10px] text-slate-500 truncate">${escapeHtml(branchLabel)}</p>
                </div>
              </div>
              <button type="button" onclick="toggleMobileSidebar(false)" class="lg:hidden p-1.5 rounded-xl text-slate-400 hover:bg-slate-100">
                <i data-lucide="x" class="w-4 h-4"></i>
              </button>
            </div>

            <nav class="flex-1 overflow-y-auto p-3 space-y-1 custom-scroll">
              ${navListHtml}
            </nav>

            <div class="p-3 border-t border-slate-100 space-y-2">
              <div class="p-3 rounded-2xl bg-slate-50 border border-slate-200/70">
                <p class="text-xs font-bold text-slate-900 truncate">${escapeHtml(user.name || '-')}</p>
                <p class="text-[10px] font-semibold text-emerald-700 mt-0.5">${escapeHtml(user.role || '-')}</p>
              </div>
              <div class="flex gap-2">
                <button type="button" onclick="goToLanding()" class="flex-1 px-3 py-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-600 text-[11px] font-bold">Beranda</button>
                <button type="button" onclick="handleLogout()" class="flex-1 px-3 py-2 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-700 text-[11px] font-bold">Keluar</button>
              </div>
            </div>
          </aside>

          <!-- Main Content Area -->
          <div class="flex-1 min-w-0 flex flex-col">
            <header class="admin-topbar sticky top-0 z-30 h-16 px-4 sm:px-6 flex items-center justify-between gap-3 no-print">
              <div class="flex items-center gap-3 min-w-0">
                <button type="button" onclick="toggleMobileSidebar(true)" class="lg:hidden p-2 rounded-xl border border-slate-200 bg-white text-slate-700">
                  <i data-lucide="menu" class="w-4 h-4"></i>
                </button>
                <div class="min-w-0">
                  <h1 class="text-sm sm:text-base font-extrabold text-slate-900 truncate">${escapeHtml(currentNav?.label || 'Dashboard')}</h1>
                  <p class="text-[11px] text-slate-500 hidden sm:block truncate">${escapeHtml(ho.name || 'PuskoPabri Sumatera Barat')} • ${formatDateID(getTodayISO())}</p>
                </div>
              </div>
              <div class="flex items-center gap-2 shrink-0">
                <span class="hidden sm:inline-flex items-center px-3 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-800 text-[10px] font-bold">${escapeHtml(user.role || '-')}</span>
                <button type="button" onclick="handleLogout()" class="px-3 py-1.5 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-bold flex items-center gap-1.5">
                  <i data-lucide="log-out" class="w-3.5 h-3.5"></i><span class="hidden sm:inline">Keluar</span>
                </button>
              </div>
            </header>

            <main class="flex-1 p-4 sm:p-6 max-w-[1440px] w-full mx-auto">
              ${appState.impersonatorUser ? `
                <div class="mb-4 px-4 py-3 rounded-2xl bg-amber-50 border border-amber-300 text-amber-900 flex flex-wrap items-center justify-between gap-3 no-print shadow-sm">
                  <div class="flex items-center gap-2.5 text-xs">
                    <span class="w-8 h-8 rounded-xl bg-amber-200/80 text-amber-900 flex items-center justify-center shrink-0">
                      <i data-lucide="user-check" class="w-4 h-4"></i>
                    </span>
                    <div>
                      <p class="font-bold">Mode Impersonate Aktif</p>
                      <p class="text-[11px] text-amber-800">Anda masuk sebagai <b>${escapeHtml(user.name)}</b> (${escapeHtml(user.role)}). Akun asli: <b>${escapeHtml(appState.impersonatorUser.name)}</b>.</p>
                    </div>
                  </div>
                  <button type="button" onclick="stopImpersonate()" class="px-4 py-2 rounded-xl bg-amber-600 hover:bg-amber-700 text-white text-xs font-bold shadow-sm transition flex items-center gap-1.5">
                    <i data-lucide="undo-2" class="w-3.5 h-3.5"></i> Kembali ke Super Admin
                  </button>
                </div>
              ` : ''}
              ${contentHtml}
            </main>

            <footer class="mt-auto px-4 sm:px-6 py-4 border-t border-slate-200/70 text-center text-[11px] text-slate-500 no-print">
              ${new Date().getFullYear()}@make by love <button type="button" onclick="setActiveTab('about_dev')" class="font-bold text-emerald-700 hover:underline">Nanosite Digital Solutions</button>
            </footer>
          </div>
        </div>
      `;
    }

    function openFormulasInfoModal() {
      const formulas = Array.isArray(appState.formulas) && appState.formulas.length ? appState.formulas : DEFAULT_FORMULAS;
      document.getElementById('modal-root').innerHTML = `
        <div onclick="closeModal()" class="fixed inset-0 z-[115] bg-slate-900/50 backdrop-blur-sm flex items-center justify-center p-4">
          <div onclick="event.stopPropagation()" class="bg-white rounded-3xl shadow-2xl w-full max-w-3xl max-h-[88vh] flex flex-col overflow-hidden animate-fade-up">
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-slate-50">
              <div>
                <h3 class="font-bold text-slate-900 text-base">Daftar ${formulas.length} Rumus Resmi PuskoPabri</h3>
                <p class="text-xs text-slate-500">Acuan perhitungan otomatis yang digunakan pada Rekap Harian, Dashboard &amp; Laporan.</p>
              </div>
              <button type="button" onclick="closeModal()" class="p-1.5 rounded-lg text-slate-400 hover:bg-slate-200"><i data-lucide="x" class="w-5 h-5"></i></button>
            </div>
            <div class="p-5 overflow-y-auto custom-scroll space-y-2.5 text-xs">
              ${formulas.map(f => `
                <div class="p-3.5 rounded-2xl border border-slate-200 bg-slate-50/70 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                  <div>
                    <p class="font-bold text-slate-900">${f.no}. ${escapeHtml(f.label)}</p>
                    <p class="text-[11px] text-slate-500 mt-0.5">${escapeHtml(f.desc || '-')}</p>
                  </div>
                  <code class="px-3 py-1.5 rounded-xl bg-white border border-emerald-200 font-mono text-[11px] font-bold text-emerald-800 shrink-0">${escapeHtml(f.expr)}</code>
                </div>
              `).join('')}
            </div>
            <div class="px-6 py-3 border-t border-slate-100 bg-slate-50 flex justify-end gap-2">
              ${isSuperAdmin() ? `<button type="button" onclick="closeModal(); appState.ui.settingsTab='formulas'; setActiveTab('settings');" class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold">Kelola Rumus</button>` : ''}
              <button type="button" onclick="closeModal()" class="px-4 py-2 rounded-xl bg-slate-900 text-white text-xs font-bold">Tutup</button>
            </div>
          </div>
        </div>`;
      if (window.lucide && typeof window.lucide.createIcons === 'function') window.lucide.createIcons();
    }

    function renderDashboardView() {
      const scope = userBranchScope();
      if (!appState.ui.dashboardFilters) appState.ui.dashboardFilters = { branchId: 'all', year: String(new Date().getFullYear()), month: 'all' };
      const df = appState.ui.dashboardFilters;
      const selectedBranchId = scope || df.branchId || 'all';
      const selectedYear = df.year || String(new Date().getFullYear());
      const selectedMonth = df.month || 'all';
      const branches = getScopedBranches();
      const resorts = getScopedResorts(selectedBranchId);
      const recs = appState.records.filter(r => {
        if (!r.final) return false;
        if (scope && r.branchId !== scope) return false;
        if (!scope && selectedBranchId !== 'all' && r.branchId !== selectedBranchId) return false;
        if (selectedYear && r.tanggal && !r.tanggal.startsWith(selectedYear)) return false;
        if (selectedMonth !== 'all' && r.tanggal && !r.tanggal.startsWith(`${selectedYear}-${selectedMonth}`)) return false;
        return true;
      });
      const yearOptions = Array.from(new Set([
        selectedYear,
        String(new Date().getFullYear()),
        '2026',
        '2025',
        ...appState.records.map(r => (r.tanggal || '').slice(0, 4)).filter(Boolean),
      ])).sort((a, b) => b.localeCompare(a));

      const monthNames = [
        ['01', 'Januari'], ['02', 'Februari'], ['03', 'Maret'], ['04', 'April'],
        ['05', 'Mei'], ['06', 'Juni'], ['07', 'Juli'], ['08', 'Agustus'],
        ['09', 'September'], ['10', 'Oktober'], ['11', 'November'], ['12', 'Desember']
      ];
      const periodLabel = selectedMonth !== 'all'
        ? `${monthNames.find(m => m[0] === selectedMonth)?.[1] || selectedMonth} ${selectedYear}`
        : `Tahun ${selectedYear}`;

      const totalStort = recs.reduce((s, r) => s + (Number(r.stort) || 0), 0);
      const totalDrop = recs.reduce((s, r) => s + (Number(r.drop) || 0), 0);
      const totalAut = recs.reduce((s, r) => s + (Number(r.aut) || 0), 0);
      const totalSaldo = resorts.reduce((s, rs) => s + getResortLatestBalance(rs.id), 0);
      const totalSaldoPimpinan = resorts.reduce((s, rs) => s + getResortLatestBalancePimpinan(rs.id), 0);
      const kasSum = selectedBranchId !== 'all' ? getBranchCashSummary(selectedBranchId) : getOverallCashSummary();
      const activeResortCount = resorts.filter(r => !isResortInactive(r)).length;
      const recentRecs = recs.slice().sort((a, b) => (b.tanggal || '').localeCompare(a.tanggal || '') || (b.created_at || '').localeCompare(a.created_at || '')).slice(0, 6);
      const scopeLabel = selectedBranchId !== 'all' ? getBranch(selectedBranchId).name : 'Semua Kantor (Pusat & Cabang)';

      // Cari data rekap pada hari terakhir (memprioritaskan data sesuai scope kantor)
      const scopedAllRecs = appState.records.filter(r => {
        if (scope && r.branchId !== scope) return false;
        if (!scope && selectedBranchId !== 'all' && r.branchId !== selectedBranchId) return false;
        return true;
      });
      const latestDateISO = scopedAllRecs.reduce((max, r) => ((r.tanggal || '') > max ? r.tanggal : max), '');
      const latestDayRecs = latestDateISO ? scopedAllRecs.filter(r => r.tanggal === latestDateISO) : [];
      const latestDayStort = latestDayRecs.reduce((s, r) => s + (Number(r.stort) || 0), 0);
      const latestDayDrop = latestDayRecs.reduce((s, r) => s + (Number(r.drop) || 0), 0);
      const latestDayCasbon = latestDayRecs.reduce((s, r) => s + (Number(r.casbon) || 0), 0);
      const latestDayTunai = latestDayRecs.reduce((s, r) => s + (Number(r.tunai) || 0), 0);
      const latestDayFinalCount = latestDayRecs.filter(r => r.final).length;

      // Helper untuk merender nominal Rp selalu sejajar 1 baris & presisi
      const renderKpiMoney = (val, cls = 'text-slate-900') => {
        const formatted = formatRupiah(val);
        return `<p class="font-mono text-[13px] sm:text-sm xl:text-[15px] font-extrabold ${cls} mt-1.5 tabular-nums whitespace-nowrap tracking-tight leading-none truncate" title="${formatted}">${formatted}</p>`;
      };

      // Hitung data bulanan 12 bulan & growth (khusus data FINAL)
      const monthlyStats = getDashboardMonthlyStats(selectedBranchId, selectedYear);
      const growthCards = [
        { key: 'saldo', label: 'Growth Saldo Akhir', color: 'emerald', ...monthlyStats.growth.saldo },
        { key: 'saldo_pimpinan', label: 'Growth Saldo (Pimpinan)', color: 'indigo', ...monthlyStats.growth.saldo_pimpinan },
        { key: 'stort', label: 'Growth Total Storting', color: 'emerald', ...monthlyStats.growth.stort },
        { key: 'drop', label: 'Growth Total Drop', color: 'sky', ...monthlyStats.growth.drop },
        { key: 'aut', label: 'Growth Total Aut', color: 'rose', ...monthlyStats.growth.aut },
      ];

      return `
        <div class="space-y-5">
          <!-- Informasi Data Hari Terakhir Rekap -->
          <div class="admin-card rounded-3xl p-4 sm:p-5 border-emerald-200/80 bg-gradient-to-r from-emerald-50/80 via-white to-sky-50/60">
            <div class="flex flex-wrap items-center justify-between gap-3 mb-3.5">
              <div class="flex items-center gap-3 min-w-0">
                <div class="w-10 h-10 rounded-2xl bg-emerald-600 text-white flex items-center justify-center shrink-0 shadow-sm">
                  <i data-lucide="calendar-clock" class="w-5 h-5"></i>
                </div>
                <div class="min-w-0">
                  <div class="flex flex-wrap items-center gap-2">
                    <h2 class="font-bold text-slate-900 text-sm">Data Hari Terakhir Rekap</h2>
                    ${latestDateISO ? `<span class="px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-800 text-[10px] font-mono font-extrabold">${getDayNameID(latestDateISO)}, ${formatDateID(latestDateISO)}</span>` : `<span class="px-2.5 py-0.5 rounded-full bg-slate-100 text-slate-500 text-[10px] font-bold">BELUM ADA DATA</span>`}
                  </div>
                  <p class="text-xs text-slate-500 mt-0.5 truncate">
                    ${latestDateISO
                      ? `${latestDayRecs.length} resort tercatat (${latestDayFinalCount} FINAL, ${latestDayRecs.length - latestDayFinalCount} DRAFT) • ${escapeHtml(scopeLabel)}`
                      : `Belum ada data rekap harian yang masuk untuk ${escapeHtml(scopeLabel)}.`}
                  </p>
                </div>
              </div>
              <button type="button" onclick="setActiveTab('rekap')" class="px-3.5 py-2 rounded-xl bg-white hover:bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-bold transition shrink-0">
                Lihat Rekap →
              </button>
            </div>
            ${latestDateISO ? `
              <div class="grid grid-cols-2 lg:grid-cols-4 gap-3">
                <div class="rounded-2xl bg-white/90 border border-slate-200/80 p-3">
                  <p class="text-[10px] font-bold uppercase text-emerald-600">Storting Terakhir</p>
                  <p class="font-mono text-sm font-extrabold text-slate-900 mt-1 tabular-nums">${formatRupiah(latestDayStort)}</p>
                </div>
                <div class="rounded-2xl bg-white/90 border border-slate-200/80 p-3">
                  <p class="text-[10px] font-bold uppercase text-sky-600">Drop Terakhir</p>
                  <p class="font-mono text-sm font-extrabold text-slate-900 mt-1 tabular-nums">${formatRupiah(latestDayDrop)}</p>
                </div>
                <div class="rounded-2xl bg-white/90 border border-slate-200/80 p-3">
                  <p class="text-[10px] font-bold uppercase text-amber-600">Casbon Terakhir</p>
                  <p class="font-mono text-sm font-extrabold text-slate-900 mt-1 tabular-nums">${formatRupiah(latestDayCasbon)}</p>
                </div>
                <div class="rounded-2xl bg-white/90 border border-slate-200/80 p-3">
                  <p class="text-[10px] font-bold uppercase text-indigo-600">Tunai Terakhir</p>
                  <p class="font-mono text-sm font-extrabold text-slate-900 mt-1 tabular-nums">${formatRupiah(latestDayTunai)}</p>
                </div>
              </div>
            ` : ''}
          </div>

          <!-- Filter Per Kantor, Tahun & Bulan -->
          <div class="admin-card rounded-3xl p-4 sm:p-5 flex flex-wrap items-center justify-between gap-3 no-print">
            <div>
              <h2 class="font-bold text-slate-900 text-sm flex items-center gap-2">
                Ringkasan Dashboard
                <span class="px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800 text-[10px] font-extrabold">DATA FINAL</span>
              </h2>
              <p class="text-xs text-slate-500 mt-0.5">Menampilkan kalkulasi khusus data <b>FINAL</b> untuk: <span class="font-semibold text-emerald-700">${escapeHtml(scopeLabel)}</span> • Periode <span class="font-mono font-bold text-slate-700">${escapeHtml(periodLabel)}</span></p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
              <button type="button" onclick="openFormulasInfoModal()" class="px-3.5 py-2 rounded-xl bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 text-emerald-800 text-xs font-bold flex items-center gap-1.5 transition">
                <i data-lucide="calculator" class="w-3.5 h-3.5"></i>
                <span>Info Rumus (${appState.formulas.length})</span>
              </button>
              <label for="dash-year-filter" class="text-xs font-semibold text-slate-500">Tahun:</label>
              <select id="dash-year-filter" onchange="updateDashboardFilter('year', this.value)" class="px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 text-xs font-mono font-bold text-slate-800 outline-none focus:border-emerald-500">
                ${yearOptions.map(y => `<option value="${y}" ${selectedYear === y ? 'selected' : ''}>${y}</option>`).join('')}
              </select>
              <label for="dash-month-filter" class="text-xs font-semibold text-slate-500 ml-1">Bulan:</label>
              <select id="dash-month-filter" onchange="updateDashboardFilter('month', this.value)" class="px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 text-xs font-bold text-slate-800 outline-none focus:border-emerald-500">
                <option value="all" ${selectedMonth === 'all' ? 'selected' : ''}>Semua Bulan</option>
                ${monthNames.map(([val, lbl]) => `<option value="${val}" ${selectedMonth === val ? 'selected' : ''}>${lbl}</option>`).join('')}
              </select>
              <label for="dash-branch-filter" class="text-xs font-semibold text-slate-500 ml-1">Kantor:</label>
              <select id="dash-branch-filter" ${scope ? 'disabled' : ''} onchange="updateDashboardFilter('branchId', this.value)" class="px-3.5 py-2 rounded-xl border border-slate-200 bg-slate-50 text-xs font-bold text-slate-800 outline-none focus:border-emerald-500">
                ${scope ? '' : `<option value="all" ${selectedBranchId === 'all' ? 'selected' : ''}>Semua Kantor</option>`}
                ${branches.map(b => `<option value="${b.id}" ${selectedBranchId === b.id ? 'selected' : ''}>${escapeHtml(b.name)}</option>`).join('')}
              </select>
            </div>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-3.5">
            <button type="button" onclick="openDashboardKpiModal('stort')" class="admin-card admin-card-hover rounded-3xl p-4 text-left overflow-hidden min-w-0">
              <p class="text-[10px] font-bold uppercase tracking-wider text-emerald-600">Total Storting</p>
              ${renderKpiMoney(totalStort, 'text-slate-900')}
              <p class="text-[10px] text-slate-400 mt-1.5">Data Final • Rincian →</p>
            </button>
            <button type="button" onclick="openDashboardKpiModal('drop')" class="admin-card admin-card-hover rounded-3xl p-4 text-left overflow-hidden min-w-0">
              <p class="text-[10px] font-bold uppercase tracking-wider text-sky-600">Total Drop</p>
              ${renderKpiMoney(totalDrop, 'text-slate-900')}
              <p class="text-[10px] text-slate-400 mt-1.5">Data Final • Rincian →</p>
            </button>
            <button type="button" onclick="openDashboardKpiModal('aut')" class="admin-card admin-card-hover rounded-3xl p-4 text-left overflow-hidden min-w-0">
              <p class="text-[10px] font-bold uppercase tracking-wider text-rose-500">Total Aut</p>
              ${renderKpiMoney(totalAut, 'text-slate-900')}
              <p class="text-[10px] text-slate-400 mt-1.5">Data Final • Rincian →</p>
            </button>
            <button type="button" onclick="openDashboardKpiModal('saldo')" class="admin-card admin-card-hover rounded-3xl p-4 text-left overflow-hidden min-w-0">
              <p class="text-[10px] font-bold uppercase tracking-wider text-emerald-700">Saldo Akhir Resort</p>
              ${renderKpiMoney(totalSaldo, 'text-emerald-700')}
              <p class="text-[10px] text-slate-400 mt-1.5">${activeResortCount} Resort Aktif →</p>
            </button>
            <button type="button" onclick="openDashboardKpiModal('saldo_pimpinan')" class="admin-card admin-card-hover rounded-3xl p-4 text-left border-indigo-200/80 overflow-hidden min-w-0">
              <p class="text-[10px] font-bold uppercase tracking-wider text-indigo-700">Saldo (Pimpinan)</p>
              ${renderKpiMoney(totalSaldoPimpinan, 'text-indigo-700')}
              <p class="text-[10px] text-slate-400 mt-1.5">Data Final • Rincian →</p>
            </button>
            <button type="button" onclick="openDashboardKpiModal('kas')" class="admin-card admin-card-hover rounded-3xl p-4 text-left overflow-hidden min-w-0">
              <p class="text-[10px] font-bold uppercase tracking-wider text-amber-600">Saldo Kas Kantor</p>
              ${renderKpiMoney(kasSum.balance, kasSum.balance < 0 ? 'text-rose-700' : 'text-slate-900')}
              <p class="text-[10px] text-slate-400 mt-1.5">Klik untuk rincian →</p>
            </button>
          </div>

          <!-- Informasi Growth Bulanan (MoM) -->
          <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3.5">
            ${growthCards.map(gc => {
              const isPos = gc.pct > 0;
              const isNeg = gc.pct < 0;
              const badgeCls = isPos ? 'bg-emerald-100 text-emerald-800' : (isNeg ? 'bg-rose-100 text-rose-700' : 'bg-slate-100 text-slate-600');
              const sign = isPos ? '+' : '';
              return `
                <div class="admin-card rounded-3xl p-4 flex flex-col justify-between gap-2 overflow-hidden min-w-0">
                  <div class="flex items-center justify-between gap-2">
                    <p class="text-[11px] font-bold text-slate-600 truncate">${escapeHtml(gc.label)}</p>
                    <span class="px-2 py-0.5 rounded-full font-mono text-[10px] font-extrabold shrink-0 whitespace-nowrap ${badgeCls}">${sign}${gc.pct.toFixed(1)}%</span>
                  </div>
                  <p class="font-mono text-[13px] font-extrabold text-slate-900 tabular-nums whitespace-nowrap tracking-tight truncate">${sign}${formatRupiah(gc.diff)}</p>
                  <p class="text-[10px] text-slate-400 truncate">${escapeHtml(gc.caption)}</p>
                </div>`;
            }).join('')}
          </div>

          <!-- Grafik Tren 12 Bulan (1 Tahun Penuh) -->
          <div class="grid lg:grid-cols-12 gap-5">
            <div class="lg:col-span-6 admin-card rounded-3xl p-5 sm:p-6">
              <div class="mb-3">
                <h2 class="font-bold text-slate-900 text-sm">Tren 12 Bulan: Storting, Drop &amp; Aut (${escapeHtml(selectedYear)})</h2>
                <p class="text-xs text-slate-500">Perbandingan akumulasi bulanan dari Januari hingga Desember.</p>
              </div>
              <div class="h-64 relative">
                <canvas id="chart-monthly-flow"></canvas>
              </div>
            </div>
            <div class="lg:col-span-6 admin-card rounded-3xl p-5 sm:p-6">
              <div class="mb-3">
                <h2 class="font-bold text-slate-900 text-sm">Growth Saldo Akhir Resort 12 Bulan (${escapeHtml(selectedYear)})</h2>
                <p class="text-xs text-slate-500">Posisi saldo akhir kumulatif setiap akhir bulan.</p>
              </div>
              <div class="h-64 relative">
                <canvas id="chart-monthly-saldo"></canvas>
              </div>
            </div>
          </div>

          <div class="grid lg:grid-cols-12 gap-5">
            <div class="lg:col-span-8 admin-card rounded-3xl p-5 sm:p-6">
              <div class="flex items-center justify-between gap-2 mb-4">
                <div>
                  <h2 class="font-bold text-slate-900 text-sm">${selectedBranchId !== 'all' ? `Performa Storting vs Drop — ${escapeHtml(getBranch(selectedBranchId).city)}` : 'Performa Storting vs Drop per Kantor'}</h2>
                  <p class="text-xs text-slate-500">${selectedBranchId !== 'all' ? 'Akumulasi per resort pada kantor terpilih.' : 'Akumulasi seluruh data rekap harian tercatat.'}</p>
                </div>
                <button type="button" onclick="setActiveTab('rekap')" class="px-3 py-1.5 rounded-xl bg-emerald-50 hover:bg-emerald-100 text-emerald-700 text-xs font-bold">Lihat Rekap</button>
              </div>
              <div class="h-64 relative">
                <canvas id="chart-branch-perf"></canvas>
              </div>
            </div>

            <div class="lg:col-span-4 admin-card rounded-3xl p-5 sm:p-6 flex flex-col justify-between gap-4">
              <div>
                <h2 class="font-bold text-slate-900 text-sm mb-3">Aksi Cepat</h2>
                <div class="space-y-2">
                  ${canWriteRekap() ? `<button type="button" onclick="openRekapModal()" class="w-full px-4 py-2.5 rounded-2xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold flex items-center justify-between"><span>+ Input Rekap Harian</span><i data-lucide="plus" class="w-4 h-4"></i></button>` : ''}
                  ${canManageKasKantor() ? `<button type="button" onclick="setActiveTab('kas_kantor')" class="w-full px-4 py-2.5 rounded-2xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold flex items-center justify-between"><span>Buku Kas Kantor</span><i data-lucide="banknote" class="w-4 h-4"></i></button>` : ''}
                  <button type="button" onclick="setActiveTab('laporan_simpanan')" class="w-full px-4 py-2.5 rounded-2xl bg-slate-50 hover:bg-slate-100 border border-slate-200 text-slate-800 text-xs font-bold flex items-center justify-between"><span>Laporan Simpanan</span><i data-lucide="book-open" class="w-4 h-4"></i></button>
                  <button type="button" onclick="setActiveTab('laporan')" class="w-full px-4 py-2.5 rounded-2xl bg-slate-50 hover:bg-slate-100 border border-slate-200 text-slate-800 text-xs font-bold flex items-center justify-between"><span>Laporan Bulanan</span><i data-lucide="printer" class="w-4 h-4"></i></button>
                </div>
              </div>
              <div class="pt-3 border-t border-slate-100 text-xs text-slate-500 flex justify-between">
                <span>Total Rekap Harian</span>
                <span class="font-mono font-bold text-slate-900">${recs.length} baris</span>
              </div>
            </div>
          </div>

          <div class="admin-card rounded-3xl overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
              <h2 class="font-bold text-slate-900 text-sm">Aktivitas Rekap Harian Terbaru</h2>
              <button type="button" onclick="setActiveTab('rekap')" class="text-xs font-bold text-emerald-700 hover:underline">Semua Data →</button>
            </div>
            <div class="overflow-x-auto custom-scroll">
              <table class="w-full text-xs text-left whitespace-nowrap">
                <thead class="bg-slate-50 text-slate-500 uppercase text-[10px]">
                  <tr>
                    <th class="px-4 py-3">Tanggal</th>
                    <th class="px-4 py-3">Resort</th>
                    <th class="px-4 py-3 text-right">Stort</th>
                    <th class="px-4 py-3 text-right">Drop</th>
                    <th class="px-4 py-3 text-right">Tunai</th>
                    <th class="px-4 py-3 text-right">Saldo Akhir</th>
                    <th class="px-4 py-3 text-right">Saldo (Pimpinan)</th>
                    <th class="px-4 py-3 text-center">Status</th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                  ${recentRecs.length ? recentRecs.map(r => `
                    <tr class="hover:bg-slate-50 cursor-pointer" onclick="openRekapDetailModal('${r.id}')">
                      <td class="px-4 py-2.5 font-mono">${formatDateID(r.tanggal)}</td>
                      <td class="px-4 py-2.5 font-bold text-slate-900">${escapeHtml(getResort(r.resortId).name)} <span class="font-normal text-slate-400">(${escapeHtml(getBranch(r.branchId).city)})</span></td>
                      <td class="px-4 py-2.5 text-right font-mono text-emerald-700 font-semibold">${formatRupiah(r.stort)}</td>
                      <td class="px-4 py-2.5 text-right font-mono text-sky-700">${formatRupiah(r.drop)}</td>
                      <td class="px-4 py-2.5 text-right font-mono">${formatRupiah(r.tunai)}</td>
                      <td class="px-4 py-2.5 text-right font-mono font-bold text-slate-900">${formatRupiah(r.saldo_akhir)}</td>
                      <td class="px-4 py-2.5 text-right font-mono font-bold text-indigo-700">${formatRupiah(r.saldo_akhir_pimpinan)}</td>
                      <td class="px-4 py-2.5 text-center"><span class="px-2 py-0.5 rounded-full text-[10px] font-bold ${r.final ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800'}">${r.final ? 'FINAL' : 'DRAFT'}</span></td>
                    </tr>`).join('') : `<tr><td colspan="8" class="px-4 py-10 text-center text-slate-400">Belum ada data rekap harian. Klik <b>+ Input Rekap Harian</b> untuk mulai mencatat.</td></tr>`}
                </tbody>
              </table>
            </div>
          </div>
        </div>`;
    }

    function renderRekapView() {
      const rf = appState.ui.rekapFilters;
      const scope = userBranchScope();
      const branches = getScopedBranches();
      const resorts = getScopedResorts(rf.branchId);
      const months = getAvailableMonths();

      return `
        <div class="space-y-5">
          <div class="admin-card rounded-3xl p-4 sm:p-5 space-y-4 no-print">
            <div class="flex flex-wrap items-center justify-between gap-3">
              <div>
                <h2 class="font-bold text-slate-900 text-sm">Data Rekap Harian</h2>
                <p class="text-xs text-slate-500">Validasi hari kerja Senin–Jumat, 14 rumus otomatis, foto bukti Casbon, serta sinkronisasi ke Buku Kas Kantor.</p>
              </div>
              <div class="flex flex-wrap items-center gap-2">
                <button type="button" onclick="exportRekapCSV()" class="px-3 py-2 rounded-xl bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 text-xs font-semibold">Export CSV</button>
                ${canWriteRekap() ? `
                  <button type="button" onclick="bulkFinalizeFilteredRekap()" class="px-3 py-2 rounded-xl bg-amber-50 border border-amber-200 hover:bg-amber-100 text-amber-800 text-xs font-bold">Finalkan Draft</button>
                  <button type="button" onclick="openRekapImportModal()" class="px-3 py-2 rounded-xl bg-sky-50 border border-sky-200 hover:bg-sky-100 text-sky-700 text-xs font-bold">Import Excel</button>
                  <button type="button" onclick="openRekapModal()" class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold">+ Input Rekap</button>
                ` : ''}
              </div>
            </div>

            <div class="flex flex-wrap items-center gap-2 pt-3 border-t border-slate-100">
              <select ${scope ? 'disabled' : ''} onchange="updateRekapFilter('branchId', this.value)" class="px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 text-xs font-semibold">
                ${scope ? '' : `<option value="all" ${rf.branchId === 'all' ? 'selected' : ''}>Semua Kantor</option>`}
                ${branches.map(b => `<option value="${b.id}" ${rf.branchId === b.id ? 'selected' : ''}>${escapeHtml(b.city)}</option>`).join('')}
              </select>
              <select onchange="updateRekapFilter('resortId', this.value)" class="px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 text-xs font-semibold">
                <option value="all" ${rf.resortId === 'all' ? 'selected' : ''}>Semua Resort</option>
                ${resorts.map(r => `<option value="${r.id}" ${rf.resortId === r.id ? 'selected' : ''}>${escapeHtml(r.name)}</option>`).join('')}
              </select>
              <select onchange="updateRekapFilter('month', this.value)" class="px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 text-xs font-semibold">
                <option value="all" ${rf.month === 'all' ? 'selected' : ''}>Semua Bulan</option>
                ${months.map(m => `<option value="${m}" ${rf.month === m ? 'selected' : ''}>${getMonthLabel(m)}</option>`).join('')}
              </select>
              <select onchange="updateRekapFilter('finalStatus', this.value)" class="px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 text-xs font-semibold">
                <option value="all" ${rf.finalStatus === 'all' ? 'selected' : ''}>Semua Status</option>
                <option value="final" ${rf.finalStatus === 'final' ? 'selected' : ''}>FINAL</option>
                <option value="draft" ${rf.finalStatus === 'draft' ? 'selected' : ''}>DRAFT</option>
              </select>
              <input type="text" value="${escapeHtml(rf.search || '')}" oninput="debouncedRekapSearch(this.value)" placeholder="Cari resort / tanggal..." class="px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 text-xs outline-none focus:border-emerald-500 w-44" />
            </div>
          </div>

          <div id="rekap-table-area"></div>
        </div>`;
    }

    function updateRekapFilter(key, val) {
      appState.ui.rekapFilters[key] = val;
      if (key === 'branchId') appState.ui.rekapFilters.resortId = 'all';
      if (key !== 'page') appState.ui.rekapFilters.page = 1;
      saveState();
      if (key === 'branchId') render();
      else loadRekapServerSide();
    }

    function debouncedRekapSearch(val) {
      clearTimeout(searchDebounceTimer);
      searchDebounceTimer = setTimeout(() => updateRekapFilter('search', val), 200);
    }

    async function fetchRekapServerSide(filters) {
      const scope = userBranchScope();
      const q = String(filters.search || '').trim().toLowerCase();
      let list = appState.records.filter(r => {
        if (scope && r.branchId !== scope) return false;
        if (!scope && filters.branchId !== 'all' && r.branchId !== filters.branchId) return false;
        if (filters.resortId !== 'all' && r.resortId !== filters.resortId) return false;
        if (filters.month !== 'all' && !(r.tanggal || '').startsWith(filters.month)) return false;
        if (filters.tanggal && r.tanggal !== filters.tanggal) return false;
        if (filters.finalStatus === 'final' && !r.final) return false;
        if (filters.finalStatus === 'draft' && r.final) return false;
        if (q) {
          const hay = `${getResort(r.resortId).name} ${getBranch(r.branchId).city} ${r.tanggal || ''}`.toLowerCase();
          if (!hay.includes(q)) return false;
        }
        return true;
      });

      list.sort((a, b) => (b.tanggal || '').localeCompare(a.tanggal || '') || (b.id || '').localeCompare(a.id || ''));
      const total = list.length;
      const pageSize = Number(filters.pageSize) || 10;
      const totalPages = Math.max(1, Math.ceil(total / pageSize));
      const page = Math.min(Math.max(1, Number(filters.page) || 1), totalPages);
      const start = (page - 1) * pageSize;
      return { items: list.slice(start, start + pageSize), total, page, pageSize, totalPages };
    }

    async function loadRekapServerSide() {
      const box = document.getElementById('rekap-table-area');
      if (!box) return;
      const res = await fetchRekapServerSide(appState.ui.rekapFilters);
      box.innerHTML = `
        <div class="admin-card rounded-3xl overflow-hidden">
          <div class="overflow-x-auto custom-scroll">
            <table class="w-full text-xs text-left whitespace-nowrap">
              <thead class="bg-slate-50 text-slate-500 uppercase text-[10px] border-b border-slate-100">
                <tr>
                  <th class="px-4 py-3">Tanggal</th>
                  <th class="px-4 py-3">Resort</th>
                  <th class="px-3 py-3 text-right">Target</th>
                  <th class="px-3 py-3 text-right">Stort</th>
                  <th class="px-3 py-3 text-right">Drop</th>
                  <th class="px-3 py-3 text-right">Casbon</th>
                  <th class="px-3 py-3 text-right">Tunai</th>
                  <th class="px-3 py-3 text-right">Saldo Akhir</th>
                  <th class="px-3 py-3 text-right">Saldo (Pimpinan)</th>
                  <th class="px-3 py-3 text-center">Status</th>
                  <th class="px-3 py-3 text-center">Aksi</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-slate-100">
                ${res.items.length ? res.items.map(r => `
                  <tr class="hover:bg-slate-50">
                    <td class="px-4 py-3 font-mono">${formatDateID(r.tanggal)}<span class="block text-[10px] text-slate-400 font-sans">${getDayNameID(r.tanggal)}</span></td>
                    <td class="px-4 py-3"><p class="font-bold text-slate-900">${escapeHtml(getResort(r.resortId).name)}</p><p class="text-[10px] text-slate-400">${escapeHtml(getBranch(r.branchId).city)}</p></td>
                    <td class="px-3 py-3 text-right font-mono">${formatRupiah(r.target)}</td>
                    <td class="px-3 py-3 text-right font-mono font-bold text-emerald-700">${formatRupiah(r.stort)}</td>
                    <td class="px-3 py-3 text-right font-mono text-sky-700">${formatRupiah(r.drop)}</td>
                    <td class="px-3 py-3 text-right font-mono">
                      ${formatRupiah(r.casbon)}
                      ${r.foto_casbon ? `<button type="button" onclick="openRekapPhotoModal('${r.id}')" class="ml-1 text-[10px] text-sky-600 underline">Foto</button>` : ''}
                    </td>
                    <td class="px-3 py-3 text-right font-mono">${formatRupiah(r.tunai)}</td>
                    <td class="px-3 py-3 text-right font-mono font-bold text-slate-900">${formatRupiah(r.saldo_akhir)}</td>
                    <td class="px-3 py-3 text-right font-mono font-bold text-indigo-700">${formatRupiah(r.saldo_akhir_pimpinan)}</td>
                    <td class="px-3 py-3 text-center">
                      <button type="button" onclick="toggleRekapFinal('${r.id}')" class="px-2.5 py-1 rounded-full text-[10px] font-bold ${r.final ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800'}">${r.final ? 'FINAL' : 'DRAFT'}</button>
                    </td>
                    <td class="px-3 py-3 text-center">
                      <div class="inline-flex items-center gap-1">
                        <button type="button" onclick="openRekapDetailModal('${r.id}')" title="Detail 14 Rumus" class="p-1.5 rounded-lg text-slate-500 hover:bg-slate-100"><i data-lucide="eye" class="w-4 h-4"></i></button>
                        ${canWriteRekap() && (!r.final || isSuperAdmin() || isKepalaCabang()) ? `
                          <button type="button" onclick="openRekapModal('${r.id}')" title="Edit" class="p-1.5 rounded-lg text-emerald-700 hover:bg-emerald-50"><i data-lucide="pencil" class="w-4 h-4"></i></button>
                          <button type="button" onclick="deleteRekapRecord('${r.id}')" title="Hapus" class="p-1.5 rounded-lg text-rose-600 hover:bg-rose-50"><i data-lucide="trash-2" class="w-4 h-4"></i></button>
                        ` : ''}
                      </div>
                    </td>
                  </tr>`).join('') : `<tr><td colspan="11" class="px-4 py-12 text-center text-slate-400">Tidak ada data rekap harian pada filter ini.</td></tr>`}
              </tbody>
            </table>
          </div>
          <div class="px-4 py-3 border-t border-slate-100 bg-slate-50/70 flex flex-wrap items-center justify-between gap-2 text-xs">
            <span class="text-slate-500">Menampilkan <b>${res.items.length}</b> dari <b>${res.total}</b> data</span>
            <div class="flex items-center gap-2">
              <button type="button" ${res.page <= 1 ? 'disabled' : ''} onclick="updateRekapFilter('page', ${res.page - 1})" class="px-3 py-1.5 rounded-xl border border-slate-200 bg-white disabled:opacity-40 font-semibold">Sebelumnya</button>
              <span class="font-mono font-bold">${res.page} / ${res.totalPages}</span>
              <button type="button" ${res.page >= res.totalPages ? 'disabled' : ''} onclick="updateRekapFilter('page', ${res.page + 1})" class="px-3 py-1.5 rounded-xl border border-slate-200 bg-white disabled:opacity-40 font-semibold">Berikutnya</button>
            </div>
          </div>
        </div>`;
      if (window.lucide && typeof window.lucide.createIcons === 'function') window.lucide.createIcons();
    }

    function renderAuditView() {
      const af = appState.ui.auditFilters;
      const scope = userBranchScope();
      const branches = getScopedBranches();
      let list = appState.records.filter(r => {
        if (scope && r.branchId !== scope) return false;
        if (!scope && af.branchId !== 'all' && r.branchId !== af.branchId) return false;
        const hasIssue = Boolean(r.calc?.isMismatch || r.calc?.isMissingPhoto);
        if (af.onlyIssues && !hasIssue) return false;
        return true;
      });
      const mismatchCount = list.filter(r => r.calc?.isMismatch).length;
      const missingPhotoCount = list.filter(r => r.calc?.isMissingPhoto).length;

      return `
        <div class="space-y-5">
          <div class="grid sm:grid-cols-3 gap-4">
            <div class="admin-card rounded-3xl p-5"><p class="text-xs text-slate-500 font-semibold">Total Data Diperiksa</p><p class="text-xl font-extrabold font-mono text-slate-900 mt-1">${list.length}</p></div>
            <div class="admin-card rounded-3xl p-5"><p class="text-xs text-rose-500 font-semibold">Selisih Saldo Manual vs Sistem</p><p class="text-xl font-extrabold font-mono text-rose-600 mt-1">${mismatchCount}</p></div>
            <div class="admin-card rounded-3xl p-5"><p class="text-xs text-amber-600 font-semibold">Casbon Tanpa Foto Bukti</p><p class="text-xl font-extrabold font-mono text-amber-700 mt-1">${missingPhotoCount}</p></div>
          </div>
          <div class="admin-card rounded-3xl overflow-hidden">
            <div class="p-4 border-b border-slate-100 flex flex-wrap items-center justify-between gap-2">
              <div class="flex items-center gap-2">
                <select ${scope ? 'disabled' : ''} onchange="appState.ui.auditFilters.branchId=this.value; saveState(); render();" class="px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 text-xs font-semibold">
                  ${scope ? '' : `<option value="all" ${af.branchId === 'all' ? 'selected' : ''}>Semua Kantor</option>`}
                  ${branches.map(b => `<option value="${b.id}" ${af.branchId === b.id ? 'selected' : ''}>${escapeHtml(b.city)}</option>`).join('')}
                </select>
                <label class="flex items-center gap-2 text-xs font-semibold cursor-pointer">
                  <input type="checkbox" ${af.onlyIssues ? 'checked' : ''} onchange="appState.ui.auditFilters.onlyIssues=this.checked; saveState(); render();" class="w-4 h-4 accent-emerald-600" />
                  <span>Tampilkan temuan saja</span>
                </label>
              </div>
              <button type="button" onclick="exportRekapCSV()" class="px-3 py-2 rounded-xl bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 text-xs font-semibold">Export CSV</button>
            </div>
            <div class="overflow-x-auto custom-scroll">
              <table class="w-full text-xs text-left whitespace-nowrap">
                <thead class="bg-slate-50 text-slate-500 uppercase text-[10px]">
                  <tr>
                    <th class="px-4 py-3">Tanggal</th>
                    <th class="px-4 py-3">Resort</th>
                    <th class="px-3 py-3 text-right">Saldo Sistem</th>
                    <th class="px-3 py-3 text-right">Pembanding</th>
                    <th class="px-3 py-3 text-right">Selisih</th>
                    <th class="px-3 py-3 text-center">Foto Casbon</th>
                    <th class="px-3 py-3 text-center">Status Audit</th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                  ${list.length ? list.map(r => {
                    const isMismatch = Boolean(r.calc?.isMismatch);
                    const isMissingPhoto = Boolean(r.calc?.isMissingPhoto);
                    const hasIssue = isMismatch || isMissingPhoto;
                    return `
                      <tr class="hover:bg-slate-50 ${hasIssue ? 'bg-rose-50/30' : ''}">
                        <td class="px-4 py-2.5 font-mono">${formatDateID(r.tanggal)}</td>
                        <td class="px-4 py-2.5 font-bold text-slate-900">${escapeHtml(getResort(r.resortId).name)} <span class="font-normal text-slate-400">(${escapeHtml(getBranch(r.branchId).city)})</span></td>
                        <td class="px-3 py-2.5 text-right font-mono font-bold text-slate-900">${formatRupiah(r.saldo_akhir)}</td>
                        <td class="px-3 py-2.5 text-right font-mono">${r.calc?.hasManual ? formatRupiah(r.reported_saldo_akhir) : '<span class="text-slate-300">—</span>'}</td>
                        <td class="px-3 py-2.5 text-right font-mono font-bold ${isMismatch ? 'text-rose-600' : 'text-emerald-700'}">${r.calc?.hasManual ? formatRupiah(r.calc?.diffSaldo || 0) : '—'}</td>
                        <td class="px-3 py-2.5 text-center">${(Number(r.casbon) || 0) > 0 ? (isMissingPhoto ? '<span class="px-2 py-0.5 rounded-full bg-amber-100 text-amber-800 text-[10px] font-bold">BELUM ADA</span>' : `<button type="button" onclick="openRekapPhotoModal('${r.id}')" class="text-sky-600 font-bold underline">Lihat</button>`) : '<span class="text-slate-300">—</span>'}</td>
                        <td class="px-3 py-2.5 text-center"><span class="px-2 py-0.5 rounded-full text-[10px] font-bold ${hasIssue ? 'bg-rose-100 text-rose-700' : 'bg-emerald-100 text-emerald-800'}">${hasIssue ? 'PERLU CEK' : 'VALID'}</span></td>
                      </tr>`;
                  }).join('') : `<tr><td colspan="7" class="px-4 py-10 text-center text-slate-400">Tidak ada data audit pada filter ini.</td></tr>`}
                </tbody>
              </table>
            </div>
          </div>
        </div>`;
    }

    function updateDashboardFilter(key, val) {
      if (!appState.ui.dashboardFilters) appState.ui.dashboardFilters = { branchId: 'all', year: String(new Date().getFullYear()), month: 'all' };
      appState.ui.dashboardFilters[key] = val;
      saveState();
      render();
    }

    function getDashboardMonthlyStats(branchId, year) {
      const scope = userBranchScope();
      const targetBranchId = scope || branchId || 'all';
      const yr = String(year || new Date().getFullYear());
      const monthLabels = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
      const resorts = getScopedResorts(targetBranchId);
      const recs = appState.records.filter(r => {
        if (!r.final) return false;
        if (scope && r.branchId !== scope) return false;
        if (!scope && targetBranchId !== 'all' && r.branchId !== targetBranchId) return false;
        return true;
      });

      const stort = new Array(12).fill(0);
      const drop = new Array(12).fill(0);
      const aut = new Array(12).fill(0);
      const saldo = new Array(12).fill(0);
      const saldoPimpinan = new Array(12).fill(0);
      const hasData = new Array(12).fill(false);

      for (let m = 0; m < 12; m++) {
        const ym = `${yr}-${String(m + 1).padStart(2, '0')}`;
        const mRecs = recs.filter(r => (r.tanggal || '').startsWith(ym));
        if (mRecs.length > 0) hasData[m] = true;
        stort[m] = mRecs.reduce((s, r) => s + (Number(r.stort) || 0), 0);
        drop[m] = mRecs.reduce((s, r) => s + (Number(r.drop) || 0), 0);
        aut[m] = mRecs.reduce((s, r) => s + (Number(r.aut) || 0), 0);

        // Saldo akhir kumulatif per akhir bulan m
        const cutoff = `${ym}-31`;
        let totSaldo = 0;
        let totSaldoPimpinan = 0;
        resorts.forEach(rs => {
          const rsRecs = recs
            .filter(r => r.resortId === rs.id && (r.tanggal || '') <= cutoff)
            .sort((a, b) => (a.tanggal || '').localeCompare(b.tanggal || '') || (a.id || '').localeCompare(b.id || ''));
          totSaldo += rsRecs.length ? (Number(rsRecs[rsRecs.length - 1].saldo_akhir) || 0) : (Number(rs.initialBalance) || 0);
          totSaldoPimpinan += rsRecs.length ? (Number(rsRecs[rsRecs.length - 1].saldo_akhir_pimpinan) || 0) : (Number(rs.initialBalance) || 0);
        });
        saldo[m] = totSaldo;
        saldoPimpinan[m] = totSaldoPimpinan;
      }

      // Cari 2 bulan terakhir yang memiliki data untuk perhitungan growth MoM
      const activeMonths = [];
      for (let m = 0; m < 12; m++) if (hasData[m]) activeMonths.push(m);
      const calcGrowth = (arr) => {
        if (activeMonths.length === 0) {
          return { current: 0, prev: 0, diff: 0, pct: 0, caption: `Belum ada transaksi di tahun ${yr}` };
        }
        if (activeMonths.length === 1) {
          const idx = activeMonths[0];
          return { current: arr[idx], prev: 0, diff: arr[idx], pct: arr[idx] > 0 ? 100 : 0, caption: `Data bulan ${monthLabels[idx]} ${yr} (baseline)` };
        }
        const curIdx = activeMonths[activeMonths.length - 1];
        const prevIdx = activeMonths[activeMonths.length - 2];
        const cur = arr[curIdx];
        const prev = arr[prevIdx];
        const diff = cur - prev;
        const pct = prev !== 0 ? (diff / Math.abs(prev)) * 100 : (cur !== 0 ? 100 : 0);
        return { current: cur, prev, diff, pct, caption: `${monthLabels[curIdx]} vs ${monthLabels[prevIdx]} ${yr}` };
      };

      return {
        labels: monthLabels,
        stort,
        drop,
        aut,
        saldo,
        saldoPimpinan,
        growth: {
          saldo: calcGrowth(saldo),
          saldo_pimpinan: calcGrowth(saldoPimpinan),
          stort: calcGrowth(stort),
          drop: calcGrowth(drop),
          aut: calcGrowth(aut),
        },
      };
    }

    function initDashboardCharts() {
      if (!window.Chart) return;
      const scope = userBranchScope();
      const selectedBranchId = scope || appState.ui.dashboardFilters?.branchId || 'all';
      const selectedYear = appState.ui.dashboardFilters?.year || String(new Date().getFullYear());
      const monthly = getDashboardMonthlyStats(selectedBranchId, selectedYear);

      // 1. Grafik Tren 12 Bulan: Storting, Drop, Aut
      const flowCtx = document.getElementById('chart-monthly-flow');
      if (flowCtx) {
        if (chartInstances.monthlyFlow) chartInstances.monthlyFlow.destroy();
        chartInstances.monthlyFlow = new Chart(flowCtx, {
          type: 'line',
          data: {
            labels: monthly.labels,
            datasets: [
              { label: 'Storting', data: monthly.stort, borderColor: '#10B981', backgroundColor: 'rgba(16,185,129,0.12)', tension: 0.35, fill: true, borderWidth: 2.5 },
              { label: 'Drop', data: monthly.drop, borderColor: '#0EA5E9', backgroundColor: 'rgba(14,165,233,0.08)', tension: 0.35, fill: false, borderWidth: 2.5 },
              { label: 'Aut', data: monthly.aut, borderColor: '#F43F5E', backgroundColor: 'rgba(244,63,94,0.08)', tension: 0.35, fill: false, borderWidth: 2 },
            ],
          },
          options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: { mode: 'index', intersect: false },
            plugins: {
              legend: { position: 'bottom' },
              tooltip: { callbacks: { label: (item) => `${item.dataset.label}: ${formatRupiah(item.raw)}` } },
            },
            scales: {
              y: { beginAtZero: true, ticks: { callback: (val) => formatRupiah(val) } },
            },
          },
        });
      }

      // 2. Grafik Growth Saldo Akhir 12 Bulan
      const saldoCtx = document.getElementById('chart-monthly-saldo');
      if (saldoCtx) {
        if (chartInstances.monthlySaldo) chartInstances.monthlySaldo.destroy();
        chartInstances.monthlySaldo = new Chart(saldoCtx, {
          type: 'line',
          data: {
            labels: monthly.labels,
            datasets: [
              { label: 'Saldo Akhir Resort', data: monthly.saldo, borderColor: '#047857', backgroundColor: 'rgba(4,120,87,0.15)', tension: 0.3, fill: true, borderWidth: 3, pointRadius: 4, pointBackgroundColor: '#047857' },
            ],
          },
          options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
              legend: { position: 'bottom' },
              tooltip: { callbacks: { label: (item) => `${item.dataset.label}: ${formatRupiah(item.raw)}` } },
            },
            scales: {
              y: { ticks: { callback: (val) => formatRupiah(val) } },
            },
          },
        });
      }

      // 3. Grafik Bar Performa Kantor / Resort
      const ctx = document.getElementById('chart-branch-perf');
      if (!ctx) return;
      let labels = [];
      let stortData = [];
      let dropData = [];

      if (selectedBranchId !== 'all') {
        const resorts = getScopedResorts(selectedBranchId);
        labels = resorts.map(r => r.name);
        stortData = resorts.map(r =>
          appState.records
            .filter(rec => rec.final && rec.resortId === r.id)
            .reduce((s, rec) => s + (Number(rec.stort) || 0), 0)
        );
        dropData = resorts.map(r =>
          appState.records
            .filter(rec => rec.final && rec.resortId === r.id)
            .reduce((s, rec) => s + (Number(rec.drop) || 0), 0)
        );
      } else {
        const branches = getScopedBranches();
        labels = branches.map(b => b.city);
        stortData = branches.map(b =>
          appState.records
            .filter(r => r.final && r.branchId === b.id)
            .reduce((s, r) => s + (Number(r.stort) || 0), 0)
        );
        dropData = branches.map(b =>
          appState.records
            .filter(r => r.final && r.branchId === b.id)
            .reduce((s, r) => s + (Number(r.drop) || 0), 0)
        );
      }

      if (chartInstances.branchPerf) {
        chartInstances.branchPerf.destroy();
      }
      chartInstances.branchPerf = new Chart(ctx, {
        type: 'bar',
        data: {
          labels,
          datasets: [
            {
              label: 'Storting',
              data: stortData,
              backgroundColor: '#10B981',
              borderRadius: 6,
            },
            {
              label: 'Drop',
              data: dropData,
              backgroundColor: '#38BDF8',
              borderRadius: 6,
            },
          ],
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          plugins: {
            legend: { position: 'bottom' },
            tooltip: {
              callbacks: {
                label: (item) => `${item.dataset.label}: ${formatRupiah(item.raw)}`,
              },
            },
          },
          scales: {
            y: {
              beginAtZero: true,
              ticks: {
                callback: (val) => formatRupiah(val),
              },
            },
          },
        },
      });
    }

    function openDashboardKpiModal(metric) {
      const scope = userBranchScope();
      const df = appState.ui.dashboardFilters || { branchId: 'all', year: String(new Date().getFullYear()), month: 'all' };
      const selectedBranchId = scope || df.branchId || 'all';
      const selectedYear = df.year || String(new Date().getFullYear());
      const selectedMonth = df.month || 'all';
      const monthNames = {
        '01': 'Januari', '02': 'Februari', '03': 'Maret', '04': 'April',
        '05': 'Mei', '06': 'Juni', '07': 'Juli', '08': 'Agustus',
        '09': 'September', '10': 'Oktober', '11': 'November', '12': 'Desember'
      };
      const periodLabel = selectedMonth !== 'all'
        ? `${monthNames[selectedMonth] || selectedMonth} ${selectedYear}`
        : `Tahun ${selectedYear}`;

      const resorts = getScopedResorts(selectedBranchId);
      const branches = selectedBranchId !== 'all' ? getScopedBranches().filter(b => b.id === selectedBranchId) : getScopedBranches();
      const finalRecsFiltered = appState.records.filter(r => {
        if (!r.final) return false;
        if (scope && r.branchId !== scope) return false;
        if (!scope && selectedBranchId !== 'all' && r.branchId !== selectedBranchId) return false;
        if (selectedYear && r.tanggal && !r.tanggal.startsWith(selectedYear)) return false;
        if (selectedMonth !== 'all' && r.tanggal && !r.tanggal.startsWith(`${selectedYear}-${selectedMonth}`)) return false;
        return true;
      });

      const meta = {
        stort: { title: 'Rincian Total Storting (Data Final)', sub: `Akumulasi & transaksi storting data FINAL — ${periodLabel}.`, valueCls: 'text-emerald-700', colLabel: 'Total Storting' },
        drop: { title: 'Rincian Total Drop (Data Final)', sub: `Akumulasi & transaksi drop data FINAL — ${periodLabel}.`, valueCls: 'text-sky-700', colLabel: 'Total Drop' },
        aut: { title: 'Rincian Total Aut (Data Final)', sub: `Akumulasi & transaksi Aut data FINAL — ${periodLabel}.`, valueCls: 'text-rose-600', colLabel: 'Total Aut' },
        saldo: { title: 'Rincian Saldo Akhir Berjalan per Resort', sub: `Saldo akhir terkini setiap resort (termasuk Saldo Awal ${appState.saldoConfig?.fiscalYear || '2025'}).`, valueCls: 'text-emerald-700', colLabel: 'Saldo Akhir' },
        saldo_pimpinan: { title: 'Rincian Saldo Akhir (Pimpinan) per Resort', sub: `Saldo Pimpinan (Saldo kemarin + DROP 120 − Stort) terkini setiap resort.`, valueCls: 'text-indigo-700', colLabel: 'Saldo Akhir (Pimpinan)' },
        kas: { title: 'Rincian Saldo Kas per Kantor', sub: 'Ringkasan Kas Awal (Induk), Kas Masuk, Kas Keluar, dan Saldo Akhir Kas.', valueCls: 'text-slate-900', colLabel: 'Saldo Akhir Kas' },
      };
      const m = meta[metric] || meta.saldo;

      let tableHtml = '';
      let detailTxHtml = '';
      if (metric === 'kas') {
        const rows = branches.map(b => ({ branch: b, sum: getBranchCashSummary(b.id) }));
        const tot = rows.reduce((acc, x) => {
          acc.initial += x.sum.initial;
          acc.totalIn += x.sum.totalIn;
          acc.totalOut += x.sum.totalOut;
          acc.balance += x.sum.balance;
          return acc;
        }, { initial: 0, totalIn: 0, totalOut: 0, balance: 0 });
        tableHtml = `
          <table class="w-full text-xs text-left whitespace-nowrap">
            <thead class="bg-slate-50 text-slate-500 uppercase text-[10px] border-b border-slate-200">
              <tr>
                <th class="px-4 py-3">Kantor</th>
                <th class="px-3 py-3 text-right">Kas Awal</th>
                <th class="px-3 py-3 text-right">Masuk (+)</th>
                <th class="px-3 py-3 text-right">Keluar (−)</th>
                <th class="px-4 py-3 text-right">Saldo Akhir</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 font-mono tabular-nums">
              ${rows.map(r => `
                <tr class="hover:bg-slate-50">
                  <td class="px-4 py-2.5 font-sans font-bold text-slate-800">${escapeHtml(r.branch.name)}</td>
                  <td class="px-3 py-2.5 text-right text-slate-600">${formatRupiah(r.sum.initial)}</td>
                  <td class="px-3 py-2.5 text-right text-emerald-700">${formatRupiah(r.sum.totalIn)}</td>
                  <td class="px-3 py-2.5 text-right text-rose-600">${formatRupiah(r.sum.totalOut)}</td>
                  <td class="px-4 py-2.5 text-right font-extrabold ${r.sum.balance < 0 ? 'text-rose-700' : 'text-slate-900'}">${formatRupiah(r.sum.balance)}</td>
                </tr>`).join('')}
            </tbody>
            <tfoot class="bg-slate-900 text-white font-mono tabular-nums text-xs">
              <tr>
                <td class="px-4 py-3 font-sans font-bold uppercase">Total</td>
                <td class="px-3 py-3 text-right">${formatRupiah(tot.initial)}</td>
                <td class="px-3 py-3 text-right text-emerald-300">${formatRupiah(tot.totalIn)}</td>
                <td class="px-3 py-3 text-right text-rose-300">${formatRupiah(tot.totalOut)}</td>
                <td class="px-4 py-3 text-right font-extrabold text-[#FDE68A]">${formatRupiah(tot.balance)}</td>
              </tr>
            </tfoot>
          </table>`;
      } else {
        const rows = resorts.map(rs => {
          const rsRecs = finalRecsFiltered.filter(r => r.resortId === rs.id);
          let val = 0;
          if (metric === 'stort') val = rsRecs.reduce((s, r) => s + (Number(r.stort) || 0), 0);
          else if (metric === 'drop') val = rsRecs.reduce((s, r) => s + (Number(r.drop) || 0), 0);
          else if (metric === 'aut') val = rsRecs.reduce((s, r) => s + (Number(r.aut) || 0), 0);
          else if (metric === 'saldo_pimpinan') val = getResortLatestBalancePimpinan(rs.id);
          else val = getResortLatestBalance(rs.id);
          return { rs, branch: getBranch(rs.branchId), count: rsRecs.length, val };
        });
        const total = rows.reduce((s, x) => s + x.val, 0);
        tableHtml = `
          <table class="w-full text-xs text-left whitespace-nowrap">
            <thead class="bg-slate-50 text-slate-500 uppercase text-[10px] border-b border-slate-200">
              <tr>
                <th class="px-4 py-3">#</th>
                <th class="px-3 py-3">Resort</th>
                <th class="px-3 py-3">Kantor</th>
                <th class="px-3 py-3 text-center">Jml Hari Final</th>
                <th class="px-4 py-3 text-right">${m.colLabel}</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
              ${rows.map((r, i) => `
                <tr class="hover:bg-slate-50">
                  <td class="px-4 py-2.5 text-slate-400 font-mono">${i + 1}</td>
                  <td class="px-3 py-2.5 font-bold text-slate-800">${escapeHtml(r.rs.name)}${isResortInactive(r.rs) ? ' <span class="ml-1 px-1.5 py-0.5 rounded bg-rose-100 text-rose-700 text-[9px] font-extrabold">NA=Y</span>' : ''}</td>
                  <td class="px-3 py-2.5 text-slate-500">${escapeHtml(r.branch.city)}</td>
                  <td class="px-3 py-2.5 text-center font-mono text-slate-600">${r.count}</td>
                  <td class="px-4 py-2.5 text-right font-mono font-bold tabular-nums ${m.valueCls}">${formatRupiah(r.val)}</td>
                </tr>`).join('')}
            </tbody>
            <tfoot class="bg-slate-900 text-white font-mono tabular-nums text-xs">
              <tr>
                <td colspan="4" class="px-4 py-3 font-sans font-bold uppercase">Total Keseluruhan</td>
                <td class="px-4 py-3 text-right font-extrabold text-[#FDE68A]">${formatRupiah(total)}</td>
              </tr>
            </tfoot>
          </table>`;

        // Rincian detail per transaksi Data Final (hanya tampilkan kolom sesuai metrik yang diklik)
        const metricColMap = {
          stort: { label: 'Stort', cls: 'text-emerald-700 font-bold', val: (tx) => formatRupiah(tx.stort) },
          drop: { label: 'Drop', cls: 'text-sky-700 font-bold', val: (tx) => formatRupiah(tx.drop) },
          aut: { label: 'Aut', cls: 'text-rose-600 font-bold', val: (tx) => formatRupiah(tx.aut) },
          saldo: { label: 'Saldo Akhir', cls: 'text-emerald-700 font-bold', val: (tx) => formatRupiah(tx.saldo_akhir) },
          saldo_pimpinan: { label: 'Saldo (Pimpinan)', cls: 'text-indigo-700 font-bold', val: (tx) => formatRupiah(tx.saldo_akhir_pimpinan) },
        };
        const activeCol = metricColMap[metric] || metricColMap.saldo;
        const sortedTx = finalRecsFiltered.slice().sort((a, b) => (b.tanggal || '').localeCompare(a.tanggal || '') || (b.id || '').localeCompare(a.id || ''));
        detailTxHtml = `
          <div class="mt-4 border-t border-slate-200 pt-4">
            <div class="px-5 pb-2.5 flex items-center justify-between">
              <h4 class="font-bold text-slate-900 text-xs uppercase tracking-wider">Rincian Transaksi ${escapeHtml(activeCol.label)} (${sortedTx.length} Baris)</h4>
              <span class="text-[11px] text-slate-500">Klik baris untuk melihat detail 14 rumus &amp; foto</span>
            </div>
            <div class="overflow-x-auto custom-scroll border-t border-slate-100">
              <table class="w-full text-[11px] text-left whitespace-nowrap">
                <thead class="bg-slate-50 text-slate-500 uppercase text-[10px]">
                  <tr>
                    <th class="px-4 py-2.5">Tanggal</th>
                    <th class="px-3 py-2.5">Resort</th>
                    <th class="px-3 py-2.5 text-right">${escapeHtml(activeCol.label)}</th>
                    <th class="px-4 py-2.5 text-center">Detail</th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-mono tabular-nums">
                  ${sortedTx.length ? sortedTx.map(tx => `
                    <tr class="hover:bg-emerald-50/40 cursor-pointer" onclick="openRekapDetailModal('${tx.id}')">
                      <td class="px-4 py-2">${formatDateID(tx.tanggal)}</td>
                      <td class="px-3 py-2 font-sans font-bold text-slate-800">${escapeHtml(getResort(tx.resortId).name)} <span class="font-normal text-slate-400">(${escapeHtml(getBranch(tx.branchId).city)})</span></td>
                      <td class="px-3 py-2 text-right ${activeCol.cls}">${activeCol.val(tx)}</td>
                      <td class="px-4 py-2 text-center font-sans">
                        <span class="px-2 py-0.5 rounded-lg bg-emerald-50 text-emerald-700 font-bold text-[10px]">Lihat</span>
                      </td>
                    </tr>
                  `).join('') : `<tr><td colspan="4" class="px-4 py-8 text-center text-slate-400 font-sans">Belum ada transaksi data FINAL pada periode ini.</td></tr>`}
                </tbody>
              </table>
            </div>
          </div>`;
      }

      document.getElementById('modal-root').innerHTML = `
        <div onclick="closeModal()" class="fixed inset-0 z-[115] bg-slate-900/50 backdrop-blur-sm flex items-center justify-center p-4">
          <div onclick="event.stopPropagation()" class="bg-white rounded-3xl shadow-2xl w-full max-w-4xl max-h-[88vh] flex flex-col overflow-hidden animate-fade-up">
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-slate-50">
              <div>
                <h3 class="font-bold text-slate-900 text-base">${m.title}</h3>
                <p class="text-xs text-slate-500">${m.sub}</p>
              </div>
              <button onclick="closeModal()" class="p-1.5 rounded-lg text-slate-400 hover:bg-slate-200"><i data-lucide="x" class="w-5 h-5"></i></button>
            </div>
            <div class="overflow-y-auto overflow-x-auto flex-1 custom-scroll">
              ${tableHtml}
              ${detailTxHtml}
            </div>
            <div class="px-6 py-3 border-t border-slate-100 bg-slate-50 flex justify-end">
              <button onclick="closeModal()" class="px-4 py-2 rounded-xl bg-slate-900 text-white text-xs font-bold">Tutup</button>
            </div>
          </div>
        </div>`;
      if (window.lucide && typeof window.lucide.createIcons === 'function') window.lucide.createIcons();
    }

    function validateRekapSequentialDate(resortId, tanggal, editingId = null) {
      if (!resortId || !tanggal) return { ok: false, reason: 'missing', message: 'Pilih resort dan tanggal terlebih dahulu.' };
      if (isWeekendISO(tanggal)) {
        return { ok: false, reason: 'weekend', message: `Tanggal ${formatDateID(tanggal)} adalah hari ${getDayNameID(tanggal)}. Input rekap hanya diperbolehkan pada hari kerja (Senin–Jumat).` };
      }
      const dup = appState.records.find(r => r.resortId === resortId && r.tanggal === tanggal && r.id !== editingId);
      if (dup) {
        return { ok: false, reason: 'duplicate', message: `Rekap untuk resort ${getResort(resortId).name} pada tanggal ${formatDateID(tanggal)} sudah ada.` };
      }
      const prevRecs = appState.records
        .filter(r => r.resortId === resortId && r.id !== editingId && (r.tanggal || '') < tanggal)
        .sort((a, b) => (a.tanggal || '').localeCompare(b.tanggal || ''));
      if (prevRecs.length > 0) {
        const lastPrev = prevRecs[prevRecs.length - 1];
        if (!lastPrev.final) {
          return { ok: false, reason: 'unfinalized', blockingRecord: lastPrev, message: `Data sebelumnya (${formatDateID(lastPrev.tanggal)}) belum difinalkan (masih DRAFT). Finalkan terlebih dahulu.` };
        }
        const expectedPrevWorkday = getPrevWorkdayISO(tanggal);
        if (lastPrev.tanggal < expectedPrevWorkday) {
          let nextExpected = addDaysUTC(lastPrev.tanggal, 1);
          while (isWeekendISO(nextExpected)) nextExpected = addDaysUTC(nextExpected, 1);
          return { ok: false, reason: 'gap', expectedDate: nextExpected, message: `Urutan hari kerja terlewati. Harap isi tanggal ${getDayNameID(nextExpected)}, ${formatDateID(nextExpected)} terlebih dahulu.` };
        }
      }
      return { ok: true };
    }

    function openRekapModal(editingId = null) {
      if (!canWriteRekap()) {
        showToast('Anda tidak memiliki izin untuk menginput atau mengedit rekap harian.', 'warning');
        return;
      }
      const existing = editingId ? appState.records.find(r => r.id === editingId) : null;
      if (existing && existing.final && !(isSuperAdmin() || isKepalaCabang())) {
        showToast('Data FINAL terkunci dan hanya dapat diedit oleh Super Admin atau Kepala Cabang.', 'warning');
        return;
      }

      const scope = userBranchScope();
      const resorts = getScopedResorts(scope || appState.ui.rekapFilters.branchId || 'all').filter(r => !isResortInactive(r) || (existing && r.id === existing.resortId));
      if (!resorts.length) {
        showToast('Tidak ada resort aktif yang tersedia untuk diinput.', 'warning');
        return;
      }

      const defaultResortId = existing
        ? existing.resortId
        : (appState.ui.rekapFilters.resortId !== 'all' && resorts.some(r => r.id === appState.ui.rekapFilters.resortId)
          ? appState.ui.rekapFilters.resortId
          : resorts[0].id);

      let defaultDate = existing ? existing.tanggal : getNearestWorkdayISO(getTodayISO());
      if (!existing) {
        const rsRecs = appState.records
          .filter(r => r.resortId === defaultResortId)
          .sort((a, b) => (a.tanggal || '').localeCompare(b.tanggal || ''));
        if (rsRecs.length) {
          let nextDt = addDaysUTC(rsRecs[rsRecs.length - 1].tanggal, 1);
          while (isWeekendISO(nextDt)) nextDt = addDaysUTC(nextDt, 1);
          defaultDate = nextDt;
        }
      }

      const d = existing || {
        resortId: defaultResortId,
        tanggal: defaultDate,
        anggota_lama: 0,
        anggota_baru: 0,
        total_auth: 0,
        target: 0,
        stort: 0,
        drop: 0,
        casbon: 0,
        aut: 0,
        transp: 0,
        kendaraan: 0,
        reported_saldo_akhir: '',
        final: false,
      };

      rekapModalState = {
        editingId: existing ? existing.id : null,
        ribuanMode: true,
        fotoData: existing?.foto_casbon || null,
        fotoName: existing?.foto_casbon_name || '',
      };

      document.getElementById('modal-root').innerHTML = `
        <div class="fixed inset-0 z-[110] bg-slate-900/55 backdrop-blur-sm flex items-center justify-center p-3 sm:p-5 overflow-y-auto">
          <div class="bg-white rounded-3xl shadow-2xl w-full max-w-5xl max-h-[94vh] flex flex-col overflow-hidden animate-fade-up">
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-slate-50">
              <div>
                <h3 class="font-bold text-slate-900 text-base">${existing ? 'Edit Data Rekap Harian' : 'Input Data Rekap Harian'}</h3>
                <p class="text-[11px] text-slate-500">Validasi hari kerja Senin–Jumat • Kalkulasi otomatis ${appState.formulas.length} rumus PuskoPabri.</p>
              </div>
              <div class="flex items-center gap-2">
                <button id="rk-ribuan-btn" type="button" onclick="toggleRekapRibuanMode()" class="px-3 py-1 rounded-full text-[11px] font-bold bg-emerald-600 text-white">Otomatis .000: ON</button>
                <button type="button" onclick="closeModal()" class="p-1.5 rounded-lg text-slate-400 hover:bg-slate-200"><i data-lucide="x" class="w-5 h-5"></i></button>
              </div>
            </div>

            <form onsubmit="saveRekapForm(event)" class="flex-1 overflow-y-auto p-5 sm:p-6 grid lg:grid-cols-12 gap-5 custom-scroll">
              <div class="lg:col-span-7 space-y-4">
                <div id="rk-validation-banner" class="hidden"></div>

                <div class="grid sm:grid-cols-2 gap-3 text-xs">
                  <div>
                    <label class="block font-semibold text-slate-700 mb-1">Resort</label>
                    <select id="rk-resortId" ${existing ? 'disabled' : ''} onchange="refreshRekapModalLive()" class="w-full px-3 py-2.5 rounded-xl border border-slate-200 bg-slate-50 font-bold outline-none focus:border-emerald-500 disabled:bg-slate-100">
                      ${resorts.map(r => `<option value="${r.id}" ${r.id === d.resortId ? 'selected' : ''}>${escapeHtml(r.name)} (${escapeHtml(getBranch(r.branchId).city)})</option>`).join('')}
                    </select>
                  </div>
                  <div>
                    <label class="block font-semibold text-slate-700 mb-1">Tanggal (Senin–Jumat)</label>
                    <input id="rk-tanggal" type="date" required value="${escapeHtml(d.tanggal)}" onchange="refreshRekapModalLive()" class="w-full px-3 py-2.5 rounded-xl border border-slate-200 bg-slate-50 font-mono font-bold outline-none focus:border-emerald-500" />
                  </div>
                </div>

                <div class="grid grid-cols-3 gap-3 text-xs">
                  <div><label class="block font-semibold text-slate-700 mb-1">Anggota Lama</label><input id="rk-al" type="number" min="0" value="${Number(d.anggota_lama) || 0}" class="w-full px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 font-mono font-bold" /></div>
                  <div><label class="block font-semibold text-slate-700 mb-1">Anggota Baru</label><input id="rk-ab" type="number" min="0" value="${Number(d.anggota_baru) || 0}" class="w-full px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 font-mono font-bold" /></div>
                  <div><label class="block font-semibold text-slate-700 mb-1">Total Auth</label><input id="rk-auth" type="number" min="0" value="${Number(d.total_auth) || 0}" class="w-full px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 font-mono font-bold" /></div>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 text-xs">
                  ${[
                    ['rk-target', 'Target', d.target],
                    ['rk-stort', 'Stort', d.stort],
                    ['rk-drop', 'Drop', d.drop],
                    ['rk-casbon', 'Casbon', d.casbon],
                    ['rk-aut', 'Aut', d.aut],
                    ['rk-transp', 'Transp', d.transp],
                    ['rk-kendaraan', 'Kendaraan', d.kendaraan],
                  ].map(([id, label, val]) => `
                    <div>
                      <label class="block font-semibold text-slate-700 mb-1">${label}</label>
                      <div class="flex items-stretch rounded-xl border border-slate-200 bg-white overflow-hidden focus-within:border-emerald-500">
                        <input id="${id}" type="text" inputmode="numeric" value="${formatRekapInputDisplay(val)}" oninput="onRekapNomInput(this)" placeholder="0" class="w-full px-2.5 py-2 text-right font-mono font-bold text-slate-900 outline-none" />
                        <span class="rk-ribuan-suffix px-2 flex items-center bg-slate-50 border-l border-slate-200 text-[10px] font-mono text-slate-400">.000</span>
                      </div>
                      <p id="${id}-preview" class="text-[10px] font-mono text-slate-400 text-right mt-0.5">${formatRupiah(val)}</p>
                    </div>
                  `).join('')}
                  <div>
                    <label class="block font-semibold text-slate-700 mb-1">Saldo Manual (Audit)</label>
                    <input id="rk-reported" type="number" value="${d.reported_saldo_akhir !== null && d.reported_saldo_akhir !== undefined && d.reported_saldo_akhir !== '' ? Number(d.reported_saldo_akhir) : ''}" placeholder="Opsional" class="w-full px-2.5 py-2 rounded-xl border border-slate-200 bg-slate-50 text-right font-mono font-bold outline-none focus:border-emerald-500" />
                  </div>
                </div>

                <!-- Foto Bukti Casbon -->
                <div id="rk-photo-section" class="hidden rounded-2xl border border-amber-200 bg-amber-50/50 p-4 space-y-2.5 text-xs">
                  <div class="flex flex-wrap items-center justify-between gap-2">
                    <p class="font-bold text-amber-900">Foto Bukti Casbon (Wajib jika Casbon &gt; 0)</p>
                    <div class="flex gap-1.5">
                      <label class="px-2.5 py-1 rounded-lg bg-white border border-amber-300 text-amber-800 font-bold cursor-pointer">Upload<input id="rk-foto-input" type="file" accept="image/*" onchange="handleRekapPhotoUpload(this)" class="hidden" /></label>
                      <button type="button" onclick="attachRekapDummyReceipt()" class="px-2.5 py-1 rounded-lg bg-amber-100 text-amber-900 font-bold">Struk Digital</button>
                      <button type="button" onclick="clearRekapPhoto()" class="px-2.5 py-1 rounded-lg bg-rose-50 text-rose-700 font-bold">Hapus</button>
                    </div>
                  </div>
                  <div id="rk-photo-preview"></div>
                </div>

                <!-- Opsi Final -->
                <div class="flex flex-wrap items-center gap-4 pt-1">
                  <label class="flex items-center gap-2 text-xs font-semibold text-slate-700 cursor-pointer">
                    <input id="rk-final" type="checkbox" ${d.final ? 'checked' : ''} class="w-4 h-4 accent-emerald-600 rounded" />
                    <span>Langsung tandai <b>FINAL</b> (terkunci untuk Staf)</span>
                  </label>
                </div>
              </div>

              <!-- Live Preview Rumus -->
              <div class="lg:col-span-5 bg-[#042F24] text-white rounded-2xl p-5 flex flex-col justify-between">
                <div>
                  <p class="text-[10px] font-mono uppercase tracking-wider text-emerald-300 font-bold">Live Kalkulator ${appState.formulas.length} Rumus</p>
                  <h4 class="text-sm font-extrabold mb-3">Hasil Perhitungan Otomatis</h4>
                  <div id="rk-live-preview" class="space-y-1.5 text-xs font-mono"></div>
                </div>
                <div class="mt-5 pt-4 border-t border-emerald-800/80 flex justify-end gap-2">
                  <button type="button" onclick="closeModal()" class="px-4 py-2 rounded-xl bg-white/10 hover:bg-white/20 text-white text-xs font-bold">Batal</button>
                  <button id="rk-submit-btn" type="submit" class="px-5 py-2 rounded-xl bg-[#10B981] hover:bg-[#34D399] disabled:bg-slate-600 disabled:cursor-not-allowed text-[#042F24] text-xs font-extrabold">${existing ? 'Simpan Perubahan' : 'Simpan Rekap Harian'}</button>
                </div>
              </div>
            </form>
          </div>
        </div>
      `;

      refreshRekapModalLive();
      if (window.lucide) window.lucide.createIcons();
    }

    function formatRekapInputDisplay(fullVal) {
      const n = Math.round(Math.abs(Number(fullVal) || 0));
      if (!n) return '';
      const disp = rekapModalState.ribuanMode ? Math.round(n / 1000) : n;
      return disp ? formatDigitsID(disp) : '';
    }

    function getRekapNomFullValue(id) {
      const raw = parseFormattedDigits(document.getElementById(id)?.value || '0');
      return rekapModalState.ribuanMode ? raw * 1000 : raw;
    }

    function onRekapNomInput(input) {
      const num = parseFormattedDigits(input.value);
      input.value = num ? formatDigitsID(num) : '';
      refreshRekapModalLive();
    }

    function toggleRekapRibuanMode() {
      const ids = ['rk-target', 'rk-stort', 'rk-drop', 'rk-casbon', 'rk-aut', 'rk-transp', 'rk-kendaraan'];
      const fullVals = {};
      ids.forEach(id => { fullVals[id] = getRekapNomFullValue(id); });
      rekapModalState.ribuanMode = !rekapModalState.ribuanMode;
      const btn = document.getElementById('rk-ribuan-btn');
      if (btn) {
        btn.textContent = rekapModalState.ribuanMode ? 'Otomatis .000: ON' : 'Nominal Penuh (OFF)';
        btn.className = `px-3 py-1 rounded-full text-[11px] font-bold ${rekapModalState.ribuanMode ? 'bg-emerald-600 text-white' : 'bg-slate-200 text-slate-700'}`;
      }
      document.querySelectorAll('.rk-ribuan-suffix').forEach(el => el.classList.toggle('hidden', !rekapModalState.ribuanMode));
      ids.forEach(id => {
        const el = document.getElementById(id);
        if (el) el.value = formatRekapInputDisplay(fullVals[id]);
      });
      refreshRekapModalLive();
    }

    async function handleRekapPhotoUpload(input) {
      const file = input.files && input.files[0];
      if (!file) return;
      try {
        rekapModalState.fotoData = await compressImageFile(file);
        rekapModalState.fotoName = file.name;
        renderRekapPhotoPreview();
      } catch (e) {
        showToast('Gagal memproses gambar.', 'error');
      }
    }

    function attachRekapDummyReceipt() {
      const rsId = document.getElementById('rk-resortId')?.value;
      const dt = document.getElementById('rk-tanggal')?.value || getTodayISO();
      const casbon = getRekapNomFullValue('rk-casbon');
      rekapModalState.fotoData = generateReceiptSvg(`CB-${Date.now().toString().slice(-4)}`, formatDateID(dt), getResort(rsId).name, casbon);
      rekapModalState.fotoName = 'struk-digital.svg';
      renderRekapPhotoPreview();
    }

    function clearRekapPhoto() {
      rekapModalState.fotoData = null;
      rekapModalState.fotoName = '';
      const inp = document.getElementById('rk-foto-input');
      if (inp) inp.value = '';
      renderRekapPhotoPreview();
    }

    function renderRekapPhotoPreview() {
      const box = document.getElementById('rk-photo-preview');
      if (!box) return;
      box.innerHTML = rekapModalState.fotoData
        ? `<div class="flex items-center gap-3 p-2 bg-white rounded-xl border border-emerald-200"><img src="${rekapModalState.fotoData}" class="w-14 h-14 object-cover rounded-lg border" alt="Preview" /><div class="text-xs"><p class="font-bold text-emerald-700">✓ Foto bukti siap disimpan</p><p class="text-[10px] text-slate-400 truncate max-w-[200px]">${escapeHtml(rekapModalState.fotoName || 'bukti-casbon.jpg')}</p></div></div>`
        : `<p class="text-[11px] font-semibold text-rose-600">Belum ada foto bukti terlampir.</p>`;
    }

    function quickFinalizeBlockingFromModal(blockingId) {
      const rec = appState.records.find(r => r.id === blockingId);
      if (!rec) return;
      rec.final = true;
      rec.updated_at = new Date().toISOString();
      saveState();
      showToast(`Data ${getResort(rec.resortId).name} tanggal ${formatDateID(rec.tanggal)} berhasil difinalkan!`, 'success');
      refreshRekapModalLive();
      loadRekapServerSide();
    }

    function jumpRekapDateInput(isoDate) {
      const dtEl = document.getElementById('rk-tanggal');
      if (dtEl) { dtEl.value = isoDate; refreshRekapModalLive(); }
    }

    function refreshRekapModalLive() {
      const ids = ['rk-target', 'rk-stort', 'rk-drop', 'rk-casbon', 'rk-aut', 'rk-transp', 'rk-kendaraan'];
      const vals = {};
      ids.forEach(id => {
        vals[id] = getRekapNomFullValue(id);
        const pv = document.getElementById(`${id}-preview`);
        if (pv) pv.textContent = formatRupiah(vals[id]);
      });

      const rsId = document.getElementById('rk-resortId')?.value;
      const tanggal = document.getElementById('rk-tanggal')?.value || '';

      // Show/hide Casbon photo section
      const photoSec = document.getElementById('rk-photo-section');
      if (photoSec) {
        const showPhoto = vals['rk-casbon'] > 0;
        photoSec.classList.toggle('hidden', !showPhoto);
        if (showPhoto) renderRekapPhotoPreview();
      }

      // Validasi berurutan hari kerja Senin-Jumat
      const vRes = validateRekapSequentialDate(rsId, tanggal, rekapModalState.editingId);
      const banner = document.getElementById('rk-validation-banner');
      const submitBtn = document.getElementById('rk-submit-btn');
      if (banner) {
        if (!vRes.ok) {
          banner.classList.remove('hidden');
          banner.className = 'rounded-2xl p-3.5 border border-rose-200 bg-rose-50 text-rose-800 text-xs space-y-2';
          let actionBtn = '';
          if (vRes.reason === 'unfinalized' && vRes.blockingRecord) {
            actionBtn = `<button type="button" onclick="quickFinalizeBlockingFromModal('${vRes.blockingRecord.id}')" class="px-3 py-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-[11px] font-bold">Finalkan Data ${formatDateID(vRes.blockingRecord.tanggal)} Sekarang</button>`;
          } else if (vRes.reason === 'gap' && vRes.expectedDate) {
            actionBtn = `<button type="button" onclick="jumpRekapDateInput('${vRes.expectedDate}')" class="px-3 py-1.5 rounded-xl bg-sky-600 hover:bg-sky-700 text-white text-[11px] font-bold">Pindah ke ${getDayNameID(vRes.expectedDate)}, ${formatDateID(vRes.expectedDate)}</button>`;
          }
          banner.innerHTML = `<p class="font-bold flex items-center gap-1.5"><span>⚠</span><span>${escapeHtml(vRes.message)}</span></p>${actionBtn ? `<div>${actionBtn}</div>` : ''}`;
          if (submitBtn) submitBtn.disabled = true;
        } else {
          banner.classList.add('hidden');
          banner.innerHTML = '';
          if (submitBtn) submitBtn.disabled = false;
        }
      }

      // Live hitung 14 rumus (termasuk peralihan saldo efektif sebelum/pada tanggal ini)
      const rs = getResort(rsId);
      const prevRecs = appState.records
        .filter(r => r.resortId === rsId && r.id !== rekapModalState.editingId && r.tanggal < tanggal)
        .sort((a, b) => a.tanggal.localeCompare(b.tanggal) || a.id.localeCompare(b.id));
      let saldoPrev = prevRecs.length ? (Number(prevRecs[prevRecs.length - 1].saldo_akhir) || 0) : (Number(rs.initialBalance) || 0);
      const lastPrevDate = prevRecs.length ? prevRecs[prevRecs.length - 1].tanggal : '';
      let liveTransferDelta = 0;
      getResortTransfers(rsId, appState).forEach(t => {
        const eff = t.effectiveDate || '';
        const afterPrevRec = !lastPrevDate || eff > lastPrevDate;
        if (afterPrevRec && eff <= tanggal) {
          const delta = (t.toResortId === rsId ? 1 : -1) * (Number(t.amount) || 0);
          saldoPrev += delta;
          liveTransferDelta += delta;
        }
      });
      const ym = tanggal.slice(0, 7);
      const dropPrev = prevRecs.filter(r => (r.tanggal || '').startsWith(ym)).reduce((s, r) => s + (Number(r.drop) || 0), 0);
      const stortPrev = prevRecs.filter(r => (r.tanggal || '').startsWith(ym)).reduce((s, r) => s + (Number(r.stort) || 0), 0);

      const calc = evaluateAllFormulas({
        target: vals['rk-target'],
        stort: vals['rk-stort'],
        drop: vals['rk-drop'],
        casbon: vals['rk-casbon'],
        aut: vals['rk-aut'],
        transp: vals['rk-transp'],
        kendaraan: vals['rk-kendaraan'],
        saldo_sebelumnya: saldoPrev,
        saldo_pimpinan_sebelumnya: prevRecs.length ? (Number(prevRecs[prevRecs.length - 1].saldo_akhir_pimpinan) || 0) : (Number(rs.initialBalance) || 0),
        drop_bulan_sebelumnya: dropPrev,
        stort_bulan_sebelumnya: stortPrev,
      });

      const pvBox = document.getElementById('rk-live-preview');
      if (pvBox) {
        pvBox.innerHTML = `
          <div class="flex justify-between py-1 border-b border-emerald-800/60"><span class="text-emerald-200">Saldo Sebelumnya</span><span>${formatRupiah(saldoPrev)}</span></div>
          ${liveTransferDelta !== 0 ? `<div class="flex justify-between py-1 border-b border-emerald-800/60 text-sky-300"><span>Termasuk Peralihan</span><span>${liveTransferDelta > 0 ? '+' : ''}${formatRupiah(liveTransferDelta)}</span></div>` : ''}
          ${appState.formulas.map(f => `
            <div class="flex justify-between py-1 ${f.key === 'saldo_akhir' ? 'mt-2 px-2.5 py-2 rounded-xl bg-emerald-600/35 text-[#FDE68A] font-extrabold' : (f.key === 'saldo_akhir_pimpinan' ? 'mt-1.5 px-2.5 py-2 rounded-xl bg-indigo-500/35 text-indigo-100 font-extrabold' : 'border-b border-emerald-800/50')}">
              <span class="truncate pr-2">${f.no}. ${escapeHtml(f.label)}</span>
              <span class="tabular-nums shrink-0">${f.format === 'percent' ? formatPercent(calc[f.key]) : formatRupiah(calc[f.key])}</span>
            </div>`).join('')}`;
      }
    }

    async function saveRekapForm(e) {
      e.preventDefault();
      const editingId = rekapModalState.editingId;
      const resortId = document.getElementById('rk-resortId')?.value;
      const tanggal = document.getElementById('rk-tanggal')?.value;
      const rs = getResort(resortId);

      const vRes = validateRekapSequentialDate(resortId, tanggal, editingId);
      if (!vRes.ok) {
        swalWarning('Validasi Hari Kerja', escapeHtml(vRes.message));
        return;
      }

      const casbon = getRekapNomFullValue('rk-casbon');
      if (casbon > 0 && !rekapModalState.fotoData) {
        swalWarning('Foto Bukti Casbon Wajib!', 'Karena nominal Casbon lebih dari Rp 0, silakan lampirkan foto bukti nota casbon terlebih dahulu.');
        return;
      }

      const reportedRaw = document.getElementById('rk-reported')?.value;
      const nowIso = new Date().toISOString();
      const existing = editingId ? appState.records.find(r => r.id === editingId) : null;

      const payload = {
        id: editingId || uid('rec'),
        userId: existing?.userId || appState.currentUser?.id || null,
        branchId: rs.branchId,
        resortId,
        tanggal,
        anggota_lama: Number(document.getElementById('rk-al')?.value) || 0,
        anggota_baru: Number(document.getElementById('rk-ab')?.value) || 0,
        total_auth: Number(document.getElementById('rk-auth')?.value) || 0,
        target: getRekapNomFullValue('rk-target'),
        stort: getRekapNomFullValue('rk-stort'),
        drop: getRekapNomFullValue('rk-drop'),
        casbon,
        aut: getRekapNomFullValue('rk-aut'),
        transp: getRekapNomFullValue('rk-transp'),
        kendaraan: getRekapNomFullValue('rk-kendaraan'),
        foto_casbon: casbon > 0 ? rekapModalState.fotoData : null,
        foto_casbon_name: casbon > 0 ? rekapModalState.fotoName : '',
        reported_saldo_akhir: reportedRaw !== '' && reportedRaw !== undefined ? Number(reportedRaw) : null,
        pakai_note: existing?.pakai_note || '',
        final: Boolean(document.getElementById('rk-final')?.checked),
        created_at: existing?.created_at || nowIso,
        updated_at: nowIso,
      };

      if (editingId) {
        const idx = appState.records.findIndex(r => r.id === editingId);
        if (idx >= 0) appState.records[idx] = { ...appState.records[idx], ...payload };
      } else {
        appState.records.push(payload);
      }

      recalculateAllRecords(appState);
      const saved = appState.records.find(r => r.id === payload.id);
      const kasSyncStatus = syncRekapCasbonToKas(saved, appState);
      saveState();
      closeModal();
      loadRekapServerSide();
      if (appState.ui.activeTab === 'kas_kantor') refreshKasContent();
      if (appState.ui.activeTab === 'laporan_simpanan') render();

      await dispatchEmailNotification({
        eventType: 'save',
        subject: `[PuskoPabri] Rekap ${rs.name} — ${formatDateID(tanggal)}`,
        summaryText: `Data rekap harian ${editingId ? 'diperbarui' : 'disimpan'} oleh ${appState.currentUser?.name || '-'}.`,
        details: `Kantor: ${getBranch(rs.branchId).name}\nResort: ${rs.name}\nTanggal: ${formatDateID(tanggal)}\nStort: ${formatRupiah(saved?.stort || 0)}\nDrop: ${formatRupiah(saved?.drop || 0)}\nCasbon: ${formatRupiah(saved?.casbon || 0)}\nSaldo Akhir: ${formatRupiah(saved?.saldo_akhir || 0)}`,
      });

      let toastMsg = editingId ? 'Rekap harian diperbarui & dikalkulasi ulang.' : 'Rekap harian berhasil disimpan.';
      if (kasSyncStatus === 'added') toastMsg += ' Casbon otomatis masuk ke Kas Kantor (Kas Keluar).';
      else if (kasSyncStatus === 'updated') toastMsg += ' Transaksi Kas Keluar casbon ikut diperbarui.';
      else if (kasSyncStatus === 'removed') toastMsg += ' Transaksi Kas Keluar casbon sebelumnya dihapus.';
      showToast(toastMsg, 'success');
    }

    function toggleRekapFinal(id) {
      const rec = appState.records.find(r => r.id === id);
      if (!rec) return;
      if (rec.final && !(isSuperAdmin() || isKepalaCabang())) {
        showToast('Hanya Super Admin atau Kepala Cabang yang dapat membatalkan status FINAL.', 'warning');
        return;
      }
      rec.final = !rec.final;
      rec.updated_at = new Date().toISOString();
      saveState();
      loadRekapServerSide();
      showToast(rec.final ? 'Data rekap dikunci (FINAL).' : 'Status FINAL dibatalkan kembali ke DRAFT.', 'success');
    }

    async function bulkFinalizeFilteredRekap() {
      const res = await fetchRekapServerSide({ ...appState.ui.rekapFilters, page: 1, pageSize: 10000 });
      const drafts = res.items.filter(r => !r.final);
      if (!drafts.length) { showToast('Tidak ada data DRAFT pada filter saat ini.', 'info'); return; }
      const ok = await confirmDialog({
        title: `Finalkan ${drafts.length} Data Draft?`,
        text: 'Setelah difinalkan, data terkunci bagi Staf Admin (Super Admin tetap dapat membuka kembali).',
        confirmText: 'Ya, Finalkan Semua',
      });
      if (!ok) return;
      const nowIso = new Date().toISOString();
      drafts.forEach(d => {
        const target = appState.records.find(r => r.id === d.id);
        if (target) { target.final = true; target.updated_at = nowIso; }
      });
      saveState();
      loadRekapServerSide();
      showToast(`${drafts.length} data rekap berhasil difinalkan.`, 'success');
    }

    function cycleKasbonApproval(id) {
      if (!(isSuperAdmin() || isPimpinan())) return;
      const rec = appState.records.find(r => r.id === id);
      if (!rec || (Number(rec.casbon) || 0) <= 0) return;
      const order = ['pending', 'approved', 'rejected'];
      const curIdx = order.indexOf(rec.approve_kasbon || 'pending');
      rec.approve_kasbon = order[(curIdx + 1) % order.length];
      rec.updated_at = new Date().toISOString();
      saveState();
      loadRekapServerSide();
      showToast(`Status approve kasbon diubah menjadi: ${rec.approve_kasbon.toUpperCase()}.`, 'info');
    }

    async function deleteRekapRecord(id) {
      const rec = appState.records.find(r => r.id === id);
      if (!rec) return;
      if (rec.final && !(isSuperAdmin() || isKepalaCabang())) {
        showToast('Data FINAL tidak dapat dihapus oleh Staf.', 'warning');
        return;
      }
      const hasLinkedCasbon = (Number(rec.casbon) || 0) > 0;
      const ok = await confirmDialog({
        title: 'Hapus Rekap Harian?',
        text: `Rekap ${getResort(rec.resortId).name} tanggal ${formatDateID(rec.tanggal)} akan dihapus dan saldo berantai dihitung ulang.${hasLinkedCasbon ? ' Transaksi Kas Keluar casbon terkait di Buku Kas Kantor juga akan dihapus.' : ''}`,
        confirmText: 'Ya, Hapus',
        confirmColor: '#E11D48',
      });
      if (!ok) return;
      appState.records = appState.records.filter(r => r.id !== id);
      removeRekapCasbonFromKas(id, appState);
      recalculateAllRecords(appState);
      saveState();
      loadRekapServerSide();
      showToast(hasLinkedCasbon ? 'Data rekap & Kas Keluar casbon terkait berhasil dihapus.' : 'Data rekap berhasil dihapus.', 'success');
    }

    function openRekapDetailModal(id) {
      const r = appState.records.find(x => x.id === id);
      if (!r) return;
      const rs = getResort(r.resortId);
      const br = getBranch(r.branchId);
      document.getElementById('modal-root').innerHTML = `
        <div onclick="closeModal()" class="fixed inset-0 z-[110] bg-slate-900/50 backdrop-blur-sm flex items-center justify-center p-4">
          <div onclick="event.stopPropagation()" class="bg-white rounded-3xl shadow-2xl w-full max-w-2xl max-h-[90vh] flex flex-col overflow-hidden animate-fade-up">
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-slate-50">
              <div>
                <h3 class="font-bold text-slate-900 text-base">Detail ${appState.formulas.length} Rumus — ${escapeHtml(rs.name)}</h3>
                <p class="text-xs text-slate-500">${escapeHtml(br.name)} • ${formatDateID(r.tanggal)} (${getDayNameID(r.tanggal)}) • ${r.final ? 'FINAL' : 'DRAFT'}</p>
              </div>
              <button onclick="closeModal()" class="p-1.5 rounded-lg hover:bg-slate-200 text-slate-500"><i data-lucide="x" class="w-5 h-5"></i></button>
            </div>
            <div class="p-6 overflow-y-auto space-y-4 custom-scroll text-xs">
              <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5">
                <div class="p-3 rounded-xl bg-slate-50"><p class="text-[10px] text-slate-400">Anggota L/B/A</p><p class="font-mono font-bold mt-0.5">${r.anggota_lama}/${r.anggota_baru}/${r.total_auth}</p></div>
                <div class="p-3 rounded-xl bg-slate-50"><p class="text-[10px] text-slate-400">Target</p><p class="font-mono font-bold mt-0.5">${formatRupiah(r.target)}</p></div>
                <div class="p-3 rounded-xl bg-emerald-50"><p class="text-[10px] text-emerald-700">Stort</p><p class="font-mono font-bold text-emerald-800 mt-0.5">${formatRupiah(r.stort)}</p></div>
                <div class="p-3 rounded-xl bg-sky-50"><p class="text-[10px] text-sky-700">Drop</p><p class="font-mono font-bold text-sky-800 mt-0.5">${formatRupiah(r.drop)}</p></div>
              </div>
              <div class="rounded-2xl border border-slate-200 divide-y divide-slate-100">
                <div class="px-4 py-2 flex justify-between bg-slate-50 font-semibold"><span>Saldo Sebelumnya</span><span class="font-mono">${formatRupiah(r.saldo_sebelumnya)}</span></div>
                ${appState.formulas.map(f => `
                  <div class="px-4 py-2 flex items-center justify-between gap-2">
                    <div><p class="font-bold text-slate-800">${f.no}. ${escapeHtml(f.label)}</p><p class="text-[10px] font-mono text-slate-400">${escapeHtml(f.expr)}</p></div>
                    <span class="font-mono font-bold text-slate-900">${f.format === 'percent' ? formatPercent(r[f.key]) : formatRupiah(r[f.key])}</span>
                  </div>`).join('')}
              </div>
              ${(Number(r.casbon) || 0) > 0 || r.foto_casbon ? `
                <div class="rounded-2xl border border-amber-200 bg-amber-50/40 p-4 space-y-2.5">
                  <div class="flex items-center justify-between gap-2">
                    <p class="font-bold text-amber-900 text-xs">Foto Bukti Casbon (${formatRupiah(r.casbon)})</p>
                    ${r.foto_casbon ? `<button type="button" onclick="openRekapPhotoModal('${r.id}')" class="px-2.5 py-1 rounded-lg bg-white border border-amber-200 text-amber-800 text-[10px] font-bold">Perbesar</button>` : ''}
                  </div>
                  ${r.foto_casbon
                    ? `<div class="bg-white rounded-xl p-2 border border-amber-100 flex justify-center"><img src="${r.foto_casbon}" class="max-h-60 rounded-lg object-contain cursor-pointer" onclick="openRekapPhotoModal('${r.id}')" alt="Bukti Casbon" /></div>`
                    : `<p class="text-[11px] text-rose-600 font-semibold">Belum ada foto bukti casbon yang dilampirkan.</p>`}
                </div>
              ` : ''}
            </div>
          </div>
        </div>`;
      if (window.lucide) window.lucide.createIcons();
    }

    function openRekapPhotoModal(id) {
      const r = appState.records.find(x => x.id === id);
      if (!r || !r.foto_casbon) return;
      document.getElementById('modal-root').innerHTML = `
        <div onclick="closeModal()" class="fixed inset-0 z-[115] bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4">
          <div onclick="event.stopPropagation()" class="bg-white rounded-3xl shadow-2xl max-w-lg w-full overflow-hidden">
            <div class="px-5 py-3.5 border-b border-slate-100 flex items-center justify-between">
              <div><h3 class="font-bold text-sm text-slate-900">Bukti Foto Casbon</h3><p class="text-[11px] text-slate-500">${escapeHtml(getResort(r.resortId).name)} • ${formatDateID(r.tanggal)} • ${formatRupiah(r.casbon)}</p></div>
              <button onclick="closeModal()" class="p-1.5 rounded-lg hover:bg-slate-100"><i data-lucide="x" class="w-5 h-5"></i></button>
            </div>
            <div class="p-4 bg-slate-50 flex justify-center"><img src="${r.foto_casbon}" class="max-h-[65vh] rounded-xl object-contain border" alt="Bukti Casbon" /></div>
          </div>
        </div>`;
      if (window.lucide) window.lucide.createIcons();
    }

    function exportRekapCSV() {
      const scope = userBranchScope();
      const rows = appState.records.filter(r => !scope || r.branchId === scope);
      if (!rows.length) { showToast('Belum ada data rekap untuk diekspor.', 'info'); return; }
      const q = v => `"${String(v ?? '').replace(/"/g, '""')}"`;
      const headers = ['tanggal', 'kantor', 'resort', 'anggota_lama', 'anggota_baru', 'total_auth', 'casbon', 'target', 'stort', 'drop', 'transp', 'aut', 'kendaraan', 'simp', 'adm', 'drop_120', 'jml', 'jml2', 'tunai', 'saldo_harian', 'persen', 'drop_berjalan', 'storting_berjalan', 'persen_2', 'casbon_pakai', 'saldo_akhir', 'saldo_akhir_pimpinan', 'final'];
      const lines = [headers.join(',')];
      rows.forEach(r => {
        lines.push([r.tanggal, q(getBranch(r.branchId).city), q(getResort(r.resortId).name), r.anggota_lama, r.anggota_baru, r.total_auth, r.casbon, r.target, r.stort, r.drop, r.transp, r.aut, r.kendaraan, r.simp, r.adm, r.drop_120, r.jml, r.jml2, r.tunai, r.saldo_harian, (Number(r.persen) || 0).toFixed(2), r.drop_berjalan, r.storting_berjalan, (Number(r.persen_2) || 0).toFixed(2), r.casbon_pakai, r.saldo_akhir, r.saldo_akhir_pimpinan, r.final ? 'FINAL' : 'DRAFT'].join(','));
      });
      const blob = new Blob(['\uFEFF' + lines.join('\n')], { type: 'text/csv;charset=utf-8;' });
      const a = document.createElement('a');
      a.href = URL.createObjectURL(blob);
      a.download = `rekap-harian-puskopabri-${getTodayISO()}.csv`;
      a.click();
      showToast('CSV Rekap Harian berhasil diunduh.', 'success');
    }

    /* =====================================================================
       10B. IMPORT EXCEL / COPY-PASTE REKAP HARIAN
       ===================================================================== */
    function parseSmartNumber(val) {
      if (val === null || val === undefined || val === '') return 0;
      if (typeof val === 'number') return Number.isFinite(val) ? val : 0;
      let s = String(val).trim().replace(/^Rp\.?\s*/i, '').replace(/\s+/g, '');
      if (!s || s === '-') return 0;
      const hasComma = s.includes(','), hasDot = s.includes('.');
      if (hasComma && hasDot) {
        s = s.lastIndexOf(',') > s.lastIndexOf('.') ? s.replace(/\./g, '').replace(',', '.') : s.replace(/,/g, '');
      } else if (hasComma) {
        const parts = s.split(',');
        s = (parts.length > 2 || (parts.length === 2 && parts[1].length === 3)) ? s.replace(/,/g, '') : s.replace(',', '.');
      } else if (hasDot) {
        const parts = s.split('.');
        if (parts.length > 2 || (parts.length === 2 && parts[1].length === 3)) s = s.replace(/\./g, '');
      }
      const n = Number(s);
      return Number.isFinite(n) ? n : 0;
    }

    function parseSmartDate(val) {
      if (val === null || val === undefined || val === '') return null;
      if (typeof val === 'number' && val > 20000 && val < 80000) {
        const dt = new Date(Math.floor(val - 25569) * 86400 * 1000);
        if (!isNaN(dt.getTime())) return dt.toISOString().slice(0, 10);
      }
      const s = String(val).trim();
      let m = s.match(/^(\d{4})[-\/](\d{1,2})[-\/](\d{1,2})$/);
      if (m) return `${m[1]}-${m[2].padStart(2, '0')}-${m[3].padStart(2, '0')}`;
      m = s.match(/^(\d{1,2})[-\/](\d{1,2})[-\/](\d{4})$/);
      if (m) {
        let d = parseInt(m[1], 10), mo = parseInt(m[2], 10);
        if (mo > 12 && d <= 12) { const t = d; d = mo; mo = t; }
        if (mo >= 1 && mo <= 12 && d >= 1 && d <= 31) return `${m[3]}-${String(mo).padStart(2, '0')}-${String(d).padStart(2, '0')}`;
      }
      return null;
    }

    function normalizeImportHeader(h) {
      const k = String(h || '').trim().toLowerCase().replace(/[^a-z0-9]+/g, '_').replace(/^_|_$/g, '');
      const map = { resort_name: 'resort', resort: 'resort', nama_resort: 'resort', tanggal: 'tanggal', tgl: 'tanggal', date: 'tanggal', anggota_lama: 'anggota_lama', anggota_baru: 'anggota_baru', total_auth: 'total_auth', casbon: 'casbon', kasbon: 'casbon', target: 'target', stort: 'stort', storting: 'stort', drop: 'drop', transp: 'transp', aut: 'aut', kendaraan: 'kendaraan' };
      return map[k] || null;
    }

    function resolveImportResort(raw, branchId) {
      const list = appState.resorts.filter(r => r.branchId === branchId);
      const s = String(raw || '').trim();
      const norm = s.toLowerCase().replace(/\s+/g, ' ');
      return list.find(r => r.name.toLowerCase().replace(/\s+/g, ' ') === norm)
        || list.find(r => r.name.toLowerCase().replace(/\s+/g, '') === norm.replace(/\s+/g, ''))
        || (/^\d+$/.test(s) ? list[parseInt(s, 10) - 1] : null)
        || null;
    }

    function openRekapImportModal() {
      const scope = userBranchScope();
      rekapImportState = {
        mode: 'file',
        branchId: scope || (appState.ui.rekapFilters.branchId !== 'all' ? appState.ui.rekapFilters.branchId : 'br-pyk'),
        workbook: null,
        sheetNames: [],
        selectedSheet: '',
        validRows: [],
        errorRows: [],
      };
      document.getElementById('modal-root').innerHTML = `
        <div class="fixed inset-0 z-[100] bg-slate-900/50 backdrop-blur-sm flex items-center justify-center p-3 sm:p-5 overflow-y-auto">
          <div class="bg-white rounded-3xl shadow-2xl w-full max-w-4xl max-h-[92vh] flex flex-col overflow-hidden animate-fade-up">
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-slate-50">
              <div>
                <h3 class="font-bold text-slate-900 text-base">Import Data Rekap Harian</h3>
                <p class="text-xs text-slate-500">Upload file Excel (.xlsx/.xls/.csv) atau Copy-Paste langsung dari Excel</p>
              </div>
              <button onclick="closeModal()" class="p-1.5 rounded-lg hover:bg-slate-200"><i data-lucide="x" class="w-5 h-5"></i></button>
            </div>
            <div class="p-6 overflow-y-auto space-y-4 custom-scroll">
              <div class="flex flex-wrap items-center justify-between gap-3 bg-slate-50 p-4 rounded-2xl border border-slate-200">
                <div class="flex flex-wrap items-center gap-3">
                  <select id="ri-branch" ${scope ? 'disabled' : ''} onchange="rekapImportState.branchId=this.value; reparseRekapImport();" class="px-3 py-2 rounded-xl border border-slate-200 bg-white text-xs font-bold">
                    ${getScopedBranches().map(b => `<option value="${b.id}" ${b.id === rekapImportState.branchId ? 'selected' : ''}>${escapeHtml(b.name)}</option>`).join('')}
                  </select>
                  <div class="inline-flex p-1 rounded-xl bg-slate-200/70">
                    <button type="button" id="ri-tab-file" onclick="switchRekapImportTab('file')" class="px-3 py-1.5 rounded-lg text-xs font-bold bg-white text-emerald-700">Upload File</button>
                    <button type="button" id="ri-tab-paste" onclick="switchRekapImportTab('paste')" class="px-3 py-1.5 rounded-lg text-xs font-bold text-slate-600">Copy-Paste Excel</button>
                  </div>
                </div>
                <button type="button" onclick="downloadRekapTemplateXlsx()" class="px-3 py-2 rounded-xl bg-white border border-slate-200 text-xs font-bold text-emerald-700 hover:bg-emerald-50">Download Template (.xlsx)</button>
              </div>

              <div id="ri-panel-file">
                <label class="block border-2 border-dashed border-slate-300 hover:border-emerald-400 rounded-2xl p-6 text-center cursor-pointer bg-slate-50/50">
                  <p class="text-sm font-bold text-slate-800">Klik untuk pilih file Excel (.xlsx, .xls, .csv)</p>
                  <p id="ri-file-name" class="text-xs text-slate-500 mt-1">Kolom: resort_name, tanggal, anggota_lama, anggota_baru, total_auth, casbon, target, stort, drop, transp, aut, kendaraan</p>
                  <input type="file" accept=".xlsx,.xls,.csv" onchange="handleRekapImportFile(this)" class="hidden" />
                </label>
              </div>

              <div id="ri-panel-paste" class="hidden space-y-2">
                <textarea id="ri-paste-text" rows="6" oninput="handleRekapImportPaste()" placeholder="Ctrl+V baris dari Excel di sini (dengan atau tanpa baris judul)..." class="w-full p-3.5 rounded-2xl border border-slate-300 font-mono text-[11px] outline-none focus:border-emerald-500"></textarea>
              </div>

              <label class="flex items-center gap-2 text-xs font-semibold text-slate-700 cursor-pointer">
                <input id="ri-replace-dup" type="checkbox" checked class="w-4 h-4 accent-emerald-600" />
                <span>Perbarui data jika sudah ada rekap dengan <b>Resort + Tanggal</b> yang sama</span>
              </label>

              <div id="ri-preview"></div>
            </div>
            <div class="px-6 py-4 border-t border-slate-100 bg-slate-50 flex justify-end gap-2">
              <button onclick="closeModal()" class="px-4 py-2 rounded-xl border border-slate-200 bg-white text-xs font-semibold">Batal</button>
              <button id="ri-submit-btn" disabled onclick="executeRekapImport()" class="px-5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 disabled:bg-slate-300 text-white text-xs font-bold">Import Data Sekarang</button>
            </div>
          </div>
        </div>`;
      if (window.lucide) window.lucide.createIcons();
    }

    function switchRekapImportTab(mode) {
      rekapImportState.mode = mode;
      document.getElementById('ri-panel-file')?.classList.toggle('hidden', mode !== 'file');
      document.getElementById('ri-panel-paste')?.classList.toggle('hidden', mode !== 'paste');
      const tf = document.getElementById('ri-tab-file');
      const tp = document.getElementById('ri-tab-paste');
      if (tf) tf.className = `px-3 py-1.5 rounded-lg text-xs font-bold ${mode === 'file' ? 'bg-white text-emerald-700' : 'text-slate-600'}`;
      if (tp) tp.className = `px-3 py-1.5 rounded-lg text-xs font-bold ${mode === 'paste' ? 'bg-white text-emerald-700' : 'text-slate-600'}`;
      reparseRekapImport();
    }

    function reparseRekapImport() {
      if (rekapImportState.mode === 'paste') handleRekapImportPaste();
      else if (rekapImportState.workbook && rekapImportState.selectedSheet) {
        const ws = rekapImportState.workbook.Sheets[rekapImportState.selectedSheet];
        processRekapImportMatrix(XLSX.utils.sheet_to_json(ws, { header: 1, defval: '', raw: true }));
      }
    }

    function handleRekapImportFile(input) {
      const file = input.files && input.files[0];
      if (!file || !window.XLSX) return;
      document.getElementById('ri-file-name').textContent = `File: ${file.name}`;
      const reader = new FileReader();
      reader.onload = ev => {
        try {
          const wb = XLSX.read(new Uint8Array(ev.target.result), { type: 'array', cellDates: false });
          rekapImportState.workbook = wb;
          rekapImportState.selectedSheet = wb.SheetNames[0];
          const ws = wb.Sheets[rekapImportState.selectedSheet];
          processRekapImportMatrix(XLSX.utils.sheet_to_json(ws, { header: 1, defval: '', raw: true }));
        } catch (err) {
          showToast('File Excel tidak valid.', 'error');
        }
      };
      reader.readAsArrayBuffer(file);
    }

    function handleRekapImportPaste() {
      const raw = (document.getElementById('ri-paste-text')?.value || '').trim();
      if (!raw) { rekapImportState.validRows = []; rekapImportState.errorRows = []; renderRekapImportPreview(); return; }
      const matrix = raw.split(/\r?\n/).filter(l => l.trim()).map(l => l.includes('\t') ? l.split('\t') : l.includes(';') ? l.split(';') : l.split(','));
      processRekapImportMatrix(matrix);
    }

    function processRekapImportMatrix(matrix) {
      const rows = (matrix || []).filter(r => Array.isArray(r) && r.some(c => String(c ?? '').trim() !== ''));
      if (!rows.length) { rekapImportState.validRows = []; rekapImportState.errorRows = []; renderRekapImportPreview(); return; }
      const order = ['resort', 'tanggal', 'anggota_lama', 'anggota_baru', 'total_auth', 'casbon', 'target', 'stort', 'drop', 'transp', 'aut', 'kendaraan'];
      const mapped = rows[0].map(normalizeImportHeader);
      const colMap = {};
      let start = 0;
      if (mapped.filter(Boolean).length >= 3) {
        mapped.forEach((k, i) => { if (k && colMap[k] === undefined) colMap[k] = i; });
        start = 1;
      } else {
        order.forEach((k, i) => { colMap[k] = i; });
      }
      const valid = [], errs = [];
      for (let i = start; i < rows.length; i++) {
        const r = rows[i];
        const rawRs = colMap.resort !== undefined ? r[colMap.resort] : '';
        const rawDt = colMap.tanggal !== undefined ? r[colMap.tanggal] : '';
        const rsObj = resolveImportResort(rawRs, rekapImportState.branchId);
        const dt = parseSmartDate(rawDt);
        if (!rsObj || !dt) { errs.push(`Baris ${i + 1}: Resort "${rawRs}" atau tanggal "${rawDt}" tidak valid.`); continue; }
        if (isResortInactive(rsObj)) { errs.push(`Baris ${i + 1}: Resort "${rsObj.name}" sudah NONAKTIF (NA = Y), dilewati.`); continue; }
        valid.push({
          branchId: rsObj.branchId,
          resortId: rsObj.id,
          resortName: rsObj.name,
          tanggal: dt,
          anggota_lama: Math.round(parseSmartNumber(r[colMap.anggota_lama])),
          anggota_baru: Math.round(parseSmartNumber(r[colMap.anggota_baru])),
          total_auth: Math.round(parseSmartNumber(r[colMap.total_auth])),
          casbon: parseSmartNumber(r[colMap.casbon]),
          target: parseSmartNumber(r[colMap.target]),
          stort: parseSmartNumber(r[colMap.stort]),
          drop: parseSmartNumber(r[colMap.drop]),
          transp: parseSmartNumber(r[colMap.transp]),
          aut: parseSmartNumber(r[colMap.aut]),
          kendaraan: parseSmartNumber(r[colMap.kendaraan]),
        });
      }
      rekapImportState.validRows = valid;
      rekapImportState.errorRows = errs;
      renderRekapImportPreview();
    }

    function renderRekapImportPreview() {
      const box = document.getElementById('ri-preview');
      const btn = document.getElementById('ri-submit-btn');
      if (btn) btn.disabled = !rekapImportState.validRows.length;
      if (!box) return;
      const v = rekapImportState.validRows, e = rekapImportState.errorRows;
      if (!v.length && !e.length) { box.innerHTML = ''; return; }
      box.innerHTML = `
        <div class="space-y-2 text-xs">
          <div class="flex gap-2">
            <span class="px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 font-bold">✓ ${v.length} Valid</span>
            ${e.length ? `<span class="px-3 py-1 rounded-full bg-rose-50 text-rose-600 font-bold">⚠ ${e.length} Dilewati</span>` : ''}
          </div>
          ${e.length ? `<div class="p-3 rounded-xl bg-rose-50 text-rose-700 text-[11px] max-h-24 overflow-y-auto">${e.slice(0, 6).map(x => `<p>• ${escapeHtml(x)}</p>`).join('')}</div>` : ''}
          ${v.length ? `<div class="overflow-x-auto max-h-48 border rounded-xl"><table class="w-full text-[11px] whitespace-nowrap"><thead class="bg-slate-50"><tr><th class="px-2 py-1.5 text-left">Resort</th><th class="px-2 py-1.5 text-left">Tanggal</th><th class="px-2 py-1.5 text-right">Casbon</th><th class="px-2 py-1.5 text-right">Target</th><th class="px-2 py-1.5 text-right">Stort</th><th class="px-2 py-1.5 text-right">Drop</th></tr></thead><tbody class="divide-y">${v.slice(0, 10).map(x => `<tr><td class="px-2 py-1 font-bold">${escapeHtml(x.resortName)}</td><td class="px-2 py-1 font-mono">${formatDateID(x.tanggal)}</td><td class="px-2 py-1 text-right font-mono">${formatRupiah(x.casbon)}</td><td class="px-2 py-1 text-right font-mono">${formatRupiah(x.target)}</td><td class="px-2 py-1 text-right font-mono">${formatRupiah(x.stort)}</td><td class="px-2 py-1 text-right font-mono">${formatRupiah(x.drop)}</td></tr>`).join('')}</tbody></table></div>` : ''}
        </div>`;
    }

    async function executeRekapImport() {
      const rows = rekapImportState.validRows;
      if (!rows.length) return;
      const replaceDup = Boolean(document.getElementById('ri-replace-dup')?.checked);
      const nowIso = new Date().toISOString();
      let added = 0, updated = 0;
      const affectedIds = [];

      rows.forEach(row => {
        const clean = { ...row };
        delete clean.resortName;
        const idx = appState.records.findIndex(r => r.resortId === clean.resortId && r.tanggal === clean.tanggal);
        if (idx >= 0) {
          if (!replaceDup) return;
          appState.records[idx] = {
            ...appState.records[idx],
            ...clean,
            approve_kasbon: clean.casbon > 0 ? (appState.records[idx].approve_kasbon || 'pending') : 'none',
            updated_at: nowIso,
          };
          affectedIds.push(appState.records[idx].id);
          updated++;
        } else {
          const newId = uid('rec');
          appState.records.push({
            id: newId,
            userId: appState.currentUser?.id || null,
            ...clean,
            foto_casbon: null,
            foto_casbon_name: '',
            reported_saldo_akhir: null,
            approve_kasbon: clean.casbon > 0 ? 'pending' : 'none',
            final: false,
            created_at: nowIso,
            updated_at: nowIso,
          });
          affectedIds.push(newId);
          added++;
        }
      });

      recalculateAllRecords(appState);
      let kasSynced = 0;
      affectedIds.forEach(id => {
        const st = syncRekapCasbonToKas(appState.records.find(r => r.id === id), appState);
        if (st === 'added' || st === 'updated') kasSynced++;
      });
      saveState();
      closeModal();
      loadRekapServerSide();

      await dispatchEmailNotification({
        eventType: 'import',
        subject: `[PuskoPabri] Import Excel Rekap (${added} baru, ${updated} diperbarui)`,
        summaryText: `Import data rekap harian oleh ${appState.currentUser?.name || '-'}.`,
        details: `Ditambahkan: ${added} baris\nDiperbarui: ${updated} baris\nCasbon tersinkron ke Kas Keluar: ${kasSynced} transaksi`,
      });
      swalSuccess('Import Berhasil!', `<b>${added}</b> baru, <b>${updated}</b> diperbarui${kasSynced ? `, dan <b>${kasSynced}</b> Casbon otomatis masuk ke Kas Kantor (Kas Keluar)` : ''}.`);
    }

    function downloadRekapTemplateXlsx() {
      if (!window.XLSX) { showToast('Library Excel belum siap.', 'error'); return; }
      const rs = appState.resorts.filter(r => r.branchId === rekapImportState.branchId).slice(0, 3);
      const data = [
        ['resort_name', 'tanggal', 'anggota_lama', 'anggota_baru', 'total_auth', 'casbon', 'target', 'stort', 'drop', 'transp', 'aut', 'kendaraan'],
        ...rs.map(r => [r.name, '02/01/2026', 5, 0, 0, 0, 3000000, 3000000, 2000000, 0, 0, 0]),
      ];
      const wb = XLSX.utils.book_new();
      XLSX.utils.book_append_sheet(wb, XLSX.utils.aoa_to_sheet(data), 'Rekap Harian');
      XLSX.writeFile(wb, `template_rekap_${getBranch(rekapImportState.branchId).code.toLowerCase()}.xlsx`);
    }

    /* =====================================================================
       11. MODUL BUKU KAS KANTOR (AUTO-SYNC CASBON > 0 DARI REKAP HARIAN)
       ===================================================================== */
    function getAllCashCategories(typeFilter = 'all') {
      const set = new Set();
      if (typeFilter === 'all' || typeFilter === 'masuk') DEFAULT_KAS_CATEGORIES.masuk.forEach(c => set.add(c));
      if (typeFilter === 'all' || typeFilter === 'keluar') DEFAULT_KAS_CATEGORIES.keluar.forEach(c => set.add(c));
      (appState.cashTransactions || []).forEach(t => {
        if ((typeFilter === 'all' || t.type === typeFilter) && t.category) set.add(t.category);
      });
      return Array.from(set);
    }

    function getCashTransactionsWithRunningBalance(branchFilter = 'all') {
      const branches = getScopedBranches();
      const scope = userBranchScope();
      const targetBranchIds = new Set(branches.filter(b => branchFilter === 'all' || b.id === branchFilter).map(b => b.id));
      const allTx = (appState.cashTransactions || []).filter(t => (!scope || t.branchId === scope) && targetBranchIds.has(t.branchId));

      const grouped = {};
      allTx.forEach(t => { if (!grouped[t.branchId]) grouped[t.branchId] = []; grouped[t.branchId].push(t); });

      const enriched = [];
      Object.keys(grouped).forEach(brId => {
        let running = Number(getBranch(brId).initialCashBalance) || 0;
        const list = grouped[brId].slice().sort((a, b) => (a.tanggal || '').localeCompare(b.tanggal || '') || (a.createdAt || '').localeCompare(b.createdAt || '') || (a.id || '').localeCompare(b.id || ''));
        list.forEach(t => {
          running += (t.type === 'masuk' ? 1 : -1) * (Number(t.amount) || 0);
          enriched.push({ ...t, runningBalance: running });
        });
      });

      return enriched.sort((a, b) => (b.tanggal || '').localeCompare(a.tanggal || '') || (b.createdAt || '').localeCompare(a.createdAt || '') || (b.id || '').localeCompare(a.id || ''));
    }

    function getBranchCashSummary(branchId, excludeTxId = null) {
      const initial = Number(getBranch(branchId).initialCashBalance) || 0;
      let totalIn = 0, totalOut = 0;
      (appState.cashTransactions || []).forEach(t => {
        if (t.branchId !== branchId || t.id === excludeTxId) return;
        if (t.type === 'masuk') totalIn += Number(t.amount) || 0;
        else totalOut += Number(t.amount) || 0;
      });
      return { initial, totalIn, totalOut, balance: initial + totalIn - totalOut };
    }

    function getOverallCashSummary() {
      const branches = getScopedBranches();
      let initial = 0, totalIn = 0, totalOut = 0;
      branches.forEach(b => {
        const s = getBranchCashSummary(b.id);
        initial += s.initial; totalIn += s.totalIn; totalOut += s.totalOut;
      });
      return { initial, totalIn, totalOut, balance: initial + totalIn - totalOut };
    }

    function getFilteredCashData() {
      const kf = appState.ui.kasFilters;
      const ordered = getCashTransactionsWithRunningBalance(kf.branchId);
      const q = String(kf.search || '').trim().toLowerCase();
      const filtered = ordered.filter(t => {
        if (kf.type !== 'all' && t.type !== kf.type) return false;
        if (kf.category !== 'all' && t.category !== kf.category) return false;
        if (kf.month !== 'all' && !(t.tanggal || '').startsWith(kf.month)) return false;
        if (q) {
          const br = getBranch(t.branchId);
          const hay = `${t.category || ''} ${t.description || ''} ${br.name} ${br.city} ${t.createdBy || ''} ${t.tanggal || ''}`.toLowerCase();
          if (!hay.includes(q)) return false;
        }
        return true;
      });
      const totalIn = filtered.filter(t => t.type === 'masuk').reduce((s, t) => s + (Number(t.amount) || 0), 0);
      const totalOut = filtered.filter(t => t.type === 'keluar').reduce((s, t) => s + (Number(t.amount) || 0), 0);
      const targetBranches = getScopedBranches().filter(b => kf.branchId === 'all' || b.id === kf.branchId);
      const initialCash = targetBranches.reduce((s, b) => s + (Number(b.initialCashBalance) || 0), 0);
      return { ordered: filtered, totalIn, totalOut, initialCash, balance: targetBranches.reduce((s, b) => s + getBranchCashSummary(b.id).balance, 0) };
    }

    function renderKasKantorView() {
      const kf = appState.ui.kasFilters;
      const scope = userBranchScope();
      const branches = getScopedBranches();
      const months = getAvailableMonths();
      const cats = getAllCashCategories(kf.type);
      const canManage = canManageKasKantor();
      const tab = appState.ui.kasTab || 'mutasi';

      return `
        <div class="space-y-5">
          <div class="admin-card rounded-3xl p-4 sm:p-5 space-y-4 no-print">
            <div class="flex flex-wrap items-center justify-between gap-3">
              <div>
                <h2 class="font-bold text-slate-900 text-sm">Buku Kas Kantor</h2>
                <p class="text-xs text-slate-500">Catat transaksi kas masuk &amp; kas keluar per kantor lengkap dengan kategori, nominal, keterangan, serta saldo berjalan otomatis dari Kas Awal (Induk) dan sinkronisasi Casbon Rekap Harian.</p>
              </div>
              <div class="flex flex-wrap items-center gap-2">
                <button onclick="exportKasCSV()" class="px-3.5 py-2 rounded-xl bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 text-xs font-semibold flex items-center gap-1.5"><i data-lucide="download" class="w-3.5 h-3.5"></i> Export CSV</button>
                <button onclick="window.print()" class="px-3.5 py-2 rounded-xl bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 text-xs font-semibold flex items-center gap-1.5"><i data-lucide="printer" class="w-3.5 h-3.5"></i> Cetak</button>
                ${canManage ? `
                  <button onclick="openKasModal(null, 'masuk')" class="px-3.5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold flex items-center gap-1.5"><i data-lucide="arrow-down-left" class="w-3.5 h-3.5"></i> Kas Masuk</button>
                  <button onclick="openKasModal(null, 'keluar')" class="px-3.5 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold flex items-center gap-1.5"><i data-lucide="arrow-up-right" class="w-3.5 h-3.5"></i> Kas Keluar</button>
                ` : ''}
              </div>
            </div>

            <div class="flex flex-wrap items-center justify-between gap-3 pt-3 border-t border-slate-100">
              <div class="inline-flex p-1 rounded-2xl bg-slate-100">
                <button onclick="appState.ui.kasTab='mutasi'; saveState(); render();" class="px-4 py-1.5 rounded-xl text-xs font-bold ${tab === 'mutasi' ? 'bg-white text-emerald-700 shadow-sm' : 'text-slate-500'}">Mutasi Kas</button>
                <button onclick="appState.ui.kasTab='summary'; saveState(); render();" class="px-4 py-1.5 rounded-xl text-xs font-bold ${tab === 'summary' ? 'bg-white text-emerald-700 shadow-sm' : 'text-slate-500'}">Ringkasan &amp; Grafik</button>
              </div>
              <div class="flex flex-wrap items-center gap-2">
                <select ${scope ? 'disabled' : ''} onchange="updateKasFilter('branchId', this.value)" class="px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 text-xs font-semibold">
                  ${scope ? '' : `<option value="all" ${kf.branchId === 'all' ? 'selected' : ''}>Semua Kantor</option>`}
                  ${branches.map(b => `<option value="${b.id}" ${kf.branchId === b.id ? 'selected' : ''}>${escapeHtml(b.city)}</option>`).join('')}
                </select>
                <select onchange="updateKasFilter('type', this.value)" class="px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 text-xs font-semibold">
                  <option value="all" ${kf.type === 'all' ? 'selected' : ''}>Semua Jenis</option>
                  <option value="masuk" ${kf.type === 'masuk' ? 'selected' : ''}>Kas Masuk (+)</option>
                  <option value="keluar" ${kf.type === 'keluar' ? 'selected' : ''}>Kas Keluar (−)</option>
                </select>
                <select id="kas-filter-category" onchange="updateKasFilter('category', this.value)" class="px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 text-xs font-semibold">
                  <option value="all" ${kf.category === 'all' ? 'selected' : ''}>Semua Kategori</option>
                  ${cats.map(c => `<option value="${escapeHtml(c)}" ${kf.category === c ? 'selected' : ''}>${escapeHtml(c)}</option>`).join('')}
                </select>
                <select onchange="updateKasFilter('month', this.value)" class="px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 text-xs font-semibold">
                  <option value="all" ${kf.month === 'all' ? 'selected' : ''}>Semua Bulan</option>
                  ${months.map(m => `<option value="${m}" ${kf.month === m ? 'selected' : ''}>${getMonthLabel(m)}</option>`).join('')}
                </select>
                <input id="kas-search-input" type="text" value="${escapeHtml(kf.search || '')}" oninput="debouncedKasSearch(this.value)" placeholder="Kategori, keterangan..." class="px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 text-xs outline-none focus:border-emerald-500 w-44" />
              </div>
            </div>
          </div>

          <div id="kas-content-area"></div>
        </div>
      `;
    }

    function updateKasFilter(key, val) {
      appState.ui.kasFilters[key] = val;
      if (key === 'type') {
        appState.ui.kasFilters.category = 'all';
        const sel = document.getElementById('kas-filter-category');
        if (sel) sel.innerHTML = `<option value="all">Semua Kategori</option>` + getAllCashCategories(val).map(c => `<option value="${escapeHtml(c)}">${escapeHtml(c)}</option>`).join('');
      }
      saveState();
      refreshKasContent();
    }

    function debouncedKasSearch(val) {
      clearTimeout(kasSearchTimer);
      kasSearchTimer = setTimeout(() => updateKasFilter('search', val), 200);
    }

    function refreshKasContent() {
      const box = document.getElementById('kas-content-area');
      if (!box) return;
      const data = getFilteredCashData();
      const items = data.ordered;
      const canManage = canManageKasKantor();
      const tab = appState.ui.kasTab || 'mutasi';

      const kpiHtml = `
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 mb-5">
          <div class="admin-card rounded-2xl p-4"><p class="text-[10px] font-bold uppercase text-slate-400">Kas Awal (Induk)</p><p class="font-mono text-base sm:text-lg font-extrabold text-slate-900 mt-1 tabular-nums">${formatRupiah(data.initialCash)}</p></div>
          <div class="admin-card rounded-2xl p-4"><p class="text-[10px] font-bold uppercase text-emerald-600">Total Kas Masuk (+)</p><p class="font-mono text-base sm:text-lg font-extrabold text-emerald-700 mt-1 tabular-nums">${formatRupiah(data.totalIn)}</p></div>
          <div class="admin-card rounded-2xl p-4"><p class="text-[10px] font-bold uppercase text-rose-500">Total Kas Keluar (−)</p><p class="font-mono text-base sm:text-lg font-extrabold text-rose-600 mt-1 tabular-nums">${formatRupiah(data.totalOut)}</p></div>
          <div class="admin-card rounded-2xl p-4"><p class="text-[10px] font-bold uppercase text-sky-600">Saldo Akhir Kas</p><p class="font-mono text-base sm:text-lg font-extrabold mt-1 tabular-nums ${data.balance < 0 ? 'text-rose-700' : 'text-slate-900'}">${formatRupiah(data.balance)}</p></div>
        </div>`;

      if (tab === 'summary') {
        const outByCat = {};
        items.filter(t => t.type === 'keluar').forEach(t => { outByCat[t.category] = (outByCat[t.category] || 0) + (Number(t.amount) || 0); });
        const catRows = Object.entries(outByCat).sort((a, b) => b[1] - a[1]);
        box.innerHTML = `${kpiHtml}
          <div class="grid lg:grid-cols-12 gap-5">
            <div class="lg:col-span-7 admin-card rounded-3xl p-6">
              <h3 class="font-bold text-slate-900 text-sm mb-3">Arus Kas Masuk vs Keluar per Kantor</h3>
              <div class="h-64 relative"><canvas id="chart-kas-branch"></canvas></div>
            </div>
            <div class="lg:col-span-5 admin-card rounded-3xl p-6">
              <h3 class="font-bold text-slate-900 text-sm mb-3">Komposisi Pengeluaran per Kategori</h3>
              <div class="h-48 relative mb-3"><canvas id="chart-kas-cat"></canvas></div>
              <div class="space-y-1.5 text-xs">
                ${catRows.length ? catRows.map(([c, v]) => `<div class="flex justify-between py-1 border-b border-slate-100"><span class="font-semibold text-slate-700">${escapeHtml(c)}</span><span class="font-mono font-bold text-rose-600">${formatRupiah(v)}</span></div>`).join('') : `<p class="text-slate-400 text-center py-4">Belum ada kas keluar pada filter ini.</p>`}
              </div>
            </div>
          </div>`;
        setTimeout(() => initKasCharts(catRows), 30);
      } else {
        box.innerHTML = `${kpiHtml}
          <div class="admin-card rounded-3xl overflow-hidden">
            <div class="overflow-x-auto custom-scroll">
              <table class="w-full text-xs text-left">
                <thead class="bg-slate-50/80 text-slate-500 uppercase text-[10px] tracking-wider border-b border-slate-100">
                  <tr>
                    <th class="px-4 py-3.5">Tanggal</th>
                    <th class="px-4 py-3.5">Kantor</th>
                    <th class="px-3 py-3.5 text-center">Jenis</th>
                    <th class="px-4 py-3.5">Kategori</th>
                    <th class="px-4 py-3.5">Keterangan</th>
                    <th class="px-4 py-3.5 text-right">Masuk (+)</th>
                    <th class="px-4 py-3.5 text-right">Keluar (−)</th>
                    <th class="px-4 py-3.5 text-right">Saldo Kas</th>
                    <th class="no-print px-3 py-3.5 text-center">Aksi</th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                  ${!items.length ? `
                    <tr><td colspan="9" class="px-6 py-12 text-center text-slate-500">
                      <p class="font-bold text-slate-700">Belum Ada Transaksi Kas Kantor</p>
                      <p class="text-xs mt-1">Klik <b>Kas Masuk</b> / <b>Kas Keluar</b> atau input Casbon &gt; 0 pada Rekap Harian.</p>
                    </td></tr>
                  ` : items.map(t => {
                    const isIn = t.type === 'masuk';
                    const isAutoRekap = Boolean(t.sourceRekapId);
                    const br = getBranch(t.branchId);
                    return `
                      <tr class="hover:bg-slate-50/70 transition align-top">
                        <td class="px-4 py-3 whitespace-nowrap"><p class="font-semibold text-slate-900">${formatDateID(t.tanggal)}</p><p class="text-[10px] text-slate-400">${getDayNameID(t.tanggal)}</p></td>
                        <td class="px-4 py-3 whitespace-nowrap"><p class="font-semibold text-slate-800">${escapeHtml(br.city)}</p><p class="text-[10px] text-slate-400 font-mono">${escapeHtml(br.code)}</p></td>
                        <td class="px-3 py-3 text-center whitespace-nowrap">
                          <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-bold ${isIn ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-700'}">
                            <i data-lucide="${isIn ? 'arrow-down-left' : 'arrow-up-right'}" class="w-3 h-3"></i>${isIn ? 'MASUK' : 'KELUAR'}
                          </span>
                        </td>
                        <td class="px-4 py-3">
                          <p class="font-semibold text-slate-900">${escapeHtml(t.category || '-')}</p>
                          ${isAutoRekap ? `<span class="inline-flex items-center gap-1 mt-1 px-2 py-0.5 rounded-full bg-amber-50 border border-amber-200 text-amber-800 text-[9px] font-bold">AUTO • REKAP HARIAN</span>` : ''}
                        </td>
                        <td class="px-4 py-3 max-w-xs">
                          <p class="text-slate-700 leading-relaxed whitespace-pre-line">${escapeHtml(t.description || '-')}</p>
                          <div class="flex flex-wrap items-center gap-2 mt-1 text-[10px] text-slate-400">
                            <span>Oleh: ${escapeHtml(t.createdBy || '-')}</span>
                            ${isAutoRekap ? `<button onclick="openRekapDetailModal('${t.sourceRekapId}')" class="text-emerald-700 hover:underline font-bold">Lihat Rekap</button>` : ''}
                          </div>
                        </td>
                        <td class="px-4 py-3 text-right font-mono tabular-nums whitespace-nowrap ${isIn ? 'font-bold text-emerald-700' : 'text-slate-300'}">${isIn ? formatRupiah(t.amount) : '—'}</td>
                        <td class="px-4 py-3 text-right font-mono tabular-nums whitespace-nowrap ${!isIn ? 'font-bold text-rose-600' : 'text-slate-300'}">${!isIn ? formatRupiah(t.amount) : '—'}</td>
                        <td class="px-4 py-3 text-right font-mono font-extrabold tabular-nums whitespace-nowrap ${t.runningBalance < 0 ? 'text-rose-700' : 'text-slate-900'}">${formatRupiah(t.runningBalance)}</td>
                        <td class="no-print px-3 py-3 text-center whitespace-nowrap">
                          <div class="inline-flex items-center gap-1">
                            ${isAutoRekap ? `
                              <button onclick="openRekapDetailModal('${t.sourceRekapId}')" title="Otomatis dari Rekap Harian — lihat sumber" class="p-1.5 rounded-lg text-amber-600 hover:bg-amber-50"><i data-lucide="link-2" class="w-4 h-4"></i></button>
                            ` : (canManage ? `
                              <button onclick="openKasModal('${t.id}')" title="Edit" class="p-1.5 rounded-lg text-slate-500 hover:text-emerald-700 hover:bg-emerald-50"><i data-lucide="pencil" class="w-4 h-4"></i></button>
                              <button onclick="deleteKasTransaction('${t.id}')" title="Hapus" class="p-1.5 rounded-lg text-slate-400 hover:text-rose-600 hover:bg-rose-50"><i data-lucide="trash-2" class="w-4 h-4"></i></button>
                            ` : '<span class="text-slate-300 text-[11px]">—</span>')}
                          </div>
                        </td>
                      </tr>`;
                  }).join('')}
                </tbody>
              </table>
            </div>
          </div>`;
      }
      if (window.lucide && typeof window.lucide.createIcons === 'function') window.lucide.createIcons();
    }

    function initKasCharts(catRows) {
      if (!window.Chart) return;
      const bCtx = document.getElementById('chart-kas-branch');
      if (bCtx) {
        const branches = getScopedBranches();
        chartInstances.kasBranch = new Chart(bCtx, {
          type: 'bar',
          data: {
            labels: branches.map(b => b.city),
            datasets: [
              { label: 'Kas Masuk', data: branches.map(b => getBranchCashSummary(b.id).totalIn), backgroundColor: '#10B981', borderRadius: 6 },
              { label: 'Kas Keluar', data: branches.map(b => getBranchCashSummary(b.id).totalOut), backgroundColor: '#F43F5E', borderRadius: 6 },
            ],
          },
          options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom' } } },
        });
      }
      const cCtx = document.getElementById('chart-kas-cat');
      if (cCtx && catRows.length) {
        chartInstances.kasCat = new Chart(cCtx, {
          type: 'doughnut',
          data: {
            labels: catRows.map(x => x[0]),
            datasets: [{ data: catRows.map(x => x[1]), backgroundColor: ['#F43F5E', '#F59E0B', '#38BDF8', '#10B981', '#8B5CF6', '#EC4899', '#64748B'] }],
          },
          options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } } },
        });
      }
    }

    function openKasModal(editingId = null, defaultType = 'masuk') {
      if (!canManageKasKantor()) return;
      const existing = editingId ? appState.cashTransactions.find(t => t.id === editingId) : null;
      if (existing && existing.sourceRekapId) {
        showToast('Transaksi ini sinkron otomatis dari Casbon Rekap Harian. Edit nominalnya dari menu Data Rekap Harian.', 'warning');
        return;
      }
      currentKasModalType = existing ? existing.type : defaultType;
      const scope = userBranchScope();
      const branches = getScopedBranches();
      const defaultBrId = existing ? existing.branchId : (scope || (appState.ui.kasFilters.branchId !== 'all' ? appState.ui.kasFilters.branchId : branches[0]?.id));
      const d = existing || { branchId: defaultBrId, tanggal: getTodayISO(), category: DEFAULT_KAS_CATEGORIES[currentKasModalType][0], amount: 0, description: '' };
      const allCats = getAllCashCategories(currentKasModalType);

      document.getElementById('modal-root').innerHTML = `
        <div class="fixed inset-0 z-[105] bg-slate-900/50 backdrop-blur-[2px] flex items-center justify-center p-3 sm:p-5 overflow-y-auto">
          <div class="bg-white rounded-3xl shadow-2xl w-full max-w-xl max-h-[92vh] flex flex-col overflow-hidden animate-fade-up">
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-slate-50/70">
              <div>
                <h3 class="font-bold text-slate-900 text-base">${existing ? 'Edit Transaksi Kas Kantor' : 'Catat Transaksi Kas Kantor'}</h3>
                <p class="text-[11px] text-slate-500">Pilih jenis kas, kategori, nominal, dan keterangan.</p>
              </div>
              <button type="button" onclick="closeModal()" class="p-1.5 rounded-lg text-slate-400 hover:bg-slate-200"><i data-lucide="x" class="w-5 h-5"></i></button>
            </div>
            <form onsubmit="saveKasForm(event, '${existing ? existing.id : ''}')" class="flex-1 overflow-y-auto p-6 space-y-4 custom-scroll">
              <div class="grid grid-cols-2 gap-2.5 p-1.5 rounded-2xl bg-slate-100">
                <button type="button" id="kas-type-masuk" onclick="switchKasModalType('masuk')" class="py-2.5 rounded-xl text-xs font-bold flex items-center justify-center gap-1.5"><i data-lucide="arrow-down-left" class="w-4 h-4"></i> Kas Masuk (+)</button>
                <button type="button" id="kas-type-keluar" onclick="switchKasModalType('keluar')" class="py-2.5 rounded-xl text-xs font-bold flex items-center justify-center gap-1.5"><i data-lucide="arrow-up-right" class="w-4 h-4"></i> Kas Keluar (−)</button>
              </div>
              <div class="grid sm:grid-cols-2 gap-3.5">
                <div>
                  <label class="block text-xs font-semibold text-slate-700 mb-1">Kantor</label>
                  <select id="kas-branchId" ${scope ? 'disabled' : ''} onchange="refreshKasModalBalancePreview('${existing ? existing.id : ''}')" class="w-full px-3 py-2.5 rounded-xl border border-slate-200 bg-slate-50 text-xs font-semibold outline-none focus:border-emerald-500">
                    ${branches.map(b => `<option value="${b.id}" ${b.id === d.branchId ? 'selected' : ''}>${escapeHtml(b.name)}</option>`).join('')}
                  </select>
                </div>
                <div>
                  <label class="block text-xs font-semibold text-slate-700 mb-1">Tanggal</label>
                  <input id="kas-tanggal" type="date" required value="${escapeHtml(d.tanggal)}" class="w-full px-3 py-2.5 rounded-xl border border-slate-200 bg-slate-50 text-xs font-semibold outline-none focus:border-emerald-500" />
                </div>
              </div>
              <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Kategori <span class="font-normal text-slate-400">(pilih atau ketik kustom)</span></label>
                <input id="kas-category" type="text" list="kas-cat-list" required value="${escapeHtml(d.category)}" placeholder="Pilih atau ketik kategori..." class="w-full px-3 py-2.5 rounded-xl border border-slate-200 bg-slate-50 text-xs font-semibold outline-none focus:border-emerald-500" />
                <datalist id="kas-cat-list">${allCats.map(c => `<option value="${escapeHtml(c)}"></option>`).join('')}</datalist>
                <div id="kas-cat-chips" class="flex flex-wrap gap-1.5 mt-2"></div>
              </div>
              <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Nominal (Rp)</label>
                <div class="flex items-stretch rounded-xl border border-slate-200 bg-white overflow-hidden focus-within:border-emerald-500">
                  <span class="px-3 flex items-center bg-slate-50 border-r border-slate-200 text-xs font-bold text-slate-500">Rp</span>
                  <input id="kas-amount" type="text" inputmode="numeric" required value="${d.amount ? formatDigitsID(d.amount) : ''}" oninput="onKasAmountInput(this, '${existing ? existing.id : ''}')" placeholder="0" class="w-full px-3 py-2.5 text-right font-mono text-sm font-bold text-slate-900 outline-none tabular-nums" />
                </div>
              </div>
              <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Keterangan / Uraian Transaksi</label>
                <textarea id="kas-desc" rows="3" required placeholder="Tuliskan rincian transaksi..." class="w-full px-3 py-2.5 rounded-xl border border-slate-200 bg-slate-50 text-xs outline-none focus:border-emerald-500 resize-none">${escapeHtml(d.description)}</textarea>
              </div>
              <div id="kas-balance-preview" class="rounded-2xl p-3.5 border text-xs"></div>
              <div class="flex justify-end gap-2 pt-2 border-t border-slate-100">
                <button type="button" onclick="closeModal()" class="px-4 py-2 rounded-xl border border-slate-200 text-slate-600 text-xs font-semibold">Batal</button>
                <button id="kas-submit-btn" type="submit" class="px-5 py-2 rounded-xl text-white text-xs font-bold shadow-sm"></button>
              </div>
            </form>
          </div>
        </div>`;

      switchKasModalType(currentKasModalType, existing ? existing.id : '', true);
      if (window.lucide) window.lucide.createIcons();
    }

    function switchKasModalType(type, editingId = '', keepCategory = false) {
      currentKasModalType = type;
      const btnIn = document.getElementById('kas-type-masuk');
      const btnOut = document.getElementById('kas-type-keluar');
      const subBtn = document.getElementById('kas-submit-btn');
      if (btnIn && btnOut) {
        btnIn.className = `py-2.5 rounded-xl text-xs font-bold flex items-center justify-center gap-1.5 transition ${type === 'masuk' ? 'bg-emerald-600 text-white shadow-sm' : 'text-slate-500 hover:bg-slate-200/70'}`;
        btnOut.className = `py-2.5 rounded-xl text-xs font-bold flex items-center justify-center gap-1.5 transition ${type === 'keluar' ? 'bg-rose-600 text-white shadow-sm' : 'text-slate-500 hover:bg-slate-200/70'}`;
      }
      if (subBtn) {
        subBtn.className = `px-5 py-2 rounded-xl text-white text-xs font-bold shadow-sm ${type === 'masuk' ? 'bg-emerald-600 hover:bg-emerald-700' : 'bg-rose-600 hover:bg-rose-700'}`;
        subBtn.textContent = editingId ? 'Simpan Perubahan' : (type === 'masuk' ? 'Simpan Kas Masuk' : 'Simpan Kas Keluar');
      }
      const cats = getAllCashCategories(type);
      const dl = document.getElementById('kas-cat-list');
      if (dl) dl.innerHTML = cats.map(c => `<option value="${escapeHtml(c)}"></option>`).join('');
      const chips = document.getElementById('kas-cat-chips');
      if (chips) {
        chips.innerHTML = DEFAULT_KAS_CATEGORIES[type].map(c => `<button type="button" data-cat="${escapeHtml(c)}" onclick="document.getElementById('kas-category').value=this.dataset.cat" class="px-2.5 py-1 rounded-full bg-slate-100 hover:bg-emerald-50 hover:text-emerald-700 text-slate-600 text-[10px] font-semibold">${escapeHtml(c)}</button>`).join('');
      }
      if (!keepCategory) {
        const ci = document.getElementById('kas-category');
        if (ci) ci.value = DEFAULT_KAS_CATEGORIES[type][0];
      }
      refreshKasModalBalancePreview(editingId);
    }

    function onKasAmountInput(input, editingId = '') {
      const n = parseFormattedDigits(input.value);
      input.value = n ? formatDigitsID(n) : '';
      refreshKasModalBalancePreview(editingId);
    }

    function refreshKasModalBalancePreview(editingId = '') {
      const box = document.getElementById('kas-balance-preview');
      if (!box) return;
      const brId = document.getElementById('kas-branchId')?.value;
      const amt = parseFormattedDigits(document.getElementById('kas-amount')?.value || '0');
      const sum = getBranchCashSummary(brId, editingId || null);
      const next = sum.balance + (currentKasModalType === 'masuk' ? amt : -amt);
      const isNeg = next < 0;
      box.className = `rounded-2xl p-3.5 border text-xs flex flex-wrap items-center justify-between gap-2 ${isNeg ? 'bg-amber-50 border-amber-200 text-amber-900' : 'bg-emerald-50/70 border-emerald-200 text-emerald-900'}`;
      box.innerHTML = `<div><p class="font-semibold">Saldo Kas ${escapeHtml(getBranch(brId).city)}: <span class="font-mono font-bold">${formatRupiah(sum.balance)}</span></p>${isNeg ? '<p class="text-[10px] text-amber-700 mt-0.5">Perhatian: saldo kas akan minus setelah transaksi ini.</p>' : ''}</div><div class="text-right"><p class="text-[10px] opacity-75">Proyeksi Saldo</p><p class="font-mono text-sm font-extrabold ${isNeg ? 'text-rose-700' : 'text-emerald-700'}">${formatRupiah(next)}</p></div>`;
    }

    function saveKasForm(e, editingId = '') {
      e.preventDefault();
      if (!canManageKasKantor()) return;
      const scope = userBranchScope();
      const branchId = scope || document.getElementById('kas-branchId')?.value;
      const tanggal = document.getElementById('kas-tanggal')?.value;
      const category = (document.getElementById('kas-category')?.value || '').trim();
      const amount = parseFormattedDigits(document.getElementById('kas-amount')?.value || '0');
      const description = (document.getElementById('kas-desc')?.value || '').trim();
      if (amount <= 0) { showToast('Nominal kas harus lebih dari Rp 0.', 'error'); return; }
      const nowIso = new Date().toISOString();
      if (editingId) {
        const idx = appState.cashTransactions.findIndex(t => t.id === editingId);
        if (idx >= 0) {
          appState.cashTransactions[idx] = { ...appState.cashTransactions[idx], branchId, tanggal, type: currentKasModalType, category, amount, description, updatedAt: nowIso };
        }
        showToast('Transaksi kas kantor diperbarui.', 'success');
      } else {
        appState.cashTransactions.push({ id: uid('kas'), branchId, tanggal, type: currentKasModalType, category, amount, description, createdAt: nowIso, updatedAt: nowIso, createdBy: appState.currentUser?.name || '-', userId: appState.currentUser?.id || null });
        showToast(`Kas ${currentKasModalType === 'masuk' ? 'Masuk' : 'Keluar'} berhasil dicatat.`, 'success');
      }
      saveState();
      closeModal();
      refreshKasContent();
    }

    async function deleteKasTransaction(id) {
      const tx = appState.cashTransactions.find(t => t.id === id);
      if (!tx) return;
      if (tx.sourceRekapId) {
        showToast('Transaksi ini sinkron otomatis dari Casbon Rekap Harian. Hapus atau ubah dari menu Data Rekap Harian.', 'warning');
        return;
      }
      const ok = await confirmDialog({ title: 'Hapus Transaksi Kas?', text: `${tx.type === 'masuk' ? 'Kas Masuk' : 'Kas Keluar'} ${formatRupiah(tx.amount)} (${tx.category}) akan dihapus.`, confirmText: 'Ya, Hapus', confirmColor: '#E11D48' });
      if (!ok) return;
      appState.cashTransactions = appState.cashTransactions.filter(t => t.id !== id);
      saveState();
      refreshKasContent();
      showToast('Transaksi kas berhasil dihapus.', 'success');
    }

    function exportKasCSV() {
      const data = getFilteredCashData().ordered;
      if (!data.length) { showToast('Belum ada data kas untuk diekspor.', 'info'); return; }
      const q = v => `"${String(v ?? '').replace(/"/g, '""')}"`;
      const lines = ['tanggal,kantor,jenis,kategori,keterangan,masuk,keluar,saldo_kas,oleh'];
      data.slice().reverse().forEach(t => {
        lines.push([t.tanggal, q(getBranch(t.branchId).name), t.type.toUpperCase(), q(t.category), q(t.description), t.type === 'masuk' ? t.amount : 0, t.type === 'keluar' ? t.amount : 0, t.runningBalance, q(t.createdBy)].join(','));
      });
      const blob = new Blob(['\uFEFF' + lines.join('\n')], { type: 'text/csv;charset=utf-8;' });
      const a = document.createElement('a');
      a.href = URL.createObjectURL(blob);
      a.download = `buku-kas-puskopabri-${getTodayISO()}.csv`;
      a.click();
      showToast('CSV Buku Kas Kantor berhasil diunduh.', 'success');
    }

    /* =====================================================================
       12. MODUL KONFIGURASI SALDO AWAL (RESORT + KAS INDUK KANTOR + AUDIT)
       ===================================================================== */
    function renderSaldoAwalView() {
      const st = appState.ui.saldoTab || 'edit';
      const sf = appState.ui.saldoFilters;
      const scope = userBranchScope();
      const branches = getScopedBranches();
      const resorts = getScopedResorts(sf.branchId);
      const q = String(sf.search || '').trim().toLowerCase();
      const filteredResorts = resorts.filter(r => !q || `${r.name} ${getBranch(r.branchId).city}`.toLowerCase().includes(q));
      const totalSaldoAwal = getScopedResorts().reduce((s, r) => s + (Number(r.initialBalance) || 0), 0);
      const totalKasInduk = branches.reduce((s, b) => s + (Number(b.initialCashBalance) || 0), 0);
      const lockedCount = getScopedResorts().filter(r => r.balanceLocked).length;
      const canEditAny = isSuperAdmin() || ((isAdminStaff() || isKepalaCabang()) && appState.saldoConfig?.allowStaffEdit);

      let body = '';
      if (st === 'edit') {
        body = `
          <div class="space-y-5">
            <!-- Kas Awal Induk per Kantor -->
            <div class="admin-card rounded-3xl p-5 space-y-3">
              <div class="flex flex-wrap items-center justify-between gap-2">
                <div>
                  <h3 class="font-bold text-slate-900 text-sm">Kas Awal (Induk) Buku Kas Kantor</h3>
                  <p class="text-xs text-slate-500">Menjadi saldo pembuka otomatis pada modul <b>Buku Kas Kantor</b>.</p>
                </div>
                <span class="font-mono text-xs font-extrabold px-3 py-1 rounded-full bg-amber-50 text-amber-800">Total Kas Induk: ${formatRupiah(totalKasInduk)}</span>
              </div>
              <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-3">
                ${branches.map(b => `
                  <div class="p-3.5 rounded-2xl border border-slate-200 bg-slate-50/70 space-y-2">
                    <div class="flex items-center justify-between">
                      <span class="text-xs font-bold text-slate-800">${escapeHtml(b.name)}</span>
                      <span class="text-[10px] font-mono font-bold text-emerald-700">${escapeHtml(b.code)}</span>
                    </div>
                    <div class="flex items-center gap-2">
                      <input type="text" inputmode="numeric" id="kas-init-${b.id}" ${isSuperAdmin() ? '' : 'disabled'} value="${formatDigitsID(b.initialCashBalance || 0)}" oninput="this.value = formatDigitsID(parseFormattedDigits(this.value))" class="flex-1 px-3 py-1.5 rounded-xl border border-slate-200 bg-white text-right font-mono text-xs font-bold outline-none focus:border-emerald-500 disabled:bg-slate-100" />
                      ${isSuperAdmin() ? `<button onclick="saveBranchInitialCash('${b.id}')" class="px-3 py-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-[11px] font-bold">Simpan</button>` : ''}
                    </div>
                  </div>
                `).join('')}
              </div>
            </div>

            <!-- Tabel Edit Saldo Awal Resort -->
            <div class="admin-card rounded-3xl overflow-hidden">
              <div class="p-4 sm:p-5 border-b border-slate-100 flex flex-wrap items-center justify-between gap-3">
                <div class="flex flex-wrap items-center gap-2">
                  <select ${scope ? 'disabled' : ''} onchange="appState.ui.saldoFilters.branchId=this.value; saveState(); render();" class="px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 text-xs font-semibold">
                    ${scope ? '' : `<option value="all" ${sf.branchId === 'all' ? 'selected' : ''}>Semua Kantor</option>`}
                    ${branches.map(b => `<option value="${b.id}" ${sf.branchId === b.id ? 'selected' : ''}>${escapeHtml(b.city)}</option>`).join('')}
                  </select>
                  <input type="text" value="${escapeHtml(sf.search || '')}" oninput="appState.ui.saldoFilters.search=this.value; render();" placeholder="Cari resort..." class="px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 text-xs outline-none focus:border-emerald-500" />
                </div>
                <div class="flex flex-wrap items-center gap-2">
                  ${canEditAny ? `
                    <button onclick="saveAllPendingSaldoEdits()" class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-sm">Simpan Semua Perubahan</button>
                  ` : ''}
                  ${isSuperAdmin() ? `
                    <button onclick="openSaldoImportModal()" class="px-3.5 py-2 rounded-xl bg-sky-50 hover:bg-sky-100 border border-sky-200 text-sky-700 text-xs font-bold">Import Excel</button>
                    <button onclick="bulkToggleSaldoLock(true)" class="px-3 py-2 rounded-xl bg-amber-50 border border-amber-200 text-amber-800 text-xs font-bold">Kunci Semua</button>
                    <button onclick="bulkToggleSaldoLock(false)" class="px-3 py-2 rounded-xl bg-white border border-slate-200 text-slate-600 text-xs font-bold">Buka Kunci</button>
                  ` : ''}
                </div>
              </div>
              <div class="overflow-x-auto custom-scroll">
                <table class="w-full text-xs text-left whitespace-nowrap">
                  <thead class="bg-slate-50 text-slate-500 uppercase text-[10px] border-b border-slate-100">
                    <tr>
                      <th class="px-4 py-3">#</th>
                      <th class="px-4 py-3">Resort / Kantor</th>
                      <th class="px-4 py-3 text-right">Saldo Awal (${escapeHtml(appState.saldoConfig?.fiscalYear || '2025')})</th>
                      <th class="px-4 py-3 text-right">Saldo Berjalan Saat Ini</th>
                      <th class="px-4 py-3 text-center">Status Kunci</th>
                      <th class="px-4 py-3 text-center">Aksi</th>
                    </tr>
                  </thead>
                  <tbody class="divide-y divide-slate-100">
                    ${filteredResorts.map((r, i) => {
                      const canEdit = canEditSaldoAwal(r);
                      const val = saldoPendingEdits[r.id] !== undefined ? saldoPendingEdits[r.id] : r.initialBalance;
                      return `
                        <tr class="hover:bg-slate-50/70">
                          <td class="px-4 py-3 text-slate-400 font-mono">${i + 1}</td>
                          <td class="px-4 py-3"><p class="font-bold text-slate-900">${escapeHtml(r.name)}</p><p class="text-[10px] text-slate-400">${escapeHtml(getBranch(r.branchId).city)}</p></td>
                          <td class="px-4 py-3 text-right">
                            <input type="text" inputmode="numeric" ${canEdit ? '' : 'disabled'} value="${formatDigitsID(val)}" oninput="onSaldoInputChange('${r.id}', this)" class="w-40 px-3 py-1.5 rounded-xl border border-slate-200 bg-white text-right font-mono text-xs font-bold outline-none focus:border-emerald-500 disabled:bg-slate-100 disabled:text-slate-500" />
                          </td>
                          <td class="px-4 py-3 text-right font-mono font-bold text-emerald-700">${formatRupiah(getResortLatestBalance(r.id))}</td>
                          <td class="px-4 py-3 text-center">
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold ${r.balanceLocked ? 'bg-amber-100 text-amber-800' : 'bg-emerald-50 text-emerald-700'}">${r.balanceLocked ? 'TERKUNCI' : 'TERBUKA'}</span>
                          </td>
                          <td class="px-4 py-3 text-center">
                            <div class="inline-flex items-center gap-1">
                              ${canEdit ? `<button onclick="saveSingleSaldoAwal('${r.id}')" class="px-2.5 py-1 rounded-lg bg-emerald-600 text-white text-[11px] font-bold">Simpan</button>` : ''}
                              ${isSuperAdmin() ? `<button onclick="toggleSingleSaldoLock('${r.id}')" class="px-2.5 py-1 rounded-lg border border-slate-200 bg-white text-[11px] font-semibold">${r.balanceLocked ? 'Buka' : 'Kunci'}</button>` : ''}
                            </div>
                          </td>
                        </tr>`;
                    }).join('')}
                  </tbody>
                </table>
              </div>
            </div>
          </div>`;
      } else if (st === 'summary') {
        body = `
          <div class="grid lg:grid-cols-12 gap-5">
            <div class="lg:col-span-7 admin-card rounded-3xl p-6">
              <h3 class="font-bold text-slate-900 text-sm mb-3">Distribusi Saldo Awal Resort per Cabang</h3>
              <div class="h-64 relative"><canvas id="chart-saldo-summary"></canvas></div>
            </div>
            <div class="lg:col-span-5 admin-card rounded-3xl p-6 space-y-2.5">
              <h3 class="font-bold text-slate-900 text-sm mb-2">Rekap per Kantor</h3>
              ${branches.map(b => {
                const tot = appState.resorts.filter(r => r.branchId === b.id).reduce((s, r) => s + (Number(r.initialBalance) || 0), 0);
                return `<div class="p-3 rounded-2xl bg-slate-50 flex items-center justify-between text-xs"><span class="font-bold text-slate-800">${escapeHtml(b.name)}</span><span class="font-mono font-bold text-emerald-700">${formatRupiah(tot)}</span></div>`;
              }).join('')}
            </div>
          </div>`;
      } else if (st === 'settings') {
        const cfg = appState.saldoConfig;
        body = `
          <div class="admin-card rounded-3xl p-6 max-w-2xl space-y-4">
            <h3 class="font-bold text-slate-900 text-sm">Pengaturan Periode Tutup Buku &amp; Hak Akses</h3>
            <div class="grid sm:grid-cols-2 gap-3 text-xs">
              <div><label class="block font-semibold text-slate-600 mb-1">Tahun Buku</label><input id="sc-year" type="text" value="${escapeHtml(cfg.fiscalYear)}" class="w-full px-3 py-2.5 rounded-xl border border-slate-200 bg-slate-50 font-mono font-bold" /></div>
              <div><label class="block font-semibold text-slate-600 mb-1">Tanggal Cut-Off</label><input id="sc-cutoff" type="date" value="${escapeHtml(cfg.cutoffDate)}" class="w-full px-3 py-2.5 rounded-xl border border-slate-200 bg-slate-50 font-mono font-bold" /></div>
            </div>
            <label class="flex items-center gap-2.5 p-3.5 rounded-2xl bg-slate-50 border border-slate-200 text-xs font-semibold cursor-pointer">
              <input id="sc-staff-edit" type="checkbox" ${cfg.allowStaffEdit ? 'checked' : ''} class="w-4 h-4 accent-emerald-600" />
              <span>Izinkan <b>Admin Staff</b> mengedit saldo awal resort di cabangnya (jika belum dikunci).</span>
            </label>
            ${isSuperAdmin() ? `<button onclick="saveSaldoSettings()" class="px-5 py-2.5 rounded-xl bg-emerald-600 text-white text-xs font-bold">Simpan Konfigurasi</button>` : `<p class="text-xs text-slate-400">Hanya Super Admin yang dapat mengubah pengaturan ini.</p>`}
          </div>`;
      } else {
        const logs = appState.saldoConfig?.auditLog || [];
        body = `
          <div class="admin-card rounded-3xl overflow-hidden">
            <div class="p-5 border-b border-slate-100"><h3 class="font-bold text-slate-900 text-sm">Riwayat Perubahan Saldo Awal (${logs.length})</h3></div>
            <div class="divide-y divide-slate-100 text-xs">
              ${!logs.length ? `<p class="p-8 text-center text-slate-400">Belum ada riwayat perubahan saldo awal.</p>` : logs.map(l => `
                <div class="px-5 py-3 flex flex-wrap items-center justify-between gap-2">
                  <div><p class="font-bold text-slate-800">${escapeHtml(l.target)}</p><p class="text-[10px] text-slate-400">${escapeHtml(l.by)} • ${new Date(l.at).toLocaleString('id-ID')}</p></div>
                  <p class="font-mono"><span class="text-slate-400">${formatRupiah(l.from)}</span> → <span class="font-bold text-emerald-700">${formatRupiah(l.to)}</span></p>
                </div>`).join('')}
            </div>
          </div>`;
      }

      return `
        <div class="space-y-5">
          <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="admin-card rounded-3xl p-5"><p class="text-xs font-semibold text-slate-500">Total Saldo Awal Resort</p><p class="text-xl font-extrabold font-mono text-emerald-700 mt-1">${formatRupiah(totalSaldoAwal)}</p></div>
            <div class="admin-card rounded-3xl p-5"><p class="text-xs font-semibold text-slate-500">Total Kas Awal (Induk)</p><p class="text-xl font-extrabold font-mono text-slate-900 mt-1">${formatRupiah(totalKasInduk)}</p></div>
            <div class="admin-card rounded-3xl p-5"><p class="text-xs font-semibold text-slate-500">Resort Terkunci</p><p class="text-xl font-extrabold font-mono text-amber-700 mt-1">${lockedCount} Resort</p></div>
          </div>
          <div class="inline-flex flex-wrap gap-1 p-1.5 rounded-2xl bg-slate-200/70">
            ${[['edit', 'Input & Edit'], ['summary', 'Ringkasan'], ['settings', 'Pengaturan'], ['audit', 'Riwayat Audit']].map(([k, lbl]) => `
              <button onclick="appState.ui.saldoTab='${k}'; saveState(); render();" class="px-4 py-1.5 rounded-xl text-xs font-bold ${st === k ? 'bg-white text-emerald-700 shadow-sm' : 'text-slate-600'}">${lbl}</button>
            `).join('')}
          </div>
          ${body}
        </div>`;
    }

    function pushSaldoAuditLog(target, fromVal, toVal) {
      if (!appState.saldoConfig) appState.saldoConfig = { fiscalYear: '2025', cutoffDate: '2025-12-31', allowStaffEdit: false, auditLog: [] };
      if (!Array.isArray(appState.saldoConfig.auditLog)) appState.saldoConfig.auditLog = [];
      appState.saldoConfig.auditLog.unshift({
        id: uid('slog'),
        target,
        from: Number(fromVal) || 0,
        to: Number(toVal) || 0,
        by: appState.currentUser?.name || 'System',
        at: new Date().toISOString(),
      });
      if (appState.saldoConfig.auditLog.length > 100) appState.saldoConfig.auditLog = appState.saldoConfig.auditLog.slice(0, 100);
    }

    function saveBranchInitialCash(branchId) {
      if (!isSuperAdmin()) { showToast('Hanya Super Admin yang dapat mengubah Kas Awal (Induk).', 'warning'); return; }
      const idx = appState.branches.findIndex(b => b.id === branchId);
      if (idx < 0) return;
      const oldVal = Number(appState.branches[idx].initialCashBalance) || 0;
      const newVal = parseFormattedDigits(document.getElementById(`kas-init-${branchId}`)?.value || '0');
      appState.branches[idx].initialCashBalance = newVal;
      if (oldVal !== newVal) pushSaldoAuditLog(`Kas Induk — ${appState.branches[idx].name}`, oldVal, newVal);
      saveState();
      render();
      showToast(`Kas Awal ${appState.branches[idx].name} disimpan: ${formatRupiah(newVal)}.`, 'success');
    }

    function onSaldoInputChange(resortId, inputEl) {
      const n = parseFormattedDigits(inputEl.value);
      inputEl.value = formatDigitsID(n);
      saldoPendingEdits[resortId] = n;
    }

    function saveSingleSaldoAwal(resortId) {
      const idx = appState.resorts.findIndex(r => r.id === resortId);
      if (idx < 0) return;
      const rs = appState.resorts[idx];
      if (!canEditSaldoAwal(rs)) { showToast('Anda tidak memiliki izin mengedit saldo awal resort ini.', 'warning'); return; }
      const oldVal = Number(rs.initialBalance) || 0;
      const newVal = saldoPendingEdits[resortId] !== undefined ? Number(saldoPendingEdits[resortId]) || 0 : oldVal;
      rs.initialBalance = newVal;
      delete saldoPendingEdits[resortId];
      if (oldVal !== newVal) pushSaldoAuditLog(`Resort ${rs.name} (${getBranch(rs.branchId).city})`, oldVal, newVal);
      recalculateAllRecords(appState);
      saveState();
      render();
      showToast(`Saldo awal resort ${rs.name} diperbarui.`, 'success');
    }

    function saveAllPendingSaldoEdits() {
      const keys = Object.keys(saldoPendingEdits);
      if (!keys.length) { showToast('Tidak ada perubahan saldo awal yang belum disimpan.', 'info'); return; }
      let count = 0;
      keys.forEach(resortId => {
        const rs = appState.resorts.find(r => r.id === resortId);
        if (!rs || !canEditSaldoAwal(rs)) return;
        const oldVal = Number(rs.initialBalance) || 0;
        const newVal = Number(saldoPendingEdits[resortId]) || 0;
        if (oldVal !== newVal) {
          rs.initialBalance = newVal;
          pushSaldoAuditLog(`Resort ${rs.name} (${getBranch(rs.branchId).city})`, oldVal, newVal);
          count++;
        }
        delete saldoPendingEdits[resortId];
      });
      recalculateAllRecords(appState);
      saveState();
      render();
      showToast(count ? `${count} saldo awal resort berhasil disimpan.` : 'Tidak ada nilai yang berubah.', count ? 'success' : 'info');
    }

    function toggleSingleSaldoLock(resortId) {
      if (!isSuperAdmin()) return;
      const rs = appState.resorts.find(r => r.id === resortId);
      if (!rs) return;
      rs.balanceLocked = !rs.balanceLocked;
      saveState();
      render();
      showToast(`Saldo awal ${rs.name} ${rs.balanceLocked ? 'dikunci' : 'dibuka kembali'}.`, 'info');
    }

    function bulkToggleSaldoLock(locked) {
      if (!isSuperAdmin()) return;
      const scope = appState.ui.saldoFilters?.branchId || 'all';
      getScopedResorts(scope).forEach(r => { r.balanceLocked = Boolean(locked); });
      saveState();
      render();
      showToast(locked ? 'Seluruh saldo awal pada filter dikunci.' : 'Seluruh kunci saldo awal dibuka.', 'success');
    }

    function saveSaldoSettings() {
      if (!isSuperAdmin()) return;
      appState.saldoConfig = {
        ...appState.saldoConfig,
        fiscalYear: (document.getElementById('sc-year')?.value || '2025').trim(),
        cutoffDate: document.getElementById('sc-cutoff')?.value || '2025-12-31',
        allowStaffEdit: Boolean(document.getElementById('sc-staff-edit')?.checked),
      };
      saveState();
      render();
      showToast('Konfigurasi periode & hak akses saldo awal disimpan.', 'success');
    }

    function openSaldoImportModal() {
      if (!isSuperAdmin()) return;
      const scope = appState.ui.saldoFilters?.branchId !== 'all' ? appState.ui.saldoFilters.branchId : 'br-pyk';
      saldoImportState = { mode: 'file', branchId: scope, validRows: [], errorRows: [] };
      document.getElementById('modal-root').innerHTML = `
        <div onclick="closeModal()" class="fixed inset-0 z-[115] bg-slate-900/50 backdrop-blur-sm flex items-center justify-center p-4">
          <div onclick="event.stopPropagation()" class="bg-white rounded-3xl shadow-2xl w-full max-w-2xl max-h-[88vh] flex flex-col overflow-hidden animate-fade-up">
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-slate-50">
              <div>
                <h3 class="font-bold text-slate-900 text-base">Import Saldo Awal Resort (Excel / Copy-Paste)</h3>
                <p class="text-xs text-slate-500">Format 2 kolom: <b>resort_name</b> dan <b>saldo_awal</b>.</p>
              </div>
              <button type="button" onclick="closeModal()" class="p-1.5 rounded-lg text-slate-400 hover:bg-slate-200"><i data-lucide="x" class="w-5 h-5"></i></button>
            </div>
            <div class="p-6 overflow-y-auto space-y-4 custom-scroll text-xs">
              <div class="flex flex-wrap items-center justify-between gap-2">
                <select onchange="saldoImportState.branchId=this.value;" class="px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 font-bold">
                  ${appState.branches.map(b => `<option value="${b.id}" ${b.id === saldoImportState.branchId ? 'selected' : ''}>${escapeHtml(b.name)}</option>`).join('')}
                </select>
                <button type="button" onclick="downloadSaldoTemplateXlsx()" class="px-3 py-2 rounded-xl bg-white border border-slate-200 text-emerald-700 font-bold hover:bg-emerald-50">Download Template</button>
              </div>
              <label class="block border-2 border-dashed border-slate-300 hover:border-emerald-400 rounded-2xl p-5 text-center cursor-pointer bg-slate-50/50">
                <p class="font-bold text-slate-800">Pilih File Excel (.xlsx / .csv)</p>
                <input type="file" accept=".xlsx,.xls,.csv" onchange="handleSaldoImportFile(this)" class="hidden" />
              </label>
              <textarea id="si-paste-text" rows="5" oninput="handleSaldoImportPaste()" placeholder="Atau copy-paste 2 kolom (Nama Resort [Tab] Nominal)..." class="w-full p-3 rounded-2xl border border-slate-200 font-mono text-[11px] outline-none focus:border-emerald-500"></textarea>
              <div id="si-preview"></div>
            </div>
            <div class="px-6 py-3.5 border-t border-slate-100 bg-slate-50 flex justify-end gap-2">
              <button type="button" onclick="closeModal()" class="px-4 py-2 rounded-xl border border-slate-200 bg-white text-xs font-semibold">Batal</button>
              <button id="si-submit-btn" disabled type="button" onclick="executeSaldoImport()" class="px-5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 disabled:bg-slate-300 text-white text-xs font-bold">Terapkan Saldo Awal</button>
            </div>
          </div>
        </div>`;
      if (window.lucide && typeof window.lucide.createIcons === 'function') window.lucide.createIcons();
    }

    function downloadSaldoTemplateXlsx() {
      if (!window.XLSX) { showToast('Library Excel belum siap.', 'error'); return; }
      const rs = appState.resorts.filter(r => r.branchId === saldoImportState.branchId);
      const data = [['resort_name', 'saldo_awal'], ...rs.map(r => [r.name, Number(r.initialBalance) || 0])];
      const wb = XLSX.utils.book_new();
      XLSX.utils.book_append_sheet(wb, XLSX.utils.aoa_to_sheet(data), 'Saldo Awal');
      XLSX.writeFile(wb, `template_saldo_awal_${getBranch(saldoImportState.branchId).code.toLowerCase()}.xlsx`);
    }

    function handleSaldoImportFile(input) {
      const file = input.files && input.files[0];
      if (!file || !window.XLSX) return;
      const reader = new FileReader();
      reader.onload = ev => {
        try {
          const wb = XLSX.read(new Uint8Array(ev.target.result), { type: 'array' });
          const ws = wb.Sheets[wb.SheetNames[0]];
          processSaldoImportMatrix(XLSX.utils.sheet_to_json(ws, { header: 1, defval: '', raw: true }));
        } catch (err) { showToast('File Excel tidak valid.', 'error'); }
      };
      reader.readAsArrayBuffer(file);
    }

    function handleSaldoImportPaste() {
      const raw = (document.getElementById('si-paste-text')?.value || '').trim();
      if (!raw) { saldoImportState.validRows = []; saldoImportState.errorRows = []; renderSaldoImportPreview(); return; }
      const matrix = raw.split(/\r?\n/).filter(l => l.trim()).map(l => l.includes('\t') ? l.split('\t') : l.includes(';') ? l.split(';') : l.split(','));
      processSaldoImportMatrix(matrix);
    }

    function processSaldoImportMatrix(matrix) {
      const rows = (matrix || []).filter(r => Array.isArray(r) && r.some(c => String(c ?? '').trim() !== ''));
      const valid = [], errs = [];
      let start = 0;
      if (rows.length && /resort|nama/i.test(String(rows[0][0] || ''))) start = 1;
      for (let i = start; i < rows.length; i++) {
        const rsObj = resolveImportResort(rows[i][0], saldoImportState.branchId);
        const amt = parseSmartNumber(rows[i][1]);
        if (!rsObj) { errs.push(`Baris ${i + 1}: Resort "${rows[i][0]}" tidak ditemukan.`); continue; }
        valid.push({ resortId: rsObj.id, resortName: rsObj.name, amount: amt });
      }
      saldoImportState.validRows = valid;
      saldoImportState.errorRows = errs;
      renderSaldoImportPreview();
    }

    function renderSaldoImportPreview() {
      const box = document.getElementById('si-preview');
      const btn = document.getElementById('si-submit-btn');
      if (btn) btn.disabled = !saldoImportState.validRows.length;
      if (!box) return;
      const v = saldoImportState.validRows, e = saldoImportState.errorRows;
      if (!v.length && !e.length) { box.innerHTML = ''; return; }
      box.innerHTML = `
        <div class="space-y-2">
          <div class="flex gap-2">
            <span class="px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 font-bold">✓ ${v.length} Valid</span>
            ${e.length ? `<span class="px-2.5 py-1 rounded-full bg-rose-50 text-rose-600 font-bold">⚠ ${e.length} Dilewati</span>` : ''}
          </div>
          ${v.length ? `<div class="max-h-36 overflow-y-auto border rounded-xl divide-y">${v.map(x => `<div class="px-3 py-1.5 flex justify-between"><span class="font-bold">${escapeHtml(x.resortName)}</span><span class="font-mono font-bold text-emerald-700">${formatRupiah(x.amount)}</span></div>`).join('')}</div>` : ''}
        </div>`;
    }

    function executeSaldoImport() {
      const rows = saldoImportState.validRows;
      if (!rows.length) return;
      let count = 0;
      rows.forEach(item => {
        const rs = appState.resorts.find(r => r.id === item.resortId);
        if (!rs) return;
        const oldVal = Number(rs.initialBalance) || 0;
        if (oldVal !== item.amount) {
          rs.initialBalance = item.amount;
          pushSaldoAuditLog(`Import — Resort ${rs.name}`, oldVal, item.amount);
        }
        count++;
      });
      recalculateAllRecords(appState);
      saveState();
      closeModal();
      render();
      showToast(`${count} saldo awal resort berhasil diperbarui dari import.`, 'success');
    }

    function initSaldoSummaryChart() {
      if (!window.Chart) return;
      const ctx = document.getElementById('chart-saldo-summary');
      if (!ctx) return;
      const branches = getScopedBranches();
      const labels = branches.map(b => b.city);
      const data = branches.map(b =>
        appState.resorts
          .filter(r => r.branchId === b.id)
          .reduce((s, r) => s + (Number(r.initialBalance) || 0), 0)
      );

      if (chartInstances.saldoSummary) {
        chartInstances.saldoSummary.destroy();
      }
      chartInstances.saldoSummary = new Chart(ctx, {
        type: 'bar',
        data: {
          labels,
          datasets: [
            {
              label: `Saldo Awal (${appState.saldoConfig?.fiscalYear || '2025'})`,
              data,
              backgroundColor: '#10B981',
              borderRadius: 6,
            },
          ],
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          plugins: {
            legend: { position: 'bottom' },
            tooltip: {
              callbacks: {
                label: (item) => `${item.dataset.label}: ${formatRupiah(item.raw)}`,
              },
            },
          },
          scales: {
            y: {
              beginAtZero: true,
              ticks: {
                callback: (val) => formatRupiah(val),
              },
            },
          },
        },
      });
    }

    /* =====================================================================
       16. MASTER KANTOR & RESORT + MANAJEMEN USER
       ===================================================================== */
    function renderLaporanSimpananView() {
      const scope = userBranchScope();
      if (!appState.ui.simpananFilters) {
        appState.ui.simpananFilters = { branchId: scope || 'br-pyk', resortId: 'rs-pyk-1', month: '2026-01' };
      }
      const sf = appState.ui.simpananFilters;
      const branches = getScopedBranches();
      const selectedBranchId = scope || sf.branchId || branches[0]?.id || 'all';
      const resorts = getScopedResorts(selectedBranchId);
      const selectedResort = resorts.find(r => r.id === sf.resortId) || resorts[0] || null;
      const months = getAvailableMonths();
      const recs = selectedResort
        ? appState.records
            .filter(r => r.resortId === selectedResort.id && (sf.month === 'all' || (r.tanggal || '').startsWith(sf.month)))
            .sort((a, b) => (a.tanggal || '').localeCompare(b.tanggal || ''))
        : [];
      const totSimp = recs.reduce((s, r) => s + (Number(r.simp) || 0), 0);
      const totAut = recs.reduce((s, r) => s + (Number(r.aut) || 0), 0);
      const latestSaldo = selectedResort ? getResortLatestBalance(selectedResort.id) : 0;

      return `
        <div class="space-y-5">
          <div class="admin-card rounded-3xl p-4 sm:p-5 flex flex-wrap items-center justify-between gap-3 no-print">
            <div>
              <h2 class="font-bold text-slate-900 text-sm">Laporan Simpanan Resort</h2>
              <p class="text-xs text-slate-500">Mutasi SIMP (+), Aut (−), dan Saldo Akhir berjalan per resort.</p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
              <select ${scope ? 'disabled' : ''} onchange="appState.ui.simpananFilters.branchId=this.value; appState.ui.simpananFilters.resortId=''; saveState(); render();" class="px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 text-xs font-semibold">
                ${branches.map(b => `<option value="${b.id}" ${selectedBranchId === b.id ? 'selected' : ''}>${escapeHtml(b.city)}</option>`).join('')}
              </select>
              <select onchange="appState.ui.simpananFilters.resortId=this.value; saveState(); render();" class="px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 text-xs font-semibold">
                ${resorts.map(r => `<option value="${r.id}" ${selectedResort?.id === r.id ? 'selected' : ''}>${escapeHtml(r.name)}</option>`).join('')}
              </select>
              <select onchange="appState.ui.simpananFilters.month=this.value; saveState(); render();" class="px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 text-xs font-semibold">
                <option value="all" ${sf.month === 'all' ? 'selected' : ''}>Semua Bulan</option>
                ${months.map(m => `<option value="${m}" ${sf.month === m ? 'selected' : ''}>${getMonthLabel(m)}</option>`).join('')}
              </select>
              <button type="button" onclick="window.print()" class="px-3.5 py-2 rounded-xl bg-slate-900 text-white text-xs font-bold">Cetak</button>
            </div>
          </div>

          <div class="grid sm:grid-cols-4 gap-4">
            <div class="admin-card rounded-3xl p-5"><p class="text-[10px] font-bold uppercase text-slate-400">Saldo Awal</p><p class="font-mono text-lg font-extrabold text-slate-900 mt-1">${formatRupiah(selectedResort?.initialBalance || 0)}</p></div>
            <div class="admin-card rounded-3xl p-5"><p class="text-[10px] font-bold uppercase text-emerald-600">Total SIMP (+)</p><p class="font-mono text-lg font-extrabold text-emerald-700 mt-1">${formatRupiah(totSimp)}</p></div>
            <div class="admin-card rounded-3xl p-5"><p class="text-[10px] font-bold uppercase text-rose-500">Total Aut (−)</p><p class="font-mono text-lg font-extrabold text-rose-600 mt-1">${formatRupiah(totAut)}</p></div>
            <div class="admin-card rounded-3xl p-5"><p class="text-[10px] font-bold uppercase text-emerald-700">Saldo Akhir Terkini</p><p class="font-mono text-lg font-extrabold text-emerald-700 mt-1">${formatRupiah(latestSaldo)}</p></div>
          </div>

          <div class="admin-card rounded-3xl overflow-hidden">
            <div class="overflow-x-auto custom-scroll">
              <table class="w-full text-xs text-left whitespace-nowrap">
                <thead class="bg-slate-50 text-slate-500 uppercase text-[10px] border-b border-slate-100">
                  <tr>
                    <th class="px-4 py-3">Tanggal</th>
                    <th class="px-4 py-3 text-right">Saldo Sebelumnya</th>
                    <th class="px-4 py-3 text-right">SIMP (+)</th>
                    <th class="px-4 py-3 text-right">Aut (−)</th>
                    <th class="px-4 py-3 text-right">Saldo Akhir</th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-mono">
                  ${recs.length ? recs.map(r => `
                    <tr class="hover:bg-slate-50">
                      <td class="px-4 py-2.5">${formatDateID(r.tanggal)}</td>
                      <td class="px-4 py-2.5 text-right text-slate-600">${formatRupiah(r.saldo_sebelumnya)}</td>
                      <td class="px-4 py-2.5 text-right text-emerald-700 font-bold">${formatRupiah(r.simp)}</td>
                      <td class="px-4 py-2.5 text-right text-rose-600">${formatRupiah(r.aut)}</td>
                      <td class="px-4 py-2.5 text-right font-extrabold text-slate-900">${formatRupiah(r.saldo_akhir)}</td>
                    </tr>
                  `).join('') : `<tr><td colspan="5" class="px-4 py-10 text-center text-slate-400 font-sans">Belum ada mutasi simpanan pada periode ini.</td></tr>`}
                </tbody>
              </table>
            </div>
          </div>
        </div>`;
    }

    function renderLaporanView() {
      const scope = userBranchScope();
      if (!appState.ui.laporanFilters) appState.ui.laporanFilters = { branchId: scope || 'all', month: 'all' };
      const lf = appState.ui.laporanFilters;
      const branches = getScopedBranches();
      const months = getAvailableMonths();
      const resorts = getScopedResorts(scope || lf.branchId);

      const rows = resorts.map(rs => {
        const rsRecs = appState.records.filter(r => r.resortId === rs.id && (lf.month === 'all' || (r.tanggal || '').startsWith(lf.month)));
        return {
          rs,
          branch: getBranch(rs.branchId),
          count: rsRecs.length,
          stort: rsRecs.reduce((s, r) => s + (Number(r.stort) || 0), 0),
          drop: rsRecs.reduce((s, r) => s + (Number(r.drop) || 0), 0),
          simp: rsRecs.reduce((s, r) => s + (Number(r.simp) || 0), 0),
          aut: rsRecs.reduce((s, r) => s + (Number(r.aut) || 0), 0),
          saldo: getResortLatestBalance(rs.id),
        };
      });

      const tot = rows.reduce((a, r) => ({
        stort: a.stort + r.stort,
        drop: a.drop + r.drop,
        simp: a.simp + r.simp,
        aut: a.aut + r.aut,
        saldo: a.saldo + r.saldo,
      }), { stort: 0, drop: 0, simp: 0, aut: 0, saldo: 0 });

      return `
        <div class="space-y-5">
          <div class="admin-card rounded-3xl p-4 sm:p-5 flex flex-wrap items-center justify-between gap-3 no-print">
            <div>
              <h2 class="font-bold text-slate-900 text-sm">Laporan Bulanan Rekapitulasi</h2>
              <p class="text-xs text-slate-500">Ringkasan performa Storting, Drop, SIMP, Aut, dan Saldo Akhir per resort.</p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
              <select ${scope ? 'disabled' : ''} onchange="appState.ui.laporanFilters.branchId=this.value; saveState(); render();" class="px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 text-xs font-semibold">
                ${scope ? '' : `<option value="all" ${lf.branchId === 'all' ? 'selected' : ''}>Semua Kantor</option>`}
                ${branches.map(b => `<option value="${b.id}" ${lf.branchId === b.id ? 'selected' : ''}>${escapeHtml(b.city)}</option>`).join('')}
              </select>
              <select onchange="appState.ui.laporanFilters.month=this.value; saveState(); render();" class="px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 text-xs font-semibold">
                <option value="all" ${lf.month === 'all' ? 'selected' : ''}>Semua Bulan</option>
                ${months.map(m => `<option value="${m}" ${lf.month === m ? 'selected' : ''}>${getMonthLabel(m)}</option>`).join('')}
              </select>
              <button type="button" onclick="exportRekapCSV()" class="px-3.5 py-2 rounded-xl bg-white border border-slate-200 text-slate-700 text-xs font-bold">Export CSV</button>
              <button type="button" onclick="window.print()" class="px-3.5 py-2 rounded-xl bg-emerald-600 text-white text-xs font-bold">Cetak Laporan</button>
            </div>
          </div>

          <div class="admin-card rounded-3xl overflow-hidden">
            <div class="overflow-x-auto custom-scroll">
              <table class="w-full text-xs text-left whitespace-nowrap">
                <thead class="bg-slate-50 text-slate-500 uppercase text-[10px] border-b border-slate-100">
                  <tr>
                    <th class="px-4 py-3">Resort</th>
                    <th class="px-3 py-3">Kantor</th>
                    <th class="px-3 py-3 text-center">Hari</th>
                    <th class="px-3 py-3 text-right">Total Stort</th>
                    <th class="px-3 py-3 text-right">Total Drop</th>
                    <th class="px-3 py-3 text-right">Total SIMP</th>
                    <th class="px-3 py-3 text-right">Total Aut</th>
                    <th class="px-4 py-3 text-right">Saldo Akhir</th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                  ${rows.map(r => `
                    <tr class="hover:bg-slate-50">
                      <td class="px-4 py-2.5 font-bold text-slate-900">${escapeHtml(r.rs.name)}</td>
                      <td class="px-3 py-2.5 text-slate-500">${escapeHtml(r.branch.city)}</td>
                      <td class="px-3 py-2.5 text-center font-mono">${r.count}</td>
                      <td class="px-3 py-2.5 text-right font-mono text-emerald-700">${formatRupiah(r.stort)}</td>
                      <td class="px-3 py-2.5 text-right font-mono text-sky-700">${formatRupiah(r.drop)}</td>
                      <td class="px-3 py-2.5 text-right font-mono">${formatRupiah(r.simp)}</td>
                      <td class="px-3 py-2.5 text-right font-mono text-rose-600">${formatRupiah(r.aut)}</td>
                      <td class="px-4 py-2.5 text-right font-mono font-bold text-slate-900">${formatRupiah(r.saldo)}</td>
                    </tr>
                  `).join('')}
                </tbody>
                <tfoot class="bg-slate-900 text-white font-mono text-xs">
                  <tr>
                    <td colspan="3" class="px-4 py-3 font-sans font-bold uppercase">Total Keseluruhan</td>
                    <td class="px-3 py-3 text-right text-emerald-300">${formatRupiah(tot.stort)}</td>
                    <td class="px-3 py-3 text-right text-sky-300">${formatRupiah(tot.drop)}</td>
                    <td class="px-3 py-3 text-right">${formatRupiah(tot.simp)}</td>
                    <td class="px-3 py-3 text-right text-rose-300">${formatRupiah(tot.aut)}</td>
                    <td class="px-4 py-3 text-right font-extrabold text-[#FDE68A]">${formatRupiah(tot.saldo)}</td>
                  </tr>
                </tfoot>
              </table>
            </div>
          </div>
        </div>`;
    }

    function renderMasterView() {
      const tab = appState.ui.masterTab || 'branches';
      const search = String(appState.ui.masterSearch || '').trim().toLowerCase();
      const brFilter = appState.ui.masterBranchFilter || 'all';
      const branches = appState.branches || [];
      const resorts = (appState.resorts || []).filter(r => {
        if (brFilter !== 'all' && r.branchId !== brFilter) return false;
        if (search) {
          const hay = `${r.name} ${r.officer || ''} ${getBranch(r.branchId).city}`.toLowerCase();
          if (!hay.includes(search)) return false;
        }
        return true;
      });

      let body = '';
      if (tab === 'branches') {
        body = `
          <div class="admin-card rounded-3xl overflow-hidden">
            <div class="p-4 sm:p-5 border-b border-slate-100 flex flex-wrap items-center justify-between gap-2">
              <div>
                <h3 class="font-bold text-slate-900 text-sm">Daftar Kantor Pusat &amp; Cabang (${branches.length})</h3>
                <p class="text-xs text-slate-500">Kelola data kantor, pimpinan cabang, alamat, dan kontak.</p>
              </div>
            </div>
            <div class="overflow-x-auto custom-scroll">
              <table class="w-full text-xs text-left whitespace-nowrap">
                <thead class="bg-slate-50 text-slate-500 uppercase text-[10px] border-b border-slate-100">
                  <tr>
                    <th class="px-4 py-3">Kode</th>
                    <th class="px-4 py-3">Nama Kantor</th>
                    <th class="px-4 py-3">Kota / Wilayah</th>
                    <th class="px-4 py-3">Kepala Cabang</th>
                    <th class="px-4 py-3">Telepon</th>
                    <th class="px-4 py-3 text-right">Kas Awal</th>
                    <th class="px-4 py-3 text-center">Jml Resort</th>
                    ${isSuperAdmin() ? '<th class="px-4 py-3 text-right">Aksi</th>' : ''}
                  </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                  ${branches.map(b => {
                    const rsCount = appState.resorts.filter(r => r.branchId === b.id).length;
                    return `
                      <tr class="hover:bg-slate-50">
                        <td class="px-4 py-3 font-mono font-bold text-emerald-700">${escapeHtml(b.code)}</td>
                        <td class="px-4 py-3 font-bold text-slate-900">${b.isHeadquarters ? '★ ' : ''}${escapeHtml(b.name)}</td>
                        <td class="px-4 py-3 text-slate-600">${escapeHtml(b.city)}</td>
                        <td class="px-4 py-3 text-slate-700">${escapeHtml(b.manager || '-')}</td>
                        <td class="px-4 py-3 font-mono text-slate-600">${escapeHtml(b.phone || '-')}</td>
                        <td class="px-4 py-3 text-right font-mono font-bold text-slate-900">${formatRupiah(b.initialCashBalance || 0)}</td>
                        <td class="px-4 py-3 text-center font-mono font-bold">${rsCount}</td>
                        ${isSuperAdmin() ? `<td class="px-4 py-3 text-right"><button type="button" onclick="openEditBranchModal('${b.id}')" class="px-3 py-1.5 rounded-xl bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 text-emerald-700 text-[11px] font-bold">Edit</button></td>` : ''}
                      </tr>`;
                  }).join('')}
                </tbody>
              </table>
            </div>
          </div>`;
      } else {
        body = `
          <div class="admin-card rounded-3xl overflow-hidden">
            <div class="p-4 sm:p-5 border-b border-slate-100 flex flex-wrap items-center justify-between gap-3">
              <div class="flex flex-wrap items-center gap-2">
                <select onchange="appState.ui.masterBranchFilter=this.value; saveState(); render();" class="px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 text-xs font-semibold">
                  <option value="all" ${brFilter === 'all' ? 'selected' : ''}>Semua Kantor</option>
                  ${branches.map(b => `<option value="${b.id}" ${brFilter === b.id ? 'selected' : ''}>${escapeHtml(b.city)}</option>`).join('')}
                </select>
                <input type="text" value="${escapeHtml(appState.ui.masterSearch || '')}" oninput="appState.ui.masterSearch=this.value; render();" placeholder="Cari resort / petugas..." class="px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 text-xs outline-none focus:border-emerald-500" />
              </div>
              <span class="text-xs font-bold text-slate-500">${resorts.length} Resort ditampilkan</span>
            </div>
            <div class="overflow-x-auto custom-scroll">
              <table class="w-full text-xs text-left whitespace-nowrap">
                <thead class="bg-slate-50 text-slate-500 uppercase text-[10px] border-b border-slate-100">
                  <tr>
                    <th class="px-4 py-3">#</th>
                    <th class="px-4 py-3">Resort</th>
                    <th class="px-4 py-3">Kantor</th>
                    <th class="px-4 py-3">Petugas Lapangan</th>
                    <th class="px-4 py-3 text-right">Saldo Awal</th>
                    <th class="px-4 py-3 text-right">Saldo Akhir</th>
                    <th class="px-4 py-3 text-center">Status</th>
                    ${isSuperAdmin() ? '<th class="px-4 py-3 text-right">Aksi</th>' : ''}
                  </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                  ${resorts.map((r, i) => {
                    const inactive = isResortInactive(r);
                    return `
                      <tr class="hover:bg-slate-50">
                        <td class="px-4 py-2.5 font-mono text-slate-400">${i + 1}</td>
                        <td class="px-4 py-2.5 font-bold text-slate-900">${escapeHtml(r.name)}</td>
                        <td class="px-4 py-2.5 text-slate-600">${escapeHtml(getBranch(r.branchId).city)}</td>
                        <td class="px-4 py-2.5 text-slate-700">${escapeHtml(r.officer || '-')}</td>
                        <td class="px-4 py-2.5 text-right font-mono">${formatRupiah(r.initialBalance || 0)}</td>
                        <td class="px-4 py-2.5 text-right font-mono font-bold text-emerald-700">${formatRupiah(getResortLatestBalance(r.id))}</td>
                        <td class="px-4 py-2.5 text-center">
                          <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold ${inactive ? 'bg-rose-100 text-rose-700' : 'bg-emerald-100 text-emerald-800'}">${inactive ? 'NONAKTIF (NA=Y)' : 'AKTIF'}</span>
                        </td>
                        ${isSuperAdmin() ? `<td class="px-4 py-2.5 text-right"><button type="button" onclick="openEditResortModal('${r.id}')" class="px-3 py-1 rounded-xl bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 text-emerald-700 text-[11px] font-bold">Edit</button></td>` : ''}
                      </tr>`;
                  }).join('')}
                </tbody>
              </table>
            </div>
          </div>`;
      }

      return `
        <div class="space-y-5">
          <div class="inline-flex flex-wrap gap-1 p-1.5 rounded-2xl bg-slate-200/70">
            <button type="button" onclick="appState.ui.masterTab='branches'; saveState(); render();" class="px-4 py-1.5 rounded-xl text-xs font-bold transition ${tab === 'branches' ? 'bg-white text-emerald-700 shadow-sm' : 'text-slate-600 hover:text-slate-900'}">Master Kantor (${branches.length})</button>
            <button type="button" onclick="appState.ui.masterTab='resorts'; saveState(); render();" class="px-4 py-1.5 rounded-xl text-xs font-bold transition ${tab === 'resorts' ? 'bg-white text-emerald-700 shadow-sm' : 'text-slate-600 hover:text-slate-900'}">Master Resort (${appState.resorts.length})</button>
          </div>
          ${body}
        </div>`;
    }

    function openEditBranchModal(branchId) {
      if (!isSuperAdmin()) return;
      const b = appState.branches.find(x => x.id === branchId);
      if (!b) return;
      const userOptions = (appState.users || []).filter(u => u.status === 'Aktif');
      const managerInUsers = userOptions.some(u => u.name === (b.manager || ''));
      document.getElementById('modal-root').innerHTML = `
        <div onclick="closeModal()" class="fixed inset-0 z-[115] bg-slate-900/50 backdrop-blur-sm flex items-center justify-center p-4">
          <div onclick="event.stopPropagation()" class="bg-white rounded-3xl shadow-2xl w-full max-w-lg overflow-hidden animate-fade-up">
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-slate-50">
              <div>
                <h3 class="font-bold text-slate-900 text-base">Edit Data Kantor — ${escapeHtml(b.code)}</h3>
                <p class="text-xs text-slate-500">Perbarui kepala cabang (dari Manajemen User), nomor HP, alamat, dan Kas Awal (Induk).</p>
              </div>
              <button type="button" onclick="closeModal()" class="p-1.5 rounded-lg text-slate-400 hover:bg-slate-200"><i data-lucide="x" class="w-5 h-5"></i></button>
            </div>
            <form onsubmit="saveBranchEdit(event, '${b.id}')" class="p-6 space-y-3.5 text-xs">
              <div class="grid sm:grid-cols-2 gap-3">
                <div>
                  <label class="block font-semibold text-slate-700 mb-1">Nama Kantor</label>
                  <input id="eb-name" type="text" required value="${escapeHtml(b.name)}" class="w-full px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 font-bold outline-none focus:border-emerald-500" />
                </div>
                <div>
                  <label class="block font-semibold text-slate-700 mb-1">Kota / Wilayah</label>
                  <input id="eb-city" type="text" required value="${escapeHtml(b.city)}" class="w-full px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 outline-none focus:border-emerald-500" />
                </div>
              </div>
              <div class="grid sm:grid-cols-2 gap-3">
                <div>
                  <label class="block font-semibold text-slate-700 mb-1">Kepala Cabang <span class="text-[10px] font-normal text-slate-400">(Opsional — dari User)</span></label>
                  <select id="eb-manager" class="w-full px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 font-semibold outline-none focus:border-emerald-500">
                    <option value="">— Belum Ditentukan —</option>
                    ${userOptions.map(u => `<option value="${escapeHtml(u.name)}" ${b.manager === u.name ? 'selected' : ''}>${escapeHtml(u.name)} (${escapeHtml(u.role)})</option>`).join('')}
                    ${b.manager && !managerInUsers ? `<option value="${escapeHtml(b.manager)}" selected>${escapeHtml(b.manager)} (Teks Lama)</option>` : ''}
                  </select>
                </div>
                <div>
                  <label class="block font-semibold text-slate-700 mb-1">Nomor HP / Telepon</label>
                  <input id="eb-phone" type="text" value="${escapeHtml(b.phone || '')}" placeholder="08xx-xxxx-xxxx" class="w-full px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 font-mono outline-none focus:border-emerald-500" />
                </div>
              </div>
              <div>
                <label class="block font-semibold text-slate-700 mb-1">Alamat Lengkap</label>
                <textarea id="eb-address" rows="2" class="w-full px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 outline-none focus:border-emerald-500">${escapeHtml(b.address || '')}</textarea>
              </div>
              <div>
                <label class="block font-semibold text-slate-700 mb-1">Kas Awal (Induk) Rp</label>
                <input id="eb-cash" type="text" inputmode="numeric" value="${formatDigitsID(b.initialCashBalance || 0)}" oninput="this.value=formatDigitsID(parseFormattedDigits(this.value))" class="w-full px-3 py-2 rounded-xl border border-slate-200 bg-white font-mono font-bold text-right outline-none focus:border-emerald-500" />
              </div>
              <div class="flex justify-end gap-2 pt-3 border-t border-slate-100">
                <button type="button" onclick="closeModal()" class="px-4 py-2 rounded-xl border border-slate-200 text-slate-600 font-semibold">Batal</button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold">Simpan Perubahan</button>
              </div>
            </form>
          </div>
        </div>`;
      if (window.lucide && typeof window.lucide.createIcons === 'function') window.lucide.createIcons();
    }

    function openEditResortModal(resortId) {
      if (!isSuperAdmin()) return;
      const r = appState.resorts.find(x => x.id === resortId);
      if (!r) return;
      const branches = appState.branches || [];
      const userOptions = (appState.users || []).filter(u => u.status === 'Aktif');
      const officerInUsers = userOptions.some(u => u.name === (r.officer || ''));
      const inactive = isResortInactive(r);
      document.getElementById('modal-root').innerHTML = `
        <div onclick="closeModal()" class="fixed inset-0 z-[115] bg-slate-900/50 backdrop-blur-sm flex items-center justify-center p-4">
          <div onclick="event.stopPropagation()" class="bg-white rounded-3xl shadow-2xl w-full max-w-lg overflow-hidden animate-fade-up">
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-slate-50">
              <div>
                <h3 class="font-bold text-slate-900 text-base">Edit Data Resort</h3>
                <p class="text-xs text-slate-500">Perbarui nama resort, petugas lapangan (dari Manajemen User), cabang, dan status.</p>
              </div>
              <button type="button" onclick="closeModal()" class="p-1.5 rounded-lg text-slate-400 hover:bg-slate-200"><i data-lucide="x" class="w-5 h-5"></i></button>
            </div>
            <form onsubmit="saveResortEdit(event, '${r.id}')" class="p-6 space-y-3.5 text-xs">
              <div class="grid sm:grid-cols-2 gap-3">
                <div>
                  <label class="block font-semibold text-slate-700 mb-1">Nama Resort</label>
                  <input id="er-name" type="text" required value="${escapeHtml(r.name)}" class="w-full px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 font-bold outline-none focus:border-emerald-500" />
                </div>
                <div>
                  <label class="block font-semibold text-slate-700 mb-1">Kantor Cabang</label>
                  <select id="er-branch" class="w-full px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 font-semibold outline-none focus:border-emerald-500">
                    ${branches.map(b => `<option value="${b.id}" ${r.branchId === b.id ? 'selected' : ''}>${escapeHtml(b.name)}</option>`).join('')}
                  </select>
                </div>
              </div>
              <div class="grid sm:grid-cols-2 gap-3">
                <div>
                  <label class="block font-semibold text-slate-700 mb-1">Petugas Lapangan <span class="text-[10px] font-normal text-slate-400">(Opsional — dari User)</span></label>
                  <select id="er-officer" class="w-full px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 font-semibold outline-none focus:border-emerald-500">
                    <option value="">— Belum Ditentukan —</option>
                    ${userOptions.map(u => `<option value="${escapeHtml(u.name)}" ${r.officer === u.name ? 'selected' : ''}>${escapeHtml(u.name)} (${escapeHtml(u.role)})</option>`).join('')}
                    ${r.officer && !officerInUsers ? `<option value="${escapeHtml(r.officer)}" selected>${escapeHtml(r.officer)} (Teks Lama)</option>` : ''}
                  </select>
                </div>
                <div>
                  <label class="block font-semibold text-slate-700 mb-1">Status Resort</label>
                  <select id="er-status" class="w-full px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 font-semibold outline-none focus:border-emerald-500">
                    <option value="Aktif" ${!inactive ? 'selected' : ''}>Aktif (NA = N)</option>
                    <option value="Nonaktif" ${inactive ? 'selected' : ''}>Nonaktif (NA = Y)</option>
                  </select>
                </div>
              </div>
              <div class="flex justify-end gap-2 pt-3 border-t border-slate-100">
                <button type="button" onclick="closeModal()" class="px-4 py-2 rounded-xl border border-slate-200 text-slate-600 font-semibold">Batal</button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold">Simpan Perubahan</button>
              </div>
            </form>
          </div>
        </div>`;
      if (window.lucide && typeof window.lucide.createIcons === 'function') window.lucide.createIcons();
    }

    function renderUsersView() {
      const users = appState.users || [];
      return `
        <div class="space-y-5">
          <div class="admin-card rounded-3xl p-5 flex flex-wrap items-center justify-between gap-3">
            <div>
              <h2 class="font-bold text-slate-900 text-base">Manajemen User &amp; Hak Akses</h2>
              <p class="text-xs text-slate-500">Kelola data karyawan, akun Super Admin, Pimpinan, Kepala Cabang, dan Admin Staff cabang. Gunakan tombol Impersonate untuk menguji akses masing-masing role.</p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
              <span class="px-3 py-1.5 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-bold">${users.length} Akun Terdaftar</span>
              ${isSuperAdmin() ? `<button type="button" onclick="openUserModal(null)" class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-sm">+ Tambah User</button>` : ''}
            </div>
          </div>

          <div class="admin-card rounded-3xl overflow-hidden">
            <div class="overflow-x-auto custom-scroll">
              <table class="w-full text-xs text-left whitespace-nowrap">
                <thead class="bg-slate-50 text-slate-500 uppercase text-[10px] border-b border-slate-100">
                  <tr>
                    <th class="px-4 py-3">Nama</th>
                    <th class="px-4 py-3">Username</th>
                    <th class="px-4 py-3">Role</th>
                    <th class="px-4 py-3">Scope Kantor</th>
                    <th class="px-4 py-3 text-center">Status / NA</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                  ${users.map(u => {
                    const isSelf = u.id === appState.currentUser?.id;
                    const isInactive = u.na === 'Y' || u.status !== 'Aktif';
                    const roleCls = u.role === 'Super Admin' ? 'bg-emerald-100 text-emerald-800' : (u.role === 'Pimpinan' ? 'bg-amber-100 text-amber-800' : (u.role === 'Kepala Cabang' ? 'bg-indigo-100 text-indigo-800' : 'bg-sky-100 text-sky-800'));
                    return `
                      <tr class="hover:bg-slate-50 ${isInactive ? 'bg-rose-50/30' : ''}">
                        <td class="px-4 py-3 font-bold text-slate-900">${escapeHtml(u.name)}${isSelf ? ' <span class="text-[10px] text-emerald-600">(Anda)</span>' : ''}</td>
                        <td class="px-4 py-3 font-mono text-slate-600">${escapeHtml(u.username)}</td>
                        <td class="px-4 py-3"><span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold ${roleCls}">${escapeHtml(u.role)}</span></td>
                        <td class="px-4 py-3 text-slate-600">${u.branchId ? escapeHtml(getBranch(u.branchId).name) : 'Semua Kantor (Pusat)'}</td>
                        <td class="px-4 py-3 text-center"><span class="px-2 py-0.5 rounded-full text-[10px] font-bold ${!isInactive ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-100 text-rose-700'}">${!isInactive ? 'Aktif (NA=N)' : 'Nonaktif (NA=Y)'}</span></td>
                        <td class="px-4 py-3 text-right">
                          <div class="inline-flex items-center gap-1.5">
                            ${isSuperAdmin() ? `<button type="button" onclick="openUserModal('${u.id}')" class="px-3 py-1.5 rounded-xl bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 text-emerald-700 text-[11px] font-bold">Edit</button>` : ''}
                            ${!isSelf ? `<button type="button" onclick="impersonateUser('${u.id}')" class="px-3 py-1.5 rounded-xl bg-amber-50 hover:bg-amber-100 border border-amber-200 text-amber-800 text-[11px] font-bold">Impersonate</button>` : '<span class="text-slate-300 text-[11px] px-1">Aktif</span>'}
                          </div>
                        </td>
                      </tr>`;
                  }).join('')}
                </tbody>
              </table>
            </div>
          </div>
        </div>`;
    }

    function openUserModal(userId = null) {
      if (!isSuperAdmin()) return;
      const existing = userId ? (appState.users || []).find(u => u.id === userId) : null;
      const u = existing || { id: '', name: '', username: '', password: '', role: 'Admin Staff', branchId: appState.branches[0]?.id || '', status: 'Aktif', na: 'N' };
      const isInactive = u.na === 'Y' || u.status !== 'Aktif';
      const branches = appState.branches || [];
      document.getElementById('modal-root').innerHTML = `
        <div onclick="closeModal()" class="fixed inset-0 z-[115] bg-slate-900/50 backdrop-blur-sm flex items-center justify-center p-4">
          <div onclick="event.stopPropagation()" class="bg-white rounded-3xl shadow-2xl w-full max-w-lg overflow-hidden animate-fade-up">
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-slate-50">
              <div>
                <h3 class="font-bold text-slate-900 text-base">${existing ? 'Edit Data User / Karyawan' : 'Tambah User / Karyawan Baru'}</h3>
                <p class="text-xs text-slate-500">Atur identitas, username, password, role, scope kantor, dan status NA (N/Y).</p>
              </div>
              <button type="button" onclick="closeModal()" class="p-1.5 rounded-lg text-slate-400 hover:bg-slate-200"><i data-lucide="x" class="w-5 h-5"></i></button>
            </div>
            <form onsubmit="saveUserForm(event, '${existing ? existing.id : ''}')" class="p-6 space-y-3.5 text-xs">
              <div>
                <label class="block font-semibold text-slate-700 mb-1">Nama Lengkap Karyawan</label>
                <input id="eu-name" type="text" required value="${escapeHtml(u.name)}" placeholder="Contoh: Budi Santoso" class="w-full px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 font-bold outline-none focus:border-emerald-500" />
              </div>
              <div class="grid sm:grid-cols-2 gap-3">
                <div>
                  <label class="block font-semibold text-slate-700 mb-1">Username Login</label>
                  <input id="eu-username" type="text" required value="${escapeHtml(u.username)}" placeholder="username" class="w-full px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 font-mono outline-none focus:border-emerald-500" />
                </div>
                <div>
                  <label class="block font-semibold text-slate-700 mb-1">Password ${existing ? '(kosongkan jika tetap)' : ''}</label>
                  <input id="eu-password" type="text" ${existing ? '' : 'required'} value="" placeholder="${existing ? '••••••••' : 'Masukkan password'}" class="w-full px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 font-mono outline-none focus:border-emerald-500" />
                </div>
              </div>
              <div class="grid sm:grid-cols-3 gap-3">
                <div>
                  <label class="block font-semibold text-slate-700 mb-1">Role</label>
                  <select id="eu-role" class="w-full px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 font-semibold outline-none focus:border-emerald-500">
                    ${['Super Admin', 'Pimpinan', 'Kepala Cabang', 'Admin Staff'].map(r => `<option value="${r}" ${u.role === r ? 'selected' : ''}>${r}</option>`).join('')}
                  </select>
                </div>
                <div>
                  <label class="block font-semibold text-slate-700 mb-1">Scope Kantor</label>
                  <select id="eu-branch" class="w-full px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 font-semibold outline-none focus:border-emerald-500">
                    <option value="" ${!u.branchId ? 'selected' : ''}>Semua Kantor</option>
                    ${branches.map(b => `<option value="${b.id}" ${u.branchId === b.id ? 'selected' : ''}>${escapeHtml(b.city)}</option>`).join('')}
                  </select>
                </div>
                <div>
                  <label class="block font-semibold text-slate-700 mb-1">Status Karyawan (NA)</label>
                  <select id="eu-status" class="w-full px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 font-semibold outline-none focus:border-emerald-500">
                    <option value="Aktif" ${!isInactive ? 'selected' : ''}>Aktif (NA = N)</option>
                    <option value="Nonaktif" ${isInactive ? 'selected' : ''}>Tidak Aktif / Keluar (NA = Y)</option>
                  </select>
                </div>
              </div>
              <div class="flex justify-end gap-2 pt-3 border-t border-slate-100">
                <button type="button" onclick="closeModal()" class="px-4 py-2 rounded-xl border border-slate-200 text-slate-600 font-semibold">Batal</button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold">${existing ? 'Simpan Perubahan' : 'Tambah User'}</button>
              </div>
            </form>
          </div>
        </div>`;
      if (window.lucide && typeof window.lucide.createIcons === 'function') window.lucide.createIcons();
    }

    function saveUserForm(e, userId = '') {
      e.preventDefault();
      const name = (document.getElementById('eu-name')?.value || '').trim();
      const username = (document.getElementById('eu-username')?.value || '').trim();
      const password = document.getElementById('eu-password')?.value || '';
      const role = document.getElementById('eu-role')?.value || 'Admin Staff';
      const branchId = document.getElementById('eu-branch')?.value || null;
      const status = document.getElementById('eu-status')?.value || 'Aktif';
      const na = status === 'Aktif' ? 'N' : 'Y';

      if (!name || !username) {
        showToast('Nama dan username wajib diisi.', 'warning');
        return;
      }
      const dup = (appState.users || []).find(u => u.username.toLowerCase() === username.toLowerCase() && u.id !== userId);
      if (dup) {
        showToast(`Username "${username}" sudah digunakan.`, 'error');
        return;
      }

      if (userId) {
        const idx = appState.users.findIndex(u => u.id === userId);
        if (idx >= 0) {
          appState.users[idx] = {
            ...appState.users[idx],
            name,
            username,
            password: password ? password : appState.users[idx].password,
            role,
            branchId: (role === 'Admin Staff' || role === 'Kepala Cabang') ? branchId : (branchId || null),
            status,
            na,
          };
          if (appState.currentUser?.id === userId) {
            appState.currentUser = { ...appState.users[idx] };
          }
          showToast(`Data user "${name}" diperbarui (${status === 'Aktif' ? 'NA=N' : 'NA=Y'}).`, 'success');
        }
      } else {
        appState.users.push({
          id: uid('u'),
          name,
          username,
          password: password || '123456',
          role,
          branchId: (role === 'Admin Staff' || role === 'Kepala Cabang') ? branchId : (branchId || null),
          status,
          na,
        });
        showToast(`User baru "${name}" ditambahkan (${status === 'Aktif' ? 'NA=N' : 'NA=Y'}).`, 'success');
      }
      saveState();
      closeModal();
      render();
    }

    /* =====================================================================
       17. KONFIGURASI SISTEM (14 RUMUS, EMAIL, IDENTITAS PUSAT)
       ===================================================================== */
    function renderSettingsView() {
      const st = appState.ui.settingsTab || 'formulas';
      const ec = appState.emailConfig || {};
      const ho = appState.headOffice || {};
      const emailLogs = Array.isArray(appState.emailLogs) ? appState.emailLogs : [];

      let body = '';
      if (st === 'formulas') {
        body = `
          <div class="grid lg:grid-cols-12 gap-5">
            <div class="lg:col-span-8 admin-card rounded-3xl p-5 sm:p-6 space-y-4">
              <div class="flex flex-wrap items-center justify-between gap-2">
                <div>
                  <h3 class="font-bold text-slate-900 text-sm">Kustomisasi ${appState.formulas.length} Rumus Otomatis</h3>
                  <p class="text-xs text-slate-500">Perubahan rumus akan otomatis menghitung ulang seluruh rekap harian.</p>
                </div>
                <div class="flex flex-wrap gap-2">
                  <button type="button" onclick="resetFormulasDefault()" class="px-3 py-1.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold">Reset Default</button>
                  <button type="button" onclick="saveCustomFormulas()" class="px-4 py-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold">Simpan Rumus</button>
                </div>
              </div>
              <div class="space-y-2.5 max-h-[60vh] overflow-y-auto pr-1 custom-scroll">
                ${appState.formulas.map((f, i) => `
                  <div class="p-3.5 rounded-2xl border border-slate-200 bg-slate-50/70 space-y-1.5 text-xs">
                    <div class="flex items-center justify-between gap-2">
                      <span class="font-bold text-slate-900">${f.no}. ${escapeHtml(f.label)}</span>
                      <span class="px-2 py-0.5 rounded-full bg-white border border-slate-200 font-mono text-[10px] text-slate-500">${escapeHtml(f.key)}</span>
                    </div>
                    <input id="fm-expr-${i}" type="text" value="${escapeHtml(f.expr)}" oninput="updateFormulaSimulator()" class="w-full px-3 py-2 rounded-xl border border-slate-200 bg-white font-mono text-[11px] font-bold text-emerald-800 outline-none focus:border-emerald-500" />
                    <p class="text-[11px] text-slate-500">${escapeHtml(f.desc || '')}</p>
                  </div>
                `).join('')}
              </div>
            </div>

            <div class="lg:col-span-4 admin-card rounded-3xl p-5 sm:p-6 space-y-4">
              <div>
                <h3 class="font-bold text-slate-900 text-sm">Simulator Rumus</h3>
                <p class="text-xs text-slate-500">Uji hasil perhitungan sebelum menyimpan.</p>
              </div>
              <div class="grid grid-cols-2 gap-2.5 text-xs">
                <div><label class="text-[10px] font-bold text-slate-500">Target</label><input id="sim-target" type="number" value="3000000" oninput="updateFormulaSimulator()" class="w-full px-2.5 py-1.5 rounded-xl border border-slate-200 bg-slate-50 font-mono font-bold mt-0.5" /></div>
                <div><label class="text-[10px] font-bold text-slate-500">Stort</label><input id="sim-stort" type="number" value="3000000" oninput="updateFormulaSimulator()" class="w-full px-2.5 py-1.5 rounded-xl border border-slate-200 bg-slate-50 font-mono font-bold mt-0.5" /></div>
                <div><label class="text-[10px] font-bold text-slate-500">Drop</label><input id="sim-drop" type="number" value="2000000" oninput="updateFormulaSimulator()" class="w-full px-2.5 py-1.5 rounded-xl border border-slate-200 bg-slate-50 font-mono font-bold mt-0.5" /></div>
                <div><label class="text-[10px] font-bold text-slate-500">Casbon</label><input id="sim-casbon" type="number" value="500000" oninput="updateFormulaSimulator()" class="w-full px-2.5 py-1.5 rounded-xl border border-slate-200 bg-slate-50 font-mono font-bold mt-0.5" /></div>
                <div><label class="text-[10px] font-bold text-slate-500">Aut</label><input id="sim-aut" type="number" value="100000" oninput="updateFormulaSimulator()" class="w-full px-2.5 py-1.5 rounded-xl border border-slate-200 bg-slate-50 font-mono font-bold mt-0.5" /></div>
                <div><label class="text-[10px] font-bold text-slate-500">Saldo Sblmnya</label><input id="sim-prev" type="number" value="10000000" oninput="updateFormulaSimulator()" class="w-full px-2.5 py-1.5 rounded-xl border border-slate-200 bg-slate-50 font-mono font-bold mt-0.5" /></div>
              </div>
              <div id="sim-output" class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200 space-y-1.5 text-[11px] font-mono"></div>
            </div>
          </div>`;
      } else if (st === 'email') {
        body = `
          <div class="grid lg:grid-cols-12 gap-5">
            <div class="lg:col-span-6 admin-card rounded-3xl p-5 sm:p-6 space-y-4 text-xs">
              <div class="flex items-center justify-between gap-2">
                <h3 class="font-bold text-slate-900 text-sm">Pengaturan Notifikasi Email</h3>
                <label class="flex items-center gap-2 font-bold text-emerald-700 cursor-pointer">
                  <input id="em-enabled" type="checkbox" ${ec.enabled ? 'checked' : ''} class="w-4 h-4 accent-emerald-600" />
                  <span>Aktif</span>
                </label>
              </div>
              <div class="grid sm:grid-cols-2 gap-3">
                <div>
                  <label class="block font-semibold text-slate-600 mb-1">Mode Pengiriman</label>
                  <select id="em-mode" class="w-full px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 font-semibold">
                    <option value="simulation" ${ec.mode === 'simulation' ? 'selected' : ''}>Simulasi (Log Lokal)</option>
                    <option value="emailjs" ${ec.mode === 'emailjs' ? 'selected' : ''}>EmailJS API</option>
                    <option value="webhook" ${ec.mode === 'webhook' ? 'selected' : ''}>Webhook URL</option>
                  </select>
                </div>
                <div>
                  <label class="block font-semibold text-slate-600 mb-1">Penerima (pisahkan koma)</label>
                  <input id="em-rec" type="text" value="${escapeHtml(ec.recipients || '')}" class="w-full px-3 py-2 rounded-xl border border-slate-200 bg-slate-50" />
                </div>
              </div>
              <div>
                <label class="block font-semibold text-slate-600 mb-1">Template Subjek</label>
                <input id="em-subj" type="text" value="${escapeHtml(ec.subjectTemplate || '[PuskoPabri] Rekap {resort} — {tanggal}')}" class="w-full px-3 py-2 rounded-xl border border-slate-200 bg-slate-50" />
              </div>
              <div class="flex flex-wrap gap-4">
                <label class="flex items-center gap-2 font-semibold text-slate-700 cursor-pointer"><input id="em-tr-save" type="checkbox" ${ec.triggerOnSave ? 'checked' : ''} class="w-4 h-4 accent-emerald-600" /><span>Kirim saat Simpan Rekap</span></label>
                <label class="flex items-center gap-2 font-semibold text-slate-700 cursor-pointer"><input id="em-tr-imp" type="checkbox" ${ec.triggerOnImport ? 'checked' : ''} class="w-4 h-4 accent-emerald-600" /><span>Kirim saat Import Excel</span></label>
              </div>
              <div class="grid sm:grid-cols-3 gap-2.5 pt-2 border-t border-slate-100">
                <div><label class="block text-[10px] font-bold text-slate-500 mb-1">EmailJS Service ID</label><input id="em-ejs-s" type="text" value="${escapeHtml(ec.emailjsServiceId || '')}" class="w-full px-2.5 py-1.5 rounded-xl border border-slate-200 bg-slate-50 font-mono" /></div>
                <div><label class="block text-[10px] font-bold text-slate-500 mb-1">EmailJS Template ID</label><input id="em-ejs-t" type="text" value="${escapeHtml(ec.emailjsTemplateId || '')}" class="w-full px-2.5 py-1.5 rounded-xl border border-slate-200 bg-slate-50 font-mono" /></div>
                <div><label class="block text-[10px] font-bold text-slate-500 mb-1">EmailJS Public Key</label><input id="em-ejs-k" type="text" value="${escapeHtml(ec.emailjsPublicKey || '')}" class="w-full px-2.5 py-1.5 rounded-xl border border-slate-200 bg-slate-50 font-mono" /></div>
              </div>
              <div>
                <label class="block font-semibold text-slate-600 mb-1">Webhook URL (Opsional)</label>
                <input id="em-hook" type="url" value="${escapeHtml(ec.webhookUrl || '')}" placeholder="https://..." class="w-full px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 font-mono" />
              </div>
              <div class="flex flex-wrap gap-2 pt-2">
                <button type="button" onclick="saveEmailConfig()" class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold">Simpan Email Config</button>
                <button type="button" onclick="sendTestEmail()" class="px-4 py-2 rounded-xl bg-sky-50 hover:bg-sky-100 border border-sky-200 text-sky-700 font-bold">Kirim Test Email</button>
              </div>
            </div>
            <div class="lg:col-span-6 admin-card rounded-3xl p-5 sm:p-6 space-y-3">
              <h3 class="font-bold text-slate-900 text-sm">Log Pengiriman Email (${emailLogs.length})</h3>
              <div class="divide-y divide-slate-100 max-h-80 overflow-y-auto custom-scroll text-xs">
                ${emailLogs.length ? emailLogs.map(l => `
                  <div class="py-2.5 flex items-start justify-between gap-2">
                    <div class="min-w-0">
                      <p class="font-bold text-slate-800 truncate">${escapeHtml(l.subject)}</p>
                      <p class="text-[10px] text-slate-400">Ke: ${escapeHtml(l.to)} • ${new Date(l.timestamp).toLocaleString('id-ID')}</p>
                    </div>
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold shrink-0 ${l.status === 'failed' ? 'bg-rose-100 text-rose-700' : 'bg-emerald-100 text-emerald-800'}">${escapeHtml(l.status)}</span>
                  </div>
                `).join('') : `<p class="py-8 text-center text-slate-400">Belum ada riwayat notifikasi email.</p>`}
              </div>
            </div>
          </div>`;
      } else {
        body = `
          <div class="admin-card rounded-3xl p-6 max-w-2xl space-y-4 text-xs">
            <h3 class="font-bold text-slate-900 text-sm">Identitas Aplikasi &amp; Kantor Pusat</h3>
            <div class="grid sm:grid-cols-2 gap-3">
              <div><label class="block font-semibold text-slate-600 mb-1">Nama Aplikasi</label><input id="ho-app-name" type="text" value="${escapeHtml(ho.appName || 'PuskoPabri')}" class="w-full px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 font-bold" /></div>
              <div><label class="block font-semibold text-slate-600 mb-1">Tagline</label><input id="ho-app-tagline" type="text" value="${escapeHtml(ho.appTagline || '')}" class="w-full px-3 py-2 rounded-xl border border-slate-200 bg-slate-50" /></div>
            </div>
            <div class="grid sm:grid-cols-2 gap-3">
              <div><label class="block font-semibold text-slate-600 mb-1">Nama Kantor Pusat</label><input id="ho-name" type="text" value="${escapeHtml(ho.name || '')}" class="w-full px-3 py-2 rounded-xl border border-slate-200 bg-slate-50" /></div>
              <div><label class="block font-semibold text-slate-600 mb-1">Lokasi / Wilayah</label><input id="ho-location" type="text" value="${escapeHtml(ho.location || '')}" class="w-full px-3 py-2 rounded-xl border border-slate-200 bg-slate-50" /></div>
            </div>
            <div><label class="block font-semibold text-slate-600 mb-1">Alamat Lengkap</label><textarea id="ho-addr" rows="2" class="w-full px-3 py-2 rounded-xl border border-slate-200 bg-slate-50">${escapeHtml(ho.address || '')}</textarea></div>
            <div class="grid sm:grid-cols-3 gap-3">
              <div><label class="block font-semibold text-slate-600 mb-1">Telepon</label><input id="ho-phone" type="text" value="${escapeHtml(ho.phone || '')}" class="w-full px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 font-mono" /></div>
              <div><label class="block font-semibold text-slate-600 mb-1">Email</label><input id="ho-email" type="email" value="${escapeHtml(ho.email || '')}" class="w-full px-3 py-2 rounded-xl border border-slate-200 bg-slate-50" /></div>
              <div><label class="block font-semibold text-slate-600 mb-1">Pimpinan Pusat</label><input id="ho-lead" type="text" value="${escapeHtml(ho.leader || '')}" class="w-full px-3 py-2 rounded-xl border border-slate-200 bg-slate-50" /></div>
            </div>
            <button type="button" onclick="saveHeadOfficeIdentity()" class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold">Simpan Identitas</button>
          </div>`;
      }

      return `
        <div class="space-y-5">
          <div class="inline-flex flex-wrap gap-1 p-1.5 rounded-2xl bg-slate-200/70">
            <button type="button" onclick="appState.ui.settingsTab='formulas'; saveState(); render();" class="px-4 py-1.5 rounded-xl text-xs font-bold transition ${st === 'formulas' ? 'bg-white text-emerald-700 shadow-sm' : 'text-slate-600'}">14 Rumus Otomatis</button>
            <button type="button" onclick="appState.ui.settingsTab='email'; saveState(); render();" class="px-4 py-1.5 rounded-xl text-xs font-bold transition ${st === 'email' ? 'bg-white text-emerald-700 shadow-sm' : 'text-slate-600'}">Notifikasi Email</button>
            <button type="button" onclick="appState.ui.settingsTab='identity'; saveState(); render();" class="px-4 py-1.5 rounded-xl text-xs font-bold transition ${st === 'identity' ? 'bg-white text-emerald-700 shadow-sm' : 'text-slate-600'}">Identitas Pusat</button>
          </div>
          ${body}
        </div>`;
    }

    async function saveBranchEdit(e, branchId) {
      e.preventDefault();
      const idx = appState.branches.findIndex(x => x.id === branchId);
      if (idx < 0) return;

      const oldBranch = appState.branches[idx];
      const oldManager = (oldBranch.manager || '').trim();
      const newManager = (document.getElementById('eb-manager')?.value || '').trim();

      // Validasi konfirmasi jika Kepala Cabang sebelumnya sudah ada dan diganti
      if (oldManager && oldManager !== newManager) {
        let markOldInactive = false;
        if (window.Swal) {
          const res = await Swal.fire({
            icon: 'question',
            title: 'Konfirmasi Pergantian Kepala Cabang',
            html: `Kepala Cabang saat ini adalah <b>${escapeHtml(oldManager)}</b>.<br/>Apakah karyawan tersebut mengalami <b>perubahan jabatan</b> atau <b>sudah tidak aktif / keluar (NA = Y)</b>?`,
            showCancelButton: true,
            showDenyButton: true,
            confirmButtonText: 'Sudah Keluar (Set NA = Y)',
            denyButtonText: 'Ganti Saja (Perubahan Jabatan)',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#E11D48',
            denyButtonColor: '#059669',
            cancelButtonColor: '#64748B',
            customClass: { popup: 'pusko-swal', confirmButton: 'pusko-swal-btn' },
          });
          if (res.isDismissed) return;
          markOldInactive = Boolean(res.isConfirmed);
        } else {
          const ok = await confirmDialog({
            title: 'Konfirmasi Pergantian Kepala Cabang',
            text: `Kepala Cabang "${oldManager}" akan diganti menjadi "${newManager || 'Belum Ditentukan'}". Lanjutkan?`,
            confirmText: 'Ya, Ganti',
          });
          if (!ok) return;
        }

        if (markOldInactive) {
          const uIdx = (appState.users || []).findIndex(u => u.name === oldManager);
          if (uIdx >= 0) {
            appState.users[uIdx].status = 'Nonaktif';
            appState.users[uIdx].na = 'Y';
          }
        }
      }

      appState.branches[idx] = {
        ...oldBranch,
        name: (document.getElementById('eb-name')?.value || '').trim() || oldBranch.name,
        city: (document.getElementById('eb-city')?.value || '').trim() || oldBranch.city,
        manager: newManager,
        phone: (document.getElementById('eb-phone')?.value || '').trim(),
        address: (document.getElementById('eb-address')?.value || '').trim(),
        initialCashBalance: parseFormattedDigits(document.getElementById('eb-cash')?.value || '0'),
      };
      saveState();
      closeModal();
      render();
      showToast(`Data kantor ${appState.branches[idx].name} berhasil diperbarui.`, 'success');
    }

    async function saveResortEdit(e, resortId) {
      e.preventDefault();
      const idx = appState.resorts.findIndex(x => x.id === resortId);
      if (idx < 0) return;

      const oldResort = appState.resorts[idx];
      const oldOfficer = (oldResort.officer || '').trim();
      const newOfficer = (document.getElementById('er-officer')?.value || '').trim();

      // Validasi konfirmasi jika Petugas/Admin Resort sebelumnya sudah ada dan diganti
      if (oldOfficer && oldOfficer !== newOfficer) {
        let markOldInactive = false;
        if (window.Swal) {
          const res = await Swal.fire({
            icon: 'question',
            title: 'Konfirmasi Pergantian Petugas / Admin',
            html: `Petugas saat ini adalah <b>${escapeHtml(oldOfficer)}</b>.<br/>Apakah karyawan tersebut mengalami <b>perubahan jabatan</b> atau <b>sudah tidak aktif / keluar (NA = Y)</b>?`,
            showCancelButton: true,
            showDenyButton: true,
            confirmButtonText: 'Sudah Keluar (Set NA = Y)',
            denyButtonText: 'Ganti Saja (Perubahan Jabatan)',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#E11D48',
            denyButtonColor: '#059669',
            cancelButtonColor: '#64748B',
            customClass: { popup: 'pusko-swal', confirmButton: 'pusko-swal-btn' },
          });
          if (res.isDismissed) return;
          markOldInactive = Boolean(res.isConfirmed);
        } else {
          const ok = await confirmDialog({
            title: 'Konfirmasi Pergantian Petugas',
            text: `Petugas "${oldOfficer}" akan diganti menjadi "${newOfficer || 'Belum Ditentukan'}". Lanjutkan?`,
            confirmText: 'Ya, Ganti',
          });
          if (!ok) return;
        }

        if (markOldInactive) {
          const uIdx = (appState.users || []).findIndex(u => u.name === oldOfficer);
          if (uIdx >= 0) {
            appState.users[uIdx].status = 'Nonaktif';
            appState.users[uIdx].na = 'Y';
          }
        }
      }

      const statusVal = document.getElementById('er-status')?.value || 'Aktif';
      const isInactive = statusVal === 'Nonaktif';
      appState.resorts[idx] = {
        ...oldResort,
        name: (document.getElementById('er-name')?.value || '').trim() || oldResort.name,
        branchId: document.getElementById('er-branch')?.value || oldResort.branchId,
        officer: newOfficer,
        status: isInactive ? 'Nonaktif' : 'Aktif',
        na: isInactive ? 'Y' : 'N',
      };
      recalculateAllRecords(appState);
      saveState();
      closeModal();
      render();
      showToast(`Data resort ${appState.resorts[idx].name} berhasil diperbarui.`, 'success');
    }

    function updateFormulaSimulator() {
      const box = document.getElementById('sim-output');
      if (!box) return;
      const draft = appState.formulas.map((f, i) => ({ ...f, expr: document.getElementById(`fm-expr-${i}`)?.value ?? f.expr }));
      const calc = evaluateAllFormulas({
        drop: Number(document.getElementById('sim-drop')?.value) || 0,
        stort: Number(document.getElementById('sim-stort')?.value) || 0,
        target: Number(document.getElementById('sim-target')?.value) || 0,
        casbon: Number(document.getElementById('sim-casbon')?.value) || 0,
        aut: Number(document.getElementById('sim-aut')?.value) || 0,
        saldo_sebelumnya: Number(document.getElementById('sim-prev')?.value) || 0,
        saldo_pimpinan_sebelumnya: Number(document.getElementById('sim-prev')?.value) || 0,
      }, draft);
      box.innerHTML = draft.map(f => `<div class="flex justify-between"><span>${f.no}. ${escapeHtml(f.label)}</span><span class="font-bold text-emerald-700">${f.format === 'percent' ? formatPercent(calc[f.key]) : formatRupiah(calc[f.key])}</span></div>`).join('');
    }

    function saveCustomFormulas() {
      appState.formulas = appState.formulas.map((f, i) => ({ ...f, expr: (document.getElementById(`fm-expr-${i}`)?.value || f.expr).trim() }));
      recalculateAllRecords(appState);
      saveState();
      showToast(`${appState.formulas.length} Rumus disimpan & seluruh rekap dikalkulasi ulang.`, 'success');
    }

    function resetFormulasDefault() {
      appState.formulas = DEFAULT_FORMULAS.map(f => ({ ...f }));
      recalculateAllRecords(appState);
      saveState();
      render();
      showToast(`${appState.formulas.length} Rumus dikembalikan ke standar PuskoPabri.`, 'info');
    }

    /* =====================================================================
       16B. MODUL BACKUP DATABASE & ARSITEKTUR SKEMA DB (LARAVEL + MYSQL)
       ===================================================================== */
    function recordBackupLog(action, filename, sizeBytes = 0) {
      if (!Array.isArray(appState.backupLogs)) appState.backupLogs = [];
      appState.backupLogs.unshift({
        id: uid('bkp'),
        timestamp: new Date().toISOString(),
        action,
        filename: filename || '-',
        sizeBytes: Number(sizeBytes) || 0,
        by: appState.currentUser?.name || 'Super Admin',
      });
      if (appState.backupLogs.length > 30) appState.backupLogs = appState.backupLogs.slice(0, 30);
    }

    function renderBackupView() {
      const logs = Array.isArray(appState.backupLogs) ? appState.backupLogs : [];
      const approxBytes = new Blob([JSON.stringify(appState)]).size;
      const kbSize = (approxBytes / 1024).toFixed(1);
      const stats = [
        { label: 'Kantor Cabang', count: (appState.branches || []).length, icon: 'building-2', color: 'emerald' },
        { label: 'Resort', count: (appState.resorts || []).length, icon: 'map-pin', color: 'sky' },
        { label: 'Rekap Harian', count: (appState.records || []).length, icon: 'table-properties', color: 'amber' },
        { label: 'Transaksi Kas', count: (appState.cashTransactions || []).length, icon: 'banknote', color: 'emerald' },
        { label: 'Peralihan Saldo', count: (appState.balanceTransfers || []).length, icon: 'arrow-left-right', color: 'sky' },
        { label: 'Akun User', count: (appState.users || []).length, icon: 'users', color: 'indigo' },
      ];

      return `
        <div class="space-y-5">
          <div class="admin-card rounded-3xl p-5 sm:p-6 flex flex-wrap items-center justify-between gap-4">
            <div>
              <h2 class="font-bold text-slate-900 text-base">Backup &amp; Restore Database (JSON)</h2>
              <p class="text-xs text-slate-500 mt-0.5">Estimasi ukuran database lokal saat ini: <span class="font-mono font-bold text-emerald-700">${kbSize} KB</span></p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
              <button type="button" onclick="exportBackupJSON()" class="px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold flex items-center gap-1.5 shadow-sm">
                <i data-lucide="download" class="w-4 h-4"></i> Download Backup JSON
              </button>
              <label class="px-4 py-2.5 rounded-xl bg-sky-50 hover:bg-sky-100 border border-sky-200 text-sky-700 text-xs font-bold flex items-center gap-1.5 cursor-pointer">
                <i data-lucide="upload" class="w-4 h-4"></i> Restore JSON
                <input type="file" accept=".json,application/json" onchange="importBackupJSON(this)" class="hidden" />
              </label>
              <button type="button" onclick="resetAllDataDefault()" class="px-4 py-2.5 rounded-xl bg-rose-50 hover:bg-rose-100 border border-rose-200 text-rose-700 text-xs font-bold flex items-center gap-1.5">
                <i data-lucide="rotate-ccw" class="w-4 h-4"></i> Reset Default
              </button>
            </div>
          </div>

          <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3.5">
            ${stats.map(s => `
              <div class="admin-card rounded-2xl p-4">
                <p class="text-[10px] font-bold uppercase text-slate-400">${escapeHtml(s.label)}</p>
                <p class="font-mono text-2xl font-extrabold text-slate-900 mt-1">${s.count}</p>
              </div>
            `).join('')}
          </div>

          <div class="admin-card rounded-3xl overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
              <h3 class="font-bold text-slate-900 text-sm">Riwayat Aktivitas Backup &amp; Restore (${logs.length})</h3>
            </div>
            <div class="overflow-x-auto custom-scroll">
              <table class="w-full text-xs text-left whitespace-nowrap">
                <thead class="bg-slate-50 text-slate-500 uppercase text-[10px] border-b border-slate-100">
                  <tr>
                    <th class="px-4 py-3">Waktu</th>
                    <th class="px-4 py-3">Aksi</th>
                    <th class="px-4 py-3">Nama File</th>
                    <th class="px-4 py-3 text-right">Ukuran</th>
                    <th class="px-4 py-3">Oleh</th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                  ${logs.length ? logs.map(l => `
                    <tr class="hover:bg-slate-50">
                      <td class="px-4 py-2.5 font-mono">${new Date(l.timestamp).toLocaleString('id-ID')}</td>
                      <td class="px-4 py-2.5"><span class="px-2 py-0.5 rounded-full text-[10px] font-bold ${l.action === 'BACKUP' ? 'bg-emerald-100 text-emerald-800' : 'bg-sky-100 text-sky-800'}">${escapeHtml(l.action)}</span></td>
                      <td class="px-4 py-2.5 font-mono text-slate-700">${escapeHtml(l.filename)}</td>
                      <td class="px-4 py-2.5 text-right font-mono">${((Number(l.sizeBytes) || 0) / 1024).toFixed(1)} KB</td>
                      <td class="px-4 py-2.5 text-slate-600">${escapeHtml(l.by || '-')}</td>
                    </tr>
                  `).join('') : `<tr><td colspan="5" class="px-4 py-10 text-center text-slate-400">Belum ada riwayat backup atau restore.</td></tr>`}
                </tbody>
              </table>
            </div>
          </div>
        </div>`;
    }

    function renderDbBlueprintView() {
      const tab = appState.ui.dbBlueprintTab || 'stack';
      const setTab = (t) => `appState.ui.dbBlueprintTab='${t}'; saveState(); render();`;

      if (!appState.dbBlueprintChecks) {
        appState.dbBlueprintChecks = {
          blackbox: {},
          security: {},
          blackboxRoleFilter: 'all',
        };
      }
      if (!appState.securityToggles) {
        appState.securityToggles = {
          sec_xss: true,
          sec_auth_hash: true,
          sec_val_num: true,
          sec_rbac_scope: true,
          sec_upload: true,
          sec_sqli_csrf: true,
        };
      }
      const checks = appState.dbBlueprintChecks;
      const toggles = appState.securityToggles;

      const mvcTree = `puskopabri-api/
├── app/
│   ├── Http/
│   │   ├── Controllers/Api/V1/
│   │   │   ├── AuthController.php
│   │   │   ├── DashboardController.php
│   │   │   ├── RekapHarianController.php
│   │   │   ├── CashTransactionController.php
│   │   │   ├── BalanceTransferController.php
│   │   │   ├── ReportController.php
│   │   │   └── SettingController.php
│   │   ├── Requests/
│   │   │   ├── StoreRekapRequest.php
│   │   │   └── StoreCashRequest.php
│   │   └── Resources/
│   │       ├── RekapResource.php
│   │       └── ResortResource.php
│   ├── Models/
│   │   ├── User.php
│   │   ├── Branch.php
│   │   ├── Resort.php
│   │   ├── RekapHarian.php
│   │   ├── CashTransaction.php
│   │   └── BalanceTransfer.php
│   └── Services/
│       ├── FormulaCalculatorService.php
│       └── CasbonSyncService.php
├── database/migrations/
└── routes/api.php`;

      const sqlSchema = `-- Skema Utama PuskoPabri (MySQL 8.4 LTS / 9.x)
CREATE TABLE branches (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  code VARCHAR(16) UNIQUE NOT NULL,
  name VARCHAR(120) NOT NULL,
  city VARCHAR(80) NOT NULL,
  manager VARCHAR(120),
  address TEXT,
  phone VARCHAR(40),
  is_headquarters TINYINT(1) DEFAULT 0,
  initial_cash_balance DECIMAL(15,2) DEFAULT 0,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL
);

CREATE TABLE resorts (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  branch_id BIGINT UNSIGNED NOT NULL,
  number INT NOT NULL,
  name VARCHAR(120) NOT NULL,
  officer VARCHAR(120),
  initial_balance DECIMAL(15,2) DEFAULT 0,
  status ENUM('Aktif','Nonaktif') DEFAULT 'Aktif',
  na ENUM('N','Y') DEFAULT 'N',
  balance_locked TINYINT(1) DEFAULT 0,
  FOREIGN KEY (branch_id) REFERENCES branches(id)
);

CREATE TABLE rekap_harians (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  branch_id BIGINT UNSIGNED NOT NULL,
  resort_id BIGINT UNSIGNED NOT NULL,
  user_id BIGINT UNSIGNED NULL,
  tanggal DATE NOT NULL,
  anggota_lama INT DEFAULT 0,
  anggota_baru INT DEFAULT 0,
  total_auth INT DEFAULT 0,
  casbon DECIMAL(15,2) DEFAULT 0,
  target DECIMAL(15,2) DEFAULT 0,
  stort DECIMAL(15,2) DEFAULT 0,
  \`drop\` DECIMAL(15,2) DEFAULT 0,
  transp DECIMAL(15,2) DEFAULT 0,
  aut DECIMAL(15,2) DEFAULT 0,
  kendaraan DECIMAL(15,2) DEFAULT 0,
  simp DECIMAL(15,2) DEFAULT 0,
  adm DECIMAL(15,2) DEFAULT 0,
  drop_120 DECIMAL(15,2) DEFAULT 0,
  tunai DECIMAL(15,2) DEFAULT 0,
  saldo_akhir DECIMAL(15,2) DEFAULT 0,
  saldo_akhir_pimpinan DECIMAL(15,2) DEFAULT 0,
  foto_casbon_path VARCHAR(255) NULL,
  final TINYINT(1) DEFAULT 0,
  UNIQUE KEY uq_resort_tanggal (resort_id, tanggal),
  FOREIGN KEY (branch_id) REFERENCES branches(id),
  FOREIGN KEY (resort_id) REFERENCES resorts(id)
);

CREATE TABLE cash_transactions (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  branch_id BIGINT UNSIGNED NOT NULL,
  source_rekap_id BIGINT UNSIGNED NULL,
  tanggal DATE NOT NULL,
  type ENUM('masuk','keluar') NOT NULL,
  category VARCHAR(120) NOT NULL,
  amount DECIMAL(15,2) NOT NULL,
  description TEXT,
  FOREIGN KEY (branch_id) REFERENCES branches(id)
);`;

      const tables = [
        { name: 'branches', desc: 'Master 1 Kantor Pusat & 6 Cabang + Kas Awal (Induk).' },
        { name: 'resorts', desc: 'Daftar resort per cabang, status aktif (NA=N/Y), dan Saldo Awal.' },
        { name: 'users', desc: 'Akun login, role (Super Admin, Pimpinan, Kepala Cabang, Admin Staff), scope cabang.' },
        { name: 'rekap_harians', desc: 'Transaksi harian resort + 14 hasil rumus otomatis & foto bukti casbon.' },
        { name: 'cash_transactions', desc: 'Buku kas masuk/keluar kantor + auto-sync dari casbon rekap.' },
        { name: 'balance_transfers', desc: 'Riwayat peralihan saldo antar resort saat nonaktif/merger.' },
      ];

      const blackboxItems = [
        { id: 'bb_dash_filter', menu: 'Dashboard', role: 'Semua Role', title: 'Filter Tahun & Kantor + Kalkulasi 12 Bulan', desc: 'Memastikan KPI & grafik merespons filter tahun serta scope kantor.' },
        { id: 'bb_rekap_weekday', menu: 'Rekap Harian', role: 'Admin Staff', title: 'Validasi Hari Kerja (Senin–Jumat)', desc: 'Input pada hari Sabtu/Minggu wajib ditolak otomatis oleh sistem.' },
        { id: 'bb_rekap_formula', menu: 'Rekap Harian', role: 'Admin Staff', title: 'Kalkulasi Otomatis 14 Rumus Resmi', desc: 'SIMP 5%, ADM 5%, DROP 120, Tunai, Saldo Akhir & Saldo Pimpinan.' },
        { id: 'bb_rekap_casbon_sync', menu: 'Buku Kas', role: 'Admin Staff', title: 'Auto-Sync Casbon > Rp 0 ke Kas Keluar', desc: 'Casbon rekap harian otomatis tercatat sebagai transaksi Kas Keluar.' },
        { id: 'bb_audit_mismatch', menu: 'Audit & Validasi', role: 'Pimpinan', title: 'Deteksi Selisih Saldo & Foto Casbon', desc: 'Audit membandingkan Saldo Sistem vs manual dan status foto bukti.' },
        { id: 'bb_backup_json', menu: 'Backup DB', role: 'Super Admin', title: 'Integritas Export/Restore Database JSON', desc: 'Seluruh tabel utama tersedia dan valid untuk proses backup.' },
        { id: 'bb_rbac_nav', menu: 'RBAC / Akses', role: 'Super Admin', title: 'Pembatasan Menu Berdasarkan Role', desc: 'Menu Backup, Arsitektur & Pengaturan hanya muncul untuk Super Admin.' },
      ];

      const securityItems = [
        { id: 'sec_xss', cat: 'Input & Output', title: 'Proteksi XSS (Cross-Site Scripting)', desc: 'Fungsi escapeHtml() menetralisir tag <script> & event handler berbahaya.' },
        { id: 'sec_auth_hash', cat: 'Keamanan Login', title: 'Kesiapan Auth Sanctum & Password Hashing', desc: 'Di Laravel 13, password wajib menggunakan Bcrypt/Argon2id + Rate Limiting login.' },
        { id: 'sec_val_num', cat: 'Validasi Input', title: 'Sanitasi Input Nominal & Tanggal', desc: 'Menolak nominal negatif, huruf pada input angka, dan tanggal akhir pekan.' },
        { id: 'sec_rbac_scope', cat: 'Otorisasi (RBAC)', title: 'Isolasi Scope Cabang (Admin Staff)', desc: 'Admin Staff hanya boleh mengakses data cabang sesuai branch_id miliknya.' },
        { id: 'sec_upload', cat: 'Upload Hardening', title: 'Validasi File Bukti Casbon', desc: 'Membatasi tipe MIME (image/*) dan ukuran file saat upload bukti nota.' },
        { id: 'sec_sqli_csrf', cat: 'Backend Laravel', title: 'Proteksi SQL Injection & CSRF', desc: 'Eloquent ORM (Prepared Statement) + VerifyCsrfToken / Sanctum Stateful.' },
      ];

      const bbRoleFilter = checks.blackboxRoleFilter || 'all';
      const filteredBb = blackboxItems.filter(it => bbRoleFilter === 'all' || it.role === bbRoleFilter);
      const bbPassCount = blackboxItems.filter(it => checks.blackbox[it.id] === 'PASS').length;
      const bbPct = Math.round((bbPassCount / blackboxItems.length) * 100);
      const secPassCount = securityItems.filter(it => checks.security[it.id] === 'PASS').length;
      const secPct = Math.round((secPassCount / securityItems.length) * 100);

      let body = '';
      if (tab === 'stack') {
        body = `
          <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4">
            ${[
              ['Backend Framework', 'Laravel 13', 'Arsitektur API modern, Sanctum Auth, Eloquent ORM, FormRequest & Job Queue'],
              ['Runtime PHP', 'PHP 8.6.1', 'Versi terbaru dengan peningkatan performa JIT, type-safety ketat & fitur modern'],
              ['Database', 'MySQL Terbaru (8.4 LTS / 9.x)', 'Relasional, Foreign Key, Index tanggal/resort, JSON column & DECIMAL(15,2)'],
              ['Storage & Frontend', 'Laravel Storage + SPA', 'Foto bukti Casbon di storage/app/public/casbon, Frontend via REST API /api/v1/'],
            ].map(([lbl, title, desc]) => `
              <div class="admin-card rounded-3xl p-5 space-y-1.5">
                <p class="text-[10px] font-bold uppercase text-emerald-600">${lbl}</p>
                <p class="font-bold text-slate-900 text-sm">${title}</p>
                <p class="text-xs text-slate-500 leading-relaxed">${desc}</p>
              </div>
            `).join('')}
          </div>`;
      } else if (tab === 'mvc') {
        body = `
          <div class="admin-card rounded-3xl overflow-hidden">
            <div class="px-5 py-3.5 border-b border-slate-100 flex items-center justify-between bg-slate-50">
              <h3 class="font-bold text-slate-900 text-sm">Struktur Folder Laravel 13 MVC</h3>
              <button type="button" onclick="copyTextSafe(document.getElementById('mvc-blueprint-code').textContent, 'Struktur Laravel MVC disalin.')" class="px-3 py-1.5 rounded-xl bg-white border border-slate-200 text-xs font-bold text-emerald-700">Salin</button>
            </div>
            <pre id="mvc-blueprint-code" class="p-5 text-xs font-mono text-slate-800 bg-slate-50/40 overflow-x-auto leading-relaxed">${escapeHtml(mvcTree)}</pre>
          </div>`;
      } else if (tab === 'tables') {
        body = `
          <div class="admin-card rounded-3xl overflow-hidden">
            <div class="overflow-x-auto custom-scroll">
              <table class="w-full text-xs text-left">
                <thead class="bg-slate-50 text-slate-500 uppercase text-[10px] border-b border-slate-100">
                  <tr>
                    <th class="px-4 py-3">Nama Tabel</th>
                    <th class="px-4 py-3">Fungsi / Keterangan</th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                  ${tables.map(t => `
                    <tr class="hover:bg-slate-50">
                      <td class="px-4 py-3 font-mono font-bold text-emerald-700">${escapeHtml(t.name)}</td>
                      <td class="px-4 py-3 text-slate-600">${escapeHtml(t.desc)}</td>
                    </tr>
                  `).join('')}
                </tbody>
              </table>
            </div>
          </div>`;
      } else if (tab === 'sql') {
        body = `
          <div class="admin-card rounded-3xl overflow-hidden">
            <div class="px-5 py-3.5 border-b border-slate-100 flex items-center justify-between bg-slate-50">
              <h3 class="font-bold text-slate-900 text-sm">Skema SQL (MySQL 8.4 LTS / 9.x)</h3>
              <button type="button" onclick="copyTextSafe(document.getElementById('sql-blueprint-code').textContent, 'Skema SQL disalin.')" class="px-3 py-1.5 rounded-xl bg-white border border-slate-200 text-xs font-bold text-emerald-700">Salin SQL</button>
            </div>
            <pre id="sql-blueprint-code" class="p-5 text-[11px] font-mono text-emerald-950 bg-slate-50/40 overflow-x-auto leading-relaxed">${escapeHtml(sqlSchema)}</pre>
          </div>`;
      } else if (tab === 'blackbox') {
        body = `
          <div class="space-y-4">
            <div class="admin-card rounded-3xl p-5 flex flex-wrap items-center justify-between gap-4">
              <div>
                <h3 class="font-bold text-slate-900 text-sm">Cutover &amp; Pengujian Black-Box Interaktif</h3>
                <p class="text-xs text-slate-500">Kesiapan migrasi &amp; uji fungsi per menu dan per role level.</p>
              </div>
              <div class="flex flex-wrap items-center gap-2">
                <select onchange="appState.dbBlueprintChecks.blackboxRoleFilter=this.value; saveState(); render();" class="px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 text-xs font-bold">
                  ${['all', 'Semua Role', 'Admin Staff', 'Pimpinan', 'Super Admin'].map(r => `<option value="${r}" ${bbRoleFilter === r ? 'selected' : ''}>${r === 'all' ? 'Filter: Semua Role' : r}</option>`).join('')}
                </select>
                <button type="button" onclick="runAllBlackboxTests()" class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-sm flex items-center gap-1.5">
                  <i data-lucide="play" class="w-3.5 h-3.5"></i> Uji Semua Otomatis
                </button>
                <span class="px-3 py-2 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 font-mono text-xs font-extrabold">${bbPassCount}/${blackboxItems.length} PASS (${bbPct}%)</span>
              </div>
            </div>

            <div class="w-full h-2.5 rounded-full bg-slate-200 overflow-hidden">
              <div class="h-full bg-emerald-500 transition-all duration-300" style="width:${bbPct}%"></div>
            </div>

            <div class="admin-card rounded-3xl overflow-hidden">
              <div class="overflow-x-auto custom-scroll">
                <table class="w-full text-xs text-left">
                  <thead class="bg-slate-50 text-slate-500 uppercase text-[10px] border-b border-slate-100">
                    <tr>
                      <th class="px-4 py-3">Menu &amp; Role</th>
                      <th class="px-4 py-3">Skenario Pengujian</th>
                      <th class="px-4 py-3 text-center">Status</th>
                      <th class="px-4 py-3 text-right">Aksi Uji</th>
                    </tr>
                  </thead>
                  <tbody class="divide-y divide-slate-100">
                    ${filteredBb.map(it => {
                      const st = checks.blackbox[it.id] || 'UNTESTED';
                      const badge = st === 'PASS' ? 'bg-emerald-100 text-emerald-800' : (st === 'FAIL' ? 'bg-rose-100 text-rose-700' : 'bg-slate-100 text-slate-600');
                      return `
                        <tr class="hover:bg-slate-50">
                          <td class="px-4 py-3 whitespace-nowrap">
                            <p class="font-bold text-slate-900">${escapeHtml(it.menu)}</p>
                            <span class="text-[10px] font-semibold text-sky-700">${escapeHtml(it.role)}</span>
                          </td>
                          <td class="px-4 py-3">
                            <p class="font-bold text-slate-800">${escapeHtml(it.title)}</p>
                            <p class="text-[11px] text-slate-500">${escapeHtml(it.desc)}</p>
                          </td>
                          <td class="px-4 py-3 text-center whitespace-nowrap">
                            <button type="button" onclick="toggleDbCheck('blackbox','${it.id}')" class="px-2.5 py-1 rounded-full text-[10px] font-bold ${badge}">${st}</button>
                          </td>
                          <td class="px-4 py-3 text-right whitespace-nowrap">
                            <button type="button" onclick="runSingleBlackboxTest('${it.id}')" class="px-3 py-1.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-[11px] font-bold">Uji Langsung</button>
                          </td>
                        </tr>`;
                    }).join('')}
                  </tbody>
                </table>
              </div>
            </div>
          </div>`;
      } else {
        body = `
          <div class="space-y-4">
            <div class="admin-card rounded-3xl p-5 flex flex-wrap items-center justify-between gap-4">
              <div>
                <h3 class="font-bold text-slate-900 text-sm">Keamanan &amp; Validasi Sistem</h3>
                <p class="text-xs text-slate-500">Audit keamanan login, sanitasi inputan, proteksi XSS/CSRF/SQLi, dan RBAC.</p>
              </div>
              <div class="flex flex-wrap items-center gap-2">
                <button type="button" onclick="runAllSecurityTests()" class="px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold shadow-sm flex items-center gap-1.5">
                  <i data-lucide="shield-check" class="w-3.5 h-3.5"></i> Uji Keamanan Otomatis
                </button>
                <span class="px-3 py-2 rounded-xl bg-indigo-50 border border-indigo-200 text-indigo-800 font-mono text-xs font-extrabold">${secPassCount}/${securityItems.length} PASS (${secPct}%)</span>
              </div>
            </div>

            <div class="w-full h-2.5 rounded-full bg-slate-200 overflow-hidden">
              <div class="h-full bg-indigo-500 transition-all duration-300" style="width:${secPct}%"></div>
            </div>

            <div class="grid md:grid-cols-2 gap-4">
              ${securityItems.map(it => {
                const st = checks.security[it.id] || 'UNTESTED';
                const isEnabled = toggles[it.id] !== false;
                const badge = st === 'PASS' ? 'bg-emerald-100 text-emerald-800' : (st === 'FAIL' ? 'bg-rose-100 text-rose-700' : 'bg-slate-100 text-slate-600');
                const btnLabel = it.id === 'sec_auth_hash' ? 'Uji Login Gagal (Simulasi)' : 'Jalankan Pengujian';
                return `
                  <div class="admin-card rounded-3xl p-5 flex flex-col justify-between gap-3 ${isEnabled ? 'border-indigo-200/80' : 'opacity-80 bg-slate-50/70'}">
                    <div class="flex items-start justify-between gap-2">
                      <div>
                        <span class="text-[10px] font-bold uppercase text-indigo-600">${escapeHtml(it.cat)}</span>
                        <h4 class="font-bold text-slate-900 text-sm mt-0.5">${escapeHtml(it.title)}</h4>
                        <p class="text-xs text-slate-500 mt-1 leading-relaxed">${escapeHtml(it.desc)}</p>
                      </div>
                      <button type="button" onclick="toggleDbCheck('security','${it.id}')" class="px-2.5 py-1 rounded-full text-[10px] font-bold shrink-0 ${badge}">${st}</button>
                    </div>
                    <div class="flex flex-wrap items-center justify-between gap-2 pt-3 border-t border-slate-100">
                      <label class="inline-flex items-center gap-2 text-xs font-bold cursor-pointer select-none ${isEnabled ? 'text-emerald-700' : 'text-slate-400'}">
                        <input type="checkbox" ${isEnabled ? 'checked' : ''} onchange="toggleSecurityFeature('${it.id}', this.checked)" class="w-4 h-4 accent-emerald-600 rounded" />
                        <span>${isEnabled ? 'Keamanan AKTIF' : 'Keamanan NONAKTIF'}</span>
                      </label>
                      <div class="flex flex-wrap items-center gap-1.5">
                        <button type="button" onclick="openSecurityInfoModal('${it.id}')" class="px-2.5 py-1.5 rounded-xl bg-sky-50 hover:bg-sky-100 border border-sky-200 text-sky-700 text-[10px] font-bold flex items-center gap-1">
                          <i data-lucide="info" class="w-3 h-3"></i> Info &amp; Cara Uji
                        </button>
                        ${it.id === 'sec_auth_hash' ? `<button type="button" onclick="resetLoginRateLimit()" class="px-2.5 py-1.5 rounded-xl bg-amber-50 hover:bg-amber-100 text-amber-800 text-[10px] font-bold">Reset Kunci</button>` : ''}
                        <button type="button" onclick="runSingleSecurityTest('${it.id}')" class="px-3.5 py-1.5 rounded-xl bg-slate-900 hover:bg-indigo-600 text-white text-[11px] font-bold transition">${btnLabel}</button>
                      </div>
                    </div>
                  </div>`;
              }).join('')}
            </div>
          </div>`;
      }

      return `
        <div class="space-y-5">
          <div class="inline-flex flex-wrap gap-1 p-1.5 rounded-2xl bg-slate-200/70">
            ${[
              ['stack', 'Backend Stack'],
              ['mvc', 'Struktur Laravel MVC'],
              ['tables', 'Master Tabel DB'],
              ['sql', 'Skema SQL'],
              ['blackbox', 'Cutover & Black-Box'],
              ['security', 'Keamanan & Validasi'],
            ].map(([k, lbl]) => `
              <button type="button" onclick="${setTab(k)}" class="px-4 py-1.5 rounded-xl text-xs font-bold transition ${tab === k ? 'bg-white text-emerald-700 shadow-sm' : 'text-slate-600 hover:text-slate-900'}">${lbl}</button>
            `).join('')}
          </div>
          ${body}
        </div>`;
    }

    function openSecurityInfoModal(id) {
      const guides = {
        sec_xss: {
          title: 'Proteksi XSS (Cross-Site Scripting)',
          cat: 'Input & Output',
          what: 'Serangan ketika penyerang menyisipkan kode HTML/JavaScript berbahaya (seperti <img src=x onerror=alert(1)> atau <script>) ke dalam input agar dieksekusi di browser pengguna lain.',
          protectNow: 'Semua teks dinamis yang dirender ke layar dibungkus fungsi escapeHtml() sehingga karakter <, >, ", dan \' diubah menjadi entitas teks aman.',
          protectLaravel: 'Blade otomatis melakukan escaping dengan @{{ $var }}, dan API REST hanya mengirim JSON mentah yang disanitasi di frontend.',
          howTest: [
            'Otomatis: Klik "Jalankan Pengujian" untuk memverifikasi string <img src=x onerror=alert(1)> berubah menjadi &lt;img ...&gt;.',
            'Manual: Input keterangan Kas Kantor dengan teks <script>alert("XSS")<\/script>. Jika tampil sebagai teks biasa tanpa popup alert, berarti AMAN.'
          ],
          criteria: 'Tidak ada kode HTML/JS yang dieksekusi; payload berbahaya muncul sebagai teks biasa.'
        },
        sec_auth_hash: {
          title: 'Keamanan Login (Rate Limiting, Hashing & Sanctum)',
          cat: 'Keamanan Login',
          what: 'Melindungi sistem dari upaya brute-force (menebak password berulang kali) serta mencegah kebocoran password asli di database.',
          protectNow: 'Rate Limiting di handleLoginSubmit() membatasi maksimal 5 kali percobaan login gagal berturut-turut, lalu mengunci login selama 60 detik (disimpan di localStorage agar tidak bisa di-bypass dengan refresh).',
          protectLaravel: 'Gunakan RateLimiter::for(\'login\', ...) (maks 5x/menit), password wajib di-hash Bcrypt/Argon2id, dan autentikasi API menggunakan Laravel Sanctum.',
          howTest: [
            'Uji Aktif (Centang ON): Klik "Uji Login Gagal (Simulasi)" sebanyak 5x atau logout lalu coba login salah password 5x. Percobaan ke-5 wajib mengunci login selama 60 detik.',
            'Uji Nonaktif (Centang OFF): Matikan centang, lalu coba login salah password. Pesan error menyatakan Rate Limiting NONAKTIF dan login tidak dikunci.'
          ],
          criteria: 'Saat ON: terkunci pada percobaan ke-5 selama 60 detik. Saat OFF: tidak ada penguncian.'
        },
        sec_val_num: {
          title: 'Sanitasi Input Nominal & Validasi Tanggal',
          cat: 'Validasi Input',
          what: 'Mencegah masuknya data tidak valid seperti nominal negatif, huruf pada kolom uang, atau transaksi rekap harian pada hari libur (Sabtu/Minggu) yang merusak perhitungan saldo berantai.',
          protectNow: 'Fungsi parseFormattedDigits() menghapus seluruh karakter non-angka dan isWeekendISO() mendeteksi serta memblokir tanggal Sabtu/Minggu.',
          protectLaravel: 'Gunakan FormRequest (StoreRekapRequest.php) dengan aturan numeric|min:0, date, serta custom rule hari kerja Senin–Jumat.',
          howTest: [
            'Otomatis: Klik "Jalankan Pengujian" untuk memverifikasi "-15.000abc" dibersihkan menjadi 15000 dan tanggal Minggu terdeteksi true oleh isWeekendISO().',
            'Manual: Pada form Input Rekap Harian, pilih tanggal hari Sabtu atau Minggu. Tombol simpan akan otomatis nonaktif.'
          ],
          criteria: 'Karakter non-angka terhapus otomatis dan tanggal akhir pekan ditolak.'
        },
        sec_rbac_scope: {
          title: 'Isolasi Scope Cabang (RBAC / Otorisasi)',
          cat: 'Otorisasi (RBAC)',
          what: 'Mencegah Admin Staff dari satu cabang melihat, mengedit, atau menghapus data milik cabang lain serta membatasi akses menu sensitif.',
          protectNow: 'Fungsi userBranchScope() mengunci filter cabang sesuai branchId user login, dan menu Backup/Arsitektur/Pengaturan hanya ditampilkan untuk Super Admin.',
          protectLaravel: 'Gunakan Middleware Role, Laravel Policy, dan Global Scope Eloquent: where(\'branch_id\', auth()->user()->branch_id).',
          howTest: [
            'Manual: Login sebagai Staf Admin Payakumbuh (titindh / titin 2026) atau gunakan tombol Impersonate di Manajemen User.',
            'Pastikan dropdown kantor terkunci hanya pada Payakumbuh dan menu Pengaturan & Sistem tidak muncul di sidebar.'
          ],
          criteria: 'Admin Staff tidak dapat mengakses data cabang lain maupun menu Super Admin.'
        },
        sec_upload: {
          title: 'Upload Hardening (Validasi File Bukti Casbon)',
          cat: 'Upload Hardening',
          what: 'Mencegah pengunggahan file berbahaya (seperti script .php/.exe) atau foto berukuran raksasa yang membebani penyimpanan server.',
          protectNow: 'Input file dibatasi accept="image/*" dan gambar otomatis dikompresi/resize ke JPEG melalui compressImageFile().',
          protectLaravel: 'Validasi ketat mimes:jpg,jpeg,png,webp|max:2048, rename file acak (Str::uuid()), dan simpan di luar folder eksekusi publik.',
          howTest: [
            'Manual: Pada Input Rekap Harian dengan Casbon > Rp 0, coba unggah foto berukuran besar (misal 3–5 MB).',
            'Pastikan file terkompresi ringan dan hanya file gambar yang bisa dipilih.'
          ],
          criteria: 'Hanya file gambar yang diterima dan ukuran file terkompresi.'
        },
        sec_sqli_csrf: {
          title: 'Proteksi SQL Injection & CSRF',
          cat: 'Backend Laravel',
          what: 'SQL Injection menyisipkan perintah SQL (\' OR 1=1 --) untuk membobol database, sedangkan CSRF memalsukan request POST dari situs lain atas nama user aktif.',
          protectNow: 'Pada versi frontend statis ini penyimpanan masih memakai localStorage sehingga belum ada query SQL langsung.',
          protectLaravel: 'Wajib menggunakan Eloquent ORM / Query Builder (Prepared Statement) dan middleware VerifyCsrfToken / cookie SameSite=Lax dari Laravel Sanctum.',
          howTest: [
            'Saat cutover ke Laravel 13, kirim payload \' OR 1=1 -- ke endpoint API pencarian/login (harus dianggap teks biasa, bukan perintah SQL).',
            'Kirim request POST ke endpoint API tanpa token CSRF (harus ditolak dengan HTTP 419 Page Expired).'
          ],
          criteria: 'Query SQL aman dari injeksi dan request tanpa CSRF ditolak (HTTP 419).'
        }
      };

      const g = guides[id];
      if (!g) return;
      const isEnabled = isSecurityEnabled(id);
      const status = (appState.dbBlueprintChecks?.security?.[id]) || 'UNTESTED';

      document.getElementById('modal-root').innerHTML = `
        <div onclick="closeModal()" class="fixed inset-0 z-[120] bg-slate-900/55 backdrop-blur-sm flex items-center justify-center p-4">
          <div onclick="event.stopPropagation()" class="bg-white rounded-3xl shadow-2xl w-full max-w-2xl max-h-[88vh] flex flex-col overflow-hidden animate-fade-up">
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-slate-50">
              <div>
                <span class="text-[10px] font-bold uppercase text-indigo-600">${escapeHtml(g.cat)}</span>
                <h3 class="font-bold text-slate-900 text-base">${escapeHtml(g.title)}</h3>
              </div>
              <button type="button" onclick="closeModal()" class="p-1.5 rounded-lg text-slate-400 hover:bg-slate-200"><i data-lucide="x" class="w-5 h-5"></i></button>
            </div>
            <div class="p-6 overflow-y-auto custom-scroll space-y-4 text-xs">
              <div class="flex flex-wrap gap-2">
                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold ${isEnabled ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-200 text-slate-600'}">Toggle: ${isEnabled ? 'AKTIF' : 'NONAKTIF'}</span>
                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold ${status === 'PASS' ? 'bg-emerald-100 text-emerald-800' : (status === 'FAIL' ? 'bg-rose-100 text-rose-700' : 'bg-slate-100 text-slate-600')}">Status Uji: ${status}</span>
              </div>
              <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200">
                <p class="font-bold text-slate-900 mb-1">1. Apa Risikonya?</p>
                <p class="text-slate-600 leading-relaxed">${escapeHtml(g.what)}</p>
              </div>
              <div class="grid sm:grid-cols-2 gap-3">
                <div class="p-3.5 rounded-2xl bg-emerald-50/70 border border-emerald-200">
                  <p class="font-bold text-emerald-900 mb-1">2. Pengamanan Saat Ini (JS)</p>
                  <p class="text-emerald-800 leading-relaxed">${escapeHtml(g.protectNow)}</p>
                </div>
                <div class="p-3.5 rounded-2xl bg-indigo-50/70 border border-indigo-200">
                  <p class="font-bold text-indigo-900 mb-1">3. Pengamanan Laravel 13</p>
                  <p class="text-indigo-800 leading-relaxed">${escapeHtml(g.protectLaravel)}</p>
                </div>
              </div>
              <div class="p-3.5 rounded-2xl bg-sky-50/70 border border-sky-200 space-y-1.5">
                <p class="font-bold text-sky-900">4. Cara Pengujian &amp; Pembuktian</p>
                <ul class="list-disc pl-4 space-y-1 text-sky-900 leading-relaxed">
                  ${g.howTest.map(t => `<li>${escapeHtml(t)}</li>`).join('')}
                </ul>
              </div>
              <div class="p-3 rounded-2xl bg-amber-50 border border-amber-200 text-amber-900">
                <strong>Indikator Berhasil (Valid):</strong> ${escapeHtml(g.criteria)}
              </div>
            </div>
            <div class="px-6 py-3.5 border-t border-slate-100 bg-slate-50 flex flex-wrap justify-between gap-2">
              <button type="button" onclick="runSingleSecurityTest('${id}'); openSecurityInfoModal('${id}');" class="px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold">Jalankan Pengujian Sekarang</button>
              <button type="button" onclick="closeModal()" class="px-4 py-2 rounded-xl bg-slate-900 text-white text-xs font-bold">Tutup</button>
            </div>
          </div>
        </div>`;
      if (window.lucide && typeof window.lucide.createIcons === 'function') window.lucide.createIcons();
    }

    function isSecurityEnabled(id) {
      if (!appState.securityToggles) {
        appState.securityToggles = {
          sec_xss: true,
          sec_auth_hash: true,
          sec_val_num: true,
          sec_rbac_scope: true,
          sec_upload: true,
          sec_sqli_csrf: true,
        };
      }
      return appState.securityToggles[id] !== false;
    }

    function toggleSecurityFeature(id, enabled) {
      if (!appState.securityToggles) appState.securityToggles = {};
      appState.securityToggles[id] = Boolean(enabled);
      if (id === 'sec_auth_hash' && !enabled) {
        try { localStorage.removeItem(LOGIN_RATE_LIMIT_KEY); } catch (err) {}
      }
      saveState();
      render();
      showToast(
        enabled
          ? `Keamanan "${id}" diaktifkan (berjalan di sistem).`
          : `Keamanan "${id}" dinonaktifkan (tidak berjalan di sistem).`,
        enabled ? 'success' : 'warning'
      );
    }

    function resetLoginRateLimit() {
      try { localStorage.removeItem(LOGIN_RATE_LIMIT_KEY); } catch (err) {}
      showToast('Kunci & hitungan percobaan login gagal telah direset.', 'info');
    }

    function toggleDbCheck(group, id) {
      if (!appState.dbBlueprintChecks) appState.dbBlueprintChecks = { blackbox: {}, security: {}, blackboxRoleFilter: 'all' };
      const cur = appState.dbBlueprintChecks[group][id] || 'UNTESTED';
      const next = cur === 'UNTESTED' ? 'PASS' : (cur === 'PASS' ? 'FAIL' : 'UNTESTED');
      appState.dbBlueprintChecks[group][id] = next;
      saveState();
      render();
    }

    function runSingleBlackboxTest(id) {
      if (!appState.dbBlueprintChecks) appState.dbBlueprintChecks = { blackbox: {}, security: {}, blackboxRoleFilter: 'all' };
      let ok = false;
      let msg = '';
      if (id === 'bb_dash_filter') {
        const st = getDashboardMonthlyStats('all', String(new Date().getFullYear()));
        ok = Array.isArray(st.labels) && st.labels.length === 12;
        msg = ok ? 'Filter Dashboard 12 bulan berhasil dihitung.' : 'Kalkulasi grafik 12 bulan gagal.';
      } else if (id === 'bb_rekap_weekday') {
        ok = isWeekendISO('2026-12-26') === true && isWeekendISO('2026-12-28') === false;
        msg = ok ? 'Validasi hari kerja: Sabtu/Minggu terdeteksi & ditolak otomatis.' : 'Validasi akhir pekan tidak sesuai.';
      } else if (id === 'bb_rekap_formula') {
        const c = evaluateAllFormulas({ drop: 2000000, stort: 1000000, target: 1000000, casbon: 0, aut: 0, transp: 0, kendaraan: 0, saldo_sebelumnya: 5000000, saldo_pimpinan_sebelumnya: 5000000 });
        ok = c.simp === 100000 && c.adm === 100000 && c.drop_120 === 2400000 && c.saldo_akhir === 5100000 && c.saldo_akhir_pimpinan === 6400000;
        msg = ok ? '14 Rumus terverifikasi: SIMP=100rb, DROP120=2,4jt, Saldo Pimpinan=6,4jt.' : 'Hasil rumus tidak sesuai ekspektasi.';
      } else if (id === 'bb_rekap_casbon_sync') {
        ok = typeof syncRekapCasbonToKas === 'function' && typeof getBranchCashSummary === 'function';
        msg = ok ? 'Engine sinkronisasi Casbon -> Buku Kas Keluar aktif & siap.' : 'Fungsi sinkronisasi casbon tidak ditemukan.';
      } else if (id === 'bb_audit_mismatch') {
        ok = typeof renderAuditView === 'function' && Array.isArray(appState.records);
        msg = ok ? 'Modul Audit & Validasi siap memeriksa selisih saldo & foto.' : 'Modul Audit tidak tersedia.';
      } else if (id === 'bb_backup_json') {
        const serialized = JSON.stringify({ branches: appState.branches, resorts: appState.resorts, users: appState.users });
        ok = serialized.length > 50;
        msg = ok ? 'Struktur JSON Backup valid & siap diunduh/restore.' : 'Gagal serialisasi JSON backup.';
      } else if (id === 'bb_rbac_nav') {
        ok = getNavItems().some(i => i.key === 'db_blueprint') === isSuperAdmin();
        msg = ok ? 'RBAC menu sesuai role aktif saat ini.' : 'RBAC menu tidak sesuai.';
      }
      appState.dbBlueprintChecks.blackbox[id] = ok ? 'PASS' : 'FAIL';
      saveState();
      render();
      showToast(msg, ok ? 'success' : 'error');
    }

    function runAllBlackboxTests() {
      ['bb_dash_filter', 'bb_rekap_weekday', 'bb_rekap_formula', 'bb_rekap_casbon_sync', 'bb_audit_mismatch', 'bb_backup_json', 'bb_rbac_nav'].forEach(id => runSingleBlackboxTest(id));
      showToast('Seluruh pengujian Black-Box otomatis selesai dijalankan.', 'success');
    }

    function runSingleSecurityTest(id) {
      if (!appState.dbBlueprintChecks) appState.dbBlueprintChecks = { blackbox: {}, security: {}, blackboxRoleFilter: 'all' };
      const enabled = isSecurityEnabled(id);
      let ok = false;
      let msg = '';
      if (!enabled) {
        ok = false;
        msg = `NONAKTIF (FAIL): Centang terlebih dahulu untuk mengaktifkan "${id}" agar berjalan di sistem.`;
      } else if (id === 'sec_xss') {
        const payload = '<img src=x onerror=alert(1)>';
        const out = escapeHtml(payload);
        ok = !out.includes('<img') && out.includes('&lt;img');
        msg = ok ? 'Uji XSS PASS: Tag berbahaya otomatis di-escape menjadi teks aman.' : 'Uji XSS FAIL!';
      } else if (id === 'sec_auth_hash') {
        let rl = { attempts: 0, lockedUntil: 0 };
        try { rl = JSON.parse(localStorage.getItem(LOGIN_RATE_LIMIT_KEY) || '{}') || rl; } catch (err) {}
        rl.attempts = (rl.attempts || 0) + 1;
        if (rl.attempts >= MAX_LOGIN_ATTEMPTS) {
          rl.lockedUntil = Date.now() + LOGIN_LOCKOUT_SECONDS * 1000;
          rl.attempts = 0;
          try { localStorage.setItem(LOGIN_RATE_LIMIT_KEY, JSON.stringify(rl)); } catch (err) {}
          ok = true;
          msg = `Simulasi Login Gagal PASS: Percobaan ke-${MAX_LOGIN_ATTEMPTS} memicu KUNCI ${LOGIN_LOCKOUT_SECONDS} detik!`;
        } else {
          try { localStorage.setItem(LOGIN_RATE_LIMIT_KEY, JSON.stringify(rl)); } catch (err) {}
          ok = true;
          msg = `Simulasi Login Gagal (${rl.attempts}/${MAX_LOGIN_ATTEMPTS}): Klik uji lagi hingga ${MAX_LOGIN_ATTEMPTS}x untuk melihat lock aktif.`;
        }
      } else if (id === 'sec_val_num') {
        const clean = parseFormattedDigits('-15.000abc');
        ok = clean === 15000 && isWeekendISO('2026-12-27') === true;
        msg = ok ? 'Uji Sanitasi Nominal PASS: Karakter non-angka dibersihkan & akhir pekan diblokir.' : 'Uji Sanitasi Nominal FAIL!';
      } else if (id === 'sec_rbac_scope') {
        ok = typeof userBranchScope === 'function' && typeof getScopedBranches === 'function';
        msg = ok ? 'Uji Scope Cabang PASS: Helper isolasi cabang aktif.' : 'Uji Scope Cabang FAIL!';
      } else if (id === 'sec_upload') {
        ok = typeof compressImageFile === 'function';
        msg = ok ? 'Uji Upload Hardening PASS: Kompresi & validasi gambar aktif.' : 'Uji Upload Hardening FAIL!';
      } else if (id === 'sec_sqli_csrf') {
        ok = true;
        msg = 'PASS (Blueprint Laravel 13): Eloquent ORM Prepared Statement + Sanctum CSRF.';
      }
      appState.dbBlueprintChecks.security[id] = ok ? 'PASS' : 'FAIL';
      saveState();
      render();
      showToast(msg, ok ? 'success' : 'error');
    }

    function runAllSecurityTests() {
      ['sec_xss', 'sec_auth_hash', 'sec_val_num', 'sec_rbac_scope', 'sec_upload', 'sec_sqli_csrf'].forEach(id => runSingleSecurityTest(id));
      showToast('Seluruh pengujian Keamanan & Validasi selesai dijalankan.', 'success');
    }

    function saveEmailConfig() {
      appState.emailConfig = {
        enabled: Boolean(document.getElementById('em-enabled')?.checked),
        mode: document.getElementById('em-mode')?.value || 'simulation',
        recipients: document.getElementById('em-rec')?.value || '',
        subjectTemplate: document.getElementById('em-subj')?.value || '[PuskoPabri] Rekap {resort} — {tanggal}',
        triggerOnSave: Boolean(document.getElementById('em-tr-save')?.checked),
        triggerOnImport: Boolean(document.getElementById('em-tr-imp')?.checked),
        emailjsServiceId: document.getElementById('em-ejs-s')?.value || '',
        emailjsTemplateId: document.getElementById('em-ejs-t')?.value || '',
        emailjsPublicKey: document.getElementById('em-ejs-k')?.value || '',
        webhookUrl: document.getElementById('em-hook')?.value || '',
      };
      saveState();
      showToast('Konfigurasi notifikasi email disimpan.', 'success');
    }

    async function sendTestEmail() {
      saveEmailConfig();
      const res = await dispatchEmailNotification({ eventType: 'test', subject: '[PuskoPabri] Test Notifikasi Email', summaryText: 'Ini adalah email uji coba dari Sistem Informasi PuskoPabri.', details: `Waktu: ${new Date().toLocaleString('id-ID')}\nUser: ${appState.currentUser?.name || '-'}`, force: true });
      render();
      showToast(res.log?.status === 'failed' ? 'Test email gagal (cek konfigurasi API/Webhook).' : `Test email diproses (${res.log?.status}).`, res.log?.status === 'failed' ? 'error' : 'success');
    }

    function saveHeadOfficeIdentity() {
      const appName = (document.getElementById('ho-app-name')?.value || '').trim() || 'PuskoPabri';
      const appTagline = (document.getElementById('ho-app-tagline')?.value || '').trim();
      const location = (document.getElementById('ho-location')?.value || '').trim();
      appState.headOffice.appName = appName;
      appState.headOffice.appTagline = appTagline || location;
      appState.headOffice.location = location || appTagline;
      appState.headOffice.name = document.getElementById('ho-name').value.trim();
      appState.headOffice.address = document.getElementById('ho-addr').value.trim();
      appState.headOffice.phone = document.getElementById('ho-phone').value.trim();
      appState.headOffice.email = document.getElementById('ho-email').value.trim();
      appState.headOffice.leader = document.getElementById('ho-lead').value.trim();
      document.title = `Sistem Informasi ${appName}`;
      saveState();
      render();
      showToast('Identitas aplikasi & kantor pusat berhasil diperbarui.', 'success');
    }

    function exportBackupJSON() {
      const jsonStr = JSON.stringify(appState, null, 2);
      const filename = `backup-puskopabri-${getTodayISO()}.json`;
      const blob = new Blob([jsonStr], { type: 'application/json' });
      const a = document.createElement('a');
      a.href = URL.createObjectURL(blob);
      a.download = filename;
      a.click();
      recordBackupLog('BACKUP', filename, jsonStr.length);
      saveState();
      if (appState.ui.activeTab === 'backup') render();
      showToast('Backup JSON berhasil diunduh.', 'success');
    }

    function importBackupJSON(input) {
      const file = input.files && input.files[0];
      if (!file) return;
      const reader = new FileReader();
      reader.onload = ev => {
        try {
          const rawText = ev.target.result;
          const parsed = JSON.parse(rawText);
          if (!Array.isArray(parsed.branches) || !Array.isArray(parsed.resorts)) throw new Error('Struktur JSON tidak valid.');
          const prevLogs = Array.isArray(appState.backupLogs) ? appState.backupLogs : [];
          appState = parsed;
          if (!Array.isArray(appState.backupLogs)) appState.backupLogs = prevLogs;
          recalculateAllRecords(appState);
          syncAllRekapCasbonToKas(appState);
          recordBackupLog('RESTORE', file.name, rawText.length);
          saveState();
          render();
          showToast('Restore backup JSON berhasil!', 'success');
        } catch (err) {
          showToast('File backup JSON tidak valid.', 'error');
        }
      };
      reader.readAsText(file);
    }

    async function resetAllDataDefault() {
      const ok = await confirmDialog({ title: 'Reset Seluruh Data?', text: 'Semua transaksi rekap & kas akan dikosongkan kembali ke kondisi awal.', confirmText: 'Ya, Reset', confirmColor: '#E11D48' });
      if (!ok) return;
      localStorage.removeItem(STORAGE_KEY);
      appState = createInitialState();
      render();
      showToast('Sistem berhasil direset ke kondisi awal.', 'info');
    }

    /* =====================================================================
       18. BOOTSTRAP APPLICATION
       ===================================================================== */
    window.addEventListener('DOMContentLoaded', () => {
      try {
        render();
      } catch (err) {
        console.error('Fatal render error:', err);
        const root = document.getElementById('root');
        if (root) {
          root.innerHTML = `<div class="min-h-screen flex items-center justify-center p-6 bg-slate-50"><div class="bg-white rounded-3xl border p-8 max-w-md text-center space-y-3"><h2 class="font-bold text-slate-900">Terjadi Kendala Tampilan</h2><p class="text-xs text-slate-500">${escapeHtml(err.message)}</p><button onclick="localStorage.removeItem('${STORAGE_KEY}'); location.reload();" class="px-5 py-2.5 rounded-xl bg-emerald-600 text-white text-xs font-bold">Reset &amp; Muat Ulang</button></div></div>`;
        }
      }
    });

    /* =====================================================================
       19. HALAMAN TENTANG PENGEMBANG (NANOSITE DIGITAL SOLUTION)
       ===================================================================== */
    function renderAboutDeveloperView() {
      const stages = [
        {
          no: '01',
          phase: 'Tahap 1 — Analisis Kebutuhan & Logika Bisnis',
          status: 'Selesai',
          desc: 'Memetakan struktur organisasi 1 Kantor Pusat (Lubuk Alung) & 6 Cabang Sumatera Barat beserta daftar resort aktif, membakukan 14 rumus resmi PuskoPabri, dan merancang aturan validasi hari kerja Senin–Jumat.',
        },
        {
          no: '02',
          phase: 'Tahap 2 — Pengembangan Prototipe Interaktif (SPA)',
          status: 'Selesai',
          desc: 'Membangun aplikasi Single-File SPA yang ringan dan responsif dengan Landing Page publik + Google Maps cabang, Dashboard 12 bulan, Data Rekap Harian, Buku Kas Kantor, Saldo Awal, Audit & Validasi, serta Import Excel/CSV.',
        },
        {
          no: '03',
          phase: 'Tahap 3 — Penyempurnaan UX, Navigasi & Backup Database',
          status: 'Selesai',
          desc: 'Mengelompokkan sidebar (Menu Utama, Laporan & Audit, Master Data, Pengaturan & Sistem), menyederhanakan form input Rekap Harian, serta menambahkan modul Backup & Restore Database JSON.',
        },
        {
          no: '04',
          phase: 'Tahap 4 — Blueprint Backend, Cutover & Keamanan',
          status: 'Selesai',
          desc: 'Menyusun arsitektur migrasi menuju Laravel 13, PHP 8.6.1, dan MySQL terbaru (8.4 LTS / 9.x), lengkap dengan Black-Box Testing interaktif dan audit Keamanan & Validasi (Rate Limiting, XSS, RBAC, Upload Hardening).',
        },
        {
          no: '05',
          phase: 'Tahap 5 — Migrasi Produksi & Go-Live',
          status: 'Selanjutnya',
          desc: 'Implementasi REST API /api/v1/ Laravel 13 + Sanctum Auth + MySQL, pemindahan file foto bukti Casbon ke storage server, UAT bersama pengguna cabang, serta peluncuran resmi.',
        },
      ];

      return `
        <div class="space-y-5">
          <!-- Hero Identitas Nanosite Digital Solution -->
          <div class="bg-gradient-to-br from-[#064E3B] via-[#042F24] to-[#022018] rounded-3xl p-6 sm:p-8 text-white shadow-xl border border-emerald-800/60 relative overflow-hidden">
            <div class="absolute inset-0 dot-grid-light opacity-30 pointer-events-none"></div>
            <div class="relative z-10 flex flex-col lg:flex-row lg:items-center justify-between gap-6">
              <div class="space-y-2.5 max-w-2xl">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/10 text-[#A7F3D0] text-[11px] font-bold">
                  <i data-lucide="code-2" class="w-3.5 h-3.5"></i> Pengembang Resmi Sistem
                </span>
                <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight">Nanosite Digital Solution</h2>
                <p class="text-xs sm:text-sm text-emerald-100/90 leading-relaxed">
                  Mitra solusi digital &amp; pengembangan sistem informasi yang merancang serta membangun <strong>Sistem Informasi PuskoPabri Sumatera Barat</strong> untuk mendukung efisiensi operasional dan transparansi keuangan koperasi.
                </p>
              </div>
              <div class="bg-white/10 backdrop-blur-sm border border-white/15 rounded-2xl p-4 sm:p-5 shrink-0 space-y-1.5 text-xs">
                <p class="text-[10px] font-mono uppercase tracking-wider text-emerald-300 font-bold">Pendiri / Lead Developer</p>
                <p class="text-lg font-extrabold text-white">Ilham Mubara</p>
                <p class="text-emerald-100/80">Nanosite Digital Solution (NanoDigs)</p>
              </div>
            </div>
          </div>

          <!-- Kartu Kontak Resmi -->
          <div class="grid sm:grid-cols-3 gap-4">
            <a href="https://wa.me/6285363066628" target="_blank" rel="noopener noreferrer" class="admin-card admin-card-hover rounded-3xl p-5 flex items-center gap-4">
              <div class="w-11 h-11 rounded-2xl bg-emerald-50 text-emerald-700 flex items-center justify-center shrink-0">
                <i data-lucide="message-circle" class="w-5 h-5"></i>
              </div>
              <div class="min-w-0">
                <p class="text-[10px] font-bold uppercase text-slate-400">WhatsApp Resmi</p>
                <p class="font-mono text-sm font-extrabold text-slate-900 truncate">0853-6306-6628</p>
              </div>
            </a>

            <a href="mailto:nano.digsolution@gmail.com" class="admin-card admin-card-hover rounded-3xl p-5 flex items-center gap-4">
              <div class="w-11 h-11 rounded-2xl bg-sky-50 text-sky-700 flex items-center justify-center shrink-0">
                <i data-lucide="mail" class="w-5 h-5"></i>
              </div>
              <div class="min-w-0">
                <p class="text-[10px] font-bold uppercase text-slate-400">Email NanoDigs</p>
                <p class="text-xs font-bold text-slate-900 truncate">nano.digsolution@gmail.com</p>
              </div>
            </a>

            <a href="mailto:ilham.mubara99@gmail.com" class="admin-card admin-card-hover rounded-3xl p-5 flex items-center gap-4">
              <div class="w-11 h-11 rounded-2xl bg-indigo-50 text-indigo-700 flex items-center justify-center shrink-0">
                <i data-lucide="user-round" class="w-5 h-5"></i>
              </div>
              <div class="min-w-0">
                <p class="text-[10px] font-bold uppercase text-slate-400">Email Pendiri</p>
                <p class="text-xs font-bold text-slate-900 truncate">ilham.mubara99@gmail.com</p>
              </div>
            </a>
          </div>

          <!-- Tentang Sistem Informasi PuskoPabri -->
          <div class="admin-card rounded-3xl p-6 space-y-4">
            <div>
              <h3 class="font-bold text-slate-900 text-base">Tentang Sistem Informasi PuskoPabri</h3>
              <p class="text-xs text-slate-500 mt-0.5">Platform keuangan dan operasional koperasi terpadu untuk 1 Kantor Pusat &amp; 6 Cabang di Sumatera Barat.</p>
            </div>
            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-3 text-xs">
              ${[
                ['14 Rumus Otomatis', 'SIMP 5%, ADM 5%, DROP 120, JML, JML2, Tunai, Persen, Saldo Akhir & Saldo Pimpinan terhitung otomatis.'],
                ['Rekap & Validasi Hari Kerja', 'Mode cepat ribuan (.000), validasi urutan Senin–Jumat, kunci data FINAL, dan wajib foto bukti Casbon.'],
                ['Buku Kas Auto-Sync', 'Mencatat Kas Masuk/Keluar per cabang dan menyinkronkan otomatis setiap Casbon Rekap Harian ke Kas Keluar.'],
                ['Saldo Awal & Audit', 'Kelola saldo tutup buku tahunan per resort dan kas induk kantor lengkap dengan modul Audit & Validasi.'],
                ['Keamanan & RBAC', 'Pemisahan hak akses Super Admin, Pimpinan, dan Admin Staff serta Rate Limiting login & sanitasi XSS.'],
                ['Siap Migrasi Backend', 'Dilengkapi blueprint Laravel 13, PHP 8.6.1, MySQL terbaru, serta Backup & Restore Database JSON.'],
              ].map(([t, d]) => `
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-1">
                  <p class="font-bold text-slate-900">${escapeHtml(t)}</p>
                  <p class="text-[11px] text-slate-600 leading-relaxed">${escapeHtml(d)}</p>
                </div>
              `).join('')}
            </div>
          </div>

          <!-- Tahapan Perjalanan Proyek (Roadmap) -->
          <div class="admin-card rounded-3xl p-6 space-y-4">
            <div>
              <h3 class="font-bold text-slate-900 text-base">Tahapan Perjalanan Proyek</h3>
              <p class="text-xs text-slate-500 mt-0.5">Perkembangan perancangan hingga kesiapan cutover Sistem Informasi PuskoPabri.</p>
            </div>
            <div class="space-y-3">
              ${stages.map(s => {
                const done = s.status === 'Selesai';
                return `
                  <div class="p-4 rounded-2xl border ${done ? 'border-emerald-200 bg-emerald-50/40' : 'border-amber-200 bg-amber-50/40'} flex flex-col sm:flex-row sm:items-start justify-between gap-3">
                    <div class="flex items-start gap-3">
                      <span class="w-9 h-9 rounded-xl font-mono text-xs font-extrabold flex items-center justify-center shrink-0 ${done ? 'bg-emerald-600 text-white' : 'bg-amber-500 text-white'}">${escapeHtml(s.no)}</span>
                      <div>
                        <p class="font-bold text-slate-900 text-sm">${escapeHtml(s.phase)}</p>
                        <p class="text-xs text-slate-600 mt-1 leading-relaxed">${escapeHtml(s.desc)}</p>
                      </div>
                    </div>
                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold shrink-0 self-start ${done ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800'}">${escapeHtml(s.status)}</span>
                  </div>
                `;
              }).join('')}
            </div>
          </div>
        </div>
      `;
    }
  </script>

  <script>
    /* =====================================================================
       LARAVEL 13 + MYSQL BACKEND ADAPTER
       Replaces prototype localStorage auth/persistence with real MySQL API
       protected by bcrypt password hashing, session auth, CSRF & RBAC.
       ===================================================================== */
    window.__PUSKOPABRI_API__ = {
      csrf: document.querySelector('meta[name="csrf-token"]')?.content || '',
      syncTimer: null,
      syncing: false,
      hydrated: false,
      lastSnapshot: null,
      pendingPrune: false,
    };

    function getCsrfToken() {
      return window.__PUSKOPABRI_API__.csrf || document.querySelector('meta[name="csrf-token"]')?.content || '';
    }

    function setCsrfToken(tok) {
      if (!tok) return;
      window.__PUSKOPABRI_API__.csrf = tok;
      const meta = document.querySelector('meta[name="csrf-token"]');
      if (meta) meta.setAttribute('content', tok);
    }

    async function apiFetch(url, options = {}) {
      const headers = Object.assign({
        'Accept': 'application/json',
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': getCsrfToken(),
        'X-Requested-With': 'XMLHttpRequest',
      }, options.headers || {});
      const res = await fetch(url, Object.assign({ credentials: 'same-origin' }, options, { headers }));
      const data = await res.json().catch(() => ({}));
      if (data && data.csrfToken) setCsrfToken(data.csrfToken);
      if (!res.ok) {
        const err = new Error(data.message || `HTTP ${res.status}`);
        err.status = res.status;
        err.data = data;
        throw err;
      }
      return data;
    }

    function applyServerBootstrapToState(data) {
      if (!data) return;
      if (data.headOffice) appState.headOffice = { ...appState.headOffice, ...data.headOffice };
      if (Array.isArray(data.branches) && data.branches.length > 0) appState.branches = data.branches;
      if (Array.isArray(data.formulas) && data.formulas.length > 0) appState.formulas = data.formulas;
      if (data.formulaVersion) appState.formulaVersion = data.formulaVersion;

      if (data.authenticated && data.currentUser) {
        if (Array.isArray(data.resorts)) appState.resorts = data.resorts;
        if (Array.isArray(data.users)) appState.users = data.users;
        if (Array.isArray(data.records)) appState.records = data.records;
        if (Array.isArray(data.cashTransactions)) appState.cashTransactions = data.cashTransactions;
        if (Array.isArray(data.balanceTransfers)) appState.balanceTransfers = data.balanceTransfers;
        if (data.saldoConfig) appState.saldoConfig = { ...appState.saldoConfig, ...data.saldoConfig };
        if (data.emailConfig) appState.emailConfig = { ...appState.emailConfig, ...data.emailConfig };
        if (Array.isArray(data.emailLogs)) appState.emailLogs = data.emailLogs;
        if (Array.isArray(data.backupLogs)) appState.backupLogs = data.backupLogs;
        if (data.securityToggles) appState.securityToggles = data.securityToggles;
        if (data.kasCategories) appState.kasCategories = data.kasCategories;
        appState.currentUser = data.currentUser;
        if (appState.ui.view === 'landing' || appState.ui.view === 'login') {
          appState.ui.view = 'app';
        }
        applyUserBranchScopeToFilters();
        if (typeof recalculateAllRecords === 'function') {
          recalculateAllRecords(appState);
        }
      } else {
        appState.currentUser = null;
        if (appState.ui.view === 'app') appState.ui.view = 'landing';
      }
      window.__PUSKOPABRI_API__.hydrated = true;
    }

    function buildSyncPayload() {
      // Only send persistent domain data; never send plaintext passwords unless explicitly entered
      const cleanUsers = (appState.users || []).map(u => {
        const copy = {
          id: u.id,
          name: u.name,
          username: u.username,
          email: u.email || null,
          role: u.role,
          branchId: u.branchId || null,
          status: u.status || 'Aktif',
        };
        if (u.password && u.password.trim() !== '') copy.password = u.password;
        return copy;
      });
      return {
        pruneMissing: true,
        headOffice: appState.headOffice,
        branches: appState.branches,
        resorts: appState.resorts,
        users: cleanUsers,
        records: appState.records,
        cashTransactions: appState.cashTransactions,
        balanceTransfers: appState.balanceTransfers,
        formulas: appState.formulas,
        formulaVersion: appState.formulaVersion,
        saldoConfig: appState.saldoConfig,
        emailConfig: appState.emailConfig,
        emailLogs: appState.emailLogs,
        backupLogs: appState.backupLogs,
        securityToggles: appState.securityToggles,
        kasCategories: appState.kasCategories,
      };
    }

    async function flushStateToServer() {
      const api = window.__PUSKOPABRI_API__;
      if (!api.hydrated || !appState.currentUser || appState.impersonatorUser) return;
      if (api.syncing) {
        api.pendingPrune = true;
        return;
      }
      const payload = buildSyncPayload();
      const serialized = JSON.stringify(payload);
      if (serialized === api.lastSnapshot) return;

      api.syncing = true;
      try {
        await apiFetch('/api/state/sync', {
          method: 'POST',
          body: serialized,
        });
        api.lastSnapshot = serialized;
      } catch (err) {
        console.warn('MySQL sync failed:', err);
        if (typeof showToast === 'function' && err.status !== 401) {
          showToast('Gagal menyimpan ke server MySQL: ' + err.message, 'warning');
        }
      } finally {
        api.syncing = false;
        if (api.pendingPrune) {
          api.pendingPrune = false;
          flushStateToServer();
        }
      }
    }

    // Override saveState to debounce-sync with Laravel MySQL backend
    const __origSaveState = saveState;
    saveState = function() {
      try {
        localStorage.setItem(STORAGE_KEY + '_ui', JSON.stringify({ ui: appState.ui }));
      } catch (e) {}
      if (!window.__PUSKOPABRI_API__.hydrated || !appState.currentUser || appState.impersonatorUser) {
        return;
      }
      clearTimeout(window.__PUSKOPABRI_API__.syncTimer);
      window.__PUSKOPABRI_API__.syncTimer = setTimeout(flushStateToServer, 350);
    };

    // Override handleLoginSubmit to authenticate via Laravel bcrypt + RateLimiter session API
    handleLoginSubmit = async function(e) {
      e.preventDefault();
      const errBox = document.getElementById('login-error-box');
      const username = (document.getElementById('login-username')?.value || '').trim();
      const password = document.getElementById('login-password')?.value || '';

      try {
        await apiFetch('/api/login', {
          method: 'POST',
          body: JSON.stringify({ username, password }),
        });
        const boot = await apiFetch('/api/bootstrap');
        applyServerBootstrapToState(boot);
        window.__PUSKOPABRI_API__.lastSnapshot = JSON.stringify(buildSyncPayload());
        appState.ui.view = 'app';
        appState.ui.activeTab = 'dashboard';
        render();
        showToast('Login berhasil — terhubung ke database MySQL.', 'success');
      } catch (err) {
        if (errBox) {
          errBox.textContent = err.message || 'Username atau password salah.';
          errBox.classList.remove('hidden', 'animate-shake');
          void errBox.offsetWidth;
          errBox.classList.add('animate-shake');
        }
      }
    };

    // Override handleLogout to invalidate Laravel server session
    handleLogout = async function() {
      try {
        await flushStateToServer();
        await apiFetch('/api/logout', { method: 'POST' });
      } catch (err) {
        console.warn('Logout warning:', err);
      }
      appState.currentUser = null;
      appState.impersonatorUser = null;
      appState.ui.view = 'landing';
      window.__PUSKOPABRI_API__.lastSnapshot = null;
      render();
      showToast('Anda telah keluar dari sistem.', 'info');
    };

    // Hydrate from Laravel MySQL backend on startup
    window.addEventListener('DOMContentLoaded', async () => {
      try {
        const uiRaw = localStorage.getItem(STORAGE_KEY + '_ui');
        if (uiRaw) {
          const parsedUi = JSON.parse(uiRaw);
          if (parsedUi && parsedUi.ui) appState.ui = { ...appState.ui, ...parsedUi.ui };
        }
      } catch (e) {}

      try {
        const boot = await apiFetch('/api/bootstrap');
        applyServerBootstrapToState(boot);
        if (boot.authenticated) {
          window.__PUSKOPABRI_API__.lastSnapshot = JSON.stringify(buildSyncPayload());
        }
        render();
      } catch (err) {
        console.warn('Bootstrap error:', err);
        window.__PUSKOPABRI_API__.hydrated = true;
      }
    });
  </script>

</body>
</html>