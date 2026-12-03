<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>E-DOC — PT Pratama Nusantara Sakti</title>
<link rel="icon" type="image/png" href="favicon.png">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
  :root {
    --bg: #f8fafc;
    --surface: #ffffff;
    --ink: #0f172a;
    --body: #334155;
    --muted: #64748b;
    --border: #e2e8f0;
    --border-soft: #f1f5f9;
    --brand: #0f766e;
    --brand-hover: #115e59;
    --brand-soft: #f0fdfa;
    --brand-bd: #99f6e4;
    --blue: #1d4ed8;
    --blue-bg: #eff6ff;
    --amber: #b45309;
    --amber-bg: #fffbeb;
    --red: #dc2626;
    --red-bg: #fef2f2;
    --red-bd: #fecaca;
    --radius: 8px;
  }

  *, *::before, *::after { box-sizing: border-box; }
  html, body { margin: 0; padding: 0; height: 100%; background: var(--bg); color: var(--body); font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; font-size: 14px; line-height: 1.5; -webkit-font-smoothing: antialiased; }
  button, input, select, textarea { font-family: inherit; font-size: inherit; }
  button:focus-visible, input:focus-visible, select:focus-visible, a:focus-visible { outline: 2px solid var(--brand); outline-offset: 2px; }

  @keyframes pnsMotion { 0% { transform: scale(1.0) translate3d(0,0,0); } 50% { transform: scale(1.06) translate3d(-1.2%,-0.6%,0); } 100% { transform: scale(1.02) translate3d(0.8%,-0.3%,0); } }
  @keyframes birdFly1 { 0% { transform: translate3d(-8vw,18px,0) scale(0.9); opacity:0; } 10% { opacity:0.85; } 90% { opacity:0.8; } 100% { transform: translate3d(62vw,8px,0) scale(0.85); opacity:0; } }
  @keyframes birdFly2 { 0% { transform: translate3d(-12vw,42px,0) scale(0.75); opacity:0; } 15% { opacity:0.7; } 90% { opacity:0.65; } 100% { transform: translate3d(56vw,28px,0) scale(0.7); opacity:0; } }
  @keyframes cloudDrift { 0% { transform: translate3d(-6%,0,0); } 100% { transform: translate3d(8%,0,0); } }
  @keyframes modalIn { from { opacity: 0; transform: translateY(8px) scale(0.985); } to { opacity: 1; transform: translateY(0) scale(1); } }
  @keyframes pulseDot { 0%, 100% { opacity: 1; } 50% { opacity: 0.45; } }
  #login-view { position: relative; min-height: 100vh; display: grid; grid-template-columns: 1.2fr 1fr; align-items: center; overflow: hidden; background: #0f172a; }
  body.logged-in #login-view { display: none; }
  .login-photo { position: absolute; inset: -4%; width: 108%; height: 108%; background: url('bg-1.jpg') center/cover no-repeat; animation: pnsMotion 30s ease-in-out infinite alternate; will-change: transform; z-index: 0; }
  .login-sky-fx { position: absolute; inset: 0; z-index: 1; pointer-events: none; overflow: hidden; }
  .sky-bird { position: absolute; top: 13%; left: 0; color: rgba(255,255,255,0.82); animation: birdFly1 22s linear infinite; }
  .sky-bird.b2 { top: 20%; animation: birdFly2 29s linear infinite 4s; }
  .sky-cloud { position: absolute; top: 6%; left: 10%; width: 320px; height: 90px; border-radius: 999px; background: radial-gradient(ellipse at center, rgba(255,255,255,0.16) 0%, rgba(255,255,255,0) 72%); animation: cloudDrift 26s ease-in-out infinite alternate; }
  .login-scrim { position: absolute; inset: 0; z-index: 1; background: linear-gradient(115deg, rgba(15,23,42,0.74) 0%, rgba(15,23,42,0.44) 52%, rgba(15,118,110,0.28) 100%); }
  .login-visual { position: relative; z-index: 2; padding: 48px 52px; color: #ffffff; display: flex; flex-direction: column; justify-content: center; gap: 22px; }
  .login-caption { max-width: 480px; }
  .login-caption .cap-kicker { display: inline-flex; align-items: center; gap: 7px; font-size: 11.5px; font-weight: 600; letter-spacing: 0.08em; text-transform: uppercase; color: #99f6e4; margin-bottom: 10px; }
  .cap-dot { width: 7px; height: 7px; border-radius: 50%; background: #2dd4bf; animation: pulseDot 2.2s ease-in-out infinite; }
  .login-caption h2 { margin: 0 0 10px; font-size: 28px; font-weight: 600; letter-spacing: -0.025em; line-height: 1.2; color: #ffffff; }
  .login-caption p { margin: 0; font-size: 14px; color: rgba(241,245,249,0.88); line-height: 1.6; }
  .login-feats { display: flex; flex-direction: column; gap: 10px; max-width: 440px; }
  .lfeat { display: flex; align-items: center; gap: 10px; font-size: 13px; color: rgba(255,255,255,0.94); background: rgba(15,23,42,0.34); border: 1px solid rgba(255,255,255,0.22); backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px); padding: 9px 13px; border-radius: 10px; }
  .lfeat svg { color: #5eead4; flex-shrink: 0; }

  .login-panel { position: relative; z-index: 2; display: flex; align-items: center; justify-content: center; padding: 32px 28px; }
  .login-form-wrap { width: 100%; max-width: 400px; background: rgba(255,255,255,0.56); backdrop-filter: blur(22px) saturate(160%); -webkit-backdrop-filter: blur(22px) saturate(160%); border: 1px solid rgba(255,255,255,0.52); border-radius: 16px; padding: 30px 28px; box-shadow: 0 24px 60px rgba(15,23,42,0.30); }
  .brand-row { display: flex; align-items: center; gap: 10px; margin-bottom: 24px; }
  .brand-mark { width: 36px; height: 36px; border-radius: 9px; background: rgba(255,255,255,0.92); border: 1px solid var(--border); display: flex; align-items: center; justify-content: center; flex-shrink: 0; overflow: hidden; padding: 4px; }
  .brand-logo { width: 24px; height: 24px; max-width: 100%; max-height: 100%; object-fit: contain; display: block; }
  .brand-name { font-size: 14px; font-weight: 600; color: var(--ink); line-height: 1.2; }
  .brand-sub { font-size: 12px; color: var(--muted); }
  .login-form-wrap h1 { margin: 0 0 4px; font-size: 22px; font-weight: 600; color: var(--ink); letter-spacing: -0.02em; }
  .login-lead { margin: 0 0 22px; font-size: 13.5px; color: var(--muted); }

  .field { margin-bottom: 14px; position: relative; }
  .field label { display: block; font-size: 12.5px; font-weight: 500; color: var(--ink); margin-bottom: 5px; }
  .field input, .field select, .field textarea { width: 100%; height: 40px; padding: 0 12px; border: 1px solid var(--border); border-radius: var(--radius); background: var(--surface); color: var(--ink); }
  .field textarea { height: auto; padding: 9px 12px; min-height: 70px; resize: vertical; }
  .field input:focus, .field select:focus, .field textarea:focus { border-color: var(--brand); outline: none; }
  .field .has-right-btn { padding-right: 44px; }
  .field-btn { position: absolute; right: 2px; bottom: 1px; width: 38px; height: 38px; border: none; background: transparent; color: var(--muted); cursor: pointer; display: flex; align-items: center; justify-content: center; border-radius: 6px; }
  .combo-menu { position: absolute; left: 0; right: 0; top: calc(100% + 4px); max-height: 230px; overflow-y: auto; background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius); box-shadow: 0 10px 24px rgba(15,23,42,0.08); z-index: 50; display: none; }
  .combo-menu.open { display: block; }
  .combo-item { width: 100%; border: none; background: transparent; text-align: left; padding: 9px 12px; cursor: pointer; display: flex; justify-content: space-between; align-items: center; gap: 8px; border-bottom: 1px solid var(--border-soft); }
  .combo-item:hover { background: var(--bg); }
  .role-tag { font-size: 10.5px; font-weight: 500; padding: 2px 7px; border-radius: 5px; background: #f1f5f9; color: #475569; }
  .role-tag.is-admin { background: var(--ink); color: #ffffff; }
  .role-tag.is-gs { background: var(--brand-soft); color: var(--brand); border: 1px solid var(--brand-bd); }

  .btn { display: inline-flex; align-items: center; justify-content: center; gap: 7px; height: 36px; padding: 0 14px; border-radius: var(--radius); font-size: 13px; font-weight: 500; cursor: pointer; border: 1px solid transparent; transition: background 0.15s, border-color 0.15s, transform 0.1s; white-space: nowrap; }
  .btn:active:not(:disabled) { transform: translateY(1px); }
  .clock-pill { display: inline-flex; align-items: center; gap: 6px; height: 32px; padding: 0 10px; border-radius: 7px; background: var(--bg); border: 1px solid var(--border); font-size: 12px; font-weight: 500; color: var(--body); font-variant-numeric: tabular-nums; }
  .btn-primary { background: var(--brand); color: #ffffff; border-color: var(--brand); }
  .btn-primary:hover { background: var(--brand-hover); }
  .btn-primary:disabled { opacity: 0.6; cursor: not-allowed; }
  .btn-ghost { background: var(--surface); color: var(--body); border-color: var(--border); }
  .btn-ghost:hover { background: var(--bg); color: var(--ink); }
  .btn-full { width: 100%; height: 42px; }
  .btn-icon { width: 36px; height: 36px; padding: 0; }
  .alert-err { display: none; background: var(--red-bg); border: 1px solid var(--red-bd); color: var(--red); padding: 10px 12px; border-radius: var(--radius); font-size: 12.5px; margin-bottom: 14px; }
  .alert-err.show { display: block; }

  /* ── APP SHELL ── */
  #app-view { display: none; height: 100vh; overflow: hidden; }
  body.logged-in #app-view { display: flex; }

  .sidebar { width: 228px; flex-shrink: 0; background: var(--surface); border-right: 1px solid var(--border); display: flex; flex-direction: column; height: 100vh; }
  .side-head { height: 56px; padding: 0 16px; display: flex; align-items: center; gap: 10px; border-bottom: 1px solid var(--border-soft); }
  .side-head .brand-mark { width: 32px; height: 32px; border-radius: 8px; background: var(--surface); border: 1px solid var(--border); display: flex; align-items: center; justify-content: center; flex-shrink: 0; overflow: hidden; padding: 4px; }
  .side-head > div { min-width: 0; }
  .side-head .brand-sub { white-space: nowrap; overflow: hidden; text-overflow: ellipsis; font-size: 11px; }
  .side-nav { flex: 1; overflow-y: auto; padding: 12px 10px; }
  .nav-lbl { font-size: 11px; font-weight: 600; color: var(--muted); text-transform: uppercase; letter-spacing: 0.06em; padding: 12px 10px 6px; }
  .nav-lbl:first-child { padding-top: 2px; }
  .nav-btn { width: 100%; display: flex; align-items: center; gap: 9px; padding: 8px 10px; margin-bottom: 2px; border-radius: 7px; border: 1px solid transparent; background: transparent; color: var(--body); font-size: 13.5px; font-weight: 400; cursor: pointer; text-decoration: none; text-align: left; }
  .nav-btn:hover { background: var(--bg); color: var(--ink); }
  .nav-btn.active { background: var(--brand-soft); color: var(--brand); border-color: var(--brand-bd); font-weight: 500; }
  .nav-sep { height: 1px; background: var(--border-soft); margin: 12px 6px; }
  .side-foot { padding: 12px; border-top: 1px solid var(--border-soft); display: flex; align-items: center; gap: 9px; }
  .avatar { width: 32px; height: 32px; border-radius: 50%; background: var(--brand-soft); color: var(--brand); border: 1px solid var(--brand-bd); display: flex; align-items: center; justify-content: center; font-size: 12.5px; font-weight: 600; flex-shrink: 0; }
  .u-info { flex: 1; min-width: 0; }
  .u-name { font-size: 12.5px; font-weight: 500; color: var(--ink); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
  .u-sec { font-size: 11px; color: var(--muted); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }

  .main { flex: 1; min-width: 0; display: flex; flex-direction: column; height: 100vh; overflow: hidden; background: var(--bg); }
  .topbar { height: 56px; flex-shrink: 0; background: var(--surface); border-bottom: 1px solid var(--border); padding: 0 20px; display: flex; align-items: center; justify-content: space-between; gap: 12px; }
  .tb-left { display: flex; align-items: center; gap: 10px; }
  .tb-menu-btn { display: none; }
  .tb-title { font-size: 15px; font-weight: 600; color: var(--ink); margin: 0; }
  .tb-right { display: flex; align-items: center; gap: 8px; }
  .content { flex: 1; overflow-y: auto; padding: 20px 24px 40px; }
  .wrap { max-width: 1320px; margin: 0 auto; }

  .page-head { display: flex; justify-content: space-between; align-items: flex-start; gap: 12px; flex-wrap: wrap; margin-bottom: 16px; }
  .page-head h2 { margin: 0 0 2px; font-size: 19px; font-weight: 600; color: var(--ink); letter-spacing: -0.02em; }
  .page-head p { margin: 0; font-size: 13px; color: var(--muted); }

  .kpi-row { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 12px; margin-bottom: 14px; }
  .kpi-row.cols-3 { grid-template-columns: repeat(3, minmax(0, 1fr)); }
  .kpi-box { background: var(--surface); border: 1px solid var(--border); border-radius: 10px; padding: 14px 16px; }
  .kpi-lbl { font-size: 12px; color: var(--muted); font-weight: 500; }
  .kpi-val { font-size: 22px; font-weight: 600; color: var(--ink); margin-top: 4px; letter-spacing: -0.02em; }

  .toolbar { display: flex; align-items: center; justify-content: space-between; gap: 10px; flex-wrap: wrap; background: var(--surface); border: 1px solid var(--border); border-radius: 10px; padding: 10px 12px; margin-bottom: 14px; }
  .pill-tabs { display: flex; gap: 4px; flex-wrap: wrap; }
  .ptab { border: 1px solid var(--border); background: var(--surface); color: var(--body); font-size: 12.5px; font-weight: 500; height: 34px; padding: 0 11px; border-radius: 7px; cursor: pointer; }
  .ptab.active { background: var(--brand-soft); color: var(--brand); border-color: var(--brand-bd); }
  .tb-controls { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
  .tb-select, .tb-search { height: 34px; padding: 0 10px; border: 1px solid var(--border); border-radius: 7px; background: var(--surface); color: var(--ink); font-size: 12.5px; }
  .tb-search { min-width: 220px; }

  .bulk-bar { display: none; align-items: center; justify-content: space-between; padding: 10px 14px; background: var(--brand-soft); border: 1px solid var(--brand-bd); border-radius: 8px; margin-bottom: 12px; font-size: 13px; color: var(--brand); font-weight: 500; }
  .bulk-bar.show { display: flex; }

  .card { background: var(--surface); border: 1px solid var(--border); border-radius: 10px; overflow: hidden; }
  .tbl-scroll { overflow-x: auto; }
  table { width: 100%; border-collapse: collapse; font-size: 13px; }
  th { background: #f8fafc; color: var(--muted); font-size: 11.5px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.04em; text-align: left; padding: 10px 14px; border-bottom: 1px solid var(--border); white-space: nowrap; }
  td { padding: 11px 14px; border-bottom: 1px solid var(--border-soft); vertical-align: top; color: var(--body); }
  tr:last-child td { border-bottom: none; }
  tr:hover td { background: #fcfcfd; }
  .code-pill { font-family: ui-monospace, SFMono-Regular, Menlo, monospace; font-size: 11.5px; font-weight: 600; color: var(--ink); background: #f1f5f9; padding: 2px 6px; border-radius: 4px; display: inline-block; }
  .sub-txt { font-size: 12px; color: var(--muted); margin-top: 2px; }
  .st-pill { display: inline-block; font-size: 11.5px; font-weight: 500; padding: 2px 8px; border-radius: 999px; border: 1px solid var(--border); background: var(--bg); color: var(--body); white-space: nowrap; }
  .st-ok { background: var(--brand-soft); color: var(--brand); border-color: var(--brand-bd); }
  .st-wait { background: var(--amber-bg); color: var(--amber); border-color: #fde68a; }
  .st-info { background: var(--blue-bg); color: var(--blue); border-color: #bfdbfe; }
  .act-row { display: flex; gap: 5px; justify-content: flex-end; flex-wrap: nowrap; }
  .mini-btn { border: 1px solid var(--border); background: var(--surface); color: var(--body); font-size: 12px; font-weight: 500; height: 30px; padding: 0 9px; border-radius: 6px; cursor: pointer; display: inline-flex; align-items: center; gap: 5px; white-space: nowrap; }
  .mini-btn:hover { border-color: var(--brand); color: var(--brand); background: var(--brand-soft); }
  .empty-box { padding: 40px 20px; text-align: center; color: var(--muted); }
  .footnote { margin-top: 12px; font-size: 12px; color: var(--muted); }

  .modal-bg { position: fixed; inset: 0; background: rgba(15,23,42,0.45); z-index: 100; display: none; align-items: center; justify-content: center; padding: 16px; }
  .modal-bg.open { display: flex; }
  .modal-card { width: 100%; max-width: 540px; max-height: 92vh; overflow-y: auto; background: var(--surface); border: 1px solid var(--border); border-radius: 12px; animation: modalIn 0.18s ease-out; }
  .modal-head { padding: 16px 20px; border-bottom: 1px solid var(--border); display: flex; justify-content: space-between; align-items: center; }
  .modal-head h3 { margin: 0; font-size: 16px; font-weight: 600; color: var(--ink); }
  .modal-body { padding: 18px 20px; }
  .modal-foot { padding: 14px 20px; border-top: 1px solid var(--border); display: flex; justify-content: flex-end; gap: 8px; background: #fcfcfd; }
  .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }

  #toast { position: fixed; bottom: 20px; right: 20px; z-index: 200; background: var(--ink); color: #ffffff; padding: 10px 16px; border-radius: 8px; font-size: 13px; font-weight: 500; display: none; }
  #toast.show { display: block; }
  #toast.err { background: var(--red); }
  #toast.ok { background: var(--brand); }

  .side-backdrop { display: none; position: fixed; inset: 0; background: rgba(15,23,42,0.4); z-index: 40; }
  @media (max-width: 960px) { #login-view { grid-template-columns: 1fr; padding: 20px 0; } .login-visual { padding: 24px 20px 8px; } .login-feats { display: none; } .login-panel { padding: 12px 16px 28px; } .kpi-row, .kpi-row.cols-3 { grid-template-columns: repeat(2, 1fr); } }
  @media (max-width: 768px) {
    .sidebar { position: fixed; left: -260px; top: 0; bottom: 0; z-index: 50; transition: left 0.2s ease; }
    .sidebar.open { left: 0; }
    .side-backdrop.open { display: block; }
    .tb-menu-btn { display: inline-flex; width: 40px; height: 40px; }
    .topbar { padding: 0 12px; }
    .topbar .btn-ghost span, .clock-pill { display: none; }
    .content { padding: 14px 12px 32px; }
    .ptab { height: 36px; }
    .mini-btn { height: 34px; padding: 0 10px; }
    .grid-2 { grid-template-columns: 1fr; }
    .tb-search { min-width: 160px; flex: 1; }
  }
</style>
</head>
<body>

<!-- ════════════════════ LOGIN ════════════════════ -->
<main id="login-view">
  <div class="login-photo" aria-hidden="true"></div>
  <div class="login-sky-fx" aria-hidden="true">
    <div class="sky-cloud"></div>
    <svg class="sky-bird" width="38" height="18" viewBox="0 0 38 18" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"><path d="M1 12c4-5 9-5 12 0 3-5 8-5 12 0"/><path d="M19 6c2-3 5-3 7 0 2-3 5-3 7 0" opacity="0.7"/></svg>
    <svg class="sky-bird b2" width="28" height="14" viewBox="0 0 38 18" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"><path d="M2 12c4-5 9-5 12 0 3-5 8-5 12 0"/></svg>
  </div>
  <div class="login-scrim" aria-hidden="true"></div>
  <section class="login-visual" aria-hidden="true">
    <div class="login-caption">
      <div class="cap-kicker"><span class="cap-dot"></span> PT Pratama Nusantara Sakti</div>
      <h2>E-DOC General Services</h2>
      <p>Pengiriman dokumen keluar, pencatatan paket masuk, dan cetak label alamat standar Indonesia berkode GS.</p>
    </div>
    <div class="login-feats">
      <div class="lfeat">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/></svg>
        <span>Pelacakan resi &amp; status pengiriman real-time</span>
      </div>
      <div class="lfeat">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>
        <span>Cetak label alamat A6 berkode General Service &amp; Barcode SVG</span>
      </div>
    </div>
  </section>
  <section class="login-panel">
    <div class="login-form-wrap">
      <div class="brand-row">
        <div class="brand-mark">
          <img src="favicon.png" alt="Logo PNS" class="brand-logo">
        </div>
        <div>
          <div class="brand-name">Pratama Nusantara Sakti</div>
          <div class="brand-sub">E-DOC &middot; General Services</div>
        </div>
      </div>
      <h1>Masuk E-DOC</h1>
      <p class="login-lead">Gunakan akun karyawan &amp; PIN yang sama dengan Portal Meeting.</p>
      <div id="login-err" class="alert-err" role="alert"></div>
      <form onsubmit="event.preventDefault(); doLogin();">
        <div class="field">
          <label for="login-user">Nama Karyawan / NIK</label>
          <input type="text" id="login-user" class="has-right-btn" autocomplete="off" placeholder="Pilih nama atau ketik NIK..." onfocus="openUserCombo()" oninput="filterUserCombo(this.value)">
          <button type="button" class="field-btn" onclick="toggleUserCombo()" aria-label="Buka daftar karyawan">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg>
          </button>
          <div class="combo-menu" id="user-combo-menu"></div>
        </div>
        <div class="field">
          <label for="login-pin">PIN Akses</label>
          <input type="password" id="login-pin" class="has-right-btn" inputmode="numeric" maxlength="10" placeholder="Masukkan PIN" autocomplete="current-password">
          <button type="button" class="field-btn" onclick="togglePinVis()" aria-label="Tampilkan PIN">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
          </button>
        </div>
        <button type="submit" id="btn-login" class="btn btn-primary btn-full">Masuk E-DOC</button>
      </form>
    </div>
  </section>
</main>

<!-- ════════════════════ APP SHELL ════════════════════ -->
<div id="app-view">
  <div class="side-backdrop" id="side-backdrop" onclick="toggleSide(false)"></div>

  <aside class="sidebar" id="sidebar">
    <div class="side-head">
      <div class="brand-mark" style="width:32px;height:32px">
        <img src="favicon.png" alt="Logo PNS" class="brand-logo">
      </div>
      <div>
        <div class="brand-name">E-DOC</div>
        <div class="brand-sub">PT Pratama Nusantara Sakti</div>
      </div>
    </div>

    <nav class="side-nav" aria-label="Navigasi E-DOC">
      <div class="nav-lbl">E-DOC</div>
      <button type="button" class="nav-btn active" data-tab="outbound" onclick="switchTab('outbound')">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
        <span>Dokumen Keluar</span>
      </button>
      <button type="button" class="nav-btn" data-tab="inbound" onclick="switchTab('inbound')">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><polyline points="22 12 16 12 14 15 10 15 8 12 2 12"/><path d="M5.45 5.11 2 12v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-6l-3.45-6.89A2 2 0 0 0 16.76 4H7.24a2 2 0 0 0-1.79 1.11z"/></svg>
        <span>Dokumen Masuk</span>
      </button>

      <div class="nav-sep"></div>
      <div class="nav-lbl">Modul Lain</div>
      <a class="nav-btn" href="index.php">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
        <span>Ruang Meeting</span>
      </a>
      <a class="nav-btn" id="edoc-admin-lnk" href="admin.php" style="display:none">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
        <span>Pengguna &amp; Akses</span>
      </a>
    </nav>

    <div class="side-foot">
      <div class="avatar" id="u-av">U</div>
      <div class="u-info">
        <div class="u-name" id="u-name">-</div>
        <div class="u-sec" id="u-sec">-</div>
      </div>
      <button type="button" class="btn btn-ghost btn-icon" onclick="doLogout()" title="Keluar" aria-label="Keluar">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
      </button>
    </div>
  </aside>

  <div class="main">
    <header class="topbar">
      <div class="tb-left">
        <button type="button" class="btn btn-ghost btn-icon tb-menu-btn" onclick="toggleSide(true)" aria-label="Buka menu">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
        </button>
        <h1 class="tb-title" id="tb-title">Dokumen Keluar</h1>
      </div>
      <div class="tb-right">
        <div class="clock-pill" aria-label="Waktu server WIB">
          <span class="cap-dot"></span>
          <span id="tb-clock">--:--:-- WIB</span>
        </div>
        <button type="button" class="btn btn-ghost" onclick="loadDocs(true)">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="23 4 23 10 17 10"/><path d="M20.49 15a9 9 0 1 1-2.12-9.36L23 10"/></svg>
          <span>Refresh</span>
        </button>
        <button type="button" id="btn-top-action" class="btn btn-primary" onclick="openPrimaryModal()">+ Kirim Dokumen</button>
      </div>
    </header>

    <div class="content">
      <div class="wrap">
        <!-- TAB OUTBOUND -->
        <section id="sec-outbound">
          <div class="page-head">
            <div>
              <h2>Dokumen Keluar</h2>
              <p>Pengiriman surat &amp; dokumen via kurir internal atau ekspedisi, lengkap dengan cetak label kode General Service.</p>
            </div>
          </div>

          <div class="kpi-row">
            <div class="kpi-box"><div class="kpi-lbl">Total Keluar</div><div class="kpi-val" id="k-out-tot">0</div></div>
            <div class="kpi-box"><div class="kpi-lbl">Kurir Internal (OB)</div><div class="kpi-val" id="k-out-ob">0</div></div>
            <div class="kpi-box"><div class="kpi-lbl">Ekspedisi</div><div class="kpi-val" id="k-out-exp">0</div></div>
            <div class="kpi-box"><div class="kpi-lbl">Selesai Terkirim</div><div class="kpi-val" id="k-out-done">0</div></div>
          </div>

          <div class="toolbar">
            <div class="pill-tabs">
              <button type="button" class="ptab active" data-sf="all" onclick="setOutFilter('all')">Semua</button>
              <button type="button" class="ptab" data-sf="Diajukan" onclick="setOutFilter('Diajukan')">Diajukan</button>
              <button type="button" class="ptab" data-sf="Diterima GS" onclick="setOutFilter('Diterima GS')">Diterima GS</button>
              <button type="button" class="ptab" data-sf="Dalam Pengiriman" onclick="setOutFilter('Dalam Pengiriman')">Dikirim</button>
              <button type="button" class="ptab" data-sf="Terkirim" onclick="setOutFilter('Terkirim')">Terkirim</button>
              <button type="button" class="ptab" data-sf="need_resi" onclick="setOutFilter('need_resi')">Perlu Resi</button>
            </div>
            <div class="tb-controls">
              <select id="f-chan" class="tb-select" aria-label="Filter jalur" onchange="renderOutbound()">
                <option value="all">Semua Jalur</option>
                <option value="OB / Messenger GS">Kurir OB</option>
                <option value="Vendor Ekspedisi">Ekspedisi</option>
              </select>
              <input type="text" id="f-q" class="tb-search" aria-label="Cari dokumen keluar" placeholder="Cari kode, resi, penerima..." oninput="renderOutbound()">
            </div>
          </div>

          <div class="bulk-bar" id="bulk-bar">
            <span><strong id="bulk-cnt">0</strong> dokumen dipilih</span>
            <button type="button" class="btn btn-primary" style="height:32px;font-size:12px" onclick="printSelected()">Print Label Terpilih</button>
          </div>

          <div class="card">
            <div class="tbl-scroll">
              <table>
                <thead>
                  <tr>
                    <th style="width:36px;text-align:center"><input type="checkbox" id="cb-all" aria-label="Pilih semua" onchange="toggleAllCb(this.checked)"></th>
                    <th>Kode GS &amp; Tanggal</th>
                    <th>Perihal</th>
                    <th>Pengirim</th>
                    <th>Penerima &amp; Tujuan</th>
                    <th>Jalur &amp; Resi</th>
                    <th>Status</th>
                    <th style="text-align:right">Aksi</th>
                  </tr>
                </thead>
                <tbody id="out-tbody"><tr><td colspan="8" class="empty-box">Memuat data E-DOC...</td></tr></tbody>
              </table>
            </div>
          </div>
          <div class="footnote">Catatan: Tanggung jawab General Services (GS) untuk pengiriman via vendor ekspedisi berlaku hingga nomor resi diterbitkan di sistem.</div>
        </section>

        <!-- TAB INBOUND -->
        <section id="sec-inbound" style="display:none">
          <div class="page-head">
            <div>
              <h2>Dokumen Masuk</h2>
              <p>Paket &amp; surat tiba di meja General Services. Pencatatan dan penyerahan dilakukan oleh Admin / Petugas GS.</p>
            </div>
          </div>

          <div class="kpi-row cols-3">
            <div class="kpi-box"><div class="kpi-lbl">Total Paket Masuk</div><div class="kpi-val" id="k-in-tot">0</div></div>
            <div class="kpi-box"><div class="kpi-lbl">Menunggu Diambil</div><div class="kpi-val" id="k-in-wait">0</div></div>
            <div class="kpi-box"><div class="kpi-lbl">Sudah Diserahkan</div><div class="kpi-val" id="k-in-done">0</div></div>
          </div>

          <div class="toolbar">
            <div class="pill-tabs">
              <button type="button" class="ptab active" data-if="all" onclick="setInFilter('all')">Semua</button>
              <button type="button" class="ptab" data-if="pending" onclick="setInFilter('pending')">Menunggu</button>
              <button type="button" class="ptab" data-if="delivered" onclick="setInFilter('delivered')">Sudah Diserahkan</button>
            </div>
            <div class="tb-controls">
              <input type="text" id="f-in-q" class="tb-search" aria-label="Cari dokumen masuk" placeholder="Cari penerima, pengirim, resi..." oninput="renderInbound()">
            </div>
          </div>

          <div class="card">
            <div class="tbl-scroll">
              <table>
                <thead>
                  <tr>
                    <th>Kode &amp; Tanggal</th>
                    <th>Perihal / Paket</th>
                    <th>Dari (Pengirim / Kurir)</th>
                    <th>Tujuan / Penerima</th>
                    <th>Status</th>
                    <th style="text-align:right">Aksi</th>
                  </tr>
                </thead>
                <tbody id="in-tbody"><tr><td colspan="6" class="empty-box">Memuat dokumen masuk...</td></tr></tbody>
              </table>
            </div>
          </div>
        </section>
      </div>
    </div>
  </div>
</div>

<!-- ════════════════════ MODAL KIRIM DOKUMEN (OUTBOUND) ════════════════════ -->
<div class="modal-bg" id="out-modal" onclick="if(event.target===this)closeModal('out-modal')">
  <div class="modal-card">
    <div class="modal-head">
      <h3>Kirim Dokumen Baru</h3>
      <button type="button" class="btn btn-ghost btn-icon" onclick="closeModal('out-modal')" aria-label="Tutup">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
      </button>
    </div>
    <form onsubmit="event.preventDefault(); submitOutbound();">
      <div class="modal-body">
        <div class="field"><label for="o-title">Perihal / Isi Dokumen</label><input type="text" id="o-title" required placeholder="Contoh: Kontrak Kerjasama &amp; Faktur Pajak"></div>
        <div class="grid-2">
          <div class="field"><label for="o-type">Jenis Berkas</label><select id="o-type"><option>Dokumen</option><option>Surat Resmi</option><option>Faktur / Invoice</option><option>Paket Barang</option></select></div>
          <div class="field"><label for="o-urg">Prioritas</label><select id="o-urg"><option>Biasa</option><option>Penting</option><option>Rahasia</option><option>Urgent</option></select></div>
        </div>
        <div class="grid-2">
          <div class="field"><label for="o-rec">Nama Penerima</label><input type="text" id="o-rec" required placeholder="Nama lengkap penerima"></div>
          <div class="field"><label for="o-comp">Perusahaan / Instansi</label><input type="text" id="o-comp" placeholder="Nama perusahaan tujuan"></div>
        </div>
        <div class="field"><label for="o-addr">Alamat Lengkap Tujuan</label><textarea id="o-addr" required placeholder="Jl. ..., Kelurahan, Kecamatan, Kota, Kode Pos"></textarea></div>
        <div class="grid-2">
          <div class="field"><label for="o-city">Kota Tujuan</label><input type="text" id="o-city" placeholder="Contoh: Jakarta Selatan"></div>
          <div class="field"><label for="o-phone">No. HP / Telepon Penerima</label><input type="text" id="o-phone" placeholder="08xxxxxxxxxx"></div>
        </div>
        <div class="grid-2">
          <div class="field"><label for="o-deliv">Jalur Pengiriman</label><select id="o-deliv"><option value="Vendor Ekspedisi">Vendor Ekspedisi</option><option value="OB / Messenger GS">OB / Messenger GS</option></select></div>
          <div class="field"><label for="o-cour">Ekspedisi / Kurir</label><select id="o-cour"><option>JNE</option><option>J&amp;T Express</option><option>SiCepat</option><option>AnterAja</option><option>Paxels</option><option>POS Indonesia</option><option>Kurir OB</option></select></div>
        </div>
      </div>
      <div class="modal-foot">
        <button type="button" class="btn btn-ghost" onclick="closeModal('out-modal')">Batal</button>
        <button type="submit" id="btn-out-save" class="btn btn-primary">Simpan &amp; Siapkan Label</button>
      </div>
    </form>
  </div>
</div>

<!-- ════════════════════ MODAL CATAT MASUK (GS/ADMIN ONLY) ════════════════════ -->
<div class="modal-bg" id="in-modal" onclick="if(event.target===this)closeModal('in-modal')">
  <div class="modal-card" style="max-width:460px">
    <div class="modal-head">
      <h3>Catat Paket / Dokumen Masuk</h3>
      <button type="button" class="btn btn-ghost btn-icon" onclick="closeModal('in-modal')" aria-label="Tutup">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
      </button>
    </div>
    <form onsubmit="event.preventDefault(); submitInbound();">
      <div class="modal-body">
        <div class="field"><label for="i-rec">Tujuan / Penerima Karyawan</label><input type="text" id="i-rec" required placeholder="Nama karyawan atau departemen"></div>
        <div class="field"><label for="i-from">Pengirim / Ekspedisi</label><input type="text" id="i-from" required placeholder="Contoh: JNE Express / Bank Mandiri"></div>
        <div class="field"><label for="i-title">Perihal / Keterangan Paket</label><input type="text" id="i-title" required placeholder="Contoh: Amplop Faktur Pajak"></div>
        <div class="grid-2">
          <div class="field"><label for="i-resi">No. Resi / AWB (Opsional)</label><input type="text" id="i-resi" placeholder="JP1234567890"></div>
          <div class="field"><label for="i-loc">Lokasi Simpan di GS</label><input type="text" id="i-loc" placeholder="Rak Inbound / Meja Resepsionis"></div>
        </div>
      </div>
      <div class="modal-foot">
        <button type="button" class="btn btn-ghost" onclick="closeModal('in-modal')">Batal</button>
        <button type="submit" id="btn-in-save" class="btn btn-primary">Simpan Paket Masuk</button>
      </div>
    </form>
  </div>
</div>

<!-- ════════════════════ MODAL UPDATE RESI / STATUS (GS/ADMIN ONLY) ════════════════════ -->
<div class="modal-bg" id="st-modal" onclick="if(event.target===this)closeModal('st-modal')">
  <div class="modal-card" style="max-width:440px">
    <div class="modal-head">
      <h3>Update Status &amp; Resi</h3>
      <button type="button" class="btn btn-ghost btn-icon" onclick="closeModal('st-modal')" aria-label="Tutup">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
      </button>
    </div>
    <form onsubmit="event.preventDefault(); submitStatusUpdate();">
      <div class="modal-body">
        <input type="hidden" id="st-id">
        <div class="field">
          <label for="st-val">Status Pengiriman</label>
          <select id="st-val"><option>Diajukan</option><option>Diterima GS</option><option>Dalam Pengiriman</option><option>Terkirim</option><option>Batal</option></select>
        </div>
        <div class="field"><label for="st-resi">Nomor Resi / AWB</label><input type="text" id="st-resi" placeholder="Masukkan nomor resi ekspedisi"></div>
        <div class="field"><label for="st-ob">Nama Kurir OB (Jika Internal)</label><input type="text" id="st-ob" placeholder="Opsional"></div>
        <div class="field"><label for="st-note">Catatan GS</label><textarea id="st-note" placeholder="Catatan progres pengiriman"></textarea></div>
      </div>
      <div class="modal-foot">
        <button type="button" class="btn btn-ghost" onclick="closeModal('st-modal')">Batal</button>
        <button type="submit" id="btn-st-save" class="btn btn-primary">Simpan Status</button>
      </div>
    </form>
  </div>
</div>

<div id="toast" role="status" aria-live="polite"></div>

<script>
(function () {
  // Dedicated E-DOC Backend URL (Ganti 1 baris ini jika sudah deploy app_edoc/kode_google/ terpisah)
  var DEFAULT_API_URL = './api/edoc.php';
  var _csrfToken = '';

  var _session = null;
  var _users = [];
  var _docs = [];
  var _tab = 'outbound';
  var _outFilter = 'all';
  var _inFilter = 'all';

  function esc(s) {
    return String(s === undefined || s === null ? '' : s).replace(/[&<>"']/g, function (m) {
      return ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' })[m];
    });
  }
  function isGs() { return !!(_session && (_session.isAdmin || _session.isGs || _session.role === 'admin' || _session.role === 'gs')); }
  function toast(msg, type) {
    var el = document.getElementById('toast');
    el.textContent = msg; el.className = 'show ' + (type || '');
    clearTimeout(el._t); el._t = setTimeout(function () { el.className = ''; }, 3200);
  }
  function api(action, extra) {
    var payload = Object.assign({}, extra || {}, { action: action });
    var headers = { 'Content-Type': 'application/json' };
    if (_csrfToken) headers['X-CSRF-Token'] = _csrfToken;
    return fetch(DEFAULT_API_URL, {
      method: 'POST',
      credentials: 'same-origin',
      headers: headers,
      body: JSON.stringify(payload)
    }).then(function (r) {
      return r.json().then(function (j) { return { status: r.status, body: j }; });
    }).then(function (res) {
      var j = res.body;
      if (res.status === 401 && action !== 'verifyPin' && action !== 'getMe') {
        _session = null;
        document.body.classList.remove('logged-in');
      }
      if (!j || j.ok === false) throw new Error((j && j.error) || 'Gagal menghubungi server.');
      return j.rows !== undefined ? j.rows : (j.data !== undefined ? j.data : j);
    });
  }

  // ── AUTH ──
  function loadUsers() {
    try {
      var cached = JSON.parse(localStorage.getItem('pns_users_cache') || 'null');
      if (Array.isArray(cached) && cached.length) _users = cached;
    } catch (e) {}
    api('getMasterOptions').then(function (d) {
      if (d && Array.isArray(d.users) && d.users.length) {
        _users = d.users;
        try { localStorage.setItem('pns_users_cache', JSON.stringify(d.users)); } catch (e) {}
      }
    }).catch(function () {});
  }
  window.openUserCombo = function () { filterUserCombo(document.getElementById('login-user').value || ''); document.getElementById('user-combo-menu').classList.add('open'); };
  window.toggleUserCombo = function () { var m = document.getElementById('user-combo-menu'); if (m.classList.contains('open')) m.classList.remove('open'); else openUserCombo(); };
  window.filterUserCombo = function (q) {
    var m = document.getElementById('user-combo-menu'), term = String(q || '').toLowerCase().trim();
    var list = _users.filter(function (u) {
      return !term || String(u.nama || '').toLowerCase().indexOf(term) !== -1 || String(u.nik || '').toLowerCase().indexOf(term) !== -1;
    });
    m.innerHTML = list.slice(0, 40).map(function (u) {
      var rCls = u.isAdmin ? 'is-admin' : (u.isGs ? 'is-gs' : '');
      var rTxt = u.isAdmin ? 'Admin GS' : (u.isGs ? 'Petugas GS' : 'Karyawan');
      return '<button type="button" class="combo-item" onclick="pickUser(\'' + esc(u.nama) + '\')"><div><div style="font-weight:500;color:var(--ink)">' + esc(u.nama) + '</div><div style="font-size:11.5px;color:var(--muted)">' + esc(u.section || '-') + '</div></div><span class="role-tag ' + rCls + '">' + rTxt + '</span></button>';
    }).join('') || '<div style="padding:10px 12px;font-size:12px;color:var(--muted)">Memuat daftar karyawan...</div>';
  };
  window.pickUser = function (n) { document.getElementById('login-user').value = n; document.getElementById('user-combo-menu').classList.remove('open'); document.getElementById('login-pin').focus(); };
  window.togglePinVis = function () { var i = document.getElementById('login-pin'); i.type = i.type === 'password' ? 'text' : 'password'; };
  window.doLogin = function () {
    var u = document.getElementById('login-user').value.trim(), p = document.getElementById('login-pin').value.trim();
    var err = document.getElementById('login-err'), btn = document.getElementById('btn-login');
    err.classList.remove('show');
    if (!u || !p) { err.textContent = 'Nama/NIK dan PIN wajib diisi.'; err.classList.add('show'); return; }
    btn.disabled = true; btn.textContent = 'Memverifikasi...';
    api('verifyPin', { email: u, pin: p }).then(function (usr) {
      _session = usr;
      try { localStorage.setItem('pns_session', JSON.stringify(usr)); } catch (e) {}
      enterApp();
    }).catch(function (e) {
      err.textContent = e.message; err.classList.add('show');
      btn.disabled = false; btn.textContent = 'Masuk E-DOC';
    });
  };
  window.doLogout = function () { api('logout').catch(function () {}); _session = null; _csrfToken = ''; document.body.classList.remove('logged-in'); };

  function enterApp() {
    document.body.classList.add('logged-in');
    document.getElementById('u-av').textContent = (_session.nama || 'U').charAt(0).toUpperCase();
    document.getElementById('u-name').textContent = _session.nama || '-';
    document.getElementById('u-sec').textContent = (_session.section || '-') + (isGs() ? ' · GS' : '');
    var admLnk = document.getElementById('edoc-admin-lnk');
    if (admLnk) admLnk.style.display = _session.isAdmin ? 'flex' : 'none';
    switchTab('outbound');
    loadDocs(false);
  }

  window.toggleSide = function (open) { document.getElementById('sidebar').classList.toggle('open', !!open); document.getElementById('side-backdrop').classList.toggle('open', !!open); };
  window.switchTab = function (t) {
    _tab = t;
    document.getElementById('sec-outbound').style.display = t === 'outbound' ? 'block' : 'none';
    document.getElementById('sec-inbound').style.display = t === 'inbound' ? 'block' : 'none';
    document.querySelectorAll('.nav-btn[data-tab]').forEach(function (b) { b.classList.toggle('active', b.getAttribute('data-tab') === t); });
    document.getElementById('tb-title').textContent = t === 'inbound' ? 'Dokumen Masuk' : 'Dokumen Keluar';
    var topBtn = document.getElementById('btn-top-action');
    if (t === 'inbound') {
      topBtn.textContent = '+ Catat Masuk';
      topBtn.style.display = isGs() ? 'inline-flex' : 'none';
    } else {
      topBtn.textContent = '+ Kirim Dokumen';
      topBtn.style.display = 'inline-flex';
    }
    toggleSide(false);
    if (t === 'inbound') renderInbound(); else renderOutbound();
  };
  window.openPrimaryModal = function () {
    if (_tab === 'inbound') {
      if (!isGs()) { toast('Hanya Admin / Petugas GS yang dapat mencatat paket masuk.', 'err'); return; }
      document.getElementById('in-modal').classList.add('open');
    } else {
      document.getElementById('out-modal').classList.add('open');
    }
  };
  window.closeModal = function (id) { document.getElementById(id).classList.remove('open'); };

  // ── LOAD & RENDER ──
  window.loadDocs = function (notify) {
    if (!_session) return;
    if (notify) toast('Memuat data E-DOC dari server...');
    api('getEdocList', { userId: _session.id, isAdmin: isGs(), scope: isGs() ? 'all' : 'my' }).then(function (rows) {
      _docs = Array.isArray(rows) ? rows : ((rows && rows.rows) || []);
      renderOutbound();
      renderInbound();
      if (notify) toast('Data E-DOC diperbarui (' + _docs.length + ' dokumen).', 'ok');
    }).catch(function (e) { toast(e.message, 'err'); });
  };

  function buildGsCode(doc) {
    var raw = String((doc && doc.doc_no) || '').trim();
    if (!raw) return 'GS-EDOC-' + new Date().getFullYear() + '-' + String((doc && doc.id) || '0001').slice(-4);
    return raw.toUpperCase().indexOf('GS-') === 0 ? raw.toUpperCase() : ('GS-' + raw.toUpperCase());
  }

  window.setOutFilter = function (f) {
    _outFilter = f;
    document.querySelectorAll('.ptab[data-sf]').forEach(function (b) { b.classList.toggle('active', b.getAttribute('data-sf') === f); });
    renderOutbound();
  };
  window.setInFilter = function (f) {
    _inFilter = f;
    document.querySelectorAll('.ptab[data-if]').forEach(function (b) { b.classList.toggle('active', b.getAttribute('data-if') === f); });
    renderInbound();
  };

  window.renderOutbound = function () {
    var allOut = _docs.filter(function (r) { return r.direction !== 'inbound' && String(r.doc_no || '').indexOf('IN-') === -1; });
    if (!isGs() && _session) {
      var nm = String(_session.nama || '').toLowerCase();
      allOut = allOut.filter(function (r) { return String(r.sender_name || '').toLowerCase().indexOf(nm) !== -1; });
    }
    document.getElementById('k-out-tot').textContent = allOut.length;
    document.getElementById('k-out-ob').textContent = allOut.filter(function (r) { return r.delivery_type === 'OB / Messenger GS'; }).length;
    document.getElementById('k-out-exp').textContent = allOut.filter(function (r) { return r.delivery_type !== 'OB / Messenger GS'; }).length;
    document.getElementById('k-out-done').textContent = allOut.filter(function (r) { return String(r.status || '').toLowerCase() === 'terkirim'; }).length;

    var ch = document.getElementById('f-chan').value;
    var q = (document.getElementById('f-q').value || '').toLowerCase().trim();
    var list = allOut.filter(function (r) {
      if (_outFilter === 'need_resi') {
        if (r.delivery_type === 'OB / Messenger GS' || r.tracking_no || /terkirim|batal/i.test(r.status || '')) return false;
      } else if (_outFilter !== 'all' && String(r.status || '').toLowerCase() !== _outFilter.toLowerCase()) return false;
      if (ch !== 'all' && r.delivery_type !== ch) return false;
      if (q) {
        var hay = (buildGsCode(r) + ' ' + r.doc_title + ' ' + r.sender_name + ' ' + r.recipient_name + ' ' + r.recipient_company + ' ' + r.tracking_no).toLowerCase();
        if (hay.indexOf(q) === -1) return false;
      }
      return true;
    });

    var tb = document.getElementById('out-tbody');
    if (!list.length) { tb.innerHTML = '<tr><td colspan="8" class="empty-box">Belum ada dokumen keluar pada filter ini.</td></tr>'; return; }

    var gs = isGs();
    tb.innerHTML = list.map(function (r) {
      var st = r.status || 'Diajukan';
      var stCls = /terkirim/i.test(st) ? 'st-ok' : (/pengiriman|diterima/i.test(st) ? 'st-info' : 'st-wait');
      var resiHtml = r.tracking_no
        ? '<div class="sub-txt">Resi: <strong style="color:var(--ink)">' + esc(r.tracking_no) + '</strong></div>'
        : (r.delivery_type === 'OB / Messenger GS' ? '<div class="sub-txt">' + esc(r.courier_name || 'Menunggu OB') + '</div>' : '<div class="sub-txt" style="color:var(--amber)">Belum ada resi</div>');
      return '<tr>'
        + '<td style="text-align:center"><input type="checkbox" class="doc-cb" value="' + esc(r.id) + '" aria-label="Pilih dokumen ' + esc(buildGsCode(r)) + '" onchange="updateBulk()"></td>'
        + '<td><span class="code-pill">' + esc(buildGsCode(r)) + '</span><div class="sub-txt">' + esc(String(r.created_at || '').substring(0, 10)) + '</div></td>'
        + '<td><div style="font-weight:500;color:var(--ink)">' + esc(r.doc_title || '-') + '</div><div class="sub-txt">' + esc(r.doc_type || 'Dokumen') + ' · ' + esc(r.urgency || 'Biasa') + '</div></td>'
        + '<td><div style="font-weight:500;color:var(--ink)">' + esc(r.sender_name || '-') + '</div><div class="sub-txt">' + esc(r.section || '-') + '</div></td>'
        + '<td><div style="font-weight:500;color:var(--ink)">' + esc(r.recipient_name || '-') + '</div><div class="sub-txt">' + esc(r.recipient_company || r.destination_city || r.recipient_address || '-') + '</div></td>'
        + '<td><div style="font-weight:500;color:var(--ink)">' + esc(r.delivery_type === 'OB / Messenger GS' ? 'Kurir OB' : (r.courier_type || 'Ekspedisi')) + '</div>' + resiHtml + '</td>'
        + '<td><span class="st-pill ' + stCls + '">' + esc(st) + '</span></td>'
        + '<td><div class="act-row">'
        + '<button type="button" class="mini-btn" onclick="printLabelById(\'' + esc(r.id) + '\')" title="Print Label Alamat Kode GS">Print Label</button>'
        + (gs ? '<button type="button" class="mini-btn" onclick="openStatusModal(\'' + esc(r.id) + '\')">Update</button>' : '')
        + '</div></td></tr>';
    }).join('');
    updateBulk();
  };

  window.renderInbound = function () {
    var allIn = _docs.filter(function (r) { return r.direction === 'inbound' || String(r.doc_no || '').indexOf('IN-') !== -1; });
    if (!isGs() && _session) {
      var nm = String(_session.nama || '').toLowerCase();
      allIn = allIn.filter(function (r) { return String(r.recipient_name || '').toLowerCase().indexOf(nm) !== -1; });
    }
    var doneCnt = allIn.filter(function (r) { return /diserahkan/i.test(r.status || ''); }).length;
    document.getElementById('k-in-tot').textContent = allIn.length;
    document.getElementById('k-in-wait').textContent = allIn.length - doneCnt;
    document.getElementById('k-in-done').textContent = doneCnt;

    var q = (document.getElementById('f-in-q').value || '').toLowerCase().trim();
    var list = allIn.filter(function (r) {
      var isDone = /diserahkan/i.test(r.status || '');
      if (_inFilter === 'pending' && isDone) return false;
      if (_inFilter === 'delivered' && !isDone) return false;
      if (q && (r.doc_no + ' ' + r.doc_title + ' ' + r.sender_name + ' ' + r.recipient_name + ' ' + r.tracking_no).toLowerCase().indexOf(q) === -1) return false;
      return true;
    });

    var tb = document.getElementById('in-tbody');
    if (!list.length) { tb.innerHTML = '<tr><td colspan="6" class="empty-box">Belum ada dokumen masuk.</td></tr>'; return; }
    var gs = isGs();
    tb.innerHTML = list.map(function (r) {
      var isDone = /diserahkan/i.test(r.status || '');
      return '<tr>'
        + '<td><span class="code-pill">' + esc(r.doc_no || ('IN-' + r.id)) + '</span><div class="sub-txt">' + esc(String(r.created_at || '').substring(0, 10)) + '</div></td>'
        + '<td><div style="font-weight:500;color:var(--ink)">' + esc(r.doc_title || '-') + '</div><div class="sub-txt">' + esc(r.tracking_no ? ('Resi: ' + r.tracking_no) : (r.gs_notes || '-')) + '</div></td>'
        + '<td>' + esc(r.sender_name || r.courier_type || '-') + '</td>'
        + '<td><div style="font-weight:500;color:var(--ink)">' + esc(r.recipient_name || '-') + '</div>' + (r.handover_to_name ? '<div class="sub-txt">Diterima: ' + esc(r.handover_to_name) + '</div>' : '') + '</td>'
        + '<td><span class="st-pill ' + (isDone ? 'st-ok' : 'st-wait') + '">' + esc(isDone ? 'Sudah Diserahkan' : 'Menunggu di GS') + '</span></td>'
        + '<td style="text-align:right">' + (gs && !isDone ? '<button type="button" class="mini-btn" onclick="doHandover(\'' + esc(r.id) + '\',\'' + esc(r.recipient_name || '') + '\')">Serahkan</button>' : '<span class="sub-txt">-</span>') + '</td>'
        + '</tr>';
    }).join('');
  };

  window.toggleAllCb = function (ck) { document.querySelectorAll('.doc-cb').forEach(function (c) { c.checked = ck; }); updateBulk(); };
  window.updateBulk = function () {
    var n = document.querySelectorAll('.doc-cb:checked').length;
    document.getElementById('bulk-cnt').textContent = n;
    document.getElementById('bulk-bar').classList.toggle('show', n > 0);
  };

  // ── SUBMITS ──
  window.submitOutbound = function () {
    var btn = document.getElementById('btn-out-save');
    btn.disabled = true; btn.textContent = 'Menyimpan...';
    var payload = {
      doc_title: document.getElementById('o-title').value.trim(),
      doc_type: document.getElementById('o-type').value,
      urgency: document.getElementById('o-urg').value,
      recipient_name: document.getElementById('o-rec').value.trim(),
      recipient_company: document.getElementById('o-comp').value.trim(),
      recipient_address: document.getElementById('o-addr').value.trim(),
      destination_city: document.getElementById('o-city').value.trim(),
      recipient_phone: document.getElementById('o-phone').value.trim(),
      delivery_type: document.getElementById('o-deliv').value,
      courier_type: document.getElementById('o-cour').value,
      sender_name: _session.nama,
      section: _session.section
    };
    api('submitEdoc', payload).then(function (saved) {
      btn.disabled = false; btn.textContent = 'Simpan & Siapkan Label';
      closeModal('out-modal');
      toast('Dokumen keluar berhasil dicatat.', 'ok');
      loadDocs(false);
      if (saved && (saved.doc_no || saved.id)) printLabels([Object.assign({}, payload, saved)]);
    }).catch(function (e) { toast(e.message, 'err'); btn.disabled = false; btn.textContent = 'Simpan & Siapkan Label'; });
  };

  window.submitInbound = function () {
    if (!isGs()) return;
    var btn = document.getElementById('btn-in-save');
    btn.disabled = true; btn.textContent = 'Menyimpan...';
    api('submitBatchEdocInbound', {
      recipient_name: document.getElementById('i-rec').value.trim(),
      sender_name: document.getElementById('i-from').value.trim(),
      doc_title: document.getElementById('i-title').value.trim(),
      tracking_no: document.getElementById('i-resi').value.trim(),
      location_stored: document.getElementById('i-loc').value.trim()
    }).then(function () {
      btn.disabled = false; btn.textContent = 'Simpan Paket Masuk';
      closeModal('in-modal');
      toast('Paket masuk tercatat.', 'ok');
      loadDocs(false);
    }).catch(function (e) { toast(e.message, 'err'); btn.disabled = false; btn.textContent = 'Simpan Paket Masuk'; });
  };

  window.doHandover = function (id, defRec) {
    if (!isGs()) return;
    var rec = prompt('Nama penerima yang mengambil dokumen:', defRec || '');
    if (!rec) return;
    api('submitEdocHandover', { id: id, handover_to_name: rec.trim() }).then(function () {
      toast('Dokumen ditandai sudah diserahkan.', 'ok');
      loadDocs(false);
    }).catch(function (e) { toast(e.message, 'err'); });
  };

  window.openStatusModal = function (id) {
    var doc = _docs.find(function (r) { return String(r.id) === String(id); });
    if (!doc) return;
    document.getElementById('st-id').value = doc.id;
    document.getElementById('st-val').value = doc.status || 'Diterima GS';
    document.getElementById('st-resi').value = doc.tracking_no || '';
    document.getElementById('st-ob').value = doc.courier_name || '';
    document.getElementById('st-note').value = doc.gs_notes || '';
    document.getElementById('st-modal').classList.add('open');
  };
  window.submitStatusUpdate = function () {
    var btn = document.getElementById('btn-st-save');
    btn.disabled = true; btn.textContent = 'Menyimpan...';
    api('updateEdocStatus', {
      id: document.getElementById('st-id').value,
      status: document.getElementById('st-val').value,
      tracking_no: document.getElementById('st-resi').value.trim(),
      courier_name: document.getElementById('st-ob').value.trim(),
      gs_notes: document.getElementById('st-note').value.trim()
    }).then(function () {
      btn.disabled = false; btn.textContent = 'Simpan Status';
      closeModal('st-modal');
      toast('Status & resi diperbarui.', 'ok');
      loadDocs(false);
    }).catch(function (e) { toast(e.message, 'err'); btn.disabled = false; btn.textContent = 'Simpan Status'; });
  };

  // ── PRINT STANDAR LABEL ALAMAT PAKET INDONESIA + KODE GENERAL SERVICE ──
  function makeBarcodeSvg(code) {
    var str = '*' + String(code || 'GS-EDOC').toUpperCase().replace(/[^A-Z0-9\-]/g, '') + '*';
    var bars = [], x = 4;
    for (var i = 0; i < str.length; i++) {
      var c = str.charCodeAt(i);
      for (var b = 0; b < 6; b++) {
        var w = ((c >> b) & 1) ? 2.4 : 1.1;
        if (b % 2 === 0) bars.push('<rect x="' + x.toFixed(1) + '" y="0" width="' + w.toFixed(1) + '" height="40" fill="#0f172a"/>');
        x += w + 0.9;
      }
      x += 1.4;
    }
    return '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 ' + Math.max(160, Math.ceil(x + 4)) + ' 40" style="width:100%;max-width:250px;height:40px;display:block;margin:4px auto">' + bars.join('') + '</svg>';
  }

  function printLabels(list) {
    if (!list || !list.length) return;
    var cards = list.map(function (d) {
      var gsCode = buildGsCode(d);
      var cour = d.delivery_type === 'OB / Messenger GS' ? 'KURIR INTERNAL (OB GS)' : String(d.courier_type || 'EKSPEDISI').toUpperCase();
      var addr = esc(d.recipient_address || d.destination_city || '-');
      var city = esc(d.destination_city || '');
      return '<div class="sheet">'
        + '<div class="head"><div><div class="co">PT PRATAMA NUSANTARA SAKTI</div><div class="dp">GENERAL SERVICES · LABEL PENGIRIMAN RESMI</div></div>'
        + '<div style="text-align:right"><div class="cour">' + esc(cour) + '</div><div class="urg">' + esc(String(d.urgency || 'BIASA').toUpperCase()) + '</div></div></div>'
        + '<div class="code-box"><div class="cap">KODE GENERAL SERVICE</div><div class="code">' + esc(gsCode) + '</div>' + makeBarcodeSvg(gsCode)
        + '<div class="resi">' + (d.tracking_no ? ('NO. RESI / AWB: <strong>' + esc(d.tracking_no) + '</strong>') : 'NO. RESI / AWB: ....................................') + '</div></div>'
        + '<div class="sec"><div class="tag">KEPADA / PENERIMA (TO):</div><div class="to-nm">' + esc(d.recipient_name || '-') + '</div>'
        + (d.recipient_company ? '<div class="to-co">' + esc(d.recipient_company) + '</div>' : '')
        + '<div class="to-ad">' + addr + (city && addr.toLowerCase().indexOf(city.toLowerCase()) === -1 ? ', ' + city : '') + '</div>'
        + '<div class="to-ph">Telp / HP: <strong>' + esc(d.recipient_phone || '-') + '</strong></div></div>'
        + '<div class="sec"><div class="tag">DARI / PENGIRIM (FROM):</div><div style="font-size:10.5px"><strong>' + esc(d.sender_name || '-') + '</strong> · Bagian ' + esc(d.section || 'General Services') + '</div>'
        + '<div style="font-size:9.5px;color:#334155;margin-top:2px">PT Pratama Nusantara Sakti (Head Office / RO) — General Services</div></div>'
        + '<div class="meta"><div><span>ISI / PERIHAL</span><strong>' + esc(d.doc_title || 'Dokumen') + '</strong></div><div><span>JENIS</span><strong>' + esc(d.doc_type || 'Dokumen') + '</strong></div><div><span>TANGGAL</span><strong>' + esc(String(d.created_at || new Date().toISOString()).substring(0, 10)) + '</strong></div></div>'
        + '<div class="notice">DOKUMEN PENTING PERUSAHAAN — JANGAN DILIPAT / JANGAN BASAH</div>'
        + '<div class="sign"><div><span>Petugas GS</span><div class="ln"></div></div><div><span>Kurir / Ekspedisi</span><div class="ln"></div></div><div><span>Penerima</span><div class="ln"></div></div></div>'
        + '</div>';
    }).join('');
    var win = window.open('', '_blank', 'width=520,height=740');
    if (!win) { toast('Izinkan pop-up browser untuk mencetak label.', 'err'); return; }
    win.document.open();
    win.document.write('<!DOCTYPE html><html lang="id"><head><meta charset="utf-8"><title>Label Pengiriman GS</title><style>'
      + '@page{size:100mm 150mm;margin:4mm}*{box-sizing:border-box;margin:0;padding:0;font-family:Arial,Helvetica,sans-serif;color:#0f172a}'
      + 'body{background:#f1f5f9;padding:12px}.bar{max-width:100mm;margin:0 auto 10px;display:flex;justify-content:space-between;align-items:center;background:#fff;padding:8px 12px;border:1px solid #cbd5e1;border-radius:8px;font-size:12px}'
      + '.bar button{background:#0f766e;color:#fff;border:none;padding:6px 14px;border-radius:6px;font-weight:600;cursor:pointer}'
      + '.sheet{width:96mm;min-height:138mm;margin:0 auto 12px;background:#fff;border:2px solid #0f172a;padding:8px 10px;display:flex;flex-direction:column;justify-content:space-between;page-break-after:always}.sheet:last-child{page-break-after:auto}'
      + '.head{display:flex;justify-content:space-between;border-bottom:2px solid #0f172a;padding-bottom:6px;gap:6px}.co{font-size:11px;font-weight:800}.dp{font-size:8.5px;font-weight:600;color:#334155;margin-top:2px}'
      + '.cour{font-size:10px;font-weight:800;border:1.5px solid #0f172a;padding:2px 6px;display:inline-block}.urg{font-size:8.5px;font-weight:700;margin-top:2px}'
      + '.code-box{text-align:center;border-bottom:1.5px dashed #0f172a;padding:6px 0}.cap{font-size:8px;font-weight:700;color:#475569;letter-spacing:.08em}.code{font-family:Courier New,monospace;font-size:15px;font-weight:800;letter-spacing:.05em}'
      + '.resi{font-size:9.5px;margin-top:3px;padding:2px 6px;border:1px solid #cbd5e1;display:inline-block}'
      + '.sec{padding:7px 0;border-bottom:1px solid #cbd5e1}.tag{font-size:8.5px;font-weight:700;color:#475569;margin-bottom:3px}'
      + '.to-nm{font-size:15px;font-weight:800;line-height:1.2}.to-co{font-size:11.5px;font-weight:700;margin-top:2px}.to-ad{font-size:11px;line-height:1.4;margin-top:4px}.to-ph{font-size:10.5px;margin-top:4px}'
      + '.meta{display:grid;grid-template-columns:2fr 1fr 1fr;gap:6px;padding:6px 0;border-bottom:1px solid #cbd5e1}.meta span{display:block;font-size:7.5px;font-weight:700;color:#475569}.meta strong{display:block;font-size:9.5px;margin-top:1px}'
      + '.notice{font-size:8px;font-weight:700;text-align:center;padding:4px;border:1px solid #0f172a;margin:6px 0}'
      + '.sign{display:grid;grid-template-columns:1fr 1fr 1fr;gap:8px;padding-top:4px;text-align:center}.sign span{font-size:8px;color:#475569;display:block;margin-bottom:18px}.ln{border-bottom:1px solid #0f172a}'
      + '@media print{body{background:#fff;padding:0}.bar{display:none!important}.sheet{margin:0;width:100%;border:1.5px solid #0f172a}}'
      + '</style></head><body><div class="bar"><span>Label Paket Indonesia (A6 / 100&times;150mm)</span><button onclick="window.print()">Cetak Label</button></div>'
      + cards + '<' + 'script>setTimeout(function(){window.focus();window.print();},300);<' + '/script></body></html>');
    win.document.close();
  }
  window.printLabelById = function (id) {
    var doc = _docs.find(function (r) { return String(r.id) === String(id); });
    if (doc) printLabels([doc]);
  };
  window.printSelected = function () {
    var ids = [];
    document.querySelectorAll('.doc-cb:checked').forEach(function (c) { ids.push(String(c.value)); });
    var sel = _docs.filter(function (r) { return ids.indexOf(String(r.id)) !== -1; });
    if (sel.length) printLabels(sel);
  };

  function tickClock() {
    var el = document.getElementById('tb-clock');
    if (!el) return;
    var d = new Date();
    el.textContent = String(d.getHours()).padStart(2, '0') + ':' + String(d.getMinutes()).padStart(2, '0') + ':' + String(d.getSeconds()).padStart(2, '0') + ' WIB';
  }
  tickClock();
  setInterval(tickClock, 1000);
  loadUsers();
  api('getMe').then(function (res) {
    if (res && res.csrfToken) _csrfToken = res.csrfToken;
    if (res && res.authenticated && res.user) {
      _session = res.user;
      enterApp();
    }
  }).catch(function () {});
})();
</script>
</body>
</html>
