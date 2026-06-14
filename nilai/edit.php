<?php
include '../koneksi.php'; 

$id_nilai = $_GET['id_nilai'];
$query = mysqli_query($db_link, "SELECT * FROM nilai WHERE id_nilai='$id_nilai'");
$data = mysqli_fetch_assoc($query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Nilai Siswa - SIAKAD</title>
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

      .form-control, .form-select {
        background: var(--surface2);
        border: 1px solid var(--border);
        border-radius: 10px;
        color: #ffffff;
        padding: 10px 16px;
        font-size: 14px;
        transition: all 0.25s;
      }

      .form-control:focus, .form-select:focus {
        background: var(--surface2);
        color: #ffffff;
        border-color: #38bdf8;
        box-shadow: 0 0 12px rgba(56, 189, 248, 0.4);
      }

      .form-select option {
        background: var(--surface2);
        color: #ffffff;
      }

      hr {
        border-color: rgba(0, 240, 255, 0.15) !important;
        opacity: 1;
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
        <div class="col-md-8">
            <div class="card p-4 shadow-sm">
                
                <div class="mb-4 border-bottom pb-3 border-secondary border-opacity-10">
                    <h3 class="glow-neon mb-1">
                        <i class="fa-solid fa-pen-to-square me-2"></i> Edit Data Nilai Siswa
                    </h3>
                    <p class="text-sub-header small mb-0">Perbarui komponen nilai UH, UTS, dan UAS siswa di database.</p>
                </div>
                
                <form action="aksi_edit.php" method="post">
                    
                    <input type="hidden" name="id_nilai" value="<?php echo $data['id_nilai']; ?>">

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Siswa</label>
                            <select name="nis" class="form-select" required>
                                <?php
                                $nis_sekarang = $data['nis'];
                                $s_sekarang = mysqli_query($db_link, "SELECT * FROM siswa WHERE nis='$nis_sekarang'");
                                $ds_sekarang = mysqli_fetch_assoc($s_sekarang);
                                
                                if ($ds_sekarang) {
                                    echo "<option value='{$ds_sekarang['nis']}' selected>{$ds_sekarang['nis']} - {$ds_sekarang['nama_siswa']}</option>";
                                } else {
                                    echo "<option value='{$data['nis']}' selected>{$data['nis']} - [Nama Siswa Tidak Ditemukan]</option>";
                                }

                                $semua_siswa = mysqli_query($db_link, "SELECT * FROM siswa WHERE nis != '$nis_sekarang'");
                                while($ds = mysqli_fetch_assoc($semua_siswa)){
                                    echo "<option value='{$ds['nis']}'>{$ds['nis']} - {$ds['nama_siswa']}</option>";
                                }
                                ?>
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Guru Pengajar</label>
                            <select name="nip" class="form-select" required>
                                <?php
                                $g = mysqli_query($db_link, "SELECT * FROM guru");
                                while($dg = mysqli_fetch_assoc($g)){
                                    $selected = ($dg['nip'] == $data['nip']) ? 'selected' : '';
                                    echo "<option value='{$dg['nip']}' $selected>{$dg['nama_guru']}</option>";
                                }
                                ?>
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Kelas</label>
                            <select name="id_kelas" class="form-select" required>
                                <?php
                                $k = mysqli_query($db_link, "SELECT * FROM kelas");
                                while($dk = mysqli_fetch_assoc($k)){
                                    $selected = ($dk['id_kelas'] == $data['id_kelas']) ? 'selected' : '';
                                    echo "<option value='{$dk['id_kelas']}' $selected>{$dk['nama_kelas']}</option>";
                                }
                                ?>
                            </select>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label">Program Studi</label>
                            <select name="id_prodi" class="form-select" required>
                                <?php
                                $p = mysqli_query($db_link, "SELECT * FROM prodi");
                                while($dp = mysqli_fetch_assoc($p)){
                                    $selected = ($dp['id_profi'] == $data['id_prodi']) ? 'selected' : '';
                                    echo "<option value='{$dp['id_profi']}' $selected>{$dp['nama_prodi']}</option>";
                                }
                                ?>
                            </select>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label">Mata Pelajaran</label>
                            <select name="id_mapel" class="form-select" required>
                                <?php
                                $m = mysqli_query($db_link, "SELECT * FROM mapel");
                                while($dm = mysqli_fetch_assoc($m)){
                                    $selected = ($dm['id_mapel'] == $data['id_mapel']) ? 'selected' : '';
                                    echo "<option value='{$dm['id_mapel']}' $selected>{$dm['nama_mapel']}</option>";
                                }
                                ?>
                            </select>
                        </div>
                    </div>

                    <hr class="my-4">

                    <div class="row g-3 mb-4">
                        <div class="col-md-4">
                            <label class="form-label">Nilai UH</label>
                            <input type="number" step="0.01" name="uh" class="form-control" value="<?php echo $data['UH']; ?>" required min="0" max="100">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Nilai UTS</label>
                            <input type="number" step="0.01" name="uts" class="form-control" value="<?php echo $data['UTS']; ?>" required min="0" max="100">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Nilai UAS</label>
                            <input type="number" step="0.01" name="uas" class="form-control" value="<?php echo $data['UAS']; ?>" required min="0" max="100">
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <a href="data.php" class="btn btn-light py-2 px-4 fw-semibold">
                            <i class="fa-solid fa-xmark me-1"></i> Batal
                        </a>
                        <button type="submit" class="btn btn-primary flex-grow-1 py-2 fw-semibold">
                            <i class="fa-solid fa-arrows-rotate me-1"></i> Perbarui Data & Hitung Ulang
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