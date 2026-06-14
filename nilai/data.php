<?php
include '../koneksi.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Nilai Siswa - SIAKAD</title>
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
      .text-id-glow {
        color: #38bdf8 !important;
        font-weight: 700;
        text-shadow: 0 0 5px rgba(56, 189, 248, 0.5);
      }
      .text-sub-header { color: #38bdf8 !important; }

      .search-box {
        background: var(--surface2);
        border: 1px solid var(--border);
        border-radius: 10px;
        color: #ffffff;
        padding: 10px 16px;
        outline: none;
        transition: all 0.25s;
        width: 100%;
        max-width: 300px;
      }
      .search-box::placeholder { color: #38bdf8; opacity: 0.7; }
      .search-box:focus {
        border-color: #38bdf8;
        box-shadow: 0 0 12px rgba(56, 189, 248, 0.4);
      }

      .table { --bs-table-bg: transparent; --bs-table-hover-bg: rgba(0, 240, 255, 0.03); color: #ffffff; }
      .table-primary { --bs-table-bg: var(--surface2); color: #00f0ff; border-bottom: 1px solid var(--border); }
      .table th { font-family: 'Syne', sans-serif; font-weight: 700; letter-spacing: 0.5px; color: #00f0ff !important; }
      
      .btn-light { background: var(--surface2); border: 1px solid var(--border); color: #38bdf8; }
      .btn-light:hover { background: #38bdf8; color: #000000; border-color: #38bdf8; box-shadow: 0 0 15px rgba(56, 189, 248, 0.5); }
      
      .btn-primary { background: linear-gradient(135deg, #0ea5e9, var(--accent2)); border: none; color: #ffffff; box-shadow: 0 4px 15px rgba(14, 165, 233, 0.4); }
      .btn-primary:hover { color: #ffffff; box-shadow: 0 0 20px rgba(14, 165, 233, 0.7); transform: translateY(-1px); }
      
      .alert-success { background: rgba(16, 185, 129, 0.15); border: 1px solid #10b981; color: #34d399; text-shadow: 0 0 5px rgba(52, 211, 153, 0.3); }

      .badge-custom { display: inline-flex; align-items: center; padding: 4px 10px; border-radius: 6px; font-size: 11px; font-weight: 600; }
      .badge-kelas { background: rgba(124, 58, 237, 0.15); color: #a78bfa; border: 1px solid rgba(124, 58, 237, 0.3); }
      
      .text-na { color: #10b981 !important; font-weight: 800; text-shadow: 0 0 8px rgba(16, 185, 129, 0.4); }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="mb-4">
        <a href="../index.php" class="btn btn-sm btn-light shadow-sm px-3 py-2 fw-semibold">
            <i class="fa-solid fa-arrow-left me-2"></i> Kembali ke Dashboard
        </a>
    </div>

    <?php if(isset($_GET['pesan'])): ?>
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4">
            <i class="fa-solid fa-circle-check me-2"></i>
            <?php
            if($_GET['pesan'] == 'berhasil_tambah') echo "Data nilai baru berhasil dihitung dan disimpan!";
            if($_GET['pesan'] == 'berhasil_update') echo "Perubahan data nilai berhasil diperbarui!";
            if($_GET['pesan'] == 'berhasil_hapus') echo "Data nilai siswa telah berhasil dihapus!";
            ?>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="card p-4 shadow-sm">
        <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-3 border-secondary border-opacity-10">
            <div>
                <h3 class="glow-neon mb-1">
                    <i class="fa-solid fa-file-invoice me-2"></i> Rekapitulasi Nilai Siswa
                </h3>
                <p class="text-sub-header small mb-0">Daftar transkip perolehan nilai UH, UTS, UAS, dan Nilai Akhir (NA) siswa.</p>
            </div>
            <a href="tambah.php" class="btn btn-primary shadow-sm px-4 py-2 fw-semibold">
                <i class="fa-solid fa-plus me-2"></i> Input Nilai Baru
            </a>
        </div>

        <div class="d-flex justify-content-end mb-3">
            <input type="text" id="inputCari" class="search-box" placeholder="Cari nama siswa...">
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle text-center" id="tabelNilai">
                <thead class="table-primary">
                    <tr>
                        <th class="text-start" width="22%">Nama Siswa / NIS</th>
                        <th class="text-start" width="22%">Mata Pelajaran / Guru</th>
                        <th width="16%">Kelas / Prodi</th>
                        <th width="8%">UH</th>
                        <th width="8%">UTS</th>
                        <th width="8%">UAS</th>
                        <th width="8%">NA</th>
                        <th width="10%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $query = mysqli_query($db_link, "SELECT nilai.*, siswa.nama_siswa, kelas.nama_kelas, mapel.nama_mapel 
                                                     FROM nilai 
                                                     LEFT JOIN siswa ON nilai.nis = siswa.nis
                                                     LEFT JOIN kelas ON nilai.id_kelas = kelas.id_kelas
                                                     LEFT JOIN mapel ON nilai.id_mapel = mapel.id_mapel
                                                     ORDER BY nilai.id_nilai DESC");
                    
                    if(mysqli_num_rows($query) == 0) {
                        echo "<tr id='noData'><td colspan='8' class='text-center text-sub-header py-5'><i class='fa-regular fa-folder-open fs-1 d-block mb-3'></i>Belum ada data nilai yang diisi.</td></tr>";
                    }
                    
                    while ($data = mysqli_fetch_assoc($query)) {
                    ?>
                    <tr class="baris-data">
                        <td class="text-start">
                            <span class="fw-semibold text-white d-block nama-siswa"><?php echo htmlspecialchars($data['nama_siswa'] ?? 'Siswa Terhapus'); ?></span>
                            <small class="text-id-glow">NIS: <?php echo htmlspecialchars($data['nis']); ?></small>
                        </td>
                        <td class="text-start">
                            <span class="fw-semibold text-white d-block"><?php echo htmlspecialchars($data['nama_mapel'] ?? 'Mapel Terhapus'); ?></span>
                            <small class="text-muted">Guru: <?php echo htmlspecialchars($data['nama_guru']); ?></small>
                        </td>
                        <td>
                            <span class="badge-custom badge-kelas mb-1 d-inline-block"><?php echo htmlspecialchars($data['nama_kelas'] ?? 'N/A'); ?></span>
                            <span class="d-block small text-muted">Prodi: <?php echo htmlspecialchars($data['id_prodi']); ?></span>
                        </td>
                        <td class="text-white-50 fw-semibold"><?php echo $data['UH']; ?></td>
                        <td class="text-white-50 fw-semibold"><?php echo $data['UTS']; ?></td>
                        <td class="text-white-50 fw-semibold"><?php echo $data['UAS']; ?></td>
                        <td class="text-na fs-5"><?php echo $data['NA']; ?></td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <a href="edit.php?id_nilai=<?php echo $data['id_nilai']; ?>" class="btn btn-warning text-white"><i class="fa-solid fa-pen-to-square"></i></a>
                                <a href="hapus.php?id_nilai=<?php echo $data['id_nilai']; ?>" class="btn btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus data rekap nilai ini?')"><i class="fa-solid fa-trash"></i></a>
                            </div>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.getElementById('inputCari').addEventListener('keyup', function() {
    let filter = this.value.toLowerCase();
    let rows = document.querySelectorAll('#tabelNilai .baris-data');
    
    rows.forEach(function(row) {
        let namaSiswa = row.querySelector('.nama-siswa').textContent.toLowerCase();
        if(namaSiswa.indexOf(filter) > -1) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
});
</script>
<?php include '../musik.php'; ?>
</body>
</html>