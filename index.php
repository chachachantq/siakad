<?php
include 'koneksi.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>SiAkad — Sistem Informasi Akademik</title>
<link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:ital,wght@0,300;0,400;0,500;1,300&display=swap" rel="stylesheet">
<style>
  :root {
    --bg: #0b0f1a;
    --surface: #111827;
    --surface2: #1a2235;
    --border: rgba(0, 240, 255, 0.15);
    --accent: #00f0ff;
    --accent2: #7c3aed;
    --accent3: #06b6d4;
    --gold: #f59e0b;
    --green: #10b981;
    --red: #ef4444;
    --text: #ffffff;
    --muted: #38bdf8;
    --sidebar-w: 260px;
  }

  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

  body {
    font-family: 'DM Sans', sans-serif;
    background: var(--bg);
    color: var(--text);
    min-height: 100vh;
    display: flex;
    overflow: hidden;
  }

  .sidebar {
    width: var(--sidebar-w);
    min-height: 100vh;
    background: var(--surface);
    border-right: 1px solid var(--border);
    display: flex;
    flex-direction: column;
    position: fixed;
    top: 0; left: 0; bottom: 0;
    z-index: 100;
    overflow-y: auto;
    transition: transform .3s ease;
  }

  .logo-area {
    padding: 28px 24px 20px;
    border-bottom: 1px solid var(--border);
  }

  .logo-clickable-zone {
    display: flex;
    align-items: center;
    gap: 12px;
    cursor: pointer;
    padding: 6px;
    border-radius: 12px;
    transition: all 0.3s ease;
  }
  .logo-clickable-zone:hover {
    background: rgba(0, 240, 255, 0.05);
    box-shadow: 0 0 15px rgba(0, 240, 255, 0.1);
  }
  .logo-clickable-zone:active { transform: scale(0.96); }

  .logo-img {
    width: 42px; height: 42px;
    border-radius: 12px;
    object-fit: cover;
    flex-shrink: 0;
    border: 2px solid var(--accent);
    box-shadow: 0 4px 20px rgba(0, 240, 255, 0.4);
  }

  .logo-text { font-family: 'Syne', sans-serif; }
  .logo-text strong { display: block; font-size: 17px; font-weight: 700; letter-spacing: -.3px; color: #ffffff; }
  .logo-text span { font-size: 11px; color: var(--muted); font-weight: 400; text-transform: uppercase; letter-spacing: 1px; }

  .nav-section { padding: 16px 12px 8px; }
  .nav-label { font-size: 10px; text-transform: uppercase; letter-spacing: 1.5px; color: var(--muted); padding: 0 12px 10px; font-weight: 500; }

  .nav-item {
    display: flex; align-items: center; gap: 12px;
    padding: 10px 14px;
    border-radius: 10px;
    cursor: pointer;
    transition: all .2s;
    color: var(--muted);
    font-size: 14px;
    font-weight: 400;
    position: relative;
    margin-bottom: 2px;
  }

  .nav-item:hover { background: var(--surface2); color: #ffffff; }

  .nav-item.active {
    background: linear-gradient(135deg, rgba(0, 240, 255, 0.15), rgba(124,58,237,.12));
    color: var(--accent);
    font-weight: 500;
  }

  .nav-item.active::before {
    content: '';
    position: absolute;
    left: 0; top: 20%; bottom: 20%;
    width: 3px;
    background: var(--accent);
    border-radius: 0 4px 4px 0;
  }

  .nav-icon {
    width: 32px; height: 32px;
    border-radius: 8px;
    display: flex; align-items: center; justify-content: center;
    font-size: 16px;
    background: rgba(255,255,255,0.04);
    flex-shrink: 0;
  }

  .nav-item.active .nav-icon { background: rgba(0, 240, 255, 0.15); }

  .nav-badge {
    margin-left: auto;
    background: var(--accent2);
    color: #fff;
    font-size: 10px;
    font-weight: 600;
    padding: 2px 7px;
    border-radius: 20px;
    min-width: 20px;
    text-align: center;
  }

  .sidebar-footer {
    margin-top: auto;
    padding: 16px;
    border-top: 1px solid var(--border);
  }

  .user-card {
    display: flex; align-items: center; gap: 10px;
    padding: 10px 12px;
    border-radius: 10px;
    background: var(--surface2);
    cursor: pointer;
  }

  .avatar {
    width: 36px; height: 36px;
    border-radius: 10px;
    object-fit: cover;
    flex-shrink: 0;
    border: 1px solid var(--accent);
  }

  .user-info strong { display: block; font-size: 13px; font-weight: 500; color: #ffffff; }
  .user-info span { font-size: 11px; color: var(--muted); }

  .main {
    margin-left: var(--sidebar-w);
    flex: 1;
    min-height: 100vh;
    overflow-y: auto;
    background:
      radial-gradient(ellipse 60% 40% at 80% 10%, rgba(0, 240, 255, 0.07) 0%, transparent 60%),
      radial-gradient(ellipse 40% 30% at 20% 80%, rgba(124,58,237,0.06) 0%, transparent 60%),
      var(--bg);
  }

  .topbar {
    position: sticky; top: 0; z-index: 50;
    padding: 18px 32px;
    background: rgba(11,15,26,0.85);
    backdrop-filter: blur(16px);
    border-bottom: 1px solid var(--border);
    display: flex; align-items: center; gap: 16px;
  }

  .page-title { font-family: 'Syne', sans-serif; font-size: 22px; font-weight: 700; color: #ffffff; }
  .page-sub { font-size: 13px; color: var(--muted); margin-top: 2px; }

  .topbar-right { margin-left: auto; display: flex; gap: 10px; align-items: center; }

  .btn {
    display: inline-flex; align-items: center; gap: 8px;
    padding: 9px 18px;
    border-radius: 10px;
    font-size: 13px; font-weight: 500;
    border: none; cursor: pointer;
    transition: all .2s;
    font-family: 'DM Sans', sans-serif;
  }

  .btn-danger {
    background: linear-gradient(135deg, #ef4444, #b91c1c);
    color: #fff;
    box-shadow: 0 4px 15px rgba(239, 68, 68, 0.35);
  }
  .btn-danger:hover { transform: translateY(-1px); box-shadow: 0 6px 20px rgba(239, 68, 68, 0.45); }

  .btn-ghost {
    background: var(--surface2);
    color: #ffffff;
    border: 1px solid var(--border);
  }
  .btn-ghost:hover { background: rgba(255,255,255,0.08); }

  .content { padding: 28px 32px 48px; }

  .stats-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 16px;
    margin-bottom: 28px;
  }

  .stat-card {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: 16px;
    padding: 22px;
    position: relative;
    overflow: hidden;
    transition: transform .2s, box-shadow .2s;
    cursor: default;
  }
  .stat-card:hover { transform: translateY(-3px); box-shadow: 0 12px 40px rgba(0,0,0,.3); }

  .stat-card::before {
    content: '';
    position: absolute;
    top: -30px; right: -30px;
    width: 100px; height: 100px;
    border-radius: 50%;
    opacity: .12;
  }
  .stat-card.blue::before { background: var(--accent); }
  .stat-card.purple::before { background: var(--accent2); }
  .stat-card.cyan::before { background: var(--accent3); }
  .stat-card.gold::before { background: var(--gold); }

  .stat-header { display: flex; align-items: flex-start; justify-content: space-between; margin-bottom: 16px; }

  .stat-icon-wrap {
    width: 44px; height: 44px;
    border-radius: 12px;
    display: flex; align-items: center; justify-content: center;
    font-size: 20px;
  }
  .blue .stat-icon-wrap { background: rgba(0, 240, 255, 0.15); }
  .purple .stat-icon-wrap { background: rgba(124,58,237,.15); }
  .cyan .stat-icon-wrap { background: rgba(6,182,212,.15); }
  .gold .stat-icon-wrap { background: rgba(245,158,11,.15); }

  .stat-trend {
    font-size: 11px;
    font-weight: 600;
    padding: 4px 8px;
    border-radius: 20px;
    display: flex; align-items: center; gap: 3px;
  }
  .trend-up { color: var(--green); background: rgba(16,185,129,.12); }
  .trend-down { color: var(--red); background: rgba(239,68,68,.12); }

  .stat-num {
    font-family: 'Syne', sans-serif;
    font-size: 32px;
    font-weight: 800;
    letter-spacing: -1px;
    margin-bottom: 4px;
  }
  .blue .stat-num { color: var(--accent); }
  .purple .stat-num { color: #a78bfa; }
  .cyan .stat-num { color: var(--accent3); }
  .gold .stat-num { color: var(--gold); }

  .stat-label { font-size: 13px; color: var(--muted); font-weight: 400; }

  .stat-bar { margin-top: 16px; height: 4px; background: rgba(255,255,255,0.06); border-radius: 10px; overflow: hidden; }
  .stat-bar-fill { height: 100%; border-radius: 10px; }
  .blue .stat-bar-fill { background: linear-gradient(90deg, var(--accent), #818cf8); }
  .purple .stat-bar-fill { background: linear-gradient(90deg, var(--accent2), #ec4899); }
  .cyan .stat-bar-fill { background: linear-gradient(90deg, var(--accent3), #22d3ee); }
  .gold .stat-bar-fill { background: linear-gradient(90deg, var(--gold), #f97316); }

  .section-header {
    display: flex; align-items: center; justify-content: space-between;
    margin-bottom: 16px;
  }
  .section-title {
    font-family: 'Syne', sans-serif;
    font-size: 16px; font-weight: 700; color: #ffffff;
  }

  .menu-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 14px;
    margin-bottom: 28px;
  }

  .menu-card {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: 16px;
    padding: 20px;
    cursor: pointer;
    transition: all .25s;
    text-align: center;
    position: relative;
    overflow: hidden;
  }

  .menu-card::after {
    content: '';
    position: absolute;
    bottom: 0; left: 0; right: 0;
    height: 3px;
    opacity: 0;
    transition: opacity .2s;
  }
  .menu-card:hover::after { opacity: 1; }
  .menu-card.mc-blue::after { background: linear-gradient(90deg, var(--accent), #818cf8); }
  .menu-card.mc-purple::after { background: linear-gradient(90deg, var(--accent2), #ec4899); }
  .menu-card.mc-cyan::after { background: linear-gradient(90deg, var(--accent3), #22d3ee); }
  .menu-card.mc-green::after { background: linear-gradient(90deg, var(--green), #84cc16); }
  .menu-card.mc-gold::after { background: linear-gradient(90deg, var(--gold), #f97316); }
  .menu-card.mc-red::after { background: linear-gradient(90deg, var(--red), #f43f5e); }
  .menu-card.mc-pink::after { background: linear-gradient(90deg, #ec4899, #a855f7); }
  .menu-card.mc-teal::after { background: linear-gradient(90deg, #14b8a6, #06b6d4); }

  .menu-card:hover { transform: translateY(-4px); box-shadow: 0 16px 40px rgba(0,0,0,.3); border-color: rgba(0, 240, 255, 0.3); }

  .menu-icon-wrap {
    width: 60px; height: 60px;
    border-radius: 16px;
    margin: 0 auto 14px;
    display: flex; align-items: center; justify-content: center;
    font-size: 26px;
  }
  .mc-blue .menu-icon-wrap { background: rgba(0, 240, 255, 0.12); }
  .mc-purple .menu-icon-wrap { background: rgba(124,58,237,.12); }
  .mc-cyan .menu-icon-wrap { background: rgba(6,182,212,.12); }
  .mc-green .menu-icon-wrap { background: rgba(16,185,129,.12); }
  .mc-gold .menu-icon-wrap { background: rgba(245,158,11,.12); }
  .mc-red .menu-icon-wrap { background: rgba(239,68,68,.12); }
  .menu-card.mc-pink .menu-icon-wrap { background: rgba(236,72,153,.12); }
  .menu-card.mc-teal .menu-icon-wrap { background: rgba(20,184,166,.12); }

  .menu-name { font-family: 'Syne', sans-serif; font-size: 14px; font-weight: 700; margin-bottom: 4px; color: #ffffff; }
  .menu-desc { font-size: 11px; color: var(--muted); line-height: 1.5; }
  .menu-count {
    margin-top: 10px;
    font-size: 11px;
    color: var(--muted);
    display: flex; align-items: center; justify-content: center; gap: 4px;
  }
  .menu-count strong { color: #ffffff; font-weight: 600; }

  .bottom-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
  }

  .panel {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: 16px;
    overflow: hidden;
  }

  .panel-head {
    padding: 18px 20px;
    border-bottom: 1px solid var(--border);
    display: flex; align-items: center; justify-content: space-between;
  }
  .panel-title { font-family: 'Syne', sans-serif; font-size: 14px; font-weight: 700; color: #ffffff; }

  .table { width: 100%; border-collapse: collapse; }
  .table th {
    padding: 10px 20px;
    text-align: left;
    font-size: 11px;
    text-transform: uppercase;
    letter-spacing: .8px;
    color: var(--muted);
    font-weight: 500;
    border-bottom: 1px solid var(--border);
    background: rgba(255,255,255,.02);
  }
  .table td {
    padding: 12px 20px;
    font-size: 13px;
    border-bottom: 1px solid var(--border);
    color: #ffffff;
  }
  .table tr:last-child td { border-bottom: none; }
  .table tr:hover td { background: rgba(0, 240, 255, 0.03); }

  .tag {
    display: inline-block;
    padding: 3px 10px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 600;
  }
  .tag-blue { background: rgba(0, 240, 255, 0.15); color: var(--accent); }
  .tag-purple { background: rgba(124,58,237,.15); color: #a78bfa; }
  .tag-gold { background: rgba(245,158,11,.15); color: var(--gold); }
  .tag-red { background: rgba(239,68,68,.15); color: var(--red); }
  .tag-green { background: rgba(16,185,129,.15); color: var(--green); }

  .name-cell { display: flex; align-items: center; gap: 10px; }
  .mini-avatar {
    width: 30px; height: 30px;
    border-radius: 8px;
    font-size: 12px; font-weight: 700;
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0;
  }

  .activity-list { padding: 8px 0; }
  .activity-item {
    display: flex; align-items: flex-start; gap: 12px;
    padding: 12px 20px;
    transition: background .15s;
    color: #ffffff;
  }
  .activity-item:hover { background: rgba(0, 240, 255, 0.03); }

  .act-dot-wrap {
    width: 36px; height: 36px;
    border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    font-size: 16px;
    flex-shrink: 0;
    margin-top: 2px;
  }

  .act-text { flex: 1; }
  .act-text p { font-size: 13px; line-height: 1.5; }
  .act-text p strong { font-weight: 600; color: var(--accent); }
  .act-time { font-size: 11px; color: var(--muted); margin-top: 3px; }

  .search-wrap { position: relative; }
  .search-input {
    background: var(--surface2);
    border: 1px solid var(--border);
    border-radius: 10px;
    color: #ffffff;
    font-size: 13px;
    padding: 9px 14px 9px 36px;
    outline: none;
    width: 260px;
    font-family: 'DM Sans', sans-serif;
    transition: all .2s;
  }
  .search-input::placeholder { color: var(--muted); opacity: 0.8; }
  .search-input:focus { border-color: var(--accent); box-shadow: 0 0 10px rgba(0, 240, 255, 0.3); }
  .search-icon { position: absolute; left: 11px; top: 50%; transform: translateY(-50%); color: var(--muted); font-size: 14px; pointer-events: none; }

  .search-results-dropdown {
    position: absolute; top: 110%; right: 0; width: 400px;
    background: var(--surface2); border: 1px solid var(--border);
    border-radius: 12px; z-index: 999; max-height: 320px;
    overflow-y: auto; display: none; box-shadow: 0 10px 40px rgba(0,0,0,0.6);
  }
  .res-item { padding: 12px 20px; border-bottom: 1px solid rgba(0, 240, 255, 0.1); display: flex; justify-content: space-between; align-items: center; text-decoration: none; color: #ffffff; transition: 0.2s; }
  .res-item:hover { background: rgba(0, 240, 255, 0.05); }
  .res-item:last-child { border-bottom: none; }
  .res-info-sub { color: var(--muted) !important; font-size: 11px; }
  .res-tag { font-size: 10px; background: rgba(0, 240, 255, 0.15); color: var(--accent); padding: 2px 8px; border-radius: 6px; font-weight: 600; text-transform: uppercase; }

  .marsha-modal {
    position: fixed; top: 0; left: 0; width: 100vw; height: 100vh;
    background: rgba(7, 11, 20, 0.85); backdrop-filter: blur(12px);
    z-index: 10000; display: flex; align-items: center; justify-content: center;
    opacity: 0; pointer-events: none; transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
  }
  .marsha-modal.active { opacity: 1; pointer-events: auto; }

  .marsha-card {
    background: var(--surface); border: 2px solid var(--accent); border-radius: 24px;
    padding: 32px; width: 90%; max-width: 450px; text-align: center;
    box-shadow: 0 0 40px rgba(0, 240, 255, 0.25);
    transform: translateY(40px) scale(0.9); transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
  }
  .marsha-modal.active .marsha-card { transform: translateY(0) scale(1); }

  .marsha-avatar-big {
    width: 100px; height: 100px; border-radius: 50%; object-fit: cover;
    border: 3px solid var(--accent2); box-shadow: 0 0 25px rgba(124, 58, 237, 0.6);
    margin-bottom: 18px; animation: floating 3s ease-in-out infinite;
  }
  .marsha-text { font-size: 15px; line-height: 1.6; color: #ffffff; margin-bottom: 24px; }
  .marsha-text strong { color: var(--accent); }
  
  .close-marsha-btn {
    background: linear-gradient(135deg, var(--accent2), #9066f2);
    color: white; border: none; padding: 10px 24px; border-radius: 12px;
    font-family: 'Syne', sans-serif; font-weight: 700; cursor: pointer; transition: all 0.2s;
  }
  .close-marsha-btn:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(124, 58, 237, 0.6); }

  @keyframes floating { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-8px); } }

  ::-webkit-scrollbar { width: 4px; }
  ::-webkit-scrollbar-track { background: transparent; }
  ::-webkit-scrollbar-thumb { background: rgba(0, 240, 255, 0.2); border-radius: 10px; }

  @keyframes fadeUp {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
  }
  .stat-card, .menu-grid { animation: fadeUp .5s ease both; }
</style>
</head>
<body>

<aside class="sidebar">
  <div class="logo-area">
    <div class="logo-clickable-zone" onclick="openMarshaIntro()">
      <div class="logo">
        <img src="foto_marsha.jpeg" class="logo-img" alt="Marsha">
        <div class="logo-text">
          <strong>SMKN 1 MAJA</strong>
          <span>Marsha Shopia A</span>
        </div>
      </div>
    </div>
  </div>

  <div class="nav-section">
    <div class="nav-label">Utama</div>
    <div class="nav-item active" onclick="setActive(this); window.location.href='/phpmarsha/web/'">
      <div class="nav-icon">🏠</div> Dashboard
    </div>
    <div class="nav-item" onclick="menuClick('Login')">
      <div class="nav-icon">🔐</div> Login / Akun
      <span class="nav-badge">3</span>
    </div>
  </div>

  <div class="nav-section">
    <div class="nav-label">Data Master</div>
    <div class="nav-item" onclick="menuClick('Siswa')">
      <div class="nav-icon">🎓</div> Siswa
    </div>
    <div class="nav-item" onclick="menuClick('Guru')">
      <div class="nav-icon">👨‍🏫</div> Guru
    </div>
    <div class="nav-item" onclick="menuClick('Kelas')">
      <div class="nav-icon">🏫</div> Kelas
    </div>
    <div class="nav-item" onclick="menuClick('mapel')">
      <div class="nav-icon">📚</div> Mapel
    </div>
    <div class="nav-item" onclick="menuClick('prodi')">
      <div class="nav-icon">🎯</div> Prodi
    </div>
  </div>

  <div class="nav-section">
    <div class="nav-label">Akademik</div>
    <div class="nav-item" onclick="menuClick('Mengajar')">
      <div class="nav-icon">📋</div> Jadwal Mengajar
    </div>
    <div class="nav-item" onclick="menuClick('Nilai')">
      <div class="nav-icon">📊</div> Penilaian / Nilai
      <span class="nav-badge">12</span>
    </div>
  </div>

  <div class="sidebar-footer">
    <div class="user-card" onclick="openMarshaIntro()">
      <img src="foto_marsha.jpeg" class="avatar" alt="User">
      <div class="user-info">
        <strong>Marsha Shopia A</strong>
        <span>Administrator</span>
      </div>
    </div>
  </div>
</aside>

<div class="main">
  <div class="topbar">
    <div>
      <div class="page-title">Dashboard</div>
      <div class="page-sub">Selamat datang ke</div>
    </div>
    <div class="topbar-right">
      <div class="search-wrap">
        <span class="search-icon">🔍</span>
        <input class="search-input" id="megaSearch" type="text" placeholder="Cari data...">
        <div id="searchDropdown" class="search-results-dropdown"></div>
      </div>
      <a href="logout.php" class="btn btn-danger fw-semibold">
         Keluar
      </a>
    </div>
  </div>

  <div class="content">
    <div class="stats-grid">
      <div class="stat-card blue">
        <div class="stat-header">
          <div class="stat-icon-wrap">🎓</div>
          <div class="stat-trend trend-up">▲ 8%</div>
        </div>
        <div class="stat-num">1,248</div>
        <div class="stat-label">Total Siswa Aktif</div>
        <div class="stat-bar"><div class="stat-bar-fill" style="width:78%"></div></div>
      </div>
      <div class="stat-card purple">
        <div class="stat-header">
          <div class="stat-icon-wrap">👨‍🏫</div>
          <div class="stat-trend trend-up">▲ 3%</div>
        </div>
        <div class="stat-num">86</div>
        <div class="stat-label">Jumlah Guru</div>
        <div class="stat-bar"><div class="stat-bar-fill" style="width:62%"></div></div>
      </div>
      <div class="stat-card cyan">
        <div class="stat-header">
          <div class="stat-icon-wrap">🏫</div>
          <div class="stat-trend trend-up">▲ 2%</div>
        </div>
        <div class="stat-num">32</div>
        <div class="stat-label">Total Kelas</div>
        <div class="stat-bar"><div class="stat-bar-fill" style="width:55%"></div></div>
      </div>
      <div class="stat-card gold">
        <div class="stat-header">
          <div class="stat-icon-wrap">📊</div>
          <div class="stat-trend trend-down">▼ 1%</div>
        </div>
        <div class="stat-num">87.4</div>
        <div class="stat-label">Rata-rata Nilai</div>
        <div class="stat-bar"><div class="stat-bar-fill" style="width:87%"></div></div>
      </div>
    </div>

    <div class="section-header">
      <div class="section-title">Menu Utama</div>
    </div>

    <div class="menu-grid">
      <div class="menu-card mc-blue" onclick="menuClick('Siswa')">
        <div class="menu-icon-wrap">🎓</div>
        <div class="menu-name">Siswa</div>
        <div class="menu-desc">Data biodata & informasi seluruh siswa</div>
        <div class="menu-count"><strong>1,248</strong> siswa terdaftar</div>
      </div>
      <div class="menu-card mc-purple" onclick="menuClick('Guru')">
        <div class="menu-icon-wrap">👨‍🏫</div>
        <div class="menu-name">Guru</div>
        <div class="menu-desc">Profil & jadwal mengajar tenaga pendidik</div>
        <div class="menu-count"><strong>86</strong> guru aktif</div>
      </div>
      <div class="menu-card mc-cyan" onclick="menuClick('kelas')">
        <div class="menu-icon-wrap">🏫</div>
        <div class="menu-name">Kelas</div>
        <div class="menu-desc">Manajemen ruang kelas & rombongan belajar</div>
        <div class="menu-count"><strong>32</strong> kelas tersedia</div>
      </div>
      <div class="menu-card mc-red" onclick="menuClick('login')">
        <div class="menu-icon-wrap">🔐</div>
        <div class="menu-name">Login / Akses</div>
        <div class="menu-desc">Manajemen akun dan hak akses pengguna</div>
        <div class="menu-count"><strong>156</strong> akun aktif</div>
      </div>
      <div class="menu-card mc-gold" onclick="menuClick('mapel')">
        <div class="menu-icon-wrap">📚</div>
        <div class="menu-name">Mapel</div>
        <div class="menu-desc">Daftar mapel & kurikulum per jurusan</div>
        <div class="menu-count"><strong>42</strong> mata pelajaran</div>
      </div>
      <div class="menu-card mc-green" onclick="menuClick('mengajar')">
        <div class="menu-icon-wrap">📋</div>
        <div class="menu-name">Mengajar</div>
        <div class="menu-desc">Jadwal & penugasan mengajar per guru</div>
        <div class="menu-count"><strong>128</strong> jadwal aktif</div>
      </div>
      <div class="menu-card mc-pink" onclick="menuClick('nilai')">
        <div class="menu-icon-wrap">📊</div>
        <div class="menu-name">Nilai</div>
        <div class="menu-desc">Input, rekap & laporan nilai siswa</div>
        <div class="menu-count"><strong>12</strong> belum diinput</div>
      </div>
      <div class="menu-card mc-teal" onclick="menuClick('prodi')">
        <div class="menu-icon-wrap">🎯</div>
        <div class="menu-name">Prodi</div>
        <div class="menu-desc">Jurusan & program keahlian sekolah</div>
        <div class="menu-count"><strong>6</strong> program studi</div>
      </div>
    </div>

    <div class="bottom-grid">
      <div class="panel">
        <div class="panel-head">
          <div class="panel-title">Siswa Terbaru</div>
          <button class="btn btn-ghost" style="padding:6px 12px; font-size:12px;" onclick="menuClick('Siswa')">Lihat Semua</button>
        </div>
        <table class="table">
          <thead>
            <tr>
              <th>Nama Siswa</th>
              <th>Kelas</th>
              <th>Prodi</th>
              <th>Nilai</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>
                <div class="name-cell">
                  <div class="mini-avatar" style="background:linear-gradient(135deg,#00f0ff,#7c3aed);color:#fff;">A</div>
                  Alvi Munawaroh
                </div>
              </td>
              <td><span class="tag tag-blue">XI-1</span></td>
              <td>RPL</td>
              <td>
                <div class="score-cell">
                  92
                  <div class="score-bar-bg"><div class="score-bar-val" style="width:92%;background:var(--green)"></div></div>
                </div>
              </td>
            </tr>
            <tr>
              <td>
                <div class="name-cell">
                  <div class="mini-avatar" style="background:linear-gradient(135deg,#f59e0b,#ef4444);color:#fff;">D</div>
                  Daniel Utomo
                </div>
              </td>
              <td><span class="tag tag-purple">XI-1</span></td>
              <td>TAV</td>
              <td>
                <div class="score-cell">
                  85
                  <div class="score-bar-bg"><div class="score-bar-val" style="width:85%;background:var(--accent)"></div></div>
                </div>
              </td>
            </tr>
            <tr>
              <td>
                <div class="name-cell">
                  <img src="foto_marsha.jpeg" style="width:30px; height:30px; border-radius:8px; object-fit:cover;" alt="M">
                  Marsha Shopia Agustina
                </div>
              </td>
              <td><span class="tag tag-blue">XI-1</span></td>
              <td>RPL</td>
              <td>
                <div class="score-cell">
                  98
                  <div class="score-bar-bg"><div class="score-bar-val" style="width:98%;background:var(--green)"></div></div>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <div class="panel">
        <div class="panel-head">
          <div class="panel-title">Aktivitas Terbaru</div>
          <button class="btn btn-ghost" style="padding:6px 12px; font-size:12px;">Riwayat</button>
        </div>
        <div class="activity-list">
          <div class="activity-item">
            <div class="act-dot-wrap" style="background:rgba(0, 240, 255, 0.12)">📊</div>
            <div class="act-text">
              <p><strong>Bu Yeyet</strong> menginput nilai UAS Matematika kelas XI-1</p>
              <div class="act-time">2 menit lalu · Penilaian</div>
            </div>
          </div>
          <div class="activity-item">
            <div class="act-dot-wrap" style="background:rgba(16,185,129,.12)">🎓</div>
            <div class="act-text">
              <p>Siswa baru <strong>Budi Santoso</strong> didaftarkan ke kelas XI-B</p>
              <div class="act-time">18 menit lalu · Siswa</div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<div id="marshaIntroModal" class="marsha-modal">
  <div class="marsha-card">
    <img src="foto_marsha.jpeg" class="marsha-avatar-big" alt="Marsha Shopia">
    <div class="marsha-text">
Hallo saya <strong>Marsha Shopia Agustina</strong>, pelajar di SMK Negeri 1 Maja. Saya mengambil jurusan Rekayasa Perangkat Lunak dan Gim, atau bisa disebut juga dengan <strong>PPLG</strong>. Ini adalah hasil project website yang saya buat.
    </div>
    <button class="close-marsha-btn" onclick="closeMarshaIntro()">Keren, Tutup!</button>
  </div>
</div>

<div id="toast" style="
  position:fixed; bottom:28px; right:28px;
  background: linear-gradient(135deg, var(--accent), var(--accent2));
  color:#fff; padding:12px 22px; border-radius:12px;
  font-size:13px; font-weight:500;
  box-shadow: 0 8px 30px rgba(0, 240, 255, 0.4);
  transform: translateY(80px); opacity:0;
  transition: all .3s cubic-bezier(.34,1.56,.64,1);
  z-index:999; pointer-events:none;
">Membuka menu...</div>

<script>
  function openMarshaIntro() {
    const modal = document.getElementById('marshaIntroModal');
    if(modal) {
      modal.classList.add('active');
    }
  }

  function closeMarshaIntro() {
    const modal = document.getElementById('marshaIntroModal');
    if(modal) {
      modal.classList.remove('active');
    }
  }

  function setActive(el) {
    document.querySelectorAll('.nav-item').forEach(i => i.classList.remove('active'));
    el.classList.add('active');
  }

  function menuClick(name) {
    const toast = document.getElementById('toast');
    toast.textContent = '📂 Membuka data ' + name + '...';
    toast.style.transform = 'translateY(0)';
    toast.style.opacity = '1';

    setTimeout(() => {
      let menuLower = name.toLowerCase();
      if (menuLower === 'login') {
        window.location.href = 'login.php';
      } else if (menuLower === 'mapel') {
        window.location.href = 'mapel/data.php';
      } else if (menuLower === 'prodi') {
        window.location.href = 'prodi/data.php';
      } else {
        window.location.href = menuLower + '/data.php';
      }
    }, 400);
  }

  document.getElementById('megaSearch').addEventListener('input', function() {
      let keyword = this.value.trim();
      let dropdown = document.getElementById('searchDropdown');
      
      if (keyword.length < 1) {
          dropdown.style.display = 'none';
          dropdown.innerHTML = '';
          return;
      }

      fetch('cari_global.php?keyword=' + encodeURIComponent(keyword))
          .then(response => response.json())
          .then(data => {
              dropdown.innerHTML = '';
              if (data.length > 0) {
                  data.forEach(item => {
                      let a = document.createElement('a');
                      a.href = item.link;
                      a.className = 'res-item';
                      a.innerHTML = `
                          <div>
                              <div style="font-weight:600; color:#ffffff;">${item.nama}</div>
                              <div class="res-info-sub">${item.info}</div>
                          </div>
                          <span class="res-tag">${item.kategori}</span>
                      `;
                      dropdown.appendChild(a);
                  });
                  dropdown.style.display = 'block';
              } else {
                  dropdown.innerHTML = '<div style="color:#38bdf8; font-size:12px;" class="p-3 text-center">Data tidak ditemukan</div>';
                  dropdown.style.display = 'block';
              }
          })
          .catch(err => { dropdown.style.display = 'none'; });
  });

  document.addEventListener('click', function(e) {
      if (!document.getElementById('megaSearch').contains(e.target) && !document.getElementById('searchDropdown').contains(e.target)) {
          document.getElementById('searchDropdown').style.display = 'none';
      }
  });
</script>

<?php include 'musik.php'; ?>

</body>
</html>