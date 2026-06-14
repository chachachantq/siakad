<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Tambah Siswa - SIAKAD</title>
<link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:ital,wght@0,300;0,400;0,500;1,300&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
  :root {
    --bg: #0b0f1a;
    --surface: #111827;
    --surface2: #1a2235;
    --border: rgba(0, 240, 255, 0.15);
    --accent: #00f0ff;
    --accent2: #7c3aed;
    --green: #10b981;
    --red: #ef4444;
    --text: #ffffff;
    --muted: #38bdf8;
  }

  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

  body {
    font-family: 'DM Sans', sans-serif;
    background: 
      radial-gradient(ellipse 60% 40% at 50% 10%, rgba(0, 240, 255, 0.06) 0%, transparent 60%),
      var(--bg);
    color: var(--text);
    min-height: 100vh;
    padding: 40px 20px;
    display: flex;
    justify-content: center;
    align-items: center;
  }

  .container {
    width: 100%;
    max-width: 600px;
    animation: fadeUp .5s ease both;
  }

  .panel {
    background: var(--surface); border: 1px solid var(--border);
    border-radius: 20px; overflow: hidden; box-shadow: 0 20px 50px rgba(0,0,0,0.4);
    padding: 32px;
  }

  .panel-head {
    border-bottom: 1px solid var(--border);
    padding-bottom: 20px;
    margin-bottom: 24px;
  }
  
  .panel-title { font-family: 'Syne', sans-serif; font-size: 22px; font-weight: 700; color: #ffffff; }
  .panel-sub { font-size: 12px; color: var(--muted); margin-top: 4px; }

  .form-group {
    margin-bottom: 20px;
  }

  label {
    display: block;
    font-size: 13px;
    font-weight: 600;
    color: var(--muted);
    margin-bottom: 8px;
    letter-spacing: 0.5px;
  }

  input, select {
    width: 100%;
    padding: 12px 16px;
    background: var(--surface2);
    border: 1px solid var(--border);
    border-radius: 10px;
    color: #ffffff;
    font-family: 'DM Sans', sans-serif;
    font-size: 14px;
    transition: all 0.2s;
  }

  input:focus, select:focus {
    outline: none;
    border-color: var(--accent);
    box-shadow: 0 0 10px rgba(0, 240, 255, 0.2);
  }

  select option {
    background: var(--surface2);
    color: #ffffff;
  }

  .btn-group {
    display: flex;
    gap: 12px;
    margin-top: 28px;
  }

  .btn {
    flex: 1;
    display: inline-flex; align-items: center; justify-content: center; gap: 8px;
    padding: 12px 24px; border-radius: 10px;
    font-size: 14px; font-weight: 600; text-decoration: none;
    font-family: 'DM Sans', sans-serif; cursor: pointer; border: none;
    transition: all .2s;
  }

  .btn-primary {
    background: linear-gradient(135deg, var(--green), #059669); color: #fff;
    box-shadow: 0 4px 15px rgba(16, 185, 129, 0.3);
  }
  .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(16, 185, 129, 0.45); }

  .btn-back {
    background: transparent; color: #ffffff;
    border: 1px solid var(--border);
  }
  .btn-back:hover { background: rgba(255,255,255,0.05); }

  @keyframes fadeUp {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
  }
</style>
</head>
<body>

<div class="container">
  <div class="panel">
    
    <div class="panel-head">
      <div class="panel-title"><i class="fa-solid fa-user-plus me-1"></i> Tambah Data Siswa</div>
      <div class="panel-sub">Dafrarkan data siswa baru ke dalam sistem basis data.</div>
    </div>

    <form action="aksi_tambah.php" method="post">
      <div class="form-group">
        <label>NIS</label>
        <input type="text" name="nis" required>
      </div>

      <div class="form-group">
        <label>Nama Siswa</label>
        <input type="text" name="nama_siswa" required>
      </div>

      <div class="form-group">
        <label>Alamat</label>
        <input type="text" name="alamat_siswa">
      </div>

      <div class="form-group">
        <label>Jenis Kelamin</label>
        <select name="jk_siswa">
          <option value="Laki-laki">Laki-laki</option>
          <option value="Perempuan">Perempuan</option>
        </select>
      </div>

      <div class="btn-group">
        <a href="data.php" class="btn btn-back">
          <i class="fa-solid fa-xmark"></i> Batal
        </a>
        <button type="submit" class="btn btn-primary">
          <i class="fa-solid fa-floppy-disk"></i> Simpan
        </button>
      </div>
    </form>

  </div>
</div>
<?php include '../musik.php'; ?>
</body>
</html>