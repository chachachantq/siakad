<?php
include '../koneksi.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Semua Guru - SIAKAD</title>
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

      .badge-custom { display: inline-flex; align-items: center; gap: 5px; padding: 6px 14px; border-radius: 20px; font-size: 12px; font-weight: 600; text-transform: uppercase; }
      .badge-laki { background: rgba(0, 240, 255, 0.1); color: var(--accent); border: 1px solid rgba(0, 240, 255, 0.2); }
      .badge-perempuan { background: rgba(244, 63, 94, 0.1); color: #f43f5e; border: 1px solid rgba(244, 63, 94, 0.2); }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="mb-4">
        <a href="/phpmarsha/web/" class="btn btn-sm btn-light shadow-sm px-3 py-2 fw-semibold">
            <i class="fa-solid fa-arrow-left me-2"></i> Kembali ke Dashboard
        </a>
    </div>

    <?php if(isset($_GET['pesan'])): ?>
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4">
            <i class="fa-solid fa-circle-check me-2"></i>
            <?php
            if($_GET['pesan'] == 'berhasil_tambah') echo "Data guru berhasil ditambahkan!";
            if($_GET['pesan'] == 'berhasil_update') echo "Data guru berhasil diupdate!";
            if($_GET['pesan'] == 'berhasil_hapus') echo "Data guru berhasil dihapus!";
            ?>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="card p-4 shadow-sm">
        <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-3 border-secondary border-opacity-10">
            <div>
                <h3 class="glow-neon mb-1">
                    <i class="fa-solid fa-user-graduate me-2"></i> Data Semua Guru
                </h3>
                <p class="text-sub-header small mb-0">Daftar seluruh guru yang tersimpan di database.</p>
            </div>
            <a href="tambah.php" class="btn btn-primary shadow-sm px-4 py-2 fw-semibold">
                <i class="fa-solid fa-user-plus me-2"></i> Tambah Guru
            </a>
        </div>

        <div class="d-flex justify-content-end mb-3">
            <input type="text" id="inputCari" class="search-box" placeholder="Cari nama guru...">
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle" id="tabelGuru">
                <thead class="table-primary">
                    <tr>
                        <th width="8%">No</th>
                        <th width="15%">NIP</th>
                        <th width="32%">Nama Guru</th>
                        <th width="25%">Alamat</th>
                        <th width="20%">Jenis Kelamin</th>
                        <th width="15%" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $query = mysqli_query($db_link, "SELECT * FROM guru ORDER BY nip DESC");
                    if(mysqli_num_rows($query) == 0){
                        echo "<tr id='noData'><td colspan='6' class='text-center text-sub-header py-5'><i class='fa-regular fa-folder-open fs-1 d-block mb-3'></i>Belum ada data guru.</td></tr>";
                    }
                    $no = 1;
                    while($data = mysqli_fetch_assoc($query)){
                    ?>
                    <tr class="baris-data">
                        <td class="text-white fw-bold"><?php echo $no++; ?></td>
                        <td class="text-id-glow"><?php echo htmlspecialchars($data['nip']); ?></td>
                        <td class="fw-semibold text-white nama-guru"><?php echo htmlspecialchars($data['nama_guru']); ?></td>
                        <td class="text-white-50">
                            <?php 
                            if(!empty($data['alamat_guru'])){
                                echo htmlspecialchars($data['alamat_guru']);
                            } else {
                                echo "<em class='text-secondary'>Tidak ada alamat</em>";
                            }
                            ?>
                        </td>
                        <td>
                            <?php if($data['jk_guru'] == 'Laki-laki'){ ?>
                                <span class="badge-custom badge-laki">
                                    <i class="fa-solid fa-mars"></i> Laki-laki
                                </span>
                            <?php } else { ?>
                                <span class="badge-custom badge-perempuan">
                                    <i class="fa-solid fa-venus"></i> Perempuan
                                </span>
                            <?php } ?>
                        </td>
                        <td class="text-center">
                            <div class="btn-group btn-group-sm">
                                <a href="edit.php?nip=<?php echo urlencode($data['nip']); ?>" class="btn btn-warning text-white"><i class="fa-solid fa-pen-to-square"></i></a>
                                <a href="hapus.php?nip=<?php echo urlencode($data['nip']); ?>" class="btn btn-danger" onclick="return confirm('Yakin ingin menghapus data ini?')"><i class="fa-solid fa-trash"></i></a>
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
    let rows = document.querySelectorAll('#tabelGuru .baris-data');
    
    rows.forEach(function(row) {
        let namaGuru = row.querySelector('.nama-guru').textContent.toLowerCase();
        if(namaGuru.indexOf(filter) > -1) {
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