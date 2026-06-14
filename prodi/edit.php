<?php
include '../koneksi.php';

$id_prodi = mysqli_real_escape_string($db_link, $_GET['id_prodi']);
$query = mysqli_query($db_link, "SELECT * FROM prodi WHERE id_prodi='$id_prodi'");
$data = mysqli_fetch_assoc($query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Prodi — SiAkad</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@700;800&family=DM+Sans:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
      :root {
        --bg: #0b0f1a; --surface: #111827; --surface2: #1a2235; --border: rgba(255,255,255,0.07);
        --accent: #38bdf8; --accent-glow: rgba(56, 189, 248, 0.4); --accent2: #7c3aed; --text: #f8fafc; --muted: #94a3b8;
      }
      * { box-sizing: border-box; margin: 0; padding: 0; }
      body { font-family: 'DM Sans', sans-serif; background: var(--bg); color: var(--text); padding: 40px; }
      .container { max-width: 600px; margin: 0 auto; }
      
      .btn-back { display: inline-block; color: #38bdf8; text-decoration: none; font-size: 14px; margin-bottom: 20px; font-weight: 500; transition: 0.2s; }
      .btn-back:hover { text-shadow: 0 0 8px var(--accent-glow); color: #fff; }
      
      .glow-neon { 
        font-family: 'Syne', sans-serif; 
        font-size: 28px; 
        font-weight: 800;
        color: #00f0ff !important;
        text-shadow: 0 0 8px rgba(0, 240, 255, 0.6), 0 0 20px rgba(0, 240, 255, 0.3);
        margin-bottom: 32px;
      }
      
      .card { background: var(--surface); border: 1px solid var(--border); border-radius: 16px; padding: 28px; box-shadow: 0 10px 30px rgba(0,0,0,0.5); }
      .form-group { margin-bottom: 20px; }
      label { display: block; font-size: 13px; font-weight: 500; margin-bottom: 8px; color: var(--muted); letter-spacing: 0.5px; }
      
      input { 
        width: 100%; 
        background: var(--surface2); 
        border: 1px solid var(--border); 
        border-radius: 10px; 
        padding: 12px 16px; 
        color: var(--text); 
        font-size: 14px; 
        outline: none; 
        transition: all 0.25s ease;
      }
      input:focus:not([readonly]) { 
        border-color: #38bdf8; 
        box-shadow: 0 0 12px var(--accent-glow);
        background: rgba(26, 34, 53, 0.8);
      }
      input[readonly] { opacity: 0.4; cursor: not-allowed; background: rgba(0,0,0,0.2); border-color: rgba(255,255,255,0.02); color: #38bdf8; }
      
      .btn-container { text-align: right; margin-top: 24px; }
      .btn { padding: 12px 24px; border-radius: 10px; font-size: 14px; font-weight: 600; cursor: pointer; border: none; transition: all 0.2s; }
      
      .btn-primary { background: linear-gradient(135deg, #0ea5e9, var(--accent2)); color: #fff; box-shadow: 0 4px 15px rgba(14, 165, 233, 0.4); }
      .btn-primary:hover { box-shadow: 0 0 20px rgba(14, 165, 233, 0.7); transform: translateY(-1px); }
      
      .btn-outline { background: transparent; border: 1px solid var(--border); color: var(--text); margin-right: 10px; text-decoration: none; display: inline-block; text-align: center; }
      .btn-outline:hover { background: rgba(255,255,255,0.05); border-color: var(--muted); }
    </style>
</head>
<body>

<div class="container">
    <a href="/phpmarsha/web/" class="btn-back"><i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Dashboard</a>
    <h1 class="glow-neon"><i class="fa-solid fa-pen-to-square me-2"></i> Edit Program Studi</h1>

    <div class="card">
        <form action="aksi_edit.php" method="post">
            <div class="form-group">
                <label>ID PRODI (KUNCI UTAMA - TIDAK DAPAT DIUBAH)</label>
                <input type="text" name="id_prodi" value="<?php echo htmlspecialchars($data['id_prodi']); ?>" readonly>
            </div>
            <div class="form-group">
                <label>NAMA PROGRAM STUDI BARU</label>
                <input type="text" name="nama_prodi" value="<?php echo htmlspecialchars($data['nama_prodi']); ?>" required autocomplete="off">
            </div>
            
            <div class="btn-container">
                <a href="data.php" class="btn btn-outline">Batal</a>
                <button type="submit" class="btn btn-primary">Update Data</button>
            </div>
        </form>
    </div>
</div>
<?php include '../musik.php'; ?>
</body>
</html>