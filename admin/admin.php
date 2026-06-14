<?php
include '../koneksi.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Profil — SiAkad</title>
<link href="https://fonts.googleapis.com/css2?family=Syne:wght@700;800&family=DM+Sans:wght@400;500;700&display=swap" rel="stylesheet">
<style>
  :root {
    --bg: #0b0f1a;
    --surface: #111827;
    --surface2: #1a2235;
    --border: rgba(0, 240, 255, 0.15);
    --accent: #00f0ff;
    --accent2: #7c3aed;
    --muted: #38bdf8;
    --text: #ffffff;
  }

  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

  body {
    font-family: 'DM Sans', sans-serif;
    background: radial-gradient(ellipse 60% 40% at 50% 50%, rgba(0, 240, 255, 0.06) 0%, transparent 70%), var(--bg);
    color: var(--text);
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
    overflow: hidden;
  }

  .admin-panel {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: 24px;
    padding: 40px 32px;
    width: 100%;
    max-width: 400px;
    text-align: center;
    box-shadow: 0 15px 35px rgba(0,0,0,0.5);
  }

  .profile-avatar-zone {
    width: 110px;
    height: 110px;
    margin: 0 auto 20px;
    cursor: pointer;
    transition: transform 0.3s ease;
  }
  .profile-avatar-zone:hover { transform: scale(1.05); }

  .avatar-img {
    width: 100%;
    height: 100%;
    border-radius: 50%;
    object-fit: cover;
    border: 3px solid var(--accent);
    box-shadow: 0 0 20px rgba(0, 240, 255, 0.3);
  }

  .admin-name {
    font-family: 'Syne', sans-serif;
    font-size: 22px;
    font-weight: 800;
    margin-bottom: 6px;
  }
  .admin-role {
    font-size: 13px;
    color: var(--muted);
    text-transform: uppercase;
    letter-spacing: 1px;
    margin-bottom: 30px;
  }

  .back-btn {
    display: block;
    width: 100%;
    padding: 12px;
    background: var(--surface2);
    border: 1px solid var(--border);
    border-radius: 12px;
    color: #ffffff;
    font-size: 14px;
    font-weight: 500;
    text-decoration: none;
    transition: all 0.2s;
  }
  .back-btn:hover {
    background: rgba(0, 240, 255, 0.1);
    border-color: var(--accent);
    box-shadow: 0 0 15px rgba(0, 240, 255, 0.2);
  }

  .marsha-modal {
    position: fixed; top: 0; left: 0; width: 100vw; height: 100vh;
    background: rgba(7, 11, 20, 0.85); backdrop-filter: blur(12px);
    z-index: 10000; display: flex; align-items: center; justify-content: center;
    opacity: 0; pointer-events: none; transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
  }
  .marsha-modal.active { opacity: 1; pointer-events: auto; }

  .marsha-card {
    background: var(--surface); border: 2px solid var(--accent); border-radius: 24px;
    padding: 32px; width: 90%; max-width: 420px; text-align: center;
    box-shadow: 0 0 40px rgba(0, 240, 255, 0.25);
    transform: translateY(40px) scale(0.9); transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
  }
  .marsha-modal.active .marsha-card { transform: translateY(0) scale(1); }

  .marsha-avatar-big {
    width: 96px; height: 96px; border-radius: 50%; object-fit: cover;
    border: 3px solid var(--accent2); box-shadow: 0 0 25px rgba(124, 58, 237, 0.5);
    margin-bottom: 20px; animation: floating 3s ease-in-out infinite;
  }
  
  .marsha-text {
    font-size: 15px;
    line-height: 1.6;
    color: #ffffff;
    margin-bottom: 24px;
    background: rgba(0,0,0,0.2);
    padding: 16px;
    border-radius: 12px;
    border: 1px solid rgba(255,255,255,0.05);
  }
  .marsha-text strong { color: var(--accent); }
  
  .close-marsha-btn {
    background: linear-gradient(135deg, var(--accent2), #9066f2);
    color: white; border: none; padding: 11px 28px; border-radius: 12px;
    font-family: 'Syne', sans-serif; font-weight: 700; cursor: pointer; transition: all 0.2s;
    width: 100%;
  }
  .close-marsha-btn:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(124, 58, 237, 0.5); }

  @keyframes floating { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-6px); } }
</style>
</head>
<body>

<div class="admin-panel">
  <div class="profile-avatar-zone" onclick="openMarshaIntro()">
    <img src="../foto_marsha.jpeg" class="avatar-img" alt="Marsha">
  </div>
  <h2 class="admin-name">Marsha Shopia A.</h2>
  <div class="admin-role">Administrator</div>
  <a href="../index.php" class="back-btn">Kembali ke Dashboard</a>
</div>

<div id="marshaIntroModal" class="marsha-modal">
  <div class="marsha-card">
    <img src="../foto_marsha.jpeg" class="marsha-avatar-big" alt="Marsha Shopia">
    <div class="marsha-text">
      Haloo saya <strong>marsha shopia agustina</strong> dari kelas <strong>11 RPL 1</strong>. Ini adalah hasil project yang saya buat.
    </div>
    <button class="close-marsha-btn" onclick="closeMarshaIntro()">Tutup Profil</button>
  </div>
</div>

<script>
  function openMarshaIntro() {
    const modal = document.getElementById('marshaIntroModal');
    if(modal) modal.classList.add('active');
  }

  function closeMarshaIntro() {
    const modal = document.getElementById('marshaIntroModal');
    if(modal) modal.classList.remove('active');
  }

  document.addEventListener("DOMContentLoaded", function() {
    setTimeout(openMarshaIntro, 300);
  });
</script>

</body>
</html>