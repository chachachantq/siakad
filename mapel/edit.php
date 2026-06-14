<?php
include '../koneksi.php';

$id_mapel = $_GET['id_mapel'];
$query = mysqli_query($db_link, "SELECT * FROM mapel WHERE id_mapel='$id_mapel'");
$data = mysqli_fetch_assoc($query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Mapel - SIAKAD</title>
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
        color: #f59e0b !important; 
        font-family: 'Syne', sans-serif;
        text-shadow: 0 0 8px rgba(245, 158, 11, 0.6), 0 0 20px rgba(245, 158, 11, 0.3);
        font-weight: 800;
      }
      .text-sub-header { color: #38bdf8 !important; }

      .form-label {
        font-size: 13px;
        font-weight: 600;
        color: #38bdf8;
        margin-bottom: 8px;
        letter-spacing: 0.5px;
      }

      .form-control {
        background: var(--surface2);
        border: 1px solid var(--border);
        border-radius: 10px;
        color: #ffffff;
        padding: 10px 16px;
        font-size: 14px;
        transition: all 0.25s;
      }

      .form-control:focus {
        background: var(--surface2);
        color: #ffffff;
        border-color: #38bdf8;
        box-shadow: 0 0 12px rgba(56, 189, 248, 0.4);
      }

      .form-control[readonly] {
        background: rgba(0, 240, 255, 0.03);
        color: #38bdf8;
        border-color: rgba(0, 240, 255, 0.1);
        cursor: not-allowed;
      }

      .btn-light { background: var(--surface2); border: 1px solid var(--border); color: #38bdf8; }
      .btn-light:hover { background: #38bdf8; color: #000000; border-color: #38bdf8; box-shadow: 0 0 15px rgba(56, 189, 248, 0.5); }
      
      .btn-primary { background: linear-gradient(135deg, #f59e0b, #d97706); border: none; color: #ffffff; box-shadow: 0 4px 15px rgba(245, 158, 11, 0.3); }
      .btn-primary:hover { color: #ffffff; box-shadow: 0 0 20px rgba(245, 158, 11, 0.5); transform: translateY(-1px); }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card p-4 shadow-sm">
                
                <div class="mb-4 border-bottom pb-3 border-secondary border-opacity-10">
                    <h3 class="glow-neon mb-1">
                        <i class="fa-solid fa-pen-to-square me-2"></i> Edit Data Mapel
                    </h3>
                    <p class="text-sub-header small mb-0">Ubah informasi nama mata pelajaran yang terdaftar dalam sistem.</p>
                </div>
                
                <form action="aksi_edit.php" method="post">
                    
                    <div class="mb-3">
                        <label class="form-label">ID Mapel (Kunci)</label>
                        <input type="text" name="id_mapel" class="form-control" value="<?php echo htmlspecialchars($data['id_mapel'] ?? ''); ?>" readonly>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Nama Mata Pelajaran</label>
                        <input type="text" name="nama_mapel" class="form-control" value="<?php echo htmlspecialchars($data['nama_mapel'] ?? ''); ?>" required autocomplete="off">
                    </div>

                    <div class="d-flex gap-2">
                        <a href="data.php" class="btn btn-light py-2 px-4 fw-semibold">
                            <i class="fa-solid fa-xmark me-1"></i> Batal
                        </a>
                        <button type="submit" class="btn btn-primary flex-grow-1 py-2 fw-semibold">
                            <i class="fa-solid fa-arrows-rotate me-1"></i> Perbarui Data Mapel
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