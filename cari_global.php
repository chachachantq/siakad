<?php
include 'koneksi.php';

$keyword = isset($_GET['keyword']) ? mysqli_real_escape_string($db_link, $_GET['keyword']) : '';

if ($keyword == '') {
    exit;
}

$hasil = [];

$q_prodi = mysqli_query($db_link, "SELECT * FROM prodi WHERE nama_prodi LIKE '%$keyword%' OR id_prodi LIKE '%$keyword%' LIMIT 5");
while($d = mysqli_fetch_assoc($q_prodi)) {
    $hasil[] = ['kategori' => 'Program Studi', 'nama' => $d['nama_prodi'], 'info' => 'ID: ' . $d['id_prodi'], 'link' => 'prodi/data.php'];
}

$q_siswa = mysqli_query($db_link, "SELECT * FROM siswa WHERE nama_siswa LIKE '%$keyword%' OR nis LIKE '%$keyword%' LIMIT 5");
if ($q_siswa) {
    while($d = mysqli_fetch_assoc($q_siswa)) {
        $hasil[] = ['kategori' => 'Siswa', 'nama' => $d['nama_siswa'], 'info' => 'NIS: ' . $d['nis'], 'link' => 'siswa/data.php'];
    }
}

$q_kelas = mysqli_query($db_link, "SELECT * FROM kelas WHERE nama_kelas LIKE '%$keyword%' LIMIT 5");
if ($q_kelas) {
    while($d = mysqli_fetch_assoc($q_kelas)) {
        $hasil[] = ['kategori' => 'Kelas', 'nama' => $d['nama_kelas'], 'info' => 'Kode: ' . $d['id_kelas'], 'link' => 'kelas/data.php'];
    }
}

$q_guru = mysqli_query($db_link, "SELECT * FROM guru WHERE nama_guru LIKE '%$keyword%' OR nip LIKE '%$keyword%' LIMIT 5");
if ($q_guru) {
    while($d = mysqli_fetch_assoc($q_guru)) {
        $hasil[] = ['kategori' => 'Guru', 'nama' => $d['nama_guru'], 'info' => 'NIP: ' . $d['nip'], 'link' => 'guru/data.php'];
    }
}

$q_mapel = mysqli_query($db_link, "SELECT * FROM mapel WHERE nama_mapel LIKE '%$keyword%' LIMIT 5");
if ($q_mapel) {
    while($d = mysqli_fetch_assoc($q_mapel)) {
        $hasil[] = ['kategori' => 'Mata Pelajaran', 'nama' => $d['nama_mapel'], 'info' => 'Kode: ' . $d['id_mapel'], 'link' => 'mapel/data.php'];
    }
}

$q_nilai = mysqli_query($db_link, "SELECT n.*, s.nama_siswa FROM nilai n JOIN siswa s ON n.nis = s.nis WHERE s.nama_siswa LIKE '%$keyword%' LIMIT 5");
if ($q_nilai) {
    while($d = mysqli_fetch_assoc($q_nilai)) {
        $hasil[] = ['kategori' => 'Nilai', 'nama' => 'Nilai ' . $d['nama_siswa'], 'info' => 'Skor: ' . $d['skor_nilai'], 'link' => 'nilai/data.php'];
    }
}

$q_ajar = mysqli_query($db_link, "SELECT m.id_mengajar, g.nama_guru, mp.nama_mapel FROM mengajar m JOIN guru g ON m.nip = g.nip JOIN mapel mp ON m.id_mapel = mp.id_mapel WHERE g.nama_guru LIKE '%$keyword%' OR mp.nama_mapel LIKE '%$keyword%' LIMIT 5");
if ($q_ajar) {
    while($d = mysqli_fetch_assoc($q_ajar)) {
        $hasil[] = ['kategori' => 'Mengajar', 'nama' => $d['nama_guru'], 'info' => 'Mapel: ' . $d['nama_mapel'], 'link' => 'mengajar/data.php'];
    }
}

header('Content-Type: application/json');
echo json_encode($hasil);