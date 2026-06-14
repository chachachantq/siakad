<?php
include '../koneksi.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Pengajar - SIAKAD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@700;800&family=DM+Sans:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
      :root {
        --bg: #0b0f1a; --surface: #111827; --surface2: #1a2235; --border: rgba(0, 240, 255, 0.15);
        --accent: #00f0ff; --accent-glow: rgba(0, 240, 255, 0.4); --accent2: #7c3aed; --text: #ffffff;
      }
      body { font-family: 'DM Sans', sans-serif; background: var(--bg); color: var(--text); }
      .card { background: var(--surface); border: 1px solid var(--border); border-radius: 16px; box-shadow: 0 10px 30px rgba(0,0,0,0.5); }
      
      .glow-neon { 
        color: #00f0ff !important; 
        font-family: 'Syne', sans-serif;
        text-shadow: 0 0 8px rgba(0, 240, 255, 0.6), 0 0 20px rgba(0, 240, 255, 0.3);
        font-weight: 800;
      }
      .text-sub-header { color: #38bdf8 !important; }

      .form-label { font-size: 13px; font-weight: 600; color: #38bdf8; margin-bottom: 8px; letter-spacing: 0.5px; }
      .form-control, .form-select { background: var(--surface2); border: 1px solid var(--border); border-radius: 10px; color: #ffffff; padding: 10px 16px; font-size: 14px; transition: all 0.25s; }
      .form-control:focus, .form-select:focus { background: var(--surface2); color: #ffffff; border-color: #38bdf8; box-shadow: 0 0 12px rgba(56, 189, 248, 0.4); }
      .form-select option { background: var(--surface2); color: #ffffff; }

      .btn-light { background: var(--surface2); border: 1px solid var(--border); color: #38bdf8; }
      .btn-light:hover { background: #38bdf8; color: #000000; border-color: #38bdf8; box-shadow: 0 0 15px rgba(56, 189, 248, 0.5); }
      .btn-primary { background: linear-gradient(135deg, #0ea5e9, var(--accent2)); border: none; color: #ffffff; box-shadow: 0 4px 15px rgba(14, 165, 233, 0.4); }
      .btn-primary:hover { color: #ffffff; box-shadow: 0 0 20px rgba(14, 165, 233, 0.7); transform: translateY(-1px); }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card p-4 shadow-sm">
                
                <div class="mb-4 border-bottom pb-3 border-secondary border-opacity-10">
                    <h3 class="glow-neon mb-1">
                        <i class="fa-solid fa-user-plus me-2"></i> Tambah Pengajar
                    </h3>
                    <p class="text-sub-header small mb-0">Daftarkan penugasan mengajar baru ke dalam sistem database.</p>
                </div>
                
                <form action="aksi_tambah.php" method="post">
                    
                    <div class="mb-3">
                        <label class="form-label">ID Mengajar</label>
                        <input type="text" name="id_mengajar" class="form-control" placeholder="Contoh: MG001" required autocomplete="off">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Pilih Guru (NIP)</label>
                        <select name="nip" class="form-select" required>
                            <option value="">-- Pilih Guru --</option>
                            <?php
                            $guru_query = mysqli_query($db_link, "SELECT nip, nama_guru FROM guru ORDER BY nama_guru ASC");
                            while($g = mysqli_fetch_assoc($guru_query)){
                                echo "<option value='".htmlspecialchars($g['nip'])."'>".htmlspecialchars($g['nama_guru'])." (".htmlspecialchars($g['nip']).")</option>";
                            }
                            ?>
                        </select>
                    </div>

                        <div class="mb-3">
                        <label class="form-label">Pilih Mapel</label>
                        <select name="nama_mapel" class="form-select" required>
                            <option value="">-- Pilih Mapel --</option>
                            <?php
                            $mapel_query = mysqli_query($db_link, "SELECT DISTINCT nama_mapel FROM mapel ORDER BY nama_mapel ASC");
                            while($g = mysqli_fetch_assoc($guru_query)){
                                echo "<option value='".htmlspecialchars($g['nip'])."'>".htmlspecialchars($g['nama_guru'])." (".htmlspecialchars($g['nip']).")</option>";
                            }
                            ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">ID Kelas</label>
                        <input type="text" name="id_kelas" class="form-control" placeholder="Contoh: KLS01" required autocomplete="off">
                    </div>

                    <div class="mb-4">
                        <label class="form-label">ID Prodi</label>
                        <input type="text" name="id_prodi" class="form-control" placeholder="Contoh: PR001" required autocomplete="off">
                    </div>

                    <div class="d-flex gap-2">
                        <a href="data.php" class="btn btn-light py-2 px-4 fw-semibold">
                            <i class="fa-solid fa-xmark me-1"></i> Batal
                        </a>
                        <button type="submit" class="btn btn-primary flex-grow-1 py-2 fw-semibold">
                            <i class="fa-solid fa-floppy-disk me-1"></i> Simpan Data
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<?php include '../musik.php'; ?>
</body>
</html>