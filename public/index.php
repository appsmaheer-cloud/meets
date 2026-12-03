<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>General Support — PT Pratama Nusantara Sakti</title>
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
    --brand: #2563eb;
    --brand-hover: #1d4ed8;
    --brand-soft: #eff6ff;
    --brand-bd: #bfdbfe;
    --blue: #2563eb;
    --blue-bg: #eff6ff;
    --amber: #d97706;
    --amber-bg: #fffbeb;
    --room-b: #0284c7;
    --room-b-bg: #e0f2fe;
    --room-k: #059669;
    --room-k-bg: #d1fae5;
    --room-v: #6d28d9;
    --room-v-bg: #ede9fe;
    --red: #dc2626;
    --red-bg: #fef2f2;
    --red-bd: #fecaca;
    --radius: 8px;
  }

  *, *::before, *::after { box-sizing: border-box; }
  html, body { margin: 0; padding: 0; height: 100%; background: var(--bg); color: var(--body); font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; font-size: 14px; line-height: 1.5; -webkit-font-smoothing: antialiased; }
  button, input, select, textarea { font-family: inherit; font-size: inherit; }
  button:focus-visible, input:focus-visible, select:focus-visible, a:focus-visible { outline: 2px solid var(--brand); outline-offset: 2px; }

  /* ── LOGIN PHOTO + ANIMATED BIRDS + FROSTED GLASS ENTERPRISE ── */
  @keyframes pnsMotion {
    0%   { transform: scale(1.0) translate3d(0, 0, 0); }
    50%  { transform: scale(1.06) translate3d(-1.2%, -0.6%, 0); }
    100% { transform: scale(1.02) translate3d(0.8%, -0.3%, 0); }
  }
  @keyframes birdFly1 {
    0%   { transform: translate3d(-8vw, 18px, 0) scale(0.9); opacity: 0; }
    10%  { opacity: 0.85; }
    50%  { transform: translate3d(26vw, -12px, 0) scale(1.05); opacity: 0.9; }
    90%  { opacity: 0.8; }
    100% { transform: translate3d(62vw, 8px, 0) scale(0.85); opacity: 0; }
  }
  @keyframes birdFly2 {
    0%   { transform: translate3d(-12vw, 42px, 0) scale(0.75); opacity: 0; }
    15%  { opacity: 0.7; }
    55%  { transform: translate3d(22vw, 14px, 0) scale(0.9); opacity: 0.75; }
    90%  { opacity: 0.65; }
    100% { transform: translate3d(56vw, 28px, 0) scale(0.7); opacity: 0; }
  }
  @keyframes cloudDrift {
    0%   { transform: translate3d(-6%, 0, 0); }
    100% { transform: translate3d(8%, 0, 0); }
  }
  @keyframes cardIn { from { opacity: 0; transform: translateY(10px) scale(0.99); } to { opacity: 1; transform: translateY(0) scale(1); } }
  @keyframes viewIn { from { opacity: 0; transform: translateY(6px); } to { opacity: 1; transform: translateY(0); } }
  @keyframes modalIn { from { opacity: 0; transform: translateY(8px) scale(0.985); } to { opacity: 1; transform: translateY(0) scale(1); } }
  @keyframes pulseDot { 0%, 100% { opacity: 1; transform: scale(1); } 50% { opacity: 0.45; transform: scale(0.82); } }
  @keyframes orbFloat1 { 0% { transform: translate3d(0, 0, 0) scale(1); } 50% { transform: translate3d(5%, 4%, 0) scale(1.08); } 100% { transform: translate3d(-3%, 6%, 0) scale(0.96); } }
  @keyframes orbFloat2 { 0% { transform: translate3d(0, 0, 0) scale(1); } 50% { transform: translate3d(-6%, -4%, 0) scale(1.1); } 100% { transform: translate3d(4%, -2%, 0) scale(0.98); } }
  @keyframes icoFloat { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-2.5px); } }
  @keyframes liveBeat { 0%, 100% { box-shadow: 0 0 0 0 rgba(220,38,38,0.45); } 70% { box-shadow: 0 0 0 6px rgba(220,38,38,0); } }
  #login-view { position: relative; min-height: 100vh; display: grid; grid-template-columns: 1.2fr 1fr; align-items: center; overflow: hidden; background: #0f172a; }
  body.logged-in #login-view { display: none; }
  .login-photo { position: absolute; inset: -4%; width: 108%; height: 108%; background: url('bg-1.jpg') center/cover no-repeat; animation: pnsMotion 30s ease-in-out infinite alternate; will-change: transform; z-index: 0; }
  .login-sky-fx { position: absolute; inset: 0; z-index: 1; pointer-events: none; overflow: hidden; }
  .sky-bird { position: absolute; top: 13%; left: 0; color: rgba(255,255,255,0.82); animation: birdFly1 22s linear infinite; }
  .sky-bird.b2 { top: 20%; animation: birdFly2 29s linear infinite 4s; }
  .sky-cloud { position: absolute; top: 6%; left: 10%; width: 320px; height: 90px; border-radius: 999px; background: radial-gradient(ellipse at center, rgba(255,255,255,0.16) 0%, rgba(255,255,255,0) 72%); animation: cloudDrift 26s ease-in-out infinite alternate; }
  .login-scrim { position: absolute; inset: 0; z-index: 1; background: linear-gradient(115deg, rgba(15,23,42,0.74) 0%, rgba(15,23,42,0.44) 52%, rgba(37,99,235,0.28) 100%); }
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
  .brand-sub { font-size: 12px; color: var(--body); }
  .login-form-wrap h1 { margin: 0 0 4px; font-size: 22px; font-weight: 600; color: var(--ink); letter-spacing: -0.02em; }
  .login-lead { margin: 0 0 22px; font-size: 13.5px; color: var(--body); }

  .field { margin-bottom: 16px; position: relative; }
  .field label { display: block; font-size: 12.5px; font-weight: 600; color: var(--ink); margin-bottom: 6px; }
  .field input, .field select, .field textarea { width: 100%; height: 42px; padding: 0 12px; border: 1px solid rgba(203,213,225,0.9); border-radius: var(--radius); background: rgba(255,255,255,0.92); color: var(--ink); transition: border-color 0.15s, background 0.15s; }
  .field textarea { height: auto; padding: 10px 12px; resize: vertical; min-height: 76px; }
  .field input:focus, .field select:focus, .field textarea:focus { border-color: var(--brand); outline: none; }
  .field .has-right-btn { padding-right: 44px; }
  .field-btn { position: absolute; right: 2px; bottom: 2px; width: 38px; height: 38px; border: none; background: transparent; color: var(--muted); cursor: pointer; display: flex; align-items: center; justify-content: center; border-radius: 6px; }
  .field-btn:hover { background: var(--border-soft); color: var(--ink); }

  .combo-menu { position: absolute; left: 0; right: 0; top: calc(100% + 4px); max-height: 240px; overflow-y: auto; background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius); box-shadow: 0 10px 24px rgba(15,23,42,0.08); z-index: 50; display: none; }
  .combo-menu.open { display: block; }
  .combo-item { width: 100%; border: none; background: transparent; text-align: left; padding: 9px 12px; cursor: pointer; display: flex; justify-content: space-between; align-items: center; gap: 8px; border-bottom: 1px solid var(--border-soft); }
  .combo-item:last-child { border-bottom: none; }
  .combo-item:hover { background: var(--bg); }
  .combo-item .ci-name { font-size: 13px; font-weight: 500; color: var(--ink); }
  .combo-item .ci-sec { font-size: 11.5px; color: var(--muted); }
  .role-tag { font-size: 10.5px; font-weight: 500; padding: 2px 7px; border-radius: 5px; background: #f1f5f9; color: #475569; white-space: nowrap; }
  .role-tag.is-admin { background: var(--ink); color: #ffffff; }
  .role-tag.is-gs { background: var(--brand-soft); color: var(--brand); border: 1px solid var(--brand-bd); }

  .btn { display: inline-flex; align-items: center; justify-content: center; gap: 7px; height: 38px; padding: 0 14px; border-radius: var(--radius); font-size: 13px; font-weight: 500; cursor: pointer; border: 1px solid transparent; transition: background 0.15s, border-color 0.15s, transform 0.1s; white-space: nowrap; }
  .btn:active:not(:disabled) { transform: translateY(1px); }
  .clock-pill { display: inline-flex; align-items: center; gap: 6px; height: 32px; padding: 0 10px; border-radius: 7px; background: rgba(255,255,255,0.75); border: 1px solid rgba(226,232,240,0.9); font-size: 12px; font-weight: 500; color: var(--body); font-variant-numeric: tabular-nums; }
  .clock-pill::before { content: ''; width: 7px; height: 7px; border-radius: 50%; background: #10b981; animation: pulseDot 1.6s ease-in-out infinite; }
  .kpi-strip { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 12px; margin-bottom: 16px; }
  .kpi-card { position: relative; background: rgba(255,255,255,0.78); backdrop-filter: blur(14px) saturate(145%); -webkit-backdrop-filter: blur(14px) saturate(145%); border: 1px solid rgba(255,255,255,0.8); border-radius: 12px; padding: 14px 16px; transition: border-color 0.22s, transform 0.24s cubic-bezier(0.22,1,0.36,1), box-shadow 0.24s; text-align: left; animation: cardIn 0.35s ease-out both; overflow: hidden; box-shadow: 0 4px 18px rgba(15,23,42,0.045); }
  .kpi-card:nth-child(2) { animation-delay: 0.05s; }
  .kpi-card:nth-child(3) { animation-delay: 0.1s; }
  .kpi-card:nth-child(4) { animation-delay: 0.15s; }
  .kpi-card::before { content: ''; position: absolute; top: 0; left: -120%; width: 65%; height: 100%; background: linear-gradient(90deg, transparent, rgba(255,255,255,0.55), transparent); transform: skewX(-18deg); transition: left 0.65s ease; pointer-events: none; }
  .kpi-card:hover::before { left: 150%; }
  .kpi-card::after { content: ''; position: absolute; left: 0; right: 0; bottom: 0; height: 2.5px; background: var(--brand); transform: scaleX(0); transform-origin: left; transition: transform 0.24s ease; }
  .kpi-card:hover { border-color: rgba(37,99,235,0.34); transform: translateY(-3px); box-shadow: 0 10px 24px rgba(37,99,235,0.08); }
  .kpi-card:hover::after { transform: scaleX(1); }
  .kpi-card.clickable { cursor: pointer; }
  .kpi-card.clickable:hover { border-color: var(--brand); transform: translateY(-3px) scale(1.008); }
  .kpi-top { display: flex; align-items: flex-start; justify-content: space-between; gap: 10px; }
  .kpi-k { font-size: 12px; color: var(--muted); font-weight: 500; }
  .kpi-ico { width: 32px; height: 32px; border-radius: 8px; background: var(--brand-soft); color: var(--brand); border: 1px solid var(--brand-bd); display: flex; align-items: center; justify-content: center; flex-shrink: 0; animation: icoFloat 4.2s ease-in-out infinite; }
  .kpi-card:nth-child(2) .kpi-ico { animation-delay: 0.6s; }
  .kpi-card:nth-child(3) .kpi-ico { animation-delay: 1.2s; }
  .kpi-card:nth-child(4) .kpi-ico { animation-delay: 1.8s; }
  .kpi-ico.b { background: var(--room-b-bg); color: var(--room-b); border-color: #bae6fd; }
  .kpi-ico.k { background: var(--room-k-bg); color: var(--room-k); border-color: #fde68a; }
  .kpi-ico.v { background: var(--room-v-bg); color: var(--room-v); border-color: #ddd6fe; }
  .kpi-v { font-size: 24px; font-weight: 600; color: var(--ink); margin-top: 6px; letter-spacing: -0.025em; font-variant-numeric: tabular-nums; line-height: 1.15; }
  .kpi-sub { font-size: 11px; color: var(--muted); margin-top: 4px; }
  .kpi-bar { height: 4px; border-radius: 999px; background: var(--border-soft); margin-top: 8px; overflow: hidden; }
  .kpi-bar-fill { height: 100%; border-radius: 999px; background: var(--brand); transition: width 0.5s cubic-bezier(0.22, 1, 0.36, 1); width: 0%; }
  .btn-primary { background: var(--brand); color: #ffffff; border-color: var(--brand); }
  .btn-primary:hover { background: var(--brand-hover); border-color: var(--brand-hover); }
  .btn-primary:disabled { opacity: 0.6; cursor: not-allowed; }
  .btn-ghost { background: var(--surface); color: var(--body); border-color: var(--border); }
  .btn-ghost:hover { background: var(--bg); color: var(--ink); }
  .btn-danger { background: var(--red-bg); color: var(--red); border-color: var(--red-bd); }
  .btn-danger:hover { background: #fee2e2; }
  .btn-full { width: 100%; height: 42px; }
  .btn-icon { width: 36px; height: 36px; padding: 0; }

  .alert-err { display: none; background: var(--red-bg); border: 1px solid var(--red-bd); color: var(--red); padding: 10px 12px; border-radius: var(--radius); font-size: 12.5px; margin-bottom: 14px; }
  .alert-err.show { display: block; }
  .login-hint { margin-top: 16px; font-size: 12px; color: var(--muted); line-height: 1.5; }

  /* ── APP SHELL (ZOOM / TEAMS CLEAN BLUE GLASS BENTO) ── */
  #app-view { position: relative; display: none; height: 100vh; height: 100dvh; overflow: hidden; background: linear-gradient(135deg, #eff6ff 0%, #f8fafc 48%, #eef2ff 100%); }
  #app-view::before { content: ''; position: absolute; inset: 0; background: url('bg-app.jpg') center/cover no-repeat; opacity: 0.24; pointer-events: none; z-index: 0; animation: pnsMotion 34s ease-in-out infinite alternate; }
  .app-ambient { position: absolute; inset: 0; pointer-events: none; z-index: 0; overflow: hidden; }
  .amb-orb { position: absolute; border-radius: 50%; filter: blur(65px); opacity: 0.36; will-change: transform; }
  .amb-orb.o1 { width: 440px; height: 440px; top: -120px; right: 8%; background: radial-gradient(circle, rgba(37,99,235,0.38), transparent 70%); animation: orbFloat1 18s ease-in-out infinite alternate; }
  .amb-orb.o2 { width: 400px; height: 400px; bottom: -110px; left: 22%; background: radial-gradient(circle, rgba(99,102,241,0.3), transparent 70%); animation: orbFloat2 22s ease-in-out infinite alternate; }
  body.logged-in #app-view { display: flex; }

  .sidebar { position: relative; z-index: 2; width: 236px; flex-shrink: 0; background: rgba(255,255,255,0.68); backdrop-filter: blur(18px) saturate(150%); -webkit-backdrop-filter: blur(18px) saturate(150%); border-right: 1px solid rgba(255,255,255,0.75); display: flex; flex-direction: column; height: 100vh; height: 100dvh; }
  .side-head { height: 56px; padding: 0 16px; display: flex; align-items: center; gap: 10px; border-bottom: 1px solid rgba(226,232,240,0.65); }
  .side-head > div { min-width: 0; }
  .side-head .brand-sub { white-space: nowrap; overflow: hidden; text-overflow: ellipsis; font-size: 11px; }
  .side-nav { flex: 1; overflow-y: auto; padding: 12px 10px; }
  .nav-lbl { font-size: 10.5px; font-weight: 600; color: var(--muted); text-transform: uppercase; letter-spacing: 0.07em; padding: 12px 10px 6px; }
  .nav-lbl:first-child { padding-top: 2px; }
  .nav-btn { width: 100%; display: flex; align-items: center; gap: 9px; padding: 8px 10px; margin-bottom: 3px; border-radius: 8px; border: 1px solid transparent; background: transparent; color: var(--body); font-size: 13.5px; font-weight: 400; cursor: pointer; text-decoration: none; text-align: left; transition: background 0.14s, border-color 0.14s, color 0.14s; }
  .nav-btn:hover { background: rgba(255,255,255,0.78); color: var(--ink); border-color: rgba(226,232,240,0.7); }
  .nav-btn.active { background: var(--brand); color: #ffffff; border-color: var(--brand); font-weight: 500; box-shadow: 0 4px 12px rgba(37,99,235,0.24); }
  .nav-btn svg { flex-shrink: 0; opacity: 0.85; }
  .nav-btn.active svg { opacity: 1; }
  .nav-sep { height: 1px; background: rgba(226,232,240,0.7); margin: 10px 6px; }
  .side-search-row { display: flex; align-items: center; gap: 7px; padding: 10px 10px 4px; }
  .side-search-btn { flex: 1; height: 34px; padding: 0 9px; border-radius: 8px; border: 1px solid rgba(226,232,240,0.95); background: rgba(248,250,252,0.88); color: var(--muted); font-size: 12px; display: flex; align-items: center; justify-content: space-between; cursor: pointer; transition: border-color 0.15s, background 0.15s; }
  .side-search-btn:hover { border-color: var(--brand-bd); background: #ffffff; color: var(--ink); }
  .side-search-kbd { font-size: 10px; font-weight: 600; padding: 1px 5px; border-radius: 4px; background: #ffffff; border: 1px solid var(--border); color: var(--muted); }
  .side-add-btn { width: 34px; height: 34px; border-radius: 8px; border: none; background: var(--brand); color: #ffffff; display: inline-flex; align-items: center; justify-content: center; cursor: pointer; flex-shrink: 0; box-shadow: 0 3px 10px rgba(37,99,235,0.28); transition: background 0.15s, transform 0.12s; }
  .side-add-btn:hover { background: var(--brand-hover); transform: translateY(-1px); }
  .nav-acc { margin-bottom: 4px; }
  .nav-acc-head { width: 100%; display: flex; align-items: center; justify-content: space-between; gap: 8px; padding: 9px 11px; border-radius: 9px; border: 1px solid transparent; background: transparent; color: var(--ink); font-size: 13.5px; font-weight: 500; cursor: pointer; transition: background 0.15s, color 0.15s, box-shadow 0.15s; }
  .nav-acc-head:hover { background: rgba(255,255,255,0.82); border-color: rgba(226,232,240,0.8); }
  .nav-acc-head.active { background: var(--brand); color: #ffffff; box-shadow: 0 4px 14px rgba(37,99,235,0.28); }
  .nav-acc-left { display: inline-flex; align-items: center; gap: 9px; min-width: 0; }
  .nav-acc-chev { flex-shrink: 0; opacity: 0.75; transition: transform 0.2s ease; }
  .nav-acc.open .nav-acc-chev { transform: rotate(180deg); }
  .nav-acc-body { display: none; flex-direction: column; gap: 2px; padding: 4px 0 6px; }
  .nav-acc.open .nav-acc-body { display: flex; }
  .nav-sub { width: 100%; display: flex; align-items: center; justify-content: space-between; gap: 8px; padding: 7px 10px 7px 34px; border-radius: 8px; border: none; background: transparent; color: var(--body); font-size: 13px; font-weight: 400; cursor: pointer; text-align: left; transition: background 0.14s, color 0.14s; }
  .nav-sub:hover { background: rgba(255,255,255,0.75); color: var(--ink); }
  .nav-sub.active { background: var(--brand-soft); color: var(--brand); font-weight: 600; }
  .nav-sub-cnt { font-size: 11px; font-weight: 600; padding: 1px 7px; border-radius: 999px; background: rgba(226,232,240,0.65); color: var(--muted); font-variant-numeric: tabular-nums; }
  .nav-sub.active .nav-sub-cnt { background: #dbeafe; color: var(--brand); }
  .nav-sub-dot { display: inline-block; width: 7px; height: 7px; border-radius: 50%; margin-right: 7px; flex-shrink: 0; }
  .nav-sub-lbl { display: inline-flex; align-items: center; min-width: 0; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
  .side-mod-card { margin: 8px 10px; padding: 10px 12px; border-radius: 9px; background: rgba(248,250,252,0.82); border: 1px solid rgba(226,232,240,0.85); font-size: 11.5px; }
  .side-mod-title { font-weight: 600; color: var(--ink); display: flex; justify-content: space-between; align-items: center; margin-bottom: 3px; }
  .side-mod-list { color: var(--muted); line-height: 1.4; }

  .side-foot { padding: 12px; border-top: 1px solid rgba(226,232,240,0.65); display: flex; align-items: center; gap: 9px; }
  .avatar { width: 32px; height: 32px; border-radius: 50%; background: var(--brand-soft); color: var(--brand); border: 1px solid var(--brand-bd); display: flex; align-items: center; justify-content: center; font-size: 12.5px; font-weight: 600; flex-shrink: 0; }
  .u-info { flex: 1; min-width: 0; }
  .u-name { font-size: 12.5px; font-weight: 500; color: var(--ink); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
  .u-sec { font-size: 11px; color: var(--muted); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
  .foot-actions { display: flex; gap: 2px; }

  .main { position: relative; z-index: 1; flex: 1; min-width: 0; display: flex; flex-direction: column; height: 100vh; height: 100dvh; overflow: hidden; background: transparent; }
  .topbar { height: 56px; flex-shrink: 0; background: rgba(255,255,255,0.66); backdrop-filter: blur(16px) saturate(150%); -webkit-backdrop-filter: blur(16px) saturate(150%); border-bottom: 1px solid rgba(255,255,255,0.75); padding: 0 20px; display: flex; align-items: center; justify-content: space-between; gap: 12px; }
  .tb-left { display: flex; align-items: center; gap: 10px; min-width: 0; }
  .tb-menu-btn { display: none; }
  .tb-logout-mob { display: none; }
  .tb-title { font-size: 15px; font-weight: 600; color: var(--ink); margin: 0; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
  .tb-right { display: flex; align-items: center; gap: 8px; }

  .content { flex: 1; overflow-y: auto; padding: 20px 24px 40px; }
  .view-sec { display: none; max-width: 1320px; margin: 0 auto; }
  .view-sec.active { display: block; animation: viewIn 0.28s ease-out; }

  /* ── CALENDAR SPLIT VIEW (CAL.COM STYLE) ── */
  .cal-bar { display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap; margin-bottom: 14px; }
  .cal-nav-grp { display: flex; align-items: center; gap: 8px; }
  .cal-month-title { font-size: 18px; font-weight: 600; color: var(--ink); letter-spacing: -0.02em; min-width: 155px; }
  .cal-meta { font-size: 12.5px; color: var(--muted); }
  .filter-pills { display: flex; align-items: center; gap: 4px; background: rgba(255,255,255,0.68); backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,0.8); padding: 3px; border-radius: 8px; }
  .fpill { border: none; background: transparent; color: var(--muted); font-size: 12.5px; font-weight: 500; padding: 5px 10px; border-radius: 6px; cursor: pointer; }
  .fpill.active { background: var(--brand-soft); color: var(--brand); }

  .cal-layout { display: grid; grid-template-columns: 1.08fr 1.25fr; gap: 16px; align-items: start; }
  .card { background: rgba(255,255,255,0.68); backdrop-filter: blur(16px) saturate(150%); -webkit-backdrop-filter: blur(16px) saturate(150%); border: 1px solid rgba(255,255,255,0.82); border-radius: 12px; overflow: hidden; box-shadow: 0 4px 20px rgba(15,23,42,0.05); transition: box-shadow 0.2s, border-color 0.2s; }
  .card:hover { box-shadow: 0 8px 26px rgba(15,23,42,0.07); }
  .dow-row { display: grid; grid-template-columns: repeat(7, minmax(0, 1fr)); border-bottom: 1px solid rgba(226,232,240,0.7); background: rgba(255,255,255,0.45); }
  .dow-cell { text-align: center; padding: 9px 4px; font-size: 11px; font-weight: 600; color: var(--muted); text-transform: uppercase; letter-spacing: 0.05em; }
  .cal-grid { display: grid; grid-template-columns: repeat(7, minmax(0, 1fr)); background: rgba(203,213,225,0.45); gap: 1px; }
  .cal-day { background: rgba(255,255,255,0.62); min-width: 0; overflow: hidden; min-height: 92px; padding: 7px 6px; border: none; text-align: left; cursor: pointer; display: flex; flex-direction: column; gap: 3px; vertical-align: top; transition: background 0.12s, box-shadow 0.12s; }
  .cal-day:hover:not(.is-empty) { background: rgba(255,255,255,0.86); }
  .cal-day.is-empty { background: rgba(248,250,252,0.42); cursor: default; }
  .cal-day.is-wkd { background: rgba(248,250,252,0.52); }
  .cal-day.is-sel { background: rgba(239,246,255,0.92); box-shadow: inset 0 0 0 1.5px var(--brand); }
  .day-num { display: inline-flex; align-items: center; justify-content: center; width: 24px; height: 24px; border-radius: 50%; font-size: 12.5px; font-weight: 500; color: var(--ink); }
  .cal-day.is-wkd .day-num { color: var(--muted); }
  .cal-day.is-holiday .day-num { color: var(--red); font-weight: 600; }
  .cal-day.is-today .day-num { background: var(--brand); color: #ffffff; font-weight: 600; }
  .cal-day.is-today.is-holiday .day-num { background: var(--red); color: #ffffff; }
  .chip-hol { background: var(--red-bg); color: var(--red); border: 1px solid var(--red-bd); font-weight: 500; }
  .chip-ball { background: #eff6ff; color: #1d4ed8; border: 1px solid #bfdbfe; font-weight: 500; }
  .chip-ball.is-live { background: #fef2f2; color: var(--red); border-color: #fecaca; animation: liveBeat 1.8s infinite; }
  .hol-banner { margin: 10px 12px 0; padding: 8px 11px; border-radius: 7px; background: var(--red-bg); border: 1px solid var(--red-bd); color: var(--red); font-size: 12px; font-weight: 500; display: none; align-items: center; gap: 7px; }
  .hol-banner.show { display: flex; }
  .day-ball-strip { margin: 8px 12px 0; padding: 7px 10px; border-radius: 8px; background: rgba(239,246,255,0.82); border: 1px solid #bfdbfe; display: none; flex-direction: column; gap: 5px; }
  .day-ball-strip.show { display: flex; }
  .day-ball-item { display: flex; align-items: center; justify-content: space-between; gap: 8px; font-size: 11.5px; color: var(--ink); }
  .day-ball-teams { display: inline-flex; align-items: center; gap: 5px; font-weight: 600; min-width: 0; }
  .bottom-bento { display: grid; grid-template-columns: 1.35fr 0.9fr; gap: 16px; margin-top: 16px; align-items: stretch; }
  .ball-panel { display: flex; flex-direction: column; }
  .ball-head { padding: 11px 14px; border-bottom: 1px solid rgba(226,232,240,0.8); display: flex; justify-content: space-between; align-items: center; gap: 8px; flex-wrap: wrap; }
  .ball-head h4 { margin: 0; font-size: 13px; font-weight: 600; color: var(--ink); display: inline-flex; align-items: center; gap: 7px; }
  .live-badge { display: inline-flex; align-items: center; gap: 4px; font-size: 10px; font-weight: 700; padding: 2px 7px; border-radius: 999px; background: #fef2f2; color: var(--red); border: 1px solid #fecaca; letter-spacing: 0.04em; }
  .live-badge::before { content: ''; width: 6px; height: 6px; border-radius: 50%; background: var(--red); animation: pulseDot 1.1s infinite; }
  .ball-tabs { display: flex; gap: 4px; }
  .ball-list { padding: 10px 12px; display: flex; flex-direction: column; gap: 6px; max-height: 270px; overflow-y: auto; flex: 1; }
  .ball-row { display: grid; grid-template-columns: 88px 1fr auto; align-items: center; gap: 10px; padding: 8px 10px; border: 1px solid rgba(226,232,240,0.8); border-radius: 9px; font-size: 12px; background: rgba(255,255,255,0.76); transition: transform 0.16s, border-color 0.16s, box-shadow 0.16s; }
  .ball-row:hover { transform: translateX(3px); border-color: var(--brand-bd); box-shadow: 0 3px 10px rgba(15,23,42,0.04); }
  .ball-teams { display: flex; align-items: center; gap: 7px; min-width: 0; flex-wrap: wrap; }
  .ball-team { display: inline-flex; align-items: center; gap: 5px; font-weight: 600; color: var(--ink); }
  .ball-logo { width: 20px; height: 20px; object-fit: contain; flex-shrink: 0; }
  .ball-vs { font-weight: 700; font-size: 11px; padding: 2px 8px; border-radius: 999px; background: #f1f5f9; color: var(--body); font-variant-numeric: tabular-nums; white-space: nowrap; }
  .ball-vs.live { background: var(--red); color: #ffffff; animation: liveBeat 1.8s infinite; }
  .ball-lg { font-size: 10.5px; font-weight: 600; padding: 2px 6px; border-radius: 4px; background: var(--brand-soft); color: var(--brand); white-space: nowrap; text-align: center; }
  .ball-lg.idn { background: var(--red-bg); color: var(--red); }

  /* ── CARD KOI SVG INTERAKTIF ── */
  .koi-card { display: flex; flex-direction: column; position: relative; }
  .koi-head { padding: 11px 14px; border-bottom: 1px solid rgba(226,232,240,0.8); display: flex; justify-content: space-between; align-items: center; gap: 8px; }
  .koi-head h4 { margin: 0; font-size: 13px; font-weight: 600; color: var(--ink); }
  .koi-hint { font-size: 11px; color: var(--brand); font-weight: 500; background: var(--brand-soft); padding: 2px 8px; border-radius: 999px; border: 1px solid var(--brand-bd); }
  .koi-pond-wrap { position: relative; flex: 1; min-height: 230px; background: radial-gradient(circle at 30% 25%, #eff6ff 0%, #bae6fd 52%, #7dd3fc 100%); cursor: pointer; overflow: hidden; user-select: none; }
  .koi-svg { width: 100%; height: 100%; min-height: 230px; display: block; }
  .koi-ripple { fill: none; stroke: rgba(255,255,255,0.85); stroke-width: 1.8; pointer-events: none; }

  /* ── E-DOC BENTO & TOOLBAR ── */
  .toolbar { display: flex; align-items: center; justify-content: space-between; gap: 10px; flex-wrap: wrap; background: rgba(255,255,255,0.78); backdrop-filter: blur(14px); border: 1px solid rgba(255,255,255,0.75); border-radius: 12px; padding: 10px 12px; margin-bottom: 14px; }
  .pill-tabs { display: flex; gap: 4px; flex-wrap: wrap; }
  .ptab { border: 1px solid var(--border); background: rgba(255,255,255,0.85); color: var(--body); font-size: 12.5px; font-weight: 500; height: 34px; padding: 0 11px; border-radius: 7px; cursor: pointer; }
  .ptab.active { background: var(--brand-soft); color: var(--brand); border-color: var(--brand-bd); }
  .tb-controls { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
  .tb-select, .tb-search { height: 34px; padding: 0 10px; border: 1px solid var(--border); border-radius: 7px; background: rgba(255,255,255,0.9); color: var(--ink); font-size: 12.5px; }
  .tb-search { min-width: 220px; }
  .bulk-bar { display: none; align-items: center; justify-content: space-between; padding: 10px 14px; background: var(--brand-soft); border: 1px solid var(--brand-bd); border-radius: 8px; margin-bottom: 12px; font-size: 13px; color: var(--brand); font-weight: 500; }
  .bulk-bar.show { display: flex; }
  .code-pill { font-family: ui-monospace, SFMono-Regular, Menlo, monospace; font-size: 11.5px; font-weight: 600; color: var(--ink); background: #f1f5f9; padding: 2px 6px; border-radius: 4px; display: inline-block; }
  .sub-txt { font-size: 12px; color: var(--muted); margin-top: 2px; }
  .st-pill { display: inline-block; font-size: 11.5px; font-weight: 500; padding: 2px 8px; border-radius: 999px; border: 1px solid var(--border); background: var(--bg); color: var(--body); white-space: nowrap; }
  .st-ok { background: var(--brand-soft); color: var(--brand); border-color: var(--brand-bd); }
  .st-wait { background: var(--amber-bg); color: var(--amber); border-color: #fde68a; }
  .st-info { background: var(--blue-bg); color: var(--blue); border-color: #bfdbfe; }
  .act-row { display: flex; gap: 5px; justify-content: flex-end; flex-wrap: nowrap; }

  .chip { display: flex; align-items: center; gap: 4px; width: 100%; padding: 2px 5px; border-radius: 4px; font-size: 11px; line-height: 1.35; overflow: hidden; white-space: nowrap; text-overflow: ellipsis; }
  .chip-b { background: var(--room-b-bg); color: var(--room-b); }
  .chip-k { background: var(--room-k-bg); color: var(--room-k); }
  .chip-v { background: var(--room-v-bg); color: var(--room-v); }
  .chip-dot { width: 5px; height: 5px; border-radius: 50%; background: currentColor; flex-shrink: 0; }
  .chip-more { font-size: 10.5px; color: var(--muted); padding-left: 4px; }

  /* ── DAY SCHEDULE PANEL ── */
  .day-head { padding: 14px 16px; border-bottom: 1px solid var(--border); display: flex; justify-content: space-between; align-items: center; gap: 8px; }
  .day-head h3 { margin: 0; font-size: 15px; font-weight: 600; color: var(--ink); }
  .day-head p { margin: 2px 0 0; font-size: 12px; color: var(--muted); }
  .room-cols-head { display: grid; grid-template-columns: 44px repeat(3, minmax(0, 1fr)); border-bottom: 1px solid rgba(226,232,240,0.7); background: rgba(255,255,255,0.45); }
  .rch-cell { padding: 9px 6px; font-size: 11.5px; font-weight: 600; color: var(--ink); text-align: center; border-left: 1px solid var(--border-soft); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
  .rch-cell:first-child { border-left: none; color: var(--muted); }
  .rch-cell.active { color: var(--brand); background: var(--brand-soft); }
  .slot-list { padding: 8px 10px; max-height: 560px; overflow-y: auto; }
  .slot-grid-3 { position: relative; display: grid; grid-template-columns: 44px repeat(3, minmax(0, 1fr)); grid-template-rows: repeat(10, minmax(44px, auto)); gap: 6px; align-items: stretch; }
  .now-line { position: absolute; left: 44px; right: 0; height: 2px; background: #ef4444; z-index: 4; pointer-events: none; box-shadow: 0 0 8px rgba(239,68,68,0.45); }
  .now-line::before { content: ''; position: absolute; left: -5px; top: -4px; width: 10px; height: 10px; border-radius: 50%; background: #ef4444; border: 2px solid #ffffff; }
  .slot-time { font-size: 11.5px; font-weight: 500; color: var(--muted); padding-top: 8px; font-variant-numeric: tabular-nums; text-align: center; }
  .slot-free { border: 1px dashed rgba(203,213,225,0.85); border-radius: 8px; padding: 6px 8px; background: rgba(255,255,255,0.65); color: var(--muted); font-size: 11.5px; text-align: center; cursor: pointer; display: flex; justify-content: center; align-items: center; min-height: 36px; transition: border-color 0.15s, background 0.15s, color 0.15s; }
  .slot-free:hover { border-color: var(--brand); color: var(--brand); background: var(--brand-soft); }
  .slot-busy { border: 1px solid rgba(226,232,240,0.8); border-left: 4px solid var(--brand); border-radius: 10px; padding: 8px 10px; background: #fcfdfd; display: flex; flex-direction: column; justify-content: space-between; gap: 5px; min-width: 0; cursor: pointer; box-shadow: 0 2px 8px rgba(15,23,42,0.04); transition: transform 0.16s, box-shadow 0.16s; }
  .slot-busy:hover { transform: translateY(-1px); box-shadow: 0 6px 16px rgba(15,23,42,0.08); }
  .slot-busy.b-besar { border-left-color: #0284c7; background: linear-gradient(180deg, #e0f2fe 0%, #bae6fd 100%); border-color: #7dd3fc; }
  .slot-busy.b-kecil { border-left-color: #059669; background: linear-gradient(180deg, #ecfdf5 0%, #d1fae5 100%); border-color: #6ee7b7; }
  .slot-busy.b-virtual { border-left-color: #6d28d9; background: linear-gradient(180deg, #f5f3ff 0%, #ede9fe 100%); border-color: #c4b5fd; }
  .slot-busy.is-now, .gantt-ev.is-now { box-shadow: 0 0 0 2px #ef4444, 0 4px 12px rgba(239,68,68,0.22); }
  .zoom-chip { display: inline-flex; align-items: center; font-size: 9.5px; font-weight: 700; padding: 1px 5px; border-radius: 4px; background: #7c3aed; color: #ffffff; margin-left: 4px; vertical-align: middle; }

  /* ── GANTT CHART MINGGUAN (GOOGLE CALENDAR STYLE) ── */
  .gantt-wrap { display: none; }
  .gantt-wrap.show { display: block; }
  .gantt-scroll { overflow-x: auto; }
  .gantt-head { display: grid; grid-template-columns: 58px repeat(7, minmax(120px, 1fr)); border-bottom: 1px solid rgba(226,232,240,0.85); background: rgba(255,255,255,0.65); }
  .gantt-hcell { padding: 10px 6px; text-align: center; border-left: 1px solid rgba(226,232,240,0.55); }
  .gantt-hcell:first-child { border-left: none; font-size: 11px; font-weight: 600; color: var(--muted); display: flex; align-items: center; justify-content: center; }
  .gantt-dow { font-size: 11px; font-weight: 600; color: var(--muted); text-transform: uppercase; letter-spacing: 0.04em; }
  .gantt-dnum { display: inline-flex; align-items: center; justify-content: center; width: 30px; height: 30px; border-radius: 50%; font-size: 15px; font-weight: 600; color: var(--ink); margin-top: 2px; }
  .gantt-hcell.is-today .gantt-dow { color: var(--brand); }
  .gantt-hcell.is-today .gantt-dnum { background: var(--brand); color: #ffffff; box-shadow: 0 3px 10px rgba(37,99,235,0.32); }
  .gantt-hcell.is-hol .gantt-dnum { color: var(--red); }
  .gantt-body { display: grid; grid-template-columns: 58px repeat(7, minmax(120px, 1fr)); position: relative; min-height: 520px; }
  .gantt-times { display: flex; flex-direction: column; }
  .gantt-tcell { height: 52px; font-size: 11px; font-weight: 500; color: var(--muted); text-align: center; padding-top: 4px; border-bottom: 1px solid rgba(226,232,240,0.5); font-variant-numeric: tabular-nums; }
  .gantt-col { position: relative; border-left: 1px solid rgba(226,232,240,0.6); height: 520px; background: rgba(255,255,255,0.42); }
  .gantt-col.is-today { background: rgba(239,246,255,0.48); }
  .gantt-hslot { height: 52px; border-bottom: 1px solid rgba(226,232,240,0.45); cursor: pointer; transition: background 0.12s; }
  .gantt-hslot:hover { background: rgba(37,99,235,0.06); }
  .gantt-ev { position: absolute; left: 4px; right: 4px; border-radius: 8px; padding: 5px 7px; color: #ffffff; font-size: 11px; line-height: 1.3; overflow: hidden; cursor: pointer; z-index: 2; box-shadow: 0 2px 8px rgba(15,23,42,0.12); transition: transform 0.14s, box-shadow 0.14s; }
  .gantt-ev:hover { transform: scale(1.015); box-shadow: 0 6px 16px rgba(15,23,42,0.18); z-index: 5; }
  .gantt-ev.g-besar { background: linear-gradient(135deg, #0284c7, #0ea5e9); }
  .gantt-ev.g-kecil { background: linear-gradient(135deg, #059669, #10b981); }
  .gantt-ev.g-virtual { background: linear-gradient(135deg, #6d28d9, #7c3aed); }
  .gantt-ev-t { font-weight: 700; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
  .gantt-ev-m { font-size: 10px; opacity: 0.92; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
  .gantt-legend { display: flex; align-items: center; gap: 14px; flex-wrap: wrap; padding: 10px 14px; border-top: 1px solid rgba(226,232,240,0.75); font-size: 11.5px; color: var(--body); background: rgba(255,255,255,0.55); }
  .gantt-leg-it { display: inline-flex; align-items: center; gap: 6px; font-weight: 500; }
  .gantt-leg-sw { width: 11px; height: 11px; border-radius: 3px; display: inline-block; }
  .sb-time { font-size: 10.5px; font-weight: 600; color: var(--body); opacity: 0.85; font-variant-numeric: tabular-nums; }
  .sb-title { font-size: 12px; font-weight: 600; color: var(--ink); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
  .sb-meta { font-size: 11px; color: var(--body); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
  .bk-det-row { display: flex; align-items: flex-start; gap: 10px; padding: 9px 0; border-bottom: 1px solid var(--border-soft); font-size: 13px; }
  .bk-det-row:last-child { border-bottom: none; }
  .bk-det-lbl { width: 110px; flex-shrink: 0; color: var(--muted); font-size: 12px; font-weight: 500; }
  .bk-det-val { flex: 1; color: var(--ink); font-weight: 500; }
  .sb-act { display: flex; gap: 4px; margin-top: 2px; }
  .mini-btn { border: 1px solid var(--border); background: var(--surface); color: var(--body); font-size: 11.5px; padding: 4px 8px; border-radius: 5px; cursor: pointer; }
  .mini-btn:hover { border-color: var(--ink); color: var(--ink); }
  .mini-btn.del { color: var(--red); border-color: var(--red-bd); }
  .mini-btn.del:hover { background: var(--red-bg); }

  /* ── TABLE (MY BOOKINGS & USERS) ── */
  .page-head { display: flex; justify-content: space-between; align-items: flex-start; gap: 12px; flex-wrap: wrap; margin-bottom: 16px; }
  .page-head h2 { margin: 0 0 2px; font-size: 19px; font-weight: 600; color: var(--ink); letter-spacing: -0.02em; }
  .page-head p { margin: 0; font-size: 13px; color: var(--muted); }
  .tbl-scroll { overflow-x: auto; }
  table { width: 100%; border-collapse: collapse; font-size: 13px; }
  th { background: #f8fafc; color: var(--muted); font-size: 11.5px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.04em; text-align: left; padding: 10px 14px; border-bottom: 1px solid var(--border); white-space: nowrap; }
  td { padding: 11px 14px; border-bottom: 1px solid var(--border-soft); vertical-align: middle; color: var(--body); }
  tr:last-child td { border-bottom: none; }
  tr:hover td { background: #fcfcfd; }
  .pill { display: inline-flex; align-items: center; gap: 5px; font-size: 11.5px; font-weight: 500; padding: 2px 8px; border-radius: 999px; border: 1px solid var(--border); background: var(--bg); color: var(--body); }
  .pill-ok { background: var(--brand-soft); color: var(--brand); border-color: var(--brand-bd); }
  .pill-cancel { background: var(--red-bg); color: var(--red); border-color: var(--red-bd); }
  .empty-box { padding: 40px 20px; text-align: center; color: var(--muted); font-size: 13px; }

  /* ── MODAL ── */
  .modal-bg { position: fixed; inset: 0; background: rgba(15,23,42,0.45); z-index: 100; display: none; align-items: center; justify-content: center; padding: 16px; }
  .modal-bg.open { display: flex; }
  .modal-card { width: 100%; max-width: 480px; max-height: 92vh; overflow-y: auto; background: var(--surface); border: 1px solid var(--border); border-radius: 12px; animation: modalIn 0.18s ease-out; }
  .modal-head { padding: 16px 20px; border-bottom: 1px solid var(--border); display: flex; justify-content: space-between; align-items: center; }
  .modal-head h3 { margin: 0; font-size: 16px; font-weight: 600; color: var(--ink); }
  .modal-body { padding: 18px 20px; }
  .modal-foot { padding: 14px 20px; border-top: 1px solid var(--border); display: flex; justify-content: flex-end; gap: 8px; background: #fcfcfd; }
  .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
  .date-human { font-size: 12px; color: var(--brand); font-weight: 500; margin-top: 4px; }
  .cb-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 8px; background: var(--bg); border: 1px solid var(--border); border-radius: var(--radius); padding: 10px 12px; }
  .cb-item { display: flex; align-items: center; gap: 8px; font-size: 13px; color: var(--ink); cursor: pointer; }
  .cb-item input { width: 16px; height: 16px; accent-color: var(--brand); margin: 0; }

  /* ── TOAST ── */
  #toast { position: fixed; bottom: 20px; right: 20px; z-index: 200; background: var(--ink); color: #ffffff; padding: 10px 16px; border-radius: 8px; font-size: 13px; font-weight: 500; display: none; max-width: 360px; }
  #toast.show { display: block; }
  #toast.err { background: var(--red); }
  #toast.ok { background: var(--brand); }

  /* ── MOBILE RESPONSIVE (ZERO OVERLAP, >=40px TAP TARGETS) ── */
  .side-backdrop { display: none; position: fixed; inset: 0; background: rgba(15,23,42,0.4); z-index: 40; }
  @media (max-width: 960px) {
    #login-view { grid-template-columns: 1fr; padding: 20px 0; }
    .login-visual { padding: 24px 20px 8px; }
    .login-caption h2 { font-size: 21px; }
    .login-feats { display: none; }
    .login-panel { padding: 12px 16px 28px; }
    .kpi-strip { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    .cal-layout { grid-template-columns: 1fr; }
    .bottom-bento { grid-template-columns: 1fr; }
  }
  @media (max-width: 768px) {
    .sidebar { position: fixed; left: -260px; top: 0; bottom: 0; z-index: 50; transition: left 0.2s ease; }
    .sidebar.open { left: 0; }
    .side-backdrop.open { display: block; }
    .tb-menu-btn { display: inline-flex; width: 40px; height: 40px; }
    .tb-logout-mob { display: inline-flex; width: 38px; height: 38px; }
    .topbar { padding: 0 12px; }
    .topbar .btn-ghost span, .clock-pill { display: none; }
    .content { padding: 14px 12px 32px; }
    .fpill { min-height: 36px; padding: 6px 12px; }
    .mini-btn { min-height: 34px; }
    .cal-day { min-height: 58px; padding: 4px 2px; gap: 2px; }
    .day-num { width: 22px; height: 22px; font-size: 11.5px; }
    .chip { font-size: 9.5px; padding: 1px 2px; gap: 2px; }
    .chip-dot { width: 4px; height: 4px; }
    .grid-2 { grid-template-columns: 1fr; }
  }
</style>
</head>
<body>

<!-- ════════════════════ 1. PHOTO MOTION + ANIMATED BIRDS + FROSTED GLASS LOGIN ════════════════════ -->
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
      <h2>General Services Portal</h2>
      <p>Reservasi ruang rapat, jadwal Zoom, dan pengelolaan dokumen E-DOC terintegrasi dalam satu portal internal.</p>
    </div>
    <div class="login-feats">
      <div class="lfeat">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
        <span>Kalender Ruang Besar, Kecil &amp; Virtual Zoom real-time</span>
      </div>
      <div class="lfeat">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/></svg>
        <span>E-DOC Keluar/Masuk &amp; Cetak Label Kode General Service</span>
      </div>
      <div class="lfeat">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
        <span>Autentikasi Hash PIN &amp; Kontrol Hak Akses Per Pengguna</span>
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
          <div class="brand-name">General Support</div>
          <div class="brand-sub">PT Pratama Nusantara Sakti</div>
        </div>
      </div>

      <h1>Masuk Portal</h1>
      <p class="login-lead">Satu akses untuk Ruang Meeting, E-DOC, dan modul layanan internal lainnya.</p>

      <div id="login-err" class="alert-err" role="alert"></div>

      <form onsubmit="event.preventDefault(); doLogin();">
        <div class="field">
          <label for="login-user">Nama Karyawan / NIK</label>
          <input type="text" id="login-user" class="has-right-btn" autocomplete="off" placeholder="Pilih nama atau ketik NIK..." onfocus="openUserCombo()" oninput="filterUserCombo(this.value)">
          <button type="button" class="field-btn" onclick="toggleUserCombo()" aria-label="Buka daftar karyawan">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
          </button>
          <div class="combo-menu" id="user-combo-menu"></div>
        </div>

        <div class="field">
          <label for="login-pin">PIN Akses</label>
          <input type="password" id="login-pin" class="has-right-btn" inputmode="numeric" maxlength="10" placeholder="Masukkan PIN (default: 1234)" autocomplete="current-password">
          <button type="button" class="field-btn" onclick="togglePinVis()" aria-label="Tampilkan atau sembunyikan PIN">
            <svg id="eye-ico" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
          </button>
        </div>

        <button type="submit" id="btn-login" class="btn btn-primary btn-full">Masuk</button>
      </form>

      <div class="login-hint">
        Hak akses modul dan peran (Karyawan / GS / Admin) terdeteksi otomatis dari server perusahaan.
      </div>
    </div>
  </section>
</main>

<!-- ════════════════════ 2. APP SHELL ════════════════════ -->
<div id="app-view">
  <div class="app-ambient" aria-hidden="true">
    <div class="amb-orb o1"></div>
    <div class="amb-orb o2"></div>
  </div>
  <div class="side-backdrop" id="side-backdrop" onclick="toggleSide(false)"></div>

  <aside class="sidebar" id="sidebar">
    <div class="side-head">
      <div class="brand-mark" style="width:32px;height:32px">
        <img src="favicon.png" alt="Logo PNS" class="brand-logo">
      </div>
      <div>
        <div class="brand-name">General Support</div>
        <div class="brand-sub">PT Pratama Nusantara Sakti</div>
      </div>
    </div>

    <div class="side-search-row">
      <button type="button" class="side-search-btn" onclick="openQuickSearch()" title="Cari jadwal meeting (Ctrl+K)">
        <span style="display:inline-flex;align-items:center;gap:6px"><svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>Cari...</span>
        <span class="side-search-kbd">Ctrl+K</span>
      </button>
      <button type="button" class="side-add-btn" onclick="openBookingModal()" title="Booking Meeting Baru" aria-label="Booking Meeting Baru">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
      </button>
    </div>

    <nav class="side-nav" aria-label="Navigasi Utama">
      <div class="nav-acc open" id="acc-meeting">
        <button type="button" class="nav-acc-head active" id="acch-meeting" onclick="toggleAcc('acc-meeting')">
          <span class="nav-acc-left">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
            <span>Ruang Meeting</span>
          </span>
          <svg class="nav-acc-chev" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg>
        </button>
        <div class="nav-acc-body">
          <button type="button" class="nav-sub active" data-v="calendar" data-rf="all" onclick="openRoomCategory('all')">
            <span class="nav-sub-lbl">Semua Ruangan</span>
          </button>
          <button type="button" class="nav-sub" data-v="calendar" data-rf="besar" onclick="openRoomCategory('besar')">
            <span class="nav-sub-lbl"><span class="nav-sub-dot" style="background:#0284c7"></span>Ruang Besar (10)</span>
            <span class="nav-sub-cnt" id="nb-besar">0</span>
          </button>
          <button type="button" class="nav-sub" data-v="calendar" data-rf="kecil" onclick="openRoomCategory('kecil')">
            <span class="nav-sub-lbl"><span class="nav-sub-dot" style="background:#10b981"></span>Ruang Kecil (4)</span>
            <span class="nav-sub-cnt" id="nb-kecil">0</span>
          </button>
          <button type="button" class="nav-sub" data-v="calendar" data-rf="virtual" onclick="openRoomCategory('virtual')">
            <span class="nav-sub-lbl"><span class="nav-sub-dot" style="background:#7c3aed"></span>Zoom Virtual</span>
            <span class="nav-sub-cnt" id="nb-virtual">0</span>
          </button>
          <button type="button" class="nav-sub" data-v="mine" data-ms-nav="all" onclick="openMeetingTable('all')">
            <span class="nav-sub-lbl">Jadwal Meeting</span>
          </button>
          <button type="button" class="nav-sub" data-v="mine" data-ms-nav="mine" onclick="openMeetingTable('mine')">
            <span class="nav-sub-lbl">My Book</span>
            <span class="nav-sub-cnt" id="nb-mine" style="display:none">0</span>
          </button>
        </div>
      </div>

      <div id="edoc-nav-grp" style="display:none">
        <div class="nav-acc open" id="acc-edoc">
          <button type="button" class="nav-acc-head" id="acch-edoc" onclick="toggleAcc('acc-edoc')">
            <span class="nav-acc-left">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
              <span>E-DOC &amp; Kurir GS</span>
            </span>
            <svg class="nav-acc-chev" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg>
          </button>
          <div class="nav-acc-body">
            <button type="button" class="nav-sub" id="nav-edoc-out" data-v="edoc-out" onclick="switchView('edoc-out')">
              <span class="nav-sub-lbl">Dokumen Keluar</span>
            </button>
            <button type="button" class="nav-sub" id="nav-edoc-in" data-v="edoc-in" onclick="switchView('edoc-in')">
              <span class="nav-sub-lbl">Dokumen Masuk</span>
            </button>
          </div>
        </div>
      </div>

      <div id="admin-nav-grp" style="display:none">
        <div class="nav-acc open" id="acc-admin">
          <button type="button" class="nav-acc-head" id="acch-admin" onclick="toggleAcc('acc-admin')">
            <span class="nav-acc-left">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
              <span>Administrasi</span>
            </span>
            <svg class="nav-acc-chev" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg>
          </button>
          <div class="nav-acc-body">
            <button type="button" class="nav-sub" data-v="users" onclick="switchView('users')">
              <span class="nav-sub-lbl">Pengguna &amp; Akses</span>
            </button>
          </div>
        </div>
      </div>
    </nav>

    <div class="side-mod-card" id="side-mod-card">
      <div class="side-mod-title">
        <span>Modul Aktif</span>
        <span class="role-tag is-gs" id="side-role-pill">Karyawan</span>
      </div>
      <div class="side-mod-list" id="side-mod-list">Ruang Meeting</div>
    </div>

    <div class="side-foot">
      <div class="avatar" id="u-av">U</div>
      <div class="u-info">
        <div class="u-name" id="u-name">-</div>
        <div class="u-sec" id="u-sec">-</div>
      </div>
      <div class="foot-actions">
        <button type="button" class="btn btn-ghost btn-icon" onclick="openPinModal()" title="Ganti PIN" aria-label="Ganti PIN">
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
        </button>
        <button type="button" class="btn btn-ghost btn-icon" onclick="doLogout()" title="Keluar" aria-label="Keluar">
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
        </button>
      </div>
    </div>
  </aside>

  <div class="main">
    <header class="topbar">
      <div class="tb-left">
        <button type="button" class="btn btn-ghost btn-icon tb-menu-btn" onclick="toggleSide(true)" aria-label="Buka menu">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
        </button>
        <h1 class="tb-title" id="tb-title">Kalender Meeting</h1>
      </div>
      <div class="tb-right">
        <div class="clock-pill" aria-label="Waktu server WIB">
          <span class="cap-dot"></span>
          <span id="tb-clock">--:--:-- WIB</span>
        </div>
        <button type="button" class="btn btn-ghost" onclick="refreshActiveView()" title="Tarik data terbaru dari server">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="23 4 23 10 17 10"/><path d="M20.49 15a9 9 0 1 1-2.12-9.36L23 10"/></svg>
          <span>Refresh</span>
        </button>
        <button type="button" id="btn-top-primary" class="btn btn-primary" onclick="onTopPrimaryClick()">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
          <span id="btn-top-lbl">Booking</span>
        </button>
        <button type="button" class="btn btn-danger btn-icon tb-logout-mob" onclick="doLogout()" title="Keluar" aria-label="Keluar">
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
        </button>
      </div>
    </header>

    <div class="content">
      <!-- VIEW 1: KALENDER MEETING -->
      <section class="view-sec active" id="view-calendar">
        <div class="kpi-strip">
          <div class="kpi-card">
            <div class="kpi-top">
              <div>
                <div class="kpi-k">Booking Bulan Ini</div>
                <div class="kpi-v" id="kpi-month">0</div>
              </div>
              <div class="kpi-ico b"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg></div>
            </div>
            <div class="kpi-sub">Total jadwal aktif bulan terpilih</div>
          </div>
          <div class="kpi-card">
            <div class="kpi-top">
              <div>
                <div class="kpi-k">Jadwal Hari Ini</div>
                <div class="kpi-v" id="kpi-today">0</div>
              </div>
              <div class="kpi-ico k"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg></div>
            </div>
            <div class="kpi-sub">Pertemuan terjadwal hari ini</div>
          </div>
          <button type="button" class="kpi-card clickable" onclick="openBookingModal(_selDate)">
            <div class="kpi-top">
              <div>
                <div class="kpi-k">Slot Kosong (<span id="kpi-room-lbl">3 Ruang</span>)</div>
                <div class="kpi-v" id="kpi-free">-</div>
              </div>
              <div class="kpi-ico"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg></div>
            </div>
            <div class="kpi-bar"><div class="kpi-bar-fill" id="kpi-free-bar"></div></div>
          </button>
          <button type="button" class="kpi-card clickable" onclick="switchView('mine')">
            <div class="kpi-top">
              <div>
                <div class="kpi-k">Jadwal Saya</div>
                <div class="kpi-v" id="kpi-mine">0</div>
              </div>
              <div class="kpi-ico v"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg></div>
            </div>
            <div class="kpi-sub">Klik untuk Ubah / Reschedule</div>
          </button>
        </div>

        <div class="cal-bar">
          <div class="cal-nav-grp">
            <button type="button" class="btn btn-ghost btn-icon" onclick="shiftPeriod(-1)" aria-label="Sebelumnya">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="15 18 9 12 15 6"/></svg>
            </button>
            <button type="button" class="btn btn-ghost btn-icon" onclick="shiftPeriod(1)" aria-label="Berikutnya">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"/></svg>
            </button>
            <button type="button" class="btn btn-ghost" onclick="goToday()">Hari ini</button>
            <div style="margin-left:6px">
              <div class="cal-month-title" id="cal-month-lbl">-</div>
              <div class="cal-meta" id="cal-count-lbl">Memuat jadwal...</div>
            </div>
          </div>

          <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap">
            <div class="filter-pills" role="group" aria-label="Mode tampilan">
              <button type="button" class="fpill active" data-cm="month" onclick="setCalMode('month')">Bulanan</button>
              <button type="button" class="fpill" data-cm="gantt" onclick="setCalMode('gantt')">Gantt Mingguan</button>
            </div>
            <div class="filter-pills" role="group" aria-label="Filter ruangan">
              <button type="button" class="fpill active" data-rf="all" onclick="setRoomFilter('all')">Semua</button>
              <button type="button" class="fpill" data-rf="besar" onclick="setRoomFilter('besar')">Besar</button>
              <button type="button" class="fpill" data-rf="kecil" onclick="setRoomFilter('kecil')">Kecil</button>
              <button type="button" class="fpill" data-rf="virtual" onclick="setRoomFilter('virtual')">Zoom</button>
            </div>
          </div>
        </div>

        <div class="card gantt-wrap" id="gantt-wrap">
          <div class="gantt-scroll" id="gantt-board"></div>
          <div class="gantt-legend">
            <span class="gantt-leg-it"><span class="gantt-leg-sw" style="background:#0284c7"></span>Ruang Besar (10)</span>
            <span class="gantt-leg-it"><span class="gantt-leg-sw" style="background:#10b981"></span>Ruang Kecil (4)</span>
            <span class="gantt-leg-it"><span class="gantt-leg-sw" style="background:#7c3aed"></span>Zoom Virtual</span>
            <span class="gantt-leg-it"><span class="gantt-leg-sw" style="background:#ef4444"></span>Sedang Berlangsung</span>
          </div>
        </div>

        <div class="cal-layout" id="cal-layout">
          <div class="card">
            <div class="dow-row">
              <div class="dow-cell">Sen</div><div class="dow-cell">Sel</div><div class="dow-cell">Rab</div>
              <div class="dow-cell">Kam</div><div class="dow-cell">Jum</div><div class="dow-cell">Sab</div><div class="dow-cell">Min</div>
            </div>
            <div class="cal-grid" id="cal-grid"></div>
          </div>

          <div class="card">
            <div class="day-head">
              <div>
                <h3 id="day-title">Pilih tanggal</h3>
                <p id="day-sub">Klik tanggal di kalender untuk melihat slot per jam</p>
              </div>
              <button type="button" class="btn btn-primary" style="height:32px;padding:0 10px;font-size:12px" onclick="openBookingModal(_selDate)">+ Pesan</button>
            </div>
            <div class="hol-banner" id="day-hol-banner"></div>
            <div class="day-ball-strip" id="day-ball-strip"></div>
            <div class="room-cols-head">
              <div class="rch-cell">Jam</div>
              <div class="rch-cell" data-rc="besar">Besar (10)</div>
              <div class="rch-cell" data-rc="kecil">Kecil (4)</div>
              <div class="rch-cell" data-rc="virtual">Zoom Virtual</div>
            </div>
            <div class="slot-list" id="slot-list"></div>
          </div>
        </div>

        <div class="bottom-bento">
          <div class="card ball-panel">
            <div class="ball-head">
              <h4>Jadwal Sepak Bola <span class="live-badge">LIVE</span></h4>
              <div class="ball-tabs">
                <button type="button" class="fpill active" data-bf="all" onclick="setBallFilter('all')">Semua</button>
                <button type="button" class="fpill" data-bf="eng.1" onclick="setBallFilter('eng.1')">Liga Inggris</button>
                <button type="button" class="fpill" data-bf="idn.1" onclick="setBallFilter('idn.1')">Liga 1 ID</button>
              </div>
            </div>
            <div class="ball-list" id="ball-list"><div style="padding:8px;font-size:12px;color:var(--muted)">Memuat jadwal live Liga Inggris &amp; Liga 1 Indonesia...</div></div>
          </div>

          <div class="card koi-card" id="koi-pond-card">
            <div class="koi-head">
              <h4>Kolam Koi Interaktif</h4>
              <span class="koi-hint">Sentuh / klik air</span>
            </div>
            <div class="koi-pond-wrap" id="koi-pond-wrap">
              <svg class="koi-svg" id="koi-svg" viewBox="0 0 420 240" preserveAspectRatio="xMidYMid slice" aria-label="Kolam ikan koi interaktif">
                <defs>
                  <radialGradient id="pondWater" cx="35%" cy="30%" r="75%">
                    <stop offset="0%" stop-color="#eff6ff" stop-opacity="0.96"/>
                    <stop offset="55%" stop-color="#bae6fd" stop-opacity="0.78"/>
                    <stop offset="100%" stop-color="#7dd3fc" stop-opacity="0.72"/>
                  </radialGradient>
                </defs>
                <rect width="420" height="240" fill="url(#pondWater)"/>
                <g opacity="0.35">
                  <ellipse cx="64" cy="198" rx="18" ry="11" fill="#64748b"/>
                  <ellipse cx="88" cy="212" rx="12" ry="8" fill="#94a3b8"/>
                  <ellipse cx="355" cy="48" rx="16" ry="10" fill="#64748b"/>
                  <ellipse cx="378" cy="60" rx="10" ry="7" fill="#94a3b8"/>
                </g>
                <g opacity="0.82">
                  <path d="M58 58 a22 22 0 1 1 8 -14 l-8 14z" fill="#10b981"/>
                  <path d="M352 184 a26 26 0 1 1 -10 -15 l10 15z" fill="#059669"/>
                  <circle cx="338" cy="176" r="6" fill="#fbcfe8"/>
                  <circle cx="338" cy="176" r="2.5" fill="#f59e0b"/>
                </g>
                <g id="koi-ripples"></g>
                <g id="koi-fish-layer"></g>
              </svg>
            </div>
          </div>
        </div>
      </section>

      <!-- VIEW 2: JADWAL SAYA & TABEL SEMUA MEETING -->
      <section class="view-sec" id="view-mine">
        <div class="page-head">
          <div>
            <h2>Jadwal Meeting</h2>
            <p>Daftar reservasi ruang meeting atas nama Anda maupun seluruh karyawan dalam format tabel.</p>
          </div>
          <div style="display:flex;gap:8px;flex-wrap:wrap">
            <button type="button" class="btn btn-ghost" onclick="exportMeetingsCsv()">Export CSV</button>
            <button type="button" class="btn btn-primary" onclick="openBookingModal()">+ Booking Baru</button>
          </div>
        </div>
        <div class="toolbar">
          <div class="pill-tabs" role="tablist" aria-label="Cakupan jadwal meeting">
            <button type="button" class="ptab active" data-ms="mine" onclick="setMineScope('mine')">Jadwal Saya</button>
            <button type="button" class="ptab" data-ms="all" onclick="setMineScope('all')">Semua Jadwal Meeting</button>
          </div>
          <div class="tb-controls">
            <select id="mine-room" class="tb-select" onchange="renderMine()" aria-label="Filter ruangan">
              <option value="all">Semua Ruangan</option>
              <option value="besar">Ruang Meeting Besar</option>
              <option value="kecil">Ruang Meeting Kecil</option>
              <option value="virtual">Zoom Virtual</option>
            </select>
            <select id="mine-status" class="tb-select" onchange="renderMine()" aria-label="Filter status">
              <option value="active">Aktif (Confirmed)</option>
              <option value="all">Semua Status</option>
              <option value="cancelled">Dibatalkan</option>
            </select>
            <input type="text" id="mine-q" class="tb-search" placeholder="Cari pemesan, bagian, tujuan..." oninput="renderMine()" aria-label="Cari jadwal meeting">
          </div>
        </div>
        <div class="card">
          <div class="tbl-scroll">
            <table>
              <thead>
                <tr>
                  <th>Tanggal &amp; Jam</th>
                  <th>Pemesan &amp; Bagian</th>
                  <th>Ruangan</th>
                  <th>Tujuan Meeting</th>
                  <th>Status</th>
                  <th style="text-align:right">Aksi</th>
                </tr>
              </thead>
              <tbody id="mine-tbody"><tr><td colspan="6" class="empty-box">Memuat jadwal...</td></tr></tbody>
            </table>
          </div>
        </div>
      </section>

      <!-- VIEW 3: E-DOC DOKUMEN KELUAR -->
      <section class="view-sec" id="view-edoc-out">
        <div class="page-head">
          <div>
            <h2>Dokumen Keluar</h2>
            <p>Pengiriman surat &amp; dokumen via kurir internal atau ekspedisi, lengkap dengan cetak label kode General Service.</p>
          </div>
        </div>
        <div class="kpi-strip">
          <div class="kpi-card"><div class="kpi-k">Total Keluar</div><div class="kpi-v" id="k-out-tot">0</div></div>
          <div class="kpi-card"><div class="kpi-k">Kurir Internal (OB)</div><div class="kpi-v" id="k-out-ob">0</div></div>
          <div class="kpi-card"><div class="kpi-k">Ekspedisi</div><div class="kpi-v" id="k-out-exp">0</div></div>
          <div class="kpi-card"><div class="kpi-k">Selesai Terkirim</div><div class="kpi-v" id="k-out-done">0</div></div>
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
      </section>

      <!-- VIEW 4: E-DOC DOKUMEN MASUK -->
      <section class="view-sec" id="view-edoc-in">
        <div class="page-head">
          <div>
            <h2>Dokumen Masuk</h2>
            <p>Paket &amp; surat tiba di meja General Services. Pencatatan dan penyerahan dilakukan oleh Admin / Petugas GS.</p>
          </div>
        </div>
        <div class="kpi-strip" style="grid-template-columns:repeat(3,minmax(0,1fr))">
          <div class="kpi-card"><div class="kpi-k">Total Paket Masuk</div><div class="kpi-v" id="k-in-tot">0</div></div>
          <div class="kpi-card"><div class="kpi-k">Menunggu Diambil</div><div class="kpi-v" id="k-in-wait">0</div></div>
          <div class="kpi-card"><div class="kpi-k">Sudah Diserahkan</div><div class="kpi-v" id="k-in-done">0</div></div>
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

      <!-- VIEW 5: PENGGUNA & AKSES (ADMIN ONLY) -->
      <section class="view-sec" id="view-users">
        <div class="page-head">
          <div>
            <h2>Pengguna &amp; Akses Modul</h2>
            <p>Atur peran karyawan dan modul yang dibuka per pengguna.</p>
          </div>
          <input type="text" id="usr-q" aria-label="Cari pengguna" placeholder="Cari nama, NIK, atau bagian..." oninput="renderUsersTable()" style="height:36px;padding:0 12px;border:1px solid var(--border);border-radius:8px;min-width:230px;background:#fff">
        </div>
        <div class="card">
          <div class="tbl-scroll">
            <table>
              <thead>
                <tr>
                  <th>Nama &amp; NIK</th>
                  <th>Bagian</th>
                  <th>Peran</th>
                  <th>Modul Dibuka</th>
                  <th style="text-align:right">Aksi</th>
                </tr>
              </thead>
              <tbody id="users-tbody"><tr><td colspan="5" class="empty-box">Memuat pengguna...</td></tr></tbody>
            </table>
          </div>
        </div>
      </section>
    </div>
  </div>
</div>

<!-- ════════════════════ MODAL DETAIL BOOKING (POPOVER STYLE) ════════════════════ -->
<div class="modal-bg" id="bk-detail-modal" onclick="if(event.target===this)closeModal('bk-detail-modal')">
  <div class="modal-card" style="max-width:440px">
    <div class="modal-head">
      <h3 id="bkd-title">Detail Jadwal Meeting</h3>
      <button type="button" class="btn btn-ghost btn-icon" onclick="closeModal('bk-detail-modal')" aria-label="Tutup">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
      </button>
    </div>
    <div class="modal-body" id="bkd-body"></div>
    <div class="modal-foot" id="bkd-foot"></div>
  </div>
</div>

<!-- ════════════════════ MODAL BOOKING (1 LAYAR CEPAT) ════════════════════ -->
<div class="modal-bg" id="bk-modal" onclick="if(event.target===this)closeModal('bk-modal')">
  <div class="modal-card">
    <div class="modal-head">
      <h3 id="bk-modal-title">Booking Ruang Meeting</h3>
      <button type="button" class="btn btn-ghost btn-icon" onclick="closeModal('bk-modal')" aria-label="Tutup">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
      </button>
    </div>
    <form onsubmit="event.preventDefault(); submitBooking();">
      <div class="modal-body">
        <div id="bk-err" class="alert-err"></div>
        <input type="hidden" id="bk-reqno" value="">
        <div class="field">
          <label for="bk-room">Ruangan</label>
          <select id="bk-room">
            <option value="Ruang Meeting Besar">Ruang Meeting Besar (Kapasitas 10 orang)</option>
            <option value="Ruang Meeting Kecil">Ruang Meeting Kecil (Kapasitas 4 orang)</option>
            <option value="Ruang Virtual (Zoom)">Ruang Virtual (Zoom Meeting)</option>
          </select>
        </div>
        <div class="field">
          <label for="bk-date">Tanggal Meeting</label>
          <input type="date" id="bk-date" required oninput="updateDateHuman()">
          <div class="date-human" id="bk-date-human"></div>
        </div>
        <div class="grid-2">
          <div class="field">
            <label for="bk-start">Jam Mulai</label>
            <select id="bk-start"></select>
          </div>
          <div class="field">
            <label for="bk-end">Jam Selesai</label>
            <select id="bk-end"></select>
          </div>
        </div>
        <div class="field">
          <label for="bk-tujuan">Tujuan / Topik Meeting</label>
          <textarea id="bk-tujuan" required placeholder="Contoh: Rapat koordinasi operasional mingguan"></textarea>
        </div>
        <label class="cb-item" style="margin-top:4px">
          <input type="checkbox" id="bk-zoom">
          <span>Butuh fasilitas link Zoom tambahan</span>
        </label>
      </div>
      <div class="modal-foot">
        <button type="button" class="btn btn-ghost" onclick="closeModal('bk-modal')">Batal</button>
        <button type="submit" id="btn-bk-save" class="btn btn-primary">Simpan Booking</button>
      </div>
    </form>
  </div>
</div>

<!-- ════════════════════ MODAL GANTI PIN ════════════════════ -->
<div class="modal-bg" id="pin-modal" onclick="if(event.target===this)closeModal('pin-modal')">
  <div class="modal-card" style="max-width:400px">
    <div class="modal-head">
      <h3>Ganti PIN Akses</h3>
      <button type="button" class="btn btn-ghost btn-icon" onclick="closeModal('pin-modal')" aria-label="Tutup">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
      </button>
    </div>
    <form onsubmit="event.preventDefault(); submitChangePin();">
      <div class="modal-body">
        <div id="pin-err" class="alert-err"></div>
        <div class="field"><label for="pin-old">PIN Lama</label><input type="password" id="pin-old" inputmode="numeric" required placeholder="Masukkan PIN saat ini"></div>
        <div class="field"><label for="pin-new1">PIN Baru (min. 4 digit)</label><input type="password" id="pin-new1" inputmode="numeric" required placeholder="PIN baru (bukan 1234)"></div>
        <div class="field"><label for="pin-new2">Ulangi PIN Baru</label><input type="password" id="pin-new2" inputmode="numeric" required placeholder="Ketik ulang PIN baru"></div>
      </div>
      <div class="modal-foot">
        <button type="button" class="btn btn-ghost" onclick="closeModal('pin-modal')">Batal</button>
        <button type="submit" id="btn-pin-save" class="btn btn-primary">Simpan PIN</button>
      </div>
    </form>
  </div>
</div>

<!-- ════════════════════ MODAL EDIT USER & AKSES (ADMIN) ════════════════════ -->
<div class="modal-bg" id="usr-modal" onclick="if(event.target===this)closeModal('usr-modal')">
  <div class="modal-card" style="max-width:440px">
    <div class="modal-head">
      <h3>Atur Peran &amp; Akses Modul</h3>
      <button type="button" class="btn btn-ghost btn-icon" onclick="closeModal('usr-modal')" aria-label="Tutup">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
      </button>
    </div>
    <form onsubmit="event.preventDefault(); submitUserAccess();">
      <div class="modal-body">
        <input type="hidden" id="eu-nik"><input type="hidden" id="eu-email">
        <div class="field"><label for="eu-nama">Nama Karyawan</label><input type="text" id="eu-nama" readonly style="background:var(--bg)"></div>
        <div class="grid-2">
          <div class="field"><label for="eu-sec">Bagian</label><input type="text" id="eu-sec"></div>
          <div class="field">
            <label for="eu-role">Peran</label>
            <select id="eu-role" onchange="applyRolePreset(this.value)">
              <option value="user">Karyawan</option>
              <option value="gs">Petugas GS</option>
              <option value="admin">Admin GS</option>
            </select>
          </div>
        </div>
        <div class="field">
          <label>Modul yang Dibuka</label>
          <div class="cb-grid">
            <label class="cb-item"><input type="checkbox" class="eu-mod" value="calendar"> Ruang Meeting</label>
            <label class="cb-item"><input type="checkbox" class="eu-mod" value="edoc-out"> E-DOC Keluar</label>
            <label class="cb-item"><input type="checkbox" class="eu-mod" value="edoc-in"> E-DOC Masuk (GS)</label>
            <label class="cb-item"><input type="checkbox" class="eu-mod" value="users"> Kelola Pengguna</label>
          </div>
        </div>
      </div>
      <div class="modal-foot">
        <button type="button" class="btn btn-ghost" onclick="closeModal('usr-modal')">Batal</button>
        <button type="submit" id="btn-eu-save" class="btn btn-primary">Simpan Perubahan</button>
      </div>
    </form>
  </div>
</div>

<!-- ════════════════════ MODAL KIRIM DOKUMEN (E-DOC OUTBOUND) ════════════════════ -->
<div class="modal-bg" id="out-modal" onclick="if(event.target===this)closeModal('out-modal')">
  <div class="modal-card" style="max-width:540px">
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

<!-- ════════════════════ MODAL CATAT MASUK (E-DOC INBOUND) ════════════════════ -->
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
          <div class="field"><label for="i-loc">Lokasi Simpan di GS</label><input type="text" id="i-loc" placeholder="Rak Inbound / Meja GS"></div>
        </div>
      </div>
      <div class="modal-foot">
        <button type="button" class="btn btn-ghost" onclick="closeModal('in-modal')">Batal</button>
        <button type="submit" id="btn-in-save" class="btn btn-primary">Simpan Paket Masuk</button>
      </div>
    </form>
  </div>
</div>

<!-- ════════════════════ MODAL UPDATE RESI / STATUS (E-DOC GS) ════════════════════ -->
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
          <select id="st-val"><option>Diajukan</option><option>Diterima GS</option><option>Dalam Pengiriman</option><option>Terkirim</option><option>Dibatalkan</option></select>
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
  var DEFAULT_API_URL = './api/meeting.php';
  var _csrfToken = '';
  var MONTHS_ID = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
  var DAYS_ID = ['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu'];

  // Tanggal Merah / Hari Libur Nasional Indonesia (2025–2030)
  var HOLIDAYS_ID = {
    // 2025
    '2025-01-01':'Tahun Baru 2025','2025-01-27':'Isra Mikraj','2025-01-29':'Tahun Baru Imlek',
    '2025-03-29':'Hari Suci Nyepi','2025-03-31':'Idulfitri 1446 H','2025-04-01':'Idulfitri 1446 H',
    '2025-04-18':'Wafat Isa Almasih','2025-04-20':'Hari Paskah','2025-05-01':'Hari Buruh Internasional',
    '2025-05-12':'Hari Raya Waisak','2025-05-29':'Kenaikan Isa Almasih','2025-06-01':'Hari Lahir Pancasila',
    '2025-06-06':'Iduladha 1446 H','2025-06-27':'Tahun Baru Islam 1447 H','2025-08-17':'HUT Kemerdekaan RI',
    '2025-09-05':'Maulid Nabi Muhammad SAW','2025-12-25':'Hari Raya Natal',
    // 2026
    '2026-01-01':'Tahun Baru 2026','2026-01-16':'Isra Mikraj','2026-02-17':'Tahun Baru Imlek',
    '2026-03-19':'Hari Suci Nyepi','2026-03-20':'Idulfitri 1447 H','2026-03-21':'Idulfitri 1447 H',
    '2026-04-03':'Wafat Isa Almasih','2026-04-05':'Hari Paskah','2026-05-01':'Hari Buruh Internasional',
    '2026-05-14':'Kenaikan Isa Almasih','2026-05-27':'Iduladha 1447 H','2026-05-31':'Hari Raya Waisak',
    '2026-06-01':'Hari Lahir Pancasila','2026-06-16':'Tahun Baru Islam 1448 H','2026-08-17':'HUT Kemerdekaan RI',
    '2026-08-25':'Maulid Nabi Muhammad SAW','2026-12-25':'Hari Raya Natal',
    // 2027
    '2027-01-01':'Tahun Baru 2027','2027-01-05':'Isra Mikraj','2027-02-06':'Tahun Baru Imlek',
    '2027-03-08':'Hari Suci Nyepi','2027-03-10':'Idulfitri 1448 H','2027-03-11':'Idulfitri 1448 H',
    '2027-03-26':'Wafat Isa Almasih','2027-03-28':'Hari Paskah','2027-05-01':'Hari Buruh Internasional',
    '2027-05-06':'Kenaikan Isa Almasih','2027-05-17':'Iduladha 1448 H','2027-05-20':'Hari Raya Waisak',
    '2027-06-01':'Hari Lahir Pancasila','2027-06-06':'Tahun Baru Islam 1449 H','2027-08-15':'Maulid Nabi Muhammad SAW',
    '2027-08-17':'HUT Kemerdekaan RI','2027-12-25':'Hari Raya Natal',
    // 2028
    '2028-01-01':'Tahun Baru 2028','2028-01-26':'Tahun Baru Imlek','2028-02-27':'Idulfitri 1449 H',
    '2028-02-28':'Idulfitri 1449 H','2028-03-26':'Hari Suci Nyepi','2028-04-14':'Wafat Isa Almasih',
    '2028-04-16':'Hari Paskah','2028-05-01':'Hari Buruh Internasional','2028-05-05':'Iduladha 1449 H',
    '2028-05-09':'Hari Raya Waisak','2028-05-25':'Kenaikan Isa Almasih','2028-05-25':'Tahun Baru Islam 1450 H',
    '2028-06-01':'Hari Lahir Pancasila','2028-08-03':'Maulid Nabi Muhammad SAW','2028-08-17':'HUT Kemerdekaan RI',
    '2028-12-13':'Isra Mikraj','2028-12-25':'Hari Raya Natal',
    // 2029
    '2029-01-01':'Tahun Baru 2029','2029-02-13':'Tahun Baru Imlek','2029-02-15':'Idulfitri 1450 H',
    '2029-02-16':'Idulfitri 1450 H','2029-03-15':'Hari Suci Nyepi','2029-03-30':'Wafat Isa Almasih',
    '2029-04-01':'Hari Paskah','2029-04-24':'Iduladha 1450 H','2029-05-01':'Hari Buruh Internasional',
    '2029-05-10':'Kenaikan Isa Almasih','2029-05-14':'Tahun Baru Islam 1451 H','2029-05-27':'Hari Raya Waisak',
    '2029-06-01':'Hari Lahir Pancasila','2029-07-24':'Maulid Nabi Muhammad SAW','2029-08-17':'HUT Kemerdekaan RI',
    '2029-12-02':'Isra Mikraj','2029-12-25':'Hari Raya Natal',
    // 2030
    '2030-01-01':'Tahun Baru 2030','2030-02-03':'Tahun Baru Imlek','2030-02-04':'Idulfitri 1451 H',
    '2030-02-05':'Idulfitri 1451 H','2030-03-04':'Hari Suci Nyepi','2030-04-13':'Iduladha 1451 H',
    '2030-04-19':'Wafat Isa Almasih','2030-04-21':'Hari Paskah','2030-05-01':'Hari Buruh Internasional',
    '2030-05-03':'Tahun Baru Islam 1452 H','2030-05-17':'Hari Raya Waisak','2030-05-30':'Kenaikan Isa Almasih',
    '2030-06-01':'Hari Lahir Pancasila','2030-07-13':'Maulid Nabi Muhammad SAW','2030-08-17':'HUT Kemerdekaan RI',
    '2030-11-22':'Isra Mikraj','2030-12-25':'Hari Raya Natal'
  };
  var _ballMatches = [];
  var _ballFilter = 'all';

  var _session = null;
  var _users = [];
  var _bookings = [];
  var _today = new Date();
  var _curY = _today.getFullYear();
  var _curM = _today.getMonth();
  var _selDate = toYmd(_today);
  var _roomFilter = 'all';
  var _dayRoom = 'Ruang Meeting Besar';

  function toYmd(d) {
    return d.getFullYear() + '-' + String(d.getMonth() + 1).padStart(2, '0') + '-' + String(d.getDate()).padStart(2, '0');
  }
  function esc(s) {
    return String(s === undefined || s === null ? '' : s).replace(/[&<>"']/g, function (m) {
      return ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' })[m];
    });
  }
  function fmtDateId(ymd) {
    if (!ymd || ymd.length < 10) return ymd || '-';
    var p = ymd.split('-');
    var dt = new Date(+p[0], +p[1] - 1, +p[2]);
    var dn = DAYS_ID[(dt.getDay() + 6) % 7];
    return dn + ', ' + (+p[2]) + ' ' + MONTHS_ID[+p[1] - 1] + ' ' + p[0];
  }
  function toast(msg, type) {
    var el = document.getElementById('toast');
    el.textContent = msg;
    el.className = 'show ' + (type || '');
    clearTimeout(el._t);
    el._t = setTimeout(function () { el.className = ''; }, 3200);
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
      return j.data !== undefined ? j.data : j;
    });
  }

  // ── AUTH & COMBOBOX ──
  function loadUsersList() {
    try {
      var cached = JSON.parse(localStorage.getItem('pns_users_cache') || 'null');
      if (Array.isArray(cached) && cached.length) {
        _users = cached;
        filterUserCombo(document.getElementById('login-user').value || '');
      }
    } catch (e) {}
    api('getMasterOptions').then(function (d) {
      if (d && Array.isArray(d.users) && d.users.length) {
        _users = d.users;
        try { localStorage.setItem('pns_users_cache', JSON.stringify(d.users)); } catch (e) {}
        filterUserCombo(document.getElementById('login-user').value || '');
      }
    }).catch(function () {});
  }
  window.openUserCombo = function () {
    filterUserCombo(document.getElementById('login-user').value || '');
    document.getElementById('user-combo-menu').classList.add('open');
  };
  window.toggleUserCombo = function () {
    var m = document.getElementById('user-combo-menu');
    if (m.classList.contains('open')) m.classList.remove('open');
    else window.openUserCombo();
  };
  window.filterUserCombo = function (q) {
    var m = document.getElementById('user-combo-menu');
    var term = String(q || '').toLowerCase().trim();
    var list = _users.filter(function (u) {
      if (!term) return true;
      return String(u.nama || '').toLowerCase().indexOf(term) !== -1 ||
             String(u.nik || '').toLowerCase().indexOf(term) !== -1 ||
             String(u.section || '').toLowerCase().indexOf(term) !== -1;
    });
    if (!list.length) {
      m.innerHTML = '<div style="padding:10px 12px;font-size:12px;color:var(--muted)">Memuat daftar karyawan dari server...</div>';
      return;
    }
    m.innerHTML = list.slice(0, 40).map(function (u) {
      var rCls = u.isAdmin ? 'is-admin' : (u.isGs ? 'is-gs' : '');
      var rTxt = u.isAdmin ? 'Admin GS' : (u.isGs ? 'Petugas GS' : 'Karyawan');
      return '<button type="button" class="combo-item" onclick="pickUser(\'' + esc(u.nama) + '\')">'
        + '<div><div class="ci-name">' + esc(u.nama) + (u.nik ? ' <span style="color:var(--muted);font-weight:400">(' + esc(u.nik) + ')</span>' : '') + '</div>'
        + '<div class="ci-sec">' + esc(u.section || '-') + '</div></div>'
        + '<span class="role-tag ' + rCls + '">' + rTxt + '</span></button>';
    }).join('');
  };
  window.pickUser = function (nama) {
    document.getElementById('login-user').value = nama;
    document.getElementById('user-combo-menu').classList.remove('open');
    document.getElementById('login-pin').focus();
  };
  document.addEventListener('click', function (e) {
    if (!e.target.closest('.field')) {
      var m = document.getElementById('user-combo-menu');
      if (m) m.classList.remove('open');
    }
  });
  window.togglePinVis = function () {
    var i = document.getElementById('login-pin');
    i.type = (i.type === 'password') ? 'text' : 'password';
    i.focus();
  };

  window.doLogin = function () {
    var user = document.getElementById('login-user').value.trim();
    var pin = document.getElementById('login-pin').value.trim();
    var err = document.getElementById('login-err');
    var btn = document.getElementById('btn-login');
    err.classList.remove('show');
    if (!user || !pin) { err.textContent = 'Nama/NIK dan PIN wajib diisi.'; err.classList.add('show'); return; }
    btn.disabled = true; btn.textContent = 'Memverifikasi...';
    api('verifyPin', { email: user, pin: pin }).then(function (u) {
      _session = u;
      _csrfToken = u.csrfToken || _csrfToken;
      enterApp();
      toast('Selamat datang, ' + u.nama, 'ok');
    }).catch(function (e) {
      err.textContent = e.message || 'Login gagal.';
      err.classList.add('show');
      btn.disabled = false; btn.textContent = 'Masuk';
    });
  };

  var _idleTimer = null;
  var IDLE_LIMIT_MS = 30 * 60 * 1000; // 30 menit tidak aktif -> auto logout
  function resetIdleTimer() {
    if (!_session) return;
    clearTimeout(_idleTimer);
    _idleTimer = setTimeout(function () {
      if (_session) doLogout('Sesi berakhir otomatis karena tidak aktif selama 30 menit.');
    }, IDLE_LIMIT_MS);
  }
  ['mousemove', 'keydown', 'click', 'touchstart', 'scroll'].forEach(function (evt) {
    document.addEventListener(evt, resetIdleTimer, { passive: true });
  });

  window.doLogout = function (reasonMsg) {
    clearTimeout(_idleTimer);
    api('logout').catch(function () {});
    _session = null;
    _csrfToken = '';
    document.body.classList.remove('logged-in');
    document.getElementById('login-pin').value = '';
    var btn = document.getElementById('btn-login');
    btn.disabled = false; btn.textContent = 'Masuk';
    if (reasonMsg) {
      var err = document.getElementById('login-err');
      if (err) { err.textContent = reasonMsg; err.classList.add('show'); }
      toast(reasonMsg, 'err');
    }
  };

  var _activeView = 'calendar';
  var _docs = [];
  var _outFilter = 'all';
  var _inFilter = 'all';

  function isGs() { return !!(_session && (_session.isAdmin || _session.isGs || _session.role === 'admin' || _session.role === 'gs')); }
  function canAccessEdocOut() {
    if (!_session) return false;
    if (_session.isAdmin || _session.isGs) return true;
    return String(_session.allowed_modules || '').indexOf('edoc-out') !== -1;
  }
  function canAccessEdocIn() {
    if (!_session) return false;
    if (_session.isAdmin || _session.isGs) return true;
    return String(_session.allowed_modules || '').indexOf('edoc-in') !== -1;
  }

  function enterApp() {
    resetIdleTimer();
    document.body.classList.add('logged-in');
    document.getElementById('u-av').textContent = (_session.nama || 'U').charAt(0).toUpperCase();
    document.getElementById('u-name').textContent = _session.nama || '-';
    document.getElementById('u-sec').textContent = (_session.section || '-') + (_session.isAdmin ? ' · Admin' : (_session.isGs ? ' · GS' : ''));
    var hasOut = canAccessEdocOut(), hasIn = canAccessEdocIn();
    document.getElementById('edoc-nav-grp').style.display = (hasOut || hasIn) ? 'block' : 'none';
    document.getElementById('nav-edoc-out').style.display = hasOut ? 'flex' : 'none';
    document.getElementById('nav-edoc-in').style.display = hasIn ? 'flex' : 'none';
    document.getElementById('admin-nav-grp').style.display = _session.isAdmin ? 'block' : 'none';

    var rolePill = document.getElementById('side-role-pill');
    rolePill.textContent = _session.isAdmin ? 'Admin GS' : (_session.isGs ? 'Petugas GS' : 'Karyawan');
    rolePill.className = 'role-tag ' + (_session.isAdmin ? 'is-admin' : (_session.isGs ? 'is-gs' : ''));
    var modNames = ['Ruang Meeting'];
    if (hasOut || hasIn) modNames.push('E-DOC');
    if (_session.isAdmin) modNames.push('Admin');
    document.getElementById('side-mod-list').textContent = modNames.join(' · ');

    var hView = (location.hash || '').replace('#', '');
    var initV = hView || window.INIT_VIEW || (window.IS_ADMIN_PORTAL && _session.isAdmin ? 'users' : 'calendar');
    if (initV === 'edoc-out' && !hasOut) initV = 'calendar';
    if (initV === 'edoc-in' && !hasIn) initV = 'calendar';
    switchView(initV);
    loadBookings(false);
    if (hasOut || hasIn) loadDocs(false);
    if (_session.isAdmin) loadAdminUsers();
    if (_session.isDefaultPin) setTimeout(openPinModal, 500);
  }

  // ── NAVIGATION ──
  window.toggleSide = function (open) {
    document.getElementById('sidebar').classList.toggle('open', !!open);
    document.getElementById('side-backdrop').classList.toggle('open', !!open);
  };
  window.switchView = function (v) {
    if (v === 'users' && !(_session && _session.isAdmin)) return;
    if (v === 'edoc-out' && !canAccessEdocOut()) return;
    if (v === 'edoc-in' && !canAccessEdocIn()) return;
    _activeView = v;
    document.querySelectorAll('.view-sec').forEach(function (s) { s.classList.toggle('active', s.id === 'view-' + v); });
    document.querySelectorAll('.nav-acc-head').forEach(function (h) { h.classList.remove('active'); });
    if (v === 'calendar' || v === 'mine') {
      var hm = document.getElementById('acch-meeting'); if (hm) hm.classList.add('active');
      var am = document.getElementById('acc-meeting'); if (am) am.classList.add('open');
    } else if (v === 'edoc-out' || v === 'edoc-in') {
      var he = document.getElementById('acch-edoc'); if (he) he.classList.add('active');
      var ae = document.getElementById('acc-edoc'); if (ae) ae.classList.add('open');
    } else if (v === 'users') {
      var ha = document.getElementById('acch-admin'); if (ha) ha.classList.add('active');
      var aa = document.getElementById('acc-admin'); if (aa) aa.classList.add('open');
    }
    document.querySelectorAll('.nav-sub[data-v]').forEach(function (b) {
      var bv = b.getAttribute('data-v');
      var brf = b.getAttribute('data-rf');
      var bms = b.getAttribute('data-ms-nav');
      if (v === 'calendar' && bv === 'calendar') b.classList.toggle('active', brf === _roomFilter);
      else if (v === 'mine' && bv === 'mine') b.classList.toggle('active', bms === _mineScope);
      else b.classList.toggle('active', bv === v);
    });
    var titles = { calendar: 'Kalender Meeting', mine: _mineScope === 'mine' ? 'My Book' : 'Jadwal Meeting', 'edoc-out': 'E-DOC · Dokumen Keluar', 'edoc-in': 'E-DOC · Dokumen Masuk', users: 'Pengguna & Akses Modul' };
    document.getElementById('tb-title').textContent = titles[v] || 'General Support Portal';

    var topBtn = document.getElementById('btn-top-primary');
    var topLbl = document.getElementById('btn-top-lbl');
    if (v === 'edoc-out') { topBtn.style.display = 'inline-flex'; topLbl.textContent = 'Kirim Dokumen'; }
    else if (v === 'edoc-in') { topBtn.style.display = isGs() ? 'inline-flex' : 'none'; topLbl.textContent = 'Catat Masuk'; }
    else { topBtn.style.display = 'inline-flex'; topLbl.textContent = 'Booking'; }

    toggleSide(false);
    if (v === 'mine') renderMine();
    if (v === 'users') loadAdminUsers();
    if (v === 'edoc-out') { if (!_docs.length) loadDocs(false); else renderOutbound(); }
    if (v === 'edoc-in') { if (!_docs.length) loadDocs(false); else renderInbound(); }
  };
  window.refreshActiveView = function () {
    if (_activeView === 'edoc-out' || _activeView === 'edoc-in') loadDocs(true);
    else if (_activeView === 'users') loadAdminUsers();
    else loadBookings(true);
  };
  window.onTopPrimaryClick = function () {
    if (_activeView === 'edoc-out') document.getElementById('out-modal').classList.add('open');
    else if (_activeView === 'edoc-in') {
      if (!isGs()) { toast('Hanya Admin / Petugas GS yang dapat mencatat paket masuk.', 'err'); return; }
      document.getElementById('in-modal').classList.add('open');
    } else openBookingModal();
  };

  // ── BOOKINGS & CALENDAR ──
  window.loadBookings = function (showNotice) {
    if (!_session) return;
    if (showNotice) toast('Memuat jadwal terbaru dari server...');
    api('getDashboard', { userId: _session.id, email: _session.email, nama: _session.nama }).then(function (d) {
      var raw = (d && d.recentRows) || [];
      _bookings = raw.map(function (b) {
        var s = b.start_at || b.start || b.startDate || '';
        var e = b.end_at || b.end || '';
        return Object.assign({}, b, {
          start: s,
          startDate: s.substring(0, 10),
          end: e,
          room: b.room_name || b.room || 'Ruang Meeting Besar',
          person: b.user_name || b.person || '-',
          reqNum: b.request_no || b.reqNum || ''
        });
      });
      renderCalendar();
      renderDaySlots();
      renderGanttWeek();
      renderMine();
      updateKpis();
      if (showNotice) toast('Jadwal diperbarui (' + _bookings.length + ' data).', 'ok');
    }).catch(function (e) { toast(e.message, 'err'); });
  };

  function roomTypeKey(rName) {
    if (/besar/i.test(rName)) return 'besar';
    if (/kecil/i.test(rName)) return 'kecil';
    if (/virtual|zoom/i.test(rName)) return 'virtual';
    return 'besar';
  }

  var _calMode = 'month';
  window.setCalMode = function (mode) {
    _calMode = mode === 'gantt' ? 'gantt' : 'month';
    document.querySelectorAll('.fpill[data-cm]').forEach(function (b) { b.classList.toggle('active', b.getAttribute('data-cm') === _calMode); });
    var gw = document.getElementById('gantt-wrap');
    var cl = document.getElementById('cal-layout');
    if (gw) gw.classList.toggle('show', _calMode === 'gantt');
    if (cl) cl.style.display = _calMode === 'gantt' ? 'none' : '';
    if (_calMode === 'gantt') renderGanttWeek();
    else renderCalendar();
  };
  window.shiftPeriod = function (delta) {
    if (_calMode === 'gantt') {
      var parts = (_selDate || toYmd(new Date())).split('-');
      var dt = new Date(Number(parts[0]), Number(parts[1]) - 1, Number(parts[2]) + delta * 7);
      _curY = dt.getFullYear(); _curM = dt.getMonth(); _selDate = toYmd(dt);
      renderGanttWeek(); renderCalendar(); renderDaySlots(); updateKpis();
      return;
    }
    shiftMonth(delta);
  };
  window.shiftMonth = function (delta) {
    _curM += delta;
    if (_curM < 0) { _curM = 11; _curY--; }
    if (_curM > 11) { _curM = 0; _curY++; }
    renderCalendar();
    updateKpis();
  };
  window.goToday = function () {
    var n = new Date();
    _curY = n.getFullYear(); _curM = n.getMonth(); _selDate = toYmd(n);
    renderCalendar(); renderDaySlots(); renderGanttWeek(); updateKpis();
  };
  window.toggleAcc = function (id) {
    var el = document.getElementById(id);
    if (el) el.classList.toggle('open');
  };
  window.openRoomCategory = function (rf) {
    _roomFilter = rf || 'all';
    if (_activeView !== 'calendar') switchView('calendar');
    setRoomFilter(_roomFilter);
    toggleSide(false);
  };
  window.openMeetingTable = function (scope) {
    _mineScope = scope === 'mine' ? 'mine' : 'all';
    document.querySelectorAll('.ptab[data-ms]').forEach(function (el) {
      el.classList.toggle('active', el.getAttribute('data-ms') === _mineScope);
    });
    switchView('mine');
  };
  window.openQuickSearch = function () {
    openMeetingTable('all');
    setTimeout(function () {
      var inp = document.getElementById('mine-q');
      if (inp) inp.focus();
    }, 60);
  };
  window.setRoomFilter = function (rf) {
    _roomFilter = rf;
    document.querySelectorAll('.fpill[data-rf]').forEach(function (b) { b.classList.toggle('active', b.getAttribute('data-rf') === rf); });
    document.querySelectorAll('.nav-sub[data-v="calendar"]').forEach(function (b) {
      b.classList.toggle('active', _activeView === 'calendar' && b.getAttribute('data-rf') === rf);
    });
    if (rf === 'besar') setDayRoom('Ruang Meeting Besar');
    else if (rf === 'kecil') setDayRoom('Ruang Meeting Kecil');
    else if (rf === 'virtual') setDayRoom('Ruang Virtual (Zoom)');
    renderCalendar();
    renderGanttWeek();
  };
  window.setBallFilter = function (bf) {
    _ballFilter = bf;
    document.querySelectorAll('.fpill[data-bf]').forEach(function (b) { b.classList.toggle('active', b.getAttribute('data-bf') === bf); });
    renderBallList();
  };
  window.setDayRoom = function (rName) {
    _dayRoom = rName;
    document.querySelectorAll('.rtab').forEach(function (b) { b.classList.toggle('active', b.getAttribute('data-rt') === rName); });
    renderDaySlots();
    updateKpis();
  };
  window.selectDay = function (ymd) {
    _selDate = ymd;
    renderCalendar();
    renderDaySlots();
    updateKpis();
  };

  function animNum(el, target) {
    if (!el) return;
    var to = parseInt(target, 10) || 0;
    var from = parseInt(el.textContent, 10);
    if (isNaN(from) || from === to) { el.textContent = to; return; }
    var start = performance.now(), dur = 360;
    function step(now) {
      var p = Math.min(1, (now - start) / dur);
      var eased = 1 - Math.pow(1 - p, 3);
      el.textContent = Math.round(from + (to - from) * eased);
      if (p < 1) requestAnimationFrame(step); else el.textContent = to;
    }
    requestAnimationFrame(step);
  }

  function updateKpis() {
    var todayStr = toYmd(new Date());
    var prefix = _curY + '-' + String(_curM + 1).padStart(2, '0') + '-';
    var monthCnt = 0, todayCnt = 0, mineCnt = 0;
    var catCnt = { besar: 0, kecil: 0, virtual: 0 };
    var myName = _session ? String(_session.nama || '').toLowerCase() : '';
    var busyMap = { besar: {}, kecil: {}, virtual: {} };
    _bookings.forEach(function (b) {
      if (String(b.status || '').toLowerCase() === 'cancelled') return;
      var ds = String(b.startDate || '').substring(0, 10);
      var rkAll = roomTypeKey(b.room);
      if (ds.indexOf(prefix) === 0) {
        monthCnt++;
        if (catCnt[rkAll] !== undefined) catCnt[rkAll]++;
      }
      if (ds === todayStr) todayCnt++;
      if (myName && String(b.person || '').toLowerCase().indexOf(myName) !== -1) mineCnt++;
      if (ds === _selDate) {
        var rk = rkAll;
        var s = parseInt(String(b.start || '').substring(11, 13), 10);
        var e = parseInt(String(b.end || '').substring(11, 13), 10);
        if (isNaN(e) || e <= s) e = s + 1;
        for (var h = s; h < e; h++) busyMap[rk][h] = true;
      }
    });
    var freeTotal = 0;
    ['besar', 'kecil', 'virtual'].forEach(function (rk) {
      for (var h2 = 8; h2 <= 17; h2++) if (!busyMap[rk][h2]) freeTotal++;
    });
    animNum(document.getElementById('kpi-month'), monthCnt);
    animNum(document.getElementById('kpi-today'), todayCnt);
    var fEl = document.getElementById('kpi-free'); if (fEl) fEl.textContent = freeTotal + ' / 30';
    var pctFree = Math.round((freeTotal / 30) * 100);
    var bar = document.getElementById('kpi-free-bar');
    if (bar) {
      bar.style.width = pctFree + '%';
      bar.style.background = pctFree >= 50 ? '#10b981' : (pctFree >= 25 ? '#f59e0b' : '#ef4444');
    }
    animNum(document.getElementById('kpi-mine'), mineCnt);
    var nb = document.getElementById('nb-mine');
    if (nb) { nb.textContent = mineCnt; nb.style.display = mineCnt > 0 ? 'inline-block' : 'none'; }
    ['besar', 'kecil', 'virtual'].forEach(function (rk) {
      var elC = document.getElementById('nb-' + rk);
      if (elC) elC.textContent = catCnt[rk];
    });
  }

  function renderCalendar() {
    var firstDow = (new Date(_curY, _curM, 1).getDay() + 6) % 7;
    var daysInM = new Date(_curY, _curM + 1, 0).getDate();
    var todayStr = toYmd(new Date());
    var prefix = _curY + '-' + String(_curM + 1).padStart(2, '0') + '-';

    var byDate = {};
    var monthTotal = 0;
    _bookings.forEach(function (b) {
      if (String(b.status || '').toLowerCase() === 'cancelled') return;
      var ds = String(b.startDate || b.start || '').substring(0, 10);
      if (ds.indexOf(prefix) !== 0) return;
      var rk = roomTypeKey(b.room);
      if (_roomFilter !== 'all' && !(_roomFilter === 'virtual' ? rk === 'virtual' : (rk === _roomFilter || rk === 'virtual'))) return;
      if (!byDate[ds]) byDate[ds] = [];
      byDate[ds].push(b);
      monthTotal++;
    });

    document.getElementById('cal-month-lbl').textContent = MONTHS_ID[_curM] + ' ' + _curY;
    document.getElementById('cal-count-lbl').textContent = daysInM + ' hari · ' + monthTotal + ' booking aktif';

    var html = '';
    for (var i = 0; i < firstDow; i++) html += '<div class="cal-day is-empty"></div>';
    for (var d = 1; d <= daysInM; d++) {
      var ds = prefix + String(d).padStart(2, '0');
      var dow = (firstDow + d - 1) % 7;
      var isWkd = (dow === 5 || dow === 6);
      var hol = HOLIDAYS_ID[ds] || '';
      var cls = 'cal-day' + (isWkd ? ' is-wkd' : '') + (hol ? ' is-holiday' : '') + (ds === todayStr ? ' is-today' : '') + (ds === _selDate ? ' is-sel' : '');
      var items = (byDate[ds] || []).sort(function (a, b) { return String(a.start || '').localeCompare(String(b.start || '')); });
      var dayBalls = _ballMatches.filter(function (m) { return m.ymd === ds; });
      html += '<button type="button" class="' + cls + '" onclick="selectDay(\'' + ds + '\')"' + (hol ? ' title="' + esc(hol) + '"' : '') + '>';
      html += '<span class="day-num">' + d + '</span>';
      if (hol) html += '<span class="chip chip-hol">' + esc(hol) + '</span>';
      items.slice(0, hol ? 1 : 2).forEach(function (it) {
        var rk = roomTypeKey(it.room);
        var clsC = rk === 'besar' ? 'chip-b' : (rk === 'kecil' ? 'chip-k' : 'chip-v');
        var hh = String(it.start || '').substring(11, 16);
        var nm = String(it.person || it.section || 'Meeting').split(' ')[0];
        html += '<span class="chip ' + clsC + '"><span class="chip-dot"></span><span>' + esc(hh + ' ' + nm) + '</span></span>';
      });
      if (!hol && dayBalls.length) {
        var bm = dayBalls[0];
        html += '<span class="chip chip-ball' + (bm.state === 'in' ? ' is-live' : '') + '">' + esc((bm.state === 'in' ? 'LIVE ' : bm.time + ' ') + bm.short) + '</span>';
      }
      var shownCnt = hol ? 1 : (dayBalls.length ? 1 : 2);
      if (items.length > shownCnt) html += '<span class="chip-more">+' + (items.length - shownCnt) + ' lagi</span>';
      html += '</button>';
    }
    var trail = (firstDow + daysInM) % 7;
    if (trail) for (var t = 0; t < 7 - trail; t++) html += '<div class="cal-day is-empty"></div>';
    document.getElementById('cal-grid').innerHTML = html;
  }

  function renderDaySlots() {
    document.getElementById('day-title').textContent = fmtDateId(_selDate);
    var hol = HOLIDAYS_ID[_selDate] || '';
    var hb = document.getElementById('day-hol-banner');
    if (hb) {
      if (hol) {
        hb.textContent = 'Tanggal Merah: ' + hol;
        hb.classList.add('show');
      } else {
        hb.classList.remove('show');
      }
    }
    var db = document.getElementById('day-ball-strip');
    if (db) {
      var dBalls = _ballMatches.filter(function (m) { return m.ymd === _selDate; });
      if (dBalls.length) {
        db.innerHTML = dBalls.slice(0, 3).map(function (m) {
          var badge = m.state === 'in'
            ? '<span class="ball-vs live">LIVE</span>'
            : '<span class="ball-vs">' + esc(m.time + ' WIB') + '</span>';
          return '<div class="day-ball-item">'
            + '<span class="day-ball-teams">'
            + (m.homeLogo ? '<img class="ball-logo" style="width:16px;height:16px" src="' + esc(m.homeLogo) + '" alt="">' : '')
            + '<span>' + esc(m.homeName) + ' vs ' + esc(m.awayName) + '</span>'
            + (m.awayLogo ? '<img class="ball-logo" style="width:16px;height:16px" src="' + esc(m.awayLogo) + '" alt="">' : '')
            + '</span>'
            + badge
            + '</div>';
        }).join('');
        db.classList.add('show');
      } else {
        db.classList.remove('show');
      }
    }
    function roomVisibleInFilter(rk) {
      if (_roomFilter === 'all') return true;
      if (_roomFilter === 'virtual') return rk === 'virtual';
      return rk === _roomFilter || rk === 'virtual';
    }
    var allRooms = [
      { key: 'besar', name: 'Ruang Meeting Besar', label: 'Besar' },
      { key: 'kecil', name: 'Ruang Meeting Kecil', label: 'Kecil' },
      { key: 'virtual', name: 'Ruang Meeting Virtual', label: 'Zoom' }
    ];
    var rooms = allRooms.filter(function (rm) { return roomVisibleInFilter(rm.key); });
    var headEl = document.querySelector('.room-cols-head');
    if (headEl) headEl.style.gridTemplateColumns = '44px repeat(' + rooms.length + ', minmax(0, 1fr))';
    document.querySelectorAll('.rch-cell[data-rc]').forEach(function (el) {
      var rk = el.getAttribute('data-rc');
      var vis = roomVisibleInFilter(rk);
      el.style.display = vis ? '' : 'none';
      el.classList.toggle('active', _roomFilter === 'all' || _roomFilter === rk);
    });
    var dayItems = _bookings.filter(function (b) {
      return String(b.status || '').toLowerCase() !== 'cancelled' &&
             String(b.startDate || b.start || '').substring(0, 10) === _selDate &&
             roomVisibleInFilter(roomTypeKey(b.room));
    });
    document.getElementById('day-sub').textContent = dayItems.length + ' jadwal aktif di ' + rooms.length + ' ruangan · klik slot kosong untuk pesan';

    var html = '<div class="slot-grid-3" style="grid-template-columns:44px repeat(' + rooms.length + ', minmax(0, 1fr))">';
    for (var h = 8; h <= 17; h++) {
      var rowIdx = h - 7;
      html += '<div class="slot-time" style="grid-column:1;grid-row:' + rowIdx + '">' + String(h).padStart(2, '0') + ':00</div>';
    }
    rooms.forEach(function (rm, rIdx) {
      var colIdx = rIdx + 2;
      var rmItems = dayItems.filter(function (b) { return roomTypeKey(b.room) === rm.key; });
      var occupiedRows = {};
      rmItems.forEach(function (hit) {
        var s = parseInt(String(hit.start || '').substring(11, 13), 10);
        var e = parseInt(String(hit.end || '').substring(11, 13), 10);
        var em = parseInt(String(hit.end || '').substring(14, 16), 10);
        if (em > 0) e++;
        if (isNaN(s) || s < 8) s = 8;
        if (isNaN(e) || e <= s) e = s + 1;
        if (e > 18) e = 18;
        if (s >= 18) return;
        for (var rr = s; rr < e; rr++) occupiedRows[rr] = true;
        var rStart = s - 7, rEnd = e - 7;
        var myN = _session ? String(_session.nama || '').toLowerCase() : '';
        var canEdit = _session && (_session.isAdmin || hit.isMine || Number(hit.user_id) === Number(_session.id) || (myN && String(hit.person || '').toLowerCase().indexOf(myN) !== -1));
        var spanTime = String(hit.start || '').substring(11, 16) + '–' + String(hit.end || '').substring(11, 16);
        var nowChk = new Date();
        var curMin = nowChk.getHours() * 60 + nowChk.getMinutes();
        var sMin = parseInt(String(hit.start || '').substring(11, 13), 10) * 60 + (parseInt(String(hit.start || '').substring(14, 16), 10) || 0);
        var eMin = parseInt(String(hit.end || '').substring(11, 13), 10) * 60 + (parseInt(String(hit.end || '').substring(14, 16), 10) || 0);
        var isNow = _selDate === toYmd(nowChk) && curMin >= sMin && curMin < eMin;
        var zTag = hit.pakaiZoom && rm.key !== 'virtual' ? '<span class="zoom-chip">Zoom</span>' : '';
        html += '<div class="slot-busy b-' + rm.key + (isNow ? ' is-now' : '') + '" style="grid-column:' + colIdx + ';grid-row:' + rStart + ' / ' + rEnd + '" onclick="openBookingDetail(\'' + esc(hit.reqNum) + '\')" title="' + esc((hit.tujuan || '') + ' · ' + (hit.person || '') + ' (' + spanTime + ')') + '">'
          + '<div><div class="sb-time">' + esc(spanTime) + (isNow ? ' · LIVE' : '') + zTag + '</div>'
          + '<div class="sb-title">' + esc(hit.tujuan || hit.person || 'Terisi') + '</div>'
          + '<div class="sb-meta">' + esc((hit.person || '-').split(' ')[0]) + (hit.section ? ' · ' + esc(hit.section) : '') + '</div></div>'
          + (canEdit ? '<div class="sb-act"><button type="button" class="mini-btn" style="padding:2px 7px;font-size:10.5px" onclick="event.stopPropagation();openRescheduleModal(\'' + esc(hit.reqNum) + '\')">Ubah</button><button type="button" class="mini-btn del" style="padding:2px 7px;font-size:10.5px" onclick="event.stopPropagation();cancelBk(\'' + esc(hit.reqNum) + '\',\'' + esc(hit.id) + '\')">Batal</button></div>' : '')
          + '</div>';
      });
      for (var h2 = 8; h2 <= 17; h2++) {
        if (occupiedRows[h2]) continue;
        var hh2 = String(h2).padStart(2, '0') + ':00';
        var nextHh2 = String(h2 + 1).padStart(2, '0') + ':00';
        html += '<button type="button" class="slot-free" style="grid-column:' + colIdx + ';grid-row:' + (h2 - 7) + '" onclick="openBookingModal(\'' + _selDate + '\',\'' + hh2 + '\',\'' + nextHh2 + '\',\'' + rm.name + '\')">+ Pesan</button>';
      }
    });
    var nowD = new Date();
    if (_selDate === toYmd(nowD)) {
      var minsFrom8 = (nowD.getHours() - 8) * 60 + nowD.getMinutes();
      if (minsFrom8 >= 0 && minsFrom8 <= 600) {
        var pct = (minsFrom8 / 600) * 100;
        html += '<div class="now-line" style="top:' + pct.toFixed(2) + '%"></div>';
      }
    }
    html += '</div>';
    document.getElementById('slot-list').innerHTML = html;
  }

  function renderGanttWeek() {
    var board = document.getElementById('gantt-board');
    if (!board) return;
    var parts = (_selDate || toYmd(new Date())).split('-');
    var base = new Date(Number(parts[0]), Number(parts[1]) - 1, Number(parts[2]));
    var dow0 = (base.getDay() + 6) % 7;
    var mon = new Date(base.getFullYear(), base.getMonth(), base.getDate() - dow0);
    var days = [];
    var dowLbls = ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'];
    for (var i = 0; i < 7; i++) {
      var dObj = new Date(mon.getFullYear(), mon.getMonth(), mon.getDate() + i);
      days.push({ ymd: toYmd(dObj), num: dObj.getDate(), dow: dowLbls[i], m: dObj.getMonth(), y: dObj.getFullYear() });
    }
    var todayStr = toYmd(new Date());
    var nowD = new Date();
    var curMin = nowD.getHours() * 60 + nowD.getMinutes();

    if (_calMode === 'gantt') {
      document.getElementById('cal-month-lbl').textContent = days[0].num + ' – ' + days[6].num + ' ' + MONTHS_ID[days[6].m] + ' ' + days[6].y;
    }

    var weekCount = 0;
    var head = '<div class="gantt-head"><div class="gantt-hcell">WIB</div>';
    days.forEach(function (dy) {
      var hol = HOLIDAYS_ID[dy.ymd] || '';
      var cls = 'gantt-hcell' + (dy.ymd === todayStr ? ' is-today' : '') + (hol ? ' is-hol' : '');
      head += '<div class="' + cls + '"' + (hol ? ' title="' + esc(hol) + '"' : '') + '>'
        + '<div class="gantt-dow">' + dy.dow + '</div>'
        + '<div class="gantt-dnum">' + dy.num + '</div>'
        + (hol ? '<div style="font-size:9.5px;color:var(--red);white-space:nowrap;overflow:hidden;text-overflow:ellipsis">' + esc(hol) + '</div>' : '')
        + '</div>';
    });
    head += '</div>';

    var body = '<div class="gantt-body"><div class="gantt-times">';
    for (var h = 8; h <= 17; h++) body += '<div class="gantt-tcell">' + String(h).padStart(2, '0') + ':00</div>';
    body += '</div>';

    days.forEach(function (dy) {
      var items = _bookings.filter(function (b) {
        if (String(b.status || '').toLowerCase() === 'cancelled') return false;
        if (String(b.startDate || b.start || '').substring(0, 10) !== dy.ymd) return false;
        var rkG = roomTypeKey(b.room);
        if (_roomFilter !== 'all' && !(_roomFilter === 'virtual' ? rkG === 'virtual' : (rkG === _roomFilter || rkG === 'virtual'))) return false;
        return true;
      }).sort(function (a, b) { return String(a.start || '').localeCompare(String(b.start || '')); });
      weekCount += items.length;

      body += '<div class="gantt-col' + (dy.ymd === todayStr ? ' is-today' : '') + '">';
      for (var h2 = 8; h2 <= 17; h2++) {
        var hh2 = String(h2).padStart(2, '0') + ':00';
        var nx2 = String(h2 + 1).padStart(2, '0') + ':00';
        body += '<div class="gantt-hslot" onclick="openBookingModal(\'' + dy.ymd + '\',\'' + hh2 + '\',\'' + nx2 + '\')"></div>';
      }

      // Split overlapping bookings side-by-side cleanly
      var lanes = [];
      items.forEach(function (b) {
        var sM = parseInt(String(b.start || '').substring(11, 13), 10) * 60 + (parseInt(String(b.start || '').substring(14, 16), 10) || 0);
        var eM = parseInt(String(b.end || '').substring(11, 13), 10) * 60 + (parseInt(String(b.end || '').substring(14, 16), 10) || 0);
        if (isNaN(sM) || sM < 480) sM = 480;
        if (isNaN(eM) || eM <= sM) eM = sM + 60;
        if (eM > 1080) eM = 1080;
        var laneIdx = 0;
        while (lanes[laneIdx] && lanes[laneIdx] > sM) laneIdx++;
        lanes[laneIdx] = eM;
        b._sM = sM; b._eM = eM; b._lane = laneIdx;
      });
      var totalLanes = Math.max(1, lanes.length);

      items.forEach(function (b) {
        var rk = roomTypeKey(b.room);
        var topPct = ((b._sM - 480) / 600) * 100;
        var hPct = Math.max(7.5, ((b._eM - b._sM) / 600) * 100);
        var wPct = 100 / totalLanes;
        var lPct = b._lane * wPct;
        var isNow = dy.ymd === todayStr && curMin >= b._sM && curMin < b._eM;
        var jam = String(b.start || '').substring(11, 16) + '–' + String(b.end || '').substring(11, 16);
        body += '<div class="gantt-ev g-' + rk + (isNow ? ' is-now' : '') + '" style="top:' + topPct.toFixed(2) + '%;height:calc(' + hPct.toFixed(2) + '% - 3px);left:calc(' + lPct.toFixed(2) + '% + 3px);width:calc(' + wPct.toFixed(2) + '% - 6px)" onclick="event.stopPropagation();openBookingDetail(\'' + esc(b.reqNum) + '\')" title="' + esc((b.tujuan || '') + ' · ' + (b.room || '') + ' (' + jam + ')') + '">'
          + '<div class="gantt-ev-t">' + esc(b.tujuan || b.person || 'Meeting') + '</div>'
          + '<div class="gantt-ev-m">' + esc(jam + ' · ' + (b.person || '-').split(' ')[0]) + (b.pakaiZoom && rk !== 'virtual' ? ' · Zoom' : '') + '</div>'
          + '</div>';
      });

      if (dy.ymd === todayStr && curMin >= 480 && curMin <= 1080) {
        var nowPct = ((curMin - 480) / 600) * 100;
        body += '<div class="now-line" style="left:0;right:0;top:' + nowPct.toFixed(2) + '%"></div>';
      }
      body += '</div>';
    });
    body += '</div>';
    board.innerHTML = head + body;
    if (_calMode === 'gantt') {
      document.getElementById('cal-count-lbl').textContent = '7 hari · ' + weekCount + ' jadwal minggu ini';
    }
  }

  window.openBookingDetail = function (reqNum) {
    var b = _bookings.find(function (x) { return String(x.reqNum) === String(reqNum); });
    if (!b) return;
    var myN = _session ? String(_session.nama || '').toLowerCase() : '';
    var isMgr = _session && (_session.isAdmin || _session.is_admin || _session.isGs || _session.role === 'gs');
    var canEdit = _session && (isMgr || b.isMine || Number(b.user_id) === Number(_session.id) || (myN && String(b.person || '').toLowerCase().indexOf(myN) !== -1));
    var tgl = fmtDateId(String(b.startDate || b.start || '').substring(0, 10));
    var jam = String(b.start || '').substring(11, 16) + ' – ' + String(b.end || '').substring(11, 16) + ' WIB';
    document.getElementById('bkd-title').textContent = b.tujuan || 'Detail Meeting';
    document.getElementById('bkd-body').innerHTML =
      '<div class="bk-det-row"><div class="bk-det-lbl">No. Request</div><div class="bk-det-val"><span class="code-pill">' + esc(b.reqNum || '-') + '</span></div></div>'
      + '<div class="bk-det-row"><div class="bk-det-lbl">Tanggal &amp; Jam</div><div class="bk-det-val">' + esc(tgl) + ' · ' + esc(jam) + '</div></div>'
      + '<div class="bk-det-row"><div class="bk-det-lbl">Ruangan</div><div class="bk-det-val">' + esc(b.room || '-') + '</div></div>'
      + '<div class="bk-det-row"><div class="bk-det-lbl">Pemesan</div><div class="bk-det-val">' + esc(b.person || '-') + (b.section ? ' (' + esc(b.section) + ')' : '') + '</div></div>'
      + '<div class="bk-det-row"><div class="bk-det-lbl">Zoom Tambahan</div><div class="bk-det-val">' + (b.pakaiZoom ? 'Ya, diperlukan' : 'Tidak') + '</div></div>';
    document.getElementById('bkd-foot').innerHTML = canEdit
      ? '<button type="button" class="btn btn-danger" onclick="closeModal(\'bk-detail-modal\');cancelBk(\'' + esc(b.reqNum) + '\',\'' + esc(b.id) + '\')">Batalkan</button><button type="button" class="btn btn-primary" onclick="closeModal(\'bk-detail-modal\');openRescheduleModal(\'' + esc(b.reqNum) + '\')">Ubah / Reschedule</button>'
      : '<button type="button" class="btn btn-ghost" onclick="closeModal(\'bk-detail-modal\')">Tutup</button>';
    document.getElementById('bk-detail-modal').classList.add('open');
  };

  window.exportMeetingsCsv = function () {
    var rows = [['No Request', 'Tanggal', 'Jam Mulai', 'Jam Selesai', 'Pemesan', 'Bagian', 'Ruangan', 'Tujuan', 'Status']];
    _bookings.forEach(function (b) {
      rows.push([
        b.reqNum || '', String(b.startDate || b.start || '').substring(0, 10),
        String(b.start || '').substring(11, 16), String(b.end || '').substring(11, 16),
        b.person || '', b.section || '', b.room || '', b.tujuan || '', b.status || 'Confirmed'
      ]);
    });
    var csv = rows.map(function (r) {
      return r.map(function (c) { return '"' + String(c).replace(/"/g, '""') + '"'; }).join(',');
    }).join('\r\n');
    var blob = new Blob(['\ufeff' + csv], { type: 'text/csv;charset=utf-8;' });
    var a = document.createElement('a');
    a.href = URL.createObjectURL(blob);
    a.download = 'jadwal-meeting-pns-' + toYmd(new Date()) + '.csv';
    a.click();
  };

  document.addEventListener('keydown', function (e) {
    if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k' && _session) {
      e.preventDefault();
      switchView('mine');
      setMineScope('all');
      setTimeout(function () {
        var inp = document.getElementById('mine-q');
        if (inp) inp.focus();
      }, 60);
    }
  });

  var _mineScope = 'mine';
  window.setMineScope = function (sc) {
    _mineScope = sc || 'mine';
    document.querySelectorAll('.ptab[data-ms]').forEach(function (el) {
      el.classList.toggle('active', el.getAttribute('data-ms') === _mineScope);
    });
    if (_activeView === 'mine') {
      document.querySelectorAll('.nav-sub[data-v="mine"]').forEach(function (el) {
        el.classList.toggle('active', el.getAttribute('data-ms-nav') === _mineScope);
      });
      var tbT = document.getElementById('tb-title');
      if (tbT) tbT.textContent = _mineScope === 'mine' ? 'My Book' : 'Jadwal Meeting';
    }
    renderMine();
  };
  function renderMine() {
    var tb = document.getElementById('mine-tbody');
    if (!_session || !tb) return;
    var myName = String(_session.nama || '').toLowerCase();
    var q = (document.getElementById('mine-q') ? document.getElementById('mine-q').value : '').trim().toLowerCase();
    var rf = document.getElementById('mine-room') ? document.getElementById('mine-room').value : 'all';
    var sf = document.getElementById('mine-status') ? document.getElementById('mine-status').value : 'active';
    var isMgr = !!(_session.isAdmin || _session.is_admin || _session.isGs || _session.role === 'gs');

    var list = _bookings.filter(function (b) {
      var isOwn = b.isMine || (myName && String(b.person || '').toLowerCase().indexOf(myName) !== -1);
      if (_mineScope === 'mine' && !isOwn) return false;
      var isC = String(b.status || '').toLowerCase() === 'cancelled';
      if (sf === 'active' && isC) return false;
      if (sf === 'cancelled' && !isC) return false;
      if (rf !== 'all' && roomTypeKey(b.room) !== rf) return false;
      if (q) {
        var hay = (String(b.person || '') + ' ' + String(b.section || '') + ' ' + String(b.tujuan || '') + ' ' + String(b.room || '') + ' ' + String(b.reqNum || '')).toLowerCase();
        if (hay.indexOf(q) === -1) return false;
      }
      return true;
    }).sort(function (a, b) { return String(b.start || '').localeCompare(String(a.start || '')); }).slice(0, 150);

    if (!list.length) {
      var emptyMsg = _mineScope === 'mine' ? 'Belum ada jadwal meeting atas nama Anda untuk filter ini.' : 'Belum ada jadwal meeting yang sesuai filter.';
      tb.innerHTML = '<tr><td colspan="6" class="empty-box">' + emptyMsg + '</td></tr>';
      return;
    }
    tb.innerHTML = list.map(function (b) {
      var isC = String(b.status || '').toLowerCase() === 'cancelled';
      var isOwn = b.isMine || (myName && String(b.person || '').toLowerCase().indexOf(myName) !== -1);
      var canAct = !isC && (isOwn || isMgr);
      var tgl = fmtDateId(String(b.startDate || b.start || '').substring(0, 10));
      var jam = String(b.start || '').substring(11, 16) + '–' + String(b.end || '').substring(11, 16);
      var rk = roomTypeKey(b.room);
      var rCls = rk === 'besar' ? 'st-info' : (rk === 'kecil' ? 'st-wait' : 'st-ok');
      return '<tr>'
        + '<td><div style="font-weight:500;color:var(--ink)">' + esc(tgl) + '</div><div style="font-size:12px;color:var(--muted)">' + esc(jam) + '</div></td>'
        + '<td><div style="font-weight:500;color:var(--ink)">' + esc(b.person || '-') + '</div><div class="sub-txt">' + esc(b.section || '-') + '</div></td>'
        + '<td><span class="st-pill ' + rCls + '">' + esc(b.room || '-') + '</span></td>'
        + '<td><div style="color:var(--ink)">' + esc(b.tujuan || '-') + '</div><div class="sub-txt">' + esc(b.reqNum || '') + '</div></td>'
        + '<td><span class="pill ' + (isC ? 'pill-cancel' : 'pill-ok') + '">' + esc(b.status || 'Confirmed') + '</span></td>'
        + '<td style="text-align:right;white-space:nowrap">' + (canAct ? '<button type="button" class="mini-btn" style="margin-right:6px" onclick="openRescheduleModal(\'' + esc(b.reqNum) + '\')">Ubah</button><button type="button" class="mini-btn del" onclick="cancelBk(\'' + esc(b.reqNum) + '\',\'' + esc(b.id) + '\')">Batalkan</button>' : '<span style="color:var(--muted);font-size:12px">-</span>') + '</td>'
        + '</tr>';
    }).join('');
  }

  // ── BOOKING MODAL ──
  function fillTimeSelects() {
    var sHtml = '', eHtml = '';
    for (var h = 8; h <= 17; h++) sHtml += '<option value="' + String(h).padStart(2, '0') + ':00">' + String(h).padStart(2, '0') + ':00</option>';
    for (var h2 = 9; h2 <= 18; h2++) eHtml += '<option value="' + String(h2).padStart(2, '0') + ':00">' + String(h2).padStart(2, '0') + ':00</option>';
    document.getElementById('bk-start').innerHTML = sHtml;
    document.getElementById('bk-end').innerHTML = eHtml;
  }
  window.updateDateHuman = function () {
    document.getElementById('bk-date-human').textContent = fmtDateId(document.getElementById('bk-date').value);
  };
  window.openBookingModal = function (ymd, startH, endH, room) {
    document.getElementById('bk-err').classList.remove('show');
    document.getElementById('bk-modal-title').textContent = 'Booking Ruang Meeting';
    document.getElementById('bk-reqno').value = '';
    var rPick = room || _dayRoom || 'Ruang Meeting Besar';
    if (/virtual|zoom/i.test(rPick)) rPick = 'Ruang Meeting Virtual';
    document.getElementById('bk-room').value = rPick;
    document.getElementById('bk-date').value = ymd || _selDate || toYmd(new Date());
    document.getElementById('bk-start').value = startH || '09:00';
    document.getElementById('bk-end').value = endH || '10:00';
    document.getElementById('bk-tujuan').value = '';
    document.getElementById('bk-zoom').checked = false;
    document.getElementById('btn-bk-save').textContent = 'Simpan Booking';
    updateDateHuman();
    document.getElementById('bk-modal').classList.add('open');
    document.getElementById('bk-tujuan').focus();
  };
  window.openRescheduleModal = function (reqNo) {
    var b = _bookings.find(function (x) { return String(x.reqNum) === String(reqNo); });
    if (!b) return;
    document.getElementById('bk-err').classList.remove('show');
    document.getElementById('bk-modal-title').textContent = 'Reschedule / Ubah Jadwal';
    document.getElementById('bk-reqno').value = b.reqNum;
    var rPick = b.room || 'Ruang Meeting Besar';
    if (/virtual|zoom/i.test(rPick)) rPick = 'Ruang Meeting Virtual';
    else if (/kecil/i.test(rPick)) rPick = 'Ruang Meeting Kecil';
    else rPick = 'Ruang Meeting Besar';
    document.getElementById('bk-room').value = rPick;
    document.getElementById('bk-date').value = String(b.startDate || b.start || '').substring(0, 10);
    var sh = String(b.start || '').substring(11, 13) + ':00';
    var eh = String(b.end || '').substring(11, 13) + ':00';
    document.getElementById('bk-start').value = document.querySelector('#bk-start option[value="' + sh + '"]') ? sh : '09:00';
    document.getElementById('bk-end').value = document.querySelector('#bk-end option[value="' + eh + '"]') ? eh : '10:00';
    document.getElementById('bk-tujuan').value = b.tujuan || '';
    document.getElementById('bk-zoom').checked = !!(b.pakai_zoom || /virtual|zoom/i.test(b.room || ''));
    document.getElementById('btn-bk-save').textContent = 'Simpan Perubahan';
    updateDateHuman();
    document.getElementById('bk-modal').classList.add('open');
  };
  window.closeModal = function (id) { document.getElementById(id).classList.remove('open'); };

  window.submitBooking = function () {
    var reqNo = document.getElementById('bk-reqno').value.trim();
    var room = document.getElementById('bk-room').value;
    var dt = document.getElementById('bk-date').value;
    var sh = document.getElementById('bk-start').value;
    var eh = document.getElementById('bk-end').value;
    var tujuan = document.getElementById('bk-tujuan').value.trim();
    var zoom = document.getElementById('bk-zoom').checked;
    var err = document.getElementById('bk-err');
    var btn = document.getElementById('btn-bk-save');
    err.classList.remove('show');
    if (!dt || !tujuan) { err.textContent = 'Tanggal dan tujuan meeting wajib diisi.'; err.classList.add('show'); return; }
    if (eh <= sh) { err.textContent = 'Jam selesai harus lebih besar dari jam mulai.'; err.classList.add('show'); return; }
    var isEdit = reqNo !== '';
    btn.disabled = true; btn.textContent = 'Menyimpan...';
    api(isEdit ? 'rescheduleBooking' : 'submitBooking', {
      request_no: reqNo,
      room_name: room,
      date: dt,
      start_time: sh,
      end_time: eh,
      tujuan: tujuan,
      pakai_zoom: zoom ? 1 : 0
    }).then(function () {
      btn.disabled = false; btn.textContent = isEdit ? 'Simpan Perubahan' : 'Simpan Booking';
      closeModal('bk-modal');
      _selDate = dt;
      _dayRoom = room;
      toast(isEdit ? 'Jadwal meeting berhasil diubah.' : 'Booking ruang meeting berhasil disimpan.', 'ok');
      loadBookings(false);
    }).catch(function (e) {
      err.textContent = e.message || 'Gagal menyimpan booking.';
      err.classList.add('show');
      btn.disabled = false; btn.textContent = isEdit ? 'Simpan Perubahan' : 'Simpan Booking';
    });
  };

  window.cancelBk = function (reqNo, id) {
    if (!confirm('Batalkan jadwal booking ini?')) return;
    api('cancelBooking', { reqNo: reqNo, id: id, cancelledByName: _session.nama, isAdmin: _session.isAdmin }).then(function () {
      toast('Booking berhasil dibatalkan.', 'ok');
      loadBookings(false);
    }).catch(function (e) { toast(e.message, 'err'); });
  };

  // ── CHANGE PIN ──
  window.openPinModal = function () {
    document.getElementById('pin-err').classList.remove('show');
    document.getElementById('pin-old').value = _session && _session.isDefaultPin ? '1234' : '';
    document.getElementById('pin-new1').value = '';
    document.getElementById('pin-new2').value = '';
    document.getElementById('pin-modal').classList.add('open');
  };
  window.submitChangePin = function () {
    var op = document.getElementById('pin-old').value.trim();
    var n1 = document.getElementById('pin-new1').value.trim();
    var n2 = document.getElementById('pin-new2').value.trim();
    var err = document.getElementById('pin-err'), btn = document.getElementById('btn-pin-save');
    err.classList.remove('show');
    if (n1.length < 4 || n1 === '1234') { err.textContent = 'PIN baru minimal 4 digit dan bukan 1234.'; err.classList.add('show'); return; }
    if (n1 !== n2) { err.textContent = 'Konfirmasi PIN baru tidak cocok.'; err.classList.add('show'); return; }
    btn.disabled = true; btn.textContent = 'Menyimpan...';
    api('changePin', { id: _session.id, nik: _session.nik, email: _session.email, nama: _session.nama, oldPin: op, newPin: n1 }).then(function () {
      _session.isDefaultPin = false;
      try { localStorage.setItem('pns_session', JSON.stringify(_session)); } catch (e) {}
      btn.disabled = false; btn.textContent = 'Simpan PIN';
      closeModal('pin-modal');
      toast('PIN berhasil diperbarui.', 'ok');
    }).catch(function (e) {
      err.textContent = e.message; err.classList.add('show');
      btn.disabled = false; btn.textContent = 'Simpan PIN';
    });
  };

  // ── ADMIN USERS & MODULE ACCESS ──
  var _adminUsers = [];
  window.loadAdminUsers = function () {
    api('getAdminUsers').then(function (d) {
      _adminUsers = Array.isArray(d) ? d : ((d && d.active) || []);
      renderUsersTable();
    }).catch(function () {});
  };
  window.renderUsersTable = function () {
    var tb = document.getElementById('users-tbody');
    var q = (document.getElementById('usr-q').value || '').toLowerCase().trim();
    var rows = _adminUsers.filter(function (u) {
      if (!q) return true;
      return String(u.nama || '').toLowerCase().indexOf(q) !== -1 ||
             String(u.nik || '').toLowerCase().indexOf(q) !== -1 ||
             String(u.section || '').toLowerCase().indexOf(q) !== -1;
    });
    if (!rows.length) { tb.innerHTML = '<tr><td colspan="5" class="empty-box">Tidak ada pengguna ditemukan.</td></tr>'; return; }
    tb.innerHTML = rows.map(function (u, idx) {
      var isAdm = !!(u.isAdmin || u.is_admin);
      var isGs = isAdm || !!(u.isGs || u.role === 'gs');
      var rCls = isAdm ? 'is-admin' : (isGs ? 'is-gs' : '');
      var rTxt = isAdm ? 'Admin GS' : (isGs ? 'Petugas GS' : 'Karyawan');
      var mods = u.allowed_modules ? String(u.allowed_modules) : (isAdm ? 'calendar,edoc-out,edoc-in,users' : (isGs ? 'calendar,edoc-out,edoc-in' : 'calendar'));
      var mLabels = { calendar: 'Meeting', 'edoc-out': 'E-DOC Keluar', 'edoc-in': 'E-DOC Masuk', users: 'Admin' };
      var mHtml = mods.split(',').filter(Boolean).map(function (m) {
        return mLabels[m.trim()] ? '<span class="pill" style="margin-right:4px">' + mLabels[m.trim()] + '</span>' : '';
      }).join('') || '<span class="pill">Meeting</span>';
      var isSelf = _session && Number(_session.id) === Number(u.id);
      return '<tr>'
        + '<td><div style="font-weight:500;color:var(--ink)">' + esc(u.nama) + '</div><div style="font-size:12px;color:var(--muted)">' + esc(u.nik || u.email || '-') + '</div></td>'
        + '<td>' + esc(u.section || '-') + '</td>'
        + '<td><span class="role-tag ' + rCls + '">' + rTxt + '</span></td>'
        + '<td>' + mHtml + '</td>'
        + '<td style="text-align:right;white-space:nowrap"><button type="button" class="mini-btn" onclick="openEditUser(' + idx + ')">Atur Akses</button>' + (isSelf ? '' : ' <button type="button" class="mini-btn del" onclick="deleteAdminUser(' + Number(u.id) + ',\'' + esc(u.nama) + '\')">Hapus</button>') + '</td>'
        + '</tr>';
    }).join('');
  };
  window.deleteAdminUser = function (id, nama) {
    if (!confirm('Hapus pengguna "' + nama + '" dari sistem? Riwayat booking lama tetap tersimpan.')) return;
    api('deleteUser', { id: id }).then(function (res) {
      toast((res && res.message) || 'Pengguna dihapus.', 'ok');
      loadAdminUsers();
      loadUsersList();
    }).catch(function (e) { toast(e.message, 'err'); });
  };
  window.openEditUser = function (idx) {
    var u = _adminUsers[idx];
    if (!u) return;
    document.getElementById('eu-nik').value = u.nik || '';
    document.getElementById('eu-email').value = u.email || '';
    document.getElementById('eu-nama').value = u.nama || '';
    document.getElementById('eu-sec').value = u.section || '';
    var role = (u.isAdmin || u.is_admin) ? 'admin' : ((u.isGs || u.role === 'gs') ? 'gs' : 'user');
    document.getElementById('eu-role').value = role;
    var mods = (u.allowed_modules ? String(u.allowed_modules) : (role === 'admin' ? 'calendar,edoc-out,edoc-in,users' : (role === 'gs' ? 'calendar,edoc-out,edoc-in' : 'calendar'))).split(',');
    document.querySelectorAll('.eu-mod').forEach(function (cb) { cb.checked = mods.indexOf(cb.value) !== -1; });
    document.getElementById('usr-modal').classList.add('open');
  };
  window.applyRolePreset = function (role) {
    var p = role === 'admin' ? ['calendar','edoc-out','edoc-in','users'] : (role === 'gs' ? ['calendar','edoc-out','edoc-in'] : ['calendar']);
    document.querySelectorAll('.eu-mod').forEach(function (cb) { cb.checked = p.indexOf(cb.value) !== -1; });
  };
  window.submitUserAccess = function () {
    var role = document.getElementById('eu-role').value;
    var mods = [];
    document.querySelectorAll('.eu-mod:checked').forEach(function (cb) { mods.push(cb.value); });
    var btn = document.getElementById('btn-eu-save');
    btn.disabled = true; btn.textContent = 'Menyimpan...';
    api('saveUser', {
      nik: document.getElementById('eu-nik').value,
      email: document.getElementById('eu-email').value,
      nama: document.getElementById('eu-nama').value,
      section: document.getElementById('eu-sec').value,
      is_admin: role === 'admin' ? 1 : 0,
      role: role,
      allowed_modules: mods.join(',')
    }).then(function () {
      btn.disabled = false; btn.textContent = 'Simpan Perubahan';
      closeModal('usr-modal');
      toast('Akses pengguna berhasil diperbarui.', 'ok');
      loadAdminUsers();
    }).catch(function (e) {
      toast(e.message, 'err');
      btn.disabled = false; btn.textContent = 'Simpan Perubahan';
    });
  };

  // ── MODUL E-DOC TERPADU (OUTBOUND, INBOUND & PRINT LABEL GS) ──
  function apiEdoc(action, extra) {
    var payload = Object.assign({}, extra || {}, { action: action });
    var headers = { 'Content-Type': 'application/json' };
    if (_csrfToken) headers['X-CSRF-Token'] = _csrfToken;
    return fetch('./api/edoc.php', {
      method: 'POST', credentials: 'same-origin', headers: headers, body: JSON.stringify(payload)
    }).then(function (r) { return r.json(); }).then(function (j) {
      if (!j || j.ok === false) throw new Error((j && j.error) || 'Gagal menghubungi API E-DOC.');
      return j.rows !== undefined ? j.rows : (j.data !== undefined ? j.data : j);
    });
  }
  window.loadDocs = function (notify) {
    if (!_session) return;
    if (notify) toast('Memuat data E-DOC dari server...');
    apiEdoc('getEdocList', { userId: _session.id, isAdmin: isGs(), scope: isGs() ? 'all' : 'my' }).then(function (rows) {
      _docs = Array.isArray(rows) ? rows : ((rows && rows.rows) || []);
      renderOutbound();
      renderInbound();
      if (notify) toast('Data E-DOC diperbarui (' + _docs.length + ' data).', 'ok');
    }).catch(function (e) { if (notify) toast(e.message, 'err'); });
  };
  window.setOutFilter = function (sf) {
    _outFilter = sf;
    document.querySelectorAll('#view-edoc-out .ptab').forEach(function (b) { b.classList.toggle('active', b.getAttribute('data-sf') === sf); });
    renderOutbound();
  };
  window.setInFilter = function (f) {
    _inFilter = f;
    document.querySelectorAll('#view-edoc-in .ptab').forEach(function (b) { b.classList.toggle('active', b.getAttribute('data-if') === f); });
    renderInbound();
  };
  function buildGsCode(r) {
    var no = String(r.doc_no || '').trim();
    if (/^GS-/i.test(no)) return no;
    if (no) return 'GS-' + no;
    return (r.delivery_type === 'OB / Messenger GS' ? 'GS-EDOC-OB-' : 'GS-EDOC-') + String(r.id || '0').padStart(4, '0');
  }
  window.renderOutbound = function () {
    var allOut = _docs.filter(function (r) { return r.direction !== 'inbound' && String(r.doc_no || '').indexOf('IN-') === -1; });
    if (!isGs() && _session) {
      var nm = String(_session.nama || '').toLowerCase();
      allOut = allOut.filter(function (r) { return String(r.sender_name || '').toLowerCase().indexOf(nm) !== -1 || Number(r.user_id) === Number(_session.id); });
    }
    var obCnt = allOut.filter(function (r) { return r.delivery_type === 'OB / Messenger GS'; }).length;
    var doneCnt = allOut.filter(function (r) { return /terkirim/i.test(r.status || ''); }).length;
    document.getElementById('k-out-tot').textContent = allOut.length;
    document.getElementById('k-out-ob').textContent = obCnt;
    document.getElementById('k-out-exp').textContent = allOut.length - obCnt;
    document.getElementById('k-out-done').textContent = doneCnt;
    var ch = document.getElementById('f-chan').value;
    var q = (document.getElementById('f-q').value || '').toLowerCase().trim();
    var list = allOut.filter(function (r) {
      if (_outFilter === 'need_resi') {
        if (r.delivery_type === 'OB / Messenger GS' || r.tracking_no || /terkirim|batal/i.test(r.status || '')) return false;
      } else if (_outFilter !== 'all' && String(r.status || '').toLowerCase() !== _outFilter.toLowerCase()) return false;
      if (ch !== 'all' && r.delivery_type !== ch) return false;
      if (q && (buildGsCode(r) + ' ' + r.doc_title + ' ' + r.sender_name + ' ' + r.recipient_name + ' ' + r.recipient_company + ' ' + r.tracking_no).toLowerCase().indexOf(q) === -1) return false;
      return true;
    });
    var tb = document.getElementById('out-tbody');
    if (!list.length) { tb.innerHTML = '<tr><td colspan="8" class="empty-box">Belum ada dokumen keluar pada filter ini.</td></tr>'; return; }
    var gs = isGs();
    tb.innerHTML = list.map(function (r) {
      var st = r.status || 'Diajukan';
      var stCls = /terkirim/i.test(st) ? 'st-ok' : (/pengiriman|diterima/i.test(st) ? 'st-info' : 'st-wait');
      var resiHtml = r.tracking_no ? '<div class="sub-txt">Resi: <strong style="color:var(--ink)">' + esc(r.tracking_no) + '</strong></div>' : (r.delivery_type === 'OB / Messenger GS' ? '<div class="sub-txt">' + esc(r.courier_name || 'Menunggu OB') + '</div>' : '<div class="sub-txt" style="color:var(--amber)">Belum ada resi</div>');
      return '<tr>'
        + '<td style="text-align:center"><input type="checkbox" class="doc-cb" value="' + esc(r.id) + '" aria-label="Pilih dokumen ' + esc(buildGsCode(r)) + '" onchange="updateBulk()"></td>'
        + '<td><span class="code-pill">' + esc(buildGsCode(r)) + '</span><div class="sub-txt">' + esc(String(r.created_at || '').substring(0, 10)) + '</div></td>'
        + '<td><div style="font-weight:500;color:var(--ink)">' + esc(r.doc_title || '-') + '</div><div class="sub-txt">' + esc(r.doc_type || 'Dokumen') + ' · ' + esc(r.urgency || 'Biasa') + '</div></td>'
        + '<td><div style="font-weight:500;color:var(--ink)">' + esc(r.sender_name || '-') + '</div><div class="sub-txt">' + esc(r.section || '-') + '</div></td>'
        + '<td><div style="font-weight:500;color:var(--ink)">' + esc(r.recipient_name || '-') + '</div><div class="sub-txt">' + esc(r.recipient_company || r.destination_city || r.recipient_address || '-') + '</div></td>'
        + '<td><div style="font-weight:500;color:var(--ink)">' + esc(r.delivery_type === 'OB / Messenger GS' ? 'Kurir OB' : (r.courier_type || 'Ekspedisi')) + '</div>' + resiHtml + '</td>'
        + '<td><span class="st-pill ' + stCls + '">' + esc(st) + '</span></td>'
        + '<td><div class="act-row"><button type="button" class="mini-btn" onclick="printLabelById(\'' + esc(r.id) + '\')">Print Label</button>' + (gs ? '<button type="button" class="mini-btn" onclick="openStatusModal(\'' + esc(r.id) + '\')">Update</button>' : '') + '</div></td></tr>';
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
        + '<td><div style="font-weight:500;color:var(--ink)">' + esc(r.doc_title || '-') + '</div><div class="sub-txt">' + esc(r.tracking_no ? ('Resi: ' + r.tracking_no) : (r.storage_loc || '-')) + '</div></td>'
        + '<td>' + esc(r.sender_name || r.courier_type || '-') + '</td>'
        + '<td><div style="font-weight:500;color:var(--ink)">' + esc(r.recipient_name || '-') + '</div>' + (r.received_by ? '<div class="sub-txt">Diterima: ' + esc(r.received_by) + '</div>' : '') + '</td>'
        + '<td><span class="st-pill ' + (isDone ? 'st-ok' : 'st-wait') + '">' + esc(isDone ? 'Sudah Diserahkan' : 'Menunggu di GS') + '</span></td>'
        + '<td style="text-align:right">' + (gs && !isDone ? '<button type="button" class="mini-btn" onclick="doHandover(\'' + esc(r.id) + '\',\'' + esc(r.recipient_name || '') + '\')">Serahkan</button>' : '<span class="sub-txt">-</span>') + '</td></tr>';
    }).join('');
  };
  window.toggleAllCb = function (ck) { document.querySelectorAll('.doc-cb').forEach(function (c) { c.checked = ck; }); updateBulk(); };
  window.updateBulk = function () {
    var n = document.querySelectorAll('.doc-cb:checked').length;
    document.getElementById('bulk-cnt').textContent = n;
    document.getElementById('bulk-bar').classList.toggle('show', n > 0);
  };
  window.submitOutbound = function () {
    var btn = document.getElementById('btn-out-save');
    btn.disabled = true; btn.textContent = 'Menyimpan...';
    var payload = {
      doc_title: document.getElementById('o-title').value.trim(), doc_type: document.getElementById('o-type').value,
      urgency: document.getElementById('o-urg').value, recipient_name: document.getElementById('o-rec').value.trim(),
      recipient_company: document.getElementById('o-comp').value.trim(), recipient_address: document.getElementById('o-addr').value.trim(),
      destination_city: document.getElementById('o-city').value.trim(), recipient_phone: document.getElementById('o-phone').value.trim(),
      delivery_type: document.getElementById('o-deliv').value, courier_type: document.getElementById('o-cour').value
    };
    apiEdoc('submitEdoc', payload).then(function (saved) {
      btn.disabled = false; btn.textContent = 'Simpan & Siapkan Label';
      closeModal('out-modal'); toast('Dokumen keluar berhasil dicatat.', 'ok'); loadDocs(false);
      if (saved && (saved.doc_no || saved.id)) printLabels([Object.assign({}, payload, { sender_name: _session.nama, section: _session.section }, saved)]);
    }).catch(function (e) { toast(e.message, 'err'); btn.disabled = false; btn.textContent = 'Simpan & Siapkan Label'; });
  };
  window.submitInbound = function () {
    if (!isGs()) return;
    var btn = document.getElementById('btn-in-save');
    btn.disabled = true; btn.textContent = 'Menyimpan...';
    apiEdoc('submitEdocInbound', {
      recipient_name: document.getElementById('i-rec').value.trim(), sender_name: document.getElementById('i-from').value.trim(),
      doc_title: document.getElementById('i-title').value.trim(), tracking_no: document.getElementById('i-resi').value.trim(),
      storage_loc: document.getElementById('i-loc').value.trim()
    }).then(function () {
      btn.disabled = false; btn.textContent = 'Simpan Paket Masuk';
      closeModal('in-modal'); toast('Paket masuk tercatat.', 'ok'); loadDocs(false);
    }).catch(function (e) { toast(e.message, 'err'); btn.disabled = false; btn.textContent = 'Simpan Paket Masuk'; });
  };
  window.doHandover = function (id, defRec) {
    if (!isGs()) return;
    var rec = prompt('Nama penerima yang mengambil dokumen:', defRec || '');
    if (!rec) return;
    apiEdoc('submitEdocHandover', { id: id, received_by: rec.trim() }).then(function () {
      toast('Dokumen ditandai sudah diserahkan.', 'ok'); loadDocs(false);
    }).catch(function (e) { toast(e.message, 'err'); });
  };
  window.openStatusModal = function (id) {
    var doc = _docs.find(function (r) { return String(r.id) === String(id); });
    if (!doc) return;
    document.getElementById('st-id').value = doc.id;
    document.getElementById('st-val').value = doc.status || 'Diterima GS';
    document.getElementById('st-resi').value = doc.tracking_no || '';
    document.getElementById('st-ob').value = doc.courier_name || '';
    document.getElementById('st-note').value = doc.notes || '';
    document.getElementById('st-modal').classList.add('open');
  };
  window.submitStatusUpdate = function () {
    var btn = document.getElementById('btn-st-save');
    btn.disabled = true; btn.textContent = 'Menyimpan...';
    apiEdoc('updateEdocStatus', {
      id: document.getElementById('st-id').value, status: document.getElementById('st-val').value,
      tracking_no: document.getElementById('st-resi').value.trim(), courier_name: document.getElementById('st-ob').value.trim(),
      notes: document.getElementById('st-note').value.trim()
    }).then(function () {
      btn.disabled = false; btn.textContent = 'Simpan Status';
      closeModal('st-modal'); toast('Status & resi diperbarui.', 'ok'); loadDocs(false);
    }).catch(function (e) { toast(e.message, 'err'); btn.disabled = false; btn.textContent = 'Simpan Status'; });
  };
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
      return '<div class="sheet"><div class="head"><div><div class="co">PT PRATAMA NUSANTARA SAKTI</div><div class="dp">GENERAL SERVICES · LABEL PENGIRIMAN RESMI</div></div>'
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
        + '<div class="sign"><div><span>Petugas GS</span><div class="ln"></div></div><div><span>Kurir / Ekspedisi</span><div class="ln"></div></div><div><span>Penerima</span><div class="ln"></div></div></div></div>';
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
  window.printLabelById = function (id) { var doc = _docs.find(function (r) { return String(r.id) === String(id); }); if (doc) printLabels([doc]); };
  window.printSelected = function () {
    var ids = []; document.querySelectorAll('.doc-cb:checked').forEach(function (c) { ids.push(String(c.value)); });
    var sel = _docs.filter(function (r) { return ids.indexOf(String(r.id)) !== -1; });
    if (sel.length) printLabels(sel);
  };

  // ── JADWAL SEPAK BOLA LIVE SAJA (TANPA SKOR AKHIR · LIGA INGGRIS & LIGA 1 ID) ──
  function renderBallList() {
    var box = document.getElementById('ball-list');
    if (!box) return;
    var list = _ballMatches.filter(function (m) { return _ballFilter === 'all' || m.league === _ballFilter; });
    if (!list.length) {
      box.innerHTML = '<div style="padding:8px;font-size:12px;color:var(--muted)">Belum ada jadwal pertandingan mendatang untuk filter ini (sumber live EPL &amp; Liga 1).</div>';
      return;
    }
    box.innerHTML = list.slice(0, 14).map(function (m) {
      var isLive = m.state === 'in';
      var vsTxt = isLive ? 'LIVE' : (m.time + ' WIB');
      return '<div class="ball-row">'
        + '<span class="ball-lg ' + (m.league === 'idn.1' ? 'idn' : '') + '">' + esc(m.leagueName) + '</span>'
        + '<div class="ball-teams">'
        + '<span class="ball-team">' + (m.homeLogo ? '<img class="ball-logo" src="' + esc(m.homeLogo) + '" alt="">' : '') + '<span>' + esc(m.homeName) + '</span></span>'
        + '<span class="ball-vs' + (isLive ? ' live' : '') + '">' + esc(vsTxt) + '</span>'
        + '<span class="ball-team"><span>' + esc(m.awayName) + '</span>' + (m.awayLogo ? '<img class="ball-logo" src="' + esc(m.awayLogo) + '" alt="">' : '') + '</span>'
        + '</div>'
        + '<div style="color:var(--muted);font-size:11.5px;white-space:nowrap">' + esc(fmtDateId(m.ymd)) + '</div>'
        + '</div>';
    }).join('');
  }
  function loadBallSchedule() {
    var nowWib = new Date(Date.now() + 7 * 3600000);
    var endWib = new Date(nowWib.getTime() + 14 * 86400000);
    function ymdNum(d) {
      return d.getUTCFullYear() + String(d.getUTCMonth() + 1).padStart(2, '0') + String(d.getUTCDate()).padStart(2, '0');
    }
    var rangeParam = '?dates=' + ymdNum(nowWib) + '-' + ymdNum(endWib);
    var leagues = [
      { id: 'eng.1', name: 'Liga Inggris' },
      { id: 'idn.1', name: 'Liga 1 ID' }
    ];
    Promise.all(leagues.map(function (lg) {
      return fetch('https://site.api.espn.com/apis/site/v2/sports/soccer/' + lg.id + '/scoreboard' + rangeParam)
        .then(function (r) { return r.json(); })
        .then(function (j) {
          return (j.events || []).filter(function (ev) {
            var comp = (ev.competitions && ev.competitions[0]) || {};
            var st = (comp.status && comp.status.type) || {};
            return st.state !== 'post';
          }).map(function (ev) {
            var dt = new Date(ev.date);
            var wib = new Date(dt.getTime() + 7 * 3600000);
            var ymd = wib.getUTCFullYear() + '-' + String(wib.getUTCMonth() + 1).padStart(2, '0') + '-' + String(wib.getUTCDate()).padStart(2, '0');
            var tm = String(wib.getUTCHours()).padStart(2, '0') + ':' + String(wib.getUTCMinutes()).padStart(2, '0');
            var comp = (ev.competitions && ev.competitions[0]) || {};
            var cs = comp.competitors || [];
            var home = cs.find(function (c) { return c.homeAway === 'home'; }) || cs[0] || {};
            var away = cs.find(function (c) { return c.homeAway === 'away'; }) || cs[1] || {};
            var st = (comp.status && comp.status.type) || {};
            return {
              league: lg.id, leagueName: lg.name, short: ev.shortName || 'Match', ymd: ymd, time: tm,
              state: st.state || 'pre',
              homeName: (home.team && (home.team.shortDisplayName || home.team.name)) || 'Home',
              homeLogo: (home.team && home.team.logo) || '',
              awayName: (away.team && (away.team.shortDisplayName || away.team.name)) || 'Away',
              awayLogo: (away.team && away.team.logo) || ''
            };
          });
        }).catch(function () { return []; });
    })).then(function (res) {
      _ballMatches = [].concat(res[0] || [], res[1] || []).sort(function (a, b) {
        if (a.state === 'in' && b.state !== 'in') return -1;
        if (b.state === 'in' && a.state !== 'in') return 1;
        return (a.ymd + a.time).localeCompare(b.ymd + b.time);
      });
      renderBallList();
      renderCalendar();
      renderDaySlots();
    });
  }

  // ── KOLAM KOI SVG INTERAKTIF ──
  function initKoiPond() {
    var wrap = document.getElementById('koi-pond-wrap');
    var svg = document.getElementById('koi-svg');
    var fishLayer = document.getElementById('koi-fish-layer');
    var rippleLayer = document.getElementById('koi-ripples');
    if (!wrap || !svg || !fishLayer || !rippleLayer) return;

    var NS = 'http://www.w3.org/2000/svg';
    var W = 420, H = 240;
    var target = null;
    var ripples = [];

    var fishes = [
      { x: 120, y: 95, angle: 0.3, speed: 0.95, scale: 1.0, phase: 0, body: '#ffffff', spot: '#ef4444', fin: '#fca5a5' },
      { x: 280, y: 150, angle: 2.5, speed: 0.82, scale: 0.86, phase: 2.1, body: '#fef08a', spot: '#f59e0b', fin: '#fde047' },
      { x: 205, y: 70, angle: -1.1, speed: 0.74, scale: 0.78, phase: 4.2, body: '#fb923c', spot: '#1e293b', fin: '#fed7aa' }
    ];

    fishes.forEach(function (f) {
      var g = document.createElementNS(NS, 'g');
      g.innerHTML =
        '<ellipse cx="0" cy="0" rx="19" ry="7.5" fill="' + f.body + '" stroke="rgba(15,23,42,0.12)" stroke-width="0.6"/>' +
        '<path d="M-16 0 L-28 -8 Q-23 0 -28 8 Z" fill="' + f.fin + '" opacity="0.9"/>' +
        '<path d="M2 -6 Q7 -14 11 -5 Z" fill="' + f.fin + '" opacity="0.85"/>' +
        '<path d="M2 6 Q7 14 11 5 Z" fill="' + f.fin + '" opacity="0.85"/>' +
        '<ellipse cx="4" cy="-1.5" rx="6.5" ry="4" fill="' + f.spot + '" opacity="0.92"/>' +
        '<ellipse cx="-6" cy="1.5" rx="4.5" ry="3" fill="' + f.spot + '" opacity="0.88"/>' +
        '<circle cx="14" cy="-2.8" r="1.3" fill="#0f172a"/>' +
        '<circle cx="14" cy="2.8" r="1.3" fill="#0f172a"/>';
      fishLayer.appendChild(g);
      f.el = g;
      f.tail = g.children[1];
    });

    function addRipple(x, y) {
      var c = document.createElementNS(NS, 'circle');
      c.setAttribute('cx', x.toFixed(1));
      c.setAttribute('cy', y.toFixed(1));
      c.setAttribute('r', '3');
      c.setAttribute('class', 'koi-ripple');
      rippleLayer.appendChild(c);
      ripples.push({ el: c, r: 3, alpha: 0.85 });
    }

    function ptFromEvt(e) {
      var rect = svg.getBoundingClientRect();
      var cx = (e.touches && e.touches[0] ? e.touches[0].clientX : e.clientX) - rect.left;
      var cy = (e.touches && e.touches[0] ? e.touches[0].clientY : e.clientY) - rect.top;
      return { x: (cx / rect.width) * W, y: (cy / rect.height) * H };
    }

    wrap.addEventListener('pointerdown', function (e) {
      var p = ptFromEvt(e);
      target = { x: p.x, y: p.y, ttl: 210 };
      addRipple(p.x, p.y);
    });
    wrap.addEventListener('pointermove', function (e) {
      if (Math.random() < 0.12) {
        var p = ptFromEvt(e);
        target = { x: p.x, y: p.y, ttl: 90 };
      }
    });

    function tickKoi() {
      if (target) {
        target.ttl--;
        if (target.ttl <= 0) target = null;
      }
      fishes.forEach(function (f) {
        f.phase += 0.14;
        var desired = f.angle + Math.sin(f.phase * 0.12) * 0.025;
        if (target) {
          var dx = target.x - f.x, dy = target.y - f.y;
          if (dx * dx + dy * dy > 320) desired = Math.atan2(dy, dx);
        } else if (f.x < 34 || f.x > W - 34 || f.y < 30 || f.y > H - 30) {
          desired = Math.atan2(H / 2 - f.y, W / 2 - f.x);
        }
        var diff = Math.atan2(Math.sin(desired - f.angle), Math.cos(desired - f.angle));
        f.angle += diff * 0.045;
        f.x += Math.cos(f.angle) * f.speed;
        f.y += Math.sin(f.angle) * f.speed;
        var deg = (f.angle * 180) / Math.PI;
        var wag = Math.sin(f.phase) * 14;
        f.el.setAttribute('transform', 'translate(' + f.x.toFixed(1) + ',' + f.y.toFixed(1) + ') rotate(' + deg.toFixed(1) + ') scale(' + f.scale + ')');
        f.tail.setAttribute('transform', 'rotate(' + wag.toFixed(1) + ' -16 0)');
      });
      for (var i = ripples.length - 1; i >= 0; i--) {
        var rp = ripples[i];
        rp.r += 1.15;
        rp.alpha -= 0.02;
        if (rp.alpha <= 0) {
          rp.el.remove();
          ripples.splice(i, 1);
        } else {
          rp.el.setAttribute('r', rp.r.toFixed(1));
          rp.el.setAttribute('opacity', rp.alpha.toFixed(2));
        }
      }
      requestAnimationFrame(tickKoi);
    }
    requestAnimationFrame(tickKoi);
  }

  // ── BOOT (Verifikasi Sesi PHP Server-Side + Jam Live WIB) ──
  function tickClock() {
    var el = document.getElementById('tb-clock');
    if (!el) return;
    var d = new Date();
    el.textContent = String(d.getHours()).padStart(2, '0') + ':' + String(d.getMinutes()).padStart(2, '0') + ':' + String(d.getSeconds()).padStart(2, '0') + ' WIB';
  }
  tickClock();
  setInterval(tickClock, 1000);
  fillTimeSelects();
  loadUsersList();
  loadBallSchedule();
  setInterval(loadBallSchedule, 60000);
  initKoiPond();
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
