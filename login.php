<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    if ($username === "admin" && $password === "admin123") {
        header("Location: index.php");
        exit;
    } else {
        $pesan_error = "Username atau password salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Masuk — SiAkad</title>
<link href="https://fonts.googleapis.com/css2?family=Syne:wght@700;800&family=DM+Sans:wght@400;500;700&display=swap" rel="stylesheet">
<style>
  :root {
    --bg: #0b0f1a; --surface: #111827; --surface2: #1a2235; --border: rgba(255,255,255,0.07);
    --accent: #4f8ef7; --accent2: #7c3aed; --text: #f1f5f9; --muted: #64748b; --red: #ef4444;
  }
  * { box-sizing: border-box; margin: 0; padding: 0; }
  body { font-family: 'DM Sans', sans-serif; background: var(--bg); color: var(--text); display: flex; align-items: center; justify-content: center; min-height: 100vh; padding: 20px; }
  .login-card { background: var(--surface); border: 1px solid var(--border); border-radius: 24px; padding: 40px; width: 100%; max-width: 420px; box-shadow: 0 20px 40px rgba(0,0,0,0.3); }
  .brand { text-align: center; margin-bottom: 32px; }
  .brand h1 { font-family: 'Syne', sans-serif; font-size: 32px; font-weight: 800; background: linear-gradient(135deg, var(--accent), var(--accent2)); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
  .brand p { color: var(--muted); font-size: 14px; margin-top: 6px; }
  .alert { background: rgba(239, 68, 68, 0.1); border: 1px solid var(--red); color: var(--red); padding: 12px; border-radius: 10px; margin-bottom: 20px; font-size: 13px; text-align: center; }
  .form-group { margin-bottom: 20px; }
  label { display: block; font-size: 12px; font-weight: 500; margin-bottom: 8px; color: var(--text); }
  input { width: 100%; background: var(--surface2); border: 1px solid var(--border); border-radius: 12px; padding: 14px; color: #fff; font-size: 14px; outline: none; transition: all 0.2s; }
  input:focus { border-color: var(--accent); box-shadow: 0 0 0 3px rgba(79, 142, 247, 0.1); }
  .btn-login { width: 100%; background: linear-gradient(135deg, var(--accent), var(--accent2)); color: #fff; border: none; padding: 14px; border-radius: 12px; font-weight: 600; font-size: 15px; cursor: pointer; margin-top: 10px; }
</style>
</head>
<body>
<div class="login-card">
  <div class="brand">
    <h1>SiAkad</h1>
    <p>Sistem Informasi Akademik Sekolah</p>
  </div>
  <?php if (!empty($pesan_error)): ?>
    <div class="alert">⚠️ <?= $pesan_error; ?></div>
  <?php endif; ?>
  <form action="" method="POST">
    <div class="form-group">
      <label>Username</label>
      <input type="text" name="username" placeholder="admin" required autocomplete="off">
    </div>
    <div class="form-group">
      <label>Password</label>
      <input type="password" name="password" placeholder="••••••••" required>
    </div>
    <button type="submit" class="btn-login">Masuk ke Sistem</button>
  </form>
</div>
</body>
</html>